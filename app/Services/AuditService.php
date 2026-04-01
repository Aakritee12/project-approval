<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Log an auditable action.
     */
    public function log(string $action, ?int $projectId, string $description): void
    {
        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'project_id' => $projectId,
            'description'=> $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log a project submission event.
     */
    public function logProjectSubmitted(int $projectId, string $title): void
    {
        $this->log(
            'project_submitted',
            $projectId,
            "Project \"{$title}\" submitted for approval (ID: {$projectId})"
        );
    }

    /**
     * Log a project approval event.
     */
    public function logProjectApproved(int $projectId, string $title): void
    {
        $this->log(
            'project_approved',
            $projectId,
            "Project \"{$title}\" approved (ID: {$projectId})"
        );
    }

    /**
     * Log a project rejection event.
     */
    public function logProjectRejected(int $projectId, string $title, string $reason): void
    {
        $this->log(
            'project_rejected',
            $projectId,
            "Project \"{$title}\" rejected. Reason: {$reason} (ID: {$projectId})"
        );
    }

    /**
     * Log a project deletion event.
     */
    public function logProjectDeleted(int $projectId, string $title): void
    {
        $this->log(
            'project_deleted',
            null,
            "Project \"{$title}\" deleted (ID: {$projectId})"
        );
    }

    /**
     * Log a project update event.
     */
    public function logProjectUpdated(int $projectId, string $title): void
    {
        $this->log(
            'project_updated',
            $projectId,
            "Project \"{$title}\" updated (ID: {$projectId})"
        );
    }

    /**
     * Log a user registration event.
     */
    public function logUserRegistered(int $userId, string $name): void
    {
        AuditLog::create([
            'user_id'     => $userId,
            'action'      => 'user_registered',
            'project_id'  => null,
            'description' => "New user registered: {$name} (ID: {$userId})",
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::userAgent(),
        ]);
    }
}
