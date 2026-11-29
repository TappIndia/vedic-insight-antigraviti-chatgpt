<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $assignments = [
            'Super Admin' => [
                'View Dashboard', 'Manage Users', 'View Users',
                'Manage Roles', 'Manage Permissions', 'Manage Services',
                'View Services', 'Manage Bookings', 'View Bookings',
                'Manage Payments', 'View Reports', 'Manage Settings',
                'Manage Translations',
            ],

            'Admin' => [
                'View Dashboard', 'Manage Users', 'View Users',
                'Manage Services', 'View Services', 'Manage Bookings',
                'View Bookings', 'Manage Payments', 'View Reports',
                'Manage Settings', 'Manage Translations',
            ],

            'Astrologer' => [
                'View Dashboard', 'View Services', 'View Bookings',
            ],

            'Customer' => [
                'View Services',
            ],
        ];

        foreach ($assignments as $roleName => $permissionNames) {
            $role = $this->db->table('roles')
                ->where('name', $roleName)
                ->get()->getRowArray();

            if (!$role) {
                continue;
            }

            foreach ($permissionNames as $permissionName) {
                $permission = $this->db->table('permissions')
                    ->where('name', $permissionName)
                    ->get()->getRowArray();

                if (!$permission) {
                    continue;
                }

                $existing = $this->db->table('role_permissions')
                    ->where('role_id', $role['id'])
                    ->where('permission_id', $permission['id'])
                    ->get()->getRowArray();

                if (!$existing) {
                    $this->db->table('role_permissions')->insert([
                        'role_id' => $role['id'],
                        'permission_id' => $permission['id'],
                    ]);
                }
            }
        }
    }
}