<x-app-layout>
    <div class="container mt-4">
        <h3 class="mb-3">{{ __('changed_lang.orders_for') }} {{ $customer->name }}</h3>

        <div class="mb-3">
            <p><strong>{{ __('changed_lang.email') }}</strong> {{ $customer->email }}</p>
            <p><strong>{{ __('changed_lang.phone') }}</strong> {{ $customer->detail->phone ?? '-' }}</p>
            <p><strong>{{ __('changed_lang.total_orders') }}</strong> {{ $total_orders }}</p>
            <p><strong>{{ __('changed_lang.total_spent') }}</strong> ${{ number_format($total_spent, 2) }}</p>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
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
                        <td>{{ $order->id }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('changed_lang.no_orders_found_for_customer') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('admin.customers.index') }}"
            class="btn btn-dark mt-3">{{ __('changed_lang.back_to_customers') }}</a>
    </div>
</x-app-layout>