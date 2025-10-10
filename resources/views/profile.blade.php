@extends('layouts.app')
@section('profile')
    @if($currentUser && $currentUser->id === $user->id)
        @include('create-post-form')
    @endif
    <div class="max-w-2xl w-full p-4 bg-white rounded-md h-max" id="profile-page">
        <!-- Profile Header -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <!-- Profile Info -->
                <div>
                    <h1 class="text-xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-600">{{ $user->username }}</p>
                </div>
            </div>
            <!-- Profile Image -->
            <div class="w-16 h-16 rounded-full overflow-hidden">
                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile picture"
                    class="w-full h-full object-cover" />
            </div>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <p class="text-gray-600">{{ $user->bio }}</p>
        </div>

        <!-- Followers Section -->
        <div class="flex items-center gap-2 mb-6">
            <div class="flex -space-x-2">
                @foreach($topFollowers as $follow)
                    <div class="w-8 h-8 rounded-full border-2 border-white overflow-hidden">
                        <img src="{{ asset('storage/' . $follow->user->profile_picture) }}" alt="Follower"
                            class="w-full h-full object-cover" />
                    </div>
                @endforeach
            </div>
            <span class="text-gray-600">{{ $user->followers_count }} người theo dõi</span>
        </div>

        <!-- Edit Profile Button or Follow Button -->
        @if($currentUser && $currentUser->id === $user->id)
            <a href="{{ route('profile.edit', ['username' => $user->username]) }}" class="block w-full">
                <button class="w-full py-2 px-4 border border-gray-300 rounded-lg text-center">
                    Chỉnh sửa trang cá nhân
                </button>
            </a>
        @else
            <button id="follow-button" data-user-id="{{ $user->id }}" 
                class="w-full py-2 px-4 rounded-lg text-center {{ $isFollowing ? 'bg-gray-200 text-gray-700' : 'bg-blue-600 text-white' }}">
                {{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi' }}
            </button>
        @endif

        <!-- Navigation Tabs -->
        <div class="flex justify-center mt-4">
            <div class="flex w-full max-w-xxl space-x-4 border-b-2 border-gray-300">
                <a href="{{ route('profile', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-gray-600 hover:text-black focus:outline-none">Bài viết</a>
                <a href="{{ route('profile.info', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-gray-600 hover:text-black focus:outline-none">Thông tin</a>
                <a href="{{ route('profile.followers', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-gray-600 hover:text-black focus:outline-none">Người theo dõi</a>
            </div>
        </div>

        <main>
            <div id="profile-post">
                <!-- New Post Input -->
                @if($currentUser && $currentUser->id === $user->id)
                    <div class="flex items-center gap-4 mt-1 p-4 border-b border-gray-200">
                        <div class="w-10 h-10 rounded-full overflow-hidden">
                            <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="User avatar"
                                class="w-full h-full object-cover" />
                        </div>
                        <div class="flex-1">
                            <input onclick="openModal()" id="profile-input" type="text" placeholder="Có gì mới?"
                                class="w-full p-2 outline-none" />
                        </div>
                        <button class="px-4 py-1 bg-gray-200 rounded-full text-gray-500">
                            Đăng
                        </button>
                    </div>
                @endif

                {{-- post --}}
                <div class="space-y-4" id="post-container" data-username="{{$user->username}}">
                    @foreach ($posts as $post)
                        <div class="bg-white border-b-2 border-gray-200 post-item" data-post-id="{{ $post->id }}">
                            <div class="p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ asset('storage/' . $post->user->profile_picture) }}" alt="User"
                                            class="w-10 h-10 rounded-full">
                                        <div>
                                            <div class="font-semibold">{{ $post->user->name }}</div>
                                            <div class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    @if (auth()->id() === $post->user_id)
                                        <div class="relative">
                                            <button class="post-menu-btn p-2 rounded-full hover:bg-gray-100" aria-haspopup="true" aria-expanded="false" data-post-id="{{ $post->id }}">⋯</button>
                                            <div class="post-menu hidden absolute right-0 mt-2 w-36 bg-white border rounded-md shadow z-10" data-post-id="{{ $post->id }}">
                                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100 post-edit-btn" data-post-id="{{ $post->id }}" data-post-content="{{ e($post->content) }}">Sửa bài viết</button>
                                                <form method="post" action="{{ route('post.delete', ['post' => $post->id]) }}">
                                                    @csrf
                                                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 post-delete-btn" data-post-id="{{ $post->id }}">Xóa bài viết</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <p class="mt-3">{{ $post->content }}</p>

                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image"
                                        class="mt-3 rounded-lg">
                                @endif

                                @if ($post->file)
                                    <div class="mt-3">
                                        <a href="{{ asset('storage/' . $post->file) }}" target="_blank"
                                            class="text-blue-500 hover:underline">
                                            {{ basename($post->file) }}
                                        </a>
                                    </div>
                                @endif

                                <div class="mt-4 flex items-center space-x-4">
                                    {{-- like --}}
                                    <form class="like-form" method="post" action="{{ route('like-post') }}">
                                        @csrf
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700"
                                            type="submit">
                                            <x-like :liked="$post->isLikedBy(auth()->user())"></x-like>
                                            <span id="like-count-{{ $post->id }}">{{ $post->likes->count() }}</span>
                                        </button>
                                    </form>


                                    {{-- comment-button --}}
                                    <form action="{{ route('get-comment-post', ['post_id' => $post->id]) }}"
                                        method="GET">
                                        <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700"
                                            type="submit">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                                </path>
                                            </svg>
                                            <span>{{ $post->comments->count() }}</span>
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Loading indicator -->
                <div id="loading-indicator" class="hidden">
                    <div class="flex justify-center items-center py-4">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
                    </div>
                </div>

                <!-- No more posts message -->
                <div id="no-more-posts" class="hidden">
                    <div class="text-center py-4 text-gray-600">
                        No more posts to load
                    </div>
                </div>
            </div>
    </div>
    <div id="profile-info"></div>
    <div id="profile-friend-list"></div>
    </main>
    <!-- Edit Modal -->
    <div id="post-edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-lg rounded-md p-4">
            <h3 class="text-lg font-semibold mb-3">Sửa bài viết</h3>
            <form id="post-edit-form" method="post">
                @csrf
                <textarea name="content" id="post-edit-content" rows="4" class="w-full border rounded p-2" required></textarea>
                <div class="mt-3 flex justify-end gap-2">
                    <button type="button" id="post-edit-cancel" class="px-4 py-2 border rounded">Hủy</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Lưu</button>
                </div>
            </form>
        </div>
    </div>
@endsection
