<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">{{ __('changed_lang.my_profile') }}</h5>
            </div>
            <div class="card-body">

                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <ul class="nav nav-tabs" id="settingsTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab"
                            href="#profileTab">{{ __('changed_lang.profile_info') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab"
                            href="#passwordTab">{{ __('changed_lang.change_password') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab"
                            href="#addressTab">{{ __('changed_lang.address_location') }}</a>
                    </li>
                </ul>

                <div class="tab-content pt-3">
                    {{-- Profile Info --}}
                    <div class="tab-pane fade show active" id="profileTab">
                        <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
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
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', auth()->user()->email) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.phone') }}</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ \App\Helpers\TranslationHelper::arabicNumber(old('phone', optional(auth()->user()->details)->phone)) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>{{ __('changed_lang.date_of_birth') }}</label>
                                    <input type="date" name="dob" class="form-control"
                                        value="{{ \App\Helpers\TranslationHelper::arabicNumber(old('dob', optional(auth()->user()->details)->dob)) }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.about') }}</label>
                                <textarea name="about" class="form-control" rows="3"
                                    placeholder="Tell something about yourself...">{{ old('about', optional(auth()->user()->details)->about) }}</textarea>
                            </div>

                            {{-- ============= Profile Picture ============= --}}
                            <div class="mb-3">
                                <label>{{ __('changed_lang.profile_picture') }}</label>
                                <input type="file" name="profile_image" class="form-control"
                                    onchange="previewImage(event)">

                                @php
                                    $profileImage = optional(auth()->user()->detail)->profile_image;
                                    $profilePath = $profileImage && file_exists(public_path('uploads/user_profile/' . $profileImage))
                                        ? asset('uploads/user_profile/' . $profileImage)
                                        : asset('admin/assets/images/default-avatar.png');
                                @endphp

                                <img id="imagePreview" src="{{ $profilePath }}" alt="Profile Image"
                                    style="max-height:120px; margin-top:10px; border-radius:10px;">
                            </div>

                            <button type="submit" class="btn btn-dark">{{ __('changed_lang.save_changes') }}</button>
                        </form>
                    </div>

                    {{-- Change Password --}}
                    <div class="tab-pane fade" id="passwordTab">
                        <form method="POST" action="{{ route('user.password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>{{ __('changed_lang.current_password') }}</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.new_password') }}</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.confirm_new_password') }}</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-dark">{{ __('changed_lang.change_password') }}</button>
                        </form>
                    </div>


                    {{-- Address Info --}}
                    <div class="tab-pane fade" id="addressTab">
                        <form method="POST" action="{{ route('user.profile.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>{{ __('changed_lang.address') }}</label>
                                <textarea name="address" class="form-control"
                                    rows="2">{{ old('address', optional(auth()->user()->details)->address) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.address_2') }}</label>
                                <textarea name="address2" class="form-control"
                                    rows="2">{{ old('address2', optional(auth()->user()->details)->address2) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label>{{ __('changed_lang.country') }}</label>
                                    <select name="country_id" id="countrySelect" class="form-control">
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
                                    <select name="state_id" id="stateSelect" class="form-control">
                                        <option value="">{{ __('changed_lang.select_state') }}</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label>{{ __('changed_lang.city') }}</label>
                                    <select name="city_id" id="citySelect" class="form-control">
                                        <option value="">{{ __('changed_lang.select_city') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('changed_lang.zip_code') }}</label>
                                <input type="text" name="zip_code" class="form-control"
                                    value="{{ \App\Helpers\TranslationHelper::arabicNumber(old('zip_code', optional(auth()->user()->details)->zip_code)) }}">
                            </div>

                            <button type="submit" class="btn btn-dark">{{ __('changed_lang.update_address') }}
                            </button>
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