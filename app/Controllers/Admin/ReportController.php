<?php

namespace App\Controllers\Admin;

use App\Services\ReportService;
use App\Services\XmlFeedService;

class ReportController extends BaseAdminController
{
    public function index(): string
    {
        $period    = $this->request->getGet('period') ?: 'monthly';
        $startDate = $this->request->getGet('start_date') ?: null;
        $endDate   = $this->request->getGet('end_date') ?: null;

        if (! in_array($period, ['weekly', 'monthly', 'yearly'], true)) {
            $period = 'monthly';
        }

        $service       = new ReportService();
        $metrics       = $service->getOverviewMetrics();
        $progress      = $service->getPeriodProgress();
        $timeSeries    = $service->getTimeSeries($period, $startDate, $endDate);
        $bestSellers   = $service->getBestSellingProducts(10, $startDate, $endDate);
        $categorySales = $service->getCategorySales($startDate, $endDate);
        $customerSales = $service->getCustomerPurchaseReport($startDate, $endDate);

        return $this->render('admin/reports/index', [
            'pageTitle'     => 'Sales & Revenue Reports — Admin',
            'activeMenu'    => 'reports',
            'period'        => $period,
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'metrics'       => $metrics,
            'progress'      => $progress,
            'timeSeries'    => $timeSeries,
            'bestSellers'   => $bestSellers,
            'categorySales' => $categorySales,
            'customerSales' => $customerSales,
        ]);
    }

    public function exportCsv()
    {
        $startDate = $this->request->getGet('start_date') ?: null;
        $endDate   = $this->request->getGet('end_date') ?: null;
        $orders    = (new ReportService())->getFilteredOrders($startDate, $endDate);

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, [
            'Order Number', 'Date', 'Customer Name', 'Email', 'Phone',
            'Status', 'Payment Method', 'Payment Status',
            'Subtotal (Gross)', 'Discount', 'Shipping Fee', 'Total Revenue',
        ]);

        foreach ($orders as $o) {
            fputcsv($handle, [
                $o['order_number'],
                $o['created_at'],
                $o['customer_name'],
                $o['customer_email'],
                $o['customer_phone'],
                $o['order_status'],
                strtoupper($o['payment_method']),
                $o['payment_status'],
                number_format((float) $o['subtotal'], 2, '.', ''),
                number_format((float) $o['discount_amount'], 2, '.', ''),
                number_format((float) $o['shipping_fee'], 2, '.', ''),
                number_format((float) $o['total_amount'], 2, '.', ''),
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        $filename = 'sales-report-' . date('Ymd-His') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    public function exportXml()
    {
        $period    = $this->request->getGet('period') ?: 'custom';
        $startDate = $this->request->getGet('start_date') ?: null;
        $endDate   = $this->request->getGet('end_date') ?: null;
        $orders    = (new ReportService())->getFilteredOrders($startDate, $endDate);

        $xml      = (new XmlFeedService())->buildOrdersReportXml($orders, $period);
        $filename = 'sales-report-' . date('Ymd-His') . '.xml';

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xml);
    }
}
