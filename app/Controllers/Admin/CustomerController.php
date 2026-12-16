<?php

namespace App\Controllers\Admin;

use App\Models\CustomerAddressModel;
use App\Models\CustomerModel;
use App\Models\OrderModel;

class CustomerController extends BaseAdminController
{
    public function index(): string
    {
        $db = db_connect();
        $q  = trim((string) ($this->request->getGet('q') ?? ''));

        $builder = $db->table('customers c')
            ->select('c.*, COUNT(o.id) AS orders_count, COALESCE(SUM(CASE WHEN o.order_status != "Cancelled" THEN o.total_amount ELSE 0 END), 0) AS total_spent')
            ->join('orders o', 'o.customer_id = c.id', 'left')
            ->groupBy('c.id')
            ->orderBy('c.created_at', 'DESC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('c.full_name', $q)
                ->orLike('c.email', $q)
                ->orLike('c.phone', $q)
                ->groupEnd();
        }

        return $this->render('admin/customers/index', [
            'pageTitle'  => 'Customer Management — Admin',
            'activeMenu' => 'customers',
            'customers'  => $builder->get()->getResultArray(),
            'searchQ'    => $q,
        ]);
    }

    public function show(int $id)
    {
        $customer = (new CustomerModel())->find($id);
        if (! $customer) {
            return redirect()->to('/admin/customers')->with('error', 'Customer not found.');
        }

        return $this->render('admin/customers/show', [
            'pageTitle'  => $customer['full_name'] . ' — Customer Profile',
            'activeMenu' => 'customers',
            'customer'   => $customer,
            'addresses'  => (new CustomerAddressModel())->forCustomer($id),
            'orders'     => (new OrderModel())->getCustomerOrders($id),
        ]);
    }

    public function toggleStatus(int $id)
    {
        $model    = new CustomerModel();
        $customer = $model->find($id);
        if (! $customer) {
            return redirect()->to('/admin/customers')->with('error', 'Customer not found.');
        }

        $newState = (int) $customer['is_active'] ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);

        return redirect()->back()->with('success', $newState ? 'Customer account activated.' : 'Customer account suspended.');
    }
}
