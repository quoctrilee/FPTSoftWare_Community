<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\ViewedPost;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;
use Spatie\Image\Image as SpatieImage;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->input('per_page', 5);
        $page = $request->input('page', 1);

        // Lấy danh sách các bài viết mà người dùng đã xem
        $viewedPostIds = ViewedPost::where('user_id', $user->id)->pluck('post_id');

        // Lấy các bài viết chưa xem, sắp xếp theo thời gian tạo và phân trang
        $posts = Post::with('user')
            ->withCount('comments', 'likes')
            ->whereNotIn('id', $viewedPostIds)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        // Tính điểm cho các bài viết
        foreach ($posts as $post) {
            $post->score = $this->postService->calculateScore($post);
        }

        // Sắp xếp các bài viết theo điểm
        $posts = $posts->sortByDesc('score')->values();

        // Lưu thông tin bài viết đã xem vào cơ sở dữ liệu
        $viewedPosts = $posts->map(function ($post) use ($user) {
            return [
                'user_id' => $user->id,
                'post_id' => $post->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        ViewedPost::insertOrIgnore($viewedPosts);

        $currentUser = $user;
        return view('home', compact('posts', 'currentUser'));
    }

    public function loadMorePosts(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->input('per_page', 5);
        $page = $request->input('page', 1);

        // Lấy danh sách các bài viết mà người dùng đã xem
        $viewedPostIds = ViewedPost::where('user_id', $user->id)->pluck('post_id');

        // Lấy các bài viết chưa xem, sắp xếp theo thời gian tạo và phân trang
        $posts = Post::with('user')
            ->withCount('comments', 'likes')
            ->whereNotIn('id', $viewedPostIds)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        // Tính điểm cho các bài viết
        foreach ($posts as $post) {
            $post->score = $this->postService->calculateScore($post);
        }

        // Sắp xếp các bài viết theo điểm
        $posts = $posts->sortByDesc('score')->values();

        // Lưu thông tin bài viết đã xem vào cơ sở dữ liệu
        $viewedPosts = $posts->map(function ($post) use ($user) {
            return [
                'user_id' => $user->id,
                'post_id' => $post->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        ViewedPost::insertOrIgnore($viewedPosts);

        // Trả về dữ liệu JSON cho client
        return response()->json($posts);
    }
    public function likePost()
    {
        $user = Auth::user();
        $postId = request('post_id');

        // Kiểm tra xem người dùng đã like bài viết này chưa
        $isLiked = DB::table('likes')
            ->where('user_id', $user->id)
            ->where('post_id', $postId)
            ->exists();

        if ($isLiked) {
            // Nếu đã like rồi thì xóa like
            DB::table('likes')
                ->where('user_id', $user->id)
                ->where('post_id', $postId)
                ->delete();
            $liked = false;
        } else {
            // Nếu chưa like thì thêm like
            DB::table('likes')->insert([
                'user_id' => $user->id,
                'post_id' => $postId,
                'created_at' => now(),
            ]);
            $liked = true;

            // Tạo thông báo nếu người dùng không tự like bài viết của mình
            $postOwnerId = DB::table('posts')->where('id', $postId)->value('user_id');
            if ($postOwnerId != $user->id) {
                DB::table('notifications')->insert([
                    'user_id' => $postOwnerId,
                    'sender_id' => $user->id,
                    'post_id' => $postId,
                    'type' => 'like',
                    'data' => json_encode(['post_id' => $postId, 'liked_by' => $user->id]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $liked_count = DB::table('likes')->where('post_id', $postId)->count();
        return response()->json(['liked' => $liked, 'liked_count' => $liked_count]);
    }
    public function getCommentPost($post_id)
    {
        $currentUser = Auth::user();
        $post = Post::with('user')->where('id', $post_id)->first();
        $comments = $post->comments()->with('user')->get();

        if (request()->ajax()) {
            return response()->json($comments);
        }

        return view('post', compact('comments', 'post', 'currentUser'));
    }

    public function comment(Request $request)
    {
        $user = Auth::user();
        $content = $request->input('content');
        $postId = $request->input('post_id');

        // Thêm bình luận vào cơ sở dữ liệu
        DB::table('comments')->insert([
            'user_id' => $user->id,
            'post_id' => $postId,
            'content' => $content,
            'created_at' => now(),
        ]);

        // Tạo thông báo nếu người dùng không tự bình luận vào bài viết của mình
        $postOwnerId = DB::table('posts')->where('id', $postId)->value('user_id');
        if ($postOwnerId != $user->id) {
            DB::table('notifications')->insert([
                'user_id' => $postOwnerId,
                'sender_id' => $user->id,
                'post_id' => $postId,
                'type' => 'comment',
                'data' => json_encode(['post_id' => $postId, 'commented_by' => $user->id, 'content' => $content]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Trả về dữ liệu bình luận dưới dạng JSON
        $comment = [
            'user' => $user,
            'content' => $content,
            'created_at' => now(),
        ];

        return response()->json($comment);
    }


    public function createPost(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'files.*' => 'nullable|mimes:pdf,doc,docx,txt,xls,xlsx|max:10240',
        ]);

        $post = new Post();
        $post->user_id = Auth::id();
        $post->content = $request->content;

        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                // Generate unique filename
                $filename = 'post_images_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                // Save resized image using PHP GD library
                $originalImage = $this->resizeImage($image, 600, 600);
                $resizedPath = 'post_images/' . $filename;

                // Lưu ảnh đã resize vào storage/public qua Storage để đảm bảo tương thích môi trường
                Storage::disk('public')->put($resizedPath, $originalImage);
                $imagePaths[] = $resizedPath;
            }
            $post->image = implode(',', $imagePaths);
        }

        // File handling remains the same
        if ($request->hasFile('files')) {
            $filePaths = [];
            foreach ($request->file('files') as $file) {
                $filename = 'post_files_' . time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('post_files', $filename, 'public');
                $filePaths[] = $filePath;
            }
            $post->file = implode(',', $filePaths);
        }

        $post->save();

        return redirect()->route('home');
    }

    public function updatePost(Request $request, Post $post)
    {
        $this->validate($request, [
            'content' => 'required|string|max:1000',
        ]);

        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $post->content = $request->input('content');
        $post->save();

        // Trả về JSON nếu là AJAX
        if ($request->ajax()) {
            return response()->json(['success' => true, 'post' => $post]);
        }

        return back();
    }

    public function deletePost(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $post->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    // Helper method for image resizing using Intervention Image
    private function resizeImage($image, $maxWidth, $maxHeight)
    {
        // Dùng Intervention Image để mở, xoay đúng EXIF; chỉ resize nếu vượt quá ngưỡng
        $extension = strtolower($image->getClientOriginalExtension());
        $img = Image::read($image->getRealPath())->orient();

        $originalWidth = $img->width();
        $originalHeight = $img->height();

        // Nếu ảnh đã nhỏ hơn hoặc bằng ngưỡng, trả nguyên bytes để tránh chỉnh sửa không cần thiết
        if ($originalWidth <= $maxWidth && $originalHeight <= $maxHeight) {
            return file_get_contents($image->getRealPath());
        }

        // Tính toán kích thước mục tiêu theo tỉ lệ để không vượt quá khung và không méo
        $scale = min($maxWidth / $originalWidth, $maxHeight / $originalHeight, 1);
        $targetWidth = (int) floor($originalWidth * $scale);
        $targetHeight = (int) floor($originalHeight * $scale);
        if ($targetWidth > 0 && $targetHeight > 0 && ($targetWidth !== $originalWidth || $targetHeight !== $originalHeight)) {
            $img->resize($targetWidth, $targetHeight);
        }

        // Encode về định dạng tương ứng, ưu tiên chất lượng hợp lý để giảm dung lượng
        switch ($extension) {
            case 'png':
                // Mức nén ~80 để cân bằng chất lượng/kích thước
                return (string) $img->toPng(80);
            case 'gif':
                return (string) $img->toGif();
            case 'webp':
                return (string) $img->toWebp(80);
            default:
                // Mặc định jpg chất lượng 82 để tối ưu kích thước
                return (string) $img->toJpeg(82);
        }
    }
}
