<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\AuthRepositoryInterface;

class AuthRepository implements AuthRepositoryInterface
{
    public function createUser(array $data): User
    {
        return User::create($data)->refresh();
    }

    public function updatePassword(User $user, string $password): void
    {
        $user->password = $password; 
        $user->save();
    }
}


   

