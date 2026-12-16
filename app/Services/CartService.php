<?php

namespace App\Services;

use App\Models\CartItemModel;
use App\Models\CouponModel;
use Config\Brand;

class CartService
{
    protected CartItemModel $cartModel;
    protected Brand $brand;

    public function __construct()
    {
        $this->cartModel = new CartItemModel();
        $this->brand     = config(Brand::class);
    }

    protected function getCartIdentity(): array
    {
        $session    = session();
        $sessionId  = $session->get('cart_session_id');
        if (! $sessionId) {
            $sessionId = bin2hex(random_bytes(16));
            $session->set('cart_session_id', $sessionId);
        }

        $customerId = $session->get('customer_logged_in') ? (int) $session->get('customer_id') : null;

        return [$sessionId, $customerId];
    }

    /**
     * Merges guest session cart items into the authenticated customer's cart.
     */
    public function mergeGuestCartToCustomer(string $sessionId, int $customerId): void
    {
        $guestItems = $this->cartModel->where('session_id', $sessionId)
            ->where('customer_id IS NULL', null, false)
            ->findAll();

        foreach ($guestItems as $g) {
            $existing = $this->cartModel->where('customer_id', $customerId)
                ->where('variant_id', $g['variant_id'])
                ->first();

            if ($existing) {
                $this->cartModel->update($existing['id'], [
                    'quantity' => $existing['quantity'] + $g['quantity'],
                ]);
                $this->cartModel->delete($g['id']);
            } else {
                $this->cartModel->update($g['id'], ['customer_id' => $customerId]);
            }
        }
    }

    public function addOrUpdateItem(int $variantId, int $quantity, bool $replaceQty = false): array
    {
        if ($quantity < 1) {
            return ['success' => false, 'message' => 'Quantity must be at least 1.'];
        }

        $db      = db_connect();
        $variant = $db->table('product_variants pv')
            ->select('pv.*, p.is_active AS product_active, p.name AS product_name')
            ->join('products p', 'p.id = pv.product_id', 'inner')
            ->where('pv.id', $variantId)
            ->where('pv.is_active', 1)
            ->where('p.is_active', 1)
            ->get()
            ->getRowArray();

        if (! $variant) {
            return ['success' => false, 'message' => 'Selected product option is unavailable.'];
        }

        if ((int) $variant['stock_qty'] < 1) {
            return ['success' => false, 'message' => 'This size and color is currently out of stock.'];
        }

        [$sessionId, $customerId] = $this->getCartIdentity();

        $builder = $this->cartModel->where('variant_id', $variantId);
        if ($customerId !== null) {
            $builder->where('customer_id', $customerId);
        } else {
            $builder->where('session_id', $sessionId)->where('customer_id IS NULL', null, false);
        }
        $existing = $builder->first();

        $targetQty = $replaceQty ? $quantity : (($existing ? (int) $existing['quantity'] : 0) + $quantity);
        if ($targetQty > (int) $variant['stock_qty']) {
            return [
                'success' => false,
                'message' => "Only {$variant['stock_qty']} unit(s) available in stock for {$variant['product_name']} ({$variant['size']} / {$variant['color_name']}).",
            ];
        }

        if ($existing) {
            $this->cartModel->update($existing['id'], ['quantity' => $targetQty]);
        } else {
            $this->cartModel->insert([
                'session_id'  => $sessionId,
                'customer_id' => $customerId,
                'product_id'  => (int) $variant['product_id'],
                'variant_id'  => $variantId,
                'quantity'    => $targetQty,
            ]);
        }

        return [
            'success' => true,
            'message' => "{$variant['product_name']} added to your shopping bag.",
            'summary' => $this->getCartSummary(session()->get('applied_coupon_code')),
        ];
    }

    public function updateCartItemQuantity(int $cartItemId, int $quantity): array
    {
        [$sessionId, $customerId] = $this->getCartIdentity();

        $builder = $this->cartModel->where('id', $cartItemId);
        if ($customerId !== null) {
            $builder->where('customer_id', $customerId);
        } else {
            $builder->where('session_id', $sessionId);
        }
        $item = $builder->first();

        if (! $item) {
            return ['success' => false, 'message' => 'Cart item not found.'];
        }

        if ($quantity <= 0) {
            $this->cartModel->delete($cartItemId);

            return [
                'success' => true,
                'message' => 'Item removed from shopping bag.',
                'summary' => $this->getCartSummary(session()->get('applied_coupon_code')),
            ];
        }

        return $this->addOrUpdateItem((int) $item['variant_id'], $quantity, true);
    }

