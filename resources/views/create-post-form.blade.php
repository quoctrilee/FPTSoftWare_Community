<form action="" method="post" enctype="multipart/form-data">
    @csrf
    <div>
        <!-- Modal -->
        <div id="postModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            onclick="closeModal(event)">
            <div style="width: 570px" class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm" onclick="event.stopPropagation()">
                <!-- Header -->
                <div class="flex justify-between items-center px-4 py-3 border-b">
                    <button class="text-black font-medium" onclick="closeModal()">
                        Hủy
                    </button>
                    <h1 class="text-black font-medium">Bài viết mới</h1>
                    <button class="opacity-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z" />
                        </svg>
                    </button>
                </div>

                <!-- Main Content -->
                <div class="p-4 mb-0">
                    <!-- User Info -->
                    <div class="flex items-center gap-3 mb-0">
                        <div class="w-10 h-10 rounded-full overflow-hidden">
                            <img src="{{ asset('storage/' . $currentUser->profile_picture) }}" alt="currentuser"
                                class="w-10 h-10 rounded-full">
                        </div>
                        <div>
                            <p class="font-medium text-sm mt-2 mb-2">quoctrilee</p>
                            <textarea name="content" style="width: 450px" id="postContent" placeholder="Bạn có gì mới?"
                                class="h-7 border-none resize-none focus:ring-0 focus:outline-none text-sm"></textarea>
                        </div>
                    </div>

                    <div class="flex gap-2 ml-11 mt-0">
                        {{-- loadimage button --}}
                        <button id="load-image" type="button" class="p-1 hover:bg-gray-100 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </button>
                        <input type="file" id="image-input" name="images[]" accept="image/*" multiple class="hidden">

                        {{-- load-file-button --}}
                        <button id="load-file" type="button" class="p-1 hover:bg-gray-100 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-9 text-gray-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 2a2 2 0 00-2 2v16a2 2 0 002 2h8a2 2 0 002-2V8l-6-6h-4zm0 2h4v4h4v12H12V4z" />
                            </svg>
                        </button>
                        <input type="file" id="file-input" name="file[]" multiple class="hidden">

                        <button class="p-1 hover:bg-gray-100 rounded-full" name="load-list-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Danh sách file tải lên -->
                <div id="uploaded-files" class="mt-4"></div>

                <!-- Footer -->
                <div class="px-4 py-3 border-t">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500">Bất kỳ ai cũng có thể trả lời và trích dẫn</p>
                        <button id="submitPostButton" type="submit" class="text-blue-500 font-medium px-4 py-2 disabled:opacity-50">
                            Đăng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
