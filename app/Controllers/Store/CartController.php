<?php

namespace App\Controllers\Store;

use App\Models\CouponModel;

class CartController extends BaseStoreController
{
    public function index(): string
    {
        $summary = $this->cartService->getCartSummary(session()->get('applied_coupon_code'));

        return $this->render('store/cart', [
            'pageTitle' => 'Shopping Bag — ' . $this->brand->name,
            'summary'   => $summary,
        ]);
    }

    public function summary()
    {
        $summary = $this->cartService->getCartSummary(session()->get('applied_coupon_code'));

        return $this->response->setJSON(['success' => true, 'summary' => $summary]);
    }

    public function add()
    {
        $variantId = (int) $this->request->getPost('variant_id');
        $quantity  = max(1, (int) ($this->request->getPost('quantity') ?? 1));

        if ($variantId <= 0) {
            return $this->respondCart(['success' => false, 'message' => 'Please select a size and color first.'], 422);
        }

        $result = $this->cartService->addOrUpdateItem($variantId, $quantity, false);
        return $this->respondCart($result, $result['success'] ? 200 : 422);
    }

    public function update()
    {
        $cartItemId = (int) $this->request->getPost('cart_item_id');
        $quantity   = (int) $this->request->getPost('quantity');

        $result = $this->cartService->updateCartItemQuantity($cartItemId, $quantity);
        return $this->respondCart($result, $result['success'] ? 200 : 422);
    }

    public function remove()
    {
        $cartItemId = (int) $this->request->getPost('cart_item_id');
        $result     = $this->cartService->removeItem($cartItemId);

        return $this->respondCart($result, $result['success'] ? 200 : 422);
    }

    public function applyCoupon()
    {
        $code = strtoupper(trim((string) $this->request->getPost('coupon_code')));
        if ($code === '') {
            session()->remove('applied_coupon_code');
            $summary = $this->cartService->getCartSummary(null);
            return $this->respondCart(['success' => true, 'message' => 'Coupon removed.', 'summary' => $summary]);
        }

        $baseSummary = $this->cartService->getCartSummary(null);
        $eval        = (new CouponModel())->evaluateCode($code, (float) $baseSummary['subtotal']);

        if (! $eval['valid']) {
            return $this->respondCart(['success' => false, 'message' => $eval['message'], 'summary' => $baseSummary], 422);
        }

        session()->set('applied_coupon_code', $code);
        $summary = $this->cartService->getCartSummary($code);

        return $this->respondCart(['success' => true, 'message' => $eval['message'], 'summary' => $summary]);
    }

    protected function respondCart(array $result, int $statusCode = 200)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($statusCode)->setJSON($result);
        }

        return redirect()->back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
