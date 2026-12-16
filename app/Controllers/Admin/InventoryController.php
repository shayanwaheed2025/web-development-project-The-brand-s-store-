<?php

namespace App\Controllers\Admin;

use App\Models\ProductVariantModel;
use App\Models\StockMovementModel;

class InventoryController extends BaseAdminController
{
    public function index(): string
    {
        $db     = db_connect();
        $filter = $this->request->getGet('filter') ?? 'all';

        $builder = $db->table('product_variants pv')
            ->select('pv.*, p.name AS product_name, p.slug AS product_slug, c.name AS category_name')
            ->join('products p', 'p.id = pv.product_id', 'inner')
            ->join('categories c', 'c.id = p.category_id', 'inner')
            ->orderBy('pv.stock_qty', 'ASC');

        if ($filter === 'low') {
            $builder->where('pv.stock_qty <= pv.low_stock_threshold', null, false);
        } elseif ($filter === 'out') {
            $builder->where('pv.stock_qty <=', 0);
        }

        $variants  = $builder->get()->getResultArray();
        $movements = $db->table('stock_movements sm')
            ->select('sm.*, pv.sku, pv.size, pv.color_name, p.name AS product_name, a.name AS admin_name')
            ->join('product_variants pv', 'pv.id = sm.variant_id', 'inner')
            ->join('products p', 'p.id = pv.product_id', 'inner')
            ->join('admins a', 'a.id = sm.admin_id', 'left')
            ->orderBy('sm.created_at', 'DESC')
            ->limit(25)
            ->get()
            ->getResultArray();

        return $this->render('admin/inventory/index', [
            'pageTitle'  => 'Inventory Management — Admin',
            'activeMenu' => 'inventory',
            'variants'   => $variants,
            'movements'  => $movements,
            'filter'     => $filter,
        ]);
    }

    public function adjust(int $variantId)
    {
        $variantModel = new ProductVariantModel();
        $variant      = $variantModel->find($variantId);
        if (! $variant) {
            return redirect()->back()->with('error', 'Variant not found.');
        }

        $newQty    = max(0, (int) $this->request->getPost('stock_qty'));
        $threshold = max(0, (int) ($this->request->getPost('low_stock_threshold') ?? $variant['low_stock_threshold']));
        $notes     = trim((string) ($this->request->getPost('notes') ?? 'Manual inventory update'));
        $delta     = $newQty - (int) $variant['stock_qty'];

        $variantModel->update($variantId, [
            'stock_qty'           => $newQty,
            'low_stock_threshold' => $threshold,
        ]);

        if ($delta !== 0) {
            (new StockMovementModel())->insert([
                'variant_id' => $variantId,
                'admin_id'   => (int) session()->get('admin_id'),
                'change_qty' => $delta,
                'reason'     => 'manual_adjustment',
                'notes'      => $notes ?: 'Manual inventory adjustment',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', "Stock updated for {$variant['sku']} ({$newQty} units).");
    }
}
