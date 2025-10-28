<x-app-layout>
    <main class="container my-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">{{ __('changed_lang.create_product') }}
</h5>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                    @csrf

                    <!-- Name, Price & Coupon -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.name') }}</label>
                            <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.price') }}</label>
                            <input type="number" class="form-control" name="price" value="{{ old('price') }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.is_coupon') }}</label>
                            <select name="is_coupon" class="form-select">
                                <option value="" disabled selected>Select option</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Material & Brand -->
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <label class="form-label">{{ __('changed_lang.material') }}</label>
                            <input type="text" class="form-control" name="process" value="{{ old('process') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">{{ __('changed_lang.brand') }}</label>
                            <select name="brand_id" class="form-select">
                                <option value="">{{ __('changed_lang.select_brand') }}</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('changed_lang.categories') }}</label>
                        <input id="categoriesInput" class="form-control" placeholder="Search or add categories">
                        <small class="text-muted">{{ __('changed_lang.type_or_select_multiple_categories') }}(press Enter to add)</small>
                    </div>

                    <!-- Dimensions -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.length') }}</label>
                            <input type="text" class="form-control" name="length" value="{{ old('length') }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.width') }}</label>
                            <input type="text" class="form-control" name="width" value="{{ old('width') }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.height') }}</label>
                            <input type="text" class="form-control" name="height" value="{{ old('height') }}">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('changed_lang.description') }}</label>
                        <textarea class="form-control" name="text">{{ old('text') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg">{{ __('changed_lang.update_product') }}</button>
                </form>
            </div>
        </div>
    </main>

    <!-- Tagify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        // ---------------- Tagify Categories ----------------
        const categories = [
            @foreach($categories as $cat)
                { id: {{ $cat->id }}, value: "{{ $cat->category }}" },
            @endforeach
        ];
        const input = document.querySelector('#categoriesInput');
        const tagify = new Tagify(input, {
            whitelist: categories,
            enforceWhitelist: false,
            dropdown: {
                enabled: 1, // show suggestions when typing
                maxItems: 10, // show max 10 suggestions
                closeOnSelect: false, // keep dropdown open for multiple selections
                highlightFirst: true,
                fuzzySearch: true,
                classname: 'tags-look'
            },
            maxTags: 20,
            originalInputValueFormat: valuesArr => valuesArr.map(item => item.id || item.value).join(',')
        });

        document.querySelector('#productForm').addEventListener('submit', function () {
            const selected = tagify.value.map(tag => {
                const found = categories.find(c => c.value === tag.value);
                return found ? found.id : tag.value;
            });
            selected.forEach(id => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'categories[]';
                hidden.value = id;
                this.appendChild(hidden);
            });
        });
    </script>
</x-app-layout>
