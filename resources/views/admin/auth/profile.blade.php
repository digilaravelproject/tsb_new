@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start admin-profile-grid">
        {{-- Profile Details --}}
        <div class="w-full min-w-0 bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between bg-gradient-to-r from-plum-soft/30 to-surface">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Admin Profile Details</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Update your name, username, email, and OTP mobile number.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30">
                    Account
                </span>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="admin_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Full Name</label>
                        <input id="admin_name" type="text" name="name" value="{{ old('name', $admin->name) }}" required
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>

                    <div>
                        <label for="admin_username" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Username</label>
                        <input id="admin_username" type="text" name="username" value="{{ old('username', $admin->username) }}" required
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                    </div>

                    <div>
                        <label for="admin_email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Email Address</label>
                        <input id="admin_email" type="email" name="email" value="{{ old('email', $admin->email) }}" required
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>

                    <div>
                        <label for="admin_mobile" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Mobile Number (OTP Login)</label>
                        <div class="flex items-stretch gap-2">
                            <span class="inline-flex items-center px-3 rounded-xl border border-[#DEC8C3] bg-canvas/60 text-xs font-semibold text-ink">+91</span>
                            <input id="admin_mobile" type="tel" name="mobile" value="{{ old('mobile', $admin->mobile) }}" required maxlength="15"
                                   placeholder="10-digit mobile"
                                   class="flex-1 min-w-0 rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                        Save Profile Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="w-full min-w-0 bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between bg-gradient-to-r from-plum-soft/30 to-surface">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Change Password</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Verify your current password before setting a new one.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-plum-soft text-plum border border-plum/20">
                    Security
                </span>
            </div>

            <form action="{{ route('admin.profile.password') }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">New Password</label>
                    <input id="new_password" type="password" name="password" required minlength="6"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-ink hover:bg-plum text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .admin-profile-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 1024px) {
            .admin-profile-grid {
                grid-template-columns: 7fr 5fr;
            }
        }
    </style>
@endsection
