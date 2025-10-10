// Handle follow/unfollow button with AJAX in search results and profile page
document.addEventListener('DOMContentLoaded', function() {
    // Handle follow button on profile page
    const followButton = document.getElementById('follow-button');
    if (followButton) {
        followButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            const userId = this.getAttribute('data-user-id');
            const button = this;
            const originalText = button.textContent;
            const originalClasses = button.className;
            
            // Disable button during request
            button.disabled = true;
            button.textContent = 'Đang xử lý...';
            
            const formData = new FormData();
            formData.append('friend_id', userId);
            
            // Get CSRF token from meta tag
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch('/manage-friend', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'friended' || data.status === 'unfriended') {
                    // Update button appearance based on current status
                    if (data.status === 'friended') {
                        // Now following - show unfollow button
                        button.textContent = 'Đang theo dõi';
                        button.className = 'w-full py-2 px-4 rounded-lg text-center bg-gray-200 text-gray-700';
                    } else {
                        // Now unfollowed - show follow button
                        button.textContent = 'Theo dõi';
                        button.className = 'w-full py-2 px-4 rounded-lg text-center bg-blue-600 text-white';
                    }
                } else if (data.status === 'error') {
                    console.error('Error:', data.message);
                    alert(data.message);
                    button.textContent = originalText;
                    button.className = originalClasses;
                } else {
                    console.error('Unexpected response:', data);
                    button.textContent = originalText;
                    button.className = originalClasses;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
                button.textContent = originalText;
                button.className = originalClasses;
            })
            .finally(() => {
                button.disabled = false;
            });
        });
    }
    
    // Handle all follow/unfollow forms (for search results)
    document.addEventListener('submit', function(e) {
        const form = e.target;
        
        // Check if this is a follow/unfollow form
        if (form.classList.contains('follow-form')) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const button = form.querySelector('button[type="submit"]');
            const originalText = button.textContent;
            const originalClasses = button.className;
            
            // Disable button during request
            button.disabled = true;
            button.textContent = 'Đang xử lý...';
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'friended' || data.status === 'unfriended') {
                    // Update button appearance based on current status
                    if (data.status === 'friended') {
                        // Now following - show unfollow button
                        button.textContent = 'Bỏ theo dõi';
                        button.className = 'px-6 py-2 rounded-lg font-semibold transition-colors bg-gray-300 text-gray-700 hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200';
                    } else {
                        // Now unfollowed - show follow button
                        button.textContent = 'Theo dõi';
                        button.className = 'px-6 py-2 rounded-lg font-semibold transition-colors bg-blue-500 text-white hover:bg-blue-600';
                    }
                    
                    // Show success message
                    console.log(data.message);
                } else if (data.status === 'error') {
                    console.error('Error:', data.message);
                    alert(data.message);
                    button.textContent = originalText;
                    button.className = originalClasses;
                } else {
                    console.error('Unexpected response:', data);
                    button.textContent = originalText;
                    button.className = originalClasses;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
                button.textContent = originalText;
                button.className = originalClasses;
            })
            .finally(() => {
                button.disabled = false;
            });
        }
    });
});
