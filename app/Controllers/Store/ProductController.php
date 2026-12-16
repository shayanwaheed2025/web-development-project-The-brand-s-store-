<?php

namespace App\Controllers\Store;

use App\Models\ProductModel;
use App\Models\ReviewModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseStoreController
{
    public function show(string $slug): string
    {
        $productModel = new ProductModel();
        $reviewModel  = new ReviewModel();

        $product = $productModel->findDetailedBySlug($slug);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        $reviews     = $reviewModel->getApprovedForProduct((int) $product['id']);
        $ratingSum   = array_sum(array_column($reviews, 'rating'));
        $reviewCount = count($reviews);
        $avgRating   = $reviewCount > 0 ? round($ratingSum / $reviewCount, 1) : 0.0;

        $session          = session();
        $eligibleOrderId  = null;
        if ($session->get('customer_logged_in')) {
            $eligibleOrderId = $reviewModel->findEligibleDeliveredOrder(
                (int) $session->get('customer_id'),
                (int) $product['id']
            );
        }

        $relatedRaw = $productModel->getCatalogProducts(['category' => $product['category_slug']], 5, 0)['items'];
        $related    = array_values(array_filter($relatedRaw, static fn ($item) => (int) $item['id'] !== (int) $product['id']));
        $related    = array_slice($related, 0, 4);

        return $this->render('store/product_detail', [
            'pageTitle'       => $product['name'] . ' — ' . $this->brand->name,
            'product'         => $product,
            'reviews'         => $reviews,
            'reviewCount'     => $reviewCount,
            'avgRating'       => $avgRating,
            'eligibleOrderId' => $eligibleOrderId,
            'relatedProducts' => $related,
        ]);
    }

    public function submitReview(int $productId)
    {
        $session = session();
        if (! $session->get('customer_logged_in')) {
            return redirect()->to('/login')->with('error', 'Please sign in to submit a verified purchase review.');
        }

        $customerId = (int) $session->get('customer_id');
        $reviewModel = new ReviewModel();
        $orderId     = $reviewModel->findEligibleDeliveredOrder($customerId, $productId);

        if ($orderId === null) {
            return redirect()->back()->with('error', 'Only customers with a delivered purchase of this product can submit a verified review.');
        }

        $rules = [
            'rating'  => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'title'   => 'required|min_length[3]|max_length[150]',
            'comment' => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $reviewModel->insert([
            'product_id'           => $productId,
            'customer_id'          => $customerId,
            'order_id'             => $orderId,
            'rating'               => (int) $this->request->getPost('rating'),
            'title'                => trim((string) $this->request->getPost('title')),
            'comment'              => trim((string) $this->request->getPost('comment')),
            'is_verified_purchase' => 1,
            'status'               => 'pending',
        ]);

        return redirect()->back()->with('success', 'Thank you! Your verified review has been submitted for moderation.');
    }
}
