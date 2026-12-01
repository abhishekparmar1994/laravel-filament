<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Shared;

use App\Http\Controllers\Controller;
use App\Services\RazorpayService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RazorpayWebhookController extends Controller
{
    public function __construct(
        private readonly RazorpayService $razorpay,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (! $this->razorpay->verifyWebhookSignature($rawBody, $signature)) {
            return ApiResponse::error('Invalid Razorpay webhook signature.', 401);
        }

        $payload = json_decode($rawBody, true);

        if (! is_array($payload)) {
            return ApiResponse::error('Malformed webhook payload.', 400);
        }

        $event = (string) ($payload['event'] ?? '');
        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $razorpayOrderId = (string) ($paymentEntity['order_id'] ?? '');
        $razorpayPaymentId = (string) ($paymentEntity['id'] ?? '');

        if (in_array($event, ['payment.captured', 'order.paid'], true) && $razorpayOrderId !== '' && $razorpayPaymentId !== '') {
            $this->razorpay->markPaymentCaptured($razorpayOrderId, $razorpayPaymentId, $payload);
        } elseif ($event === 'payment.failed' && $razorpayOrderId !== '') {
            $this->razorpay->markPaymentFailed($razorpayOrderId, $razorpayPaymentId !== '' ? $razorpayPaymentId : null, $payload);
        }

        return ApiResponse::ok(['event' => $event], 'Webhook processed.');
    }
}
