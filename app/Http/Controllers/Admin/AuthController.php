<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Setting;
use App\Services\AddressService;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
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

        $smsDriver = Setting::getValue('sms_driver', 'log');
        $useLocalLogOtp = app()->environment('local') && $smsDriver === 'log';
        $otp = $useLocalLogOtp ? '123456' : (string) random_int(100000, 999999);

        if ($useLocalLogOtp) {
            Log::info('[AdminOTP][local-log] Generated local admin SMS OTP', [
                'mobile' => $mobile,
                'otp' => $otp,
            ]);
        }

        $smsSent = true;
        if ($smsDriver !== 'log') {
            try {
                $smsSent = app(SmsService::class)->send(
                    '91'.$mobile,
                    "Your Admin Login OTP is {$otp}. Do not share this OTP with anyone. THE SECRET BOUTIQUE",
                    Setting::getValue('sms_dlt_template_id', '')
                );
            } catch (\Throwable $e) {
                Log::error('Admin OTP SMS failed', ['mobile' => $mobile, 'error' => $e->getMessage()]);
                $smsSent = false;
            }
        }

        if (! $smsSent) {
            return back()
                ->withErrors(['mobile' => 'Unable to send OTP SMS right now. Please check SMS settings.'])
                ->withInput(['mobile' => $validated['mobile'], 'auth_mode' => 'otp']);
        }

        $request->session()->put([
            'admin_otp_mobile' => $mobile,
            'admin_otp_hash' => Hash::make($otp),
            'admin_otp_expires' => now()->addMinutes(10)->timestamp,
            'admin_otp_attempts' => 0,
        ]);

        $flashMessage = $useLocalLogOtp
            ? 'OTP sent to '.$mobile.' (Local Dev OTP: 123456)'
            : 'OTP sent to '.$mobile.'.';

        return back()
            ->with('otp_sent', true)
            ->with('otp_mobile', $mobile)
            ->with('success', $flashMessage);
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

        $otpSessionKeys = ['admin_otp_mobile', 'admin_otp_hash', 'admin_otp_expires', 'admin_otp_attempts'];
        $sessionMobile = $request->session()->get('admin_otp_mobile');
        $sessionHash = $request->session()->get('admin_otp_hash');
        $expiresAt = $request->session()->get('admin_otp_expires');
        $attempts = (int) $request->session()->get('admin_otp_attempts', 0);

        if (! $sessionMobile || ! $sessionHash || ! $expiresAt) {
            $request->session()->forget($otpSessionKeys);

            return back()
                ->withErrors(['otp' => 'OTP session expired. Please request a new OTP.'])
                ->with('otp_sent', false)
                ->with('otp_mobile', $mobile);
        }

        if ($sessionMobile !== $mobile) {
            return back()
                ->withErrors(['otp' => 'Mobile number does not match the OTP request.'])
                ->with('otp_sent', true)
                ->with('otp_mobile', $sessionMobile);
        }

        if (now()->timestamp > (int) $expiresAt) {
            $request->session()->forget($otpSessionKeys);

            return back()
                ->withErrors(['otp' => 'OTP expired. Please request a new OTP.'])
                ->with('otp_sent', false)
                ->with('otp_mobile', $mobile);
        }

        if ($attempts >= 5) {
            $request->session()->forget($otpSessionKeys);

            return back()
                ->withErrors(['otp' => 'Too many invalid OTP attempts. Please request a new OTP.'])
                ->with('otp_sent', false)
                ->with('otp_mobile', $mobile);
        }

        if (! Hash::check($validated['otp'], (string) $sessionHash)) {
            $attempts++;
            if ($attempts >= 5) {
                $request->session()->forget($otpSessionKeys);

                return back()
                    ->withErrors(['otp' => 'Too many invalid OTP attempts. Please request a new OTP.'])
                    ->with('otp_sent', false)
                    ->with('otp_mobile', $mobile);
            }

            $request->session()->put('admin_otp_attempts', $attempts);

            return back()
                ->withErrors(['otp' => 'Invalid OTP. Please try again.'])
                ->with('otp_sent', true)
                ->with('otp_mobile', $mobile);
        }

        $request->session()->forget($otpSessionKeys);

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

    public function profile(): View
    {
        return view('admin.auth.profile', [
            'pageTitle' => 'Admin Profile & Security',
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:admins,username,'.$admin->id],
            'email' => ['required', 'email', 'max:150', 'unique:admins,email,'.$admin->id],
            'mobile' => ['required', 'string', 'min:10', 'max:20'],
        ]);

        $mobile = $this->normalizeMobile($validated['mobile']);
        if (strlen($mobile) !== 10) {
            return back()->withErrors(['mobile' => 'Please enter a valid 10-digit mobile number.'])->withInput();
        }

        if (Admin::query()->where('mobile', $mobile)->where('id', '!=', $admin->id)->exists()) {
            return back()->withErrors(['mobile' => 'This mobile number is already linked to another admin account.'])->withInput();
        }

        try {
            $admin->update([
                'name' => trim($validated['name']),
                'username' => trim($validated['username']),
                'email' => strtolower(trim($validated['email'])),
                'mobile' => $mobile,
            ]);

            return back()->with('success', 'Admin profile updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Admin profile update failed', ['admin_id' => $admin->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update profile. Please try again.');
        }
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        try {
            $admin->update([
                'password' => $validated['password'],
            ]);

            return back()->with('success', 'Admin password updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Admin password update failed', ['admin_id' => $admin->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not update password. Please try again.');
        }
    }

    private function normalizeMobile(string $mobile): string
    {
        return AddressService::normalizePhone($mobile);
    }
}
