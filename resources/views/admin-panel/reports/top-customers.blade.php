<x-app-layout>
    <div class="container mt-4">
        <h3 class="mb-3">Top Customers by Spending</h3>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Rank</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Total Orders</th>
                    <th>Total Spent</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topCustomers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->total_orders }}</td>
                        <td>${{ number_format($customer->total_spent, 2) }}</td>
                        <td>{{ $customer->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No data available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-dark mt-3">← Back to Customers</a>
    </div>
</x-app-layout>
