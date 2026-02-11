@extends('layouts.app')

@section('content')
<style>
    .notifications-header {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 24px;
    }

    .notifications-title {
        font-size: 24px;
        font-weight: 600;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .notification-list {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .notification-item {
        padding: 20px 24px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        gap: 16px;
        align-items: start;
        transition: background 0.2s;
        text-decoration: none;
        color: inherit;
    }

    .notification-item:hover {
        background: #f9fafb;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .notification-icon.pending {
        background: #fef3c7;
        color: #f59e0b;
    }

    .notification-icon.approved {
        background: #d1fae5;
        color: #10b981;
    }

    .notification-icon.rejected {
        background: #fee2e2;
        color: #ef4444;
    }

    .notification-content {
        flex: 1;
    }

    .notification-message {
        font-size: 15px;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .notification-date {
        font-size: 13px;
        color: #9ca3af;
    }

    .notification-arrow {
        color: #d1d5db;
        font-size: 18px;
    }

    .empty-state {
        padding: 60px 24px;
        text-align: center;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.3;
    }
</style>

<div class="notifications-header">
    <h1 class="notifications-title">
        <i class="fas fa-bell"></i>
        Notifications
    </h1>
</div>

<div class="notification-list">
    @forelse($notifications as $notification)
        <a href="{{ $notification['link'] }}" class="notification-item">
            <div class="notification-icon {{ str_replace('request_', '', $notification['type']) }}">
                @if($notification['type'] == 'request_pending')
                    <i class="fas fa-clock"></i>
                @elseif($notification['type'] == 'request_approved')
                    <i class="fas fa-check-circle"></i>
                @else
                    <i class="fas fa-times-circle"></i>
                @endif
            </div>
            <div class="notification-content">
                <div class="notification-message">{{ $notification['message'] }}</div>
                <div class="notification-date">{{ $notification['date']->diffForHumans() }}</div>
            </div>
            <div class="notification-arrow">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
    @empty
        <div class="empty-state">
            <i class="fas fa-bell-slash"></i>
            <p>Aucune notification</p>
        </div>
    @endforelse
</div>
@endsection
