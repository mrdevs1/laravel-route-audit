
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

class AuditRoutes extends Command
{
    protected $signature = 'route:audit
                            {--path= : Filter routes by URI path}
                            {--middleware : Include middleware in the output}
                            {--issues-only : Display only routes with detected issues}';

    protected $description = 'Audit registered Laravel routes';

    public function handle(): int
    {
        $routes = collect(Route::getRoutes()->getRoutes());

        $path = $this->option('path');

        if ($path !== null && $path !== '') {
            $routes = $routes->filter(
                fn (RoutingRoute $route) => str_contains(
                    $route->uri(),
                    trim($path, '/')
                )
            );
        }

        $duplicateNames = $routes
            ->filter(fn (RoutingRoute $route) => $route->getName() !== null)
            ->groupBy(fn (RoutingRoute $route) => $route->getName())
            ->filter(fn ($group) => $group->count() > 1)
            ->keys()
            ->all();

        $results = [];
        $issueCount = 0;

        foreach ($routes as $route) {
            $issues = [];

            $name = $route->getName();

            if ($name !== null && in_array($name, $duplicateNames, true)) {
                $issues[] = 'Duplicate route name';
            }

            $controllerIssue = $this->inspectController($route);

            if ($controllerIssue !== null) {
                $issues[] = $controllerIssue;
            }

            if ($issues !== []) {
                $issueCount++;
            }

            if ($this->option('issues-only') && $issues === []) {
                continue;
            }

            $row = [
                implode('|', $route->methods()),
                $route->uri(),
                $name ?: 'Unnamed',
                $issues ? implode(', ', $issues) : 'OK',
            ];

            if ($this->option('middleware')) {
                $row[] = implode(', ', $route->gatherMiddleware());
            }

            $results[] = $row;
        }

        $this->info('Laravel Route Audit');
        $this->newLine();

        $this->line('Routes inspected: ' . $routes->count());
        $this->line('Issues found: ' . $issueCount);
        $this->newLine();

        $headers = ['Methods', 'URI', 'Name', 'Status'];

        if ($this->option('middleware')) {
            $headers[] = 'Middleware';
        }

        if ($results !== []) {
            $this->table($headers, $results);
        } else {
            $this->info('No matching routes found.');
        }

        $this->newLine();

        if ($issueCount > 0) {
            $this->error('Route audit completed with issues.');

            return self::FAILURE;
        }

        $this->info('Route audit completed successfully.');

        return self::SUCCESS;
    }

    private function inspectController(RoutingRoute $route): ?string
    {
        $action = $route->getActionName();

        if ($action === 'Closure') {
            return null;
        }

        if (str_contains($action, '@')) {
            [$class, $method] = explode('@', $action, 2);
        } else {
            $class = $action;
            $method = '__invoke';
        }

        if (! class_exists($class)) {
            return 'Controller class not found';
        }

        if (! method_exists($class, $method)) {
            return 'Controller method not found';
        }

        return null;
    }
}
