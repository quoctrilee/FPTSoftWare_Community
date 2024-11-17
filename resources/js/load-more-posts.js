$(document).ready(function() {
    if ($('#home-page').length) {
        let page = 1;
        let loading = false;

        function attachLikeAndCommentEventsForNewPosts() {
            // Chỉ gắn kết sự kiện cho các bài viết mới
            $('#post-container .new-post .like-form').off('submit').on('submit', function(event) {
                event.preventDefault();

                const form = $(this);
                const postId = form.find('input[name="post_id"]').val();
                const likeButton = form.find('button');
                const likeCountSpan = $(`#like-count-${postId}`);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: {
                        post_id: postId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.liked) {
                            likeButton.find('svg').attr('fill', 'red');
                        } else {
                            likeButton.find('svg').attr('fill', 'none');
                        }
                        likeCountSpan.text(data.liked_count);
                    },
                    error: function(error) {
                        console.error('Error:', error);
                    }
                });
            });

            $('#post-container .new-post .comment-form').off('submit').on('submit', function(event) {
                event.preventDefault();

                const form = $(this);
                const postId = form.find('input[name="post_id"]').val();

                // Redirect to the post page
                window.location.href = `/post/${postId}`;
            });

            // Loại bỏ lớp 'new-post' sau khi gắn kết sự kiện
            $('#post-container .new-post').removeClass('new-post');
        }

        function loadMorePosts() {
            if (loading) return;
            loading = true;
            page++;

            $.ajax({
                url: '/load-more-posts',
                type: 'GET',
                data: {
                    page: page,
                },
                success: function(response) {
                    if (response.length > 0) {
                        response.forEach(post => {
                            $('#post-container').append(`
                                <div class="bg-white rounded-lg shadow post-item new-post" data-post-id="${post.id}">
                                    <div class="p-4">
                                        <div class="flex items-center space-x-3">
                                            <img src="/storage/${post.user.profile_picture}" alt="User" class="w-10 h-10 rounded-full">
                                            <div>
                                                <div class="font-semibold">${post.user.name}</div>
                                                <div class="text-gray-500 text-sm">${post.created_at}</div>
                                            </div>
                                        </div>
                                        <p class="mt-3">${post.content}</p>
                                        ${post.image ? `<img src="/storage/${post.image}" alt="Post Image" class="mt-3 rounded-lg">` : ''}
                                        <div class="mt-4 flex items-center space-x-4">
                                            <form class="like-form" method="post" action="/like-post">
                                                <input type="hidden" name="post_id" value="${post.id}">
                                                <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700" type="submit">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                    </svg>
                                                    <span id="like-count-${post.id}">${post.likes_count}</span>
                                                </button>
                                            </form>
                                            <form class="comment-form" method="get" action="/post/${post.id}">
                                                <input type="hidden" name="post_id" value="${post.id}">
                                                <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700" type="submit">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                    </svg>
                                                    <span>${post.comments_count}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            `);
                        });
                        attachLikeAndCommentEventsForNewPosts(); // Re-attach events to new posts
                        loading = false;
                    } else {
                        $(window).off('scroll');
                        $('#no-more-posts').show();
                    }
                },
                error: function() {
                    loading = false;
                }
            });
        }

        $(window).scroll(function() {
            if ($(window).scrollTop() + $(window).height() === $(document).height()) {
                loadMorePosts();
            }
        });

        // Không cần gắn kết sự kiện cho các bài viết cũ vì đã được xử lý ở file khác
    }
});