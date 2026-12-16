<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Services\OrderService;
use App\Services\XmlFeedService;

class OrderController extends BaseAdminController
{
    public function index(): string
    {
        $q         = trim((string) ($this->request->getGet('q') ?? ''));
        $status    = trim((string) ($this->request->getGet('status') ?? ''));
        $startDate = trim((string) ($this->request->getGet('start_date') ?? ''));
        $endDate   = trim((string) ($this->request->getGet('end_date') ?? ''));

        $builder = (new OrderModel())->orderBy('created_at', 'DESC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('order_number', $q)
                ->orLike('customer_name', $q)
                ->orLike('customer_email', $q)
                ->orLike('customer_phone', $q)
                ->groupEnd();
        }
        if ($status !== '') {
            $builder->where('order_status', $status);
        }
        if ($startDate !== '') {
            $builder->where('DATE(created_at) >=', $startDate);
        }
        if ($endDate !== '') {
            $builder->where('DATE(created_at) <=', $endDate);
        }

        return $this->render('admin/orders/index', [
            'pageTitle'  => 'Order Management — Admin',
            'activeMenu' => 'orders',
            'orders'     => $builder->findAll(100),
            'filters'    => compact('q', 'status', 'startDate', 'endDate'),
        ]);
    }

    public function show(int $id)
    {
        $order = (new OrderModel())->findWithDetails($id);
        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Order not found.');
        }

        return $this->render('admin/orders/show', [
            'pageTitle'  => 'Order #' . $order['order_number'] . ' — Admin',
            'activeMenu' => 'orders',
            'order'      => $order,
        ]);
    }

    public function updateStatus(int $id)
    {
        $newStatus = (string) $this->request->getPost('order_status');
        $adminId   = (int) session()->get('admin_id');

        $result = (new OrderService())->updateOrderStatus($id, $newStatus, $adminId);

        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($result['success'] ? 200 : 422)->setJSON($result);
        }

        return redirect()->back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function invoice(int $id)
    {
        $order = (new OrderModel())->findWithDetails($id);
        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Order not found.');
        }

        return view('admin/orders/invoice', [
            'brand' => $this->brand,
            'order' => $order,
        ]);
    }

    public function exportXml(int $id)
    {
        $order = (new OrderModel())->find($id);
        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Order not found.');
        }

        $xml = (new XmlFeedService())->buildOrdersReportXml([$order], 'order-' . $order['order_number']);

        return $this->response
            ->setHeader('Content-Disposition', 'attachment; filename="' . $order['order_number'] . '.xml"')
            ->setContentType('application/xml; charset=utf-8')
            ->setBody($xml);
    }
}
