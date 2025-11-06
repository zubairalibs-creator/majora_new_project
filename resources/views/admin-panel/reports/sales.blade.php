<x-app-layout>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <div class="col-12 py-4">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">📈 {{ __('changed_lang.sales_revenue_report') }}</h6>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light">
          {{ __('changed_lang.back_to_dashboard') }}
        </a>
      </div>

      <div class="card-body px-4 pt-4 pb-4">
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
              <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                {{ __('changed_lang.pending') }}
              </option>
              <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                {{ __('changed_lang.completed') }}
              </option>
              <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                {{ __('changed_lang.cancelled') }}
              </option>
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
                <h3 class="fw-bold">
                  @if(App::getLocale() == 'ar')
                    {{ arabic_number($totalOrders) }}
                  @else
                    {{ $totalOrders }}
                  @endif
                </h3>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <p class="text-muted mb-1">{{ __('changed_lang.completed_orders') }}</p>
                <h3 class="fw-bold text-success">
                  @if(App::getLocale() == 'ar')
                    {{ arabic_number($completedOrders) }}
                  @else
                    {{ $completedOrders }}
                  @endif
                </h3>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <p class="text-muted mb-1">{{ __('changed_lang.total_revenue') }}</p>
                <h3 class="fw-bold">
                  <img src="{{ asset('images/dirham.jpg') }}" alt="AED"
                    style="width: 20px; height: 20px; margin-top: -3px;">
                  @if(App::getLocale() == 'ar')
                    {{ arabic_number(number_format($totalRevenue, 2)) }}
                  @else
                    {{ number_format($totalRevenue, 2) }}
                  @endif
                </h3>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <p class="text-muted mb-1">{{ __('changed_lang.average_order_value') }}</p>
                <h3 class="fw-bold">
                  <img src="{{ asset('images/dirham.jpg') }}" alt="AED"
                    style="width: 20px; height: 20px; margin-top: -3px;">
                  @if(App::getLocale() == 'ar')
                    {{ arabic_number(number_format($averageOrderValue, 2)) }}
                  @else
                    {{ number_format($averageOrderValue, 2) }}
                  @endif
                </h3>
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
              <table class="table table-striped align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>{{ __('changed_lang.customer') }}</th>
                    <th>{{ __('changed_lang.status') }}</th>
                    <th>{{ __('changed_lang.total_dirham') }}</th>
                    <th>{{ __('changed_lang.date') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($orders as $order)
                                  <tr>
                                    <td>
                                      @if(App::getLocale() == 'ar')
                                        {{ arabic_number($loop->iteration) }}
                                      @else
                                        {{ $loop->iteration }}
                                      @endif
                                    </td>

                                    <td>{{ $order->user->name ?? 'N/A' }}</td>

                                    <td>
                                      <span class="badge
                                        {{ $order->status == 'completed' ? 'bg-success' :
                                          ($order->status == 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        @if(App::getLocale() == 'ar')
                                          @switch($order->status)
                                            @case('completed')
                                              مكتمل
                                              @break
                                            @case('pending')
                                              قيد الانتظار
                                              @break
                                            @case('cancelled')
                                              ألغيت
                                              @break
                                            @default
                                              غير معروف
                                          @endswitch
                                        @else
                                          {{ ucfirst($order->status) }}
                                        @endif
                                      </span>
                                    </td>

                                    <td>
                                      <img src="{{ asset('images/dirham.jpg') }}" alt="AED"
                                        style="width: 20px; height: 20px; margin-top: -3px;">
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
                                        @endphp
                                        {{ "$day $month $year" }}
                                      @else
                                        {{ $order->created_at->format('d M Y') }}
                                      @endif
                                    </td>
                                  </tr>
                  @empty
                    <tr>
                      <td colspan="5" class="text-center text-muted py-3">{{ __('changed_lang.no_orders_found_filters') }}
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ChartJS --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    let labels = @json(array_keys($salesData));
    const data = @json(array_values($salesData));

    // مکمل + مختصر دونوں شکلوں کے لیے عربی مہینے
    const monthTranslations = {
      'Jan': 'يناير', 'Feb': 'فبراير', 'Mar': 'مارس', 'Apr': 'أبريل',
      'May': 'مايو', 'Jun': 'يونيو', 'Jul': 'يوليو', 'Aug': 'أغسطس',
      'Sep': 'سبتمبر', 'Oct': 'أكتوبر', 'Nov': 'نوفمبر', 'Dec': 'ديسمبر',
      'January': 'يناير', 'February': 'فبراير', 'March': 'مارس', 'April': 'أبريل',
      'June': 'يونيو', 'July': 'يوليو', 'August': 'أغسطس', 'September': 'سبتمبر',
      'October': 'أكتوبر', 'November': 'نوفمبر', 'December': 'ديسمبر'
    };

    function arabicNumber(num) {
      const map = { '0': '٠', '1': '١', '2': '٢', '3': '٣', '4': '٤', '5': '٥', '6': '٦', '7': '٧', '8': '٨', '9': '٩' };
      return num.toString().replace(/[0-9]/g, d => map[d]);
    }

    // عربی میں تبدیل کرو (مثلاً "21 Oct" → "٢١ أكتوبر")
    @if(App::getLocale() == 'ar')
      labels = labels.map(label => {
        // "21 Oct" → الگ کرو
        const parts = label.trim().split(' ');
        if (parts.length === 2) {
          const day = arabicNumber(parts[0]);
          const month = monthTranslations[parts[1]] || parts[1];
          return `${day} ${month}`;
        }
        return label;
      });
    @endif

  const chart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: '{{ __("changed_lang.revenue_aed") }}',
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
          y: {
            beginAtZero: true,
            ticks: {
              callback: function (value) {
                @if(App::getLocale() == 'ar')
                  return arabicNumber(value);
                @else
                  return value;
                @endif
            }
            }
          }
        }
      }
    });
  </script>
</x-app-layout>