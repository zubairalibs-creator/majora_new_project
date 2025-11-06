<x-app-layout>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.categories_list') }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.category.create') }}"
                        class="btn btn-dark btn-sm">{{ __('changed_lang.add_more') }}</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.category') }}</th>
                                <th>{{ __('changed_lang.parent_category') }}</th>
                                <th>{{ __('changed_lang.status') }}</th>
                                <th class="text-center">{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $key => $category)
                                <tr>
                                    <td>
                                        @if(app()->getLocale() == 'ar')
                                            {{ \App\Helpers\TranslationHelper::arabicNumber($key + 1) }}
                                        @else
                                            {{ $key + 1 }}
                                        @endif
                                    </td>

                                    <td>
                                        @if ($category->image)
                                            <img src="{{ asset('uploads/categories/' . $category->image) }}"
                                                alt="Category Image" class="rounded" width="60" height="60">
                                        @else
                                            <img src="{{ asset('assets/images/no-image.png') }}" alt="No Image" class="rounded"
                                                width="60" height="60">
                                        @endif
                                    </td>

                                    <td>{{ $category->category }}</td>

                                    <td>{{ $category->parent ? $category->parent->category : '—' }}</td>

                                    <td>
                                        @if ($category->status == 1)
                                            <span class="badge bg-success">{{ __('changed_lang.active') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('changed_lang.inactive') }}</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.category.edit', $category->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                        </a>

                                        <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                            </button>
                                        </form>

                                        @if ($category->status == 1)
                                            <a href="{{ route('admin.category.status_change', $category->id) }}"
                                                class="btn btn-sm btn-warning"> {{ __('changed_lang.deactivate') }} </a>
                                        @else
                                            <a href="{{ route('admin.category.status_change', $category->id) }}"
                                                class="btn btn-sm btn-success">{{ __('changed_lang.activate') }}</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>