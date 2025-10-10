@extends('layouts.app')

@section('profile')
    <div class="max-w-2xl w-full p-4 bg-white rounded-md h-max">
        {{-- Header nhỏ --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full overflow-hidden">
                    <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile picture"
                        class="w-full h-full object-cover" />
                </div>
                <div>
                    <h1 class="text-xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-600">{{ $user->username }}</p>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="flex justify-center mt-2 mb-6">
            <div class="flex w-full max-w-xxl space-x-4 border-b-2 border-gray-300">
                <a href="{{ route('profile', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-gray-600 hover:text-black">Bài viết</a>
                <a href="{{ route('profile.info', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-gray-600 hover:text-black">Thông tin</a>
                <a href="{{ route('profile.followers', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-black font-semibold border-b-2 border-black">Người theo dõi</a>
            </div>
        </div>

        {{-- Danh sách người theo dõi --}}
        <div class="space-y-3">
            @foreach ($followers as $follow)
                <div class="flex items-center justify-between p-3 border rounded">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('profile', ['username' => $follow->user->username]) }}" class="w-10 h-10 rounded-full overflow-hidden">
                            <img src="{{ asset('storage/' . $follow->user->profile_picture) }}" class="w-full h-full object-cover" />
                        </a>
                        <div>
                            <a href="{{ route('profile', ['username' => $follow->user->username]) }}" class="font-medium hover:underline">
                                {{ $follow->user->name }}
                            </a>
                            <div class="text-sm text-gray-600">{{ $follow->user->username }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $followers->links() }}
        </div>
    </div>
@endsection


