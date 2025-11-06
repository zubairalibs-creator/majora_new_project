<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.products_list') }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.create') }}"
                        class="btn btn-dark btn-sm">{{ __('changed_lang.add_more') }}</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.name') }}</th>
                                <th>{{ __('changed_lang.category') }}</th>
                                <th class="text-center">{{ __('changed_lang.manages') }}</th>
                                <th class="text-center">{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($loop->iteration) }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $product->title }}</td>
                                    <td>
                                        @foreach($product->categories as $category)
                                            <span class="badge bg-primary">{{ $category->category }}</span>
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <a href="{{ route('admin.product.variants.manage', $product->id) }}"
                                                class="btn btn-sm btn-secondary w-50">
                                                {{ __('changed_lang.variants') }}
                                            </a>
                                            <a href="{{ route('admin.product.faqs.manage', $product->id) }}"
                                                class="btn btn-sm btn-secondary w-50">
                                                {{ __('changed_lang.faqs') }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.product.edit', $product->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                            </a>
                                            <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        {{ __('changed_lang.no_products_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            // Toggle variant add form inside modal
            document.querySelectorAll('.toggleAddFormBtn').forEach(button => {
                button.addEventListener('click', function () {
                    const form = document.querySelector(this.dataset.target);
                    if (form.style.display === 'none' || form.style.display === '') {
                        form.style.display = 'block';
                        this.innerText = '− Hide Form';
                    } else {
                        form.style.display = 'none';
                        this.innerText = '+ Add New Variant';
                    }
                });
            });
        });
    </script>
</x-app-layout>