    public function removeItem(int $cartItemId): array
    {
        [$sessionId, $customerId] = $this->getCartIdentity();

        $builder = $this->cartModel->where('id', $cartItemId);
        if ($customerId !== null) {
            $builder->where('customer_id', $customerId);
        } else {
            $builder->where('session_id', $sessionId);
        }
        $item = $builder->first();

        if (! $item) {
            return ['success' => false, 'message' => 'Cart item not found.'];
        }

        $this->cartModel->delete($cartItemId);

        return [
            'success' => true,
            'message' => 'Item removed from shopping bag.',
            'summary' => $this->getCartSummary(session()->get('applied_coupon_code')),
        ];
    }

    public function clearCart(): void
    {
        [$sessionId, $customerId] = $this->getCartIdentity();
        $builder = $this->cartModel->builder();
        if ($customerId !== null) {
            $builder->where('customer_id', $customerId);
        } else {
            $builder->where('session_id', $sessionId);
        }
        $builder->delete();
        session()->remove('applied_coupon_code');
    }

    public function getCartSummary(?string $couponCode = null): array
    {
        [$sessionId, $customerId] = $this->getCartIdentity();
        $db = db_connect();

        $builder = $db->table('cart_items ci')
            ->select('ci.id AS cart_item_id, ci.quantity, ci.product_id, ci.variant_id,
                      p.name, p.slug, p.base_price, p.discount_price, p.is_active AS product_active,
                      pv.size, pv.color_name, pv.color_hex, pv.stock_qty, pv.sku')
            ->join('products p', 'p.id = ci.product_id', 'inner')
            ->join('product_variants pv', 'pv.id = ci.variant_id', 'inner')
            ->where('p.is_active', 1)
            ->where('pv.is_active', 1);

        if ($customerId !== null) {
            $builder->where('ci.customer_id', $customerId);
        } else {
            $builder->where('ci.session_id', $sessionId)->where('ci.customer_id IS NULL', null, false);
        }

        $rows = $builder->orderBy('ci.id', 'ASC')->get()->getResultArray();

        $productIds = array_column($rows, 'product_id');
        $imageMap   = [];
        if (! empty($productIds)) {
            $imgs = $db->table('product_images')
                ->whereIn('product_id', $productIds)
                ->orderBy('is_primary', 'DESC')
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
            foreach ($imgs as $img) {
                if (! isset($imageMap[$img['product_id']])) {
                    $imageMap[$img['product_id']] = $img['image_path'];
                }
            }
        }

        $items            = [];
        $subtotal         = 0.0;
        $productSavings   = 0.0;
        $totalCount       = 0;

        foreach ($rows as $r) {
            $basePrice      = (float) $r['base_price'];
            $discPrice      = $r['discount_price'] !== null ? (float) $r['discount_price'] : null;
            $hasDisc        = $discPrice !== null && $discPrice > 0 && $discPrice < $basePrice;
            $unitPrice      = $hasDisc ? $discPrice : $basePrice;
            $qty            = (int) $r['quantity'];
            $lineTotal      = round($unitPrice * $qty, 2);
            $lineSavings    = $hasDisc ? round(($basePrice - $discPrice) * $qty, 2) : 0.0;

            $subtotal       += $lineTotal;
            $productSavings += $lineSavings;
            $totalCount     += $qty;

            $items[] = [
                'cart_item_id' => (int) $r['cart_item_id'],
                'product_id'   => (int) $r['product_id'],
                'variant_id'   => (int) $r['variant_id'],
                'name'         => $r['name'],
                'slug'         => $r['slug'],
                'image'        => $imageMap[$r['product_id']] ?? 'assets/images/logo.svg',
                'size'         => $r['size'],
                'color_name'   => $r['color_name'],
                'color_hex'    => $r['color_hex'],
                'sku'          => $r['sku'],
                'stock_qty'    => (int) $r['stock_qty'],
                'quantity'     => $qty,
                'base_price'   => $basePrice,
                'unit_price'   => $unitPrice,
                'has_discount' => $hasDisc,
                'line_total'   => $lineTotal,
            ];
        }

        return $this->calculateTotals($items, $totalCount, $subtotal, $productSavings, $couponCode);
    }

    /**
     * Computes checkout totals for an ad-hoc Buy Now item without altering the main cart.
     */
    public function getBuyNowSummary(int $variantId, int $quantity, ?string $couponCode = null): ?array
    {
        $db      = db_connect();
        $variant = $db->table('product_variants pv')
            ->select('pv.id AS variant_id, pv.product_id, pv.size, pv.color_name, pv.color_hex, pv.stock_qty, pv.sku,
                      p.name, p.slug, p.base_price, p.discount_price')
            ->join('products p', 'p.id = pv.product_id', 'inner')
            ->where('pv.id', $variantId)
            ->where('pv.is_active', 1)
            ->where('p.is_active', 1)
            ->get()
            ->getRowArray();

        if (! $variant) {
            return null;
        }

        $img = $db->table('product_images')
            ->where('product_id', $variant['product_id'])
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getRowArray();

        $basePrice   = (float) $variant['base_price'];
        $discPrice   = $variant['discount_price'] !== null ? (float) $variant['discount_price'] : null;
        $hasDisc     = $discPrice !== null && $discPrice > 0 && $discPrice < $basePrice;
        $unitPrice   = $hasDisc ? $discPrice : $basePrice;
        $lineTotal   = round($unitPrice * $quantity, 2);
        $lineSavings = $hasDisc ? round(($basePrice - $discPrice) * $quantity, 2) : 0.0;

        $items = [[
            'cart_item_id' => 0,
            'product_id'   => (int) $variant['product_id'],
            'variant_id'   => (int) $variant['variant_id'],
            'name'         => $variant['name'],
            'slug'         => $variant['slug'],
            'image'        => $img['image_path'] ?? 'assets/images/logo.svg',
            'size'         => $variant['size'],
            'color_name'   => $variant['color_name'],
            'color_hex'    => $variant['color_hex'],
            'sku'          => $variant['sku'],
            'stock_qty'    => (int) $variant['stock_qty'],
            'quantity'     => $quantity,
            'base_price'   => $basePrice,
            'unit_price'   => $unitPrice,
            'has_discount' => $hasDisc,
            'line_total'   => $lineTotal,
        ]];

        return $this->calculateTotals($items, $quantity, $lineTotal, $lineSavings, $couponCode);
    }

    protected function calculateTotals(array $items, int $totalCount, float $subtotal, float $productSavings, ?string $couponCode): array
    {
        $subtotal       = round($subtotal, 2);
        $couponDiscount = 0.0;
        $couponInfo     = null;
        $couponMessage  = null;

        if (! empty($couponCode) && $subtotal > 0) {
            $couponModel = new CouponModel();
            $eval        = $couponModel->evaluateCode($couponCode, $subtotal);
            if ($eval['valid']) {
                $couponDiscount = $eval['discount'];
                $couponInfo     = $eval['coupon'];
                $couponMessage  = $eval['message'];
            } else {
                $couponMessage = $eval['message'];
            }
        }

        $afterDiscount = max(0.0, round($subtotal - $couponDiscount, 2));
        $shippingFee   = ($subtotal > 0 && $afterDiscount < $this->brand->freeShippingThreshold)
            ? $this->brand->shippingFee
            : 0.0;
        $finalTotal = round($afterDiscount + $shippingFee, 2);

        return [
            'items'                   => $items,
            'item_count'              => $totalCount,
            'subtotal'                => $subtotal,
            'product_savings'         => round($productSavings, 2),
            'coupon_discount'         => $couponDiscount,
            'coupon'                  => $couponInfo,
            'coupon_message'          => $couponMessage,
            'shipping_fee'            => $shippingFee,
            'free_shipping_threshold' => $this->brand->freeShippingThreshold,
            'final_total'             => $finalTotal,
        ];
    }
}
