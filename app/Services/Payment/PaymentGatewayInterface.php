<?php

namespace App\Services\Payment;

/**
 * Modular payment gateway contract so online gateways (Stripe, PayPal, etc.)
 * can be plugged in later alongside Cash on Delivery without changing checkout.
 */
interface PaymentGatewayInterface
{
    public function getIdentifier(): string;

    /**
     * Processes or initializes payment for an order.
     *
     * @return array{payment_status: string, record_status: string, transaction_ref: string, paid_at: ?string, payload: array}
     */
    public function authorize(array $orderData): array;
}
