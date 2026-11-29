<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Full system access.'],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Website administration.'],
            ['name' => 'Astrologer', 'slug' => 'astrologer', 'description' => 'Astrology services and consultations.'],
            ['name' => 'Customer', 'slug' => 'customer', 'description' => 'Registered website customer.'],
        ];

        foreach ($roles as $role) {
            $existing = $this->db->table('roles')
                ->where('slug', $role['slug'])
                ->get()->getRowArray();

            if (!$existing) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}