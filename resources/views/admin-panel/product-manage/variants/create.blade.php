<x-app-layout>
    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 text-light">{{ __('changed_lang.add_variant') }} — {{ $product->title }}</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.product.variants.store', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">{{ __('changed_lang.type') }}</label>
                            <input type="text" name="type" class="form-control" required placeholder="{{ __('changed_lang.example_color') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('changed_lang.name') }}</label>
                            <input type="text" name="name" class="form-control" required placeholder="{{ __('changed_lang.example_red') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('changed_lang.price') }}</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('changed_lang.inventory') }}</label>
                            <input type="number" name="inventory" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('changed_lang.image') }}</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success btn-sm">{{ __('changed_lang.save_variant') }}</button>
                        <a href="{{ route('admin.product.variants.manage', $product->id) }}" class="btn btn-secondary btn-sm">{{ __('changed_lang.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
