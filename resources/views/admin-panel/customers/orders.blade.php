<x-app-layout>
    <div class="container mt-4">
        <h3 class="mb-3">Orders for: {{ $customer->name }}</h3>

        <div class="mb-3">
            <p><strong>Email:</strong> {{ $customer->email }}</p>
            <p><strong>Phone:</strong> {{ $customer->detail->phone ?? '-' }}</p>
            <p><strong>Total Orders:</strong> {{ $total_orders }}</p>
            <p><strong>Total Spent:</strong> ${{ number_format($total_spent, 2) }}</p>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $order->id }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No orders found for this customer</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-dark mt-3">← Back to Customers</a>
    </div>
</x-app-layout>
