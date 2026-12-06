
<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteAuditTest extends TestCase
{
    public function test_it_audits_registered_routes(): void
    {
        Route::get('/audit-health-check', function () {
            return 'OK';
        })->name('audit.health.check');

        $this->artisan('route:audit')
            ->expectsOutput('Laravel Route Audit')
            ->assertSuccessful();
    }

    public function test_it_detects_duplicate_route_names(): void
    {
        Route::get('/audit-first', function () {
            return 'First';
        })->name('audit.duplicate');

        Route::get('/audit-second', function () {
            return 'Second';
        })->name('audit.duplicate');

        $this->artisan('route:audit')
            ->assertExitCode(1);
    }

    public function test_it_can_filter_routes_by_path(): void
    {
        Route::get('/audit-api/example', function () {
            return 'API';
        })->name('audit.api.example');

        $this->artisan('route:audit', [
            '--path' => 'audit-api',
        ])
            ->expectsOutput('Laravel Route Audit')
            ->assertSuccessful();
    }

    public function test_it_can_show_only_routes_with_issues(): void
    {
        Route::get('/audit-issues-first', function () {
            return 'First';
        })->name('audit.issues.duplicate');

        Route::get('/audit-issues-second', function () {
            return 'Second';
        })->name('audit.issues.duplicate');

        $this->artisan('route:audit', [
            '--issues-only' => true,
        ])->assertExitCode(1);
    }
}
