<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductFaq;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductFaqController extends Controller
{
    public function index($product_id)
    {
        $product = Product::findOrFail($product_id);
        $faqs = ProductFaq::where('product_id', $product_id)->get();

        return response()->json([
            'success' => true,
            'product' => $product,
            'faqs' => $faqs
        ]);
    }

    public function store(Request $request, $product_id)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string'
        ]);

        $faq = ProductFaq::create([
            'product_id' => $product_id,
            'question' => $request->question,
            'answer' => $request->answer
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FAQ added successfully!',
            'faq' => $faq
        ]);
    }

    public function update(Request $request, $faq_id)
    {
        $faq = ProductFaq::findOrFail($faq_id);

        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string'
        ]);

        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FAQ updated successfully!',
            'faq' => $faq
        ]);
    }

    public function destroy($faq_id)
    {
        $faq = ProductFaq::findOrFail($faq_id);
        $faq->delete();

        return response()->json([
            'success' => true,
            'message' => 'FAQ deleted successfully!'
        ]);
    }
}
