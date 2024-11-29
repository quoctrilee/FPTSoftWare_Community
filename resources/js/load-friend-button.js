document.addEventListener('DOMContentLoaded', function () {
    const friendsList = document.getElementById('friendsList')

    if (friendsList) {
        friendsList.addEventListener('click', function (event) {
            // Check if the clicked element is a friend action button
            const actionButton = event.target.closest('.friend-action-btn')
            if (!actionButton) return

            // Prevent multiple submissions
            if (actionButton.classList.contains('disabled')) return

            const friendId = actionButton.getAttribute('data-friend-id')
            const action = actionButton.getAttribute('data-action')

            // Disable button and show loading state
            actionButton.classList.add(
                'disabled',
                'opacity-50',
                'cursor-not-allowed'
            )
            actionButton.textContent =
                action === 'follow' ? 'Đang theo dõi...' : 'Đang hủy...'

            // Prepare fetch request
            fetch('/manage-friend', {
                // Use absolute path without using route helper in JS
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content'),
                    Accept: 'application/json'
                },
                body: JSON.stringify({
                    friend_id: friendId,
                    action: action
                })
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok')
                    }
                    return response.json()
                })
                .then(data => {
                    if (
                        data.status === 'success' ||
                        data.status === 'friended' ||
                        data.status === 'unfriended'
                    ) {
                        // Find the container for this specific friend
                        const friendContainer = actionButton.closest(
                            '.friend-action-container'
                        )

                        // Update button
                        const newButton = document.createElement('button')
                        newButton.classList.add(
                            'friend-action-btn',
                            'py-2',
                            'px-3',
                            'w-full',
                            'transition',
                            'ease-in',
                            'duration-200',
                            'text-center',
                            'text-base',
                            'font-semibold',
                            'shadow-md',
                            'focus:outline-none',
                            'focus:ring-2',
                            'focus:ring-offset-2',
                            'rounded-full',
                            'text-white' // Ensure text color is always white
                        )

                        if (action === 'follow') {
                            newButton.textContent = 'Hủy theo dõi'
                            newButton.classList.add(
                                'bg-red-600',
                                'hover:bg-red-700',
                                'focus:ring-red-500'
                            )
                            newButton.setAttribute('data-action', 'unfollow')
                        } else {
                            newButton.textContent = 'Theo dõi'
                            newButton.classList.add(
                                'bg-blue-600',
                                'hover:bg-blue-700',
                                'focus:ring-blue-500'
                            )
                            newButton.setAttribute('data-action', 'follow')
                        }

                        newButton.setAttribute('data-friend-id', friendId)

                        // Replace the old button
                        friendContainer.innerHTML = ''
                        friendContainer.appendChild(newButton)
                    } else {
                        throw new Error(data.message || 'Có lỗi xảy ra')
                    }
                })
                .catch(error => {
                    console.error('Error:', error)

                    // Revert button to original state
                    actionButton.classList.remove(
                        'disabled',
                        'opacity-50',
                        'cursor-not-allowed'
                    )
                    actionButton.textContent =
                        action === 'follow' ? 'Theo dõi' : 'Hủy theo dõi'

                    // Optional: Show error message to user
                    alert('Không thể thực hiện thao tác. Vui lòng thử lại.')
                })
        })
    }
})
