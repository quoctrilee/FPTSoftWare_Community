# Hệ thống Thông báo - VKU Community

## Tổng quan
Hệ thống thông báo đã được triển khai cho VKU Community với các tính năng giống như các mạng xã hội phổ biến.

## Các loại thông báo

### 1. **Thông báo Like** (❤️)
- Được tạo khi ai đó thích bài viết của bạn
- Hiển thị tên người thích và thông tin bài viết
- Click vào thông báo sẽ chuyển đến bài viết đó

### 2. **Thông báo Comment** (💬)
- Được tạo khi ai đó bình luận vào bài viết của bạn
- Hiển thị tên người bình luận
- Click vào thông báo sẽ chuyển đến bài viết để xem comment

### 3. **Thông báo Follow** (👤)
- Được tạo khi ai đó theo dõi bạn
- Hiển thị tên người theo dõi
- Click vào thông báo sẽ chuyển đến trang cá nhân của người đó

## Tính năng

### 1. **Hiển thị thông báo**
- Thông báo được hiển thị trong Right Sidebar
- Thông báo chưa đọc có background màu xanh nhạt
- Có dấu chấm xanh bên cạnh thông báo chưa đọc
- Hiển thị avatar của người gửi thông báo
- Hiển thị thời gian tương đối (vừa xong, 5 phút trước, 2 giờ trước, v.v.)

### 2. **Đánh dấu đã đọc**
- Click vào thông báo sẽ tự động đánh dấu là đã đọc
- Nút "Đánh dấu tất cả đã đọc" ở góc trên bên phải

### 3. **Tự động cập nhật**
- Thông báo tự động refresh mỗi 30 giây
- Không cần reload trang để xem thông báo mới

### 4. **Thông minh**
- Không tạo thông báo khi bạn tự like/comment bài viết của mình
- Không tạo thông báo khi bạn follow chính mình (đã ngăn chặn)

## Cấu trúc Database

### Bảng `notifications`
```sql
- id: ID thông báo
- user_id: ID người nhận thông báo
- sender_id: ID người gửi thông báo
- post_id: ID bài viết liên quan (nếu có)
- type: Loại thông báo (like, comment, follow)
- data: Dữ liệu JSON chứa thông tin chi tiết
- read_at: Thời gian đọc thông báo
- created_at: Thời gian tạo
- updated_at: Thời gian cập nhật
```

## API Endpoints

### 1. **Lấy danh sách thông báo**
```
GET /notifications
```
Trả về: Danh sách 20 thông báo gần nhất

### 2. **Đánh dấu thông báo đã đọc**
```
POST /notifications/{id}/mark-read
```
Đánh dấu một thông báo cụ thể là đã đọc

### 3. **Đánh dấu tất cả đã đọc**
```
POST /notifications/mark-all-read
```
Đánh dấu tất cả thông báo là đã đọc

### 4. **Lấy số lượng chưa đọc**
```
GET /notifications/unread-count
```
Trả về số lượng thông báo chưa đọc

## Files đã tạo/chỉnh sửa

### Controllers
- `app/Http/Controllers/NotificationController.php` - Controller quản lý thông báo
- `app/Http/Controllers/PostController.php` - Thêm logic tạo thông báo khi like/comment
- `app/Http/Controllers/FriendController.php` - Thêm logic tạo thông báo khi follow

### Models
- `app/Models/Notification.php` - Model với relationships và helper methods

### Views
- `resources/views/layouts/right-sidebar.blade.php` - UI hiển thị thông báo

### JavaScript
- `resources/js/notifications.js` - Logic load và xử lý thông báo
- `resources/js/app.js` - Import notifications.js

### Routes
- `routes/web.php` - Thêm routes cho thông báo

### Migrations
- `database/migrations/2025_10_10_170713_add_sender_and_post_to_notifications_table.php` - Thêm cột sender_id và post_id

## Cách hoạt động

1. **Khi có sự kiện** (like, comment, follow):
   - Hệ thống kiểm tra xem có phải self-action không
   - Tạo record mới trong bảng `notifications`
   - Lưu thông tin người gửi, người nhận, loại thông báo

2. **Hiển thị thông báo**:
   - JavaScript tự động load thông báo khi trang load
   - Format dữ liệu và hiển thị với UI đẹp
   - Auto-refresh mỗi 30 giây

3. **Tương tác**:
   - Click vào thông báo → Đánh dấu đã đọc → Chuyển đến trang liên quan
   - Click "Đánh dấu tất cả đã đọc" → Tất cả chuyển sang trạng thái đã đọc

## Testing

### Test thông báo Like:
1. Đăng nhập với user A
2. Tạo một bài viết
3. Đăng nhập với user B
4. Like bài viết của user A
5. Kiểm tra thông báo của user A

### Test thông báo Comment:
1. Đăng nhập với user A
2. Tạo một bài viết
3. Đăng nhập với user B
4. Comment vào bài viết của user A
5. Kiểm tra thông báo của user A

### Test thông báo Follow:
1. Đăng nhập với user A
2. Đăng nhập với user B
3. Follow user A
4. Kiểm tra thông báo của user A

## Tối ưu hiệu suất

- Sử dụng eager loading để giảm N+1 queries
- Chỉ load 20 thông báo gần nhất
- Cache avatar và thông tin người dùng
- Auto-refresh với interval hợp lý (30s)

## Future Enhancements

Có thể mở rộng thêm:
- Thông báo realtime với WebSocket/Pusher
- Badge hiển thị số thông báo chưa đọc
- Âm thanh khi có thông báo mới
- Phân loại thông báo theo tab
- Xóa thông báo
- Settings để bật/tắt từng loại thông báo
