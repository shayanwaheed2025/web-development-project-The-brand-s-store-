<?php

namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table         = 'coupons';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code', 'description', 'discount_type', 'discount_value',
        'min_order_amount', 'max_discount_amount', 'usage_limit', 'used_count',
        'starts_at', 'ends_at', 'is_active',
    ];

    /**
     * Validates a coupon code against current date, usage limits, and subtotal.
     * Returns ['valid' => bool, 'message' => string, 'discount' => float, 'coupon' => ?array].
     */
    public function evaluateCode(string $code, float $subtotal): array
    {
        $clean = strtoupper(trim($code));
        if ($clean === '') {
            return ['valid' => false, 'message' => 'Please enter a coupon code.', 'discount' => 0.0, 'coupon' => null];
        }

        $coupon = $this->where('code', $clean)->where('is_active', 1)->first();
        if (! $coupon) {
            return ['valid' => false, 'message' => 'Coupon code is invalid or inactive.', 'discount' => 0.0, 'coupon' => null];
        }

        $now = time();
        if (! empty($coupon['starts_at']) && strtotime($coupon['starts_at']) > $now) {
            return ['valid' => false, 'message' => 'This coupon campaign has not started yet.', 'discount' => 0.0, 'coupon' => null];
        }
        if (! empty($coupon['ends_at']) && strtotime($coupon['ends_at']) < $now) {
            return ['valid' => false, 'message' => 'This coupon has expired.', 'discount' => 0.0, 'coupon' => null];
        }
        if ($coupon['usage_limit'] !== null && (int) $coupon['used_count'] >= (int) $coupon['usage_limit']) {
            return ['valid' => false, 'message' => 'This coupon has reached its maximum usage limit.', 'discount' => 0.0, 'coupon' => null];
        }
        if ($subtotal < (float) $coupon['min_order_amount']) {
            return [
                'valid'    => false,
                'message'  => sprintf('Minimum order of $%.2f required for this coupon.', (float) $coupon['min_order_amount']),
                'discount' => 0.0,
                'coupon'   => null,
            ];
        }

        if ($coupon['discount_type'] === 'percentage') {
            $discount = round($subtotal * ((float) $coupon['discount_value'] / 100), 2);
            if ($coupon['max_discount_amount'] !== null) {
                $discount = min($discount, (float) $coupon['max_discount_amount']);
            }
        } else {
            $discount = min($subtotal, (float) $coupon['discount_value']);
        }

        return [
            'valid'    => true,
            'message'  => "Coupon {$clean} applied.",
            'discount' => round($discount, 2),
            'coupon'   => $coupon,
        ];
    }
}
