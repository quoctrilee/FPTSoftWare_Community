<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Lấy danh sách thông báo của người dùng hiện tại
     */
    public function index()
    {
        $user = Auth::user();
        
        $notifications = Notification::where('user_id', $user->id)
            ->with(['sender', 'post.user'])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        // Format notifications with additional data
        $formattedNotifications = $notifications->map(function($notification) {
            return [
                'id' => $notification->id,
                'type' => $notification->type,
                'data' => $notification->data,
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at,
                'message' => $notification->getMessage(),
                'url' => $notification->getUrl(),
                'sender' => $notification->sender ? [
                    'id' => $notification->sender->id,
                    'username' => $notification->sender->username,
                    'profile_picture' => $notification->sender->profile_picture,
                ] : null,
            ];
        });

        return response()->json($formattedNotifications);
    }

    /**
     * Đánh dấu thông báo đã đọc
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($notification) {
            $notification->read_at = now();
            $notification->save();
            
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error'], 404);
    }

    /**
     * Đánh dấu tất cả thông báo là đã đọc
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['status' => 'success']);
    }

    /**
     * Lấy số lượng thông báo chưa đọc
     */
    public function unreadCount()
    {
        $user = Auth::user();
        
        $count = Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Hiển thị trang thông báo
     */
    public function page()
    {
        $currentUser = Auth::user();
        return view('notifications', compact('currentUser'));
    }

    /**
     * Xóa một thông báo
     */
    public function delete($id)
    {
        $user = Auth::user();
        
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($notification) {
            $notification->delete();
            return response()->json(['status' => 'success', 'message' => 'Đã xóa thông báo']);
        }

        return response()->json(['status' => 'error', 'message' => 'Không tìm thấy thông báo'], 404);
    }

    /**
     * Xóa tất cả thông báo
     */
    public function deleteAll()
    {
        $user = Auth::user();
        
        Notification::where('user_id', $user->id)->delete();

        return response()->json(['status' => 'success', 'message' => 'Đã xóa tất cả thông báo']);
    }
}
