<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Brand & Storefront Configuration
 *
 * Centralizes brand identity, theme colors, currency, and shipping rules
 * so the store can be rebranded or tuned from one location.
 */
class Brand extends BaseConfig
{
    public string $name = "The Brand's Store";
    public string $shortName = 'TBS';
    public string $tagline = 'Tailored Essentials & Contemporary Apparel';
    public string $domain = 'thebrandsstore.com';

    // Contact & Support Information
    public string $email = 'concierge@thebrandsstore.com';
    public string $supportPhone = '+1 (800) 555-0194';
    public string $address = '420 Mercer Atelier Way, Suite 300, New York, NY 10013';
    public string $hours = 'Mon–Sat: 9:00 AM – 8:00 PM EST';

    // Logo Assets (relative to public/)
    public string $logoDark = 'assets/images/logo.svg';
    public string $logoLight = 'assets/images/logo-light.svg';
    public string $favicon = 'assets/images/favicon.svg';

    // Configurable Brand Palette (injected as CSS variables in layouts)
    public array $colors = [
        'primary'      => '#141416', // Obsidian Black
        'secondary'    => '#2B2B30', // Deep Charcoal
        'accent'       => '#C59B5F', // Champagne Gold
        'accent_hover' => '#B08547', // Warm Bronze
        'surface'      => '#FAF8F5', // Warm Ivory
        'surface_alt'  => '#F2EFEA', // Soft Linen
        'border'       => '#E5E0D8', // Sand Border
        'muted'        => '#6E6A63', // Warm Slate
    ];

    // Currency & Pricing Defaults
    public string $currencyCode = 'USD';
    public string $currencySymbol = '$';
    public float $shippingFee = 12.00;
    public float $freeShippingThreshold = 150.00;

    // Inventory Thresholds
    public int $defaultLowStockThreshold = 5;

    // Social Links
    public array $socials = [
        'instagram' => 'https://instagram.com/thebrandsstore',
        'facebook'  => 'https://facebook.com/thebrandsstore',
        'pinterest' => 'https://pinterest.com/thebrandsstore',
        'tiktok'    => 'https://tiktok.com/@thebrandsstore',
    ];

    public function __construct()
    {
        parent::__construct();

        $this->name                  = env('brand.name', $this->name);
        $this->domain                = env('brand.domain', $this->domain);
        $this->currencyCode          = env('brand.currencyCode', $this->currencyCode);
        $this->currencySymbol        = env('brand.currencySymbol', $this->currencySymbol);
        $this->shippingFee           = (float) env('brand.shippingFee', $this->shippingFee);
        $this->freeShippingThreshold = (float) env('brand.freeShippingThreshold', $this->freeShippingThreshold);
    }

    /**
     * Formats an amount using the configured currency symbol.
     */
    public function formatPrice(float $amount): string
    {
        return $this->currencySymbol . number_format($amount, 2);
    }
}
