
<x-app-layout>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Categories List</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.category.create') }}" class="btn btn-success btn-sm">Add New Category</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                 <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ID</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Image</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Category</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Parent Category</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $key => $category)
                                <tr>
                                    <td>{{ $key + 1 }}</td>

                                    <td>
                                        @if ($category->image)
                                            <img src="{{ asset('uploads/categories/' . $category->image) }}"
                                                 alt="Category Image" class="rounded" width="60" height="60">
                                        @else
                                            <img src="{{ asset('assets/images/no-image.png') }}"
                                                 alt="No Image" class="rounded" width="60" height="60">
                                        @endif
                                    </td>

                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $category->category }}</p>
                                    </td>

                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">
                                            {{ $category->parent ? $category->parent->category : '—' }}
                                        </p>
                                    </td>

                                    <td>
                                        @if ($category->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.category.edit', $category->id) }}" class="btn btn-sm btn-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')"
                                                    class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>

                                        @if ($category->status == 1)
                                            <a href="{{ route('admin.category.status_change', $category->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Deactivate
                                            </a>
                                        @else
                                            <a href="{{ route('admin.category.status_change', $category->id) }}"
                                               class="btn btn-sm btn-success">
                                                Activate
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($categories->isEmpty())
                        <div class="text-center py-4 text-muted">
                            No categories found.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

