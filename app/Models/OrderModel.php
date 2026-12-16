<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_number', 'idempotency_key', 'customer_id', 'coupon_id',
        'customer_name', 'customer_email', 'customer_phone',
        'shipping_address', 'city', 'postal_code',
        'payment_method', 'payment_status', 'order_status',
        'subtotal', 'discount_amount', 'shipping_fee', 'total_amount', 'notes',
    ];

    public function getCustomerOrders(int $customerId): array
    {
        return $this->where('customer_id', $customerId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function findWithDetails(int $orderId): ?array
    {
        $order = $this->find($orderId);
        if (! $order) {
            return null;
        }

        $order['items'] = $this->db->table('order_items')
            ->where('order_id', $orderId)
            ->get()
            ->getResultArray();

        $order['payment'] = $this->db->table('payments')
            ->where('order_id', $orderId)
            ->get()
            ->getRowArray();

        return $order;
    }
}
