<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view'],
            ['name' => 'Manage Users', 'slug' => 'users.manage'],
            ['name' => 'View Users', 'slug' => 'users.view'],
            ['name' => 'Manage Roles', 'slug' => 'roles.manage'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage'],
            ['name' => 'Manage Services', 'slug' => 'services.manage'],
            ['name' => 'View Services', 'slug' => 'services.view'],
            ['name' => 'Manage Bookings', 'slug' => 'bookings.manage'],
            ['name' => 'View Bookings', 'slug' => 'bookings.view'],
            ['name' => 'Manage Payments', 'slug' => 'payments.manage'],
            ['name' => 'View Reports', 'slug' => 'reports.view'],
            ['name' => 'Manage Settings', 'slug' => 'settings.manage'],
            ['name' => 'Manage Translations', 'slug' => 'translations.manage'],
        ];

        foreach ($permissions as $permission) {
            $existing = $this->db->table('permissions')
                ->where('slug', $permission['slug'])
                ->get()->getRowArray();

            if (!$existing) {
                $this->db->table('permissions')->insert($permission);
            }
        }
    }
}