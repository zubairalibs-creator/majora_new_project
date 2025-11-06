<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6>{{ __('changed_lang.orders_for') }} {{ $customer->name }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="mb-4">
                    <p><strong>{{ __('changed_lang.email') }}:</strong> {{ $customer->email }}</p>
                    <p><strong>{{ __('changed_lang.phone') }}:</strong> {{ $customer->detail->phone ?? '-' }}</p>
                    <p>
                        <strong>{{ __('changed_lang.total_orders') }}:</strong>
                        @if(App::getLocale() == 'ar')
                            {{ arabic_number($total_orders) }}
                        @else
                            {{ $total_orders }}
                        @endif
                    </p>
                    <p>
                        <strong>{{ __('changed_lang.total_spent') }}:</strong>
                        <img src="{{ asset('images/dirham.jpg') }}" alt="AED"
                            style="width: 14px; height: 14px; margin-top: -3px;">
                        @if(App::getLocale() == 'ar')
                            {{ arabic_number(number_format($total_spent, 2)) }}
                        @else
                            {{ number_format($total_spent, 2) }}
                        @endif
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.order_id') }}</th>
                                <th>{{ __('changed_lang.status') }}</th>
                                <th>{{ __('changed_lang.total') }}</th>
                                <th>{{ __('changed_lang.date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($loop->iteration) }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>

                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($order->id) }}
                                        @else
                                            {{ $order->id }}
                                        @endif
                                    </td>

                                    <td>{{ ucfirst($order->status) }}</td>

                                    <td>
                                        <img src="{{ asset('images/dirham.jpg') }}" alt="AED"
                                            style="width: 14px; height: 14px; margin-top: -3px;">
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number(number_format($order->total, 2)) }}
                                        @else
                                            {{ number_format($order->total, 2) }}
                                        @endif
                                    </td>

                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            @php
                                                $date = $order->created_at;
                                                $day = arabic_number($date->format('d'));
                                                $monthKey = strtolower($date->format('F'));
                                                // ✅ Translation fix
                                                $translatedMonth = __('months.' . $monthKey);
                                                if ($translatedMonth === 'months.' . $monthKey) {
                                                    // Translation not found → fallback to English month
                                                    $translatedMonth = $date->locale('ar')->translatedFormat('F');
                                                }
                                                $year = arabic_number($date->format('Y'));
                                            @endphp
                                            {{ "$day $translatedMonth $year" }}
                                        @else
                                            {{ $order->created_at->format('d M Y') }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        {{ __('changed_lang.no_orders_found_for_customer') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <a href="{{ route('admin.customers.index') }}" class="btn btn-dark mt-3">
                    {{ __('changed_lang.back_to_customers') }}
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>