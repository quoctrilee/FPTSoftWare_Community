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
            ->withCount('follows')
            ->with('friends')
            ->firstOrFail();

        $posts = Post::with('user')
            ->where('user_id', $user->id)
            ->withCount('comments', 'likes')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        if ($request->ajax()) {
            return response()->json($posts);
        }

        return view('profile', compact('user', 'currentUser', 'posts'));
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
}
