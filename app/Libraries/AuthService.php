<?php

namespace App\Libraries;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class AuthService
{
    public function attemptLogin(string $email, string $password): bool
    {
        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $email)
            ->where('status', 'active')
            ->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        session()->regenerate(true);

        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'role_id' => $user['role_id'],
            'is_logged_in' => true,
        ]);

        $userModel->update($user['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public function logout(): void
    {
        session()->destroy();
    }

    public function isLoggedIn(): bool
    {
        return session()->get('is_logged_in') === true;
    }

    public function userId(): ?int
    {
        $id = session()->get('user_id');

        return $id ? (int) $id : null;
    }

    public function currentUser(): ?array
    {
        $id = $this->userId();

        if (!$id) {
            return null;
        }

        return (new UserModel())->find($id);
    }

    public function currentRole(): ?array
    {
        $roleId = session()->get('role_id');

        if (!$roleId) {
            return null;
        }

        return (new RoleModel())->find($roleId);
    }

    public function hasPermission(string $permissionName): bool
    {
        $roleId = session()->get('role_id');

        if (!$roleId || !$this->isLoggedIn()) {
            return false;
        }

        $permission = (new PermissionModel())
            ->where('name', $permissionName)
            ->first();

        if (!$permission) {
            return false;
        }

        return (new RolePermissionModel())
            ->where('role_id', $roleId)
            ->where('permission_id', $permission['id'])
            ->countAllResults() > 0;
    }
}