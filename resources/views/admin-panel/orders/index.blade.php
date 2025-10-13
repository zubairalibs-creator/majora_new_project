<x-app-layout>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet"
          crossorigin="anonymous">

    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- 🔍 Filter Section -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select">
                            <option value="All">All Categories</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Coupon</label>
                        <select name="coupon_products" class="form-select">
                            <option value="All">All</option>
                            <option value="Yes">With Coupon</option>
                            <option value="No">Without Coupon</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="All">All</option>
                            <option value="Active" {{ request('status')=='Active'?'selected':'' }}>Active</option>
                            <option value="Ready" {{ request('status')=='Ready'?'selected':'' }}>Ready</option>
                            <option value="Delivered" {{ request('status')=='Delivered'?'selected':'' }}>Delivered</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Coupon Code</label>
                        <input type="text" name="coupon_code" class="form-control"
                               placeholder="Search Coupon Code..."
                               value="{{ request('coupon_code') }}">
                    </div>

                    <div class="col-md-2 d-flex justify-content-between gap-2">
                        <button type="submit" class="btn btn-primary w-50">Search</button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-50">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- 📦 Orders Table -->
        <div class="card">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Orders Management</h6>
            </div>

            <div class="container-fluid mt-3">
                <table class="table table-bordered table-striped align-middle text-center mb-0 w-100">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Total (PKR)</th>
                            <th>Status</th>
                            <th>Tracking Status</th>
                            <th class="text-center">Action</th>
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
                                    <span class="badge 
                                        @if($order->tracking_status == 'Active') bg-info
                                        @elseif($order->tracking_status == 'Ready') bg-warning
                                        @elseif($order->tracking_status == 'Delivered') bg-success
                                        @else bg-secondary @endif">
                                        {{ ucfirst($order->tracking_status ?? 'Pending') }}
                                    </span>
                                </td>
                                {{-- <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-warning dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a href="#" class="dropdown-item text-info view-order-btn" data-id="{{ $order->id }}">View</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a href="#" class="dropdown-item text-primary change-status" data-id="{{ $order->id }}" data-status="Active">Active</a></li>
                                            <li><a href="#" class="dropdown-item text-warning change-status" data-id="{{ $order->id }}" data-status="Ready">Ready</a></li>
                                            <li><a href="#" class="dropdown-item text-success change-status" data-id="{{ $order->id }}" data-status="Delivered">Delivered</a></li>
                                        </ul>
                                    </div>
                                </td> --}}
                                <td> <div class="dropdown"> 
                                    <button class="btn btn-sm btn-warning dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                         Action 
                                    </button>
                                    <ul class="dropdown-menu"> 
                                        <li>
                                            <a href="#" class="dropdown-item text-info view-order-btn" data-id="{{ $order->id }}">View</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li> 
                                        <li>
                                            <a href="#" class="dropdown-item text-primary change-status" data-id="{{ $order->id }}" data-status="Active">Active</a>
                                        </li> <li><a href="#" class="dropdown-item text-warning change-status" data-id="{{ $order->id }}" data-status="Ready">Ready</a></li> <li><a href="#" class="dropdown-item text-success change-status" data-id="{{ $order->id }}" data-status="Delivered">Delivered</a></li> </ul> </div> </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
        <!-- Pagination (no horizontal scroll now) -->
        <div class="card-footer d-flex justify-content-center">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- Modal -->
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

    <!-- Bootstrap 5 JS (for dropdown + modal) -->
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

        // 🔹 Tracking Status Update
        document.querySelectorAll('.change-status').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const status = btn.dataset.status;
                fetch(`/admin/orders/update-tracking/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ tracking_status: status })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        location.reload();
                    } else alert('❌ Failed to update status');
                })
                .catch(() => alert('⚠️ Something went wrong.'));
            });
        });
    });
    </script>
</x-app-layout>
