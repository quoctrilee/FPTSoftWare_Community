@extends('layouts.app')

@section('search')
    <div class="max-w-4xl w-full py-4 mx-auto">
        <!-- Form tìm kiếm -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 mb-6">
            <form action="{{ route('search') }}" method="GET">
                <div class="relative">
                    <input type="search" name="search" placeholder="Tìm kiếm..." value="{{ request('search') }}"
                        class="w-full py-3 pl-12 pr-4 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600"
                        autocomplete="off" required>
                    <span class="absolute top-0 left-0 flex items-center h-full pl-3">
                        <button type="submit" class="p-2 focus:outline-none hover:text-blue-500">
                            <svg fill="currentColor" viewBox="0 0 512 512" class="w-5 h-5 text-gray-500 dark:text-gray-400">
                                <path d="M479.6,399.716l-81.084-81.084-62.368-25.767A175.014,175.014,0,0,0,368,192c0-97.047-78.953-176-176-176S16,94.953,16,192,94.953,368,192,368a175.034,175.034,0,0,0,101.619-32.377l25.7,62.2L400.4,478.911a56,56,0,1,0,79.2-79.195ZM48,192c0-79.4,64.6-144,144-144s144,64.6,144,144S271.4,336,192,336,48,271.4,48,192ZM456.971,456.284a24.028,24.028,0,0,1-33.942,0l-76.572-76.572-23.894-57.835L380.4,345.771l76.573,76.572A24.028,24.028,0,0,1,456.971,456.284Z"></path>
                            </svg>
                        </button>
                    </span>
                </div>
                
                <!-- Tab chuyển đổi loại tìm kiếm -->
                <div class="flex gap-3 mt-4">
                    <button type="submit" name="type" value="user"
                        class="px-6 py-2 font-semibold rounded-lg transition-colors {{ $type == 'user' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
                        <i class="fas fa-user mr-2"></i>Mọi người
                    </button>
                    <button type="submit" name="type" value="post"
                        class="px-6 py-2 font-semibold rounded-lg transition-colors {{ $type == 'post' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
                        <i class="fas fa-file-alt mr-2"></i>Bài viết
                    </button>
                </div>
            </form>
        </div>

        <!-- Kết quả tìm kiếm -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
            <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">
                @if($type == 'user')
                    Kết quả tìm kiếm mọi người cho "{{ $search }}" ({{ $results->total() }} kết quả)
                @else
                    Kết quả tìm kiếm bài viết cho "{{ $search }}" ({{ $results->total() }} kết quả)
                @endif
            </h2>

            @if($results->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-20 h-20 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <p class="text-gray-500 dark:text-gray-400 text-lg">
                        @if($type == 'user')
                            Không tìm thấy người dùng nào cho "{{ $search }}"
                        @else
                            Không tìm thấy bài viết nào cho "{{ $search }}"
                        @endif
                    </p>
                </div>
            @else
                @if($type == 'user')
                    <!-- Hiển thị kết quả user -->
                    <div class="space-y-4">
                        @foreach($results as $user)
                            <div class="flex items-center justify-between p-4 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg transition-colors">
                                <a href="{{ route('profile', $user->username) }}" class="flex items-center flex-1">
                                    <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('images/default-avatar.png') }}" 
                                         alt="{{ $user->name }}"
                                         class="w-14 h-14 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                                    <div class="ml-4">
                                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ '@' . $user->username }}</p>
                                        @if($user->bio)
                                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ Str::limit($user->bio, 100) }}</p>
                                        @endif
                                        <div class="flex gap-4 mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            <span><strong>{{ $user->posts_count }}</strong> bài viết</span>
                                            <span><strong>{{ $user->followers_count }}</strong> người theo dõi</span>
                                            <span><strong>{{ $user->follows_count }}</strong> đang theo dõi</span>
                                        </div>
                                    </div>
                                </a>
                                
                                @if($currentUser->id != $user->id)
                                    <form action="{{ route('manage-friend') }}" method="POST" class="follow-form">
                                        @csrf
                                        <input type="hidden" name="friend_id" value="{{ $user->id }}">
                                        @php
                                            $isFollowing = $currentUser->follows()->where('followed_user_id', $user->id)->exists();
                                        @endphp
                                        <button type="submit"
                                            class="px-6 py-2 rounded-lg font-semibold transition-colors {{ $isFollowing ? 'bg-gray-300 text-gray-700 hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200' : 'bg-blue-500 text-white hover:bg-blue-600' }}">
                                            {{ $isFollowing ? 'Bỏ theo dõi' : 'Theo dõi' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Hiển thị kết quả post -->
                    <div class="space-y-4">
                        @foreach($results as $post)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-lg transition-shadow">
                                <div class="flex items-center mb-3">
                                    <a href="{{ route('profile', $post->user->username) }}">
                                        <img src="{{ $post->user->profile_picture ? asset('storage/' . $post->user->profile_picture) : asset('images/default-avatar.png') }}" 
                                             alt="{{ $post->user->name }}"
                                             class="w-10 h-10 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                                    </a>
                                    <div class="ml-3">
                                        <a href="{{ route('profile', $post->user->username) }}" class="font-semibold text-gray-900 dark:text-gray-100 hover:underline">
                                            {{ $post->user->name }}
                                        </a>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                
                                <a href="{{ route('get-comment-post', $post->id) }}" class="block">
                                    <p class="text-gray-800 dark:text-gray-200 mb-3">{{ $post->content }}</p>
                                    
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}" 
                                             alt="Post image" 
                                             class="w-full rounded-lg max-h-96 object-cover">
                                    @endif
                                    
                                    @if($post->file)
                                        <div class="mt-3 p-3 bg-gray-100 dark:bg-gray-700 rounded-lg">
                                            <a href="{{ asset('storage/' . $post->file) }}" target="_blank"
                                               class="text-blue-500 hover:text-blue-600 flex items-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                {{ basename($post->file) }}
                                            </a>
                                        </div>
                                    @endif
                                </a>
                                
                                <div class="flex items-center gap-6 mt-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span><i class="fas fa-heart"></i> {{ $post->likes_count }} lượt thích</span>
                                    <span><i class="fas fa-comment"></i> {{ $post->comments_count }} bình luận</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $results->appends(['search' => $search, 'type' => $type])->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection