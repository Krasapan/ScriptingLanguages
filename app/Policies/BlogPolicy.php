<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\User;

class BlogPolicy
{
    public function create(User $user): bool
    {
        return $user->can('createPost');
    }

    public function update(User $user, Blog $blog): bool
    {
        // Адміністратор (має updatePost) може редагувати будь-що
        if ($user->can('updatePost')) {
            return true;
        }
        // Автор (має updateOwnPost) може редагувати лише своє
        return $user->can('updateOwnPost') && $blog->user_id === $user->id;
    }

    public function delete(User $user, Blog $blog): bool
    {
        return $user->hasRole('admin');
    }
}
