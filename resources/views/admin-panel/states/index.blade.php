<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.states_list') }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.states.create') }}" class="btn btn-dark btn-sm">{{ __('changed_lang.add_more') }}</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.state_name') }}</th>
                                <th>{{ __('changed_lang.country') }}</th>
                                <th class="text-center">{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($states as $key => $state)
                                <tr>
                                    <td>
                                        @if(app()->getLocale() == 'ar')
                                            {{ \App\Helpers\TranslationHelper::arabicNumber($key + 1) }}
                                        @else
                                            {{ $key + 1 }}
                                        @endif
                                    </td>
                                    <td>{{ $state->name }}</td>
                                    <td>{{ $state->country->name ?? '—' }}</td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.states.edit', $state->id) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i></a>

                                        <form action="{{ route('admin.states.destroy', $state->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger"><i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">{{ __('changed_lang.no_states_found') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
