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
    <div class="card-header d-block d-md-flex align-items-center justify-content-between">
        <div>
            <h5 class="mb-0 h6">{{ translate('All Landing Pages') }}</h5>
            @if (!empty($stats))
                <div class="fs-12 text-muted mt-1">
                    {{ translate('Total') }}: <strong>{{ $stats['total'] }}</strong> ·
                    {{ translate('Published') }}: <strong class="text-success">{{ $stats['published'] }}</strong> ·
                    {{ translate('Multi-Product') }}: <strong class="text-info">{{ $stats['multi_product'] }}</strong> ·
                    {{ translate('Group Bundles') }}: <strong class="text-warning">{{ $stats['group_bundle'] }}</strong>
                </div>
            @endif
        </div>
        <form action="{{ route('landing_pages.index') }}" method="GET" class="mt-2 mt-md-0">
            <div class="form-row align-items-center gutters-5">
                <div class="col-auto">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control form-control-sm"
                           placeholder="{{ translate('Search title or slug...') }}">
                </div>
                <div class="col-auto">
                    <select name="type" class="form-control form-control-sm">
                        <option value="">{{ translate('All Types') }}</option>
                        <option value="single" {{ request('type') === 'single' ? 'selected' : '' }}>{{ translate('Single Product') }}</option>
                        <option value="multi_product" {{ request('type') === 'multi_product' ? 'selected' : '' }}>{{ translate('Multi-Product') }}</option>
                        <option value="group" {{ request('type') === 'group' ? 'selected' : '' }}>{{ translate('Group Bundle') }}</option>
                    </select>
                </div>
                <div class="col-auto">
                    <select name="status" class="form-control form-control-sm">
                        <option value="">{{ translate('All Status') }}</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ translate('Published') }}</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ translate('Draft') }}</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary">{{ translate('Filter') }}</button>
                    @if (request()->hasAny(['search', 'type', 'status']))
                        <a href="{{ route('landing_pages.index') }}" class="btn btn-sm btn-soft-secondary">{{ translate('Reset') }}</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Title') }}</th>
                    <th data-breakpoints="md">{{ translate('Type') }}</th>
                    <th data-breakpoints="md">{{ translate('URL') }}</th>
                    <th data-breakpoints="md">{{ translate('Linked Products / Bundles') }}</th>
                    <th>{{ translate('Published') }}</th>
                    <th class="text-right">{{ translate('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($landing_pages as $key => $page)
                    @php
                        $pIds = $page->resolvedProductIds();
                        $gIds = $page->resolvedGroupProductIds();
                        $hasP = count($pIds) > 0;
                        $hasG = count($gIds) > 0;
                        if ($hasP && $hasG) {
                            $typeLabel = translate('Products + Bundles');
                            $typeClass = 'badge-soft-primary';
                        } elseif ($hasG) {
                            $typeLabel = count($gIds) > 1 ? translate('Multi-Group Bundle') : translate('Group Bundle');
                            $typeClass = 'badge-soft-warning';
                        } elseif (count($pIds) > 1) {
                            $typeLabel = translate('Multi-Product');
                            $typeClass = 'badge-soft-info';
                        } elseif ($hasP) {
                            $typeLabel = translate('Single Product');
                            $typeClass = 'badge-soft-success';
                        } else {
                            $typeLabel = translate('Editorial');
                            $typeClass = 'badge-soft-secondary';
                        }
                    @endphp
                    <tr>
                        <td>{{ ($key + 1) + ($landing_pages->currentPage() - 1) * $landing_pages->perPage() }}</td>
                        <td>
                            <span class="fw-600 text-dark">{{ $page->title }}</span>
                            @if ($page->offer_badge)
                                <span class="badge badge-inline badge-soft-warning ml-1">{{ $page->offer_badge }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-inline {{ $typeClass }}">{{ $typeLabel }}</span>
                        </td>
                        <td>
                            @php $publicUrl = route('landing_pages.show', $page->slug); @endphp
                            <a href="{{ $publicUrl }}" target="_blank" class="text-primary fs-12">{{ $publicUrl }}</a>
                        </td>
                        <td>
                            @if ($hasP || $hasG)
                                <div class="d-flex flex-wrap" style="gap: 4px; max-width: 320px;">
                                    @foreach (array_slice($pIds, 0, 3) as $pid)
                                        @if (isset($productMap[$pid]))
                                            <span class="badge badge-inline badge-soft-info fs-11">
                                                {{ \Illuminate\Support\Str::limit($productMap[$pid]->getTranslation('name'), 28) }}
                                            </span>
                                        @endif
                                    @endforeach
                                    @if (count($pIds) > 3)
                                        <span class="badge badge-inline badge-soft-secondary fs-11">+{{ count($pIds) - 3 }} {{ translate('more') }}</span>
                                    @endif

                                    @foreach (array_slice($gIds, 0, 3) as $gid)
                                        @if (isset($groupProductMap[$gid]))
                                            <span class="badge badge-inline badge-soft-warning fs-11">
                                                <i class="las la-box-open"></i> {{ \Illuminate\Support\Str::limit($groupProductMap[$gid]->name, 28) }}
                                            </span>
                                        @endif
                                    @endforeach
                                    @if (count($gIds) > 3)
                                        <span class="badge badge-inline badge-soft-secondary fs-11">+{{ count($gIds) - 3 }} {{ translate('more') }}</span>
                                    @endif
                                </div>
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
                        <td class="text-right text-nowrap">
                            <button type="button"
                                    class="btn btn-soft-secondary btn-icon btn-circle btn-sm"
                                    onclick="copyLandingUrl('{{ $publicUrl }}')"
                                    title="{{ translate('Copy URL') }}">
                                <i class="las la-copy"></i>
                            </button>
                            <a class="btn btn-soft-info btn-icon btn-circle btn-sm"
                               href="{{ $publicUrl }}"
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
                        <td colspan="7" class="text-center py-4 text-muted">
                            {{ translate('No landing pages found.') }}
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
    function copyLandingUrl(url) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(function() {
                AIZ.plugins.notify('success', '{{ translate('Landing page URL copied') }}');
            });
        } else {
            var tmp = document.createElement('input');
            tmp.value = url;
            document.body.appendChild(tmp);
            tmp.select();
            document.execCommand('copy');
            document.body.removeChild(tmp);
            AIZ.plugins.notify('success', '{{ translate('Landing page URL copied') }}');
        }
    }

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
