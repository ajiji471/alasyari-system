<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|min_length[3]|max_length[50]',
                'errors' => [
                    'required'   => 'Username wajib diisi.',
                    'min_length' => 'Username minimal 3 karakter.',
                    'max_length' => 'Username maksimal 50 karakter.',
                ],
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password wajib diisi.',
                ],
            ],
        ];

        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = model(UserModel::class)->findByUsername((string) $this->request->getPost('username'));

        if ($user === null
            || (int) $user['is_active'] !== 1
            || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('errors', ['login' => 'Username atau password salah.']);
        }

        session()->regenerate();
        session()->set([
            'user_id'        => (int) $user['id'],
            'username'       => $user['username'],
            'nama'           => $user['nama'] ?: $user['username'],
            'role'           => $user['role'],
            'is_super_admin' => (int) $user['is_super_admin'],
            'guru_id'        => $user['guru_id'] ? (int) $user['guru_id'] : null,
            'siswa_id'       => $user['siswa_id'] ? (int) $user['siswa_id'] : null,
            'wali_id'        => $user['wali_id'] ? (int) $user['wali_id'] : null,
        ]);

        model(UserModel::class)->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->remove(['user_id', 'username', 'nama', 'role']);
        session()->destroy();

        return redirect()->to('/login');
    }
}