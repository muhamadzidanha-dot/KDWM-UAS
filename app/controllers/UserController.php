<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/UserModel.php';

/**
 * UserController — Manajemen User
 * Role: admin only
 * Kompatibel: PHP 7.3+
 */
class UserController extends BaseController
{
    /** @var UserModel */
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    /** GET /users */
    public function index()
    {
        $this->requireRole('admin');
        $users = $this->model->all('name');
        $this->render('users/index', [
            'pageTitle' => 'Manajemen User',
            'users'     => $users,
        ]);
    }

    /** GET /users/create */
    public function create()
    {
        $this->requireRole('admin');
        $this->render('users/create', ['pageTitle' => 'Tambah User']);
    }

    /** POST /users/store */
    public function store()
    {
        $this->requireRole('admin');

        $name         = $this->post('name', '');
        $email        = $this->post('email', '');
        $password     = $this->post('password', '');
        $role         = $this->post('role', '');
        $allowedRoles = ['admin', 'sales', 'manager'];

        if (empty($name) || empty($email) || empty($password) || !in_array($role, $allowedRoles)) {
            $this->setFlash('error', 'Semua field wajib diisi dengan benar.');
            $this->redirect('users/create');
            return;
        }

        if ($this->model->findByEmail($email)) {
            $this->setFlash('error', "Email '{$email}' sudah digunakan.");
            $this->redirect('users/create');
            return;
        }

        $this->model->create($name, $email, $password, $role);
        $this->setFlash('success', "User '{$name}' berhasil ditambahkan.");
        $this->redirect('users');
    }

    /** GET /users/edit?id= */
    public function edit()
    {
        $this->requireRole('admin');
        $id   = (int)$this->get('id', 0);
        $user = $this->model->find($id);

        if (!$user) {
            $this->setFlash('error', 'User tidak ditemukan.');
            $this->redirect('users');
            return;
        }

        $this->render('users/edit', [
            'pageTitle' => 'Edit User',
            'editUser'  => $user,
        ]);
    }

    /** POST /users/update */
    public function update()
    {
        $this->requireRole('admin');

        $id           = (int)$this->post('id', 0);
        $name         = $this->post('name', '');
        $email        = $this->post('email', '');
        $password     = $this->post('password', '');
        $role         = $this->post('role', '');
        $allowedRoles = ['admin', 'sales', 'manager'];

        if (empty($name) || empty($email) || !in_array($role, $allowedRoles)) {
            $this->setFlash('error', 'Semua field wajib diisi dengan benar.');
            $this->redirect('users/edit&id=' . $id);
            return;
        }

        $this->model->updateUser($id, $name, $email, $role, $password);
        $this->setFlash('success', "User '{$name}' berhasil diperbarui.");
        $this->redirect('users');
    }

    /** GET /users/delete?id= */
    public function delete()
    {
        $this->requireRole('admin');

        $id          = (int)$this->get('id', 0);
        $currentUser = $this->currentUser();

        if ($id === (int)$currentUser['id']) {
            $this->setFlash('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
            $this->redirect('users');
            return;
        }

        $user = $this->model->find($id);
        if (!$user) {
            $this->setFlash('error', 'User tidak ditemukan.');
            $this->redirect('users');
            return;
        }

        $this->model->deleteById($id);
        $this->setFlash('success', "User '{$user['name']}' berhasil dihapus.");
        $this->redirect('users');
    }
}
