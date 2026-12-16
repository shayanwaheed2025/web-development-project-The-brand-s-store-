<?php

namespace App\Controllers\Store;

use App\Models\CategoryModel;
use App\Models\NewsletterModel;
use App\Models\ProductModel;
use App\Models\PromotionModel;
use App\Models\ReviewModel;

class HomeController extends BaseStoreController
{
    public function index(): string
    {
        $productModel   = new ProductModel();
        $categoryModel  = new CategoryModel();
        $promotionModel = new PromotionModel();
        $reviewModel    = new ReviewModel();

        $heroBanners      = $promotionModel->getActiveByPlacement('hero');
        $clearanceBanners = $promotionModel->getActiveByPlacement('clearance_sale');

        $featured    = $productModel->getCatalogProducts(['featured' => 1], 8, 0)['items'];
        $newArrivals = $productModel->getCatalogProducts(['new' => 1, 'sort' => 'newest'], 8, 0)['items'];
        $bestSellers = $productModel->getCatalogProducts(['sort' => 'popularity'], 8, 0)['items'];
        $discounted  = $productModel->getCatalogProducts(['sale' => 1], 8, 0)['items'];

        return $this->render('store/home', [
            'pageTitle'          => $this->brand->name . ' — ' . $this->brand->tagline,
            'heroBanner'         => $heroBanners[0] ?? null,
            'clearanceBanner'    => $clearanceBanners[0] ?? null,
            'featuredProducts'   => $featured,
            'newArrivals'        => $newArrivals,
            'bestSellers'        => $bestSellers,
            'discountedProducts' => $discounted,
            'featuredCategories' => $categoryModel->getActiveCategories(true),
            'customerReviews'    => $reviewModel->getHomepageTestimonials(6),
        ]);
    }

    public function subscribeNewsletter()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Please provide a valid email address.',
                ]);
            }
            return redirect()->back()->with('error', 'Please provide a valid email address.');
        }

        $model    = new NewsletterModel();
        $existing = $model->where('email', $email)->first();

        if ($existing) {
            if ($existing['status'] !== 'subscribed') {
                $model->update($existing['id'], ['status' => 'subscribed', 'subscribed_at' => date('Y-m-d H:i:s')]);
            }
            $msg = 'You are subscribed to our private style dispatches.';
        } else {
            $model->insert([
                'email'         => $email,
                'status'        => 'subscribed',
                'subscribed_at' => date('Y-m-d H:i:s'),
            ]);
            $msg = 'Thank you for subscribing to ' . $this->brand->name . '.';
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }
}
