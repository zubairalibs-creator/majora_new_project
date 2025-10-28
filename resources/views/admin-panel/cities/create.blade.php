<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">{{ __('changed_lang.register_city') }}</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                <div class="table-responsive p-3">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.cities.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>{{ __('changed_lang.select_country') }}<span class="text-danger">*</span></label>
                                <select name="country_id" id="country" class="form-control" required>
                                    <option value="">-- Select Country --</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>{{ __('changed_lang.select_state') }} <span class="text-danger">*</span></label>
                                <select name="state_id" id="state" class="form-control" required>
                                    <option value="">-- Select State --</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>{{ __('changed_lang.city_name') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ __('changed_lang.submit') }}</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Ajax to Load States -->
    <script>
        document.getElementById('country').addEventListener('change', function() {
            let countryId = this.value;
            let stateSelect = document.getElementById('state');
            stateSelect.innerHTML = '<option value="">Loading...</option>';

            // Fetch states for the selected country
            fetch(`/admin/states/${countryId}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    let options = '<option value="">-- Select State --</option>';
                    data.forEach(state => {
                        options += `<option value="${state.id}">${state.name}</option>`;
                    });
                    stateSelect.innerHTML = options;
                })
                .catch(() => {
                    stateSelect.innerHTML = '<option value="">Error loading states</option>';
                });
        });
    </script>
</x-app-layout>
