<x-app-layout>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
          crossorigin="anonymous">

    <main class="container my-5">
         <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Products List</h6>
            </div>
        <!-- Header -->
        <div class="d-flex justify-content-end align-items-center mb-4 mt-3">
           
            <a href="{{ route('admin.product.create') }}" class="btn btn-success">Add New Product</a>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Products Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-white text-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Categories</th>
                        <th>Variants</th>
                        <th>Material</th>
                        <th>Brand</th>
                        <th>Dimensions (L×W×H)</th>
                        <th>Coupon</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->title }}</td>
                                <td>
                                    @foreach($product->categories as $category)
                                        <span class="badge bg-primary">{{ $category->category }}</span>
                                    @endforeach
                                </td>

                            <td>
                                @foreach($product->variants->unique('id') as $variant)
                                    <div class="mb-1">
                                        <strong>{{ $variant->type }}:</strong> {{ $variant->name }}
                                        @if($variant->unit) ({{ $variant->unit }}) @endif
                                        - ${{ number_format($variant->price, 2) }}
                                        - Stock: {{ $variant->inventory }}
                                    </div>
                                @endforeach
                            </td>
                            <td>{{ $product->process }}</td>
                            <td>{{ $product->variety }}</td>
                            <td>{{ $product->length }} × {{ $product->width }} × {{ $product->height }}</td>
                            <td>{{ $product->is_coupon ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-primary btn-sm mb-3">Edit</a>
                                <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous"></script>
</x-app-layout>
 