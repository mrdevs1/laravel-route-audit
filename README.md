
# Laravel Route Audit

A practical Laravel Artisan command for reviewing registered routes and identifying common route configuration problems.

## Features

- Inspect registered application routes.
- Detect duplicate route names.
- Detect controller classes that cannot be found.
- Detect controller methods that do not exist.
- Display HTTP methods, URI, route name, and middleware.
- Filter the audit by URI path.
- Return a failure exit code when issues are detected.

## Requirements

- PHP 8.2 or later
- Laravel 11, 12, or 13

## Installation

Copy the command file into:

`app/Console/Commands/AuditRoutes.php`

Laravel automatically discovers commands inside the `app/Console/Commands` directory.

No additional package is required.

## Usage

### Audit all registered routes

```bash
php artisan route:audit
```

### Filter routes by URI path

```bash
php artisan route:audit --path=api
```

### Show middleware information

```bash
php artisan route:audit --middleware
```

### Show only detected issues

```bash
php artisan route:audit --issues-only
```

## What It Checks

### Duplicate route names

Laravel route names should be unique. The command reports names assigned to more than one registered route.

### Missing controller classes

The command checks whether a controller class referenced by a route can be loaded.

### Missing controller methods

The command checks whether the referenced controller method exists.

Closure-based routes are not treated as controller actions.

## Example Output

```text
Laravel Route Audit

Routes inspected: 24
Issues found: 1

Issue                         Route
Duplicate route name          admin.users.index

Route audit completed with issues.
```

The actual output depends on the routes registered in the application.

## Exit Codes

- `0`: No detected issues.
- `1`: One or more issues were detected.

## Important Notes

- The command inspects registered routes, not every possible URL.
- It does not send HTTP requests to routes.
- It does not modify route files.
- It does not automatically fix detected problems.
- Some dynamically resolved controller methods may require manual review.

## Testing

Run the feature tests:

```bash
php artisan test --filter=RouteAuditTest
```

## Project Structure

```text
app/
└── Console/
    └── Commands/
        └── AuditRoutes.php

tests/
└── Feature/
    └── RouteAuditTest.php
```

## References

- [Laravel Routing Documentation](https://laravel.com/docs/13.x/routing)
- [Laravel Artisan Documentation](https://laravel.com/docs/13.x/artisan)

## License

MIT
