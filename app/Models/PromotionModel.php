<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $table         = 'promotions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'subtitle', 'badge_text', 'cta_text', 'cta_url',
        'banner_image', 'placement', 'discount_percentage',
        'starts_at', 'ends_at', 'is_active', 'sort_order',
    ];

    public function getActiveByPlacement(string $placement): array
    {
        $now = date('Y-m-d H:i:s');

        return $this->where('placement', $placement)
            ->where('is_active', 1)
            ->groupStart()
                ->where('starts_at IS NULL', null, false)
                ->orWhere('starts_at <=', $now)
            ->groupEnd()
            ->groupStart()
                ->where('ends_at IS NULL', null, false)
                ->orWhere('ends_at >=', $now)
            ->groupEnd()
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
