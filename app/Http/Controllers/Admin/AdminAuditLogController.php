<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $baseQuery = AuditLog::query()->where('module', 'authentication');

        $auditLogs = (clone $baseQuery)
            ->with(['actor', 'subject'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query
                        ->where('description', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhere('user_type', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('action'), function ($query) use ($request) {
                $query->where('action', $request->action);
            })
            ->when($request->filled('user_type'), function ($query) use ($request) {
                $query->where('user_type', $request->user_type);
            })
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalLogs = (clone $baseQuery)->count();

        $successfulLogins = (clone $baseQuery)->where('action', 'login')->count();

        $failedLogins = (clone $baseQuery)->where('action', 'failed_login')->count();

        $registrations = (clone $baseQuery)->where('action', 'created')->count();

        return view('admin.audit-logs', compact('auditLogs', 'totalLogs', 'successfulLogins', 'failedLogins', 'registrations'));
    }
}
