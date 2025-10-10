<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200">
    <header class="absolute top-0 left-0 w-full p-4">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <a href="{{ route('home') }}">
            <img src="{{ asset('image/FPT.png') }}" alt="Logo" class="h-12 w-auto">
        </a>
    </header>

    <div
        class="flex flex-col w-full max-w-2xl px-0 py-8 bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl ring-1 ring-white/60 sm:px-0 md:px-0 overflow-hidden">
        <div class="self-center mb-2 text-2xl font-semibold text-gray-800">
            Tạo tài khoản của bạn
        </div>
        <p class="self-center mb-6 text-sm text-gray-500">Tham gia Cộng đồng FPT SoftWare để kết nối và chia sẻ</p>
        <div class="w-full">
            <div id="card-slider" class="flex w-full transition-transform duration-500 ease-in-out">
                <div id="card-personal" class="min-w-full px-6 sm:px-8 md:px-10">
                    <div class="p-4 rounded-xl ring-1 ring-gray-200 bg-white">
                <div class="mb-4 text-lg font-semibold text-gray-800">Thông tin cá nhân</div>
                <div class="flex flex-col mb-4">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="name">Họ và tên</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.761 0 5-2.686 5-6s-2.239-6-5-6-5 2.686-5 6 2.239 6 5 6zm0 2c-4.418 0-8 2.239-8 5v3h16v-3c0-2.761-3.582-5-8-5z"/></svg>
                        </span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Nhập họ và tên của bạn" required />
                    </div>
                    @error('name')
                        <div class="text-red-600 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex flex-col mb-4">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="birthday">Ngày sinh</label>
                    <input type="date" id="birthday" name="birthday" value="{{ old('birthday') }}"
                        class="px-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required />
                    @error('birthday')
                        <div class="text-red-600 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex flex-col mb-2">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="location">Tỉnh/Thành phố</label>
                    <select id="location" name="location"
                        class="px-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                        <option value="">Chọn tỉnh/thành phố</option>
                            <option value="An Giang">An Giang</option>
                            <option value="Bà Rịa-Vũng Tàu">Bà Rịa-Vũng Tàu</option>
                            <option value="Bắc Giang">Bắc Giang</option>
                            <option value="Bắc Kạn">Bắc Kạn</option>
                            <option value="Bạc Liêu">Bạc Liêu</option>
                            <option value="Bắc Ninh">Bắc Ninh</option>
                            <option value="Bến Tre">Bến Tre</option>
                            <option value="Bình Định">Bình Định</option>
                            <option value="Bình Dương">Bình Dương</option>
                            <option value="Bình Phước">Bình Phước</option>
                            <option value="Bình Thuận">Bình Thuận</option>
                            <option value="Cà Mau">Cà Mau</option>
                            <option value="Cần Thơ">Cần Thơ</option>
                            <option value="Cao Bằng">Cao Bằng</option>
                            <option value="Đà Nẵng">Đà Nẵng</option>
                            <option value="Đắk Lắk">Đắk Lắk</option>
                            <option value="Đắk Nông">Đắk Nông</option>
                            <option value="Điện Biên">Điện Biên</option>
                            <option value="Đồng Nai">Đồng Nai</option>
                            <option value="Đồng Tháp">Đồng Tháp</option>
                            <option value="Gia Lai">Gia Lai</option>
                            <option value="Hà Giang">Hà Giang</option>
                            <option value="Hà Nam">Hà Nam</option>
                            <option value="Hà Nội">Hà Nội</option>
                            <option value="Hà Tĩnh">Hà Tĩnh</option>
                            <option value="Hải Dương">Hải Dương</option>
                            <option value="Hải Phòng">Hải Phòng</option>
                            <option value="Hậu Giang">Hậu Giang</option>
                            <option value="Hòa Bình">Hòa Bình</option>
                            <option value="Hưng Yên">Hưng Yên</option>
                            <option value="Khánh Hòa">Khánh Hòa</option>
                            <option value="Kiên Giang">Kiên Giang</option>
                            <option value="Kon Tum">Kon Tum</option>
                            <option value="Lai Châu">Lai Châu</option>
                            <option value="Lâm Đồng">Lâm Đồng</option>
                            <option value="Lạng Sơn">Lạng Sơn</option>
                            <option value="Lào Cai">Lào Cai</option>
                            <option value="Long An">Long An</option>
                            <option value="Nam Định">Nam Định</option>
                            <option value="Nghệ An">Nghệ An</option>
                            <option value="Ninh Bình">Ninh Bình</option>
                            <option value="Ninh Thuận">Ninh Thuận</option>
                            <option value="Phú Thọ">Phú Thọ</option>
                            <option value="Phú Yên">Phú Yên</option>
                            <option value="Quảng Bình">Quảng Bình</option>
                            <option value="Quảng Nam">Quảng Nam</option>
                            <option value="Quảng Ngãi">Quảng Ngãi</option>
                            <option value="Quảng Ninh">Quảng Ninh</option>
                            <option value="Quảng Trị">Quảng Trị</option>
                            <option value="Sóc Trăng">Sóc Trăng</option>
                            <option value="Sơn La">Sơn La</option>
                            <option value="Tây Ninh">Tây Ninh</option>
                            <option value="Thái Bình">Thái Bình</option>
                            <option value="Thái Nguyên">Thái Nguyên</option>
                            <option value="Thanh Hóa">Thanh Hóa</option>
                            <option value="Thừa Thiên-Huế">Thừa Thiên-Huế</option>
                            <option value="Tiền Giang">Tiền Giang</option>
                            <option value="TP Hồ Chí Minh">TP Hồ Chí Minh</option>
                            <option value="Trà Vinh">Trà Vinh</option>
                            <option value="Tuyên Quang">Tuyên Quang</option>
                            <option value="Vĩnh Long">Vĩnh Long</option>
                            <option value="Vĩnh Phúc">Vĩnh Phúc</option>
                            <option value="Yên Bái">Yên Bái</option>
                    </select>
                    @error('location')
                        <div class="text-red-600 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex w-full mt-4">
                    <button id="to-account-card" type="button"
                        class="py-3 px-4 bg-blue-500 hover:bg-blue-600 focus:ring-blue-600 focus:ring-offset-blue-600 text-white w-full transition ease-in duration-200 text-center text-base font-semibold shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 rounded-xl">Tiếp theo</button>
                </div>
                    </div>
                </div>

                <div id="card-account" class="min-w-full px-6 sm:px-8 md:px-10">
                    <div class="p-4 rounded-xl ring-1 ring-gray-200 bg-white">
                <div class="mb-4 text-lg font-semibold text-gray-800">Thông tin tài khoản</div>
                <div class="flex flex-col mb-4">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="username">Tên đăng nhập</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM4 20c0-2.21 3.58-4 8-4s8 1.79 8 4v2H4v-2z"/></svg>
                        </span>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                            class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Nhập tên đăng nhập" required />
                    </div>
                    @error('username')
                        <div class="text-red-600 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex flex-col mb-4">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="email">Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Nhập email của bạn" required />
                    </div>
                    @error('email')
                        <div class="text-red-600 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex flex-col mb-4">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="password">Mật khẩu</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17 8V7a5 5 0 0 0-10 0v1H5v14h14V8h-2zm-8-1a3 3 0 0 1 6 0v1H9V7z"/></svg>
                        </span>
                        <input type="password" id="password" name="password"
                            class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Nhập mật khẩu" required />
                    </div>
                    @error('password')
                        <div class="text-red-600 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex flex-col mb-6">
                    <label class="mb-1 text-sm font-medium text-gray-700" for="password_confirmation">Xác nhận mật khẩu</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items中心 pl-3 text-gray-400">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17 8V7a5 5 0 0 0-10 0v1H5v14h14V8h-2zm-8-1a3 3 0 0 1 6 0v1H9V7z"/></svg>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="pl-10 pr-4 py-2 w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Nhập lại mật khẩu" required />
                    </div>
                </div>

                <div class="flex w-full gap-3">
                    <button id="back-to-personal" type="button"
                        class="py-3 px-4 bg-gray-200 hover:bg-gray-300 text-gray-800 w-1/3 transition rounded-xl">Quay lại</button>
                    <button id="submit-register" type="button"
                        class="py-3 px-4 bg-yellow-500 hover:bg-yellow-600 focus:ring-yellow-600 focus:ring-offset-yellow-600 text-white w-2/3 transition ease-in duration-200 text-center text-base font-semibold shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 rounded-xl">Đăng ký</button>
                </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex items-center justify-center mt-6">
            <a href="{{ route('login') }}"
                class="inline-flex items-center text-sm font-medium text-center text-gray-600 hover:text-gray-800">
                <span class="ml-2">Đã có tài khoản? Đăng nhập</span>
            </a>
        </div>

        <!-- Add this modal to your registration blade template -->
        <div id="verificationModal"
            class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-xl rounded-xl bg-white/95 backdrop-blur">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-semibold text-gray-900">Xác thực email</h3>
                    <div class="mt-2 px-7 py-3">
                        <p class="text-sm text-gray-500">Mã xác thực đã được gửi đến email của bạn. Vui lòng nhập mã gồm 6 chữ số bên dưới.</p>
                        <input type="text" id="verification-code" placeholder="Nhập mã 6 chữ số"
                            class="mt-4 w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <div id="verification-error" class="text-red-500 hidden mt-2"></div>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button id="verifyButton"
                            class="px-4 py-2 bg-blue-500 text-white text-base font-semibold rounded-lg w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            Xác thực
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
