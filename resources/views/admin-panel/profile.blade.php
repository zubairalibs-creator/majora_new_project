<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">My Profile Settings</h5>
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
                        <a class="nav-link active" data-bs-toggle="tab" href="#profileTab" role="tab">Profile Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#passwordTab" role="tab">Change Password</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#businessTab" role="tab">Business & Language</a>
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
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', auth()->user()->name) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Email</label>
                                    <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', optional(auth()->user()->detail)->phone) }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Date of Birth</label>
                                    <input type="date" name="dob" class="form-control"
                                        value="{{ old('dob', optional(auth()->user()->detail)->dob) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Profile Image</label>
                                    <input type="file" name="profile_image" class="form-control" onchange="previewImage(event)">
                                    <img id="imagePreview"
                                        src="{{ optional(auth()->user()->detail)->profile_image ? asset('uploads/profile/' . auth()->user()->detail->profile_image) : '#' }}"
                                        alt="Preview"
                                        style="max-height:120px; margin-top:10px; {{ optional(auth()->user()->detail)->profile_image ? '' : 'display:none;' }}">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark">Update Profile</button>
                        </form>
                    </div>

                    {{-- Change Password --}}
                    <div class="tab-pane fade" id="passwordTab" role="tabpanel">
                        <form method="POST" action="{{ route('admin.password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-dark">Update Password</button>
                        </form>
                    </div>

                    {{-- Business Info & Language --}}
                    <div class="tab-pane fade" id="businessTab" role="tabpanel">
                        <form method="POST" action="{{ route('admin.business.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Business Name</label>
                                    <input type="text" name="business_name" class="form-control"
                                        value="{{ old('business_name', optional(auth()->user()->detail)->business_name) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', optional(auth()->user()->detail)->phone) }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control">{{ old('address', optional(auth()->user()->detail)->address) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>Address 2</label>
                                <textarea name="address2" class="form-control">{{ old('address2', optional(auth()->user()->detail)->address2) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Country</label>
                                    <input type="text" name="country" class="form-control"
                                        value="{{ old('country', optional(auth()->user()->detail)->country) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>City</label>
                                    <input type="text" name="city" class="form-control"
                                        value="{{ old('city', optional(auth()->user()->detail)->city) }}">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark">Update Business Info</button>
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
    </script>
</x-app-layout>
