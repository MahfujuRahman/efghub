<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Repositories\AuditLogRepository;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Writes an audit_logs row for every admin action (SPEC §13.H "administrator
 * activity"): every POST, PUT, PATCH and DELETE in the admin portal. Page views
 * are not actions (state changes never use GET in this project). A controller
 * that already wrote a richer entry, with its reason and before/after values,
 * is not recorded twice.
 */
class RecordAdminAudit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $admin = Auth::guard('admin')->user();

        if ($admin instanceof Admin
            && ! $request->isMethodSafe()
            && ! $request->attributes->get(AuditLogRepository::REQUEST_RECORDED)) {
            $route = $request->route();
            $routeName = $route?->getName();

            AuditLogRepository::record(
                action: $routeName ?? Str::limit($request->method().' '.$request->path(), 120, ''),
                meta: array_filter([
                    'status' => $response->getStatusCode(),
                    'route_parameters' => array_map(
                        fn (mixed $value): mixed => is_scalar($value) ? $value : ($value instanceof Model ? $value->getKey() : null),
                        $route?->parameters() ?? [],
                    ) ?: null,
                    'input' => AuditLogRepository::sanitize($request->except(['_token', '_method'])) ?: null,
                ], fn (mixed $value): bool => $value !== null),
                admin: $admin,
            );
        }

        return $response;
    }
}
