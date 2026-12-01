<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Customer\SaveAddressRequest;
use App\Http\Resources\Api\V1\Customer\CustomerAddressResource;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DeliveryArea;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');

        $addresses = $customer->addresses()
            ->with('area')
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return ApiResponse::ok(CustomerAddressResource::collection($addresses)->resolve($request));
    }

    public function store(SaveAddressRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $data = $request->validated();

        $address = DB::transaction(function () use ($customer, $data): CustomerAddress {
            $areaId = $data['area_id'] ?? DeliveryArea::query()
                ->where('pincode', (string) $data['pincode'])
                ->where('is_active', true)
                ->value('id');

            $shouldBeDefault = (bool) ($data['is_default'] ?? false) || ! $customer->addresses()->exists();

            if ($shouldBeDefault) {
                $customer->addresses()->update(['is_default' => false]);
            }

            return $customer->addresses()->create([
                'label' => $data['label'],
                'recipient_name' => $data['recipient_name'] ?? $customer->name,
                'mobile' => $data['mobile'] ?? $customer->mobile,
                'address_line' => $data['address_line'],
                'landmark' => $data['landmark'] ?? null,
                'area_id' => $areaId,
                'pincode' => $data['pincode'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'is_default' => $shouldBeDefault,
            ]);
        });

        return ApiResponse::created(new CustomerAddressResource($address->load('area')), 'Address saved.');
    }

    public function update(SaveAddressRequest $request, CustomerAddress $address): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->ensureOwnedAddress($address, $customer);

        $data = $request->validated();

        DB::transaction(function () use ($customer, $address, $data): void {
            if ((bool) ($data['is_default'] ?? false)) {
                $customer->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            $areaId = $data['area_id'] ?? $address->area_id ?? DeliveryArea::query()
                ->where('pincode', (string) $data['pincode'])
                ->where('is_active', true)
                ->value('id');

            $address->forceFill([
                'label' => $data['label'],
                'recipient_name' => $data['recipient_name'] ?? $address->recipient_name,
                'mobile' => $data['mobile'] ?? $address->mobile,
                'address_line' => $data['address_line'],
                'landmark' => $data['landmark'] ?? null,
                'area_id' => $areaId,
                'pincode' => $data['pincode'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'is_default' => (bool) ($data['is_default'] ?? $address->is_default),
            ])->save();
        });

        return ApiResponse::ok(new CustomerAddressResource($address->refresh()->load('area')), 'Address updated.');
    }

    public function destroy(Request $request, CustomerAddress $address): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->ensureOwnedAddress($address, $customer);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $customer->addresses()->latest('id')->first()?->forceFill(['is_default' => true])->save();
        }

        return ApiResponse::ok(null, 'Address deleted.');
    }

    public function setDefault(Request $request, CustomerAddress $address): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->ensureOwnedAddress($address, $customer);

        DB::transaction(function () use ($customer, $address): void {
            $customer->addresses()->update(['is_default' => false]);
            $address->forceFill(['is_default' => true])->save();
        });

        return ApiResponse::ok(new CustomerAddressResource($address->refresh()->load('area')), 'Default address updated.');
    }

    private function ensureOwnedAddress(CustomerAddress $address, Customer $customer): void
    {
        if ((int) $address->customer_id !== (int) $customer->id) {
            abort(403, 'You do not have access to this address.');
        }
    }
}
