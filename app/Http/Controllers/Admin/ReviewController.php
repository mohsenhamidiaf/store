<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => 'nullable|in:approved,pending',
        ]);

        $query = Review::with(['user', 'product'])->latest();

        $search = trim($filters['q'] ?? '');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (($filters['status'] ?? null) === 'approved') {
            $query->where('is_approved', true);
        } elseif (($filters['status'] ?? null) === 'pending') {
            $query->where('is_approved', false);
        }

        $reviews = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Review::count(),
            'approved' => Review::where('is_approved', true)->count(),
            'pending' => Review::where('is_approved', false)->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    public function updateStatus(Review $review)
    {
        $review->update([
            'is_approved' => !$review->is_approved,
        ]);

        return back()->with(
            'success',
            $review->is_approved
                ? 'نظر با موفقیت تأیید شد.'
                : 'تأیید نظر لغو شد.'
        );
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with(
            'success',
            'نظر با موفقیت حذف شد.'
        );
    }
}
