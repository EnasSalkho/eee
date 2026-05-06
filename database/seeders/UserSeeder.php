<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Core\Enums\RoleEnum;


class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Student
        $student = User::firstOrCreate(
            ['email' => 'student@test.com'],
            [
                'name' => 'student',
                'password' => Hash::make('password'),
            ]
        );
        $student->assignRole(RoleEnum::STUDENT->value);

        // Coach
        $coach = User::firstOrCreate(
            ['email' => 'coach@test.com'],
            [
                'name' => 'coach',
                'password' => Hash::make('password'),
            ]
        );
        $coach->assignRole(RoleEnum::COACH->value);

        // Supervisor
        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@test.com'],
            [
                'name' => 'supervisor',
                'password' => Hash::make('password'),
            ]
        );
        $supervisor->assignRole(RoleEnum::SUPERVISOR->value);

        // Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@test.com'],
            [
                'name' => 'manager',
                'password' => Hash::make('password'),
            ]
        );
        $manager->assignRole(RoleEnum::MANAGER->value);
  }
}
