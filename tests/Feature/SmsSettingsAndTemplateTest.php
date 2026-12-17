<?php

use App\Models\Admin;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('allows admin to save custom sms url with placeholders, token, entity id, and multiple dlt templates', function () {
    $admin = Admin::create([
        'name' => 'Test Admin',
        'username' => 'testadmin',
        'email' => 'admin@example.com',
        'password' => bcrypt('secret123'),
    ]);

    $url = 'https://dtasit.ai/backend/api/http/sms/send?recipient={{number}}&message={{message}}&api_token=105|r0mFsERlNR6qM7D2pSK7ns4erAu9BBUXbEIuVLbh767ef876&sender_id=SECBTQ&entity_id=1201176855087092844&type=plain&dlt_template_id={{dlt_template_id}}';

    $response = $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.update'), [
            'otp_channel' => 'sms',
            'sms_driver' => 'custom',
            'sms_custom_method' => 'GET',
            'sms_sender_id' => 'SECBTQ',
            'sms_entity_id' => '1201176855087092844',
            'sms_api_token' => '105|r0mFsERlNR6qM7D2pSK7ns4erAu9BBUXbEIuVLbh767ef876',
            'sms_dlt_template_id' => '1207177035383444921',
            'sms_custom_url' => $url,
            'sms_templates_present' => '1',
            'sms_templates_items' => [
                [
                    'key' => 'login_otp',
                    'name' => 'OTP Aksha B',
                    'template_id' => '1207177035383444921',
                    'message' => 'Dear user, Your OTP for login is {#number#}. Do not share this OTP with anyone. THE SECRET BOUTIQUE',
                    'active' => '1',
                ],
                [
                    'key' => 'order_shipped',
                    'name' => 'Your order has been shipped',
                    'template_id' => '1277178593617202424',
                    'message' => 'Your order {#alp#} has been shipped. Tracking ID: {#alp#} - THE SECRET BOUTIQUE',
                    'active' => '1',
                ],
            ],
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    expect(Setting::getValue('sms_custom_url'))->toBe($url)
        ->and(Setting::getValue('sms_entity_id'))->toBe('1201176855087092844')
        ->and(Setting::getValue('sms_api_token'))->toBe('105|r0mFsERlNR6qM7D2pSK7ns4erAu9BBUXbEIuVLbh767ef876');

    $templates = app(SmsService::class)->getTemplates();
    expect($templates)->toHaveCount(2)
        ->and($templates[0]['template_id'])->toBe('1207177035383444921')
        ->and($templates[1]['key'])->toBe('order_shipped');
});

it('compiles dlt template variables and replaces all url placeholders when sending custom sms', function () {
    Http::fake([
        'https://dtasit.ai/*' => Http::response(['status' => 'success'], 200),
    ]);

    Setting::setValue('sms_driver', 'custom', 'sms');
    Setting::setValue('sms_custom_method', 'GET', 'sms');
    Setting::setValue('sms_sender_id', 'SECBTQ', 'sms');
    Setting::setValue('sms_entity_id', '1201176855087092844', 'sms');
    Setting::setValue('sms_api_token', '105|token123', 'sms');
    Setting::setValue(
        'sms_custom_url',
        'https://dtasit.ai/backend/api/http/sms/send?recipient={{number}}&message={{message}}&api_token={{api_token}}&sender_id={{sender_id}}&entity_id={{entity_id}}&type=plain&dlt_template_id={{dlt_template_id}}',
        'sms'
    );
    Setting::setValue('sms_templates', json_encode([
        [
            'key' => 'order_shipped',
            'name' => 'Order Shipped',
            'template_id' => '1277178593617202424',
            'message' => 'Your order {#alp#} has been shipped. Tracking ID: {#alp#} - THE SECRET BOUTIQUE',
            'active' => true,
        ],
    ]), 'sms');

    $sent = app(SmsService::class)->sendTemplate('919876543210', 'order_shipped', ['TSB-1001', 'AWB9988']);

    expect($sent)->toBeTrue();

    Http::assertSent(function ($request) {
        $url = $request->url();

        return str_contains($url, 'recipient=919876543210')
            && str_contains($url, 'dlt_template_id=1277178593617202424')
            && str_contains($url, 'entity_id=1201176855087092844')
            && str_contains($url, 'sender_id=SECBTQ')
            && str_contains($url, 'TSB-1001')
            && str_contains($url, 'AWB9988');
    });

    $log = SmsLog::query()->latest('id')->first();
    expect($log)->not->toBeNull()
        ->and($log->status)->toBe('sent')
        ->and($log->template_id)->toBe('1277178593617202424')
        ->and($log->message)->toBe('Your order TSB-1001 has been shipped. Tracking ID: AWB9988 - THE SECRET BOUTIQUE');
});
