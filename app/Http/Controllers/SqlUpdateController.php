<?php

namespace App\Http\Controllers;

use App\Services\MigrationManager;
use Illuminate\Http\Request;

class SqlUpdateController extends Controller
{
    public function __construct()
    {
        // Defence in depth: routes also use the `auth` + `admin` middleware.
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || auth()->user()->user_type !== 'admin') {
                abort(403);
            }

            return $next($request);
        });
    }

    public function index(MigrationManager $manager)
    {
        $pending = $manager->pending();
        $migrated = $manager->migrated();
        $legacySqlFiles = $manager->legacySqlFiles();

        return view('backend.sql_update.index', [
            'pending' => $pending,
            'migrated' => $migrated,
            'legacySqlFiles' => $legacySqlFiles,
            'pendingCount' => count($pending),
            'migratedCount' => count($migrated),
            'repositoryExists' => $manager->hasRepository(),
            'results' => session('migration_results', []),
            'summary' => session('migration_summary', []),
        ]);
    }

    public function apply(Request $request, MigrationManager $manager)
    {
        $data = $request->validate([
            'migrations' => ['required', 'array', 'min:1', 'max:100'],
            'migrations.*' => ['string', 'max:191'],
        ]);

        $outcome = $manager->apply($data['migrations']);
        $results = $outcome['results'];

        $summary = [
            'success' => count(array_filter($results, function ($r) {
                return $r['status'] === 'success';
            })),
            'failed' => count(array_filter($results, function ($r) {
                return $r['status'] === 'failed';
            })),
            'skipped' => count(array_filter($results, function ($r) {
                return $r['status'] === 'skipped';
            })),
            'total' => count($results),
        ];

        return redirect()
            ->route('sql_update.index')
            ->with('migration_results', $results)
            ->with('migration_summary', $summary);
    }
}
