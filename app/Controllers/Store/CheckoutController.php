<?php

namespace App\Controllers\Store;

use App\Models\CustomerAddressModel;
use App\Models\CustomerModel;
use App\Models\OrderModel;
use App\Services\OrderService;

class CheckoutController extends BaseStoreController
{
    public function index()
    {
        $session    = session();
        $couponCode = $session->get('applied_coupon_code');

        $buyNowVariantId = (int) ($this->request->getGet('buy_now_variant') ?? 0);
        $buyNowQty       = max(1, (int) ($this->request->getGet('qty') ?? 1));

        if ($buyNowVariantId > 0) {
            $summary = $this->cartService->getBuyNowSummary($buyNowVariantId, $buyNowQty, $couponCode);
            if (! $summary) {
                return redirect()->to('/shop')->with('error', 'Selected product option is no longer available.');
            }
            if ($buyNowQty > $summary['items'][0]['stock_qty']) {
                return redirect()->back()->with('error', 'Requested quantity exceeds available stock.');
            }
        } else {
            $summary = $this->cartService->getCartSummary($couponCode);
            if (empty($summary['items'])) {
                return redirect()->to('/cart')->with('error', 'Your shopping bag is empty.');
            }
        }

        $customer  = null;
        $addresses = [];
        if ($session->get('customer_logged_in')) {
            $cid       = (int) $session->get('customer_id');
            $customer  = (new CustomerModel())->find($cid);
            $addresses = (new CustomerAddressModel())->forCustomer($cid);
        }

        return $this->render('store/checkout', [
            'pageTitle'       => 'Checkout — ' . $this->brand->name,
            'summary'         => $summary,
            'buyNowVariantId' => $buyNowVariantId,
            'buyNowQty'       => $buyNowQty,
            'customer'        => $customer,
            'addresses'       => $addresses,
            'idempotencyKey'  => bin2hex(random_bytes(16)),
        ]);
    }

    public function placeOrder()
    {
        $rules = [
            'customer_name'    => 'required|min_length[2]|max_length[120]',
            'customer_email'   => 'required|valid_email|max_length[191]',
            'customer_phone'   => 'required|min_length[7]|max_length[30]',
            'shipping_address' => 'required|min_length[5]|max_length[255]',
            'city'             => 'required|min_length[2]|max_length[100]',
            'postal_code'      => 'required|min_length[3]|max_length[30]',
            'payment_method'   => 'required|in_list[cod]',
            'idempotency_key'  => 'required|min_length[10]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $session    = session();
        $customerId = $session->get('customer_logged_in') ? (int) $session->get('customer_id') : null;
        $payload    = $this->request->getPost();

        $result = (new OrderService())->placeOrder($payload, $customerId);

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        $order = $result['order'];
        $session->set('last_order_number', $order['order_number']);

        return redirect()->to('/order/confirmation/' . $order['order_number'])
            ->with('success', 'Thank you! Your order ' . $order['order_number'] . ' has been confirmed.');
    }

    public function confirmation(string $orderNumber)
    {
        $session = session();
        $order   = (new OrderModel())->where('order_number', $orderNumber)->first();

        if (! $order) {
            return redirect()->to('/shop')->with('error', 'Order not found.');
        }

        $customerId = $session->get('customer_logged_in') ? (int) $session->get('customer_id') : null;
        $isAllowed  = ($session->get('last_order_number') === $orderNumber)
            || ($customerId !== null && (int) $order['customer_id'] === $customerId);

        if (! $isAllowed) {
            return redirect()->to('/login')->with('error', 'Please sign in to view your order details.');
        }

        $details = (new OrderModel())->findWithDetails((int) $order['id']);

        return $this->render('store/order_confirmation', [
            'pageTitle' => 'Order Confirmed #' . $order['order_number'] . ' — ' . $this->brand->name,
            'order'     => $details,
        ]);
    }
}
