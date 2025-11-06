<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ __('changed_lang.newsletter_subscribers') }}</h6>
                <a href="{{ route('admin.newsletter.sendMail') }}"
                    class="btn btn-warning btn-sm">{{ __('changed_lang.send_update_email') }}</a>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.email') }}</th>
                                <th>{{ __('changed_lang.subscribed_on') }}</th>
                                <th class="text-center">{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subscribers as $subscriber)
                                <tr>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            {{ \App\Helpers\TranslationHelper::arabicNumber($loop->iteration) }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $subscriber->email }}</td>
                                    <td>
                                        @if(App::getLocale() == 'ar')
                                            @php
                                                $months_ar = [
                                                    'Jan' => 'يناير',
                                                    'Feb' => 'فبراير',
                                                    'Mar' => 'مارس',
                                                    'Apr' => 'أبريل',
                                                    'May' => 'مايو',
                                                    'Jun' => 'يونيو',
                                                    'Jul' => 'يوليو',
                                                    'Aug' => 'أغسطس',
                                                    'Sep' => 'سبتمبر',
                                                    'Oct' => 'أكتوبر',
                                                    'Nov' => 'نوفمبر',
                                                    'Dec' => 'ديسمبر'
                                                ];
                                                $date = $subscriber->created_at;
                                                $day = \App\Helpers\TranslationHelper::arabicNumber($date->format('d'));
                                                $month = $months_ar[$date->format('M')];
                                                $year = \App\Helpers\TranslationHelper::arabicNumber($date->format('Y'));
                                                $time = $date->format('h:i A');
                                                $time = str_replace(['AM', 'PM'], ['ص', 'م'], $time); // ص = صباحاً, م = مساءً
                                                $time = \App\Helpers\TranslationHelper::arabicNumber($time);
                                            @endphp
                                            {{ $day }} {{ $month }} {{ $year }}, {{ $time }}
                                        @else
                                            {{ $subscriber->created_at->format('d M Y, h:i A') }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.newsletter.destroy', $subscriber->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this subscriber?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        {{ __('changed_lang.no_subscribers_found') }}
                                    </td>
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