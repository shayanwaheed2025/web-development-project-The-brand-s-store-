<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------------
// Customer-Facing Storefront Routes
// --------------------------------------------------------------------------
$routes->get('/', 'Store\HomeController::index');
$routes->post('newsletter/subscribe', 'Store\HomeController::subscribeNewsletter');

$routes->get('shop', 'Store\ShopController::index');
$routes->get('product/(:segment)', 'Store\ProductController::show/$1');
$routes->post('product/(:num)/review', 'Store\ProductController::submitReview/$1');

$routes->get('cart', 'Store\CartController::index');
$routes->get('cart/summary', 'Store\CartController::summary');
$routes->post('cart/add', 'Store\CartController::add');
$routes->post('cart/update', 'Store\CartController::update');
$routes->post('cart/remove', 'Store\CartController::remove');
$routes->post('cart/apply-coupon', 'Store\CartController::applyCoupon');

$routes->get('checkout', 'Store\CheckoutController::index');
$routes->post('checkout/place-order', 'Store\CheckoutController::placeOrder');
$routes->get('order/confirmation/(:segment)', 'Store\CheckoutController::confirmation/$1');

// Customer Authentication
$routes->get('login', 'Store\AuthController::loginForm');
$routes->post('login', 'Store\AuthController::login');
$routes->get('register', 'Store\AuthController::registerForm');
$routes->post('register', 'Store\AuthController::register');
$routes->post('logout', 'Store\AuthController::logout');

// Support, Contact, FAQ & Complaints
$routes->get('contact', 'Store\SupportController::contact');
$routes->post('contact', 'Store\SupportController::submitContact');
$routes->get('faq', 'Store\SupportController::faq');
$routes->get('complaints', 'Store\SupportController::complaints');
$routes->post('complaints', 'Store\SupportController::submitComplaint');

// XML Feeds (SEO Sitemap & Product Catalog Exchange)
$routes->get('sitemap.xml', 'Store\FeedController::sitemap');
$routes->get('feeds/products.xml', 'Store\FeedController::products');

// Authenticated Customer Account Routes
$routes->group('account', ['filter' => 'customerAuth'], static function ($routes) {
    $routes->get('/', 'Store\AccountController::index');
    $routes->post('profile', 'Store\AccountController::updateProfile');
    $routes->post('password', 'Store\AccountController::changePassword');
    $routes->post('addresses', 'Store\AccountController::addAddress');
    $routes->post('addresses/delete/(:num)', 'Store\AccountController::deleteAddress/$1');
    $routes->get('orders/(:segment)', 'Store\AccountController::orderDetail/$1');
});

// --------------------------------------------------------------------------
// Admin Authentication Routes
// --------------------------------------------------------------------------
$routes->get('admin/login', 'Admin\AuthController::loginForm');
$routes->post('admin/login', 'Admin\AuthController::login');

// --------------------------------------------------------------------------
// Protected Admin Dashboard Routes
// --------------------------------------------------------------------------
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('analytics/data', 'Admin\DashboardController::analyticsData');
    $routes->post('logout', 'Admin\AuthController::logout');

    // Products
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/edit/(:num)', 'Admin\ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'Admin\ProductController::delete/$1');
    $routes->post('products/images/delete/(:num)', 'Admin\ProductController::deleteImage/$1');
    $routes->post('products/images/primary/(:num)', 'Admin\ProductController::setPrimaryImage/$1');

    // Categories
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // Orders
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:num)', 'Admin\OrderController::show/$1');
    $routes->post('orders/(:num)/status', 'Admin\OrderController::updateStatus/$1');
    $routes->get('orders/(:num)/invoice', 'Admin\OrderController::invoice/$1');
    $routes->get('orders/(:num)/xml', 'Admin\OrderController::exportXml/$1');

    // Customers
    $routes->get('customers', 'Admin\CustomerController::index');
    $routes->get('customers/(:num)', 'Admin\CustomerController::show/$1');
    $routes->post('customers/(:num)/toggle', 'Admin\CustomerController::toggleStatus/$1');

    // Inventory
    $routes->get('inventory', 'Admin\InventoryController::index');
    $routes->post('inventory/adjust/(:num)', 'Admin\InventoryController::adjust/$1');

    // Reports & Data Exports
    $routes->get('reports', 'Admin\ReportController::index');
    $routes->get('reports/export-csv', 'Admin\ReportController::exportCsv');
    $routes->get('reports/export-xml', 'Admin\ReportController::exportXml');

    // Promotions & Coupons
    $routes->get('promotions', 'Admin\PromotionController::index');
    $routes->post('promotions/banner', 'Admin\PromotionController::saveBanner');
    $routes->post('promotions/banner/delete/(:num)', 'Admin\PromotionController::deleteBanner/$1');
    $routes->post('promotions/coupon', 'Admin\PromotionController::saveCoupon');
    $routes->post('promotions/coupon/delete/(:num)', 'Admin\PromotionController::deleteCoupon/$1');

    // Reviews & Complaints
    $routes->get('reviews', 'Admin\EngagementController::reviews');
    $routes->post('reviews/(:num)/status', 'Admin\EngagementController::updateReviewStatus/$1');
    $routes->post('reviews/(:num)/delete', 'Admin\EngagementController::deleteReview/$1');
    $routes->get('complaints', 'Admin\EngagementController::complaints');
    $routes->post('complaints/(:num)/respond', 'Admin\EngagementController::respondComplaint/$1');
});
