<?php

namespace App\Controllers\Store;

use App\Models\ComplaintModel;
use App\Models\CustomerAddressModel;
use App\Models\CustomerModel;
use App\Models\OrderModel;

class AccountController extends BaseStoreController
{
    public function index(): string
    {
        $cid      = (int) session()->get('customer_id');
        $customer = (new CustomerModel())->find($cid);
        $orders   = (new OrderModel())->getCustomerOrders($cid);
        $addrs    = (new CustomerAddressModel())->forCustomer($cid);
        $tickets  = (new ComplaintModel())->where('customer_id', $cid)->orderBy('created_at', 'DESC')->findAll();

        return $this->render('store/account/dashboard', [
            'pageTitle'  => 'My Account — ' . $this->brand->name,
            'customer'   => $customer,
            'orders'     => $orders,
            'addresses'  => $addrs,
            'complaints' => $tickets,
        ]);
    }

    public function updateProfile()
    {
        $cid   = (int) session()->get('customer_id');
        $rules = [
            'full_name' => 'required|min_length[2]|max_length[120]',
            'phone'     => 'permit_empty|min_length[7]|max_length[30]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $fullName = trim((string) $this->request->getPost('full_name'));
        (new CustomerModel())->update($cid, [
            'full_name' => $fullName,
            'phone'     => trim((string) $this->request->getPost('phone')) ?: null,
        ]);
        session()->set('customer_name', $fullName);

        return redirect()->to('/account')->with('success', 'Profile details updated.');
    }

    public function changePassword()
    {
        $cid   = (int) session()->get('customer_id');
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]|max_length[100]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model    = new CustomerModel();
        $customer = $model->find($cid);

        if (! password_verify((string) $this->request->getPost('current_password'), $customer['password_hash'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $model->update($cid, [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_BCRYPT),
        ]);

        return redirect()->to('/account')->with('success', 'Password changed successfully.');
    }

    public function addAddress()
    {
        $cid   = (int) session()->get('customer_id');
        $rules = [
            'label'          => 'required|max_length[60]',
            'recipient_name' => 'required|max_length[120]',
            'phone'          => 'required|max_length[30]',
            'address_line'   => 'required|max_length[255]',
            'city'           => 'required|max_length[100]',
            'postal_code'    => 'required|max_length[30]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model     = new CustomerAddressModel();
        $isDefault = $this->request->getPost('is_default') ? 1 : 0;

        if ($isDefault) {
            $model->where('customer_id', $cid)->set(['is_default' => 0])->update();
        }

        $model->insert([
            'customer_id'    => $cid,
            'label'          => trim((string) $this->request->getPost('label')),
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'address_line'   => trim((string) $this->request->getPost('address_line')),
            'city'           => trim((string) $this->request->getPost('city')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'is_default'     => $isDefault,
        ]);

        return redirect()->to('/account#addresses')->with('success', 'Delivery address saved.');
    }

    public function deleteAddress(int $id)
    {
        $cid = (int) session()->get('customer_id');
        (new CustomerAddressModel())->where('id', $id)->where('customer_id', $cid)->delete();

        return redirect()->to('/account#addresses')->with('success', 'Delivery address removed.');
    }

    public function orderDetail(string $orderNumber)
    {
        $cid        = (int) session()->get('customer_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('order_number', $orderNumber)->where('customer_id', $cid)->first();

        if (! $order) {
            return redirect()->to('/account')->with('error', 'Order not found.');
        }

        return $this->render('store/account/order_detail', [
            'pageTitle' => 'Order #' . $order['order_number'] . ' — ' . $this->brand->name,
            'order'     => $orderModel->findWithDetails((int) $order['id']),
        ]);
    }
}
