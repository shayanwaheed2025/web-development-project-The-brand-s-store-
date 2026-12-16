<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintModel extends Model
{
    protected $table         = 'complaints';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'ticket_number', 'customer_id', 'order_number', 'category',
        'contact_name', 'contact_email', 'contact_phone', 'description', 'status',
    ];
}
