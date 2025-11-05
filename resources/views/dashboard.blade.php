<x-app-layout>
  <div class="container-fluid py-3">
    <div class="row mb-4">
      <div class="col-12">
        <h4 class="fw-bold mb-1">
          @php
            $user = $user ?? Auth::user();

            // Default stats for admin
            $totalOrders = $totalOrders ?? 0;
            $totalRevenue = $totalRevenue ?? 0;
            $todayRevenue = $todayRevenue ?? 0;
            $dailyGrowth = $dailyGrowth ?? 0;
            $weeklyGrowth = $weeklyGrowth ?? 0;
            $months = $months ?? collect();
            $topCustomers = $topCustomers ?? collect();

            // Default stats for user
            $pendingOrders = $pendingOrders ?? 0;
            $completedOrders = $completedOrders ?? 0;
            $totalSpent = $totalSpent ?? 0;
            $userOrders = $userOrders ?? collect();
          @endphp
          {{ __('changed_lang.dashboard') }}
          <span class="badge bg-dark ms-2">
            {{ $user->hasRole('Admin')  ? __('changed_lang.admin_dashboard')
               : __('changed_lang.user_dashboard') }}
          </span>
        </h4>
        <p class="text-muted mb-0">
          {{ $user->hasRole('Admin')
               ? __('changed_lang.admin_overview')
                 : __('changed_lang.user_overview') }}
        </p>
      </div>
    </div>

    {{-- ✅ ADMIN DASHBOARD --}}
    @if($user->hasRole('Admin'))
      {{-- Quick Stats --}}
      <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.total_orders') }}</p>
              <h3 class="fw-bold">{{ $totalOrders }}</h3>
              <small class="text-success fw-semibold">
                <i class="fa fa-arrow-up"></i> {{ number_format($weeklyGrowth, 2) }}% {{ __('changed_lang.this_week') }}
              </small>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.total_revenue') }}</p>
              <h3 class="fw-bold">${{ number_format($totalRevenue, 2) }}</h3>
              <small class="text-success fw-semibold">
                <i class="fa fa-arrow-up"></i> {{ number_format($dailyGrowth, 2) }}% {{ __('changed_lang.daily_growth') }}
              </small>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.todays_revenue') }}</p>
              <h3 class="fw-bold">${{ number_format($todayRevenue, 2) }}</h3>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.active_customers') }}</p>
              <h3 class="fw-bold">{{ $topCustomers->count() }}</h3>
            </div>
          </div>
        </div>
      </div>

      {{-- Monthly Revenue Chart --}}
      <div class="row mb-4">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h6 class="fw-semibold mb-3">{{ __('changed_lang.monthly_revenue') }} ({{ now()->year }})</h6>
              <canvas id="revenueChart" height="120"></canvas>
            </div>
          </div>
        </div>

        {{-- Top Customers --}}
        <div class="col-lg-4">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h6 class="fw-semibold mb-3">{{ __('changed_lang.top_5_customers') }}</h6>
              <ul class="list-group">
                @foreach($topCustomers as $customer)
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $customer->name }}</span>
                    <span class="fw-semibold">${{ number_format($customer->total_spent, 2) }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>

      {{-- Revenue Chart Script --}}
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const months = @json($months->pluck('month'));
        const revenueData = @json($months->pluck('revenue'));

        new Chart(ctx, {
          type: 'line',
          data: {
            labels: months,
            datasets: [{
              label: 'Revenue ($)',
              data: revenueData,
              borderColor: '#4e73df',
              backgroundColor: 'rgba(78, 115, 223, 0.1)',
              fill: true,
              tension: 0.3
            }]
          },
          options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: { y: { beginAtZero: true } }
          }
        });
      </script>

    {{-- ✅ USER DASHBOARD --}}
    @else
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
              <p class="text-muted mb-1">{{ __('changed_lang.pending_orders') }}</p>
              <h3 class="fw-bold text-warning">{{ $pendingOrders }}</h3>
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
              <p class="text-muted mb-1">{{ __('changed_lang.total_spent') }}</p>
              <h3 class="fw-bold">${{ number_format($totalSpent, 2) }}</h3>
            </div>
          </div>
        </div>
      </div>

      {{-- User Order History --}}
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">{{ __('changed_lang.your_recent_orders') }}</h6>
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
              <tr>
                <th>{{ __('changed_lang.order_id') }}</th>
                <th>{{ __('changed_lang.status') }}</th>
                <th>{{ __('changed_lang.total') }}</th>
                <th>{{ __('changed_lang.date') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach($userOrders as $order)
                <tr>
                  <td>#{{ $order->id }}</td>
                  <td>
                    <span class="badge
                      {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                      {{ ucfirst($order->status) }}
                    </span>
                  </td>
                  <td>${{ number_format($order->total_amount, 2) }}</td>
                  <td>{{ $order->created_at->format('d M, Y') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</x-app-layout>
