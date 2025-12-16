@extends('layouts.app')

@section('title', 'Notifications')

@push('styles')
<style>
    .notification-item {
        transition: background-color 0.2s;
    }
    .notification-item:hover {
        background-color: #f8f9fa;
    }
    .notification-unread {
        background-color: #e7f3ff;
        border-left: 4px solid #0d6efd;
    }
    .notification-badge {
        font-size: 0.75rem;
    }
</style>
@endpush

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Notifications</h4>
        
        @if($notifications->where('is_read', false)->count() > 0)
            <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    Mark All as Read
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($notifications->count() === 0)
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> You have no notifications.
        </div>
    @else
        <div class="list-group">
            @foreach($notifications as $notification)
                <div class="list-group-item notification-item {{ !$notification->is_read ? 'notification-unread' : '' }}">
                    <div class="d-flex w-100 justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            @if($notification->customerNotification)
                                @php
                                    $icon = match($notification->customerNotification->type) {
                                        'product_on_cart_price_change' => 'bi-tag',
                                        'product_in_wishlist_available' => 'bi-heart',
                                        'account_blocked' => 'bi-lock',
                                        'account_unblocked' => 'bi-unlock',
                                        default => 'bi-bell'
                                    };
                                    
                                    $badgeClass = match($notification->customerNotification->type) {
                                        'product_on_cart_price_change' => 'bg-warning',
                                        'product_in_wishlist_available' => 'bg-success',
                                        'account_blocked' => 'bg-danger',
                                        'account_unblocked' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                
                                <span class="badge {{ $badgeClass }} me-2">
                                    <i class="{{ $icon }}"></i>
                                    {{ ucwords(str_replace('_', ' ', $notification->customerNotification->type)) }}
                                </span>
                            @elseif($notification->buyerNotification)
                                @php
                                    $icon = match($notification->buyerNotification->type) {
                                        'payment_approved' => 'bi-check-circle',
                                        'order_processing' => 'bi-hourglass-split',
                                        'order_ready_for_shipment' => 'bi-box-seam',
                                        'order_shipped' => 'bi-truck',
                                        'order_delivered' => 'bi-check-circle-fill',
                                        'order_cancelled' => 'bi-x-circle',
                                        default => 'bi-bell'
                                    };
                                    
                                    $badgeClass = match($notification->buyerNotification->type) {
                                        'payment_approved', 'order_delivered' => 'bg-success',
                                        'order_processing', 'order_ready_for_shipment' => 'bg-info',
                                        'order_shipped' => 'bg-primary',
                                        'order_cancelled' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                
                                <span class="badge {{ $badgeClass }} me-2">
                                    <i class="{{ $icon }}"></i>
                                    {{ ucwords(str_replace('_', ' ', $notification->buyerNotification->type)) }}
                                </span>
                            @endif
                            
                            <p class="mb-1">{{ $notification->description }}</p>
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> {{ $notification->creation_date->format('d M Y') }}
                            </small>
                        </div>
                        
                        @if(!$notification->is_read)
                            <div class="ms-3">
                                <button 
                                    class="btn btn-sm btn-outline-secondary mark-read-btn" 
                                    data-notification-id="{{ $notification->id }}">
                                    Mark as Read
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.mark-read-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const notificationId = this.dataset.notificationId;
            
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });
});
</script>
@endpush
@endsection
