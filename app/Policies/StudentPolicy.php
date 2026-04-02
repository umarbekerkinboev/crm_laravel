<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    
    public function viewAny(User $user): bool
    {
        return $user !== null;
    }

    
    public function view(User $user, Student $student): bool
    {
        return $user->isAdmin() || $student->user_id === $user->id;
    }

    
    public function create(User $user): bool
    {
        return $user !== null;
    }

    
    public function update(User $user, Student $student): bool
    {
        return $this->view($user, $student);
    }

    
    public function delete(User $user, Student $student): bool
    {
        return $this->view($user, $student);
    }
}
