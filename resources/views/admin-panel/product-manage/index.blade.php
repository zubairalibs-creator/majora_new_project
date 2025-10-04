<x-app-layout>
    <div class="col-12">
        <div class="card my-4">
            <!-- Card Header -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Products List</h6>
                </div>
            </div>

            <!-- Add New Product Button -->
            <div class="d-flex justify-content-end p-3">
                <a href="{{ route('product.create') }}" class="btn btn-dark">Add New Product</a>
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

                    <!-- Products Table -->
                    <table class="table align-items-center mb-0 table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->category?->category ?? 'N/A' }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>{{ $product->price }}</td>

                                    <!-- Product Image -->
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('uploads/products/' . $product->image) }}" 
                                                 alt="Product Image" 
                                                 class="img-thumbnail" 
                                                 style="width:60px; height:60px; object-fit:cover;">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>

                                    <!-- Description -->
                                    <td>{{ $product->description ?? '-' }}</td>

                                    <!-- Status -->
                                    <td class="text-center">
                                        @if($product->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>


                                    

                                    <!-- Actions -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            
                                            <!-- Edit -->
                                            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Drop</button>
                                            </form>

                                            <!-- Toggle Status -->
                                            @if($product->status)
                                                <a href="{{ route('product.status_change', $product->id) }}"
                                                   onclick="return confirm('Are you sure you want to deactivate this product?')"
                                                   class="btn btn-sm btn-warning">
                                                    Deactivate
                                                </a>
                                            @else
                                                <a href="{{ route('product.status_change', $product->id) }}"
                                                   onclick="return confirm('Are you sure you want to activate this product?')"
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
