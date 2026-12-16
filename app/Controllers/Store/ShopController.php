<?php

namespace App\Controllers\Store;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class ShopController extends BaseStoreController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $filters = [
            'q'         => $this->request->getGet('q'),
            'category'  => $this->request->getGet('category'),
            'gender'    => $this->request->getGet('gender'),
            'min_price' => $this->request->getGet('min_price'),
            'max_price' => $this->request->getGet('max_price'),
            'size'      => $this->request->getGet('size'),
            'sale'      => $this->request->getGet('sale'),
            'new'       => $this->request->getGet('new'),
            'sort'      => $this->request->getGet('sort') ?: 'newest',
        ];

        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = 12;
        $offset  = ($page - 1) * $perPage;

        $result     = $productModel->getCatalogProducts($filters, $perPage, $offset);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        if ($this->request->isAJAX()) {
            $cardsHtml = view('partials/product_grid', [
                'products' => $result['items'],
                'brand'    => $this->brand,
            ]);

            return $this->response->setJSON([
                'success'     => true,
                'html'        => $cardsHtml,
                'total'       => $result['total'],
                'page'        => $page,
                'total_pages' => $totalPages,
            ]);
        }

        return $this->render('store/shop', [
            'pageTitle'      => 'Shop Collection — ' . $this->brand->name,
            'products'       => $result['items'],
            'totalProducts'  => $result['total'],
            'currentPage'    => $page,
            'totalPages'     => $totalPages,
            'filters'        => $filters,
            'categories'     => $categoryModel->getActiveCategories(),
            'availableSizes' => $productModel->getDistinctAvailableSizes(),
        ]);
    }
}
