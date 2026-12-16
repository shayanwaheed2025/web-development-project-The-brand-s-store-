<?php

namespace App\Controllers\Store;

use App\Models\CustomerModel;

class AuthController extends BaseStoreController
{
    public function loginForm()
    {
        if (session()->get('customer_logged_in')) {
            return redirect()->to('/account');
        }

        return $this->render('store/auth/login', [
            'pageTitle' => 'Customer Sign In — ' . $this->brand->name,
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

        $customer = (new CustomerModel())->findByEmail((string) $this->request->getPost('email'));
        if (! $customer || ! password_verify((string) $this->request->getPost('password'), $customer['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email address or password.');
        }

        if (! (int) $customer['is_active']) {
            return redirect()->back()->with('error', 'Your account has been suspended. Please contact customer support.');
        }

        $session          = session();
        $oldCartSessionId = $session->get('cart_session_id');

        $session->regenerate();
        $session->set([
            'customer_logged_in' => true,
            'customer_id'        => (int) $customer['id'],
            'customer_name'      => $customer['full_name'],
            'customer_email'     => $customer['email'],
        ]);

        if ($oldCartSessionId) {
            $session->set('cart_session_id', $oldCartSessionId);
            $this->cartService->mergeGuestCartToCustomer($oldCartSessionId, (int) $customer['id']);
        }

        $redirectUrl = $session->get('customer_redirect_url') ?: '/account';
        $session->remove('customer_redirect_url');

        return redirect()->to($redirectUrl)->with('success', 'Welcome back, ' . $customer['full_name'] . '.');
    }

    public function registerForm()
    {
        if (session()->get('customer_logged_in')) {
            return redirect()->to('/account');
        }

        return $this->render('store/auth/register', [
            'pageTitle' => 'Create Account — ' . $this->brand->name,
        ]);
    }

    public function register()
    {
        $rules = [
            'full_name'        => 'required|min_length[2]|max_length[120]',
            'email'            => 'required|valid_email|max_length[191]|is_unique[customers.email]',
            'phone'            => 'permit_empty|min_length[7]|max_length[30]',
            'password'         => 'required|min_length[8]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $customerModel = new CustomerModel();
        $email         = strtolower(trim((string) $this->request->getPost('email')));
        $fullName      = trim((string) $this->request->getPost('full_name'));

        $customerModel->insert([
            'full_name'     => $fullName,
            'email'         => $email,
            'phone'         => trim((string) $this->request->getPost('phone')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'is_active'     => 1,
        ]);
        $customerId = (int) $customerModel->getInsertID();

        $session          = session();
        $oldCartSessionId = $session->get('cart_session_id');

        $session->regenerate();
        $session->set([
            'customer_logged_in' => true,
            'customer_id'        => $customerId,
            'customer_name'      => $fullName,
            'customer_email'     => $email,
        ]);

        if ($oldCartSessionId) {
            $session->set('cart_session_id', $oldCartSessionId);
            $this->cartService->mergeGuestCartToCustomer($oldCartSessionId, $customerId);
        }

        return redirect()->to('/account')->with('success', 'Your account has been created. Welcome to ' . $this->brand->name . '!');
    }

    public function logout()
    {
        $session = session();
        $session->remove(['customer_logged_in', 'customer_id', 'customer_name', 'customer_email', 'customer_redirect_url']);

        return redirect()->to('/')->with('success', 'You have been signed out.');
    }
}
