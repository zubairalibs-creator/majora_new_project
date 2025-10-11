<x-app-layout>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
          crossorigin="anonymous">

    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Orders Management</h6>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="bg-dark text-white">
                           <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ID</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Full Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Total (PKR)</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Action</th>
                            </tr>
                      
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $calculatedTotal = $order->items->sum(fn($item) => $item->quantity * $item->price);
                                $displayTotal = $order->total_amount ?? $calculatedTotal;
                            @endphp
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? 'N/A' }}</td>
                                <td>{{ $order->user->email ?? 'N/A' }}</td>
                                <td>{{ number_format($displayTotal, 2) }}</td>
                                <td>
                                    <span class="badge
                                        @if($order->status=='approved') bg-success
                                        @elseif($order->status=='pending') bg-warning
                                        @elseif($order->status=='processing') bg-primary
                                        @elseif($order->status=='completed') bg-info
                                        @else bg-secondary @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-info btn-sm view-order-btn" data-id="{{ $order->id }}">View</button>

                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>

                                    @if($order->status == 'approved')
                                        <a href="{{ route('admin.orders.status_change', $order->id) }}" class="btn btn-sm btn-warning">Unapprove</a>
                                    @else
                                        <a href="{{ route('admin.orders.status_change', $order->id) }}" class="btn btn-sm btn-success">Approve</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetails">Loading...</div>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.view-order-btn');
    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
    const detailsDiv = document.getElementById('orderDetails');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const orderId = btn.dataset.id;
            detailsDiv.innerHTML = 'Loading...';

            fetch(`orders/${orderId}`)
                .then(res => res.json())
                .then(data => {
                    if(data.status) {
                        const order = data.order;
                        let total = 0;
                        let html = `
                            <div class="mb-3">
                               <p><strong>Order ID:</strong> ${order.id}</p>
                               <p><strong>Status:</strong> ${order.status}</p>
                               <p><strong>Name:</strong> ${order.user?.name ?? 'N/A'}</p>
                               <p><strong>Email:</strong> ${order.user?.email ?? 'N/A'}</p>
                               <p><strong>Phone:</strong> ${order.user?.phone ?? 'N/A'}</p>
                               <p><strong>Address:</strong> ${order.user?.address ?? 'N/A'}</p>
                               <p><strong>City:</strong> ${order.user?.city ?? 'N/A'}</p>
                               <p><strong>Country:</strong> ${order.user?.country ?? 'N/A'}</p>
                            </div>
                            <hr>
                            <h5>Items:</h5>
                            <table class="table table-sm table-bordered">
                                <thead class="bg-dark text-white">
                                    <tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>
                                </thead>
                                <tbody>`;

                        order.items.forEach(item => {
                            const itemTotal = item.quantity * item.price;
                            total += itemTotal;
                            html += `
                                <tr>
                                    <td>${item.product?.title ?? item.product?.name ?? 'N/A'}</td>
                                    <td>${item.quantity}</td>
                                    <td>${Number(item.price).toFixed(2)}</td>
                                    <td>${itemTotal.toFixed(2)}</td>
                                </tr>`;
                        });

                        html += `</tbody></table>
                                 <h5 class="text-end fw-bold">Total: PKR ${total.toFixed(2)}</h5>`;

                        detailsDiv.innerHTML = html;
                    } else {
                        detailsDiv.innerHTML = '<p class="text-danger">Failed to load order details.</p>';
                    }
                    modal.show();
                })
                .catch(() => {
                    detailsDiv.innerHTML = '<p class="text-danger">Something went wrong.</p>';
                    modal.show();
                });
        });
    });
});
</script>
</x-app-layout>
