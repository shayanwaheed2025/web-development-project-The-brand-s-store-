<?php

namespace App\Controllers\Store;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Services\CartService;
use Config\Brand;

class BaseStoreController extends BaseController
{
    protected Brand $brand;
    protected CartService $cartService;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->brand       = config(Brand::class);
        $this->cartService = new CartService();
    }

    protected function render(string $view, array $data = []): string
    {
        $session       = session();
        $categoryModel = new CategoryModel();
        $cartSummary   = $this->cartService->getCartSummary($session->get('applied_coupon_code'));

        $shared = [
            'brand'            => $this->brand,
            'navCategories'    => $categoryModel->getActiveCategories(),
            'cartCount'        => $cartSummary['item_count'],
            'cartSummary'      => $cartSummary,
            'customerLoggedIn' => (bool) $session->get('customer_logged_in'),
            'customerName'     => (string) ($session->get('customer_name') ?? ''),
            'pageTitle'        => $data['pageTitle'] ?? $this->brand->name,
        ];

        return view($view, array_merge($shared, $data));
    }
}
