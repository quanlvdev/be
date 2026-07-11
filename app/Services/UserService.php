<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService extends Service
{
    public function listVisibleFor(User $actor): Collection
    {
        $query = User::query()
            ->select(['id', 'name', 'email', 'role'])
            ->orderBy('name');

        if (! $actor->isAdmin()) {
            $query->whereKey($actor->id);
        }

        return $query->get();
    }
}
