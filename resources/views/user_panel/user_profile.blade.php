<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('changed_lang.my_profile') }}</h5>
                <a href="{{ route('user-profile.edit', $user->id) }}" class="btn btn-light btn-sm">{{ __('changed_lang.edit_profile') }}</a>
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

                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="{{ $user->avatar ? asset('uploads/profile/' . $user->avatar) : 'https://via.placeholder.com/120' }}"
                             class="rounded-circle border"
                             style="width: 120px; height: 120px; object-fit: cover;"
                             alt="Profile Picture">
                    </div>

                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th width="30%">{{ __('changed_lang.name') }}</th>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('changed_lang.email') }}</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('changed_lang.phone') }}</th>
                                    <td>{{ $user->details->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('changed_lang.address') }}</th>
                                    <td>{{ $user->details->address ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('changed_lang.city') }}</th>
                                    <td>{{ $user->details->city ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('changed_lang.country') }}</th>
                                    <td>{{ $user->details->country ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('changed_lang.date_of_birth') }}</th>
                                    <td>{{ $user->details->dob ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
