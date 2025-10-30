<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Orders Table -->
        <div class="card">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.my_orders') }}</h6>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>{{ __('changed_lang.order_id') }}</th>
                            <th>{{ __('changed_lang.date') }}</th>
                            <th>{{ __('changed_lang.amount') }}</th>
                            <th>{{ __('changed_lang.coupon') }}</th>
                            <th>{{ __('changed_lang.status') }}</th>
                            <th>{{ __('changed_lang.tracking') }}</th>
                            <th>{{ __('changed_lang.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            @php
                                $totalAmount = $order->total_amount ?? $order->items->sum(fn($i) => $i->quantity * $i->price);
                            @endphp
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                                <td>{{ number_format($totalAmount, 2) }}</td>
                                <td>{{ $order->coupon_code ?? 'N/A' }}</td>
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
                                        @if($order->tracking_status=='Active') bg-info
                                        @elseif($order->tracking_status=='Ready') bg-warning
                                        @elseif($order->tracking_status=='Delivered') bg-success
                                        @else bg-secondary @endif">
                                        {{ ucfirst($order->tracking_status ?? 'Pending') }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary view-order-btn" data-id="{{ $order->id }}">{{ __('changed_lang.view') }}</button>
                                    <button class="btn btn-sm btn-dark track-order-btn" data-id="{{ $order->id }}">{{ __('changed_lang.track') }}</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">{{ __('changed_lang.no_orders_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Modal: Order Details -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">{{ __('changed_lang.order_details') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetails">Loading...</div>
            </div>
        </div>
    </div>

    <!-- Modal: Tracking -->
    <div class="modal fade" id="trackingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">{{ __('changed_lang.order_tracking') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="trackingDetails">Loading...</div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = new bootstrap.Modal(document.getElementById('orderModal'));
        const trackingModal = new bootstrap.Modal(document.getElementById('trackingModal'));
        const detailsDiv = document.getElementById('orderDetails');
        const trackingDiv = document.getElementById('trackingDetails');

        // 🔹 Order Details View
        document.querySelectorAll('.view-order-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                detailsDiv.innerHTML = 'Loading...';

                fetch(`/api/user/orders/${id}/json`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const order = data.order;
                            let total = 0;
                            let html = `
                                <div class="mb-3">
                                    <p><strong>Order ID:</strong> ${order.order_number}</p>
                                    <p><strong>Status:</strong> ${order.status}</p>
                                    <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                                </div>
                                <hr>
                                <h5>Items:</h5>
                                <table class="table table-sm table-bordered">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

                            order.items.forEach(item => {
                                const itemTotal = item.quantity * item.price;
                                total += itemTotal;
                                html += `
                                    <tr>
                                        <td>${item.product?.title ?? 'N/A'}</td>
                                        <td>${item.quantity}</td>
                                        <td>${Number(item.price).toFixed(2)}</td>
                                        <td>${itemTotal.toFixed(2)}</td>
                                    </tr>`;
                            });

                            html += `
                                    </tbody>
                                </table>
                                <h5 class="text-end fw-bold">Total: PKR ${total.toFixed(2)}</h5>`;

                            detailsDiv.innerHTML = html;
                            modal.show();
                        } else {
                            detailsDiv.innerHTML = '<p class="text-danger">Failed to load order details.</p>';
                            modal.show();
                        }
                    })
                    .catch(() => {
                        detailsDiv.innerHTML = '<p class="text-danger">Something went wrong.</p>';
                        modal.show();
                    });
            });
        });

        // 🔹 Tracking View
        document.querySelectorAll('.track-order-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                trackingDiv.innerHTML = 'Loading...';

                fetch(`/api/user/orders/${id}/tracking`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const t = data.tracking;
                            trackingDiv.innerHTML = `
                                <p><strong>Order No:</strong> ${t.order_number}</p>
                                <p><strong>Status:</strong> ${t.status}</p>
                                <p><strong>Tracking:</strong> ${t.tracking_status}</p>
                                <p><strong>Last Updated:</strong> ${t.last_updated}</p>
                            `;
                        } else {
                            trackingDiv.innerHTML = '<p class="text-danger">Tracking info not found.</p>';
                        }
                        trackingModal.show();
                    })
                    .catch(() => {
                        trackingDiv.innerHTML = '<p class="text-danger">Failed to load tracking info.</p>';
                        trackingModal.show();
                    });
            });
        });
    });
    </script>
</x-app-layout>
