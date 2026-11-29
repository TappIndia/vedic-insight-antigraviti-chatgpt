<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = 'admin@vedicinsight.in';

        $role = $this->db->table('roles')
            ->where('name', 'Super Admin')
            ->get()->getRowArray();

        if (!$role) {
            throw new \RuntimeException('Super Admin role not found. Run RoleSeeder first.');
        }

        $existing = $this->db->table('users')
            ->where('email', $email)
            ->get()->getRowArray();

        if ($existing) {
            throw new \RuntimeException('Admin account already exists. Password was not changed.');
        }

        $password = bin2hex(random_bytes(12));

        $this->db->table('users')->insert([
            'role_id' => $role['id'],
            'name' => 'VedicInsight Administrator',
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'status' => 'active',
        ]);

        $userId = $this->db->insertID();

        $this->db->table('user_profiles')->insert([
            'user_id' => $userId,
            'preferred_language' => 'en',
        ]);

        $passwordFile = WRITEPATH . 'admin-initial-password.txt';

        file_put_contents(
            $passwordFile,
            "VedicInsight Admin Login\n" .
            "Email: {$email}\n" .
            "Password: {$password}\n" .
            "Change this password after login.\n"
        );

        @chmod($passwordFile, 0600);
    }
}