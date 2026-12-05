<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'The Secret Boutique', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Discreet Luxury, Intimate Wellness & Pride Essentials', 'group' => 'general'],
            ['key' => 'cur_sym', 'value' => '₹', 'group' => 'general'],
            ['key' => 'cur_text', 'value' => 'INR', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'care@thesecretboutique.in', 'group' => 'general'],
            ['key' => 'contact_phone', 'value' => '+91 98765 43210', 'group' => 'general'],
            ['key' => 'store_address', 'value' => 'Bandra West, Mumbai, Maharashtra 400050, India', 'group' => 'general'],
            ['key' => 'razorpay_enabled', 'value' => '1', 'group' => 'razorpay'],
            ['key' => 'cod_enabled', 'value' => '1', 'group' => 'general'],
            ['key' => 'gokwik_enabled', 'value' => '1', 'group' => 'gokwik'],
            ['key' => 'shiprocket_enabled', 'value' => '1', 'group' => 'shiprocket'],
            ['key' => 'sms_driver', 'value' => 'log', 'group' => 'sms'],
            ['key' => 'user_login_mode', 'value' => 'otp_only', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}
