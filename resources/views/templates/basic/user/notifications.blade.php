@extends('Template::layouts.user')
@section('panel')
    @if ($notifications->count())
        <div class="tsb-card">
            <div class="tsb-card-header">
                <h2 class="tsb-card-title tsb-serif">@lang('Recent Notifications')</h2>
                <span class="tsb-badge tsb-badge--gold">
                    {{ $notifications->total() }} @lang('Total')
                </span>
            </div>
            <div class="tsb-card-body p-0">
                <ul class="tsb-notification-list list-unstyled m-0">
                    @foreach ($notifications as $notification)
                        <li class="tsb-notification-item {{ $notification->is_read ? 'is-read' : 'is-unread' }}">
                            <a href="{{ route('user.notification.read', encrypt($notification->id)) }}" class="tsb-notification-link" aria-label="{{ __($notification->title) }}"></a>
                            <div class="tsb-notification-left">
                                <div class="tsb-notification-icon">
                                    <i class="las la-bell"></i>
                                </div>
                                <div class="tsb-notification-content">
                                    <p class="tsb-notification-title mb-1">
                                        {{ $notifications->firstItem() + $loop->index }}.
                                        {{ __($notification->title) }}
                                    </p>
                                    <small class="tsb-notification-time">
                                        <i class="las la-clock me-1"></i>{{ showDateTime($notification->created_at, 'd M, Y h:i A') }}
                                    </small>
                                </div>
                            </div>
                            <div class="tsb-notification-right">
                                @if (!$notification->is_read)
                                    <span class="tsb-badge tsb-badge--gold">@lang('New')</span>
                                @endif
                                <span class="tsb-notification-arrow"><i class="las la-angle-right"></i></span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @if ($notifications->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ paginateLinks($notifications) }}
            </div>
        @endif
    @else
        <div class="tsb-card">
            <div class="tsb-card-body text-center py-5">
                <i class="las la-bell-slash d-block mb-2" style="font-size: 2.5rem; color: #8E6210;"></i>
                <h3 class="tsb-serif mb-1" style="color: #590018; font-size: 1.55rem;">@lang('No Notifications Yet')</h3>
                <p class="text-muted small mb-0">{{ __($emptyMessage ?? 'You have no notifications at the moment.') }}</p>
            </div>
        </div>
    @endif
@endsection

@push('style')
    <style>
        .tsb-notification-list {
            display: flex;
            flex-direction: column;
        }

        .tsb-notification-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid #EAD8D4;
            transition: background-color 0.2s ease;
        }

        .tsb-notification-item:last-child {
            border-bottom: none;
        }

        .tsb-notification-item.is-unread {
            background-color: #FFF5F3;
        }

        .tsb-notification-item.is-read {
            background-color: #FFFFFF;
        }

        .tsb-notification-item:hover {
            background-color: #FDF7F5;
        }

        .tsb-notification-link {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .tsb-notification-left {
            display: flex;
            align-items: flex-start;
            gap: 0.95rem;
            min-width: 0;
        }

        .tsb-notification-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid #EAD8D4;
            background-color: #FFFFFF;
            color: #78051F;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .tsb-notification-item.is-unread .tsb-notification-icon {
            background-color: #78051F;
            border-color: #78051F;
            color: #FFFFFF;
        }

        .tsb-notification-title {
            color: #23181C;
            font-weight: 500;
            font-size: 0.95rem;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tsb-notification-item.is-unread .tsb-notification-title {
            color: #590018;
            font-weight: 600;
        }

        .tsb-notification-time {
            display: inline-flex;
            align-items: center;
            color: #6B535A;
            font-size: 0.8rem;
        }

        .tsb-notification-right {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            flex-shrink: 0;
        }

        .tsb-notification-arrow {
            color: #78051F;
            font-size: 1.05rem;
        }

        @media (max-width: 575px) {
            .tsb-notification-item {
                padding: 1rem 1.1rem;
                gap: 0.75rem;
            }

            .tsb-notification-title {
                font-size: 0.88rem;
            }
        }
    </style>
@endpush
