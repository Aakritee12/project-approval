<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        if ($user->can('projects.approve')) {
            return true;
        }

        return $project->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('projects.create');
    }

    public function update(User $user, Project $project): bool
    {
        if (!$user->can('projects.edit')) {
            return false;
        }

        return $project->user_id === $user->id && $project->isEditable();
    }

    public function delete(User $user, Project $project): bool
    {
        if ($user->can('projects.approve')) {
            return true;
        }

        return $project->user_id === $user->id && $project->isDraft();
    }

    public function approve(User $user, Project $project): bool
    {
        return $user->can('projects.approve') && $project->isPending();
    }

    public function reject(User $user, Project $project): bool
    {
        return $user->can('projects.reject') && $project->isPending();
    }
}
