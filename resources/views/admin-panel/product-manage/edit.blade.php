<x-app-layout>
    <style>
        .custom-input {
            background-color: #fff;
            border: 1px solid #d2d6da;
            padding: .5rem .75rem;
            font-size: 1rem;
            line-height: 1.5rem;
            box-shadow: none;
            cursor: pointer;
            min-height: 40px;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag-input-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            min-height: 40px;
            padding: 0.25rem 0;
        }

        .badge-category {
            background-color: #0d6efd;
            color: #fff;
            border-radius: 0.375rem;
            padding: 0.35rem 0.65rem;
            display: inline-flex;
            align-items: center;
            font-size: 0.875rem;
        }

        .badge-category span {
            margin-left: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1em;
        }

        .dropdown-menu-custom {
            width: 100%;
            max-height: 250px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 0.375rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 4px;
            padding: 0.5rem;
            background: white;
            z-index: 1050;
            position: absolute;
            display: none;
        }

        .dropdown-item-custom {
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            border-radius: 0.25rem;
        }

        .dropdown-item-custom:hover {
            background-color: #f8f9fa;
        }

        .search-input {
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            width: 100%;
        }

        .position-relative {
            position: relative;
        }
    </style>

    <main class="container my-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">{{ __('changed_lang.edit_product') }}</h5>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.product.update', $product->id) }}" method="POST"
                    enctype="multipart/form-data" id="productForm">
                    @csrf
                    @method('PUT')

                    <!-- Name, Price & Coupon -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.name') }}</label>
                            <input type="text" class="form-control" name="title" value="{{ old('title', $product->title) }}" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.price') }}</label>
                            <input type="number" class="form-control" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.is_coupon') }}</label>
                            <label class="form-label">{{ __('changed_lang.is_coupon') }}</label>
                            <select name="is_coupon" class="form-select">
                                <option value="1" {{ old('is_coupon', $product->is_coupon) == 1 ? 'selected' : '' }}>{{ __('changed_lang.yes') }}</option>
                                <option value="0" {{ old('is_coupon', $product->is_coupon) == 0 ? 'selected' : '' }}>{{ __('changed_lang.no') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Material & Brand -->
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <label class="form-label">{{ __('changed_lang.material') }}</label>
                            <input type="text" class="form-control" name="process" value="{{ old('process', $product->process) }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">{{ __('changed_lang.brand') }}</label>
                            <label class="form-label">{{ __('changed_lang.brand') }}</label>
                            <select name="brand_id" class="form-select">
                                <option value="">{{ __('changed_lang.select_brand') }}</option>
                                <option value="">{{ __('changed_lang.select_brand') }}</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Categories (Search + Tags + Dropdown) -->
                    <div class="mb-3 position-relative">
                        <label class="form-label fw-semibold">{{ __('changed_lang.categories') }}</label>
                        <!-- Clickable Input Area -->
                        <div class="custom-input tag-input-container" id="categoryInputBox" onclick="openDropdown()">
                            <div id="selectedTags"></div>
                            <div id="placeholder" style="color:#6b7280; pointer-events:none;">
                               {{ __('changed_lang.click_to_select_categories') }}
                            </div>
                        </div>

                        <!-- Dropdown -->
                        <div id="categoryDropdown" class="dropdown-menu-custom">
                            <input
                                type="text"
                                id="searchCategory"
                                class="search-input mb-2"
                                placeholder="Search categories..."
                                autocomplete="off"
                            >
                            <div id="categoryList"></div>
                        </div>

                        <!-- Hidden Inputs -->
                        <div id="categoryHiddenInputs"></div>
                    </div>

                    <!-- Dimensions -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.length') }}</label>
                            <input type="text" class="form-control" name="length" value="{{ old('length', $product->length) }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.width') }}</label>
                            <input type="text" class="form-control" name="width" value="{{ old('width', $product->width) }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">{{ __('changed_lang.height') }}</label>
                            <input type="text" class="form-control" name="height" value="{{ old('height', $product->height) }}">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('changed_lang.description') }}</label>
                        <textarea class="form-control" name="text" rows="4">{{ old('text', $product->description) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg">{{ __('changed_lang.update_product') }}</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        // All categories from Laravel
        const allCategories = @json($categories->map(function ($c) {
            return ['id' => $c->id, 'name' => $c->category];
        })->toArray());

        // Pre-selected categories from product
        const preSelected = @json($product->categories->map(function ($c) {
            return ['id' => $c->id, 'name' => $c->category];
        })->toArray());

        let selectedCategories = preSelected.length > 0 ? [...preSelected] : [];

        // Open dropdown
        function openDropdown() {
            const dropdown = document.getElementById('categoryDropdown');
            dropdown.style.display = 'block';
            setTimeout(() => document.getElementById('searchCategory').focus(), 100);
            renderCategoryList();
        }

        // Close dropdown
        function closeDropdown() {
            document.getElementById('categoryDropdown').style.display = 'none';
        }

        // Click outside to close
        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('categoryDropdown');
            const inputBox = document.getElementById('categoryInputBox');
            if (!dropdown.contains(e.target) && !inputBox.contains(e.target)) {
                closeDropdown();
            }
        });

        // Prevent close when clicking inside
        document.getElementById('categoryDropdown').addEventListener('click', e => e.stopPropagation());

        // Select category
        function selectCategory(id, name) {
            id = parseInt(id);
            if (!selectedCategories.find(c => c.id === id)) {
                selectedCategories.push({ id, name });
                renderTags();
                renderCategoryList();
                document.getElementById('searchCategory').value = '';
            }
        }

        // Remove category
        function removeCategory(id) {
            selectedCategories = selectedCategories.filter(c => c.id !== id);
            renderTags();
            renderCategoryList();
        }

        // Render selected tags
        function renderTags() {
            const tagsContainer = document.getElementById('selectedTags');
            const hiddenContainer = document.getElementById('categoryHiddenInputs');
            const placeholder = document.getElementById('placeholder');

            tagsContainer.innerHTML = '';
            hiddenContainer.innerHTML = '';

            if (selectedCategories.length === 0) {
                placeholder.style.display = 'block';
            } else {
                placeholder.style.display = 'none';
            }

            selectedCategories.forEach(cat => {
                const tag = document.createElement('div');
                tag.className = 'badge-category';
                tag.innerHTML = `${cat.name}<span onclick="removeCategory(${cat.id})">×</span>`;
                tagsContainer.appendChild(tag);

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'categories[]';
                input.value = cat.id;
                hiddenContainer.appendChild(input);
            });
        }

        // Render category list with search
        function renderCategoryList() {
            const query = document.getElementById('searchCategory').value.toLowerCase().trim();
            const list = document.getElementById('categoryList');
            list.innerHTML = '';

            const filtered = allCategories.filter(cat => {
                const matches = cat.name.toLowerCase().includes(query);
                const notSelected = !selectedCategories.some(s => s.id === cat.id);
                return matches && notSelected;
            });

            if (filtered.length === 0) {
                const item = document.createElement('div');
                item.className = 'dropdown-item-custom text-muted';
                item.textContent = query ? '{{ __('changed_lang.no_results_found') }}' : '{{ __('changed_lang.no_categories_available') }}';
                list.appendChild(item);
                return;
            }

            filtered.forEach(cat => {
                const item = document.createElement('div');
                item.className = 'dropdown-item-custom';
                item.textContent = cat.name;
                item.onclick = () => selectCategory(cat.id, cat.name);
                list.appendChild(item);
            });
        }

        // Search input listener
        document.getElementById('searchCategory').addEventListener('input', renderCategoryList);

        // Initialize
        document.addEventListener('DOMContentLoaded', function () {
            renderTags();
            renderCategoryList();
        });
    </script>
</x-app-layout>
