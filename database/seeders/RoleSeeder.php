<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // كل الصلاحيات في النظام
        $permissions = [
            // Roles & Permissions
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'assign permissions',

            // Articles
            'view articles',
            'create articles',
            'edit articles',
            'delete articles',
            'submit articles',
            'approve articles',
            'publish articles',

            // Interactions
            'comment articles',
            'rate articles',

            // Categories
            'view categories',
            'manage categories',

            // Users
            'view users',
            'manage users',

            // Trash
            'view trash',

            // Excel
            'download excel',
            'upload excel',

        ];

        // أنشئ الصلاحيات إذا لم تكن موجودة
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // أنشئ الأدوار
        $admin    = Role::firstOrCreate(['name' => 'admin']);
        $manager  = Role::firstOrCreate(['name' => 'manager']);
        $employee = Role::firstOrCreate(['name' => 'employee']);

        // Admin يحصل على كل الصلاحيات
        $admin->syncPermissions(Permission::all());

        // Manager: سنستخدم sync لتحديد مجموعة واضحة
        $manager->syncPermissions([
            'view articles',
            'create articles',
            'edit articles',
            'delete articles',
            'submit articles',
            'approve articles',
            'publish articles',
            'comment articles',
            'rate articles',
            'view categories',
            'manage categories',
            'view users',
            'view trash',
            'download excel',
            'upload excel',
        ]);

        // Employee: صلاحيات محدودة
        $employee->syncPermissions([
            'view articles',
            'create articles',
            'edit articles',
            'submit articles',
            'comment articles',
            'rate articles',
            'view categories',
            'upload excel',
        ]);
    }
}
