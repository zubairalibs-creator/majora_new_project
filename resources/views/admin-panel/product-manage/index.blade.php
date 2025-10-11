<x-app-layout>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Products List</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <!-- Add Product Button -->
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.create') }}" class="btn btn-success btn-sm">Add New Product</a>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ID</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Categories</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <!-- Actual DB ID -->
                                    <td>{{ $product->id }}</td>

                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $product->title }}</p>
                                    </td>

                                    <td>
                                        @foreach($product->categories as $category)
                                            <span class="badge bg-primary">{{ $category->category }}</span>
                                        @endforeach
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
