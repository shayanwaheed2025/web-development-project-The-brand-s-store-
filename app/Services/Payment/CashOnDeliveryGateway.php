<?php

namespace App\Services\Payment;

class CashOnDeliveryGateway implements PaymentGatewayInterface
{
    public function getIdentifier(): string
    {
        return 'cod';
    }

    public function authorize(array $orderData): array
    {
        return [
            'payment_status'  => 'unpaid',
            'record_status'   => 'pending',
            'transaction_ref' => 'COD-' . ($orderData['order_number'] ?? uniqid()),
            'paid_at'         => null,
            'payload'         => [
                'method' => 'Cash on Delivery',
                'note'   => 'Collect payment upon delivery.',
            ],
        ];
    }
}
