<x-app-layout>
    <div class="container mt-4">
        <h3 class="mb-3">{{ __('changed_lang.top_customers_by_spending') }}</h3>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>{{ __('changed_lang.rank') }}</th>
                    <th>{{ __('changed_lang.name') }}</th>
                    <th>{{ __('changed_lang.email') }}</th>
                    <th>{{ __('changed_lang.total_orders') }}</th>
                    <th>{{ __('changed_lang.total_spent') }}</th>
                    <th>{{ __('changed_lang.joined') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topCustomers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->total_orders }}</td>
                        <td>${{ number_format($customer->total_spent, 2) }}</td>
                        <td>{{ $customer->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">{{ __('changed_lang.no_data_available') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-dark mt-3">{{ __('changed_lang.back_to_customers') }}</a>
    </div>
</x-app-layout>
