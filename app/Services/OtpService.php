<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\OtpCode;
use DomainException;
use Illuminate\Support\Carbon;

/**
 * Generates, rate-checks, and verifies hashed one-time passcodes for mobile authentication.
 */
class OtpService
{
    public const EXPIRY_MINUTES = 5;

    public const COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    public function __construct(
        private readonly NotificationDispatcher $notifications,
    ) {}

    /**
     * Generate and dispatch a numeric OTP code after enforcing resend cooldown.
     */
    public function requestOtp(string $mobile, string $purpose = 'customer_login', int $digits = 6): string
    {
        $normalized = $this->normalizeMobile($mobile);
        $digits = max(4, min(8, $digits));

        $recentExists = OtpCode::query()
            ->where('mobile', $normalized)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->where('created_at', '>', Carbon::now()->subSeconds(self::COOLDOWN_SECONDS))
            ->exists();

        if ($recentExists) {
            throw new DomainException('Please wait 60 seconds before requesting another OTP.');
        }

        // Invalidate any prior unused codes for the same mobile and purpose.
        OtpCode::query()
            ->where('mobile', $normalized)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->update(['expires_at' => now()->subSecond()]);

        $min = 10 ** ($digits - 1);
        $max = (10 ** $digits) - 1;
        $plainCode = (string) random_int($min, $max);

        OtpCode::query()->create([
            'mobile' => $normalized,
            'purpose' => $purpose,
            'code_hash' => hash('sha256', $plainCode),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        $this->notifications->sendOtp($normalized, $plainCode, $purpose);

        return $plainCode;
    }

    /**
     * Verify a 6-digit OTP code with brute-force attempt tracking and constant-time comparison.
     */
    public function verifyOtp(string $mobile, string $code, string $purpose = 'customer_login'): void
    {
        $normalized = $this->normalizeMobile($mobile);

        $record = OtpCode::query()
            ->where('mobile', $normalized)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (! $record instanceof OtpCode) {
            throw new DomainException('No active OTP found for this mobile number.');
        }

        if ($record->isExpired()) {
            throw new DomainException('OTP has expired. Please request a new code.');
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            throw new DomainException('Maximum OTP verification attempts exceeded. Please request a new code.');
        }

        $expectedHash = hash('sha256', trim($code));

        if (! hash_equals($record->code_hash, $expectedHash)) {
            $record->increment('attempts');

            throw new DomainException('Invalid OTP code.');
        }

        $record->forceFill(['verified_at' => now()])->save();
    }

    public function normalizeMobile(string $mobile): string
    {
        $digits = preg_replace('/\D+/', '', $mobile) ?? '';

        if (strlen($digits) > 10 && str_starts_with($digits, '91')) {
            return substr($digits, -10);
        }

        return $digits;
    }
}
