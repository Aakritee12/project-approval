<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\AuditLog;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $stats = $this->buildStats(isAdmin: true);

        $recentProjects = Project::with(['user', 'files'])
            ->latest()
            ->take(10)
            ->get();

        $recentActivity = AuditLog::with(['user', 'project'])
            ->latest()
            ->take(8)
            ->get();

        $chartData = [
            'draft'    => Project::draft()->count(),
            'pending'  => Project::pending()->count(),
            'approved' => Project::approved()->count(),
            'rejected' => Project::rejected()->count(),
        ];

        return view('admin.dashboard', compact('stats', 'recentProjects', 'recentActivity', 'chartData'));
    }

    public function user(): View
    {
        $userId = Auth::id();
        $stats  = $this->buildStats(isAdmin: false, userId: $userId);

        $recentProjects = Project::with(['files'])
            ->forUser($userId)
            ->latest()
            ->take(10)
            ->get();

        $recentActivity = AuditLog::with(['project'])
            ->where('user_id', $userId)
            ->latest()
            ->take(8)
            ->get();

        $chartData = [
            'draft'    => Project::draft()->forUser($userId)->count(),
            'pending'  => Project::pending()->forUser($userId)->count(),
            'approved' => Project::approved()->forUser($userId)->count(),
            'rejected' => Project::rejected()->forUser($userId)->count(),
        ];

        return view('user.dashboard', compact('stats', 'recentProjects', 'recentActivity', 'chartData'));
    }

    public function stats(Request $request): JsonResponse
    {
        $user    = Auth::user();
        $isAdmin = $user->hasRole('admin');
        $stats   = $this->buildStats($isAdmin, $isAdmin ? null : $user->id);

        return response()->json(['data' => $stats]);
    }

    private function buildStats(bool $isAdmin, ?int $userId = null): array
    {
        $query = $isAdmin
            ? Project::query()
            : Project::forUser($userId);

        $total    = (clone $query)->count();
        $pending  = (clone $query)->pending()->count();
        $approved = (clone $query)->approved()->count();
        $rejected = (clone $query)->rejected()->count();

        $pct = fn (int $n) => $total > 0 ? round(($n / $total) * 100, 1) . '%' : '0%';

        return [
            'total'           => $total,
            'pending'         => $pending,
            'approved'        => $approved,
            'rejected'        => $rejected,
            'pending_pct'     => $pct($pending),
            'approved_pct'    => $pct($approved),
            'rejected_pct'    => $pct($rejected),
        ];
    }
}
