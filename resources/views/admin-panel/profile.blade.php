<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">{{ __('changed_lang.my_profile_settings') }}</h5>
            </div>
            <div class="card-body">

                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @elseif (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Tabs --}}
                <ul class="nav nav-tabs" id="settingsTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#profileTab"
                            role="tab">{{ __('changed_lang.profile_info') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#passwordTab"
                            role="tab">{{ __('changed_lang.change_password') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#businessTab"
                            role="tab">{{ __('changed_lang.business_details') }}</a>
                    </li>
                </ul>

                <div class="tab-content pt-3">

                    {{-- Profile Info --}}
                    <div class="tab-pane fade show active" id="profileTab" role="tabpanel">
                        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.name') }}</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', auth()->user()->name) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.email') }}</label>
                                    <input type="email" class="form-control" value="{{ auth()->user()->email }}"
                                        readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.phone') }}</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', optional(auth()->user()->detail)->phone) }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.date_of_birth') }}</label>
                                    <input type="date" name="dob" class="form-control"
                                        value="{{ old('dob', optional(auth()->user()->detail)->dob) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.profile_image') }}</label>
                                    <input type="file" name="profile_image" class="form-control"
                                        onchange="previewImage(event)">
                                    <img id="imagePreview"
                                        src="{{ optional(auth()->user()->detail)->profile_image ? asset('uploads/profile/' . auth()->user()->detail->profile_image) : '#' }}"
                                        alt="Preview"
                                        style="max-height:120px; margin-top:10px; {{ optional(auth()->user()->detail)->profile_image ? '' : 'display:none;' }}">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark">{{ __('changed_lang.update_profile') }}</button>
                        </form>
                    </div>

                    {{-- Change Password --}}
                    <div class="tab-pane fade" id="passwordTab" role="tabpanel">
                        <form method="POST" action="{{ route('admin.password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>{{ __('changed_lang.current_password') }}</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.new_password') }}</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.confirm_new_password') }}</label>
                                <input type="password" name="new_password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-dark">{{ __('changed_lang.update_password') }}</button>
                        </form>
                    </div>

                    {{-- Business Info & Language --}}
                    <div class="tab-pane fade" id="businessTab" role="tabpanel">
                        <form method="POST" action="{{ route('admin.business.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.business_name') }}</label>
                                    <input type="text" name="business_name" class="form-control"
                                        value="{{ old('business_name', optional(auth()->user()->detail)->business_name) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.phone') }}</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', optional(auth()->user()->detail)->phone) }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.address') }}</label>
                                <textarea name="address"
                                    class="form-control">{{ old('address', optional(auth()->user()->detail)->address) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.address_2') }}</label>
                                <textarea name="address2"
                                    class="form-control">{{ old('address2', optional(auth()->user()->detail)->address2) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label>{{ __('changed_lang.country') }}</label>
                                    <select name="country_id" class="form-control" id="countrySelect">
                                        <option value="">{{ __('changed_lang.select_country') }}</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->id }}" {{ optional(auth()->user()->detail)->country_id == $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>{{ __('changed_lang.state') }}</label>
                                    <select name="state_id" class="form-control" id="stateSelect">
                                        <option value="">{{ __('changed_lang.select_state') }}</option>
                                        {{-- States will be populated via JS --}}
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label>{{ __('changed_lang.city') }}</label>
                                    <select name="city_id" class="form-control" id="citySelect">
                                        <option value="">{{ __('changed_lang.select_city') }}</option>
                                        {{-- Cities will be populated via JS --}}
                                    </select>
                                </div>
                            </div>

                            <button type="submit"
                                class="btn btn-dark">{{ __('changed_lang.update_business_info') }}</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const img = document.getElementById('imagePreview');
            img.src = URL.createObjectURL(event.target.files[0]);
            img.style.display = 'block';
        }

        const states = @json(App\Models\State::all());
        const cities = @json(App\Models\City::all());
        const currentLang = "{{ app()->getLocale() }}"; // detect language (en/ar)

        document.getElementById('countrySelect').addEventListener('change', function () {
            const countryId = this.value;
            const stateSelect = document.getElementById('stateSelect');
            stateSelect.innerHTML = `<option value="">${currentLang === 'ar' ? 'اختر الولاية' : 'Select State'}</option>`;

            states.filter(s => s.country_id == countryId).forEach(s => {
                const option = document.createElement('option');
                option.value = s.id;
                option.textContent = s.name?.[currentLang] || s.name?.en || s.name;
                if ({{ optional(auth()->user()->detail)->state_id ?? 'null' }} == s.id) option.selected = true;
                stateSelect.appendChild(option);
            });

            stateSelect.dispatchEvent(new Event('change')); // populate cities
        });

        document.getElementById('stateSelect').addEventListener('change', function () {
            const stateId = this.value;
            const citySelect = document.getElementById('citySelect');
            citySelect.innerHTML = `<option value="">${currentLang === 'ar' ? 'اختر المدينة' : 'Select City'}</option>`;

            cities.filter(c => c.state_id == stateId).forEach(c => {
                const option = document.createElement('option');
                option.value = c.id;
                option.textContent = c.name?.[currentLang] || c.name?.en || c.name;
                if ({{ optional(auth()->user()->detail)->city_id ?? 'null' }} == c.id) option.selected = true;
                citySelect.appendChild(option);
            });
        });

        // Trigger on page load
        document.getElementById('countrySelect').dispatchEvent(new Event('change'));
    </script>

</x-app-layout>