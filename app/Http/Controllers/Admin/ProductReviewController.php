<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductReview;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProductReviewController extends Controller
{
    public function allReviews() {
        $reviews = ProductReview::with('product', 'user')->get();
        return view('admin-panel.product-manage.reviews', compact('reviews'));
    }

    public function destroy($id) {
        $review = ProductReview::findOrFail($id);
        $review->delete();
        return redirect()->back()->with('success', 'Review deleted successfully.');
    }
}
