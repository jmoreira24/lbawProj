// Notifications functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Pusher if available
    if (typeof Pusher !== 'undefined' && document.getElementById('notificationDropdown')) {
        const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
            cluster: '{{ env("PUSHER_APP_CLUSTER", "eu") }}'
        });

        const channel = pusher.subscribe('customer.{{ Auth::id() }}');
        
        channel.bind('.notification.new', function(data) {
            console.log('New notification:', data);
            showNotificationToast(data.message);
            updateNotificationBadge();
            loadRecentNotifications();
        });
    }

    // Load recent notifications on dropdown open
    document.getElementById('notificationDropdown')?.addEventListener('show.bs.dropdown', function() {
        loadRecentNotifications();
    });

    // Initial load + update badge
    updateNotificationBadge();
    loadRecentNotifications();
});

function showNotificationToast(message) {
    const container = document.getElementById('global-message-container');
    const toast = document.createElement('div');
    toast.className = 'alert alert-info alert-dismissible fade show position-fixed';
    toast.style.cssText = 'top: 80px; right: 20px; z-index: 9999; max-width: 350px;';
    toast.innerHTML = `
        <strong>🔔 New Notification</strong><br>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
}

function updateNotificationBadge() {
    fetch('/notifications/unread-count', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('notification-badge');
            if (badge) {
                badge.textContent = data.count;
                badge.classList.toggle('d-none', data.count === 0);
            }
        });
}

function loadRecentNotifications() {
    fetch('/notifications/recent?limit=5', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const list = document.getElementById('notificationList');
            const empty = document.getElementById('notificationEmpty');
            const footerDivider = list?.querySelector('.notification-footer-divider');
            const footer = list?.querySelector('.notification-footer');
            
            if (!list) return;
            
            // Remove old notification items
            list.querySelectorAll('.notification-item').forEach(el => el.remove());
            
            if (data.notifications.length === 0) {
                empty.textContent = 'No notifications';
                empty.classList.remove('d-none');
                footerDivider?.classList.add('d-none');
                footer?.classList.add('d-none');
            } else {
                empty.classList.add('d-none');
                footerDivider?.classList.remove('d-none');
                footer?.classList.remove('d-none');
                
                // Insert notifications before the footer divider
                data.notifications.forEach(n => {
                    const li = document.createElement('li');
                    li.className = 'notification-item';
                    li.innerHTML = `
                        <a class="dropdown-item small ${n.is_read ? '' : 'fw-bold'}" href="/notifications">
                            ${n.description.substring(0, 50)}${n.description.length > 50 ? '...' : ''}
                        </a>
                    `;
                    footerDivider.before(li);
                });
            }
        });
}

// Mark all as read - header button
document.addEventListener('click', function(e) {
    const btn = e.target.closest('#markAllReadBtn');
    if (!btn) return;
    
    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();
    
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateNotificationBadge();
            loadRecentNotifications();
            
            // If on notifications page, update the page content too
            const pageMarkAllBtn = document.getElementById('markAllReadPageBtn');
            if (pageMarkAllBtn) {
                document.querySelectorAll('.list-group-item').forEach(item => {
                    item.classList.remove('bg-light', 'border-primary');
                    const badge = item.querySelector('.badge.bg-primary');
                    if (badge) badge.remove();
                    const readBtn = item.querySelector('.mark-read-btn');
                    if (readBtn) readBtn.remove();
                });
                pageMarkAllBtn.classList.add('d-none');
            }
        }
    });
}, true);

// Mark all as read - page button (notifications page only)
document.addEventListener('click', function(e) {
    const btn = e.target.closest('#markAllReadPageBtn');
    if (!btn) return;
    
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Update all items on page
            document.querySelectorAll('.list-group-item').forEach(item => {
                item.classList.remove('bg-light', 'border-primary');
                const badge = item.querySelector('.badge.bg-primary');
                if (badge) badge.remove();
                const readBtn = item.querySelector('.mark-read-btn');
                if (readBtn) readBtn.remove();
            });
            // Hide the mark all button
            btn.classList.add('d-none');
            // Update header badge
            updateNotificationBadge();
        }
    });
});

// Mark individual notifications as read on notifications page
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.mark-read-btn');
    if (!btn) return;
    
    const id = btn.dataset.id;
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch(`/notifications/${id}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const item = document.getElementById(`notification-${id}`);
            if (item) {
                item.classList.remove('bg-light', 'border-primary');
                const badge = item.querySelector('.badge.bg-primary');
                if (badge) badge.remove();
                btn.remove();
            }
            updateNotificationBadge();
        }
    });
});
