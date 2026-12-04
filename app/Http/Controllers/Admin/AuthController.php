<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const TEMPORARY_ADMIN_OTP = '123456';

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login', ['pageTitle' => 'Admin Sign In']);
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mobile' => ['required', 'string', 'min:10', 'max:15'],
        ]);

        $mobile = $this->normalizeMobile($validated['mobile']);
        $admin = Admin::query()->where('mobile', $mobile)->first();

        if (! $admin) {
            return back()
                ->withErrors(['mobile' => 'No admin account found with this mobile number.'])
                ->withInput(['mobile' => $validated['mobile'], 'auth_mode' => 'otp']);
        }

        $request->session()->put([
            'admin_otp_mobile' => $mobile,
            'admin_otp_code' => self::TEMPORARY_ADMIN_OTP,
            'admin_otp_expires' => now()->addMinutes(10)->timestamp,
        ]);

        return back()
            ->with('otp_sent', true)
            ->with('otp_mobile', $mobile)
            ->with('success', 'OTP sent to ' . $mobile . ' (Temporary Admin OTP: 123456)');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mobile' => ['required', 'string', 'min:10', 'max:15'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $mobile = $this->normalizeMobile($validated['mobile']);
        $admin = Admin::query()->where('mobile', $mobile)->first();

        if (! $admin) {
            return back()
                ->withErrors(['mobile' => 'No admin account found with this mobile number.'])
                ->with('otp_sent', true)
                ->with('otp_mobile', $mobile);
        }

        $sessionMobile = $request->session()->get('admin_otp_mobile');
        $sessionOtp = (string) $request->session()->get('admin_otp_code', self::TEMPORARY_ADMIN_OTP);
        $expiresAt = (int) $request->session()->get('admin_otp_expires', now()->addMinutes(10)->timestamp);

        if ($sessionMobile && $sessionMobile !== $mobile) {
            return back()
                ->withErrors(['otp' => 'Mobile number does not match the OTP request.'])
                ->with('otp_sent', true)
                ->with('otp_mobile', $sessionMobile);
        }

        if (now()->timestamp > $expiresAt) {
            return back()
                ->withErrors(['otp' => 'OTP expired. Please request a new OTP.'])
                ->with('otp_sent', false)
                ->with('otp_mobile', $mobile);
        }

        if (! hash_equals($sessionOtp, $validated['otp'])) {
            return back()
                ->withErrors(['otp' => 'Invalid OTP. Please enter 123456.'])
                ->with('otp_sent', true)
                ->with('otp_mobile', $mobile);
        }

        $request->session()->forget(['admin_otp_mobile', 'admin_otp_code', 'admin_otp_expires']);

        Auth::guard('admin')->login($admin, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($validated['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::guard('admin')->attempt([
            $loginField => $validated['username'],
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Invalid admin credentials.',
        ])->withInput(['username' => $validated['username'], 'auth_mode' => 'password']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function normalizeMobile(string $mobile): string
    {
        $digits = preg_replace('/\D+/', '', $mobile) ?? '';

        return strlen($digits) > 10 ? substr($digits, -10) : $digits;
    }
}
