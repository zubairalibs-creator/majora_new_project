<x-app-layout>
    <div class="card my-4 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 text-light">{{ __('changed_lang.edit_faq') }} — {{ $product->title }}</h6>
            <a href="{{ route('admin.product.faqs.manage', $product->id) }}" class="btn btn-light btn-sm">← {{ __('changed_lang.back') }}</a>
        </div>

        <div class="card-body px-4 pt-3 pb-4">
            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.product.faqs.update', $faq->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">{{ __('changed_lang.question') }}</label>
                    <input type="text" name="question" value="{{ $faq->question }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('changed_lang.answer') }}</label>
                    <textarea id="answer" name="answer" class="form-control" required>{{ $faq->answer }}</textarea>
                </div>
                <button type="submit" class="btn btn-success">{{ __('changed_lang.update_faq') }}</button>
            </form>
        </div>
    </div>

    <script>
        tinymce.init({
            selector: '#answer',
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave();
                });
            }
        });

        $('form').on('submit', function () {
            tinymce.triggerSave();
        });
    </script>
</x-app-layout>
