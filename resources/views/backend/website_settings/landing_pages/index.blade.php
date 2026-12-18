@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Landing Pages') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('landing_pages.create') }}" class="btn btn-circle btn-info">
                <span>{{ translate('Create New Landing Page') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="card">
    @if (!empty($migrationPending))
        <div class="alert alert-warning m-3 d-flex align-items-center justify-content-between">
            <div>
                <strong>{{ translate('Database Migration Required:') }}</strong>
                {{ translate('The landing_pages table has not been migrated yet. Please run the pending migration from Database Migration Manager.') }}
            </div>
            <a href="{{ route('sql_update.index') }}" class="btn btn-sm btn-primary ml-3">
                <i class="las la-database mr-1"></i> {{ translate('Open Migration Manager') }}
            </a>
        </div>
    @endif
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('All Landing Pages') }}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Title') }}</th>
                    <th data-breakpoints="md">{{ translate('URL') }}</th>
                    <th data-breakpoints="md">{{ translate('Linked Product') }}</th>
                    <th>{{ translate('Published') }}</th>
                    <th class="text-right">{{ translate('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($landing_pages as $key => $page)
                    <tr>
                        <td>{{ ($key + 1) + ($landing_pages->currentPage() - 1) * $landing_pages->perPage() }}</td>
                        <td>
                            <span class="fw-600 text-dark">{{ $page->title }}</span>
                            @if ($page->offer_badge)
                                <span class="badge badge-inline badge-soft-warning ml-1">{{ $page->offer_badge }}</span>
                            @endif
                        </td>
                        <td>
                            @php $publicUrl = route('landing_pages.show', $page->slug); @endphp
                            <a href="{{ $publicUrl }}" target="_blank" class="text-primary fs-13">{{ $publicUrl }}</a>
                        </td>
                        <td>
                            @if ($page->product)
                                <span class="fs-13">{{ $page->product->getTranslation('name') }}</span>
                            @else
                                <span class="text-muted fs-12">{{ translate('None') }}</span>
                            @endif
                        </td>
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="updateLandingStatus(this)" value="{{ $page->id }}" type="checkbox" {{ $page->status ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td class="text-right">
                            <a class="btn btn-soft-info btn-icon btn-circle btn-sm"
                               href="{{ route('landing_pages.show', $page->slug) }}"
                               target="_blank"
                               title="{{ translate('Preview') }}">
                                <i class="las la-eye"></i>
                            </a>
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                               href="{{ route('landing_pages.edit', $page->id) }}"
                               title="{{ translate('Edit') }}">
                                <i class="las la-edit"></i>
                            </a>
                            <a href="#"
                               class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete"
                               data-href="{{ route('landing_pages.destroy', $page->id) }}"
                               title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            {{ translate('No landing pages created yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination mt-3">
            {{ $landing_pages->links() }}
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
<script>
    function updateLandingStatus(el) {
        var status = el.checked ? 1 : 0;
        $.post('{{ route('landing_pages.update_status') }}', {
            _token: '{{ csrf_token() }}',
            id: el.value,
            status: status
        }, function(data) {
            if (data == 1) {
                AIZ.plugins.notify('success', '{{ translate('Landing page status updated') }}');
            } else {
                AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
            }
        });
    }
</script>
@endsection
