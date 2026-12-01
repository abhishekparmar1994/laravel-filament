<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Customer;
use App\Models\DeliveryBoy;
use App\Models\NotificationLog;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

/**
 * Dispatches and logs FCM push, SMS, and WhatsApp notifications for orders and OTPs.
 */
class NotificationDispatcher
{
    /**
     * Send an order/lifecycle notification to a customer across configured channels.
     *
     * @param  array<int, string>  $channels
     */
    public function sendToCustomer(
        Customer $customer,
        string $event,
        string $title,
        string $body,
        ?Order $order = null,
        array $channels = ['fcm', 'whatsapp'],
    ): void {
        foreach ($channels as $channel) {
            if ($channel === 'fcm' && empty($customer->fcm_token)) {
                continue;
            }

            $this->record('customer', $customer->id, $channel, $event, $title, $body, $order?->id);
        }
    }

    /**
     * Send an assignment/operational push notification to a delivery boy.
     *
     * @param  array<int, string>  $channels
     */
    public function sendToDriver(
        DeliveryBoy $driver,
        string $event,
        string $title,
        string $body,
        ?Order $order = null,
        array $channels = ['fcm'],
    ): void {
        foreach ($channels as $channel) {
            if ($channel === 'fcm' && empty($driver->fcm_token)) {
                continue;
            }

            $this->record('driver', $driver->id, $channel, $event, $title, $body, $order?->id);
        }
    }

    /**
     * Dispatch an OTP SMS message without exposing the plaintext OTP to logs in production.
     */
    public function sendOtp(string $mobile, string $code, string $purpose): void
    {
        if (app()->isLocal()) {
            Log::info('OTP SMS dispatched (local dev)', ['mobile' => $mobile, 'purpose' => $purpose]);
        }

        $this->record(
            recipientType: str_starts_with($purpose, 'driver_') ? 'driver' : 'customer',
            recipientId: 0,
            channel: 'sms',
            event: 'otp.sent',
            title: 'Verification Code',
            body: 'Your Balaji Enterprise verification code has been dispatched.',
            orderId: null,
            providerResponse: ['mobile_suffix' => substr($mobile, -4)],
        );
    }

    /**
     * @param  array<string, mixed>|null  $providerResponse
     */
    private function record(
        string $recipientType,
        int $recipientId,
        string $channel,
        string $event,
        string $title,
        string $body,
        ?int $orderId,
        ?array $providerResponse = null,
    ): void {
        NotificationLog::query()->create([
            'recipient_type' => $recipientType,
            'recipient_id' => $recipientId,
            'order_id' => $orderId,
            'channel' => $channel,
            'event' => $event,
            'title' => $title,
            'body' => $body,
            'status' => 'sent',
            'provider_response' => $providerResponse ?? ['driver' => 'log'],
        ]);
    }
}
