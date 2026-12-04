<?php

namespace App\Repositories;

use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * The single way an audit entry is written (social-cart-app pattern). Actions that
 * know their before/after values and reason call record() directly; every other
 * admin request is recorded by the RecordAdminAudit middleware, which skips a
 * request that already recorded itself here.
 */
class AuditLogRepository extends Repository
{
    public const REQUEST_RECORDED = 'audit.recorded';

    private const HIDDEN_FIELD_PATTERN = '/password|token|secret|_key$|^key$|api_key|private|credential|(^|_)code$|(^|_)pin$|otp|iban|account_number|card_number|cvv|id_number|passport_number/i';

    public static function model(): string
    {
        return AuditLog::class;
    }

    /**
     * Record an admin (or system, when no admin is signed in) action.
     *
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     * @param  array<string, mixed>  $meta
     */
    public static function record(
        string $action,
        ?Model $subject = null,
        ?array $before = null,
        ?array $after = null,
        array $meta = [],
        ?Admin $admin = null,
        ?string $reason = null,
        ?int $userId = null,
    ): Model {
        $admin ??= Auth::guard('admin')->user();
        $request = self::currentRequest();
        $request?->attributes->set(self::REQUEST_RECORDED, true);

        return self::create([
            'admin_id' => $admin?->getKey(),
            'user_id' => $userId,
            'actor_type' => $admin ? 'admin' : 'system',
            'action' => Str::limit($action, 120, ''),
            'reason' => $reason,
            'before' => $before,
            'after' => $after,
            'meta' => $meta === [] ? null : $meta,
            ...self::subjectColumns($subject),
            ...self::requestColumns($request),
        ]);
    }

    /**
     * Record a sensitive action a customer took themselves (signing in, changing a
     * password, submitting documents). Never put a password, code or token in $meta.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function recordUser(string $action, User|int $user, ?Model $subject = null, array $meta = []): Model
    {
        $request = self::currentRequest();

        return self::create([
            'admin_id' => null,
            'user_id' => $user instanceof User ? $user->getKey() : $user,
            'actor_type' => 'user',
            'action' => Str::limit($action, 120, ''),
            'meta' => $meta === [] ? null : $meta,
            ...self::subjectColumns($subject),
            ...self::requestColumns($request),
        ]);
    }

    /**
     * Request input with secrets masked, uploads reduced to their file names and
     * long text shortened, so an audit row never stores a password or a key.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function sanitize(array $input, int $depth = 0): array
    {
        $clean = [];

        foreach ($input as $field => $value) {
            if ($field === '_token' || $field === '_method') {
                continue;
            }

            if (is_string($field) && preg_match(self::HIDDEN_FIELD_PATTERN, $field) === 1) {
                $clean[$field] = '[hidden]';
            } elseif ($value instanceof UploadedFile) {
                $clean[$field] = '[file] '.Str::limit($value->getClientOriginalName(), 120);
            } elseif (is_array($value)) {
                $clean[$field] = $depth >= 3 ? '[…]' : self::sanitize($value, $depth + 1);
            } elseif (is_string($value)) {
                $clean[$field] = Str::limit($value, 300);
            } else {
                $clean[$field] = $value;
            }
        }

        return $clean;
    }

    private static function currentRequest(): ?Request
    {
        return app()->runningInConsole() && ! app()->runningUnitTests() ? null : request();
    }

    /**
     * @return array{subject_type: ?string, subject_id: mixed}
     */
    private static function subjectColumns(?Model $subject): array
    {
        return [
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
        ];
    }

    /**
     * @return array{method: ?string, route_name: ?string, path: ?string, ip_address: ?string, user_agent: ?string}
     */
    private static function requestColumns(?Request $request): array
    {
        return [
            'method' => $request?->method(),
            'route_name' => $request?->route()?->getName(),
            'path' => $request ? Str::limit('/'.ltrim($request->path(), '/'), 497) : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? Str::limit((string) $request->userAgent(), 497) : null,
        ];
    }

    /**
     * The latest recorded actions with who did them, newest first.
     *
     * @return Collection<int, Model>
     */
    public static function recent(int $limit): Collection
    {
        return self::query()->with('admin:id,name')->latest('id')->limit($limit)->get();
    }
}
