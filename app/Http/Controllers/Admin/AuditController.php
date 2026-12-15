<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PageData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AuditController extends Controller
{
    public function index(Request $request): Response
    {
        $action = $request->string('aksi')->toString();
        $table = $request->string('tabel')->toString();

        $rows = DB::table('audit_logs as a')
            ->leftJoin('users as u', 'u.id', '=', 'a.actor_user_id')
            ->select('a.id', 'a.occurred_at', 'a.action', 'a.table_name', 'a.record_id', 'a.actor_ip', 'a.db_user', 'a.old_values', 'a.new_values', 'a.detail', 'u.name as actor')
            ->when($action !== '', fn ($q) => $q->where('a.action', $action))
            ->when($table !== '', fn ($q) => $q->where('a.table_name', $table))
            ->orderByDesc('a.id')
            ->paginate(30)
            ->withQueryString();

        return Inertia::render('Admin/Audit', [
            'rows' => PageData::from($rows, fn ($r) => [
                'id' => $r->id,
                'at' => \Carbon\Carbon::parse($r->occurred_at)->format('d M Y H:i:s'),
                'action' => $r->action,
                'table' => $r->table_name,
                'record' => $r->record_id,
                'actor' => $r->actor ?? '-',
                'ip' => $r->actor_ip ?? '-',
                'old' => $r->old_values,
                'new' => $r->new_values,
                'detail' => $r->detail,
            ]),
            'filters' => ['aksi' => $action, 'tabel' => $table],
            'actions' => DB::table('audit_logs')->distinct()->orderBy('action')->pluck('action'),
            'tables' => DB::table('audit_logs')->distinct()->orderBy('table_name')->pluck('table_name'),
        ]);
    }
}
