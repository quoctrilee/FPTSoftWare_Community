<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        return view('search', compact('currentUser'));
    }

    public function search(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->input('search');
        $type = $request->input('type', 'user'); // Default type là 'user'

        // Validate input
        $request->validate([
            'search' => 'required|max:255',
            'type' => 'required|in:user,post'
        ]);

        $results = collect(); // Khởi tạo collection rỗng

        if ($type == 'user') {
            // Tìm kiếm user theo tên (name) và username
            $results = User::where(function($query) use ($search) {
                    $query->where('username', 'like', '%' . $search . '%')
                          ->orWhere('name', 'like', '%' . $search . '%');
                })
                ->with(['posts', 'followers', 'follows']) // Eager loading để tối ưu
                ->withCount(['posts', 'followers', 'follows']) // Đếm số lượng
                ->paginate(20);
                
        } else if ($type == 'post') {
            // Tìm kiếm bài viết theo nội dung (content)
            $results = Post::where('content', 'like', '%' . $search . '%')
                ->with(['user', 'likes', 'comments']) // Eager loading
                ->withCount(['likes', 'comments']) // Đếm số lượng
                ->orderBy('created_at', 'desc') // Sắp xếp theo thời gian mới nhất
                ->paginate(20);
        }

        return view('search-results', compact('currentUser', 'search', 'results', 'type'));
    }
}