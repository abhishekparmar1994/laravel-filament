<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Shared;

use App\Http\Controllers\Controller;
use App\Models\DeliverySlot;
use App\Models\Setting;
use App\Support\ApiResponse;
use App\Support\MediaUrl;
use Illuminate\Http\JsonResponse;

class AppConfigController extends Controller
{
    public function show(): JsonResponse
    {
        $logoUrl = MediaUrl::resolve((string) Setting::getValue('business_logo', ''));

        $slots = DeliverySlot::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'label', 'start_time', 'end_time', 'cutoff_time']);

        return ApiResponse::ok([
            'business_name' => (string) Setting::getValue('site_name', 'Balaji Enterprise'),
            'tagline' => (string) Setting::getValue('site_tagline', ''),
            'logo_url' => $logoUrl,
            'support_email' => (string) Setting::getValue('support_email', ''),
            'support_phone' => (string) Setting::getValue('support_phone', ''),
            'whatsapp_number' => (string) Setting::getValue('whatsapp_number', ''),
            'order_cutoff_time' => (string) Setting::getValue('order_cutoff_time', '07:00 AM'),
            'default_delivery_fee' => (float) Setting::getValue('default_delivery_fee', '0'),
            'free_delivery_above' => (float) Setting::getValue('free_delivery_above', '0'),
            'enable_self_pickup' => Setting::getValue('enable_self_pickup', '0') === '1',
            'cod_enabled' => Setting::getValue('cod_enabled', '1') === '1',
            'online_payment_enabled' => Setting::getValue('online_payment_enabled', '1') === '1',
            'razorpay_key_id' => config('services.razorpay.key_id'),
            'delivery_slots' => $slots,
        ]);
    }
}
