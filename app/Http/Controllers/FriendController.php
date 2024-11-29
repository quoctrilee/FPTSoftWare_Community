<?php

namespace App\Http\Controllers;

use App\Models\Friend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendController extends Controller
{
    public function index()
    {
        // Lấy người dùng hiện tại đã được xác thực
        $currentUser = Auth::user();

        // Truy vấn danh sách bạn bè của người dùng hiện tại
        $friends = Friend::where('user_id', $currentUser->id)
            ->with('user') // Tải mối quan hệ 'user' liên quan đến mỗi bản ghi 'Friend'
            ->get();


        // Trả về view 'friends' với các biến 'currentUser' và 'friends'
        return view('friends', compact('currentUser', 'friends'));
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

        $isFriend = Friend::where('user_id', $currentUser->id)
            ->where('friend_id', $friendId)
            ->first();

        try {
            if ($isFriend) {
                // Nếu đã kết bạn, hủy kết bạn
                $isFriend->delete();
                $status = 'unfriended';
            } else {
                // Nếu chưa kết bạn, thêm kết bạn
                Friend::create([
                    'user_id' => $currentUser->id,
                    'friend_id' => $friendId,
                ]);
                $status = 'friended';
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
