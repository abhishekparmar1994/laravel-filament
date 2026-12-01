<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Driver\DeliverOrderRequest;
use App\Http\Requests\Api\V1\Driver\FailDeliveryRequest;
use App\Http\Resources\Api\V1\Driver\DriverOrderResource;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use App\Support\ApiResponse;
use App\Support\SystemNotifier;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderWorkflowService $workflow,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $date = $request->query('date', now()->toDateString());
        $status = $request->query('status');
        $slotId = $request->query('slot_id');

        $orders = Order::query()
            ->with(['customer', 'deliveryArea', 'items'])
            ->where('delivery_boy_id', $driver->id)
            ->when($date !== 'all' && is_string($date) && $date !== '', fn ($q) => $q->whereDate('delivery_date', $date))
            ->when(is_string($status) && $status !== '', fn ($q) => $q->where('status', $status))
            ->when(is_numeric($slotId), fn ($q) => $q->where('delivery_slot_id', (int) $slotId))
            ->orderBy('id')
            ->paginate(25);

        return ApiResponse::paginated($orders, DriverOrderResource::collection($orders));
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $this->ensureAssignedToDriver($order, $driver);

        $order->load(['customer', 'deliveryArea', 'items.product']);

        return ApiResponse::ok(new DriverOrderResource($order));
    }

    public function startDelivery(Request $request, Order $order): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $this->ensureAssignedToDriver($order, $driver);

        $updated = $this->workflow->transitionStatus($order, Order::STATUS_OUT_FOR_DELIVERY, "Out for delivery by {$driver->name}");
        $updated->load(['customer', 'deliveryArea', 'items']);

        return ApiResponse::ok(new DriverOrderResource($updated), 'Delivery started.');
    }

    public function deliver(DeliverOrderRequest $request, Order $order): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $this->ensureAssignedToDriver($order, $driver);

        $validated = $request->validated();

        $delivered = $this->workflow->markDeliveredByDriver(
            order: $order,
            driver: $driver,
            codCollected: (bool) ($validated['cod_collected'] ?? false),
            collectedAmount: isset($validated['collected_amount']) ? (float) $validated['collected_amount'] : null,
        );

        $delivered->load(['customer', 'deliveryArea', 'items']);

        return ApiResponse::ok(new DriverOrderResource($delivered), 'Order marked delivered.');
    }

    public function failDelivery(FailDeliveryRequest $request, Order $order): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $this->ensureAssignedToDriver($order, $driver);

        if (in_array($order->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true)) {
            throw new DomainException('Cannot report failed delivery for a completed or cancelled order.');
        }

        $reason = (string) $request->validated('reason');
        $timeline = is_array($order->timeline) ? $order->timeline : [];
        $timeline['delivery_failed_at'] = now()->toDateTimeString();

        $order->forceFill([
            'failure_reason' => $reason,
            'timeline' => $timeline,
        ])->save();

        SystemNotifier::notifyAdmins(
            "Delivery Attempt Failed: {$order->order_number}",
            "{$driver->name} reported: {$reason}",
            'warning',
        );

        return ApiResponse::ok(new DriverOrderResource($order->load(['customer', 'deliveryArea', 'items'])), 'Delivery failure logged.');
    }

    private function ensureAssignedToDriver(Order $order, DeliveryBoy $driver): void
    {
        if ((int) $order->delivery_boy_id !== (int) $driver->id) {
            abort(403, 'This order is not assigned to you.');
        }
    }
}
