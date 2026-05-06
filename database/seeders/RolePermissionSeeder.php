<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [

            'student' => [
                'view_course',
                'enroll_course',
                'submit_test',
                'create_post',
                'reply_post',
            ],

            'coach' => [
                'create_course',
                'update_course',
                'delete_course',
                'create_test',
                'grade_test',
                'create_post',
                'reply_post',
            ],

            'supervisor' => [
                'publish_course',
                'moderate_forum',
                'view_course',
            ],

            'manager' => [
                'manage_users',
                'manage_roles',
                'manage_platform',
            ],
        ];

        foreach ($roles as $roleName => $permissions) {

            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web'
            ]);

            foreach ($permissions as $permissionName) {

                $permission = Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web'
                ]);

                if (!$role->hasPermissionTo($permission)) {
                    $role->givePermissionTo($permission);
                }
            }
        }
    }
}
