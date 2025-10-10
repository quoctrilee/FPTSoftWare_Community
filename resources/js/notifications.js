// Load notifications
function loadNotifications() {
    fetch('/notifications')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('notifications-container');
            if (data.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-gray-500 py-4">
                        <p>Chưa có thông báo nào</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = data.map(notification => {
                const isRead = notification.read_at !== null;
                const bgClass = isRead ? 'bg-white' : 'bg-blue-50';
                
                // Get sender info
                const senderUsername = notification.sender ? notification.sender.username : 'Ai đó';
                const senderAvatar = notification.sender && notification.sender.profile_picture 
                    ? `/storage/${notification.sender.profile_picture}` 
                    : '/api/placeholder/40/40';

                const message = notification.message;
                const url = notification.url;
                const timeAgo = getTimeAgo(notification.created_at);

                return `
                    <div class="notification-item ${bgClass} p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition cursor-pointer"
                         data-notification-id="${notification.id}"
                         data-url="${url}">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <img src="${senderAvatar}" alt="${senderUsername}" class="w-10 h-10 rounded-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm ${isRead ? 'text-gray-600' : 'text-gray-900 font-semibold'}">
                                    ${message}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">${timeAgo}</p>
                            </div>
                            ${!isRead ? '<div class="flex-shrink-0"><div class="w-2 h-2 bg-blue-600 rounded-full"></div></div>' : ''}
                        </div>
                    </div>
                `;
            }).join('');

            // Add click handlers to notifications
            document.querySelectorAll('.notification-item').forEach(item => {
                item.addEventListener('click', function() {
                    const notificationId = this.dataset.notificationId;
                    const url = this.dataset.url;
                    
                    // Mark as read
                    markNotificationAsRead(notificationId);
                    
                    // Navigate to URL
                    if (url && url !== '#') {
                        window.location.href = url;
                    }
                });
            });
        })
        .catch(error => {
            console.error('Error loading notifications:', error);
            document.getElementById('notifications-container').innerHTML = `
                <div class="text-center text-red-500 py-4">
                    <p>Không thể tải thông báo</p>
                </div>
            `;
        });
}

// Get time ago string
function getTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    if (seconds < 60) return 'Vừa xong';
    if (seconds < 3600) return Math.floor(seconds / 60) + ' phút trước';
    if (seconds < 86400) return Math.floor(seconds / 3600) + ' giờ trước';
    if (seconds < 604800) return Math.floor(seconds / 86400) + ' ngày trước';
    return date.toLocaleDateString('vi-VN');
}

// Mark notification as read
function markNotificationAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Reload notifications to update UI
            loadNotifications();
        }
    })
    .catch(error => console.error('Error marking notification as read:', error));
}

// Mark all notifications as read
document.addEventListener('DOMContentLoaded', function() {
    // Load notifications on page load
    loadNotifications();

    // Reload notifications every 30 seconds
    setInterval(loadNotifications, 30000);

    // Mark all as read button
    const markAllReadBtn = document.getElementById('mark-all-read');
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    loadNotifications();
                }
            })
            .catch(error => console.error('Error marking all as read:', error));
        });
    }
});
