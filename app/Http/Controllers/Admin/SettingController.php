<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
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
        ]);

        $groupMap = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'cur_sym' => 'general',
            'cur_text' => 'general',
            'contact_email' => 'general',
            'contact_phone' => 'general',
            'store_address' => 'general',
            'cod_enabled' => 'general',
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
            'gokwik_merchant_id' => 'gokwik',
            'gokwik_app_id' => 'gokwik',
            'gokwik_app_secret' => 'gokwik',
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
}
