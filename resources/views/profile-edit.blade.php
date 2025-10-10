@extends('layouts.app')

@section('profile')
    <div class="max-w-2xl w-full p-4 bg-white rounded-md h-max">
        {{-- Avatar center top --}}
        <div class="w-full flex justify-center mb-6">
            <div class="relative w-28 h-28 rounded-full overflow-hidden border-4 border-white shadow">
                <img id="avatarPreview" src="{{ asset('storage/' . $currentUser->profile_picture) }}" alt="Avatar"
                    class="w-full h-full object-cover" />
                <input id="avatarInput" type="file" accept="image/*" class="hidden" />
                <button id="changeAvatarBtn"
                    class="absolute bottom-2 right-2 bg-gray-800/70 text-white text-xs px-2 py-1 rounded">Đổi ảnh</button>
            </div>
        </div>

        {{-- Form fields --}}
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-gray-600 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username', $currentUser->username) }}"
                    class="w-full p-2 border rounded" />
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Bio</label>
                <textarea name="bio" rows="3" class="w-full p-2 border rounded">{{ old('bio', $currentUser->bio) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Ngày sinh</label>
                    <input type="date" name="birthdate" value="{{ old('birthdate', optional($currentUser->birthdate)->format('Y-m-d')) }}"
                        class="w-full p-2 border rounded" />
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Địa điểm</label>
                    <input type="text" name="location" value="{{ old('location', $currentUser->location) }}"
                        class="w-full p-2 border rounded" />
                </div>
            </div>

            @if (session('status'))
                <div class="text-green-600 text-sm">{{ session('status') }}</div>
            @endif

            <div>
                <button type="submit" class="w-full py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('avatarInput')
            const preview = document.getElementById('avatarPreview')
            const changeBtn = document.getElementById('changeAvatarBtn')

            changeBtn.addEventListener('click', function () {
                input.click()
            })

            input.addEventListener('change', function () {
                const file = input.files[0]
                if (!file) return

                const formData = new FormData()
                formData.append('avatar', file)

                fetch('{{ route('profile.avatar') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                })
                    .then(res => {
                        if (!res.ok) throw new Error('Upload failed')
                        return res.json()
                    })
                    .then(data => {
                        if (data.avatar_url) {
                            preview.src = data.avatar_url
                        }
                    })
                    .catch(() => alert('Không thể cập nhật ảnh đại diện'))
            })
        })
    </script>
@endsection


