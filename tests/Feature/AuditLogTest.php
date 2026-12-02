<?php

use App\Http\Middleware\RecordAdminAudit;
use App\Models\AuditLog;
use App\Repositories\AuditLogRepository;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

beforeEach(function (): void {
    // A stand-in admin action, so the recorder can be exercised before real admin forms exist.
    Route::middleware(['web', 'auth:admin', 'admin', RecordAdminAudit::class])
        ->post(adminPath('testing/audit'), fn () => response()->json(['ok' => true]))
        ->name('admin.testing.update');
    Route::middleware(['web', 'auth:admin', 'admin', RecordAdminAudit::class])
        ->get(adminPath('testing/audit'), fn () => 'page')
        ->name('admin.testing.index');
});

it('records an admin POST action with its input, hiding secrets', function (): void {
    $admin = adminWithPermissions();

    $this->actingAs($admin, 'admin')
        ->post(adminPath('testing/audit'), [
            'reason' => 'Customer asked',
            'password' => 'Secret-123!',
            'api_token' => 'abc',
            'account_number' => 'CH9300762011623852957',
        ])
        ->assertOk();

    $entry = AuditLog::query()->where('action', 'admin.testing.update')->sole();

    expect($entry->admin_id)->toBe($admin->id)
        ->and($entry->actor_type)->toBe('admin')
        ->and($entry->method)->toBe('POST')
        ->and($entry->meta['input']['reason'])->toBe('Customer asked')
        ->and($entry->meta['input']['password'])->toBe('[hidden]')
        ->and($entry->meta['input']['api_token'])->toBe('[hidden]')
        ->and($entry->meta['input']['account_number'])->toBe('[hidden]');
});

it('does not record admin page views', function (): void {
    $this->actingAs(adminWithPermissions(), 'admin')
        ->get(adminPath('testing/audit'))
        ->assertOk();

    expect(AuditLog::query()->where('action', 'admin.testing.index')->exists())->toBeFalse();
});

it('does not record the same request twice when the action already wrote its own entry', function (): void {
    Route::middleware(['web', 'auth:admin', 'admin', RecordAdminAudit::class])
        ->post(adminPath('testing/self-audited'), function () {
            AuditLogRepository::record(action: 'account.suspended', reason: 'Fraud check');

            return response()->json(['ok' => true]);
        })
        ->name('admin.testing.suspend');

    $this->actingAs(adminWithPermissions(), 'admin')
        ->post(adminPath('testing/self-audited'))
        ->assertOk();

    expect(AuditLog::query()->count())->toBe(1)
        ->and(AuditLog::query()->sole()->reason)->toBe('Fraud check');
});

it('refuses to change or delete an audit entry through the model', function (): void {
    $entry = AuditLogRepository::record(action: 'test.action');

    expect(fn () => $entry->update(['action' => 'changed']))->toThrow(LogicException::class)
        ->and(fn () => $entry->delete())->toThrow(LogicException::class);
});

it('refuses to change or delete an audit entry directly in the database', function (): void {
    AuditLogRepository::record(action: 'test.action');

    expect(fn () => DB::table('audit_logs')->update(['action' => 'changed']))->toThrow(QueryException::class)
        ->and(fn () => DB::table('audit_logs')->delete())->toThrow(QueryException::class);

    expect(DB::table('audit_logs')->value('action'))->toBe('test.action');
});

it('masks secrets and shortens long values when sanitising input', function (): void {
    $clean = AuditLogRepository::sanitize([
        '_token' => 'csrf',
        'password_confirmation' => 'x',
        'nested' => ['secret' => 'y', 'name' => 'Ann'],
        'note' => str_repeat('a', 400),
    ]);

    expect($clean)->not->toHaveKey('_token')
        ->and($clean['password_confirmation'])->toBe('[hidden]')
        ->and($clean['nested'])->toBe(['secret' => '[hidden]', 'name' => 'Ann'])
        ->and(mb_strlen($clean['note']))->toBeLessThan(400);
});
