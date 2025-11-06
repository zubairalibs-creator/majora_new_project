<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <main class="container my-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">
                    {{ isset($brand) ? __('changed_lang.edit_brand') : __('changed_lang.create_brand') }}

                </h5>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form
                    action="{{ isset($brand) ? route('admin.brands.update', $brand->id) : route('admin.brands.store') }}"
                    method="POST" id="brandForm">
                    @csrf
                    @if(isset($brand))
                        @method('PUT')
                    @endif

                    {{-- Brand Name --}}
                    <div class="mb-3">
                        <label class="form-label">{{ __('changed_lang.brand_name') }}</label>
                        <input type="text" class="form-control" name="name"
                            value="{{ old('name', $brand->name ?? '') }}" placeholder="Enter brand name" required>
                    </div>

                    {{-- Slug (auto-filled) --}}
                    <div class="mb-3">
                        <label class="form-label">{{ __('changed_lang.slug_auto_generated') }}</label>
                        <input type="text" class="form-control" name="slug"
                            value="{{ old('slug', $brand->slug ?? '') }}" readonly>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg">
                        {{ isset($brand) ? __('changed_lang.update_brand') : __('changed_lang.create_brand') }}
                    </button>
                </form>
            </div>
        </div>
    </main>

    {{-- Auto-generate slug --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const nameInput = document.querySelector("input[name='name']");
            const slugInput = document.querySelector("input[name='slug']");

            if (nameInput) {
                nameInput.addEventListener("input", function () {
                    let value = this.value.trim();

                    // English slug (DB me store hoga)
                    let englishSlug = value.toLowerCase()
                        .replace(/[^a-z0-9\s-]/g, "") // remove non-english chars
                        .replace(/\s+/g, "-");

                    slugInput.value = englishSlug;
                });
            }
        });
    </script>
</x-app-layout>