<x-app-layout>
    <div class="container-fluid">
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">{{ __('changed_lang.create_coupon') }}</h5>

                <form action="{{ route('admin.coupons.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="promo_code" class="form-label">{{ __('changed_lang.promo_code') }}</label>
                        <input type="text" class="form-control" id="promo_code" name="promo_code" value="{{ old('promo_code') }}">
                        @error('promo_code')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="discount" class="form-label">{{ __('changed_lang.discount') }}(%)</label>
                        <input type="number" class="form-control" id="discount" name="discount" value="{{ old('discount') }}" min="0" max="100">
                        @error('discount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success">{{ __('changed_lang.create') }}</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">{{ __('changed_lang.cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
