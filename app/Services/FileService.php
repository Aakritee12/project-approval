<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ProjectFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileService
{
    private const ALLOWED_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/png',
        'image/jpeg',
        'image/jpg',
        'application/zip',
        'application/x-zip-compressed',
        'application/octet-stream',
    ];

    /**
     * Upload a file and persist a ProjectFile record.
     */
    public function upload(UploadedFile $file, int $projectId, int $userId): ProjectFile
    {
        $extension  = $file->getClientOriginalExtension();
        $storedName = Str::uuid() . '.' . $extension;
        $directory  = "projects/{$projectId}";

        $path = $file->storeAs($directory, $storedName, 'private');

        return ProjectFile::create([
            'project_id'    => $projectId,
            'user_id'       => $userId,
            'original_name' => $file->getClientOriginalName(),
            'stored_name'   => $storedName,
            'file_path'     => $path,
            'file_size'     => $file->getSize(),
            'mime_type'     => $file->getMimeType() ?? $file->getClientMimeType(),
        ]);
    }

    /**
     * Delete a file from disk and remove the DB record.
     */
    public function delete(ProjectFile $file): void
    {
        if (Storage::disk('private')->exists($file->file_path)) {
            Storage::disk('private')->delete($file->file_path);
        }

        $file->delete();
    }

    /**
     * Server-side MIME type validation (not just extension).
     */
    public function validateFile(UploadedFile $file): bool
    {
        $mime = $file->getMimeType();

        return in_array($mime, self::ALLOWED_MIMES, true);
    }

    /**
     * Upload multiple files for a project.
     *
     * @param  UploadedFile[]  $files
     * @return ProjectFile[]
     */
    public function uploadMany(array $files, int $projectId, int $userId): array
    {
        $uploaded = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $uploaded[] = $this->upload($file, $projectId, $userId);
            }
        }

        return $uploaded;
    }

    /**
     * Delete all files belonging to a project.
     */
    public function deleteAllForProject(int $projectId): void
    {
        $files = ProjectFile::where('project_id', $projectId)->get();

        foreach ($files as $file) {
            $this->delete($file);
        }
    }
}
