<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // Створюємо дозволи
        $createPost = Permission::findOrCreate('createPost');
        $updatePost = Permission::findOrCreate('updatePost');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost');
        $manageUsers = Permission::findOrCreate('manage-users');
        $manageBetaTesters = Permission::findOrCreate('manage-beta-testers');

        // Створюємо роль author (тільки блог)
        $author = Role::findOrCreate('author');
        $author->syncPermissions([$createPost, $updateOwnPost]);

        // Створюємо роль admin (всі права)
        $admin = Role::findOrCreate('admin');
        $admin->syncPermissions([
            $createPost,
            $updateOwnPost,
            $updatePost,
            $manageUsers,
            $manageBetaTesters
        ]);
    }
}
