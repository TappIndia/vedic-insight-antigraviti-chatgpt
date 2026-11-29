<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'Super Admin', 'description' => 'Full system access.'],
            ['name' => 'Admin', 'description' => 'Website administration.'],
            ['name' => 'Astrologer', 'description' => 'Astrology consultations.'],
            ['name' => 'Customer', 'description' => 'Registered website customer.'],
        ];

        foreach ($roles as $role) {
            $existing = $this->db->table('roles')
                ->where('name', $role['name'])
                ->get()->getRowArray();

            if (!$existing) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}