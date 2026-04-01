<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\BulkActionRequest;
use App\Http\Requests\RejectProjectRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectCollection;
use App\Http\Resources\ProjectResource;
use App\Mail\NewSubmissionAdminMail;
use App\Mail\ProjectApprovedMail;
use App\Mail\ProjectRejectedMail;
use App\Mail\ProjectSubmittedMail;
use App\Models\Approval;
use App\Models\Project;
use App\Models\User;
use App\Services\AuditService;
use App\Services\FileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly FileService  $fileService,
        private readonly AuditService $auditService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $user    = Auth::user();
        $isAdmin = $user->hasRole('admin');

        $query = Project::with(['user', 'files'])->latest('updated_at');

        if (!$isAdmin) {
            $query->forUser($user->id);
        }

        // Filters
        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($isAdmin && $submitter = $request->input('submitter')) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$submitter}%"));
        }

        // Sorting
        $sortCol = $request->input('sort', 'updated_at');
        $sortDir = $request->input('dir', 'desc');
        $allowed = ['title', 'created_at', 'updated_at', 'status'];
        if (in_array($sortCol, $allowed, true)) {
            $query->orderBy($sortCol, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        // API response
        if ($request->expectsJson()) {
            $projects = $query->paginate(15)->withQueryString();
            return response()->json(new ProjectCollection($projects));
        }

        $projects = $query->paginate(15)->withQueryString();
        $view     = $isAdmin ? 'admin.projects.index' : 'user.projects.index';

        return view($view, compact('projects', 'isAdmin'));
    }

    public function create(): View
    {
        $this->authorize('create', Project::class);
        return view('user.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->authorize('create', Project::class);

        $action = $request->input('action');

        $project = Project::create([
            'user_id'      => Auth::id(),
            'title'        => $request->input('title'),
            'description'  => $request->input('description'),
            'status'       => $action,
            'submitted_at' => $action === 'pending' ? now() : null,
        ]);

        // Handle file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($this->fileService->validateFile($file)) {
                    $this->fileService->upload($file, $project->id, Auth::id());
                }
            }
        }

        if ($action === 'pending') {
            $this->auditService->logProjectSubmitted($project->id, $project->title);
            Mail::queue(new ProjectSubmittedMail($project->load('user')));

            // Notify all admins
            User::role('admin')->get()->each(
                fn (User $admin) => Mail::queue(new NewSubmissionAdminMail($project->load('user')))
            );

            return redirect()->route('user.projects.index')
                ->with('success', '✓ Project submitted successfully. You will be notified once reviewed.');
        }

        return redirect()->route('user.projects.index')
            ->with('success', '✓ Project saved as draft.');
    }

    public function show(int $id): View|JsonResponse
    {
        $project = Project::with(['user', 'files', 'approvals.admin', 'approvedBy', 'auditLogs.user'])->findOrFail($id);

        $this->authorize('view', $project);

        $user    = Auth::user();
        $isAdmin = $user->hasRole('admin');

        if (request()->expectsJson()) {
            return response()->json(new ProjectResource($project));
        }

        $view = $isAdmin ? 'admin.projects.show' : 'user.projects.show';
        return view($view, compact('project', 'isAdmin'));
    }

    public function edit(int $id): View
    {
        $project = Project::with('files')->findOrFail($id);
        $this->authorize('update', $project);

        return view('user.projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, int $id): RedirectResponse
    {
        $project = Project::findOrFail($id);
        $this->authorize('update', $project);

        $action = $request->input('action');

        $project->update([
            'title'        => $request->input('title', $project->title),
            'description'  => $request->input('description', $project->description),
            'status'       => $action,
            'submitted_at' => $action === 'pending' && !$project->submitted_at ? now() : $project->submitted_at,
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($this->fileService->validateFile($file)) {
                    $this->fileService->upload($file, $project->id, Auth::id());
                }
            }
        }

        $this->auditService->logProjectUpdated($project->id, $project->title);

        if ($action === 'pending') {
            Mail::queue(new ProjectSubmittedMail($project->load('user')));

            User::role('admin')->get()->each(
                fn (User $admin) => Mail::queue(new NewSubmissionAdminMail($project->load('user')))
            );

            return redirect()->route('user.projects.index')
                ->with('success', '✓ Project submitted for approval.');
        }

        return redirect()->route('user.projects.index')
            ->with('success', '✓ Project updated successfully.');
    }

    public function destroy(int $id): RedirectResponse|JsonResponse
    {
        $project = Project::findOrFail($id);
        $this->authorize('delete', $project);

        $title = $project->title;

        $this->fileService->deleteAllForProject($project->id);
        $this->auditService->logProjectDeleted($project->id, $title);
        $project->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Project deleted successfully.']);
        }

        $user = Auth::user();
        $route = $user->hasRole('admin') ? 'admin.projects.index' : 'user.projects.index';

        return redirect()->route($route)
            ->with('success', "✓ Project \"{$title}\" has been deleted.");
    }

    public function approve(int $id): RedirectResponse|JsonResponse
    {
        $project = Project::findOrFail($id);
        $this->authorize('approve', $project);

        DB::select('CALL sp_approve_project(?, ?, @p_status)', [$project->id, Auth::id()]);
        $result = DB::select('SELECT @p_status AS status');

        if (($result[0]->status ?? '') !== 'success') {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Approval failed. Please try again.'], 500);
            }
            return back()->with('error', 'Approval failed. Please try again.');
        }

        $project->refresh()->load('user', 'approvedBy');

        Mail::queue(new ProjectApprovedMail($project));

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Project approved successfully.',
                'data'    => new ProjectResource($project),
            ]);
        }

        return back()->with('success', "✓ Project \"{$project->title}\" has been approved.");
    }

    public function reject(RejectProjectRequest $request, int $id): RedirectResponse|JsonResponse
    {
        $project = Project::findOrFail($id);
        $this->authorize('reject', $project);

        $reason = $request->input('reason');

        $project->update([
            'status'           => 'rejected',
            'rejection_reason' => $reason,
        ]);

        Approval::create([
            'project_id' => $project->id,
            'admin_id'   => Auth::id(),
            'action'     => 'rejected',
            'reason'     => $reason,
        ]);

        $this->auditService->logProjectRejected($project->id, $project->title, $reason);

        $project->load('user');
        Mail::queue(new ProjectRejectedMail($project));

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Project rejected.',
                'data'    => new ProjectResource($project),
            ]);
        }

        return back()->with('success', "Project \"{$project->title}\" has been rejected.");
    }

    public function bulkAction(BulkActionRequest $request): RedirectResponse|JsonResponse
    {
        $this->authorize('projects.bulk-action', Project::class);

        $ids    = $request->input('ids');
        $action = $request->input('action');
        $reason = $request->input('reason');

        $processed = 0;
        $failed    = 0;

        foreach ($ids as $id) {
            $project = Project::find($id);
            if (!$project) { $failed++; continue; }

            try {
                match ($action) {
                    'approve' => $this->performBulkApprove($project),
                    'reject'  => $this->performBulkReject($project, $reason),
                    'delete'  => $this->performBulkDelete($project),
                };
                $processed++;
            } catch (\Throwable) {
                $failed++;
            }
        }

        $message = "✓ Bulk action complete: {$processed} processed" . ($failed > 0 ? ", {$failed} failed." : '.');

        if (request()->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('admin.projects.index')->with('success', $message);
    }

    private function performBulkApprove(Project $project): void
    {
        if (!$project->isPending()) return;

        DB::select('CALL sp_approve_project(?, ?, @p_status)', [$project->id, Auth::id()]);
        $result = DB::select('SELECT @p_status AS status');

        if (($result[0]->status ?? '') === 'success') {
            $project->refresh()->load('user');
            Mail::queue(new ProjectApprovedMail($project));
        }
    }

    private function performBulkReject(Project $project, ?string $reason): void
    {
        if (!$project->isPending()) return;

        $project->update(['status' => 'rejected', 'rejection_reason' => $reason]);

        Approval::create([
            'project_id' => $project->id,
            'admin_id'   => Auth::id(),
            'action'     => 'rejected',
            'reason'     => $reason,
        ]);

        $this->auditService->logProjectRejected($project->id, $project->title, $reason ?? '');
        $project->load('user');
        Mail::queue(new ProjectRejectedMail($project));
    }

    private function performBulkDelete(Project $project): void
    {
        $title = $project->title;
        $this->fileService->deleteAllForProject($project->id);
        $this->auditService->logProjectDeleted($project->id, $title);
        $project->delete();
    }
}
