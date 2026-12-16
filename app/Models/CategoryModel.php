<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'parent_id', 'name', 'slug', 'description', 'image_path', 'sort_order', 'is_featured', 'is_active',
    ];

    public function getActiveCategories(bool $featuredOnly = false): array
    {
        $builder = $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC');
        if ($featuredOnly) {
            $builder->where('is_featured', 1);
        }

        return $builder->findAll();
    }

    public function getWithProductCounts(): array
    {
        return $this->select('categories.*, COUNT(products.id) as product_count')
            ->join('products', 'products.category_id = categories.id AND products.is_active = 1', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.sort_order', 'ASC')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }
}
