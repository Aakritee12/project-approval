<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\AuditLogResource;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = AuditLog::with(['user', 'project'])->latest();

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($user = $request->input('user')) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$user}%"));
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($request->expectsJson()) {
            $logs = $query->paginate(20)->withQueryString();
            return response()->json(['data' => AuditLogResource::collection($logs)]);
        }

        $logs    = $query->paginate(20)->withQueryString();
        $actions = AuditLog::distinct()->pluck('action')->sort()->values();

        return view('admin.audit.index', compact('logs', 'actions'));
    }

    public function export(Request $request): Response
    {
        $query = AuditLog::with(['user', 'project'])->latest();

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->get();

        $csv = "ID,User,Action,Project,Description,IP Address,Date\n";

        foreach ($logs as $log) {
            $csv .= implode(',', [
                $log->id,
                '"' . ($log->user?->name ?? 'System') . '"',
                '"' . $log->action . '"',
                '"' . ($log->project?->title ?? 'N/A') . '"',
                '"' . str_replace('"', '""', $log->description) . '"',
                '"' . ($log->ip_address ?? '') . '"',
                '"' . $log->created_at->format('Y-m-d H:i:s') . '"',
            ]) . "\n";
        }

        $filename = 'audit-logs-' . now()->format('Y-m-d') . '.csv';

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
