<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Integrates Razorpay Orders API, Checkout HMAC verification, Webhook verification, and refunds.
 */
class RazorpayService
{
    private const BASE_URL = 'https://api.razorpay.com/v1';

    /**
     * Create a Razorpay order in integer paise and persist the Payment record.
     */
    public function createOrder(Order $order): Payment
    {
        $keyId = (string) config('services.razorpay.key_id', '');
        $keySecret = (string) config('services.razorpay.key_secret', '');

        if ($keyId === '' || $keySecret === '') {
            throw new DomainException('Razorpay credentials are not configured.');
        }

        $amountPaise = (int) round(((float) $order->grand_total) * 100);

        if ($amountPaise <= 0) {
            throw new DomainException('Razorpay order amount must be greater than zero.');
        }

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->timeout(15)
            ->acceptJson()
            ->post(self::BASE_URL.'/orders', [
                'amount' => $amountPaise,
                'currency' => 'INR',
                'receipt' => $order->order_number,
                'notes' => [
                    'order_id' => (string) $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);

        if (! $response->successful()) {
            throw new DomainException('Unable to initiate Razorpay payment order.');
        }

        $data = $response->json();

        return Payment::query()->create([
            'order_id' => $order->id,
            'gateway' => 'razorpay',
            'gateway_order_id' => (string) ($data['id'] ?? ''),
            'amount' => $order->grand_total,
            'currency' => 'INR',
            'status' => 'created',
            'signature_verified' => false,
            'raw_payload' => is_array($data) ? $data : null,
        ]);
    }

    /**
     * Verify the Razorpay Checkout signature returned by the Android SDK.
     */
    public function verifyCheckoutSignature(string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool
    {
        $secret = (string) config('services.razorpay.key_secret', '');

        if ($secret === '' || $razorpayOrderId === '' || $razorpayPaymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', "{$razorpayOrderId}|{$razorpayPaymentId}", $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Verify the X-Razorpay-Signature header against the raw webhook request body.
     */
    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $webhookSecret = (string) config('services.razorpay.webhook_secret', '');

        if ($webhookSecret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $webhookSecret);

        return hash_equals($expected, $signature);
    }

    /**
     * Idempotently mark a Razorpay payment as paid and confirm its order if pending.
     *
     * @param  array<string, mixed>  $rawPayload
     */
    public function markPaymentCaptured(
        string $razorpayOrderId,
        string $razorpayPaymentId,
        array $rawPayload = [],
    ): Payment {
        return DB::transaction(function () use ($razorpayOrderId, $razorpayPaymentId, $rawPayload): Payment {
            $payment = Payment::query()
                ->where('gateway', 'razorpay')
                ->where('gateway_order_id', $razorpayOrderId)
                ->lockForUpdate()
                ->first();

            if (! $payment instanceof Payment) {
                throw new DomainException('Matching Razorpay payment record not found.');
            }

            if ($payment->status === 'paid' && $payment->gateway_payment_id === $razorpayPaymentId) {
                return $payment;
            }

            $payment->forceFill([
                'gateway_payment_id' => $razorpayPaymentId,
                'status' => 'paid',
                'signature_verified' => true,
                'paid_at' => now(),
                'raw_payload' => $rawPayload !== [] ? $rawPayload : $payment->raw_payload,
            ])->save();

            $order = Order::query()->whereKey($payment->order_id)->lockForUpdate()->firstOrFail();

            $updates = [
                'payment_status' => 'paid',
                'payment_expires_at' => null,
            ];

            if ($order->status === Order::STATUS_PENDING && Setting::getValue('auto_confirm_online', '1') === '1') {
                $timeline = is_array($order->timeline) ? $order->timeline : [];
                $timeline['confirmed_at'] = now()->toDateTimeString();
                $updates['status'] = Order::STATUS_CONFIRMED;
                $updates['timeline'] = $timeline;
            }

            $order->forceFill($updates)->save();

            return $payment;
        });
    }

    /**
     * Mark a Razorpay payment attempt as failed.
     *
     * @param  array<string, mixed>  $rawPayload
     */
    public function markPaymentFailed(string $razorpayOrderId, ?string $razorpayPaymentId = null, array $rawPayload = []): void
    {
        DB::transaction(function () use ($razorpayOrderId, $razorpayPaymentId, $rawPayload): void {
            $payment = Payment::query()
                ->where('gateway', 'razorpay')
                ->where('gateway_order_id', $razorpayOrderId)
                ->lockForUpdate()
                ->first();

            if (! $payment instanceof Payment || $payment->status === 'paid') {
                return;
            }

            $payment->forceFill([
                'gateway_payment_id' => $razorpayPaymentId ?? $payment->gateway_payment_id,
                'status' => 'failed',
                'raw_payload' => $rawPayload !== [] ? $rawPayload : $payment->raw_payload,
            ])->save();

            Order::query()->whereKey($payment->order_id)->update([
                'payment_status' => 'failed',
            ]);
        });
    }

    /**
     * Initiate a full Razorpay refund when a paid online order is cancelled.
     */
    public function refundPayment(Payment $payment, ?string $reason = null): Payment
    {
        if ($payment->status !== 'paid' || empty($payment->gateway_payment_id)) {
            return $payment;
        }

        $keyId = (string) config('services.razorpay.key_id', '');
        $keySecret = (string) config('services.razorpay.key_secret', '');

        if ($keyId === '' || $keySecret === '') {
            $payment->forceFill(['status' => 'refund_pending'])->save();

            return $payment;
        }

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->timeout(15)
            ->acceptJson()
            ->post(self::BASE_URL."/payments/{$payment->gateway_payment_id}/refund", [
                'amount' => (int) round(((float) $payment->amount) * 100),
                'notes' => array_filter(['reason' => $reason]),
            ]);

        if ($response->successful()) {
            $payment->forceFill([
                'status' => 'refunded',
                'raw_payload' => array_merge($payment->raw_payload ?? [], ['refund' => $response->json()]),
            ])->save();

            Order::query()->whereKey($payment->order_id)->update([
                'payment_status' => 'refunded',
            ]);
        }

        return $payment;
    }
}
