<?php

namespace App\Policies;

use App\Models\PrivateNote;
use App\Models\User;

class PrivateNotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PrivateNote $note): bool
    {
        return $note->author_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, PrivateNote $note): bool
    {
        return $note->author_id === $user->id;
    }

    public function delete(User $user, PrivateNote $note): bool
    {
        return $note->author_id === $user->id;
    }
}
