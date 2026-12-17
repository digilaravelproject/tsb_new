<?php

use App\Models\Admin;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('user login defaults to otp_only mode and hides email password form', function () {
    $this->get('/user/login')
        ->assertStatus(200)
        ->assertSee('Contact No')
        ->assertSee('Send OTP')
        ->assertDontSee('Username or Email');
});

test('user can sign in with mobile number and OTP', function () {
    $user = User::factory()->create([
        'phone' => '9876501234',
    ]);

    $this->post('/user/send-otp', ['mobile' => '9876501234'])
        ->assertRedirect('/user/otp')
        ->assertSessionHas('user_otp_id', $user->id);

    $this->get('/user/otp')
        ->assertStatus(200)
        ->assertSee('Verify OTP');

    $this->post('/user/verify-otp', ['otp' => '000000'])
        ->assertSessionHasErrors('otp');

    $this->post('/user/verify-otp', ['otp' => '123456'])
        ->assertRedirect('/user/dashboard');

    $this->assertAuthenticatedAs($user);
});

test('wrong email on password reset shows validation error instead of silent redirect', function () {
    $this->from('/user/password/reset')
        ->post('/user/password/email', ['value' => 'nonexistent@example.com'])
        ->assertRedirect('/user/password/reset')
        ->assertSessionHasErrors('value');

    $this->get('/user/password/reset')
        ->assertStatus(200);
});

test('admin can switch user_login_mode in settings', function () {
    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $this->post('/admin/settings', [
        'site_name' => 'The Secret Boutique',
        'user_login_mode' => 'both',
    ])->assertRedirect();

    expect(Setting::getValue('user_login_mode'))->toBe('both');

    $this->get('/user/login')
        ->assertStatus(200)
        ->assertSee('Mobile + OTP')
        ->assertSee('Username or Email');
});

test('register and storefront sign-in modal follow otp_only unified flow', function () {
    $this->get('/user/register')
        ->assertStatus(200)
        ->assertSee('Contact No')
        ->assertDontSee('Confirm Password');

    $this->post('/user/register', [
        'firstname' => 'Priya',
        'lastname' => 'Sharma',
        'phone' => '9812345678',
        'email' => 'priya@example.com',
        'agree' => '1',
    ])->assertRedirect('/user/otp');

    $product = Product::query()->firstOrFail();
    $this->get('/product/'.$product->slug)
        ->assertStatus(200)
        ->assertSee('SEND OTP')
        ->assertDontSee('Username or Email');

    $this->get('/policy/privacy-policy')->assertStatus(200);
    $this->get('/policy/terms-and-conditions')->assertStatus(200);
    $this->get('/policy/return-policy')->assertStatus(200);
});
