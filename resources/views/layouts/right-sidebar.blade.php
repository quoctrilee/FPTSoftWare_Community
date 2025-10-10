<div class="p-4 h-full space-y-4 cursor-pointer">

    <div id="my-profile">
        <form id="my-profile-form" action="{{ route('profile', ['username' => $currentUser->username]) }}" method="GET">
            <div id="my-profile">
                <div class="bg-gray-100 rounded-lg p-4 border border-gray-300">
                    <div class="flex items-center space-x-4">
                        @if ($currentUser && $currentUser->profile_picture)
                            <img src="{{ asset('storage/' . $currentUser->profile_picture) }}" alt="currentuser"
                                class="w-10 h-10 rounded-full">
                        @else
                            <img src="/api/placeholder/40/40" alt="currentuser" class="w-10 h-10 rounded-full">
                        @endif
                        <h3 class="text-xl">Trang cá nhân</h3>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-gray-100 rounded-lg p-4 border border-gray-300 flex flex-col h-[calc(100vh-110px)]">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-lg">Thông báo</h3>
            <button id="mark-all-read" class="text-sm text-blue-600 hover:text-blue-800">
                Đánh dấu tất cả đã đọc
            </button>
        </div>
        
        <div id="notifications-container" class="space-y-2 overflow-y-auto flex-1">
            <!-- Notifications will be loaded here -->
            <div class="text-center text-gray-500 py-4">
                <p>Đang tải thông báo...</p>
            </div>
        </div>
    </div>

</div>
