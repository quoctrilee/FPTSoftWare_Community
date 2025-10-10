@extends('layouts.app')

@section('main')
    <div class="w-full max-w-2xl mx-auto p-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6 mb-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">Thông báo</h1>
                <button id="mark-all-read-page" class="text-sm text-blue-600 hover:text-blue-800 px-4 py-2 rounded-lg hover:bg-blue-50">
                    Đánh dấu tất cả đã đọc
                </button>
            </div>
        </div>

        <!-- Notifications List -->
        <div id="notifications-list" class="space-y-3">
            <!-- Loading state -->
            <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                <p>Đang tải thông báo...</p>
            </div>
        </div>

        <!-- Load More Button -->
        <div id="load-more-container" class="mt-4 text-center hidden">
            <button id="load-more-btn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Xem thêm
            </button>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="bg-white rounded-lg shadow p-12 text-center hidden">
            <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                </path>
            </svg>
            <p class="text-gray-500 text-lg">Chưa có thông báo nào</p>
        </div>
    </div>
@endsection
