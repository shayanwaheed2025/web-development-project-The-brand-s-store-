<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'order_id', 'product_id', 'variant_id', 'product_name', 'size',
        'color_name', 'quantity', 'unit_price', 'discount_amount', 'line_total', 'created_at',
    ];
}
