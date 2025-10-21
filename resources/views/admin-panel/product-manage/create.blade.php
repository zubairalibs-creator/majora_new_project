<x-app-layout>
    <main class="container my-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">
                    {{ isset($product) ? 'Edit Product' : 'Create Product' }}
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

                <form action="{{ isset($product) ? route('admin.product.update', $product->id) : route('admin.product.store') }}" 
                      method="POST" enctype="multipart/form-data" id="productForm">
                    @csrf
                    @if(isset($product))
                        @method('PUT')
                    @endif

                    <!-- Name, Price & Coupon -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="title" 
                                   value="{{ old('title', $product->title ?? '') }}" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" 
                                   value="{{ old('price', $product->price ?? '') }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Is Coupon</label>
                            <select name="is_coupon" class="form-select">
                                <option value="" disabled>Select option</option>
                                <option value="1" {{ old('is_coupon', $product->is_coupon ?? '') == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('is_coupon', $product->is_coupon ?? '') == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Material & Brand -->
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <label class="form-label">Material</label>
                            <input type="text" class="form-control" name="process" 
                                   value="{{ old('process', $product->process ?? '') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-select">
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" 
                                        {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Categories</label>
                        <input id="categoriesInput" class="form-control"
                               placeholder="Select or add categories"
                               value="{{ isset($product) ? $product->categories->pluck('category')->implode(',') : old('categories', '') }}">
                        <small class="text-muted">Type or select multiple categories (press Enter to add)</small>
                    </div>

                    <!-- Dimensions -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">Length</label>
                            <input type="text" class="form-control" name="length" 
                                   value="{{ old('length', $product->length ?? '') }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Width</label>
                            <input type="text" class="form-control" name="width" 
                                   value="{{ old('width', $product->width ?? '') }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Height</label>
                            <input type="text" class="form-control" name="height" 
                                   value="{{ old('height', $product->height ?? '') }}">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="text">{{ old('text', $product->description ?? '') }}</textarea>
                    </div>

                    <!-- Product Variants -->
                    <div class="mb-4">
                        <h5>Product Variants</h5>
                        <table class="table table-bordered" id="variantsTable">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Inventory</th>
                                    <th>Image</th>
                                    <th>
                                        <button type="button" class="btn btn-success btn-sm" onclick="addVariant()">+</button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $variants = old('variants_data') ? json_decode(old('variants_data'), true) : ($product->variants ?? []);
                                @endphp
                                @foreach($variants as $i => $variant)
                                    <tr data-id="{{ $i }}">
                                        <td>
                                            <select class="form-select" name="variants[{{ $i }}][type]" required>
                                                <option value="" disabled>Select Type</option>
                                                <option value="Weight" {{ ($variant['type'] ?? '') == 'Weight' ? 'selected' : '' }}>Weight</option>
                                                <option value="Color" {{ ($variant['type'] ?? '') == 'Color' ? 'selected' : '' }}>Color</option>
                                                <option value="Size" {{ ($variant['type'] ?? '') == 'Size' ? 'selected' : '' }}>Size</option>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control" name="variants[{{ $i }}][name]" value="{{ $variant['name'] ?? '' }}" required></td>
                                        <td><input type="number" class="form-control" name="variants[{{ $i }}][price]" value="{{ $variant['price'] ?? '' }}" step="0.01" required></td>
                                        <td><input type="number" class="form-control" name="variants[{{ $i }}][inventory]" value="{{ $variant['inventory'] ?? '' }}" required></td>
                                        <td>
                                            <input type="file" class="form-control" name="variants[{{ $i }}][image]">
                                            @if(!empty($variant['image']))
                                                <img src="{{ asset($variant['image']) }}" width="50" class="mt-1 rounded border">
                                            @endif
                                        </td>
                                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeVariant({{ $i }})">-</button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <input type="hidden" name="variants_data" id="variantsData" value='{{ old("variants_data", json_encode($variants)) }}'>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg">
                        {{ isset($product) ? 'Update Product' : 'Create Product' }}
                    </button>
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
            whitelist: categories.map(c => c.value),
            enforceWhitelist: false,
            dropdown: { enabled: 0 }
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

        // ---------------- Product Variants ----------------
        let variantCounter = {{ count($variants) }};

        function addVariant() {
            const tbody = document.querySelector("#variantsTable tbody");
            const row = document.createElement("tr");
            row.setAttribute("data-id", variantCounter);
            row.innerHTML = `
                <td>
                    <select class="form-select" name="variants[${variantCounter}][type]" required>
                        <option value="" disabled selected>Select Type</option>
                        <option value="Weight">Weight</option>
                        <option value="Color">Color</option>
                        <option value="Size">Size</option>
                    </select>
                </td>
                <td><input type="text" class="form-control" name="variants[${variantCounter}][name]" required></td>
                <td><input type="number" class="form-control" name="variants[${variantCounter}][price]" step="0.01" min="0" required></td>
                <td><input type="number" class="form-control" name="variants[${variantCounter}][inventory]" min="0" required></td>
                <td><input type="file" class="form-control" name="variants[${variantCounter}][image]"></td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeVariant(${variantCounter})">-</button></td>
            `;
            tbody.appendChild(row);
            variantCounter++;
            updateVariantsData();
        }

        function removeVariant(id) {
            const row = document.querySelector(`#variantsTable tr[data-id='${id}']`);
            if(row) row.remove();
            updateVariantsData();
        }

        function updateVariantsData() {
            const data = [];
            document.querySelectorAll("#variantsTable tbody tr").forEach(row => {
                const id = row.dataset.id;
                const type = row.querySelector(`select[name='variants[${id}][type]']`).value;
                const name = row.querySelector(`input[name='variants[${id}][name]']`).value;
                const price = row.querySelector(`input[name='variants[${id}][price]']`).value;
                const inventory = row.querySelector(`input[name='variants[${id}][inventory]']`).value;
                data.push({ type, name, price, inventory });
            });
            document.getElementById('variantsData').value = JSON.stringify(data);
        }

        document.getElementById('productForm').addEventListener('submit', updateVariantsData);
    </script>
</x-app-layout>
