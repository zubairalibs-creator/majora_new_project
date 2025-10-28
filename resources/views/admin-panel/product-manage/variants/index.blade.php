<x-app-layout>
    {{-- Include Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            {{-- Header --}}
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Manage Variants — {{ $product->title }}</h6>
            </div>

            {{-- Body --}}
            <div class="card-body px-4 pt-3 pb-4">
                {{-- Add Button --}}
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.variants.add', $product->id) }}" class="btn btn-dark btn-sm">
                        + Add Variant
                    </a>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.type') }}</th>
                                <th>{{ __('changed_lang.name') }}</th>
                                <th>{{ __('changed_lang.price') }}</th>
                                <th>{{ __('changed_lang.inventory') }}</th>
                                <th>{{ __('changed_lang.image') }}</th>
                                <th class="text-center">{{ __('changed_lang.actions') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($product->variants as $key => $variant)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $variant->type }}</td>
                                    <td>{{ $variant->name }}</td>
                                    <td>${{ number_format($variant->price, 2) }}</td>
                                    <td>{{ $variant->inventory }}</td>
                                    <td>
                                        <img src="{{ asset($variant->image ?? 'images/default.jpg') }}"
                                             alt="Variant Image" width="50" height="50" class="rounded">
                                    </td>
                                    <td class="text-center">
                                        {{-- Edit Button --}}
                                        <a href="{{ route('admin.product.variants.edit', ['product' => $product->id, 'variant' => $variant->id]) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                        </a>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('admin.product.variants.delete', ['product' => $product->id, 'variant' => $variant->id]) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure you want to delete this variant?')"
                                                    class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">
                                        {{ __('changed_lang.no_variants_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Back Button --}}
                <div class="mt-3">
                    <a href="{{ route('admin.product.index') }}" class="btn btn-secondary btn-sm">
                        ← Back to Products
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
