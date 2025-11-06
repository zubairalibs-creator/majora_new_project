<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.manage_faqs') }} — {{ $product->title }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.faqs.create', $product->id) }}" class="btn btn-dark btn-sm">
                        + {{ __('changed_lang.add_faq') }}
                    </a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.question') }}</th>
                                <th>{{ __('changed_lang.answer') }}</th>
                                <th class="text-center">{{ __('changed_lang.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($product->faqs as $faq)
                                <tr>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($loop->iteration) }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $faq->question }}</td>
                                    <td>{!! $faq->answer !!}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.product.faqs.edit', $faq->id) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                            </a>
                                            <form action="{{ route('admin.product.faqs.destroy', $faq->id) }}" method="POST"
                                                  onsubmit="return confirm('{{ __('changed_lang.delete_faq_confirm') }}')">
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
                                    <td colspan="4" class="text-center text-muted py-4">{{ __('changed_lang.no_faqs') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.product.index') }}" class="btn btn-secondary btn-sm">← {{ __('changed_lang.back_to_products') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
