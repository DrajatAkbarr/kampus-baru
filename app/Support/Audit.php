<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Throwable;

class Audit
{
    public static function record(string $action, string $table, int|string|null $recordId = null, ?string $detail = null, ?int $actorId = null): void
    {
        try {
            DB::table('audit_logs')->insert([
                'actor_user_id' => $actorId ?? request()->user()?->id,
                'actor_ip' => request()->ip(),
                'db_user' => DB::raw('CURRENT_USER()'),
                'action' => $action,
                'table_name' => $table,
                'record_id' => $recordId,
                'detail' => $detail === null ? null : mb_substr($detail, 0, 255),
            ]);
        } catch (Throwable) {
        }
    }
}
