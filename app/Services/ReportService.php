<?php

namespace App\Services;

class ReportService
{
    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /**
     * Core overview KPIs calculated directly from live database tables.
     * Excludes Cancelled orders from revenue & gross sales totals.
     */
    public function getOverviewMetrics(): array
    {
        $salesSummary = $this->db->query(
            "SELECT
                COUNT(*) AS total_orders,
                SUM(CASE WHEN order_status = 'Pending' THEN 1 ELSE 0 END) AS pending_orders,
                SUM(CASE WHEN order_status = 'Delivered' THEN 1 ELSE 0 END) AS delivered_orders,
                SUM(CASE WHEN order_status != 'Cancelled' THEN 1 ELSE 0 END) AS valid_orders,
                COALESCE(SUM(CASE WHEN order_status != 'Cancelled' THEN total_amount ELSE 0 END), 0) AS total_revenue,
                COALESCE(SUM(CASE WHEN order_status != 'Cancelled' THEN subtotal ELSE 0 END), 0) AS total_gross_sales
             FROM orders"
        )->getRowArray();

        $unitsSold = $this->db->query(
            "SELECT COALESCE(SUM(oi.quantity), 0) AS total_units
             FROM order_items oi
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.order_status != 'Cancelled'"
        )->getRowArray();

        $totalCustomers = (int) $this->db->table('customers')->countAllResults();
        $totalProducts  = (int) $this->db->table('products')->where('is_active', 1)->countAllResults();
        $lowStockCount  = (int) $this->db->table('product_variants pv')
            ->join('products p', 'p.id = pv.product_id', 'inner')
            ->where('pv.is_active', 1)
            ->where('p.is_active', 1)
            ->where('pv.stock_qty <= pv.low_stock_threshold', null, false)
            ->countAllResults();

        return [
            'total_sales_units' => (int) ($unitsSold['total_units'] ?? 0),
            'total_orders'      => (int) ($salesSummary['total_orders'] ?? 0),
            'valid_orders'      => (int) ($salesSummary['valid_orders'] ?? 0),
            'pending_orders'    => (int) ($salesSummary['pending_orders'] ?? 0),
            'delivered_orders'  => (int) ($salesSummary['delivered_orders'] ?? 0),
            'total_customers'   => $totalCustomers,
            'total_products'    => $totalProducts,
            'low_stock_count'   => $lowStockCount,
            'total_revenue'     => round((float) ($salesSummary['total_revenue'] ?? 0), 2),
            'total_gross_sales' => round((float) ($salesSummary['total_gross_sales'] ?? 0), 2),
        ];
    }

    /**
     * Computes weekly (last 7 days), monthly (last 30 days / current year months),
     * and yearly (last 12 months / multi-year) revenue & order trends from MySQL.
     */
    public function getPeriodProgress(): array
    {
        $weekly = $this->db->query(
            "SELECT
                COUNT(*) AS orders_count,
                COALESCE(SUM(total_amount), 0) AS revenue
             FROM orders
             WHERE order_status != 'Cancelled'
               AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
        )->getRowArray();

        $monthly = $this->db->query(
            "SELECT
                COUNT(*) AS orders_count,
                COALESCE(SUM(total_amount), 0) AS revenue
             FROM orders
             WHERE order_status != 'Cancelled'
               AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        )->getRowArray();

        $yearly = $this->db->query(
            "SELECT
                COUNT(*) AS orders_count,
                COALESCE(SUM(total_amount), 0) AS revenue
             FROM orders
             WHERE order_status != 'Cancelled'
               AND created_at >= DATE_SUB(NOW(), INTERVAL 365 DAY)"
        )->getRowArray();

        return [
            'weekly'  => ['orders' => (int) $weekly['orders_count'],  'revenue' => round((float) $weekly['revenue'], 2)],
            'monthly' => ['orders' => (int) $monthly['orders_count'], 'revenue' => round((float) $monthly['revenue'], 2)],
            'yearly'  => ['orders' => (int) $yearly['orders_count'],  'revenue' => round((float) $yearly['revenue'], 2)],
        ];
    }

