@php
    $authUser = auth()->user();
    $displayName = $authUser?->name ?: ($authUser?->fullname ?? __('Valued Guest'));
    $nameParts = preg_split('/\s+/', trim($displayName));
    $initials = strtoupper(substr($nameParts[0] ?? 'T', 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
    $addressesRoute = Route::has('user.addresses') ? route('user.addresses') : (Route::has('user.shipping.address') ? route('user.shipping.address') : '#');
    $addressesActive = request()->routeIs('user.addresses*') || request()->routeIs('user.shipping.address*');
@endphp

<div class="tsb-sidebar-profile">
    <div class="d-flex align-items-center gap-3">
        <div class="tsb-avatar-medallion">{{ $initials }}</div>
        <div class="min-w-0">
            <span class="tsb-eyebrow d-block" style="color: #F3D58D;">@lang('Member')</span>
            <div class="tsb-sidebar-name text-truncate">{{ $displayName }}</div>
            @if ($authUser?->email)
                <div class="tsb-sidebar-meta text-truncate">{{ $authUser->email }}</div>
            @endif
            @if ($authUser?->phone)
                <div class="tsb-sidebar-meta">{{ $authUser->phone }}</div>
            @endif
        </div>
    </div>
</div>

<ul class="tsb-sidebar-nav">
    <li>
        <a href="{{ route('user.home') }}" class="tsb-sidebar-link {{ request()->routeIs('user.home') || request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="las la-crown"></i>
            <span>@lang('My Account')</span>
        </a>
    </li>

    <li>
        <a href="{{ route('user.orders.all') }}" class="tsb-sidebar-link {{ request()->routeIs('user.orders*') || request()->routeIs('orders.details') ? 'active' : '' }}">
            <i class="las la-shopping-bag"></i>
            <span>@lang('My Orders')</span>
        </a>
    </li>

    <li>
        <a href="{{ $addressesRoute }}" class="tsb-sidebar-link {{ $addressesActive ? 'active' : '' }}">
            <i class="las la-map-marker-alt"></i>
            <span>@lang('Saved Addresses')</span>
        </a>
    </li>

    <li>
        <a href="{{ route('user.profile.setting') }}" class="tsb-sidebar-link {{ request()->routeIs('user.profile.setting') ? 'active' : '' }}">
            <i class="las la-user-edit"></i>
            <span>@lang('Profile Settings')</span>
        </a>
    </li>

    <li>
        <a href="{{ route('user.change.password') }}" class="tsb-sidebar-link {{ request()->routeIs('user.change.password') ? 'active' : '' }}">
            <i class="las la-key"></i>
            <span>@lang('Change Password')</span>
        </a>
    </li>

    <li class="tsb-sidebar-divider" aria-hidden="true"></li>

    <li>
        <form action="{{ route('user.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="tsb-sidebar-link tsb-sidebar-link--logout">
                <i class="las la-sign-out-alt"></i>
                <span>@lang('Sign Out')</span>
            </button>
        </form>
    </li>
</ul>
