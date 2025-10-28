<x-app-layout>
    <div class="card my-4 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 text-light">Edit FAQ — {{ $product->title }}</h6>
            <a href="{{ route('admin.product.faqs.manage', $product->id) }}" class="btn btn-light btn-sm">← Back</a>
        </div>

        <div class="card-body px-4 pt-3 pb-4">
            <form action="{{ route('admin.product.faqs.update', $faq->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Question</label>
                    <input type="text" name="question" value="{{ $faq->question }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Answer</label>
                    <textarea name="answer" class="form-control" required>{{ $faq->answer }}</textarea>
                </div>
                <button type="submit" class="btn btn-success">Update FAQ</button>
            </form>
        </div>
    </div>
</x-app-layout>