    /**
     * Time-series chart data for 'weekly', 'monthly', or 'yearly' periods.
     */
    public function getTimeSeries(string $period = 'monthly', ?string $startDate = null, ?string $endDate = null): array
    {
        $whereDate = "order_status != 'Cancelled'";
        $params    = [];

        if ($startDate && $endDate) {
            $whereDate .= ' AND DATE(created_at) BETWEEN ? AND ?';
            $params     = [$startDate, $endDate];
        } else {
            if ($period === 'weekly') {
                $whereDate .= ' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)';
            } elseif ($period === 'yearly') {
                $whereDate .= ' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)';
            } else {
                $whereDate .= ' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)';
            }
        }

        if ($period === 'yearly') {
            $groupExpr = "DATE_FORMAT(created_at, '%Y-%m')";
            $labelExpr = "DATE_FORMAT(created_at, '%b %Y')";
        } else {
            $groupExpr = "DATE(created_at)";
            $labelExpr = "DATE_FORMAT(created_at, '%b %d')";
        }

        $sql = "SELECT
                    {$groupExpr} AS bucket,
                    {$labelExpr} AS label,
                    COUNT(*) AS order_count,
                    COALESCE(SUM(total_amount), 0) AS revenue,
                    COALESCE(SUM(subtotal), 0) AS gross_sales
                FROM orders
                WHERE {$whereDate}
                GROUP BY bucket, label
                ORDER BY bucket ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getBestSellingProducts(int $limit = 8, ?string $startDate = null, ?string $endDate = null): array
    {
        $where  = "o.order_status != 'Cancelled'";
        $params = [];
        if ($startDate && $endDate) {
            $where .= ' AND DATE(o.created_at) BETWEEN ? AND ?';
            $params = [$startDate, $endDate];
        }

        $sql = "SELECT
                    oi.product_id,
                    oi.product_name,
                    SUM(oi.quantity) AS units_sold,
                    COALESCE(SUM(oi.line_total), 0) AS revenue
                FROM order_items oi
                INNER JOIN orders o ON o.id = oi.order_id
                WHERE {$where}
                GROUP BY oi.product_id, oi.product_name
                ORDER BY units_sold DESC, revenue DESC
                LIMIT ?";
        $params[] = $limit;

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getCategorySales(?string $startDate = null, ?string $endDate = null): array
    {
        $where  = "o.order_status != 'Cancelled'";
        $params = [];
        if ($startDate && $endDate) {
            $where .= ' AND DATE(o.created_at) BETWEEN ? AND ?';
            $params = [$startDate, $endDate];
        }

        $sql = "SELECT
                    COALESCE(c.name, 'Uncategorized') AS category_name,
                    COALESCE(SUM(oi.quantity), 0) AS units_sold,
                    COALESCE(SUM(oi.line_total), 0) AS revenue
                FROM order_items oi
                INNER JOIN orders o ON o.id = oi.order_id
                LEFT JOIN products p ON p.id = oi.product_id
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE {$where}
                GROUP BY category_name
                ORDER BY revenue DESC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getCustomerPurchaseReport(?string $startDate = null, ?string $endDate = null): array
    {
        $where  = "o.order_status != 'Cancelled'";
        $params = [];
        if ($startDate && $endDate) {
            $where .= ' AND DATE(o.created_at) BETWEEN ? AND ?';
            $params = [$startDate, $endDate];
        }

        $sql = "SELECT
                    o.customer_name,
                    o.customer_email,
                    COUNT(o.id) AS orders_count,
                    COALESCE(SUM(o.total_amount), 0) AS total_spent,
                    MAX(o.created_at) AS last_order_at
                FROM orders o
                WHERE {$where}
                GROUP BY o.customer_email, o.customer_name
                ORDER BY total_spent DESC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getFilteredOrders(?string $startDate = null, ?string $endDate = null): array
    {
        $builder = $this->db->table('orders')->orderBy('created_at', 'DESC');
        if ($startDate && $endDate) {
            $builder->where('DATE(created_at) >=', $startDate)
                    ->where('DATE(created_at) <=', $endDate);
        }

        return $builder->get()->getResultArray();
    }
}
