<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use App\Services\FileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function __construct(
        private readonly FileService $fileService
    ) {}

    public function upload(Request $request, int $projectId): JsonResponse|RedirectResponse
    {
        $project = Project::findOrFail($projectId);
        $this->authorize('update', $project);

        $request->validate([
            'files'   => ['required', 'array', 'max:5'],
            'files.*' => ['required', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg,zip', 'max:10240'],
        ]);

        $uploaded = [];

        foreach ($request->file('files', []) as $file) {
            if (!$this->fileService->validateFile($file)) {
                continue;
            }
            $projectFile = $this->fileService->upload($file, $project->id, Auth::id());
            $uploaded[]  = [
                'id'           => $projectFile->id,
                'name'         => $projectFile->original_name,
                'size'         => $projectFile->formatted_size,
                'download_url' => $projectFile->download_url,
            ];
        }

        if ($request->expectsJson()) {
            return response()->json(['data' => $uploaded], 201);
        }

        return back()->with('success', count($uploaded) . ' file(s) uploaded successfully.');
    }

    public function download(int $fid): StreamedResponse
    {
        $file = ProjectFile::findOrFail($fid);

        $user = Auth::user();

        // Admin can download any file; user can only download their own project files
        if (!$user->hasRole('admin') && $file->project->user_id !== $user->id) {
            abort(403, 'You are not authorized to download this file.');
        }

        if (!Storage::disk('private')->exists($file->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('private')->download($file->file_path, $file->original_name);
    }

    public function destroy(int $projectId, int $fid): JsonResponse|RedirectResponse
    {
        $project = Project::findOrFail($projectId);
        $file    = ProjectFile::where('project_id', $project->id)->findOrFail($fid);

        $this->authorize('update', $project);

        $this->fileService->delete($file);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'File deleted successfully.']);
        }

        return back()->with('success', 'File removed.');
    }
}
