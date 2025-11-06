<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductFaq;
use Illuminate\Http\Request;
use App\Helpers\TranslationHelper;
use App\Http\Controllers\Controller;

class ProductFaqController extends Controller
{
    // ✅ Manage Page
    public function manage($product_id)
    {
        $product = Product::with('faqs')->findOrFail($product_id);
        return view('admin-panel.product-manage.faqs.index', compact('product'));
    }

    // ✅ Create Page
    public function create($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('admin-panel.product-manage.faqs.create', compact('product'));
    }

    // ✅ Store Data
    public function store(Request $request, $product_id)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        // Translation (English + Arabic)
        $translatedQuestion = [
            'en' => $request->question,
            'ar' => TranslationHelper::translateToArabic($request->question),
        ];

        $translatedAnswer = [
            'en' => $request->answer,
            'ar' => TranslationHelper::translateToArabic($request->answer),
        ];

        ProductFaq::create([
            'product_id' => $product_id,
            'question' => $translatedQuestion,
            'answer' => $translatedAnswer,
        ]);

        return redirect()->route('admin.product.faqs.manage', $product_id)
            ->with('success', 'FAQ added successfully with both languages!');
    }

    // ✅ Edit Page
    public function edit($faq_id)
    {
        $faq = ProductFaq::findOrFail($faq_id);
        $product = Product::findOrFail($faq->product_id);
        return view('admin-panel.product-manage.faqs.edit', compact('faq', 'product'));
    }

    // ✅ Update FAQ
    public function update(Request $request, $faq_id)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $faq = ProductFaq::findOrFail($faq_id);

        // Translation (English + Arabic)
        $translatedQuestion = [
            'en' => $request->question,
            'ar' => TranslationHelper::translateToArabic($request->question),
        ];

        $translatedAnswer = [
            'en' => $request->answer,
            'ar' => TranslationHelper::translateToArabic($request->answer),
        ];

        $faq->update([
            'question' => $translatedQuestion,
            'answer' => $translatedAnswer,
        ]);

        return redirect()->route('admin.product.faqs.manage', $faq->product_id)
            ->with('success', 'FAQ updated successfully in both languages!');
    }

    // ✅ Delete
    public function destroy($faq_id)
    {
        $faq = ProductFaq::findOrFail($faq_id);
        $product_id = $faq->product_id;
        $faq->delete();

        return redirect()->route('admin.product.faqs.manage', $product_id)
            ->with('success', 'FAQ deleted successfully!');
    }
}
