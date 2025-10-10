@extends('layouts.app')

@section('profile')
    <div class="max-w-2xl w-full p-4 bg-white rounded-md h-max">
        {{-- Header nhỏ hiển thị avatar và tên --}}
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
                    class="flex-1 px-4 py-3 text-center text-black font-semibold border-b-2 border-black">Thông tin</a>
                <a href="{{ route('profile.followers', ['username' => $user->username]) }}"
                    class="flex-1 px-4 py-3 text-center text-gray-600 hover:text-black">Người theo dõi</a>
            </div>
        </div>

        <div class="space-y-3">
            <div class="p-3 rounded border bg-gray-50">
                <div class="text-xs uppercase tracking-wide text-gray-500">Tiểu sử</div>
                <div class="mt-1 text-gray-900">{{ $user->bio ?: '—' }}</div>
            </div>
            <div class="p-3 rounded border bg-gray-50">
                <div class="text-xs uppercase tracking-wide text-gray-500">Ngày sinh</div>
                <div class="mt-1 text-gray-900">{{ optional($user->birthdate)->format('d/m/Y') ?: '—' }}</div>
            </div>
            <div class="p-3 rounded border bg-gray-50">
                <div class="text-xs uppercase tracking-wide text-gray-500">Địa điểm</div>
                <div class="mt-1 text-gray-900">{{ $user->location ?: '—' }}</div>
            </div>
        </div>
    </div>
@endsection


