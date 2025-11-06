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
            {{ $user->hasRole('Admin') ? __('changed_lang.admin_dashboard')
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
    @php
      // Currency symbol or logo based on locale
      $isArabic = app()->getLocale() == 'ar';
    @endphp
    {{-- ✅ ADMIN DASHBOARD --}}
    @if($user->hasRole('Admin'))
      {{-- Quick Stats --}}
      <div class="row g-3 mb-4">
        {{-- Total Orders --}}
        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.total_orders') }}</p>
              <h3 class="fw-bold">
                {{ $isArabic ? arabic_number($totalOrders) : $totalOrders }}
              </h3>
              <small class="text-success fw-semibold">
                <i class="fa fa-arrow-up"></i>
                {{ $isArabic ? arabic_number(number_format($weeklyGrowth, 2)) : number_format($weeklyGrowth, 2) }}%
                {{ $isArabic ? __('changed_lang.this_week') : 'this week' }}
              </small>
            </div>
          </div>
        </div>

        {{-- Total Revenue --}}
        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.total_revenue') }}</p>
              <h3 class="fw-bold d-flex align-items-center gap-2">
                <img src="{{ asset('images/dirham.jpg') }}" alt="Dirham" style="width: 40px; height: 40px;">
                {{ $isArabic ? arabic_number(number_format($totalRevenue, 2)) : number_format($totalRevenue, 2) }}
              </h3>
              <small class="text-success fw-semibold">
                <i class="fa fa-arrow-up"></i>
                {{ $isArabic ? arabic_number(number_format($dailyGrowth, 2)) : number_format($dailyGrowth, 2) }}%
                {{ $isArabic ? __('changed_lang.daily_growth') : 'daily growth' }}
              </small>
            </div>
          </div>
        </div>

        {{-- Today's Revenue --}}
        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.todays_revenue') }}</p>
              <h3 class="fw-bold d-flex align-items-center gap-2">
                <img src="{{ asset('images/dirham.jpg') }}" alt="Dirham" style="width: 40px; height: 40px;">
                {{ $isArabic ? arabic_number(number_format($todayRevenue, 2)) : number_format($todayRevenue, 2) }}
              </h3>
            </div>
          </div>
        </div>

        {{-- Active Customers --}}
        <div class="col-xl-3 col-sm-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.active_customers') }}</p>
              <h3 class="fw-bold">
                {{ $isArabic ? arabic_number($topCustomers->count()) : $topCustomers->count() }}
              </h3>
            </div>
          </div>
        </div>
      </div>

      {{-- Monthly Revenue Chart --}}
      <div class="row mb-4">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h6 class="fw-semibold mb-3">
                {{ __('changed_lang.monthly_revenue') }}
                (
                @if($isArabic)
                  {{ arabic_number(now()->year) }}
                @else
                  {{ now()->year }}
                @endif
                )
              </h6>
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
                    <span class="fw-semibold">
                      @if($isArabic)
                        {{ arabic_number(number_format($customer->total_spent, 2)) }}
                      @else
                        {{ number_format($customer->total_spent, 2) }}
                      @endif
                      <img src="{{ asset('images/dirham.jpg') }}" alt="Dirham"
                        style="width: 20px; height: 20px; margin-left: 3px;">
                    </span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>

      @php
        $arabicMonthNames = [
          'January' => 'يناير',
          'Jan' => 'يناير',
          'February' => 'فبراير',
          'Feb' => 'فبراير',
          'March' => 'مارس',
          'Mar' => 'مارس',
          'April' => 'أبريل',
          'Apr' => 'أبريل',
          'May' => 'مايو',
          'June' => 'يونيو',
          'Jun' => 'يونيو',
          'July' => 'يوليو',
          'Jul' => 'يوليو',
          'August' => 'أغسطس',
          'Aug' => 'أغسطس',
          'September' => 'سبتمبر',
          'Sep' => 'سبتمبر',
          'Sept' => 'سبتمبر',
          'October' => 'أكتوبر',
          'Oct' => 'أكتوبر',
          'November' => 'نوفمبر',
          'Nov' => 'نوفمبر',
          'December' => 'ديسمبر',
          'Dec' => 'ديسمبر',
        ];

        // Prepare months for JS
        $chartMonths = $months->pluck('month')->map(function ($m) use ($isArabic, $arabicMonthNames) {
          if ($isArabic) {
            return $arabicMonthNames[$m] ?? $m; // fallback to original if not found
          }
          return $m;
        });
      @endphp

      {{-- Revenue Chart Script --}}
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const months = @json($chartMonths);
        let revenueData = @json($months->pluck('revenue'));

        @if($isArabic)
          function toArabicNumber(number) {
            const arabicDigits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
            return number.toString().replace(/\d/g, d => arabicDigits[d]);
          }

          revenueData = revenueData.map(val => parseFloat(val).toFixed(2)).map(toArabicNumber);
        @endif

        new Chart(ctx, {
          type: 'line',
          data: {
            labels: months,
            datasets: [{
              label: @if($isArabic) 'الإيرادات (د.إ)' @else'Revenue ($)' @endif,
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
            scales: {
              y: {
                beginAtZero: true,
                ticks: {
                  @if($isArabic)
                                                callback: function (value) {
                      const arabicDigits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
                      return value.toString().replace(/\d/g, d => arabicDigits[d]);
                    }
                  @endif
                                }
                            }
                        }
                    }
                });
      </script>

      {{-- ✅ USER DASHBOARD --}}
    @else
      {{-- USER DASHBOARD --}}
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.total_orders') }}</p>
              <h3 class="fw-bold">
                {{ $isArabic ? arabic_number($totalOrders) : $totalOrders }}
              </h3>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.pending_orders') }}</p>
              <h3 class="fw-bold text-warning">
                {{ $isArabic ? arabic_number($pendingOrders) : $pendingOrders }}
              </h3>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.completed_orders') }}</p>
              <h3 class="fw-bold text-success">
                {{ $isArabic ? arabic_number($completedOrders) : $completedOrders }}
              </h3>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <p class="text-muted mb-1">{{ __('changed_lang.total_spent') }}</p>
              <h3 class="fw-bold d-flex align-items-center gap-2">
                <img src="{{ asset('images/dirham.jpg') }}" width="28" alt="AED">
                {{ $isArabic ? arabic_number(number_format($totalSpent, 2)) : number_format($totalSpent, 2) }}
              </h3>
            </div>
          </div>
        </div>
      </div>

      {{-- Recent Orders Table --}}
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">{{ __('changed_lang.your_recent_orders') }}</h6>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>{{ __('changed_lang.order_id') }}</th>
                  <th>{{ __('changed_lang.status') }}</th>
                  <th>{{ __('changed_lang.total') }}</th>
                  <th>{{ __('changed_lang.date') }}</th>
                </tr>
              </thead>
              <tbody>
                @forelse($userOrders as $index => $order)
                          @php
                            $statusAr = [
                              'pending' => 'قيد الانتظار',
                              'completed' => 'مكتمل',
                              'cancelled' => 'ملغى'
                            ];
                            $date = $order->created_at;
                            $arabicDate = $isArabic
                              ? arabic_number($date->format('d')) . ' ' .
                              ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'][$date->month - 1] . ' ' .
                              arabic_number($date->format('Y'))
                              : $date->format('d M Y');
                          @endphp
                          <tr>
                            <td>{{ $isArabic ? arabic_number($index + 1) : $index + 1 }}</td>
                            <td><strong>{{ $order->order_number ?? 'ORD-' . $order->id }}</strong></td>
                            <td>
                              <span class="badge 
                                {{ $order->status == 'completed' ? 'bg-success' :
                                ($order->status == 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ $isArabic ? ($statusAr[$order->status] ?? 'غير معروف') : ucfirst($order->status) }}
                              </span>
                            </td>
                            <td>
                              <img src="{{ asset('images/dirham.jpg') }}" width="18" alt="AED">
                              {{ $isArabic ? arabic_number(number_format($order->total_amount, 2)) : number_format($order->total_amount, 2) }}
                            </td>
                            <td>{{ $arabicDate }}</td>
                          </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                      {{ __('changed_lang.no_orders_yet') }}
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    @endif
  </div>
</x-app-layout>