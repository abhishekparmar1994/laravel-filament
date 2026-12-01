<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Customer\CancelOrderRequest;
use App\Http\Requests\Api\V1\Customer\PlaceOrderRequest;
use App\Http\Requests\Api\V1\Customer\VerifyPaymentRequest;
use App\Http\Resources\Api\V1\Customer\CustomerOrderResource;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderWorkflowService;
use App\Services\RazorpayService;
use App\Support\ApiResponse;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderWorkflowService $workflow,
        private readonly RazorpayService $razorpay,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');

        $orders = Order::query()
            ->with(['items', 'deliveryBoy'])
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->paginate(20);

        return ApiResponse::paginated($orders, CustomerOrderResource::collection($orders));
    }

    public function store(PlaceOrderRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $order = $this->workflow->placeOrder($customer, $request->validated());

        $razorpayPayload = null;

        if ($order->payment_method !== 'cod') {
            try {
                $payment = $this->razorpay->createOrder($order);
                $razorpayPayload = [
                    'razorpay_order_id' => $payment->gateway_order_id,
                    'amount_paise' => (int) round(((float) $order->grand_total) * 100),
                    'currency' => 'INR',
                    'key_id' => config('services.razorpay.key_id'),
                ];
            } catch (Throwable $e) {
                $this->workflow->cancelOrder($order, 'Payment initialization failed', refundOnline: false);

                throw $e;
            }
        }

        return ApiResponse::created(new CustomerOrderResource($order, $razorpayPayload), 'Order placed successfully.');
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->ensureOwnedOrder($order, $customer);

        $order->load(['items.product', 'deliveryBoy']);

        return ApiResponse::ok(new CustomerOrderResource($order));
    }

    public function verifyPayment(VerifyPaymentRequest $request, Order $order): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->ensureOwnedOrder($order, $customer);

        $validated = $request->validated();
        $razorpayOrderId = (string) $validated['razorpay_order_id'];
        $razorpayPaymentId = (string) $validated['razorpay_payment_id'];
        $signature = (string) $validated['razorpay_signature'];

        $payment = Payment::query()
            ->where('order_id', $order->id)
            ->where('gateway', 'razorpay')
            ->where('gateway_order_id', $razorpayOrderId)
            ->first();

        if (! $payment instanceof Payment) {
            return ApiResponse::error('Matching payment order not found for this order.', 422);
        }

        if (! $this->razorpay->verifyCheckoutSignature($razorpayOrderId, $razorpayPaymentId, $signature)) {
            return ApiResponse::error('Invalid Razorpay payment signature.', 422);
        }

        $this->razorpay->markPaymentCaptured($razorpayOrderId, $razorpayPaymentId, [
            'verified_via' => 'checkout_callback',
            'razorpay_payment_id' => $razorpayPaymentId,
        ]);

        return ApiResponse::ok(new CustomerOrderResource($order->refresh()->load(['items', 'deliveryBoy'])), 'Payment verified successfully.');
    }

    public function cancel(CancelOrderRequest $request, Order $order): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->ensureOwnedOrder($order, $customer);

        if (in_array($order->status, [Order::STATUS_OUT_FOR_DELIVERY, Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true)) {
            throw new DomainException('Order cannot be cancelled once out for delivery.');
        }

        $reason = trim((string) ($request->validated('reason') ?? '')) ?: 'Cancelled by customer';
        $cancelled = $this->workflow->cancelOrder($order, $reason);

        return ApiResponse::ok(new CustomerOrderResource($cancelled->load(['items', 'deliveryBoy'])), 'Order cancelled.');
    }

    private function ensureOwnedOrder(Order $order, Customer $customer): void
    {
        if ((int) $order->customer_id !== (int) $customer->id) {
            abort(403, 'You do not have access to this order.');
        }
    }
}
