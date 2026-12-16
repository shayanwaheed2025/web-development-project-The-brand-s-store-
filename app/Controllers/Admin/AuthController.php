<?php

namespace App\Controllers\Admin;

use App\Models\AdminModel;

class AuthController extends BaseAdminController
{
    public function loginForm()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }

        return view('admin/login', [
            'brand'     => $this->brand,
            'pageTitle' => 'Admin Sign In — ' . $this->brand->name,
        ]);
    }

    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $adminModel = new AdminModel();
        $admin      = $adminModel->findActiveByEmail((string) $this->request->getPost('email'));

        if (! $admin || ! password_verify((string) $this->request->getPost('password'), $admin['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid administrator credentials.');
        }

        $adminModel->update($admin['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        $session = session();
        $session->regenerate();
        $session->set([
            'admin_logged_in' => true,
            'admin_id'        => (int) $admin['id'],
            'admin_name'      => $admin['name'],
            'admin_email'     => $admin['email'],
            'admin_role'      => $admin['role'],
        ]);

        $redirect = $session->get('admin_redirect_url') ?: '/admin';
        $session->remove('admin_redirect_url');

        return redirect()->to($redirect)->with('success', 'Signed in to Admin Console.');
    }

    public function logout()
    {
        session()->remove(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role', 'admin_redirect_url']);

        return redirect()->to('/admin/login')->with('success', 'You have signed out of the Admin Console.');
    }
}
