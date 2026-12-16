<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Brand;

class BaseAdminController extends BaseController
{
    protected Brand $brand;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->brand = config(Brand::class);
    }

    protected function render(string $view, array $data = []): string
    {
        $db      = db_connect();
        $session = session();

        $lowStockCount = (int) $db->table('product_variants pv')
            ->join('products p', 'p.id = pv.product_id', 'inner')
            ->where('pv.is_active', 1)
            ->where('p.is_active', 1)
            ->where('pv.stock_qty <= pv.low_stock_threshold', null, false)
            ->countAllResults();

        $pendingOrdersCount  = (int) $db->table('orders')->where('order_status', 'Pending')->countAllResults();
        $openComplaintsCount = (int) $db->table('complaints')->whereIn('status', ['Open', 'In Progress'])->countAllResults();
        $pendingReviewsCount = (int) $db->table('reviews')->where('status', 'pending')->countAllResults();

        $shared = [
            'brand'               => $this->brand,
            'adminName'           => (string) ($session->get('admin_name') ?? 'Administrator'),
            'adminRole'           => (string) ($session->get('admin_role') ?? 'super_admin'),
            'lowStockCount'       => $lowStockCount,
            'pendingOrdersCount'  => $pendingOrdersCount,
            'openComplaintsCount' => $openComplaintsCount,
            'pendingReviewsCount' => $pendingReviewsCount,
            'pageTitle'           => $data['pageTitle'] ?? 'Admin Dashboard',
            'activeMenu'          => $data['activeMenu'] ?? 'dashboard',
        ];

        return view($view, array_merge($shared, $data));
    }
}
