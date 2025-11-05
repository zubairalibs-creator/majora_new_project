<x-app-layout>
  <div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold mb-0">📈 {{ __('changed_lang.sales_revenue_report') }}</h4>
      <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-dark">{{ __('changed_lang.back_to_dashboard') }}</a>
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('admin.reports.sales') }}" class="row g-3 mb-4">
      <div class="col-md-3">
        <label class="form-label">{{ __('changed_lang.from_date') }}</label>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">{{ __('changed_lang.to_date') }}</label>
        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">{{ __('changed_lang.order_status') }}</label>
        <select name="status" class="form-select">
          <option value="">{{ __('changed_lang.all') }}</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('changed_lang.pending') }}</option>
          <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('changed_lang.completed') }}</option>
          <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('changed_lang.cancelled') }}</option>
        </select>
      </div>
      <div class="col-md-3 align-self-end">
        <button type="submit" class="btn btn-dark w-100">{{ __('changed_lang.filter') }}</button>
      </div>
    </form>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <p class="text-muted mb-1">{{ __('changed_lang.total_orders') }}</p>
            <h3 class="fw-bold">{{ $totalOrders }}</h3>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <p class="text-muted mb-1">{{ __('changed_lang.completed_orders') }}</p>
            <h3 class="fw-bold text-success">{{ $completedOrders }}</h3>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <p class="text-muted mb-1">{{ __('changed_lang.total_revenue') }}</p>
            <h3 class="fw-bold">${{ number_format($totalRevenue, 2) }}</h3>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <p class="text-muted mb-1">{{ __('changed_lang.average_order_value') }}</p>
            <h3 class="fw-bold">${{ number_format($averageOrderValue, 2) }}</h3>
          </div>
        </div>
      </div>
    </div>

    {{-- Sales Chart --}}
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">{{ __('changed_lang.sales_trend') }}</h6>
        <canvas id="salesChart" height="120"></canvas>
      </div>
    </div>

    {{-- Orders Table --}}
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">{{ __('changed_lang.sales_transactions') }}</h6>
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>{{ __('changed_lang.customer') }}</th>
                <th>{{ __('changed_lang.status') }}</th>
                <th>{{ __('changed_lang.total_dollar') }}</th>
                <th>{{ __('changed_lang.date') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse($orders as $order)
                <tr>
                  <td>#{{ $order->id }}</td>
                  <td>{{ $order->user->name ?? 'N/A' }}</td>
                  <td>
                    <span class="badge
                      {{ $order->status == 'completed' ? 'bg-success' :
                         ($order->status == 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                      {{ ucfirst($order->status) }}
                    </span>
                  </td>
                  <td>${{ number_format($order->total, 2) }}</td>
                  <td>{{ $order->created_at->format('d M, Y') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-3">{{ __('changed_lang.no_orders_found_filters') }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- ChartJS --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const labels = @json(array_keys($salesData));
    const data = @json(array_values($salesData));

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Revenue ($)',
          data: data,
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: '#007bff',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  </script>
</x-app-layout>
