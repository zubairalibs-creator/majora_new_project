<x-app-layout>
    <div class="container mt-4">
        <h3 class="mb-3">{{ __('changed_lang.customer_management') }}</h3>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>{{ __('changed_lang.id') }}</th>
                    <th>{{ __('changed_lang.name') }}</th>
                    <th>{{ __('changed_lang.email') }}</th>
                    <th>{{ __('changed_lang.phone') }}</th>
                    <th>{{ __('changed_lang.total_orders') }}</th>
                    <th>{{ __('changed_lang.total_spent') }}</th>
                    <th>{{ __('changed_lang.joined') }}</th>
                    <th>{{ __('changed_lang.action') }}
                    </th>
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
                        <td>{{ $customer->orders_count }}</td>
                        <td>${{ number_format($customer->total_spent, 2) }}</td>
                        <td>{{ $customer->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.customers.orders', $customer->id) }}" class="btn btn-sm btn-primary">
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
</x-app-layout>