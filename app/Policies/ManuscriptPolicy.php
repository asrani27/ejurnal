<?php

namespace App\Policies;

use App\Models\Manuscript;
use App\Models\User;

class ManuscriptPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Manuscript $manuscript): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAuthor() && $manuscript->author_id === $user->id) {
            return true;
        }

        if ($user->isEditor() && $manuscript->editor_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAuthor() || $user->isAdmin();
    }

    public function update(User $user, Manuscript $manuscript): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAuthor() && $manuscript->author_id === $user->id) {
            return in_array($manuscript->status, ['draft', 'revision_required']);
        }

        return false;
    }

    public function delete(User $user, Manuscript $manuscript): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAuthor() && $manuscript->author_id === $user->id) {
            return $manuscript->status === 'draft';
        }

        return false;
    }

    public function submit(User $user, Manuscript $manuscript): bool
    {
        return $user->isAuthor() && $manuscript->author_id === $user->id && $manuscript->status === 'draft';
    }

    public function submitRevision(User $user, Manuscript $manuscript): bool
    {
        return $user->isAuthor() && $manuscript->author_id === $user->id && $manuscript->status === 'revision_required';
    }

    public function review(User $user, Manuscript $manuscript): bool
    {
        return ($user->isEditor() || $user->isReviewer()) && $manuscript->status === 'under_review';
    }

    public function approve(User $user, Manuscript $manuscript): bool
    {
        return $user->isEditor() && $manuscript->status === 'under_review';
    }

    public function publish(User $user, Manuscript $manuscript): bool
    {
        return $user->isEditor() && $manuscript->status === 'approved';
    }
}
