<?php

namespace App\Policies;

use App\Models\AssessmentSubmission;
use App\Models\User;

class AssessmentSubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'puskesmas_admin'], true);
    }

    public function view(User $user, AssessmentSubmission $submission): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->puskesmas_id !== null && $user->puskesmas_id === $submission->puskesmas_id;
    }
}
