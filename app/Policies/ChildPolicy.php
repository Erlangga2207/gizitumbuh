<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\User;

/** Hanya pemilik yang boleh melihat, mengubah, atau menghapus data anak (dan pengukurannya). */
class ChildPolicy
{
    public function view(User $user, Child $child): bool
    {
        return $user->id === $child->user_id;
    }

    public function update(User $user, Child $child): bool
    {
        return $user->id === $child->user_id;
    }

    public function delete(User $user, Child $child): bool
    {
        return $user->id === $child->user_id;
    }
}
