<x-app-layout>
    {{-- Include Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @php
        // Helper to convert English numbers to Arabic
        function toArabicNumber($number)
        {
            $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
            return str_replace($western, $arabic, $number);
        }
    @endphp

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            {{-- Header --}}
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">
                    {{ __('changed_lang.manage_variants') }} — {{ $product->title }}
                </h6>
            </div>

            {{-- Body --}}
            <div class="card-body px-4 pt-3 pb-4">
                {{-- Add Button --}}
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.variants.add', $product->id) }}" class="btn btn-dark btn-sm">
                        + {{ __('changed_lang.add_variant') }}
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
                                    {{-- ID in Arabic --}}
                                    <td>{{ toArabicNumber($key + 1) }}</td>

                                    {{-- Type and Name --}}
                                    <td>{{ $variant->type }}</td>
                                    <td>{{ $variant->name }}</td>

                                    {{-- Price in Arabic with Dirham image --}}
                                    <td>
                                        @if(app()->getLocale() == 'ar')
                                            {{ toArabicNumber(number_format($variant->price, 2)) }}
                                        @else
                                            {{ number_format($variant->price, 2) }}
                                        @endif
                                        <img src="{{ asset('images/dirham.jpg') }}" alt="Dirham"
                                            style="width:18px;height:18px;margin-left:4px;">
                                    </td>

                                    {{-- Inventory (size) in Arabic --}}
                                    <td>
                                        @if(app()->getLocale() == 'ar')
                                            {{ toArabicNumber($variant->inventory) }}
                                        @else
                                            {{ $variant->inventory }}
                                        @endif
                                    </td>

                                    {{-- Image --}}
                                    <td>
                                        <img src="{{ asset($variant->image ?? 'images/default.jpg') }}"
                                            alt="{{ __('changed_lang.variant_image') }}" width="50" height="50"
                                            class="rounded">
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-center">
                                        {{-- Edit --}}
                                        <a href="{{ route('admin.product.variants.edit', ['product' => $product->id, 'variant' => $variant->id]) }}"
                                            class="btn btn-sm btn-primary" title="{{ __('changed_lang.edit') }}">
                                            <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('admin.product.variants.delete', ['product' => $product->id, 'variant' => $variant->id]) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                onclick="return confirm('{{ __('changed_lang.confirm_delete_variant') }}')"
                                                class="btn btn-sm btn-danger" title="{{ __('changed_lang.delete') }}">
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
                        ← {{ __('changed_lang.back_to_products') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>