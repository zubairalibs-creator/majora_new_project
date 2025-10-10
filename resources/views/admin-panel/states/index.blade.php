<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">States List</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>ID</th>
                                <th>State Name</th>
                                <th>Country</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($states as $key => $state)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $state->name }}</td>
                                    <td>{{ $state->country->name ?? '—' }}</td>

                                    <td>
                                        @if ($state->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.states.edit', $state->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                        <form action="{{ route('admin.states.destroy', $state->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>

                                        @if ($state->status == 1)
                                            <a href="{{ route('admin.states.status', $state->id) }}" class="btn btn-sm btn-warning">Deactivate</a>
                                        @else
                                            <a href="{{ route('admin.states.status', $state->id) }}" class="btn btn-sm btn-success">Activate</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">No states found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
