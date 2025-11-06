<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <!-- Header -->
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.coupon_list') }}</h6>
            </div>

            <!-- Body -->
            <div class="card-body px-4 pt-3 pb-4">
                <!-- Add New Coupon Button -->
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.coupons.create') }}"
                        class="btn btn-dark btn-sm">{{ __('changed_lang.add_more') }}</a>
                </div>

                <!-- Coupons Table -->
                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.promo_code') }}</th>
                                <th>{{ __('changed_lang.discount') }}</th>
                                <th>{{ __('changed_lang.status') }}</th>
                                <th class="text-center">{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($coupons as $key => $coupon)
                                <tr>
                                    <td>
                                        @if(app()->getLocale() == 'ar')
                                            {{ \App\Helpers\TranslationHelper::arabicNumber($key + 1) }}
                                        @else
                                            {{ $key + 1 }}
                                        @endif
                                    </td>
                                    <td>{{ $coupon->promo_code }}</td>
                                    <td>
                                        @if(app()->getLocale() == 'ar')
                                            {{ \App\Helpers\TranslationHelper::arabicNumber($coupon->discount) }}%
                                        @else
                                            {{ $coupon->discount }}%
                                        @endif
                                    </td>
                                    <td>
                                        @if ($coupon->status == 1)
                                            <span class="badge bg-success">
                                                @if(app()->getLocale() == 'ar')
                                                    مفعل
                                                @else
                                                    Active
                                                @endif
                                            </span>
                                        @elseif ($coupon->status == 0)
                                            <span class="badge bg-warning text-dark">
                                                @if(app()->getLocale() == 'ar')
                                                    معلق
                                                @else
                                                    {{ __('changed_lang.pending') }}
                                                @endif
                                            </span>
                                        @elseif ($coupon->status == 2)
                                            <span class="badge bg-danger">
                                                @if(app()->getLocale() == 'ar')
                                                    معطل
                                                @else
                                                    {{ __('changed_lang.deactivated') }}
                                                @endif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                            class="btn btn-sm btn-primary mb-1"><i class="bi bi-pencil-square"
                                                style="font-size: 1rem; line-height: 1;"></i></a>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')"
                                                class="btn btn-sm btn-danger mb-1"><i class="bi bi-trash"
                                                    style="font-size: 1rem; line-height: 1;"></i></button>
                                        </form>

                                        <!-- Status Toggle -->
                                        @if ($coupon->status == 1)
                                            <a href="{{ route('admin.coupons.status_change', $coupon->id) }}"
                                                class="btn btn-sm btn-warning mb-1">
                                                @if(app()->getLocale() == 'ar')
                                                    تعطيل
                                                @else
                                                    Deactivate
                                                @endif
                                            </a>
                                        @else
                                            <a href="{{ route('admin.coupons.status_change', $coupon->id) }}"
                                                class="btn btn-sm btn-success mb-1">
                                                @if(app()->getLocale() == 'ar')
                                                    تفعيل
                                                @else
                                                    Activate
                                                @endif
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        {{ __('changed_lang.no_coupons_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $coupons->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>