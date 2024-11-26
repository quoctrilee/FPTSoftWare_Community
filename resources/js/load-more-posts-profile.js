document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('profile-page')) {
        const username = document.getElementById('post-container').dataset.username;
        const InfiniteScroll = {
            page: 1,
            perPage: 5,
            loading: false,
            hasMorePosts: true,
            lastScrollPosition: 0,
            scrollThreshold: 200,

            init() {
                this.postContainer = document.getElementById('post-container');
                this.loadingIndicator = document.getElementById('loading-indicator');
                this.noMorePosts = document.getElementById('no-more-posts');
                this.username = username;
                
                // Bind methods
                this.onScroll = this.debounce(this.onScroll.bind(this), 100);
                this.attachEventsToExistingPosts = this.attachEventsToExistingPosts.bind(this);
                
                // Add scroll listener
                window.addEventListener('scroll', this.onScroll);
                
                // Attach events to existing posts
                this.attachEventsToExistingPosts();
            },

            attachEventsToExistingPosts() {
                
            },

            debounce(func, wait) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            },

            onScroll() {
                if (this.loading || !this.hasMorePosts) return;

                const scrollPosition = window.scrollY + window.innerHeight;
                const scrollHeight = document.documentElement.scrollHeight;

                if (scrollPosition < this.lastScrollPosition) {
                    this.lastScrollPosition = scrollPosition;
                    return;
                }

                this.lastScrollPosition = scrollPosition;

                if (scrollHeight - scrollPosition <= this.scrollThreshold) {
                    this.loadMorePosts();
                }
            },

            async loadMorePosts() {
                try {
                    this.setLoading(true);
                    this.page++;
            
                    const response = await this.fetchPostsWithTimeout();
                    
                    if (!response.ok) throw new Error('Network response was not ok');
                    
                    const data = await response.json();
            
                    // Kiểm tra và hiển thị "Không còn bài viết"
                    if (data.data && data.data.length > 0) {
                        this.renderPosts(data.data);
                        this.attachLikeAndCommentEvents();
                        this.hasMorePosts = data.current_page < data.last_page;
                    } else {
                        this.hasMorePosts = false;
                        this.showNoMorePosts(); 
                    }
            
                    // Thêm điều kiện kiểm tra trang cuối cùng
                    if (data.current_page === data.last_page && (!data.data || data.data.length === 0)) {
                        this.hasMorePosts = false;
                        this.showNoMorePosts();
                    }
                } catch (error) {
                    console.error('Error loading posts:', error);
                    this.page--;
                    this.showError('Failed to load posts. Please try again.');
                } finally {
                    this.setLoading(false);
                }
            },

            async fetchPostsWithTimeout() {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 10000);

                try {
                    const response = await fetch(`/load-more-posts-profile?page=${this.page}&per_page=${this.perPage}&username=${this.username}`, {
                        signal: controller.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    clearTimeout(timeoutId);
                    return response;
                } catch (error) {
                    clearTimeout(timeoutId);
                    throw error;
                }
            },

            renderPosts(posts) {
                posts.forEach(post => {
                    const postElement = this.createPostElement(post);
                    this.postContainer.appendChild(postElement);
                });
            },

            createPostElement(post) {
                const postElement = document.createElement('div');
                postElement.className = 'bg-white border-b-2 border-gray-200 post-item new-post';
                postElement.dataset.postId = post.id;
                
                const escapedContent = this.escapeHtml(post.content);
                const escapedName = this.escapeHtml(post.user.name);
                
                postElement.innerHTML = `
                    <div class="p-4">
                        <div class="flex items-center space-x-3">
                            <img src="/storage/${post.user.profile_picture}" 
                                 alt="User" 
                                 class="w-10 h-10 rounded-full"
                                 onerror="this.src='/images/default-avatar.jpg'">
                            <div>
                                <div class="font-semibold">${escapedName}</div>
                                <div class="text-gray-500 text-sm">${this.formatTimeAgo(post.created_at)}</div>
                            </div>
                        </div>
                        <p class="mt-3">${escapedContent}</p>
                        ${post.image ? `
                            <img src="/storage/${post.image}" 
                                 alt="Post Image" 
                                 class="mt-3 rounded-lg"
                                 onerror="this.style.display='none'">
                        ` : ''}
                        ${post.file ? `
                            <div class="mt-3">
                                <a href="/storage/${post.file}" 
                                   target="_blank"
                                   class="text-blue-500 hover:underline">
                                    ${this.getBaseName(post.file)}
                                </a>
                            </div>
                        ` : ''}
                        <div class="mt-4 flex items-center space-x-4">
                            <form class="like-form" method="post" action="/like-post">
                                <input type="hidden" name="post_id" value="${post.id}">
                                <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700" type="submit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                    <span id="like-count-${post.id}">${post.likes_count}</span>
                                </button>
                            </form>
                            <form class="comment-form" method="get" action="/post/${post.id}">
                                <input type="hidden" name="post_id" value="${post.id}">
                                <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700" type="submit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                        </path>
                                    </svg>
                                    <span>${post.comments_count}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                `;
                
                return postElement;
            },

            attachLikeAndCommentEvents() {
                const newPosts = document.querySelectorAll('.new-post');
                newPosts.forEach(post => {
                    this.attachLikeEvent(post);
                    this.attachCommentEvent(post);
                    post.classList.remove('new-post');
                });
            },

            attachLikeEvent(post) {
                const likeForm = post.querySelector('.like-form');
                if (!likeForm) return;

                likeForm.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    try {
                        const postId = likeForm.querySelector('input[name="post_id"]').value;
                        const response = await fetch(likeForm.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ post_id: postId })
                        });

                        const data = await response.json();
                        
                        if (!response.ok) throw new Error(data.message || 'Like action failed');

                        this.updateLikeUI(likeForm, data);
                    } catch (error) {
                        console.error('Error liking post:', error);
                        this.showError('Failed to update like status');
                    }
                });
            },

            attachCommentEvent(post) {
                const commentForm = post.querySelector('form:not(.like-form)');
                if (!commentForm) return;

                commentForm.addEventListener('submit', (event) => {
                    event.preventDefault();
                    window.location.href = commentForm.action;
                });
            },

            updateLikeUI(likeForm, data) {
                const button = likeForm.querySelector('button');
                const svg = button.querySelector('svg');
                const postId = likeForm.querySelector('input[name="post_id"]').value;
                const likeCountSpan = document.getElementById(`like-count-${postId}`);

                if (data.liked) {
                    svg.setAttribute('fill', 'red');
                } else {
                    svg.setAttribute('fill', 'none');
                }

                if (likeCountSpan) {
                    this.animateLikeCount(likeCountSpan, data.liked_count);
                }
            },

            animateLikeCount(element, newCount) {
                element.classList.add('scale-110', 'transition-transform');
                setTimeout(() => {
                    element.textContent = newCount;
                    element.classList.remove('scale-110');
                }, 200);
            },

            setLoading(isLoading) {
                this.loading = isLoading;
                if (this.loadingIndicator) {
                    this.loadingIndicator.classList.toggle('hidden', !isLoading);
                }
            },

            showNoMorePosts() {
                if (this.noMorePosts) {
                    this.noMorePosts.classList.remove('hidden');
                }
                window.removeEventListener('scroll', this.onScroll);
            },

            showError(message) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'fixed bottom-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded';
                errorDiv.textContent = message;
                document.body.appendChild(errorDiv);
                
                setTimeout(() => {
                    errorDiv.remove();
                }, 5000);
            },

            escapeHtml(unsafe) {
                if (!unsafe) return '';
                return unsafe
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            },

            getBaseName(path) {
                if (!path) return '';
                return path.split('/').pop();
            },

            formatTimeAgo(dateString) {
                const date = new Date(dateString);
                const now = new Date();
                const diffInSeconds = Math.floor((now - date) / 1000);
                
                const intervals = {
                    year: 31536000,
                    month: 2592000,
                    week: 604800,
                    day: 86400,
                    hour: 3600,
                    minute: 60,
                    second: 1
                };
                
                for (let [unit, seconds] of Object.entries(intervals)) {
                    const interval = Math.floor(diffInSeconds / seconds);
                    
                    if (interval >= 1) {
                        return `${interval} ${unit}${interval > 1 ? 's' : ''} ago`;
                    }
                }
                
                return 'just now';
            }
        };

        // Initialize the infinite scroll
        InfiniteScroll.init();
    }
});