<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6>{{ __('changed_lang.all_product_reviews') }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="table-responsive">

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.user') }}</th>
                                <th>{{ __('changed_lang.rating') }}</th>
                                <th>{{ __('changed_lang.review') }}</th>
                                <th>{{ __('changed_lang.product_name') }}</th>
                                <th>{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $review)
                                <tr id="review-{{ $review->id }}">
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($loop->iteration) }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $review->user->name ?? 'Guest' }}</td>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($review->rating) }} ⭐
                                        @else
                                            {{ $review->rating }} ⭐
                                        @endif
                                    </td>
                                    <td>{{ $review->review }}</td>
                                    <td>{{ $review->product->title }}</td> <!-- product name -->
                                    <td>
                                        <button class="btn btn-sm btn-danger delete-review-btn"
                                            data-id="{{ $review->id }}"><i class="bi bi-trash"
                                                style="font-size: 1rem; line-height: 1;"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">{{ __('changed_lang.no_reviews_found') }}</td>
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
        document.querySelectorAll('.delete-review-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                if (!confirm('Are you sure to delete this review?')) return;
                const reviewId = btn.dataset.id;

                fetch(`/admin/product/reviews/${reviewId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(res => res.json())
                    .then(data => {
                        alert(data.message);
                        document.getElementById('review-' + reviewId).remove();
                    });
            });
        });
    </script>
</x-app-layout>