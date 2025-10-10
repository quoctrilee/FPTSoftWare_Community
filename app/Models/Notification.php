<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 'sender_id', 'post_id', 'type', 'data', 'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    /**
     * Người nhận thông báo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Người gửi thông báo (người like, comment, hoặc follow)
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Bài viết liên quan đến thông báo
     */
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    /**
     * Kiểm tra thông báo đã đọc chưa
     */
    public function isRead()
    {
        return !is_null($this->read_at);
    }

    /**
     * Lấy thông điệp hiển thị của thông báo
     */
    public function getMessage()
    {
        $data = $this->data;
        
        // Lấy thông tin người gửi
        $senderId = null;
        if (isset($data['liked_by'])) {
            $senderId = $data['liked_by'];
        } elseif (isset($data['commented_by'])) {
            $senderId = $data['commented_by'];
        } elseif (isset($data['followed_by'])) {
            $senderId = $data['followed_by'];
        }

        $sender = $senderId ? User::find($senderId) : null;
        $senderUsername = $sender ? $sender->username : 'Ai đó';

        switch ($this->type) {
            case 'like':
                return $senderUsername . ' đã thích bài viết của bạn';
            case 'comment':
                return $senderUsername . ' đã bình luận về bài viết của bạn';
            case 'follow':
                return $senderUsername . ' đã bắt đầu theo dõi bạn';
            default:
                return 'Bạn có một thông báo mới';
        }
    }

    /**
     * Lấy URL liên kết của thông báo
     */
    public function getUrl()
    {
        $data = $this->data;

        if ($this->type === 'follow') {
            $senderId = $data['followed_by'] ?? null;
            $sender = $senderId ? User::find($senderId) : null;
            return $sender ? route('profile', ['username' => $sender->username]) : '#';
        }

        if (isset($data['post_id'])) {
            return route('get-comment-post', ['post_id' => $data['post_id']]);
        }

        return '#';
    }
}
