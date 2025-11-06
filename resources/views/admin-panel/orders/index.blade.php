<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">{{ __('changed_lang.category') }}</label>
                        <select name="category" class="form-select">
                            <option value="All">{{ __('changed_lang.all_categories') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->category ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">{{ __('changed_lang.coupon') }}</label>
                        <select name="coupon_products" class="form-select">
                            <option value="All">{{ __('changed_lang.all') }}</option>
                            <option value="Yes" {{ request('coupon_products') == 'Yes' ? 'selected' : '' }}>
                                {{ __('changed_lang.with_coupon') }}
                            </option>
                            <option value="No" {{ request('coupon_products') == 'No' ? 'selected' : '' }}>
                                {{ __('changed_lang.without_coupon') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">{{ __('changed_lang.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="All">{{ __('changed_lang.all') }}</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                {{ __('changed_lang.approved') }}
                            </option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                {{ __('changed_lang.pending') }}
                            </option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                {{ __('changed_lang.processing') }}
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                {{ __('changed_lang.completed') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">{{ __('changed_lang.search_coupon_code') }}</label>
                        <input type="text" name="coupon_code" class="form-control"
                            placeholder="{{ __('changed_lang.enter_coupon_code') }}"
                            value="{{ request('coupon_code') }}">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-50">{{ __('changed_lang.search') }}</button>
                        <a href="{{ route('admin.orders.index') }}"
                            class="btn btn-secondary w-50">{{ __('changed_lang.reset') }}</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card">
            <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ __('changed_lang.orders_management') }}</h6>
            </div>

            <div class="">
                <table class="table table-bordered table-striped align-middle text-center mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>{{ __('changed_lang.username') }}</th>
                            <th>{{ __('changed_lang.date_time') }}</th>
                            <th>{{ __('changed_lang.order_id') }}</th>
                            <th>{{ __('changed_lang.amount') }}</th>
                            <th>{{ __('changed_lang.coupon') }}</th>
                            <th>{{ __('changed_lang.status') }}</th>
                            <th>{{ __('changed_lang.tracking_status') }}</th>
                            <th class="text-center">{{ __('changed_lang.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $totalAmount = $order->total_amount ?? $order->items->sum(fn($i) => $i->quantity * $i->price);
                                $isArabic = App::getLocale() == 'ar';
                            @endphp
                            <tr>
                                {{-- 🧍‍♂️ Username --}}
                                <td>{{ $order->user->name ?? 'N/A' }}</td>

                                {{-- 🕒 Date Arabic Format --}}
                                <td>
                                    @if($isArabic)
                                        @php
                                            $date = $order->created_at;
                                            $day = arabic_number($date->format('d'));
                                            $monthEnglish = strtolower($date->format('F'));
                                            $months = [
                                                'january' => 'يناير',
                                                'february' => 'فبراير',
                                                'march' => 'مارس',
                                                'april' => 'أبريل',
                                                'may' => 'مايو',
                                                'june' => 'يونيو',
                                                'july' => 'يوليو',
                                                'august' => 'أغسطس',
                                                'september' => 'سبتمبر',
                                                'october' => 'أكتوبر',
                                                'november' => 'نوفمبر',
                                                'december' => 'ديسمبر'
                                            ];
                                            $month = $months[$monthEnglish] ?? $monthEnglish;
                                            $year = arabic_number($date->format('Y'));
                                            $time = arabic_number($date->format('H:i'));
                                        @endphp
                                        {{ "$day $month $year $time" }}
                                    @else
                                        {{ $order->created_at->format('d-m-Y H:i') }}
                                    @endif
                                </td>

                                @php
                                    $isArabic = App::getLocale() == 'ar';
                                @endphp
                                {{-- 🧾 Order ID Arabic --}}
                                <td>
                                    {{ $isArabic ? \App\Helpers\TranslationHelper::translatePromoCode($order->order_number)['ar'] : $order->order_number }}
                                </td>

                                {{-- 💰 Amount Arabic --}}
                                <td>{{ $isArabic ? arabic_number(number_format($totalAmount, 2)) : number_format($totalAmount, 2) }}
                                </td>

                                {{-- 🎟️ Coupon Arabic --}}
                                <td>
                                    {{ $isArabic ? \App\Helpers\TranslationHelper::translatePromoCode($order->coupon_code ?? 'N/A')['ar'] : ($order->coupon_code ?? 'N/A') }}
                                </td>

                                {{-- 🟢 Status Arabic --}}
                                <td>
                                    @php
                                        $statusLabels = [
                                            'approved' => 'تمت الموافقة',
                                            'pending' => 'قيد الانتظار',
                                            'processing' => 'قيد المعالجة',
                                            'completed' => 'مكتمل',
                                            'default' => 'غير محدد'
                                        ];
                                    @endphp
                                    <span class="badge
                                                @if($order->status == 'approved') bg-success
                                                @elseif($order->status == 'pending') bg-warning text-dark
                                                @elseif($order->status == 'processing') bg-primary
                                                @elseif($order->status == 'completed') bg-info
                                                @else bg-secondary @endif">
                                        {{ $isArabic ? ($statusLabels[$order->status] ?? $statusLabels['default']) : ucfirst($order->status) }}
                                    </span>
                                </td>

                                {{-- 🚚 Tracking Status Arabic --}}
                                <td>
                                    @php
                                        $trackingLabels = [
                                            'Active' => 'نشط',
                                            'Ready' => 'جاهز',
                                            'Delivered' => 'تم التسليم',
                                            'Pending' => 'قيد الانتظار'
                                        ];
                                    @endphp
                                    <span class="badge
                                                @if($order->tracking_status == 'Active') bg-info
                                                @elseif($order->tracking_status == 'Ready') bg-warning text-dark
                                                @elseif($order->tracking_status == 'Delivered') bg-success
                                                @else bg-secondary @endif">
                                        {{ $isArabic ? ($trackingLabels[$order->tracking_status ?? 'Pending'] ?? 'قيد الانتظار') : ucfirst($order->tracking_status ?? 'Pending') }}
                                    </span>
                                </td>

                                {{-- ⚙️ Actions --}}
                                <td>
                                    <div class="dropdown dropend position-static">
                                        <button class="btn btn-sm btn-warning dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown">
                                            {{ __('changed_lang.action') }}
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-1">
                                            <li><a href="#" class="dropdown-item text-info view-order-btn"
                                                    data-id="{{ $order->id }}">{{ __('changed_lang.view') }}</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a href="#" class="dropdown-item text-primary update-status"
                                                    data-id="{{ $order->id }}"
                                                    data-status="approved">{{ __('changed_lang.mark_approved') }}</a></li>
                                            <li><a href="#" class="dropdown-item text-warning update-status"
                                                    data-id="{{ $order->id }}"
                                                    data-status="pending">{{ __('changed_lang.mark_pending') }}</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a href="#" class="dropdown-item text-primary update-status"
                                                    data-id="{{ $order->id }}"
                                                    data-tracking="Active">{{ __('changed_lang.tracking_active') }}</a></li>
                                            <li><a href="#" class="dropdown-item text-warning update-status"
                                                    data-id="{{ $order->id }}"
                                                    data-tracking="Ready">{{ __('changed_lang.tracking_ready') }}</a></li>
                                            <li><a href="#" class="dropdown-item text-success update-status"
                                                    data-id="{{ $order->id }}"
                                                    data-tracking="Delivered">{{ __('changed_lang.tracking_delivered') }}</a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $orders->links() }}
    </div>

    <!-- Modal -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">{{ __('changed_lang.order_details') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetails">{{ __('changed_lang.loading') }}</div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(document.getElementById('orderModal'));
            const detailsDiv = document.getElementById('orderDetails');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const updateStatusUrl = "{{ route('admin.orders.update-status', ['id' => '__ID__']) }}";

            // 🔍 View Order Details
            document.querySelectorAll('.view-order-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    detailsDiv.innerHTML = 'Loading...';
                    fetch(`/api/admin/orders/${id}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.status) {
                                const order = data.order;
                                let total = 0;
                                let html = `
                                <div class="mb-3">
                                    <p><strong>{{ __('changed_lang.order_id') }}:</strong> ${order.id}</p>
                                    <p><strong>{{ __('changed_lang.status') }}:</strong> ${order.status}</p>
                                    <p><strong>{{ __('changed_lang.name') }}:</strong> ${order.user?.name ?? 'N/A'}</p>
                                    <p><strong>{{ __('changed_lang.email') }}:</strong> ${order.user?.email ?? 'N/A'}</p>
                                    <p><strong>{{ __('changed_lang.phone') }}:</strong> ${order.user_detail?.phone ?? 'N/A'}</p>
                                    <p><strong>{{ __('changed_lang.address') }}:</strong> ${order.user_detail?.address ?? 'N/A'}</p>
                                    <p><strong>{{ __('changed_lang.city') }}:</strong> ${order.user_detail?.city ?? 'N/A'}</p>
                                    <p><strong>{{ __('changed_lang.country') }}:</strong> ${order.user_detail?.country ?? 'N/A'}</p>
                                </div><hr>
                                <h5>{{ __('changed_lang.items') }}:</h5>
                                <table class="table table-sm table-bordered">
                                    <thead class="bg-dark text-white">
                                        <tr><th>{{ __('changed_lang.product') }}</th><th>{{ __('changed_lang.quantity') }}</th><th>{{ __('changed_lang.price') }}</th><th>{{ __('changed_lang.total') }}</th></tr>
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
                                html += `</tbody></table>
                                    <h5 class="text-end fw-bold">{{ __('changed_lang.total_pkr') }}${total.toFixed(2)}</h5>`;
                                detailsDiv.innerHTML = html;
                            } else {
                                detailsDiv.innerHTML = '<p class="text-danger">{{ __('changed_lang.failed_to_load_order') }}</p>';
                            }
                            modal.show();
                        })
                        .catch(err => {
                            console.error(err);
                            detailsDiv.innerHTML = '<p class="text-danger">{{ __('changed_lang.something_wrong') }}</p>';
                            modal.show();
                        });
                });
            });

            // ⚙️ Update Status + Send Email
            document.querySelectorAll('.update-status').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const id = this.dataset.id;
                    const payload = {};

                    if (this.dataset.status) payload.status = this.dataset.status;
                    if (this.dataset.tracking) payload.tracking_status = this.dataset.tracking;

                    const url = `/api/admin/orders/${id}/update-status`;

                    // Step 1️⃣: Update status
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(payload)
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                alert(data.message);

                                // Step 2️⃣: Send email AFTER status updated
                                const emailUrl = `/api/admin/orders/${id}/send-email`;

                                fetch(emailUrl, {
                                    method: 'POST',
                                    headers: { 'X-CSRF-TOKEN': csrfToken }
                                })
                                    .then(res => res.json())
                                    .then(emailData => {
                                        if (emailData.success) {
                                            alert('📧 Confirmation email sent to customer!');
                                        } else {
                                            alert('⚠️ Order updated but email not sent.');
                                        }

                                        // ✅ Reload AFTER everything done
                                        location.reload();
                                    })
                                    .catch(err => {
                                        console.error('Email send failed:', err);
                                        alert('⚠️ Order updated but email could not be sent.');
                                        location.reload();
                                    });

                            } else {
                                alert('❌ Failed to update order.');
                            }
                        })
                        .catch(err => {
                            console.error('⚠️ Fetch error:', err);
                            alert('⚠️ Something went wrong while updating.');
                        });
                });
            });
        });
    </script>

</x-app-layout>