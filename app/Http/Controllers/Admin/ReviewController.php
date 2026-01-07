<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Danh sách đánh giá
     */
    public function index(Request $request)
    {
        $query = Review::latest();
        
        if ($request->status === 'pending') {
            $query->pending();
        } elseif ($request->status === 'approved') {
            $query->approved();
        }
        
        $reviews = $query->paginate(15);
        
        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Duyệt đánh giá
     */
    public function approve(Review $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);
        
        return back()->with('success', $review->is_approved ? 'Đã duyệt đánh giá.' : 'Đã hủy duyệt đánh giá.');
    }

    /**
     * Toggle nổi bật
     */
    public function toggleFeatured(Review $review)
    {
        $review->update(['is_featured' => !$review->is_featured]);
        
        return back()->with('success', $review->is_featured ? 'Đã đánh dấu nổi bật.' : 'Đã bỏ nổi bật.');
    }

    /**
     * Xóa đánh giá
     */
    public function destroy(Review $review)
    {
        // Xóa ảnh nếu có
        if ($review->images && is_array($review->images)) {
            foreach ($review->images as $image) {
                \Storage::disk('public')->delete($image);
            }
        }
        
        $review->delete();
        
        return back()->with('success', 'Đã xóa đánh giá.');
    }

    /**
     * Phản hồi đánh giá
     */
    public function reply(Request $request, Review $review)
    {
        $validated = $request->validate([
            'admin_reply' => 'required|string',
        ]);

        $review->update([
            'admin_reply' => $validated['admin_reply'],
            'admin_replied_at' => now(),
        ]);

        return back()->with('success', 'Đã gửi phản hồi thành công.');
    }
}
