<div class="p-4 pl-2 h-full">
    {{-- Logo --}}
    <header class="absolute top-0 left-0 w-full p-4 pl-0">
        <a href="{{ route('home') }}">
            <img src="{{ asset('image/FPT.png') }}" alt="Logo" class="h-10 ml-2 w-auto">
        </a>
    </header>
    {{-- Component --}}
    <nav class="space-y-2 h-full pt-20 ">
        <a href="/"
            class="flex items-center space-x-2 p-2 hover:bg-gray-200 rounded-lg transition duration-200 ease-in-out active:bg-gray-300 mt-24">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                </path>
            </svg>
            <span class="hidden md:inline">Trang chủ</span>
        </a>
        <a href="/search-view"
            class="flex items-center space-x-2 p-2 hover:bg-gray-200 rounded-lg transition duration-200 ease-in-out active:bg-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <span class="hidden md:inline">Tìm kiếm</span>
        </a>
        <button id="create-post" onclick="openModal()"
            class="flex items-center space-x-2 p-2 hover:bg-gray-200 rounded-lg transition duration-200 ease-in-out active:bg-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none">
                </circle>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8"></path>
            </svg>
            <span class="hidden md:inline">Tạo bài viết</span>

        </button>
        <a href="{{ route('notifications.page') }}"
            class="flex items-center space-x-2 p-2 w-full md:w-auto hover:bg-gray-200 rounded-lg transition duration-200 ease-in-out active:bg-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                </path>
            </svg>
            <span class="hidden md:inline">Thông báo</span>
        </a>

        <a href="{{ route('friends', ['username' => $currentUser->username]) }}"
            class="flex items-center space-x-2 p-2 hover:bg-gray-200 rounded-lg transition duration-200 ease-in-out active:bg-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="hidden md:inline">Đang theo dõi</span>
        </a>
        <div class="relative" style="margin-top: 190px;">
            <button id="more-menu-btn"
                class="flex items-center space-x-2 p-2 w-full hover:bg-gray-200 rounded-lg transition duration-200 ease-in-out active:bg-gray-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
                <span class="hidden md:inline">Xem thêm</span>
            </button>
            
            <!-- Dropdown Menu -->
            <div id="more-dropdown" class="hidden absolute bottom-full left-0 mb-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center space-x-2 px-4 py-2 w-full text-left hover:bg-gray-100 transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>
</div>

<script>
    // Toggle dropdown menu
    document.getElementById('more-menu-btn').addEventListener('click', function(e) {
        e.preventDefault();
        const dropdown = document.getElementById('more-dropdown');
        dropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const moreBtn = document.getElementById('more-menu-btn');
        const dropdown = document.getElementById('more-dropdown');
        if (!moreBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
