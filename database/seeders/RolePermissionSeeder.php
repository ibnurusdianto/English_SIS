<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionsByRole = [
            RoleName::Admin->value => [
                'view-admin-dashboard',
                'manage-users',
                'manage-levels',
                'manage-tutors',
                'manage-guardians',
                'manage-students',
                'manage-classes',
                'manage-enrollments',
                'manage-schedules',
                'manage-sessions',
                'view-attendance-recap',
                'manage-grades',
                'manage-courses',
                'view-learning-reports',
                'manage-library',
                'view-library-catalog',
                'view-reports',
                'manage-backups',
                'manage-settings',
                'manage-billing',
                'manage-announcements',
            ],
            RoleName::Tutor->value => [
                'view-tutor-dashboard',
                'view-tutor-classes',
                'view-tutor-schedules',
                'manage-sessions',
                'view-attendance-recap',
                'manage-grades',
                'manage-courses',
                'view-learning-reports',
                'view-library-catalog',
            ],
            RoleName::Siswa->value => [
                'view-siswa-dashboard',
                'view-siswa-classes',
                'view-siswa-rekap',
                'view-siswa-learning',
                'view-library-catalog',
            ],
            RoleName::OrangTua->value => [
                'view-orangtua-dashboard',
                'view-orangtua-children',
            ],
        ];

        $allPermissions = collect($permissionsByRole)->flatten()->unique();
        foreach ($allPermissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        foreach ($permissionsByRole as $roleName => $permissions) {
            $role = Role::query()->firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
