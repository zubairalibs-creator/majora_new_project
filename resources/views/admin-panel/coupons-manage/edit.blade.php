<x-app-layout>
    <div class="container-fluid">
        <!-- Header -->
        <div class="card mt-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-semibold mb-0">{{ __('changed_lang.edit_coupon') }}</h5>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary btn-sm">{{ __('changed_lang.back') }}</a>
            </div>
        </div>

        <!-- Form -->
        <div class="card mt-2">
            <div class="card-body p-3">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="promo_code" class="form-label">{{ __('changed_lang.promo_code') }}</label>
                        <input type="text" name="promo_code" id="promo_code" class="form-control" value="{{ old('promo_code', $coupon->promo_code) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="discount" class="form-label">{{ __('changed_lang.discount') }} (%)</label>
                        <input type="number" name="discount" id="discount" class="form-control" value="{{ old('discount', $coupon->discount) }}" min="0" max="100" required>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('changed_lang.update_coupon') }}</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
