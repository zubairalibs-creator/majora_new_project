<x-app-layout>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
          crossorigin="anonymous">

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-12">
                <div class="card shadow-sm border-0">

                    <div class="d-flex justify-content-between align-items-center bg-dark text-white px-4 py-3 rounded-4">
                        <h2 class="mb-0">Add New Item</h2>
                    </div>
                   
                    <div class="card-body">
                        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Category -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Category</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Title -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter item title" required>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Price</label>
                                <input type="number" step="0.01" name="price" class="form-control" placeholder="Enter price" required>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Enter item description..."></textarea>
                            </div>

                            <!-- Image -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>

                            <!-- Submit -->
                            <div class="mt-3">
                                <button type="submit" class="btn btn-success btn-lg">Save Product</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous"></script>
</x-app-layout>
