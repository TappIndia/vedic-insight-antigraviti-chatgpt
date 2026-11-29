<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'View Dashboard',
            'Manage Users',
            'View Users',
            'Manage Roles',
            'Manage Permissions',
            'Manage Services',
            'View Services',
            'Manage Bookings',
            'View Bookings',
            'Manage Payments',
            'View Reports',
            'Manage Settings',
            'Manage Translations',
        ];

        foreach ($permissions as $name) {
            $existing = $this->db->table('permissions')
                ->where('name', $name)
                ->get()->getRowArray();

            if (!$existing) {
                $this->db->table('permissions')->insert([
                    'name' => $name,
                    'description' => $name,
                ]);
            }
        }
    }
}