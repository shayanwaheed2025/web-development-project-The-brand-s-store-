<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Models\ProductVariantModel;
use App\Services\ReportService;

class DashboardController extends BaseAdminController
{
    public function index(): string
    {
        $reportService = new ReportService();
        $period        = $this->request->getGet('period') ?: 'monthly';
        if (! in_array($period, ['weekly', 'monthly', 'yearly'], true)) {
            $period = 'monthly';
        }

        $metrics        = $reportService->getOverviewMetrics();
        $progress       = $reportService->getPeriodProgress();
        $timeSeries     = $reportService->getTimeSeries($period);
        $bestSellers    = $reportService->getBestSellingProducts(6);
        $categorySales  = $reportService->getCategorySales();
        $lowStockItems  = (new ProductVariantModel())->getLowStockVariants();
        $recentOrders   = (new OrderModel())->orderBy('created_at', 'DESC')->findAll(8);

        return $this->render('admin/dashboard', [
            'pageTitle'     => 'Executive Overview — Admin',
            'activeMenu'    => 'dashboard',
            'period'        => $period,
            'metrics'       => $metrics,
            'progress'      => $progress,
            'timeSeries'    => $timeSeries,
            'bestSellers'   => $bestSellers,
            'categorySales' => $categorySales,
            'lowStockItems' => $lowStockItems,
            'recentOrders'  => $recentOrders,
        ]);
    }

    public function analyticsData()
    {
        $period = $this->request->getGet('period') ?: 'monthly';
        if (! in_array($period, ['weekly', 'monthly', 'yearly'], true)) {
            $period = 'monthly';
        }

        $reportService = new ReportService();

        return $this->response->setJSON([
            'success'       => true,
            'period'        => $period,
            'timeSeries'    => $reportService->getTimeSeries($period),
            'bestSellers'   => $reportService->getBestSellingProducts(6),
            'categorySales' => $reportService->getCategorySales(),
        ]);
    }
}
