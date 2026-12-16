<?php

namespace App\Services;

use App\Models\CouponModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\StockMovementModel;
use App\Services\Payment\CashOnDeliveryGateway;
use App\Services\Payment\PaymentGatewayInterface;
use Config\Brand;
use Throwable;

class OrderService
{
    protected OrderModel $orderModel;
    protected OrderItemModel $orderItemModel;
    protected PaymentModel $paymentModel;
    protected StockMovementModel $stockModel;
    protected CartService $cartService;
    protected Brand $brand;

    public function __construct()
    {
        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->paymentModel   = new PaymentModel();
        $this->stockModel     = new StockMovementModel();
        $this->cartService    = new CartService();
        $this->brand          = config(Brand::class);
    }

    protected function resolvePaymentGateway(string $method): PaymentGatewayInterface
    {
        // Designed for future online gateway additions (e.g. StripeGateway)
        return new CashOnDeliveryGateway();
    }

    /**
     * Places an order atomically inside a DB transaction with row locking
     * to prevent overselling and duplicate order submissions.
     */
    public function placeOrder(array $input, ?int $customerId = null): array
    {
        $idempotencyKey = trim((string) ($input['idempotency_key'] ?? ''));
        if ($idempotencyKey === '') {
            return ['success' => false, 'message' => 'Missing submission token. Please refresh and try again.'];
        }

        // Prevent duplicate order submission
        $existingOrder = $this->orderModel->where('idempotency_key', $idempotencyKey)->first();
        if ($existingOrder) {
            return [
                'success' => true,
                'order'   => $existingOrder,
                'message' => 'Order already recorded.',
            ];
        }

        $isBuyNow   = ! empty($input['buy_now_variant_id']);
        $couponCode = $input['coupon_code'] ?? session()->get('applied_coupon_code');

        $summary = $isBuyNow
            ? $this->cartService->getBuyNowSummary((int) $input['buy_now_variant_id'], max(1, (int) ($input['buy_now_qty'] ?? 1)), $couponCode)
            : $this->cartService->getCartSummary($couponCode);

        if (! $summary || empty($summary['items'])) {
            return ['success' => false, 'message' => 'Your shopping bag is empty or the selected item is unavailable.'];
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $verifiedItems = [];
            $subtotal      = 0.0;

            // Lock each variant row and verify real-time stock
            foreach ($summary['items'] as $item) {
                $variantRow = $db->query(
                    'SELECT pv.*, p.name AS product_name, p.base_price, p.discount_price, p.is_active AS product_active
                     FROM product_variants pv
                     INNER JOIN products p ON p.id = pv.product_id
                     WHERE pv.id = ? FOR UPDATE',
                    [$item['variant_id']]
                )->getRowArray();

                if (! $variantRow || ! (int) $variantRow['is_active'] || ! (int) $variantRow['product_active']) {
                    $db->transRollback();
                    return ['success' => false, 'message' => "{$item['name']} is no longer available."];
                }

                if ((int) $variantRow['stock_qty'] < (int) $item['quantity']) {
                    $db->transRollback();
                    return [
                        'success' => false,
                        'message' => "Insufficient stock for {$variantRow['product_name']} ({$variantRow['size']} / {$variantRow['color_name']}). Available: {$variantRow['stock_qty']}.",
                    ];
                }

                $basePrice = (float) $variantRow['base_price'];
                $discPrice = $variantRow['discount_price'] !== null ? (float) $variantRow['discount_price'] : null;
                $hasDisc   = $discPrice !== null && $discPrice > 0 && $discPrice < $basePrice;
                $unitPrice = $hasDisc ? $discPrice : $basePrice;
                $lineTotal = round($unitPrice * (int) $item['quantity'], 2);

                $subtotal += $lineTotal;
                $verifiedItems[] = [
                    'product_id'      => (int) $variantRow['product_id'],
                    'variant_id'      => (int) $variantRow['id'],
                    'product_name'    => $variantRow['product_name'],
                    'size'            => $variantRow['size'],
                    'color_name'      => $variantRow['color_name'],
                    'quantity'        => (int) $item['quantity'],
                    'unit_price'      => $unitPrice,
                    'discount_amount' => $hasDisc ? round(($basePrice - $discPrice) * (int) $item['quantity'], 2) : 0.0,
                    'line_total'      => $lineTotal,
                ];
            }

            $subtotal       = round($subtotal, 2);
            $couponId       = null;
            $couponDiscount = 0.0;

            if (! empty($couponCode)) {
                $couponModel = new CouponModel();
                $eval        = $couponModel->evaluateCode($couponCode, $subtotal);
                if ($eval['valid'] && $eval['coupon']) {
                    $couponId       = (int) $eval['coupon']['id'];
                    $couponDiscount = $eval['discount'];
                    $db->query('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?', [$couponId]);
                }
            }

            $afterDiscount = max(0.0, round($subtotal - $couponDiscount, 2));
            $shippingFee   = ($afterDiscount < $this->brand->freeShippingThreshold) ? $this->brand->shippingFee : 0.0;
            $totalAmount   = round($afterDiscount + $shippingFee, 2);

            $orderNumber   = $this->generateUniqueOrderNumber();
            $paymentMethod = 'cod';
            $gateway       = $this->resolvePaymentGateway($paymentMethod);
            $authResult    = $gateway->authorize(['order_number' => $orderNumber, 'amount' => $totalAmount]);

            $this->orderModel->insert([
                'order_number'     => $orderNumber,
                'idempotency_key'  => $idempotencyKey,
                'customer_id'      => $customerId,
                'coupon_id'        => $couponId,
                'customer_name'    => trim((string) $input['customer_name']),
                'customer_email'   => strtolower(trim((string) $input['customer_email'])),
                'customer_phone'   => trim((string) $input['customer_phone']),
                'shipping_address' => trim((string) $input['shipping_address']),
                'city'             => trim((string) $input['city']),
                'postal_code'      => trim((string) $input['postal_code']),
                'payment_method'   => $gateway->getIdentifier(),
                'payment_status'   => $authResult['payment_status'],
                'order_status'     => 'Pending',
                'subtotal'         => $subtotal,
                'discount_amount'  => $couponDiscount,
                'shipping_fee'     => $shippingFee,
                'total_amount'     => $totalAmount,
                'notes'            => ! empty($input['notes']) ? trim((string) $input['notes']) : null,
            ]);
            $orderId = (int) $this->orderModel->getInsertID();
            $now     = date('Y-m-d H:i:s');

            foreach ($verifiedItems as $vi) {
                $vi['order_id']   = $orderId;
                $vi['created_at'] = $now;
                $this->orderItemModel->insert($vi);

                // Deduct variant stock & increment product popularity count
                $db->query(
                    'UPDATE product_variants SET stock_qty = stock_qty - ?, updated_at = ? WHERE id = ?',
                    [$vi['quantity'], $now, $vi['variant_id']]
                );
                $db->query(
                    'UPDATE products SET sales_count = sales_count + ?, updated_at = ? WHERE id = ?',
                    [$vi['quantity'], $now, $vi['product_id']]
                );

                $this->stockModel->insert([
                    'variant_id' => $vi['variant_id'],
                    'order_id'   => $orderId,
                    'change_qty' => -$vi['quantity'],
                    'reason'     => 'order_placed',
                    'notes'      => "Order {$orderNumber}",
                    'created_at' => $now,
                ]);
            }

            $this->paymentModel->insert([
                'order_id'        => $orderId,
                'gateway'         => $gateway->getIdentifier(),
                'transaction_ref' => $authResult['transaction_ref'],
                'amount'          => $totalAmount,
                'status'          => $authResult['record_status'],
                'payload_json'    => json_encode($authResult['payload']),
                'paid_at'         => $authResult['paid_at'],
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Unable to process order. Please try again.'];
            }

            $db->transCommit();

            if (! $isBuyNow) {
                $this->cartService->clearCart();
            } else {
                session()->remove('applied_coupon_code');
            }

            return [
                'success' => true,
                'order'   => $this->orderModel->findWithDetails($orderId),
                'message' => 'Your order has been placed successfully.',
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Order placement failed: ' . $e->getMessage());

            return ['success' => false, 'message' => 'An unexpected error occurred while placing your order.'];
        }
    }

    /**
     * Updates an order's status and automatically restores stock on cancellation
     * or settles COD payment on delivery.
     */
    public function updateOrderStatus(int $orderId, string $newStatus, ?int $adminId = null): array
    {
        $allowed = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
        if (! in_array($newStatus, $allowed, true)) {
            return ['success' => false, 'message' => 'Invalid order status.'];
        }

        $order = $this->orderModel->find($orderId);
        if (! $order) {
            return ['success' => false, 'message' => 'Order not found.'];
        }

        $oldStatus = $order['order_status'];
        if ($oldStatus === $newStatus) {
            return ['success' => true, 'message' => 'Order status is already up to date.'];
        }

        $db = db_connect();
        $db->transBegin();
        $now = date('Y-m-d H:i:s');

        try {
            $updateData = ['order_status' => $newStatus];

            // Restore stock if transitioning into Cancelled from a non-cancelled state
            if ($newStatus === 'Cancelled' && $oldStatus !== 'Cancelled') {
                $items = $this->orderItemModel->where('order_id', $orderId)->findAll();
                foreach ($items as $item) {
                    if (! empty($item['variant_id'])) {
                        $db->query(
                            'UPDATE product_variants SET stock_qty = stock_qty + ?, updated_at = ? WHERE id = ?',
                            [$item['quantity'], $now, $item['variant_id']]
                        );
                        $this->stockModel->insert([
                            'variant_id' => $item['variant_id'],
                            'order_id'   => $orderId,
                            'admin_id'   => $adminId,
                            'change_qty' => (int) $item['quantity'],
                            'reason'     => 'order_cancelled',
                            'notes'      => "Restored on cancellation of {$order['order_number']}",
                            'created_at' => $now,
                        ]);
                    }
                    if (! empty($item['product_id'])) {
                        $db->query(
                            'UPDATE products SET sales_count = GREATEST(0, CAST(sales_count AS SIGNED) - ?), updated_at = ? WHERE id = ?',
                            [$item['quantity'], $now, $item['product_id']]
                        );
                    }
                }
                if ($order['payment_status'] === 'paid') {
                    $updateData['payment_status'] = 'refunded';
                    $db->query('UPDATE payments SET status = ?, updated_at = ? WHERE order_id = ?', ['refunded', $now, $orderId]);
                }
            }

            // Mark COD as paid upon Delivery
            if ($newStatus === 'Delivered' && $order['payment_method'] === 'cod') {
                $updateData['payment_status'] = 'paid';
                $db->query(
                    'UPDATE payments SET status = ?, paid_at = ?, updated_at = ? WHERE order_id = ?',
                    ['completed', $now, $now, $orderId]
                );
            }

            $this->orderModel->update($orderId, $updateData);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Failed to update order status.'];
            }

            $db->transCommit();
            return ['success' => true, 'message' => "Order {$order['order_number']} updated to {$newStatus}."];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Order status update failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error while updating order status.'];
        }
    }

    protected function generateUniqueOrderNumber(): string
    {
        return 'TBS-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }
}
