<x-app-layout>
    <div class="container mt-4">
        <h3 class="mb-3">User Management</h3>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $customer['name'] }}</td>
                        <td>{{ $customer['email'] }}</td>
                        <td>{{ $customer['phone'] ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($customer['created_at'])->format('d M Y') }}</td>
                        <td>
                           {{-- <a href="{{ route('orders.index', $customer->id) }}" class="btn btn-sm btn-primary">
                                View Orders
                            </a> --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
