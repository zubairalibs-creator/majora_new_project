<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php $isArabic = App::getLocale() === 'ar'; @endphp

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

                                $statusLabels = [
                                    'approved' => 'تمت الموافقة',
                                    'pending' => 'قيد الانتظار',
                                    'processing' => 'قيد المعالجة',
                                    'completed' => 'مكتمل',
                                    'default' => 'غير محدد',
                                    'cancelled' => 'ملغى',
                                ];

                                $trackingLabels = [
                                    'Active' => 'نشط',
                                    'Ready' => 'جاهز',
                                    'Delivered' => 'تم التسليم',
                                    'Pending' => 'قيد الانتظار',
                                    'Order Placed' => 'تم تقديم الطلب'
                                ];

                                if ($isArabic) {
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
                                    $formattedDate = "$day $month $year $time";
                                    $formattedAmount = arabic_number(number_format($totalAmount, 2));
                                    $formattedOrderNumber = \App\Helpers\TranslationHelper::translatePromoCode($order->order_number)['ar'] ?? $order->order_number;
                                    $formattedCoupon = \App\Helpers\TranslationHelper::translatePromoCode($order->coupon_code ?? 'N/A')['ar'] ?? ($order->coupon_code ?? 'N/A');
                                } else {
                                    $formattedDate = $order->created_at->format('d-m-Y H:i');
                                    $formattedAmount = number_format($totalAmount, 2);
                                    $formattedOrderNumber = $order->order_number;
                                    $formattedCoupon = $order->coupon_code ?? 'N/A';
                                }
                            @endphp
                            <tr>
                                <td>{{ $formattedOrderNumber }}</td>
                                <td>{{ $formattedDate }}</td>
                                <td>{{ $formattedAmount }}</td>
                                <td>{{ $formattedCoupon }}</td>
                                <td>
                                    <span class="badge
                                        @if($order->status == 'approved') bg-success
                                        @elseif($order->status == 'pending') bg-warning text-dark
                                        @elseif($order->status == 'processing') bg-primary
                                        @elseif($order->status == 'completed') bg-info
                                        @elseif($order->status == 'cancelled') bg-danger
                                        @else bg-secondary @endif">
                                        {{ $isArabic ? ($statusLabels[$order->status] ?? $statusLabels['default']) : ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge
                                        @if($order->tracking_status == 'Active') bg-info
                                        @elseif($order->tracking_status == 'Ready') bg-warning text-dark
                                        @elseif($order->tracking_status == 'Delivered') bg-success
                                        @elseif($order->tracking_status == 'Order Placed') bg-primary
                                        @else bg-secondary @endif">
                                        {{ $isArabic ? ($trackingLabels[$order->tracking_status ?? 'Pending'] ?? 'قيد الانتظار') : ucfirst($order->tracking_status ?? 'Pending') }}
                                    </span>     
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary view-order-btn"
                                        data-id="{{ $order->id }}">{{ __('changed_lang.view') }}</button>
                                    <button class="btn btn-sm btn-dark track-order-btn"
                                        data-id="{{ $order->id }}">{{ __('changed_lang.track') }}</button>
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
                <div class="modal-body" id="orderDetails">{{ __('changed_lang.loading') }}</div>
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
                <div class="modal-body" id="trackingDetails">{{ __('changed_lang.loading') }}</div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(document.getElementById('orderModal'));
            const trackingModal = new bootstrap.Modal(document.getElementById('trackingModal'));
            const detailsDiv = document.getElementById('orderDetails');
            const trackingDiv = document.getElementById('trackingDetails');
            const statusLabels = {
                'approved': 'تمت الموافقة',
                'pending': 'قيد الانتظار',
                'processing': 'قيد المعالجة',
                'completed': 'مكتمل',
                'cancelled': 'ملغى'
            };

            // tracking
            const trackingLabels = {
                'Active': 'نشط',
                'Ready': 'جاهز',
                'Delivered': 'تم التسليم',
                'Pending': 'قيد الانتظار',
                'Order Placed': 'تم تقديم الطلب'
            };

            const isArabic = "{{ App::getLocale() }}" === 'ar';

            // Helper to convert numbers to Arabic numerals
            function toArabicNumber(num) {
                if (!isArabic) return num;
                const arabicDigits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
                return num.toString().split('').map(d => arabicDigits[d] ?? d).join('');
            }

            // Helper to format date in Arabic
            function formatDateArabic(dateStr) {
                if (!isArabic) return new Date(dateStr).toLocaleString();

                const date = new Date(dateStr);
                if (isNaN(date.getTime())) return dateStr; // fallback if invalid

                const day = toArabicNumber(date.getDate());
                const monthNames = [
                    'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
                    'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
                ];
                const month = monthNames[date.getMonth()];
                const year = toArabicNumber(date.getFullYear());
                const hours = toArabicNumber(date.getHours().toString().padStart(2, '0'));
                const minutes = toArabicNumber(date.getMinutes().toString().padStart(2, '0'));

                return `${day} ${month} ${year} ${hours}:${minutes}`;
            }

            // 🔹 Order Details View
            document.querySelectorAll('.view-order-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    detailsDiv.innerHTML = '{{ __("changed_lang.loading") }}';

                    fetch(`/api/user/orders/${id}/json`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                const order = data.order;
                                let total = 0;

                                const statusText = isArabic
                                    ? (statusLabels[order.status] ?? order.status)
                                    : order.status;

                                let html = `<div class="mb-3">
                                    <p><strong>{{ __("changed_lang.order_id") }}:</strong> ${isArabic ? toArabicNumber(order.order_number) : order.order_number}</p>
                                    <p><strong>{{ __("changed_lang.status") }}:</strong> ${statusText}</p>
                                    <p><strong>{{ __("changed_lang.date") }}:</strong> ${formatDateArabic(order.created_at)}</p>
                                </div><hr>
                                <h5>{{ __("changed_lang.items") }}:</h5>
                                <table class="table table-sm table-bordered">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>{{ __("changed_lang.product") }}</th>
                                        <th>{{ __("changed_lang.quantity") }}</th>
                                        <th>{{ __("changed_lang.price") }}</th>
                                        <th>{{ __("changed_lang.total") }}</th>
                                    </tr>
                                </thead>
                                <tbody>`;

                                order.items.forEach(item => {
                                    const itemTotal = item.quantity * item.price;
                                    total += itemTotal;
                                    html += `<tr>
                                <td>${item.product?.title ?? 'N/A'}</td>
                                <td>${isArabic ? toArabicNumber(item.quantity) : item.quantity}</td>
                                <td>${isArabic ? toArabicNumber(Number(item.price).toFixed(2)) : Number(item.price).toFixed(2)}</td>
                                <td>${isArabic ? toArabicNumber(itemTotal.toFixed(2)) : itemTotal.toFixed(2)}</td>
                            </tr>`;
                                });

                                html += `</tbody></table>
                            <h5 class="text-end fw-bold">{{ __("changed_lang.total_pkr") }}${isArabic ? toArabicNumber(total.toFixed(2)) : total.toFixed(2)}</h5>`;

                                detailsDiv.innerHTML = html;
                                modal.show();
                            } else {
                                detailsDiv.innerHTML = '<p class="text-danger">{{ __("changed_lang.failed_to_load_order") }}</p>';
                                modal.show();
                            }
                        })
                        .catch(() => {
                            detailsDiv.innerHTML = '<p class="text-danger">{{ __("changed_lang.something_wrong") }}</p>';
                            modal.show();
                        });
                });
            });

            // 🔹 Tracking View
            document.querySelectorAll('.track-order-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    trackingDiv.innerHTML = '{{ __("changed_lang.loading") }}';

                    fetch(`/api/user/orders/${id}/tracking`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                const t = data.tracking;
                                trackingDiv.innerHTML = `
                                    <p><strong>{{ __("changed_lang.order_no") }}:</strong> ${isArabic ? toArabicNumber(t.order_number) : t.order_number}</p>
                                    <p><strong>{{ __("changed_lang.status") }}:</strong> ${isArabic ? (statusLabels[t.status] ?? t.status) : t.status}</p>
                                    <p><strong>{{ __("changed_lang.tracking") }}:</strong> ${isArabic ? (trackingLabels[t.tracking_status] ?? t.tracking_status) : t.tracking_status}</p>
                                    <p><strong>{{ __("changed_lang.last_updated") }}:</strong> ${isArabic ? formatDateArabic(t.last_updated) : t.last_updated}</p>
                                `;  
                            } else {
                                trackingDiv.innerHTML = '<p class="text-danger">{{ __("changed_lang.tracking_info_not_found") }}</p>';
                            }
                            trackingModal.show();
                        })
                        .catch(() => {
                            trackingDiv.innerHTML = '<p class="text-danger">{{ __("changed_lang.failed_to_load_tracking") }}</p>';
                            trackingModal.show();
                        });
                });
            });
        });
    </script>

</x-app-layout>