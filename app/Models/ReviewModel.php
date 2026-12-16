<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table         = 'reviews';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'product_id', 'customer_id', 'order_id', 'rating', 'title',
        'comment', 'is_verified_purchase', 'status',
    ];

    public function getApprovedForProduct(int $productId): array
    {
        return $this->db->table('reviews')
            ->select('reviews.*, customers.full_name AS customer_name')
            ->join('customers', 'customers.id = reviews.customer_id', 'inner')
            ->where('reviews.product_id', $productId)
            ->where('reviews.status', 'approved')
            ->orderBy('reviews.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getHomepageTestimonials(int $limit = 6): array
    {
        return $this->db->table('reviews')
            ->select('reviews.*, customers.full_name AS customer_name, products.name AS product_name, products.slug AS product_slug')
            ->join('customers', 'customers.id = reviews.customer_id', 'inner')
            ->join('products', 'products.id = reviews.product_id', 'inner')
            ->where('reviews.status', 'approved')
            ->where('reviews.rating >=', 4)
            ->orderBy('reviews.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Returns the first Delivered order ID where the customer purchased this product
     * and has not yet reviewed it for that order.
     */
    public function findEligibleDeliveredOrder(int $customerId, int $productId): ?int
    {
        $row = $this->db->table('orders')
            ->select('orders.id')
            ->join('order_items', 'order_items.order_id = orders.id', 'inner')
            ->where('orders.customer_id', $customerId)
            ->where('orders.order_status', 'Delivered')
            ->where('order_items.product_id', $productId)
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getRowArray();

        if (! $row) {
            return null;
        }

        $exists = $this->where([
            'product_id'  => $productId,
            'customer_id' => $customerId,
            'order_id'    => $row['id'],
        ])->first();

        return $exists ? null : (int) $row['id'];
    }
}
