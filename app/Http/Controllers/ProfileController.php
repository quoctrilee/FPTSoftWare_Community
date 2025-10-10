<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $perPage = $request->input('per_page', 5);
        $page = $request->input('page', 1);

        $user = User::where('username', $request->username)
            ->withCount(['followers'])
            ->firstOrFail();

        // Lấy tối đa 3 người theo dõi gần nhất kèm thông tin user để hiển thị avatar
        $topFollowers = \App\Models\Follow::with('user')
            ->where('followed_user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        // Kiểm tra xem user hiện tại có đang follow người dùng được xem không
        $isFollowing = false;
        if ($currentUser && $currentUser->id !== $user->id) {
            $isFollowing = \App\Models\Follow::where('user_id', $currentUser->id)
                ->where('followed_user_id', $user->id)
                ->exists();
        }

        $posts = Post::with('user')
            ->where('user_id', $user->id)
            ->withCount('comments', 'likes')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        if ($request->ajax()) {
            return response()->json($posts);
        }

        return view('profile', compact('user', 'currentUser', 'posts', 'topFollowers', 'isFollowing'));
    }

    public function loadMorePosts(Request $request)
    {
        $perPage = $request->input('per_page', 5);
        $page = $request->input('page', 1);

        $username = $request->username;
        $user = User::where('username', $username)->firstOrFail();

        $posts = Post::with('user')
            ->where('user_id', $user->id)
            ->withCount('comments', 'likes')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);


        return response()->json($posts);
    }

    public function edit(Request $request, string $username)
    {
        $currentUser = Auth::user();
        $user = User::where('username', $username)->firstOrFail();

        // Chỉ cho phép sửa trang cá nhân của chính mình
        abort_unless($currentUser && $currentUser->id === $user->id, 403);

        return view('profile-edit', compact('user', 'currentUser'));
    }

    public function update(Request $request)
    {
        $currentUser = Auth::user();

        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $currentUser->id,
            'bio' => 'nullable|string',
            'birthdate' => 'nullable|date',
            'location' => 'nullable|string|max:255',
        ]);

        $currentUser->update($validated);

        return redirect()->route('profile.edit', ['username' => $currentUser->username])
            ->with('status', 'Cập nhật thành công');
    }

    public function updateAvatar(Request $request)
    {
        $currentUser = Auth::user();

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Lưu file avatar vào disk public/profile_pictures
        $path = $request->file('avatar')->store('profile_pictures', 'public');

        $currentUser->profile_picture = $path;
        $currentUser->save();

        return response()->json([
            'status' => 'success',
            'avatar_url' => asset('storage/' . $path),
        ]);
    }

    public function info(Request $request, string $username)
    {
        $currentUser = Auth::user();
        $user = User::where('username', $username)
            ->withCount(['followers'])
            ->firstOrFail();

        return view('profile-info', compact('user', 'currentUser'));
    }

    public function followers(Request $request, string $username)
    {
        $currentUser = Auth::user();
        $user = User::where('username', $username)->firstOrFail();

        $followers = \App\Models\Follow::with('user')
            ->where('followed_user_id', $user->id)
            ->latest()
            ->paginate(20);

        return view('profile-followers', compact('user', 'currentUser', 'followers'));
    }
}
