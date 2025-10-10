<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FriendController extends Controller
{
    public function index()
    {
        // Lấy người dùng hiện tại đã được xác thực
        $currentUser = Auth::user();

        // Danh sách người dùng hiện tại đang theo dõi
        $follows = Follow::where('user_id', $currentUser->id)
            ->with('followedUser')
            ->get();


        // Trả về view 'friends' với các biến 'currentUser' và 'follows'
        return view('friends', compact('currentUser', 'follows'));
    }

    public function manageFriend(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'friend_id' => 'required|exists:users,id'
        ]);

        $currentUser = Auth::user();
        $friendId = $request->input('friend_id');

        // Prevent self-following
        if ($currentUser->id == $friendId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn không thể theo dõi chính mình'
            ], 400);
        }

        $isFollowing = Follow::where('user_id', $currentUser->id)
            ->where('followed_user_id', $friendId)
            ->first();

        try {
            if ($isFollowing) {
                // Nếu đang theo dõi, thì hủy theo dõi
                $isFollowing->delete();
                $status = 'unfriended';
            } else {
                // Nếu chưa theo dõi, tạo follow
                Follow::create([
                    'user_id' => $currentUser->id,
                    'followed_user_id' => $friendId,
                ]);
                $status = 'friended';

                // Tạo thông báo cho người được follow
                DB::table('notifications')->insert([
                    'user_id' => $friendId,
                    'sender_id' => $currentUser->id,
                    'type' => 'follow',
                    'data' => json_encode(['followed_by' => $currentUser->id]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return response()->json([
                'status' => $status,
                'message' => $status === 'friended'
                    ? 'Đã theo dõi thành công'
                    : 'Đã hủy theo dõi'
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại'
            ], 500);
        }
    }
}
