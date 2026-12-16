<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintResponseModel extends Model
{
    protected $table         = 'complaint_responses';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['complaint_id', 'admin_id', 'sender_type', 'message', 'created_at'];

    public function forComplaint(int $complaintId): array
    {
        return $this->db->table('complaint_responses')
            ->select('complaint_responses.*, admins.name AS admin_name')
            ->join('admins', 'admins.id = complaint_responses.admin_id', 'left')
            ->where('complaint_id', $complaintId)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();
    }
}
