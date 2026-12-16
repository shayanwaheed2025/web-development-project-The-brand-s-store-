<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table            = 'admins';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['name', 'email', 'password_hash', 'role', 'is_active', 'last_login_at'];

    public function findActiveByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))
            ->where('is_active', 1)
            ->first();
    }
}
