<?php

namespace App\Modules\User\Services;

use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{

    // ─── List Users ─────────────────────────────────────────

    public function getAll(array $filters = []): LengthAwarePaginator
    {
    try {
        return User::query()
            ->when(isset($filters['role']),
                fn($q) => $q->role($filters['role'])
            )
            ->when(isset($filters['status']),
                fn($q) => $q->where('status', $filters['status'])
            )
            ->when(isset($filters['city']),
                fn($q) => $q->where('city', $filters['city'])
            )
            ->when(isset($filters['gender']),
                fn($q) => $q->where('gender', $filters['gender'])
            )
            ->when(isset($filters['search']),
                fn($q) => $q->where(function ($q) use ($filters) {
                    $q->where('username', 'like', "%{$filters['search']}%")
                      ->orWhere('email', 'like', "%{$filters['search']}%")
                      ->orWhere('phone', 'like', "%{$filters['search']}%");
                })
            )
            ->with(['roles', 'studentProfile', 'volunteerProfile'])
            ->latest()
            ->paginate(15);
    }
     catch (QueryException $e) {
        throw new \RuntimeException('Failed to fetch users: ' . $e->getMessage());
    }
    }


    // ─── Get Single User ────────────────────────────────────

    public function getById(string $id): User
{
    try {
        return User::with([
            'roles',
            'studentProfile',
            'volunteerProfile'
        ])->findOrFail($id);
    } catch (ModelNotFoundException $e) {
        throw $e;
    } catch (QueryException $e) {
        throw new \RuntimeException('Database error while fetching user: ' . $e->getMessage());
    }
}


    // ─── Create User ────────────────────────────────────────

    public function create(array $data): User
{
    try {
        return DB::transaction(function () use ($data) {

            if (isset($data['profile_image'])) {
                try {
                    $data['profile_image'] = $data['profile_image']
                        ->store('avatars', 'public');
                } catch (\Exception $e) {
                    throw new \RuntimeException('Failed to upload profile image: ' . $e->getMessage());
                }
            }

            try {
                $user = User::create([
                    'username'          => $data['username'],
                    'email'             => $data['email'],
                    'password'          => Hash::make($data['password']),
                    'phone'             => $data['phone'] ?? null,
                    'gender'            => $data['gender'] ?? null,
                    'birth_date'        => $data['birth_date'] ?? null,
                    'city'              => $data['city'] ?? null,
                    'bio'               => $data['bio'] ?? null,
                    'profile_image'     => $data['profile_image'] ?? null,
                    'membership_title'  => $data['membership_title'] ?? null,
                    'registration_date' => now(),
                ]);
            } catch (QueryException $e) {
                throw new \RuntimeException('Failed to create user record: ' . $e->getMessage());
            }

            try {
                $user->assignRole($data['role'] ?? 'user');
            } catch (\Exception $e) {
                throw new \RuntimeException('Failed to assign role: ' . $e->getMessage());
            }

            try {
                return $user->load('roles');
            } catch (\Exception $e) {
                throw new \RuntimeException('Failed to load user relations: ' . $e->getMessage());
            }
        });
    } catch (\RuntimeException $e) {
        throw $e;
    } catch (\Exception $e) {
        throw new \RuntimeException('Transaction failed during user creation: ' . $e->getMessage());
    }
}


    // ─── Update User ────────────────────────────────────────

   public function update(User $user, array $data): User
{
    try {
        return DB::transaction(function () use ($user, $data) {

            if (isset($data['profile_image'])) {
                try {
                    $data['profile_image'] = $data['profile_image']
                        ->store('avatars', 'public');
                } catch (\Exception $e) {
                    throw new \RuntimeException('Failed to upload profile image: ' . $e->getMessage());
                }
            }

            try {
                $user->update([
                    'username'         => array_key_exists('username', $data)         ? $data['username']             : $user->username,
                    'email'            => array_key_exists('email', $data)            ? $data['email']                : $user->email,
                    'password'         => array_key_exists('password', $data)         ? Hash::make($data['password']) : $user->password,
                    'phone'            => array_key_exists('phone', $data)            ? $data['phone']                : $user->phone,
                    'gender'           => array_key_exists('gender', $data)           ? $data['gender']               : $user->gender,
                    'birth_date'       => array_key_exists('birth_date', $data)       ? $data['birth_date']           : $user->birth_date,
                    'city'             => array_key_exists('city', $data)             ? $data['city']                 : $user->city,
                    'bio'              => array_key_exists('bio', $data)              ? $data['bio']                  : $user->bio,
                    'membership_title' => array_key_exists('membership_title', $data) ? $data['membership_title']     : $user->membership_title,
                    'profile_image'    => array_key_exists('profile_image', $data)    ? $data['profile_image']        : $user->profile_image,
                ]);
            } catch (QueryException $e) {
                throw new \RuntimeException('Failed to update user record: ' . $e->getMessage());
            }

            try {
                return $user->fresh()->load('roles');
            } catch (\Exception $e) {
                throw new \RuntimeException('Failed to reload user after update: ' . $e->getMessage());
            }
        });
    } catch (\RuntimeException $e) {
        throw $e;
    } catch (\Exception $e) {
        throw new \RuntimeException('Transaction failed during user update: ' . $e->getMessage());
    }
}


    // ─── Delete User ────────────────────────────────────────

    public function delete(User $user): void
    {

            DB::transaction(function () use ($user) {
                $user->delete();
            });

    }


    // ─── Assign Role ────────────────────────────────────────

    public function assignRole(User $user, string $role, ?string $membershipTitle = null): User
    {


            return DB::transaction(function () use ($user, $role, $membershipTitle) {

                $user->syncRoles([$role]);

                $needsTitle = in_array($role, ['supervisor', 'trainer']);

                $user->update([
                    'membership_title' => $needsTitle
                        ? $membershipTitle
                        : null
                ]);

                return $user->fresh()->load('roles');

            });


    }


    // ─── Toggle Status ──────────────────────────────────────

    public function toggleStatus(User $user): User
    {

            return DB::transaction(function () use ($user) {

                $newStatus = $user->isActive()
                    ? User::STATUS_FROZEN
                    : User::STATUS_ACTIVE;

                $user->update([
                    'status' => $newStatus
                ]);

                return $user->fresh();

            });

    }
}