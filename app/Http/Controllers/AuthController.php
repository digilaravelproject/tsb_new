<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('templates.basic.user.auth.login', ['pageTitle' => 'Login']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([$field => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('user.home'));
        }

        return back()->withErrors(['email' => 'Invalid credentials provided.'])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('templates.basic.user.auth.register', ['pageTitle' => 'Create Account']);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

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
        $orders = Order::where('user_id', $user->id)->latest()->take(10)->get();

        return view('templates.basic.user.dashboard', [
            'pageTitle' => 'My Account',
            'user' => $user,
            'orders' => $orders,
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
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated.');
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

    public function deleteShippingAddress(): RedirectResponse
    {
        auth()->user()->update(['default_shipping_address' => null]);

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

    public function notificationRead(): JsonResponse
    {
        return response()->json(['status' => true]);
    }
}
