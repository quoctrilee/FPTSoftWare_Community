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
        $type = $request->input('type');

        $validate = $request->validate([
            'search' => 'required|max:255',
            'type' => 'required|in:user,post'
        ]);

        if ($type == 'user') {
            $results = User::where('name', $search)
                ->orWhere('username', $search)->get();
        } else if ($type == 'post') {
            $results = Post::where('content', 'like', '%' . $search . '%')->get();
        }
        return view('search-results', compact('currentUser', 'search', 'results', 'type'));
    }
}
