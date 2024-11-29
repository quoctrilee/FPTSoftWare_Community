@extends('layouts.app')

@section('friends')
    <div class="max-w-2xl w-full py-4">
        {{-- search --}}
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center py-4">
                <button type="submit" class="p-2 focus:outline-none focus:ring">
                    <svg fill="currentColor" viewBox="0 0 512 512" class="w-5 h-5 dark:text-gray-600">
                        <path
                            d="M479.6,399.716l-81.084-81.084-62.368-25.767A175.014,175.014,0,0,0,368,192c0-97.047-78.953-176-176-176S16,94.953,16,192,94.953,368,192,368a175.034,175.034,0,0,0,101.619-32.377l25.7,62.2L400.4,478.911a56,56,0,1,0,79.2-79.195ZM48,192c0-79.4,64.6-144,144-144s144,64.6,144,144S271.4,336,192,336,48,271.4,48,192ZM456.971,456.284a24.028,24.028,0,0,1-33.942,0l-76.572-76.572-23.894-57.835L380.4,345.771l76.573,76.572A24.028,24.028,0,0,1,456.971,456.284Z">
                        </path>
                    </svg>
                </button>
            </span>
            <input type="search" name="Search" placeholder="Search..."
                class="w-full py-2 pl-10 text-sm dark:border- rounded-md focus:outline-none dark:bg-gray-100 dark:text-gray-800 focus:dark:bg-gray-50">
        </div>

        {{-- title --}}
        <div class="m-5 ml-0 text-xl font-medium">Friends-list</div>

        {{-- list --}}
        <div>
            <div>
                <ul id="friendsList" class="flex flex-col">
                    @foreach ($friends as $friend)
                        <li class="flex flex-row mb-2 border-gray-400" data-friend-id="{{ $friend->friend->id }}">
                            <div
                                class="shadow border select-none cursor-pointer bg-white dark:bg-gray-800 rounded-md flex flex-1 items-center p-4">
                                <div class="flex flex-col items-center justify-center w-10 h-10 mr-4">
                                    <a href="{{ route('profile', ['username' => $friend->friend->username]) }}"
                                        class="relative block">
                                        <img src="{{ asset('storage/' . $friend->friend->profile_picture) }}" alt="User"
                                            class="w-10 h-10 rounded-full">
                                    </a>
                                </div>
                                <div class="flex-1 pl-1 md:mr-16">
                                    <a href="{{ route('profile', ['username' => $friend->friend->username]) }}"
                                        class="hover:text-blue-500">
                                        <div class="font-medium dark:text-white hover:underline">
                                            {{ $friend->friend->name }}
                                        </div>
                                    </a>

                                    <div class="text-sm text-gray-600 dark:text-gray-200">
                                        {{ $friend->friend->username }}
                                    </div>
                                </div>
                                <div class="friend-action-container text-xs text-gray-600 dark:text-gray-200 mr-5">
                                    @if (!$friend->is_friend)
                                        <button data-action="unfollow" data-friend-id="{{ $friend->friend->id }}"
                                            class="friend-action-btn py-2 px-3 bg-red-600 hover:bg-red-700 focus:ring-red-500 focus:ring-offset-blue-200 text-white w-full transition ease-in duration-200 text-center text-base font-semibold shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 rounded-full">
                                            Hủy theo dõi
                                        </button>
                                    @else
                                        <button data-action="follow" data-friend-id="{{ $friend->friend->id }}"
                                            class="friend-action-btn py-2 px-3 bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 focus:ring-offset-blue-200 text-white w-full transition ease-in duration-200 text-center text-base font-semibold shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 rounded-full">
                                            Theo dõi
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
