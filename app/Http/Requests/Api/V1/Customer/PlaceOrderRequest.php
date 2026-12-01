<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Customer;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.weight_option_id' => ['required', 'integer', 'exists:product_weight_options,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
            'delivery_slot_id' => ['nullable', 'integer', 'exists:delivery_slots,id'],
            'fulfillment_type' => ['sometimes', 'string', 'in:delivery,pickup'],
            'payment_method' => ['required', 'string', 'in:cod,upi,online'],
            'address_id' => ['nullable', 'integer'],
            'delivery_area_id' => ['nullable', 'integer', 'exists:delivery_areas,id'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
