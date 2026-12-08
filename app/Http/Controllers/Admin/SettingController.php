<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\GoKwikService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::query()->pluck('value', 'key')->all();

        return view('admin.settings.index', [
            'pageTitle' => 'Store Settings',
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'user_login_mode' => ['nullable', 'in:otp_only,password_only,both'],
            'sms_driver' => ['nullable', 'in:log,custom,twilio'],
            'sms_custom_method' => ['nullable', 'in:GET,POST'],
            'gokwik_environment' => ['nullable', 'in:sandbox,production'],
            'gokwik_api_url' => ['nullable', 'url', 'max:255'],
            'gokwik_checkout_js_url' => ['nullable', 'url', 'max:255'],
            'kwikpass_pdp_base_url' => ['nullable', 'url', 'max:255'],
        ]);

        $groupMap = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'cur_sym' => 'general',
            'cur_text' => 'general',
            'contact_email' => 'general',
            'contact_phone' => 'general',
            'store_address' => 'general',
            'cod' => 'general',
            'cod_enabled' => 'general',
            'guest_checkout' => 'general',
            'user_login_mode' => 'general',
            'razorpay_enabled' => 'razorpay',
            'razorpay_key_id' => 'razorpay',
            'razorpay_key_secret' => 'razorpay',
            'razorpay_webhook_secret' => 'razorpay',
            'shiprocket_enabled' => 'shiprocket',
            'shiprocket_email' => 'shiprocket',
            'shiprocket_password' => 'shiprocket',
            'shiprocket_pickup_location' => 'shiprocket',
            'sms_driver' => 'sms',
            'sms_sender_id' => 'sms',
            'sms_dlt_template_id' => 'sms',
            'sms_custom_method' => 'sms',
            'sms_custom_url' => 'sms',
            'gokwik_enabled' => 'gokwik',
            'gokwik_environment' => 'gokwik',
            'gokwik_merchant_id' => 'gokwik',
            'gokwik_app_id' => 'gokwik',
            'gokwik_app_secret' => 'gokwik',
            'gokwik_webhook_secret' => 'gokwik',
            'gokwik_api_url' => 'gokwik',
            'gokwik_checkout_js_url' => 'gokwik',
            'kwikpass_enabled' => 'gokwik',
            'kwikpass_pdp_base_url' => 'gokwik',
            'kwikpass_jwt_secret' => 'gokwik',
            'kwikpass_jwe_secret' => 'gokwik',
            'gokwik_show_in_cart_drawer' => 'gokwik',
            'gokwik_show_in_cart_page' => 'gokwik',
            'gokwik_show_in_checkout' => 'gokwik',
            'gokwik_cod_enabled' => 'gokwik',
            'gokwik_auto_shiprocket' => 'gokwik',
            'gokwik_send_sms' => 'gokwik',
            'smart_cart_enabled' => 'gokwik',
            'smart_cart_bogo_enabled' => 'gokwik',
            'smart_cart_bogo_buy_qty' => 'gokwik',
            'smart_cart_bogo_free_qty' => 'gokwik',
            'smart_cart_offer_badge' => 'gokwik',
            'smart_cart_upsell_enabled' => 'gokwik',
            'smart_cart_upsell_title' => 'gokwik',
        ];

        foreach ($request->except(['_token', '_method']) as $key => $value) {
            if (array_key_exists($key, $groupMap)) {
                Setting::setValue($key, $value, $groupMap[$key]);
            }
        }

        if ($request->hasAny(['shiprocket_email', 'shiprocket_password', 'shiprocket_pickup_location'])) {
            Cache::forget('shiprocket_auth_token');
        }

        return back()->with('success', 'Settings updated successfully.');
    }

    public function testGoKwik(GoKwikService $goKwikService): JsonResponse
    {
        return response()->json($goKwikService->testConnection());
    }
}
