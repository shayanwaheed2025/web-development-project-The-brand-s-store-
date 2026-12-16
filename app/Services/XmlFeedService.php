<?php

namespace App\Services;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use Config\Brand;
use DOMDocument;

/**
 * Generates well-formed XML documents for SEO sitemap, product catalog exchange feeds,
 * and structured administrative sales/order XML exports.
 */
class XmlFeedService
{
    protected Brand $brand;

    public function __construct()
    {
        $this->brand = config(Brand::class);
    }

    public function buildSitemapXml(): string
    {
        $dom               = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($urlset);

        $staticPaths = ['', 'shop', 'shop?sale=1', 'shop?new=1', 'contact', 'faq', 'complaints'];
        foreach ($staticPaths as $path) {
            $url = $dom->createElement('url');
            $url->appendChild($dom->createElement('loc', htmlspecialchars(base_url($path), ENT_XML1)));
            $url->appendChild($dom->createElement('changefreq', 'daily'));
            $url->appendChild($dom->createElement('priority', $path === '' ? '1.0' : '0.8'));
            $urlset->appendChild($url);
        }

        $categories = (new CategoryModel())->getActiveCategories();
        foreach ($categories as $cat) {
            $url = $dom->createElement('url');
            $url->appendChild($dom->createElement('loc', htmlspecialchars(base_url('shop?category=' . $cat['slug']), ENT_XML1)));
            $url->appendChild($dom->createElement('changefreq', 'weekly'));
            $url->appendChild($dom->createElement('priority', '0.7'));
            $urlset->appendChild($url);
        }

        $catalog = (new ProductModel())->getCatalogProducts([], 500, 0);
        foreach ($catalog['items'] as $product) {
            $url = $dom->createElement('url');
            $url->appendChild($dom->createElement('loc', htmlspecialchars(base_url('product/' . $product['slug']), ENT_XML1)));
            $url->appendChild($dom->createElement('lastmod', date('Y-m-d', strtotime($product['updated_at'] ?? 'now'))));
            $url->appendChild($dom->createElement('changefreq', 'weekly'));
            $url->appendChild($dom->createElement('priority', '0.9'));
            $urlset->appendChild($url);
        }

        return $dom->saveXML();
    }

    /**
     * Structured RSS 2.0 / Google Shopping-compatible XML product feed for external data exchange.
     */
    public function buildProductFeedXml(): string
    {
        $dom               = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $rss = $dom->createElement('rss');
        $rss->setAttribute('version', '2.0');
        $rss->setAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
        $dom->appendChild($rss);

        $channel = $dom->createElement('channel');
        $channel->appendChild($dom->createElement('title', htmlspecialchars($this->brand->name, ENT_XML1)));
        $channel->appendChild($dom->createElement('link', htmlspecialchars(base_url(), ENT_XML1)));
        $channel->appendChild($dom->createElement('description', htmlspecialchars($this->brand->tagline, ENT_XML1)));
        $rss->appendChild($channel);

        $catalog = (new ProductModel())->getCatalogProducts([], 500, 0);
        foreach ($catalog['items'] as $p) {
            $item = $dom->createElement('item');
            $item->appendChild($dom->createElement('g:id', (string) $p['id']));
            $item->appendChild($dom->createElement('g:title', htmlspecialchars($p['name'], ENT_XML1)));
            $item->appendChild($dom->createElement('g:description', htmlspecialchars($p['short_desc'] ?: $p['description'], ENT_XML1)));
            $item->appendChild($dom->createElement('g:link', htmlspecialchars(base_url('product/' . $p['slug']), ENT_XML1)));
            $item->appendChild($dom->createElement('g:image_link', htmlspecialchars(base_url($p['primary_image']), ENT_XML1)));
            $item->appendChild($dom->createElement('g:availability', $p['total_stock'] > 0 ? 'in_stock' : 'out_of_stock'));
            $item->appendChild($dom->createElement('g:price', number_format((float) $p['base_price'], 2, '.', '') . ' ' . $this->brand->currencyCode));
            if ($p['has_discount']) {
                $item->appendChild($dom->createElement('g:sale_price', number_format((float) $p['effective_price'], 2, '.', '') . ' ' . $this->brand->currencyCode));
            }
            $item->appendChild($dom->createElement('g:brand', htmlspecialchars($this->brand->name, ENT_XML1)));
            $item->appendChild($dom->createElement('g:product_type', htmlspecialchars($p['category_name'], ENT_XML1)));
            $channel->appendChild($item);
        }

        return $dom->saveXML();
    }

    /**
     * Generates a structured XML export of orders and line items for accounting/ERP exchange.
     */
    public function buildOrdersReportXml(array $orders, string $periodLabel = 'custom'): string
    {
        $dom               = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $root = $dom->createElement('salesReport');
        $root->setAttribute('brand', $this->brand->name);
        $root->setAttribute('currency', $this->brand->currencyCode);
        $root->setAttribute('period', $periodLabel);
        $root->setAttribute('generatedAt', date('c'));
        $dom->appendChild($root);

        $ordersNode = $dom->createElement('orders');
        $ordersNode->setAttribute('count', (string) count($orders));
        $root->appendChild($ordersNode);

        $db = db_connect();

        foreach ($orders as $o) {
            $orderNode = $dom->createElement('order');
            $orderNode->setAttribute('number', $o['order_number']);
            $orderNode->setAttribute('status', $o['order_status']);
            $orderNode->appendChild($dom->createElement('createdAt', $o['created_at']));
            $orderNode->appendChild($dom->createElement('customerName', htmlspecialchars($o['customer_name'], ENT_XML1)));
            $orderNode->appendChild($dom->createElement('customerEmail', htmlspecialchars($o['customer_email'], ENT_XML1)));
            $orderNode->appendChild($dom->createElement('paymentMethod', $o['payment_method']));
            $orderNode->appendChild($dom->createElement('paymentStatus', $o['payment_status']));
            $orderNode->appendChild($dom->createElement('subtotal', number_format((float) $o['subtotal'], 2, '.', '')));
            $orderNode->appendChild($dom->createElement('discount', number_format((float) $o['discount_amount'], 2, '.', '')));
            $orderNode->appendChild($dom->createElement('shippingFee', number_format((float) $o['shipping_fee'], 2, '.', '')));
            $orderNode->appendChild($dom->createElement('totalRevenue', number_format((float) $o['total_amount'], 2, '.', '')));

            $itemsNode = $dom->createElement('items');
            $items     = $db->table('order_items')->where('order_id', $o['id'])->get()->getResultArray();
            foreach ($items as $it) {
                $itemNode = $dom->createElement('item');
                $itemNode->appendChild($dom->createElement('name', htmlspecialchars($it['product_name'], ENT_XML1)));
                $itemNode->appendChild($dom->createElement('size', htmlspecialchars($it['size'], ENT_XML1)));
                $itemNode->appendChild($dom->createElement('color', htmlspecialchars($it['color_name'], ENT_XML1)));
                $itemNode->appendChild($dom->createElement('quantity', (string) $it['quantity']));
                $itemNode->appendChild($dom->createElement('unitPrice', number_format((float) $it['unit_price'], 2, '.', '')));
                $itemNode->appendChild($dom->createElement('lineTotal', number_format((float) $it['line_total'], 2, '.', '')));
                $itemsNode->appendChild($itemNode);
            }
            $orderNode->appendChild($itemsNode);
            $ordersNode->appendChild($orderNode);
        }

        return $dom->saveXML();
    }
}
