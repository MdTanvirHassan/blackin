@extends('backend.layouts.app')

@section('content')

    <style>
        .mm-table {
            table-layout: fixed;
            width: 100%;
            min-width: 900px;
            margin-bottom: 0;
        }

        .mm-table th,
        .mm-table td {
            vertical-align: top;
        }

        .mm-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .mm-chip {
            display: inline-block;
            max-width: 100%;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.5;
            color: #343a40;
            background: #e9ecef;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .mm-file {
            font-size: 12px;
            color: #6c757d;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .mm-status,
        .mm-action {
            white-space: nowrap;
        }

        .mm-status .badge {
            display: inline-block;
            min-width: 88px;
            padding: 4px 10px;
            text-align: center;
            white-space: normal;
            line-height: 1.5;
        }
    </style>

    <div class="py-3">
        {{-- Page header --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center">
                    <div class="mr-lg-4 mb-3 mb-lg-0">
                        <h1 class="h4 fw-700 mb-1">{{ translate('Database Migration Manager') }}</h1>
                        <p class="mb-0 fs-13 text-muted">
                            {{ translate('Review and apply pending database migrations. Only migrations that exist in database/migrations are listed, using Laravel\'s own migration repository.') }}
                        </p>
                    </div>
                    <div class="ml-lg-auto d-flex flex-wrap">
                        <div class="border rounded-2 px-3 py-2 mr-2 mb-2 mb-sm-0 text-center" style="min-width: 130px;">
                            <div class="fs-22 fw-700 text-warning">{{ $pendingCount }}</div>
                            <div class="fs-12 text-muted">{{ translate('Pending') }}</div>
                        </div>
                        <div class="border rounded-2 px-3 py-2 mr-2 mb-2 mb-sm-0 text-center" style="min-width: 130px;">
                            <div class="fs-22 fw-700 text-success">{{ $migratedCount }}</div>
                            <div class="fs-12 text-muted">{{ translate('Already migrated') }}</div>
                        </div>
                        <div class="border rounded-2 px-3 py-2 text-center" style="min-width: 130px;">
                            <div class="fs-22 fw-700">{{ $pendingCount + $migratedCount }}</div>
                            <div class="fs-12 text-muted">{{ translate('Migration files') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (!$repositoryExists)
            <div class="alert alert-warning">
                {{ translate('The migrations table was not found. It will be created automatically by Laravel the first time a migration is executed.') }}
            </div>
        @endif

        {{-- Execution feedback --}}
        @if (!empty($results))
            @php
                $isPartial = ($summary['success'] ?? 0) > 0 && ($summary['failed'] ?? 0) > 0;
                $alertClass = $isPartial ? 'warning' : (($summary['failed'] ?? 0) > 0 ? 'danger' : (($summary['success'] ?? 0) > 0 ? 'success' : 'info'));
                $alertTitle = $isPartial
                    ? translate('Partial success')
                    : (($summary['failed'] ?? 0) > 0
                        ? translate('Migration execution failed')
                        : (($summary['success'] ?? 0) > 0 ? translate('Migrations applied successfully') : translate('Nothing was executed')));
            @endphp

            <div class="card mb-3 border-{{ $alertClass }}">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row align-items-md-center mb-2">
                        <h2 class="h6 fw-700 mb-2 mb-md-0 text-{{ $alertClass }}">{{ $alertTitle }}</h2>
                        <div class="ml-md-auto fs-12">
                            <span class="badge badge-success">{{ $summary['success'] ?? 0 }} {{ translate('successful') }}</span>
                            <span class="badge badge-danger">{{ $summary['failed'] ?? 0 }} {{ translate('failed') }}</span>
                            <span class="badge badge-secondary">{{ $summary['skipped'] ?? 0 }} {{ translate('skipped') }}</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>{{ translate('Migration') }}</th>
                                    <th>{{ translate('Status') }}</th>
                                    <th>{{ translate('Result') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($results as $result)
                                    <tr>
                                        <td class="fs-13 text-break">{{ $result['name'] }}</td>
                                        <td>
                                            @if ($result['status'] === 'success')
                                                <span class="badge badge-success">{{ translate('Success') }}</span>
                                            @elseif ($result['status'] === 'failed')
                                                <span class="badge badge-danger">{{ translate('Failed') }}</span>
                                            @else
                                                <span class="badge badge-warning">{{ translate('Skipped') }}</span>
                                            @endif
                                        </td>
                                        <td class="fs-12 text-muted" style="white-space: pre-wrap;">{{ $result['message'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- Tabs --}}
        <div class="card">
            <div class="card-header bg-soft-secondary">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#mm-pending" role="tab">
                            {{ translate('Pending Migrations') }}
                            <span class="badge badge-warning ml-1">{{ $pendingCount }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#mm-migrated" role="tab">
                            {{ translate('Already Migrated') }}
                            <span class="badge badge-success ml-1">{{ $migratedCount }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#mm-legacy" role="tab">
                            {{ translate('Legacy SQL Files') }}
                            <span class="badge badge-secondary ml-1">{{ count($legacySqlFiles) }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="tab-content">
                {{-- Pending --}}
                <div class="tab-pane fade show active" id="mm-pending" role="tabpanel">
                    <div class="card-body">
                        <form id="mm-apply-form" action="{{ route('sql_update.apply') }}" method="POST">
                            @csrf

                            <div class="d-flex flex-column flex-md-row align-items-md-center mb-3">
                                <div class="mb-2 mb-md-0">
                                    <button type="button" class="btn btn-sm btn-soft-secondary" id="mm-select-all">{{ translate('Select All') }}</button>
                                    <button type="button" class="btn btn-sm btn-soft-secondary" id="mm-clear">{{ translate('Clear Selection') }}</button>
                                    <span class="fs-12 text-muted ml-2"><span id="mm-selected-count">0</span> {{ translate('selected') }}</span>
                                </div>
                                <div class="ml-md-auto">
                                    <button type="submit" class="btn btn-primary" id="mm-apply-selected" disabled>
                                        <span class="mm-btn-label">{{ translate('Apply Selected') }}</span>
                                        <span class="spinner-border spinner-border-sm ml-1 d-none" role="status" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </div>

                            @if ($pendingCount === 0)
                                <div class="text-center py-5">
                                    <img class="mw-100 h-150px mb-3" src="{{ static_asset('assets/img/nothing.svg') }}" alt="Nothing">
                                    <p class="mb-0 text-muted">{{ translate('All migration files have been executed. Nothing is pending.') }}</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped align-middle mm-table">
                                        <colgroup>
                                            <col style="width: 38px;">
                                            <col style="width: 30%;">
                                            <col style="width: 21%;">
                                            <col style="width: 25%;">
                                            <col style="width: 120px;">
                                            <col style="width: 86px;">
                                        </colgroup>
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>{{ translate('Migration') }}</th>
                                                <th>{{ translate('Table(s)') }}</th>
                                                <th>{{ translate('File') }}</th>
                                                <th class="mm-status">{{ translate('Status') }}</th>
                                                <th class="text-right mm-action">{{ translate('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pending as $migration)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="mm-check" name="migrations[]"
                                                            value="{{ $migration['name'] }}" aria-label="{{ $migration['name'] }}">
                                                    </td>
                                                    <td>
                                                        <div class="fs-14 fw-500 text-break">{{ $migration['description'] }}</div>
                                                        <div class="fs-12 text-muted text-break">{{ $migration['name'] }}</div>
                                                    </td>
                                                    <td>
                                                        @if (count($migration['tables']))
                                                            <div class="mm-chips">
                                                                @foreach ($migration['tables'] as $table)
                                                                    <span class="mm-chip">{{ $table }}</span>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <span class="text-muted fs-12">—</span>
                                                        @endif
                                                    </td>
                                                    <td class="mm-file">{{ $migration['file'] }}</td>
                                                    <td class="mm-status"><span class="badge badge-warning">{{ translate('Pending') }}</span></td>
                                                    <td class="text-right mm-action">
                                                        <button type="button" class="btn btn-sm btn-soft-primary mm-apply-one"
                                                            data-migration="{{ $migration['name'] }}">
                                                            {{ translate('Apply') }}
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                {{-- Already migrated --}}
                <div class="tab-pane fade" id="mm-migrated" role="tabpanel">
                    <div class="card-body">
                        @if ($migratedCount === 0)
                            <div class="text-center py-5">
                                <img class="mw-100 h-150px mb-3" src="{{ static_asset('assets/img/nothing.svg') }}" alt="Nothing">
                                <p class="mb-0 text-muted">{{ translate('No migrations have been executed yet.') }}</p>
                            </div>
                        @else
                            <div class="row gutters-10 mb-3">
                                <div class="col-md-6 mb-2 mb-md-0">
                                    <input type="text" class="form-control" id="mm-search"
                                        placeholder="{{ translate('Search migrations by name') }}">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="mm-batch-filter">
                                        <option value="">{{ translate('All batches') }}</option>
                                        @foreach (collect($migrated)->pluck('batch')->unique()->sort()->values() as $batch)
                                            <option value="{{ $batch }}">{{ translate('Batch') }} {{ $batch }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 text-md-right">
                                    <span class="fs-12 text-muted">{{ translate('Total completed') }}: <strong>{{ $migratedCount }}</strong></span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped align-middle mm-table" id="mm-migrated-table">
                                    <colgroup>
                                        <col style="width: 34%;">
                                        <col style="width: 26%;">
                                        <col style="width: 9%;">
                                        <col style="width: 15%;">
                                        <col style="width: 120px;">
                                    </colgroup>
                                    <thead>
                                        <tr>
                                            <th>{{ translate('Migration') }}</th>
                                            <th>{{ translate('Table(s)') }}</th>
                                            <th>{{ translate('Batch') }}</th>
                                            <th>{{ translate('Executed at') }}</th>
                                            <th>{{ translate('Status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($migrated as $migration)
                                            <tr data-name="{{ strtolower($migration['name'] . ' ' . $migration['description']) }}"
                                                data-batch="{{ $migration['batch'] }}">
                                                <td>
                                                    <div class="fs-14 fw-500 text-break">{{ $migration['description'] }}</div>
                                                    <div class="fs-12 text-muted text-break">{{ $migration['name'] }}</div>
                                                </td>
                                                <td>
                                                    @if (count($migration['tables']))
                                                        <div class="mm-chips">
                                                            @foreach ($migration['tables'] as $table)
                                                                <span class="mm-chip">{{ $table }}</span>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-muted fs-12">—</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge badge-soft-info">{{ $migration['batch'] }}</span></td>
                                                <td class="fs-12 text-muted mm-status">{{ translate('Not recorded') }}</td>
                                                <td class="mm-status">
                                                    @if ($migration['file_exists'])
                                                        <span class="badge badge-success">{{ translate('Executed') }}</span>
                                                    @else
                                                        <span class="badge badge-warning">{{ translate('Missing file') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p class="fs-12 text-muted mb-0 mt-2">
                                {{ translate('Laravel\'s default migrations table stores the batch number only, so exact execution timestamps are not available.') }}
                            </p>
                            <p class="fs-12 text-muted mb-0 d-none" id="mm-no-results">{{ translate('No migrations match your search.') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Legacy SQL --}}
                <div class="tab-pane fade" id="mm-legacy" role="tabpanel">
                    <div class="card-body">
                        <div class="alert alert-info fs-13">
                            {{ translate('These historical SQL bundles live in /sqlupdates. They are not tracked by Laravel\'s migration repository and are deliberately not executable from this page.') }}
                        </div>
                        @if (count($legacySqlFiles) === 0)
                            <p class="text-muted mb-0">{{ translate('No legacy SQL files found.') }}</p>
                        @else
                            <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                                <table class="table table-sm table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ translate('File') }}</th>
                                            <th>{{ translate('Size') }}</th>
                                            <th>{{ translate('Last modified') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($legacySqlFiles as $file)
                                            <tr>
                                                <td class="fs-13 text-break">{{ $file['name'] }}</td>
                                                <td class="fs-12 text-muted">{{ number_format($file['size'] / 1024, 1) }} KB</td>
                                                <td class="fs-12 text-muted">{{ $file['last_modified'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        (function() {
            var form = document.getElementById('mm-apply-form');
            if (!form) return;

            var checks = Array.prototype.slice.call(document.querySelectorAll('.mm-check'));
            var selectedCount = document.getElementById('mm-selected-count');
            var applySelected = document.getElementById('mm-apply-selected');
            var applyLabel = applySelected ? applySelected.querySelector('.mm-btn-label') : null;
            var spinner = applySelected ? applySelected.querySelector('.spinner-border') : null;

            function refreshCount() {
                var count = checks.filter(function(c) { return c.checked; }).length;
                if (selectedCount) selectedCount.textContent = count;
                if (applySelected) applySelected.disabled = count === 0;
            }

            checks.forEach(function(c) {
                c.addEventListener('change', refreshCount);
            });

            var selectAll = document.getElementById('mm-select-all');
            if (selectAll) {
                selectAll.addEventListener('click', function() {
                    checks.forEach(function(c) { c.checked = true; });
                    refreshCount();
                });
            }

            var clear = document.getElementById('mm-clear');
            if (clear) {
                clear.addEventListener('click', function() {
                    checks.forEach(function(c) { c.checked = false; });
                    refreshCount();
                });
            }

            document.querySelectorAll('.mm-apply-one').forEach(function(button) {
                button.addEventListener('click', function() {
                    var name = button.getAttribute('data-migration');
                    checks.forEach(function(c) { c.checked = c.value === name; });
                    refreshCount();
                    if (form.requestSubmit) {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                });
            });

            form.addEventListener('submit', function(e) {
                var selected = checks.filter(function(c) { return c.checked; });
                if (selected.length === 0) {
                    e.preventDefault();
                    return;
                }

                var message = selected.length === 1
                    ? '{{ translate('Apply migration') }} "' + selected[0].value + '"?'
                    : '{{ translate('Apply') }} ' + selected.length + ' {{ translate('selected migrations?') }}';

                if (!window.confirm(message)) {
                    e.preventDefault();
                    return;
                }

                if (applySelected) applySelected.disabled = true;
                document.querySelectorAll('.mm-apply-one').forEach(function(b) { b.disabled = true; });
                if (applyLabel) applyLabel.textContent = '{{ translate('Running...') }}';
                if (spinner) spinner.classList.remove('d-none');
            });

            refreshCount();

            var search = document.getElementById('mm-search');
            var batch = document.getElementById('mm-batch-filter');
            var rows = Array.prototype.slice.call(document.querySelectorAll('#mm-migrated-table tbody tr'));
            var noResults = document.getElementById('mm-no-results');

            function filterRows() {
                var term = search ? search.value.toLowerCase().trim() : '';
                var batchValue = batch ? batch.value : '';
                var visible = 0;

                rows.forEach(function(row) {
                    var matchesName = !term || (row.getAttribute('data-name') || '').indexOf(term) !== -1;
                    var matchesBatch = !batchValue || row.getAttribute('data-batch') === batchValue;
                    var show = matchesName && matchesBatch;
                    row.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                if (noResults) noResults.classList.toggle('d-none', visible !== 0);
            }

            if (search) search.addEventListener('input', filterRows);
            if (batch) batch.addEventListener('change', filterRows);
        })();
    </script>
@endsection
