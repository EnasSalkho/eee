<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CommunityPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $createPosts = Permission::firstOrCreate(['name' => 'create forum posts']);
        $createComments = Permission::firstOrCreate(['name' => 'create forum comments']);

        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $trainer = Role::firstOrCreate(['name' => 'Trainer']);
        $volunteer = Role::firstOrCreate(['name' => 'Volunteer']);
        $student = Role::firstOrCreate(['name' => 'Student']);

        $admin->givePermissionTo([$createPosts, $createComments]);
        $trainer->givePermissionTo([$createPosts, $createComments]);
        $volunteer->givePermissionTo([$createPosts, $createComments]);

        $student->givePermissionTo($createComments);
    }
}
