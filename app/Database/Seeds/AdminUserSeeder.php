<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $role = $this->db->table('roles')
            ->where('slug', 'super-admin')
            ->get()->getRowArray();

        if (!$role) {
            throw new \RuntimeException('Super Admin role not found. Run RoleSeeder first.');
        }

        $email = 'admin@vedicinsight.in';

        $existing = $this->db->table('users')
            ->where('email', $email)
            ->get()->getRowArray();

        if ($existing) {
            return;
        }

        $password = bin2hex(random_bytes(12));

        $this->db->table('users')->insert([
            'role_id' => $role['id'],
            'name' => 'VedicInsight Administrator',
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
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
            "VedicInsight Initial Admin Login\n" .
            "Email: " . $email . "\n" .
            "Password: " . $password . "\n" .
            "Change this password immediately after login.\n"
        );

        @chmod($passwordFile, 0600);
    }
}