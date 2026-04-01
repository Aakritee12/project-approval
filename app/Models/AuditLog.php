<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'project_id',
        'description',
        'ip_address',
        'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault(['name' => 'System']);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class)->withDefault(['title' => 'Deleted Project']);
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'project_submitted' => 'Project Submitted',
            'project_approved'  => 'Project Approved',
            'project_rejected'  => 'Project Rejected',
            'project_deleted'   => 'Project Deleted',
            'project_updated'   => 'Project Updated',
            'user_registered'   => 'User Registered',
            'user_login'        => 'User Login',
            default             => ucwords(str_replace('_', ' ', $this->action)),
        };
    }

    public function getActionTypeAttribute(): string
    {
        return match (true) {
            str_contains($this->action, 'approved') => 'approved',
            str_contains($this->action, 'rejected') => 'rejected',
            str_contains($this->action, 'submitted') => 'submitted',
            default => 'default',
        };
    }
}
