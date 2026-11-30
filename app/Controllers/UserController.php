<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use CodeIgniter\Controller;

class UserController extends Controller
{
    protected UserModel $userModel;
    protected RoleModel $roleModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
    }

    private function hasPermission(string $permission): bool
    {
        return (new \App\Libraries\AuthService())
            ->hasPermission($permission);
    }

    public function index()
    {
        if (!$this->hasPermission('View Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view users.');
        }

        $search = trim((string) $this->request->getGet('q'));

        $builder = $this->userModel
            ->select('users.*, roles.name AS role_name')
            ->join('roles', 'roles.id = users.role_id', 'left');

        if ($search !== '') {
            $builder->groupStart()
                ->like('users.name', $search)
                ->orLike('users.email', $search)
                ->orLike('users.phone', $search)
                ->orLike('roles.name', $search)
                ->groupEnd();
        }

        $data = [
            'users' => $builder
                ->orderBy('users.id', 'DESC')
                ->paginate(10),
            'pager' => $this->userModel->pager,
            'search' => $search,
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        if (!$this->hasPermission('Manage Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to create users.');
        }

        return view('users/create', [
            'roles' => $this->roleModel->findAll(),
        ]);
    }

    public function store()
    {
        if (!$this->hasPermission('Manage Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to create users.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[150]',
            'email' => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone' => 'permit_empty|max_length[20]',
            'role_id' => 'required|is_natural_no_zero',
            'password' => 'required|min_length[8]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $roleId = (int) $this->request->getPost('role_id');

        if (!$this->roleModel->find($roleId)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Selected role does not exist.');
        }

        $userId = $this->userModel->insert([
            'name' => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'phone' => trim((string) $this->request->getPost('phone')),
            'role_id' => $roleId,
            'password' => password_hash(
                (string) $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'status' => $this->request->getPost('status'),
        ]);

        if ($userId) {
            (new \App\Models\UserProfileModel())->insert([
                'user_id' => $userId,
                'preferred_language' => 'en',
            ]);
        }

        return redirect()->to('/users')
            ->with('success', 'User created successfully.');
    }

    public function edit(int $id)
    {
        if (!$this->hasPermission('Manage Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to edit users.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')
                ->with('error', 'User not found.');
        }

        return view('users/edit', [
            'user' => $user,
            'roles' => $this->roleModel->findAll(),
        ]);
    }

    public function update(int $id)
    {
        if (!$this->hasPermission('Manage Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to update users.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')
                ->with('error', 'User not found.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[150]',
            'email' => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]",
            'phone' => 'permit_empty|max_length[20]',
            'role_id' => 'required|is_natural_no_zero',
            'status' => 'required|in_list[active,inactive]',
        ];

        $password = (string) $this->request->getPost('password');

        if ($password !== '') {
            $rules['password'] = 'min_length[8]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $roleId = (int) $this->request->getPost('role_id');

        if (!$this->roleModel->find($roleId)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Selected role does not exist.');
        }

        $updateData = [
            'name' => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'phone' => trim((string) $this->request->getPost('phone')),
            'role_id' => $roleId,
            'status' => $this->request->getPost('status'),
        ];

        if ($password !== '') {
            $updateData['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to('/users')
            ->with('success', 'User updated successfully.');
    }

    public function toggleStatus(int $id)
    {
        if (!$this->hasPermission('Manage Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to manage users.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')
                ->with('error', 'User not found.');
        }

        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/users')
                ->with('error', 'You cannot deactivate your own account.');
        }

        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';

        $this->userModel->update($id, [
            'status' => $newStatus,
        ]);

        return redirect()->to('/users')
            ->with('success', 'User status updated successfully.');
    }

    public function delete(int $id)
    {
        if (!$this->hasPermission('Manage Users')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to delete users.');
        }

        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/users')
                ->with('error', 'You cannot delete your own account.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')
                ->with('error', 'User not found.');
        }

        $archivedEmail = 'deleted_' . $id . '_' . time() . '@deleted.local';

        $this->userModel->update($id, [
            'deleted_email' => $user['email'],
            'email' => $archivedEmail,
        ]);

        $this->userModel->delete($id);

        return redirect()->to('/users')
            ->with('success', 'User deleted successfully.');
    }
}