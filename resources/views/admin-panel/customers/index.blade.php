<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6>{{ __('changed_lang.customer_management') }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.name') }}</th>
                                <th>{{ __('changed_lang.email') }}</th>
                                <th>{{ __('changed_lang.phone') }}</th>
                                <th>{{ __('changed_lang.total_orders') }}</th>
                                <th>{{ __('changed_lang.total_spent') }}</th>
                                <th>{{ __('changed_lang.joined') }}</th>
                                <th>{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($customers as $customer)
                                <tr>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($loop->iteration) }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $customer->name }}</td>
                                    <td>{{ $customer->email }}</td>
                                    <td>{{ $customer->detail->phone ?? '-' }}</td>

                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number($customer->orders_count) }}
                                        @else
                                            {{ $customer->orders_count }}
                                        @endif
                                    </td>

                                    <td>
                                        <img src="{{ asset('images/dirham.jpg') }}" alt="AED" style="width: 20px; height: 20px; margin-top: -3px;">
                                        @if(App::getLocale() == 'ar')
                                            {{ arabic_number(number_format($customer->total_spent, 2)) }}
                                        @else
                                            {{ number_format($customer->total_spent, 2) }}
                                        @endif
                                    </td>

                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            @php
                                                $date = $customer->created_at;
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
                                            {{ $customer->created_at->format('d M Y') }}
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.customers.orders', $customer->id) }}" class="btn btn-sm btn-dark">
                                            {{ __('changed_lang.view_orders') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">{{ __('changed_lang.no_customers_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
