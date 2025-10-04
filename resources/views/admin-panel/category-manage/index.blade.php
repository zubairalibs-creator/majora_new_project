
<x-app-layout>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Client Details</h6>
                </div>              
            </div>
            
            <div class="d-flex justify-content-end" style="padding-right: 15px; padding-top: 10px;">
                <a href="{{ route('category.create') }}" class="btn btn-dark">Add More</a>
            </div>

            <div class="card-body px-0 pb-2">
                <div class="table-responsive p-0">             
            
                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="p-3">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    @endif

                    <!-- Cancel/Error Message -->
                    @if (session('cancel'))
                        <div class="p-3">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('cancel') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    @endif
                
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Image</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Category</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Parent</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>                      
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <!-- Image Column -->
                                    <td>
                                        @if($category->image)
                                       

                                            <img src="{{ asset('uploads/categories/' . $category->image) }}" 
                                                 alt="Category Image" 
                                                 class="img-thumbnail" 
                                                 style="width:60px; height:60px; object-fit:cover;">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>

                                    <!-- Category Name -->
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $category->category }}</h6>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Parent -->
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $category->parent->category ?? '' }}</p>
                                    </td>
                            
                                    <!-- Status -->
                                    <td class="align-middle text-center text-sm">
                                        @if($category->status == '1')                                
                                            <span class="badge badge-sm bg-gradient-success">Active</span>
                                        @elseif($category->status == '0')
                                            <span class="badge badge-sm bg-gradient-secondary">Deactivate</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="align-middle text-center">
                                        <div class="btn-group" role="group">
                                            {{-- Edit Button --}}
                                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            {{-- Drop Button --}}
                                            <form action="{{ route('category.destroy', $category->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to drop this client?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Drop
                                                </button>
                                            </form>

                                            @if($category->status == '1')
                                                <a href="{{ route('category.status_change', $category->id) }}"
                                                   onclick="return confirm('Are you sure you want to deactivate this client?')"
                                                   class="btn btn-sm btn-warning">
                                                    Deactivate
                                                </a>
                                            @elseif($category->status == '0')
                                                <a href="{{ route('category.status_change', $category->id) }}"
                                                   onclick="return confirm('Are you sure you want to activate this client?')"
                                                   class="btn btn-sm btn-success">
                                                    Activate
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous"></script>
</x-app-layout>
