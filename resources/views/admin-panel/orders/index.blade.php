<x-app-layout>
    <!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
      rel="stylesheet" 
      integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
      crossorigin="anonymous">

    <div class="container mt-5">
       
     <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Orders Management</h6>
            </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
        <thead class="bg-dark text-white">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Country</th>
                <th>State</th>
                <th>City</th>
                <th>Total (PKR)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        // Calculate total dynamically if not stored in DB
                        $calculatedTotal = $order->items->sum(function ($item) {
                            return $item->quantity * $item->price;
                        });
                        $displayTotal = $order->total_amount ?? $calculatedTotal;
                    @endphp

                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer->name ?? 'N/A' }}</td>
                        <td>{{ $order->customer->email ?? 'N/A' }}</td>
                        <td>{{ $order->country->name ?? '—' }}</td>
                        <td>{{ $order->state->name ?? '—' }}</td>
                        <td>{{ $order->city->name ?? '—' }}</td>
                        <td>{{ number_format($displayTotal, 2) }}</td>
                        <td>
                            <span class="badge 
                                @if($order->status == 'approved') bg-success
                                @elseif($order->status == 'pending') bg-warning
                                @elseif($order->status == 'processing') bg-primary
                                @elseif($order->status == 'completed') bg-info
                                @else bg-secondary @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <!-- View Button -->
                            <button class="btn btn-info btn-sm view-order-btn" data-id="{{ $order->id }}">View</button>

                            <!-- Delete Form -->
                            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>

                            <!-- Approve/Unapprove Form -->
                            <form action="{{ route('admin.orders.status_change', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                @if($order->status == 'approved')
                                    <input type="hidden" name="status" value="pending">
                                    <button class="btn btn-sm btn-warning">Unapprove</button>
                                @else
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-sm btn-success">Approve</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="orderModalLabel">Order Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="orderDetails">Loading...</div>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.view-order-btn');
        const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
        const orderDetailsDiv = document.getElementById('orderDetails');

        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                const orderId = this.dataset.id;
                orderDetailsDiv.innerHTML = 'Loading...';

                fetch(`orders/${orderId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status) {
                            const order = data.order;
                            let total = 0;

                            let html = `
                                <div class="mb-3">
                                    <p><strong>Order #:</strong> ${order.id}</p>
                                    <p><strong>Status:</strong> ${order.status}</p>
                                    <p><strong>Customer Name:</strong> ${order.customer?.name ?? 'N/A'}</p>
                                    <p><strong>Email:</strong> ${order.customer?.email ?? 'N/A'}</p>
                                    <p><strong>Phone:</strong> ${order.customer?.phone ?? 'N/A'}</p>
                                    <p><strong>Address:</strong> ${order.customer?.address ?? 'N/A'}</p>
                                </div>
                                <hr>
                                <h5>Items:</h5>
                                <table class="table table-sm table-bordered">
                                     <thead style="background-color:black !important;">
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
                                        <td>${item.price}</td>
                                        <td>${itemTotal.toFixed(2)}</td>
                                    </tr>`;
                            });

                            html += `</tbody></table>
                                     <h5 class="text-end fw-bold">Total: PKR ${total.toFixed(2)}</h5>`;

                            orderDetailsDiv.innerHTML = html;
                        } else {
                            orderDetailsDiv.innerHTML = `<p class="text-danger">Failed to load order details.</p>`;
                        }
                        orderModal.show();
                    })
                    .catch(() => {
                        orderDetailsDiv.innerHTML = `<p class="text-danger">Something went wrong.</p>`;
                        orderModal.show();
                    });
            });
        });
    });
</script>


</x-app-layout>
