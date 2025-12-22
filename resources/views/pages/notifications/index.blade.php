@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Notifications</h2>
        @if($notifications->where('is_read', false)->count() > 0)
            <button type="button" class="btn btn-outline-primary" id="markAllReadPageBtn">Mark all as read</button>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div class="alert alert-info">
            You have no notifications.
        </div>
    @else
        <div class="list-group" id="notificationsList">
            @foreach($notifications as $notification)
                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-start {{ $notification->is_read ? '' : 'bg-light border-primary' }}" id="notification-{{ $notification->id }}">
                    <div class="ms-2 me-auto">
                        <div class="d-flex align-items-center">
                            @if(!$notification->is_read)
                                <span class="badge bg-primary me-2">New</span>
                            @endif
                            <p class="mb-1">{{ $notification->description }}</p>
                        </div>
                        <small class="text-muted">
                            {{ $notification->creation_date->format('M d, Y') }}
                            @if($notification->type)
                                <span class="badge bg-secondary ms-2">{{ str_replace('_', ' ', $notification->type) }}</span>
                            @endif
                        </small>
                    </div>
                    @if(!$notification->is_read)
                        <button class="btn btn-sm btn-outline-secondary mark-read-btn" data-id="{{ $notification->id }}">
                            Mark as read
                        </button>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>


@endsection
