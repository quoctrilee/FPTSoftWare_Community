@extends('layouts.app')

@section('main')
    <div class="max-w-2xl w-full py-4">
        <!-- Posts -->
        <div class="space-y-4" id="post-container">
            <div class="bg-white rounded-lg shadow post-item" data-post-id="{{ $post->id }}">
                <div class="p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('profile', ['username' => $post->user->username]) }}"><img
                                    src="{{ asset('storage/' . $post->user->profile_picture) }}" alt="User"
                                    class="w-10 h-10 rounded-full"></a>
                            <div>
                                <a href="{{ route('profile', ['username' => $post->user->username]) }}">
                                    <div class="font-semibold">{{ $post->user->name }}</div>
                                </a>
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
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="mt-3 rounded-lg">
                    @endif

                    <div class="mt-4 flex items-center space-x-4">
                        {{-- like --}}
                        <form class="like-form" method="post" action="{{ route('like-post') }}">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700" type="submit">
                                <x-like :liked="$post->isLikedBy(auth()->user())"></x-like>
                                <span id="like-count-{{ $post->id }}">{{ $post->likes->count() }}</span>
                            </button>
                        </form>


                        {{-- comment-button --}}
                        <form action="{{ route('get-comment-post', ['post_id' => $post->id]) }}" method="GET">
                            <button class="flex items-center space-x-2 text-gray-500 hover:text-gray-700" type="submit">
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

                {{-- comment section --}}
                <div class="bg-white p-4 mt-4 border-t border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Comments</h3>
                    <div id="comments-container">
                        @foreach ($comments as $comment)
                            <div class="flex items-start space-x-3 mb-4">
                                <img src="{{ asset('storage/' . $comment->user->profile_picture) }}" alt="User"
                                    class="w-9 h-9 rounded-full">
                                <div>
                                    <div class="bg-gray-100 p-3 rounded-lg shadow">
                                        <div class="font-semibold">{{ $comment->user->name }}</div>
                                        <div class="text-gray-500 text-sm">{{ $comment->created_at->diffForHumans() }}
                                        </div>
                                        <p class="mt-2">{{ $comment->content }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Comment Form -->
                    <form id="comment-form" class="mt-6 relative">
                        @csrf
                        <div class="flex items-start space-x-3">
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="User"
                                class="w-9 h-9 rounded-full">
                            <div class="flex-1">
                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                <textarea name="content" rows="3"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Write a comment..."></textarea>
                                <button type="submit"
                                    class=" mt-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Post
                                    Comment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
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
