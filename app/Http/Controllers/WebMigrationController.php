<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class WebMigrationController extends Controller
{
    public function show(): View
    {
        abort_unless(config('deployment.web_migrations_enabled', false), 404);

        return view('dashboard.migrations.run', [
            'migrationSucceeded' => null,
            'migrationOutput' => null,
        ]);
    }

    public function run(Request $request): Response
    {
        abort_unless(config('deployment.web_migrations_enabled', false), 404);
        $request->validate([
            'migration_token' => ['required', 'string', 'min:32', 'max:255'],
        ]);

        $expectedToken = (string) config('deployment.web_migration_token', '');
        $providedToken = (string) $request->input('migration_token');
        abort_unless(strlen($expectedToken) >= 32 && hash_equals($expectedToken, $providedToken), 403);

        $exitCode = Artisan::call('migrate', ['--force' => true]);
        $output = Artisan::output();

        return response()->view('dashboard.migrations.run', [
            'migrationSucceeded' => $exitCode === 0,
            'migrationOutput' => $output,
        ], $exitCode === 0 ? 200 : 500);
    }
}
