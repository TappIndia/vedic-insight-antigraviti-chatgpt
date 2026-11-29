<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $allPermissions = $this->db->table('permissions')
            ->select('id')
            ->get()->getResultArray();

        $permissionMap = [];

        foreach ($allPermissions as $permission) {
            $permissionMap[] = (int) $permission['id'];
        }

        $rolePermissions = [
            'super-admin' => $permissionMap,

            'admin' => [
                'dashboard.view',
                'users.manage',
                'users.view',
                'services.manage',
                'services.view',
                'bookings.manage',
                'bookings.view',
                'payments.manage',
                'reports.view',
                'settings.manage',
                'translations.manage',
            ],

            'astrologer' => [
                'dashboard.view',
                'bookings.view',
                'services.view',
            ],

            'customer' => [
                'services.view',
            ],
        ];

        foreach ($rolePermissions as $roleSlug => $permissions) {
            $role = $this->db->table('roles')
                ->where('slug', $roleSlug)
                ->get()->getRowArray();

            if (!$role) {
                continue;
            }

            if ($roleSlug === 'super-admin') {
                $permissionIds = $permissions;
            } else {
                $permissionIds = [];

                foreach ($permissions as $slug) {
                    $permission = $this->db->table('permissions')
                        ->where('slug', $slug)
                        ->get()->getRowArray();

                    if ($permission) {
                        $permissionIds[] = (int) $permission['id'];
                    }
                }
            }

            foreach ($permissionIds as $permissionId) {
                $exists = $this->db->table('role_permissions')
                    ->where('role_id', $role['id'])
                    ->where('permission_id', $permissionId)
                    ->get()->getRowArray();

                if (!$exists) {
                    $this->db->table('role_permissions')->insert([
                        'role_id' => $role['id'],
                        'permission_id' => $permissionId,
                    ]);
                }
            }
        }
    }
}