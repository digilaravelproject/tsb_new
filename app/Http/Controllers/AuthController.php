<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Mail\PasswordResetMail;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('templates.basic.user.auth.login', ['pageTitle' => 'Login']);
    }

    public function login(Request $request): RedirectResponse
    {
        if (! $request->filled('username') && $request->filled('email')) {
            $request->merge(['username' => $request->input('email')]);
        }

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($credentials['username']);
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $guestSessionId = $request->session()->getId();

        if (Auth::attempt([$field => $loginValue, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            app(\App\Services\CartService::class)->mergeGuestCart($guestSessionId, auth()->id());

            return redirect()->intended(route('user.home'));
        }

        if ($field === 'phone') {
            $digits = preg_replace('/\D+/', '', $loginValue);
            if (strlen($digits) >= 10) {
                $normalizedPhone = substr($digits, -10);
                if ($normalizedPhone !== $loginValue && Auth::attempt(['phone' => $normalizedPhone, 'password' => $credentials['password']], $request->boolean('remember'))) {
                    $request->session()->regenerate();
                    app(\App\Services\CartService::class)->mergeGuestCart($guestSessionId, auth()->id());

                    return redirect()->intended(route('user.home'));
                }
            }
        }

        return back()->withErrors(['username' => 'Invalid email/phone or password.'])->onlyInput('username');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $otpChannel = Setting::getValue('otp_channel', 'email');
        if (! in_array($otpChannel, ['email', 'sms', 'both'], true)) {
            $otpChannel = 'email';
        }

        if ($request->filled('login')) {
            $loginInput = trim((string) $request->input('login'));
            if (! $request->filled('email') && filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
                $request->merge(['email' => $loginInput]);
            } elseif (! $request->filled('mobile')) {
                $request->merge(['mobile' => $loginInput]);
            }
        }

        if ($otpChannel === 'email') {
            $request->validate([
                'email' => ['required', 'email', 'max:150'],
            ]);
        } elseif ($otpChannel === 'sms') {
            $request->validate([
                'mobile' => ['required', 'string', 'min:10', 'max:15'],
            ]);
        } else {
            $request->validate([
                'email' => ['nullable', 'required_without:mobile', 'email', 'max:150'],
                'mobile' => ['nullable', 'required_without:email', 'string', 'min:10', 'max:15'],
            ]);
        }

        $email = $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null;
        $mobile = null;

        if ($request->filled('mobile') && in_array($otpChannel, ['sms', 'both'], true)) {
            $digits = preg_replace('/\D+/', '', (string) $request->input('mobile'));
            if (strlen($digits) < 10) {
                return back()->withErrors(['mobile' => 'Please enter a valid 10-digit mobile number.'])->withInput();
            }
            $mobile = substr($digits, -10);
        }

        $user = User::query()
            ->when($email, fn ($q) => $q->where('email', $email))
            ->when($mobile, function ($q) use ($email, $mobile, $request) {
                $method = $email ? 'orWhere' : 'where';
                $q->{$method}(function ($sub) use ($mobile, $request) {
                    $sub->where('phone', $mobile)
                        ->orWhere('phone', $request->input('mobile'));
                });
            })
            ->first();

        $smsDriver = Setting::getValue('sms_driver', config('services.sms.driver', 'log'));
        $useLocalLogOtp = app()->environment('local') && $otpChannel === 'sms' && $smsDriver === 'log';
        $otp = $useLocalLogOtp ? '123456' : (string) random_int(100000, 999999);

        if ($useLocalLogOtp) {
            Log::info('[OTP][local-log] Generated local SMS OTP', [
                'mobile' => $mobile,
                'otp' => $otp,
            ]);
        }

        $emailSent = false;
        if ($email && in_array($otpChannel, ['email', 'both'], true)) {
            try {
                Mail::to($email)->send(new OtpMail($otp, (string) gs('site_name', 'The Secret Boutique')));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error('Failed to send OTP email: ' . $e->getMessage(), ['email' => $email]);
                if (! $mobile || $otpChannel === 'email') {
                    return back()->withErrors(['email' => 'Unable to send OTP email right now. Please try again.'])->withInput();
                }
            }
        }

        if ($mobile && in_array($otpChannel, ['sms', 'both'], true) && $smsDriver !== 'log') {
            app(SmsService::class)->send(
                '91' . $mobile,
                "Dear user, Your OTP for login is {$otp}. Do not share this OTP with anyone. THE SECRET BOUTIQUE",
                Setting::getValue('sms_dlt_template_id', '')
            );
        }

        session([
            'user_otp_id' => $user?->id,
            'user_otp_email' => $emailSent ? $email : null,
            'user_otp_mobile' => $mobile,
            'user_otp_channel' => $otpChannel,
            'user_otp_hash' => Hash::make($otp),
            'user_otp_attempts' => 0,
            'user_otp_expires' => now()->addMinutes(5)->timestamp,
        ]);

        $message = match (true) {
            $emailSent && $mobile !== null => 'OTP sent successfully to your email and mobile number.',
            $emailSent => 'OTP sent successfully to your email address.',
            default => 'OTP sent successfully to your mobile number.',
        };

        return redirect()->route('user.otp.form')->with('success', $message);
    }

    public function showOtpForm(): View
    {
        return view('templates.basic.user.auth.otp', ['pageTitle' => 'Verify OTP']);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $otpSessionKeys = [
            'user_otp_id',
            'user_otp_email',
            'user_otp_mobile',
            'user_otp_channel',
            'user_otp_hash',
            'user_otp_attempts',
            'user_otp_expires',
        ];

        $userId = session('user_otp_id');
        $otpEmail = session('user_otp_email');
        $otpMobile = session('user_otp_mobile');
        $otpHash = session('user_otp_hash');
        $expiresAt = session('user_otp_expires');
        $attempts = (int) session('user_otp_attempts', 0);

        if ((! $userId && ! $otpEmail && ! $otpMobile) || ! $otpHash || ! $expiresAt) {
            return redirect()->route('user.login')->withErrors(['otp' => 'OTP session expired. Please request a new OTP.']);
        }

        if (now()->timestamp > (int) $expiresAt) {
            session()->forget($otpSessionKeys);

            return redirect()->route('user.login')->withErrors(['otp' => 'OTP has expired. Please request a new OTP.']);
        }

        if (! Hash::check((string) $request->input('otp'), (string) $otpHash)) {
            $attempts++;
            if ($attempts >= 5) {
                session()->forget($otpSessionKeys);

                return redirect()->route('user.login')->withErrors(['otp' => 'Too many invalid OTP attempts. Please request a new OTP.']);
            }
            session(['user_otp_attempts' => $attempts]);

            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        $user = $userId ? User::find($userId) : null;
        if (! $user && $otpEmail) {
            $user = User::where('email', $otpEmail)->first();
        }
        if (! $user && $otpMobile) {
            $user = User::where('phone', $otpMobile)->first();
        }

        if (! $user) {
            if ($otpEmail) {
                $user = User::create([
                    'name' => Str::before($otpEmail, '@') ?: 'Customer',
                    'email' => $otpEmail,
                    'phone' => $otpMobile,
                    'password' => Hash::make(Str::random(24)),
                ]);
            } elseif ($otpMobile) {
                $user = User::create([
                    'name' => 'Customer ' . substr($otpMobile, -4),
                    'phone' => $otpMobile,
                    'email' => "user_{$otpMobile}@thesecretboutique.in",
                    'password' => Hash::make(Str::random(24)),
                ]);
            }
        }

        if (! $user) {
            session()->forget($otpSessionKeys);

            return redirect()->route('user.login')->withErrors(['otp' => 'Account not found. Please try again.']);
        }

        $guestSessionId = $request->session()->getId();
        Auth::login($user);
        $request->session()->regenerate();
        session()->forget($otpSessionKeys);
        app(\App\Services\CartService::class)->mergeGuestCart($guestSessionId, auth()->id());

        return redirect()->intended(route('user.home'));
    }

    public function showRegister(): View
    {
        return view('templates.basic.user.auth.register', ['pageTitle' => 'Create Account']);
    }

    public function register(Request $request): RedirectResponse
    {
        if (! $request->filled('name') && ($request->filled('firstname') || $request->filled('lastname'))) {
            $request->merge([
                'name' => trim($request->input('firstname', '') . ' ' . $request->input('lastname', '')),
            ]);
        }

        $loginMode = Setting::getValue('user_login_mode', 'otp_only');
        $isOtpOnly = $loginMode === 'otp_only';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => [$isOtpOnly ? 'required' : 'nullable', 'string', 'min:10', 'max:20'],
            'password' => [$isOtpOnly ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
        ]);

        $phone = null;
        if (! empty($validated['phone'])) {
            $digits = preg_replace('/\D+/', '', (string) $validated['phone']);
            $phone = strlen($digits) >= 10 ? substr($digits, -10) : $validated['phone'];

            if (User::where('phone', $phone)->exists()) {
                return back()->withErrors(['phone' => 'An account with this mobile number already exists. Please login with OTP.'])->withInput();
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $phone,
            'password' => Hash::make(! empty($validated['password']) ? $validated['password'] : \Illuminate\Support\Str::random(24)),
        ]);

        if ($isOtpOnly && ($phone || $user->email)) {
            $request->merge([
                'mobile' => $phone,
                'email' => $user->email,
            ]);

            return $this->sendOtp($request);
        }

        $guestSessionId = $request->session()->getId();
        Auth::login($user);
        $request->session()->regenerate();
        app(\App\Services\CartService::class)->mergeGuestCart($guestSessionId, auth()->id());

        return redirect()->route('user.home')->with('success', 'Welcome to The Secret Boutique!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $baseQuery = Order::where('user_id', $user->id);

        $order = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('order_status', 'pending')->count(),
            'processing' => (clone $baseQuery)->where('order_status', 'processing')->count(),
            'dispatched' => (clone $baseQuery)->where('order_status', 'dispatched')->count(),
            'delivered' => (clone $baseQuery)->where('order_status', 'delivered')->count(),
            'canceled' => (clone $baseQuery)->whereIn('order_status', ['cancelled', 'canceled'])->count(),
        ];

        $recentOrders = Order::where('user_id', $user->id)
            ->with('items')
            ->latest()
            ->take(5)
            ->get();

        $addresses = $user->addresses()->get();

        return view('templates.basic.user.dashboard', [
            'pageTitle' => 'My Account',
            'user' => $user,
            'order' => $order,
            'recentOrders' => $recentOrders,
            'latestOrders' => $recentOrders,
            'addresses' => $addresses,
        ]);
    }

    public function orders(?string $status = null): View
    {
        $query = Order::where('user_id', auth()->id())->with('items')->latest();
        if ($status && $status !== 'all') {
            $mapped = $status === 'canceled' ? 'cancelled' : ($status === 'completed' ? 'delivered' : $status);
            $query->where('order_status', $mapped);
        }

        $orders = $query->paginate(12);

        return view('templates.basic.user.orders.index', [
            'pageTitle' => 'My Orders',
            'orders' => $orders,
        ]);
    }

    public function orderDetails(string $orderNumber): View
    {
        $order = Order::where('user_id', auth()->id())
            ->where('order_number', $orderNumber)
            ->with(['items.product', 'shippingMethod'])
            ->firstOrFail();

        return view('templates.basic.user.orders.details', [
            'pageTitle' => 'Order #' . $order->order_number,
            'order' => $order,
        ]);
    }

    public function profile(): View
    {
        return view('templates.basic.user.profile_setting', [
            'pageTitle' => 'Profile Settings',
            'user' => auth()->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated.');
    }

    public function shippingAddresses(): View
    {
        $user = auth()->user();
        $addresses = $user->addresses()->get();

        return view('templates.basic.user.shipping_address', [
            'pageTitle' => 'Saved Addresses',
            'user' => $user,
            'addresses' => $addresses,
        ]);
    }

    public function saveShippingAddress(Request $request, ?int $id = null): RedirectResponse
    {
        $user = auth()->user();

        if (! $request->filled('name') && ($request->filled('firstname') || $request->filled('lastname'))) {
            $request->merge(['name' => trim($request->input('firstname', '') . ' ' . $request->input('lastname', ''))]);
        }
        if (! $request->filled('phone') && $request->filled('mobile')) {
            $request->merge(['phone' => $request->input('mobile')]);
        }

        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'zip' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:80'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $hasExisting = $user->addresses()->exists();
        $isDefault = $request->boolean('is_default') || ! $hasExisting;

        $addressRecord = $id
            ? $user->addresses()->findOrFail($id)
            : new UserAddress(['user_id' => $user->id]);

        if ($isDefault) {
            $user->addresses()
                ->when($addressRecord->exists, fn ($q) => $q->where('id', '!=', $addressRecord->id))
                ->update(['is_default' => false]);
        }

        $addressRecord->fill([
            'label' => ! empty($validated['label']) ? $validated['label'] : 'Home',
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'zip' => $validated['zip'],
            'country' => ! empty($validated['country']) ? $validated['country'] : 'India',
            'is_default' => $isDefault,
        ]);
        $addressRecord->user_id = $user->id;
        $addressRecord->save();

        if ($isDefault) {
            $user->update([
                'default_shipping_address' => [
                    'name' => $addressRecord->name,
                    'mobile' => $addressRecord->phone,
                    'email' => $addressRecord->email,
                    'address' => $addressRecord->address,
                    'city' => $addressRecord->city,
                    'state' => $addressRecord->state,
                    'zip' => $addressRecord->zip,
                    'country' => $addressRecord->country,
                ],
            ]);
        }

        return back()->with('success', $id ? 'Address updated successfully.' : 'Address saved successfully.');
    }

    public function setDefaultShippingAddress(int $id): RedirectResponse
    {
        $user = auth()->user();
        $address = $user->addresses()->findOrFail($id);

        $user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        $user->update([
            'default_shipping_address' => [
                'name' => $address->name,
                'mobile' => $address->phone,
                'email' => $address->email,
                'address' => $address->address,
                'city' => $address->city,
                'state' => $address->state,
                'zip' => $address->zip,
                'country' => $address->country,
            ],
        ]);

        return back()->with('success', 'Default shipping address updated.');
    }

    public function changePassword(): View
    {
        return view('templates.basic.user.password', ['pageTitle' => 'Change Password']);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        auth()->user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function deleteShippingAddress(?int $id = null): RedirectResponse
    {
        $user = auth()->user();

        if ($id !== null) {
            $address = $user->addresses()->findOrFail($id);
            $wasDefault = $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $nextDefault = $user->addresses()->first();
                if ($nextDefault) {
                    $nextDefault->update(['is_default' => true]);
                    $user->update([
                        'default_shipping_address' => [
                            'name' => $nextDefault->name,
                            'mobile' => $nextDefault->phone,
                            'email' => $nextDefault->email,
                            'address' => $nextDefault->address,
                            'city' => $nextDefault->city,
                            'state' => $nextDefault->state,
                            'zip' => $nextDefault->zip,
                            'country' => $nextDefault->country,
                        ],
                    ]);
                } else {
                    $user->update(['default_shipping_address' => null]);
                }
            }
        } else {
            $user->update(['default_shipping_address' => null]);
        }

        return back()->with('success', 'Shipping address removed.');
    }

    public function checkUser(Request $request): JsonResponse
    {
        $exists = User::where('email', $request->input('email'))->exists();

        return response()->json(['exists' => $exists]);
    }

    public function dataSubmit(Request $request): RedirectResponse
    {
        return $this->updateProfile($request);
    }

    public function socialLogin(): RedirectResponse
    {
        return redirect()->route('user.login')->with('info', 'Please sign in with your email and password.');
    }

    public function passwordRequest(): View
    {
        return view('templates.basic.user.auth.passwords.email', ['pageTitle' => 'Reset Password']);
    }

    public function sendResetEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['required', 'string'],
        ]);

        $value = trim($validated['value']);
        $digits = preg_replace('/\D+/', '', $value);
        $normalizedPhone = strlen($digits) >= 10 ? substr($digits, -10) : null;

        $user = User::where('email', $value)
            ->orWhere('phone', $value)
            ->when($normalizedPhone, fn ($q) => $q->orWhere('phone', $normalizedPhone))
            ->first();

        if (! $user) {
            return back()->withErrors(['value' => 'No account found with this email or mobile number.'])->withInput();
        }

        if (! $user->email) {
            return back()->withErrors(['value' => 'No email address is associated with this account. Please sign in with OTP.'])->withInput();
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('user.password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        try {
            Mail::to($user->email)->send(new PasswordResetMail(
                resetUrl: $resetUrl,
                token: $token,
                userName: $user->name ?: 'Valued Guest',
                siteName: (string) gs('site_name', 'The Secret Boutique'),
            ));
        } catch (\Throwable $e) {
            Log::error('Failed to send password reset email: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            return back()->withErrors(['value' => 'Unable to send password reset email right now. Please try again later.'])->withInput();
        }

        return back()->with('status', 'Password reset instructions have been sent to your email.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('templates.basic.user.auth.passwords.reset', [
            'pageTitle' => 'Set New Password',
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (! $record || ! Hash::check($validated['token'], (string) $record->token)) {
            return back()->withErrors(['email' => 'This password reset token is invalid.'])->withInput(['email' => $validated['email']]);
        }

        if (\Illuminate\Support\Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

            return back()->withErrors(['email' => 'This password reset link has expired. Please request a new one.']);
        }

        $user = User::where('email', $validated['email'])->first();
        if (! $user) {
            return back()->withErrors(['email' => 'We could not find a user with that email address.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('user.login')->with('success', 'Your password has been reset. Please sign in.');
    }

    public function notificationRead(): JsonResponse
    {
        return response()->json(['status' => true]);
    }
}
