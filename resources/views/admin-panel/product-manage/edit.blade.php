<x-app-layout>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
          crossorigin="anonymous">
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-papRIvQ/XYU6hXLOs1f4tKpWnYvU2Kpp7W4ZbJZs7EO2z5z/Pt+TJnCQXgEjBf9pSMFxXFT3u37gkX0Xg0xW0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Tagify CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">

    <main class="container my-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Edit Product</h5>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
                    @csrf
                    @method('PUT')

                    <!-- Name, Price & Coupon -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="title" value="{{ old('title', $product->title) }}" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Is Coupon</label>
                            <select name="is_coupon" class="form-select">
                                <option value="" disabled>Select option</option>
                                <option value="1" {{ old('is_coupon', $product->is_coupon) == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('is_coupon', $product->is_coupon) == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Material & Brand -->
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <label class="form-label">Material</label>
                            <input type="text" class="form-control" name="process" value="{{ old('process', $product->process) }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Brand</label>
                            <input type="text" class="form-control" name="variety" value="{{ old('variety', $product->variety) }}">
                        </div>
                    </div>

                    <!-- Categories Tagify -->
                    @php
                        $categoryNames = '';
                        if (old('categories')) {
                            $oldCategories = is_string(old('categories')) && json_decode(old('categories'), true)
                                ? json_decode(old('categories'), true)
                                : (is_array(old('categories')) ? old('categories') : explode(',', old('categories')));
                            $categoryNames = implode(',', array_map(fn($cat) => is_array($cat) && isset($cat['value']) ? $cat['value'] : trim($cat), (array)$oldCategories));
                        } else {
                            $categoryNames = $product->categories->pluck('category')->implode(',') ?? '';
                        }
                    @endphp
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <input name="categories" id="categoriesInput" class="form-control" value="{{ $categoryNames }}">
                        <small class="text-muted">Type category names and press Enter to add multiple tags</small>
                    </div>

                    <!-- Dimensions -->
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label class="form-label">Length</label>
                            <input type="text" class="form-control" name="length" value="{{ old('length', $product->length) }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Width</label>
                            <input type="text" class="form-control" name="width" value="{{ old('width', $product->width) }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Height</label>
                            <input type="text" class="form-control" name="height" value="{{ old('height', $product->height) }}">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="text">{{ old('text', $product->description) }}</textarea>
                    </div>

                    <!-- Product Variants -->
                    <div class="mb-4">
                        <h5>Product Variants</h5>
                        <table class="table table-bordered" id="variantsTable">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Name (Weight/Grams)</th>
                                    <th>Price</th>
                                    <th>Inventory</th>
                                    <th>Image</th>
                                    <th>
                                   <button type="button" 
                                            class="btn btn-success btn-sm d-flex justify-content-center align-items-center" 
                                            onclick="addVariant()" 
                                            style="width: 30px; height:30px; padding:0;">
                                        <i class="bi bi-plus" style="font-size:25px; font-weight:bold;"></i>
                                    </button>

                                    </th>
                                </tr> 
                            </thead>
                            <tbody>
                                @php
                                    $variants = old('variants_data') ? json_decode(old('variants_data'), true) : $product->variants->toArray();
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
                                        @php
                                            $nameData = is_array($variant['name']) ? $variant['name'] : json_decode($variant['name'], true);
                                            $currentLang = app()->getLocale(); // Laravel current language ('en' or 'ar')
                                            $displayName = $nameData[$currentLang] ?? '';
                                        @endphp
                                        <td><input type="text" class="form-control" name="variants[{{ $i }}][name]" value="{{ $displayName }}" required></td>
                                        <td><input type="number" class="form-control" name="variants[{{ $i }}][price]" value="{{ $variant['price'] ?? '' }}" step="0.01" required></td>
                                        <td><input type="number" class="form-control" name="variants[{{ $i }}][inventory]" value="{{ $variant['inventory'] ?? '' }}" required></td>
                                        <td>
                                            <input type="file" class="form-control" name="variants[{{ $i }}][image]">
                                            @if(!empty($variant['image']))
                                                <img src="{{ asset('storage/'.$variant['image']) }}" alt="variant" width="50" class="mt-1">
                                            @endif
                                        </td>
                                        <td>
                                          <!-- Minus Button -->
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm d-flex justify-content-center align-items-center" 
                                                    onclick="removeVariant({{ $i }})" 
                                                    style="width: 30px; height:30px; padding:0;">
                                                <i class="bi bi-dash" style="font-size:16px; font-weight:bold;"></i>
                                            </button>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <input type="hidden" name="variants_data" id="variantsData" value="{{ old('variants_data') ?? json_encode($product->variants) }}">
                    </div>

                    <button type="submit" class="btn btn-success btn-lg">Update Product</button>
                </form>
            </div>
        </div>
    </main>

    <!-- JS: FontAwesome for plus/minus icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <!-- Tagify JS -->
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        // ---------------- Tagify Categories ----------------
        const input = document.getElementById('categoriesInput');
        const tagify = new Tagify(input, {
            whitelist: [
                @foreach($categories as $category)
                    "{{ $category->category }}",
                @endforeach
            ],
            enforceWhitelist: false,
            delimiters: ",| ",
            dropdown: { maxItems: 20, enabled: 0, closeOnSelect: false },
            transformTag: (tagData) => {
                tagData.value = tagData.value.trim();
            }
        });

        // Normalize and add tags
        let initialTags = [];
        if (input.value) {
            try {
                const parsed = JSON.parse(input.value);
                initialTags = parsed.map(tag => tag.value || tag).filter(tag => tag.trim() !== '');
            } catch (e) {
                initialTags = input.value.split(',').filter(tag => tag.trim() !== '');
            }
        }
        console.log('Initial Tags:', initialTags); // Debugging
        tagify.addTags(initialTags);

        // Ensure form submission sends JSON-compatible data
        document.getElementById('productForm').addEventListener('submit', function() {
            input.value = JSON.stringify(tagify.value);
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
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeVariant(${variantCounter})"><i class="fas fa-minus"></i></button></td>
            `;
            tbody.appendChild(row);
            variantCounter++;
            updateVariantsData();
        }

        function removeVariant(id) {
            const row = document.querySelector(`#variantsTable tr[data-id='${id}']`);
            if (row) row.remove();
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