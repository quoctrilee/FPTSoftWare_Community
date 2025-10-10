// Notifications Page - Load and manage notifications with delete functionality
let currentPage = 1;
let isLoading = false;
let hasMorePages = true;

// Load notifications for the page
function loadNotificationsPage(page = 1) {
    if (isLoading) return;
    
    isLoading = true;
    const listContainer = document.getElementById('notifications-list');
    
    if (page === 1) {
        listContainer.innerHTML = `
            <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                <p>Đang tải thông báo...</p>
            </div>
        `;
    }

    fetch(`/notifications?page=${page}`)
        .then(response => response.json())
        .then(data => {
            isLoading = false;
            
            if (data.length === 0) {
                if (page === 1) {
                    // Show empty state
                    listContainer.innerHTML = '';
                    document.getElementById('empty-state').classList.remove('hidden');
                } else {
                    // No more pages
                    hasMorePages = false;
                    document.getElementById('load-more-container').classList.add('hidden');
                }
                return;
            }

            // Hide empty state
            document.getElementById('empty-state').classList.add('hidden');

            const notificationsHTML = data.map(notification => {
                const isRead = notification.read_at !== null;
                const bgClass = isRead ? 'bg-white' : 'bg-blue-50';
                
                const senderUsername = notification.sender ? notification.sender.username : 'Ai đó';
                const senderAvatar = notification.sender && notification.sender.profile_picture 
                    ? `/storage/${notification.sender.profile_picture}` 
                    : '/api/placeholder/40/40';

                const message = notification.message;
                const url = notification.url;
                const timeAgo = getTimeAgoPage(notification.created_at);

                return `
                    <div class="notification-card ${bgClass} rounded-lg shadow hover:shadow-md transition"
                         data-notification-id="${notification.id}">
                        <div class="flex items-start p-4">
                            <div class="flex-shrink-0 mr-4">
                                <img src="${senderAvatar}" alt="${senderUsername}" 
                                     class="w-12 h-12 rounded-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0 cursor-pointer notification-content" data-url="${url}">
                                <p class="text-sm ${isRead ? 'text-gray-600' : 'text-gray-900 font-semibold'}">
                                    ${message}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">${timeAgo}</p>
                            </div>
                            <div class="flex-shrink-0 ml-4 flex items-center space-x-2">
                                ${!isRead ? '<div class="w-2 h-2 bg-blue-600 rounded-full"></div>' : ''}
                                <button class="delete-notification text-red-500 hover:text-red-700 p-2 rounded-full hover:bg-red-50"
                                        data-id="${notification.id}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            if (page === 1) {
                listContainer.innerHTML = notificationsHTML;
            } else {
                listContainer.insertAdjacentHTML('beforeend', notificationsHTML);
            }

            // Show load more button if we got results
            if (data.length > 0) {
                document.getElementById('load-more-container').classList.remove('hidden');
            }

            // Add event listeners
            addNotificationEventListeners();
        })
        .catch(error => {
            console.error('Error loading notifications:', error);
            isLoading = false;
            listContainer.innerHTML = `
                <div class="bg-white rounded-lg shadow p-6 text-center text-red-500">
                    <p>Không thể tải thông báo. Vui lòng thử lại.</p>
                </div>
            `;
        });
}

// Add event listeners to notification items
function addNotificationEventListeners() {
    // Click on notification content to navigate
    document.querySelectorAll('.notification-content').forEach(item => {
        item.addEventListener('click', function() {
            const card = this.closest('.notification-card');
            const notificationId = card.dataset.notificationId;
            const url = this.dataset.url;
            
            // Mark as read
            markNotificationAsReadPage(notificationId);
            
            // Navigate to URL
            if (url && url !== '#') {
                window.location.href = url;
            }
        });
    });

    // Delete button
    document.querySelectorAll('.delete-notification').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const notificationId = this.dataset.id;
            deleteNotification(notificationId);
        });
    });
}

// Delete a notification
function deleteNotification(notificationId) {
    if (!confirm('Bạn có chắc muốn xóa thông báo này?')) {
        return;
    }

    fetch(`/notifications/${notificationId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Remove notification from DOM with animation
            const card = document.querySelector(`[data-notification-id="${notificationId}"]`);
            card.style.opacity = '0';
            card.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                card.remove();
                
                // Check if list is empty
                const remainingCards = document.querySelectorAll('.notification-card');
                if (remainingCards.length === 0) {
                    document.getElementById('notifications-list').innerHTML = '';
                    document.getElementById('empty-state').classList.remove('hidden');
                    document.getElementById('load-more-container').classList.add('hidden');
                }
            }, 300);
        }
    })
    .catch(error => {
        console.error('Error deleting notification:', error);
        alert('Không thể xóa thông báo. Vui lòng thử lại.');
    });
}

// Mark notification as read
function markNotificationAsReadPage(notificationId) {
    fetch(`/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .catch(error => console.error('Error marking notification as read:', error));
}

// Get time ago string
function getTimeAgoPage(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    if (seconds < 60) return 'Vừa xong';
    if (seconds < 3600) return Math.floor(seconds / 60) + ' phút trước';
    if (seconds < 86400) return Math.floor(seconds / 3600) + ' giờ trước';
    if (seconds < 604800) return Math.floor(seconds / 86400) + ' ngày trước';
    return date.toLocaleDateString('vi-VN');
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on the notifications page
    if (document.getElementById('notifications-list')) {
        loadNotificationsPage(1);

        // Load more button
        const loadMoreBtn = document.getElementById('load-more-btn');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function() {
                currentPage++;
                loadNotificationsPage(currentPage);
            });
        }

        // Mark all as read button
        const markAllReadBtn = document.getElementById('mark-all-read-page');
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function() {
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
                        // Reload notifications
                        currentPage = 1;
                        loadNotificationsPage(1);
                    }
                })
                .catch(error => console.error('Error marking all as read:', error));
            });
        }
    }
});
