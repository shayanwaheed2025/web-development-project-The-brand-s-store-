<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Prevent duplicate seeding if admins already exist
        if ($this->db->table('admins')->countAllResults() > 0) {
            return;
        }

        // 1. Default Administrator
        $this->db->table('admins')->insert([
            'name'          => 'Atelier Director',
            'email'         => 'admin@thebrandsstore.com',
            'password_hash' => password_hash('Admin@123456', PASSWORD_BCRYPT),
            'role'          => 'super_admin',
            'is_active'     => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $adminId = (int) $this->db->insertID();

        // 2. Demo Customers & Addresses
        $customersData = [
            [
                'full_name'     => 'Claire Bennett',
                'email'         => 'claire.bennett@example.com',
                'phone'         => '+1 212 555 0148',
                'password_hash' => password_hash('Customer@123', PASSWORD_BCRYPT),
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s', strtotime('-95 days')),
                'updated_at'    => $now,
            ],
            [
                'full_name'     => 'Daniel Mercer',
                'email'         => 'daniel.mercer@example.com',
                'phone'         => '+1 646 555 0182',
                'password_hash' => password_hash('Customer@123', PASSWORD_BCRYPT),
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s', strtotime('-45 days')),
                'updated_at'    => $now,
            ],
            [
                'full_name'     => 'Sophia Laurent',
                'email'         => 'sophia.laurent@example.com',
                'phone'         => '+1 310 555 0199',
                'password_hash' => password_hash('Customer@123', PASSWORD_BCRYPT),
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s', strtotime('-14 days')),
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('customers')->insertBatch($customersData);

        $claire = $this->db->table('customers')->where('email', 'claire.bennett@example.com')->get()->getRowArray();
        $daniel = $this->db->table('customers')->where('email', 'daniel.mercer@example.com')->get()->getRowArray();
        $sophia = $this->db->table('customers')->where('email', 'sophia.laurent@example.com')->get()->getRowArray();

        $this->db->table('customer_addresses')->insertBatch([
            [
                'customer_id'    => $claire['id'],
                'label'          => 'Home',
                'recipient_name' => 'Claire Bennett',
                'phone'          => '+1 212 555 0148',
                'address_line'   => '78 Crosby Street, Apt 4B',
                'city'           => 'New York',
                'postal_code'    => '10012',
                'is_default'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'customer_id'    => $daniel['id'],
                'label'          => 'Studio',
                'recipient_name' => 'Daniel Mercer',
                'phone'          => '+1 646 555 0182',
                'address_line'   => '215 Wythe Avenue, Suite 2',
                'city'           => 'Brooklyn',
                'postal_code'    => '11249',
                'is_default'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);

        // 3. Categories
        $categories = [
            ['name' => "Men's Clothing",   'slug' => 'mens-clothing',   'description' => 'Tailored menswear crafted from natural wool, linen, and heavyweight cotton.', 'sort_order' => 1, 'is_featured' => 1],
            ['name' => "Women's Clothing", 'slug' => 'womens-clothing', 'description' => 'Refined womenswear silhouettes balancing structure and fluid drape.',         'sort_order' => 2, 'is_featured' => 1],
            ['name' => 'T-Shirts',         'slug' => 't-shirts',        'description' => 'Supima and organic heavyweight jersey essentials.',                          'sort_order' => 3, 'is_featured' => 1],
            ['name' => 'Shirts',           'slug' => 'shirts',          'description' => 'Crisp linen, poplin, and silk button-down shirting.',                         'sort_order' => 4, 'is_featured' => 1],
            ['name' => 'Jeans',            'slug' => 'jeans',           'description' => 'Selvedge and vintage-wash architectural denim.',                             'sort_order' => 5, 'is_featured' => 1],
            ['name' => 'Trousers',         'slug' => 'trousers',        'description' => 'Pleated tailored wool and Italian cotton-twill trousers.',                   'sort_order' => 6, 'is_featured' => 1],
            ['name' => 'Hoodies',          'slug' => 'hoodies',         'description' => 'Structured loop-back French terry sweatshirts and hoodies.',                 'sort_order' => 7, 'is_featured' => 1],
            ['name' => 'Jackets',          'slug' => 'jackets',         'description' => 'Double-breasted overcoats, boucle jackets, and seasonal outerwear.',         'sort_order' => 8, 'is_featured' => 1],
            ['name' => 'Accessories',      'slug' => 'accessories',     'description' => 'Full-grain Italian leather goods and finishing accents.',                    'sort_order' => 9, 'is_featured' => 1],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $cat['is_active']  = 1;
            $cat['created_at'] = $now;
            $cat['updated_at'] = $now;
            $this->db->table('categories')->insert($cat);
            $catMap[$cat['slug']] = (int) $this->db->insertID();
        }

        // 4. Products, Images, and Variants
        $products = [
            [
                'category_slug'  => 'jackets',
                'name'           => 'Obsidian Cashmere-Wool Overcoat',
                'slug'           => 'obsidian-cashmere-wool-overcoat',
                'sku_prefix'     => 'TBS-OW-001',
                'gender_segment' => 'men',
                'short_desc'     => 'Double-breasted Italian virgin wool and cashmere overcoat with peak lapels.',
                'description'    => "Cut in a sharp architectural silhouette from a heavyweight 620gsm Italian virgin wool-cashmere blend, the Obsidian Overcoat delivers effortless warmth and structure. Finished with horn buttons, cupro lining, and interior welt pockets.",
                'base_price'     => 340.00,
                'discount_price' => null,
                'is_featured'    => 1,
                'is_new_arrival' => 1,
                'sales_count'    => 42,
                'image'          => 'uploads/products/obsidian-overcoat.jpg',
                'variants'       => [
                    ['size' => 'S',  'color_name' => 'Obsidian Black', 'color_hex' => '#141416', 'stock_qty' => 12],
                    ['size' => 'M',  'color_name' => 'Obsidian Black', 'color_hex' => '#141416', 'stock_qty' => 18],
                    ['size' => 'L',  'color_name' => 'Obsidian Black', 'color_hex' => '#141416', 'stock_qty' => 10],
                    ['size' => 'XL', 'color_name' => 'Charcoal',       'color_hex' => '#3A3A40', 'stock_qty' => 4], // low stock
                ],
            ],
            [
                'category_slug'  => 'shirts',
                'name'           => 'Champagne Mulberry Silk Blouse',
                'slug'           => 'champagne-mulberry-silk-blouse',
                'sku_prefix'     => 'TBS-WS-002',
                'gender_segment' => 'women',
                'short_desc'     => 'Fluid 19-momme mulberry silk button-down with concealed placket.',
                'description'    => "Woven from pure 19-momme mulberry silk with a gentle matte luster, this blouse drapes cleanly from shoulder to cuff. Designed with mother-of-pearl buttons and a softly curved hem for effortless tucking.",
                'base_price'     => 165.00,
                'discount_price' => 129.00,
                'is_featured'    => 1,
                'is_new_arrival' => 1,
                'sales_count'    => 58,
                'image'          => 'uploads/products/silk-blouse.jpg',
                'variants'       => [
                    ['size' => 'XS', 'color_name' => 'Champagne Ivory', 'color_hex' => '#F3EDE2', 'stock_qty' => 14],
                    ['size' => 'S',  'color_name' => 'Champagne Ivory', 'color_hex' => '#F3EDE2', 'stock_qty' => 20],
                    ['size' => 'M',  'color_name' => 'Champagne Ivory', 'color_hex' => '#F3EDE2', 'stock_qty' => 16],
                    ['size' => 'L',  'color_name' => 'Warm Sand',       'color_hex' => '#D6C5AE', 'stock_qty' => 8],
                ],
            ],
            [
                'category_slug'  => 't-shirts',
                'name'           => 'Mercer 280gsm Heavyweight Tee',
                'slug'           => 'mercer-heavyweight-tee',
                'sku_prefix'     => 'TBS-MT-003',
                'gender_segment' => 'men',
                'short_desc'     => 'Combed organic cotton jersey with dense ribbed collar.',
                'description'    => "Engineered from 280gsm combed organic cotton, the Mercer Tee holds a crisp boxy drape wash after wash. Ideal for standalone summer wear or refined layering.",
                'base_price'     => 58.00,
                'discount_price' => 34.00,
                'is_featured'    => 1,
                'is_new_arrival' => 0,
                'sales_count'    => 96,
                'image'          => 'uploads/products/heavyweight-tee.jpg',
                'variants'       => [
                    ['size' => 'S',  'color_name' => 'Slate Charcoal', 'color_hex' => '#3B3D42', 'stock_qty' => 25],
                    ['size' => 'M',  'color_name' => 'Slate Charcoal', 'color_hex' => '#3B3D42', 'stock_qty' => 30],
                    ['size' => 'L',  'color_name' => 'Slate Charcoal', 'color_hex' => '#3B3D42', 'stock_qty' => 22],
                    ['size' => 'M',  'color_name' => 'Optic Ivory',    'color_hex' => '#F6F4EF', 'stock_qty' => 19],
                ],
            ],
            [
                'category_slug'  => 'jeans',
                'name'           => 'Atelier Japanese Selvedge Jeans',
                'slug'           => 'atelier-japanese-selvedge-jeans',
                'sku_prefix'     => 'TBS-MJ-004',
                'gender_segment' => 'men',
                'short_desc'     => '13.5oz raw indigo selvedge denim in a tailored straight cut.',
                'description'    => "Loomed on vintage shuttle looms in Okayama, our signature 13.5oz selvedge denim molds to the wearer over time while maintaining clean tailored lines.",
                'base_price'     => 185.00,
                'discount_price' => null,
                'is_featured'    => 1,
                'is_new_arrival' => 0,
                'sales_count'    => 74,
                'image'          => 'uploads/products/selvedge-jeans.jpg',
                'variants'       => [
                    ['size' => '30', 'color_name' => 'Deep Indigo', 'color_hex' => '#1F2A44', 'stock_qty' => 15],
                    ['size' => '32', 'color_name' => 'Deep Indigo', 'color_hex' => '#1F2A44', 'stock_qty' => 20],
                    ['size' => '34', 'color_name' => 'Deep Indigo', 'color_hex' => '#1F2A44', 'stock_qty' => 14],
                    ['size' => '36', 'color_name' => 'Deep Indigo', 'color_hex' => '#1F2A44', 'stock_qty' => 3], // low stock
                ],
            ],
            [
                'category_slug'  => 'shirts',
                'name'           => 'Ivory Riviera Linen Shirt',
                'slug'           => 'ivory-riviera-linen-shirt',
                'sku_prefix'     => 'TBS-MS-005',
                'gender_segment' => 'men',
                'short_desc'     => 'Breathable Normandy flax linen tailored for warm-weather ease.',
                'description'    => "Spun from sustainably harvested Normandy flax and garment-washed for immediate softness, this linen shirt transitions effortlessly from daytime tailoring to evening dining.",
                'base_price'     => 120.00,
                'discount_price' => 60.00,
                'is_featured'    => 0,
                'is_new_arrival' => 0,
                'sales_count'    => 63,
                'image'          => 'uploads/products/linen-shirt.jpg',
                'variants'       => [
                    ['size' => 'S',  'color_name' => 'Natural Ivory', 'color_hex' => '#F5F1E8', 'stock_qty' => 14],
                    ['size' => 'M',  'color_name' => 'Natural Ivory', 'color_hex' => '#F5F1E8', 'stock_qty' => 24],
                    ['size' => 'L',  'color_name' => 'Natural Ivory', 'color_hex' => '#F5F1E8', 'stock_qty' => 18],
                    ['size' => 'XL', 'color_name' => 'Warm Stone',    'color_hex' => '#C9BFA9', 'stock_qty' => 11],
                ],
            ],
            [
                'category_slug'  => 'trousers',
                'name'           => 'Pleated Camel Tailored Trousers',
                'slug'           => 'pleated-camel-tailored-trousers',
                'sku_prefix'     => 'TBS-WT-006',
                'gender_segment' => 'women',
                'short_desc'     => 'High-waisted double-pleat wide trousers in fluid wool-crepe.',
                'description'    => "Designed with deep front pleats and an elongated wide leg, these high-waisted trousers flatter the silhouette while offering all-day movement.",
                'base_price'     => 175.00,
                'discount_price' => null,
                'is_featured'    => 1,
                'is_new_arrival' => 1,
                'sales_count'    => 51,
                'image'          => 'uploads/products/pleated-trousers.svg',
                'variants'       => [
                    ['size' => 'XS', 'color_name' => 'Warm Camel', 'color_hex' => '#B89773', 'stock_qty' => 10],
                    ['size' => 'S',  'color_name' => 'Warm Camel', 'color_hex' => '#B89773', 'stock_qty' => 16],
                    ['size' => 'M',  'color_name' => 'Warm Camel', 'color_hex' => '#B89773', 'stock_qty' => 14],
                    ['size' => 'L',  'color_name' => 'Obsidian',   'color_hex' => '#141416', 'stock_qty' => 9],
                ],
            ],
            [
                'category_slug'  => 'hoodies',
                'name'           => 'Structured Oatmeal French Terry Hoodie',
                'slug'           => 'structured-oatmeal-hoodie',
                'sku_prefix'     => 'TBS-UH-007',
                'gender_segment' => 'unisex',
                'short_desc'     => '480gsm brushed loopback fleece with double-lined architectural hood.',
                'description'    => "Crafted from 480gsm organic French terry, this elevated unisex hoodie eliminates drawstring clutter in favor of clean paneling and a structured double-layered hood.",
                'base_price'     => 135.00,
                'discount_price' => 95.00,
                'is_featured'    => 1,
                'is_new_arrival' => 1,
                'sales_count'    => 88,
                'image'          => 'uploads/products/cotton-hoodie.jpg',
                'variants'       => [
                    ['size' => 'S',  'color_name' => 'Heather Oatmeal', 'color_hex' => '#D8CFC2', 'stock_qty' => 17],
                    ['size' => 'M',  'color_name' => 'Heather Oatmeal', 'color_hex' => '#D8CFC2', 'stock_qty' => 22],
                    ['size' => 'L',  'color_name' => 'Heather Oatmeal', 'color_hex' => '#D8CFC2', 'stock_qty' => 19],
                    ['size' => 'XL', 'color_name' => 'Obsidian Black',  'color_hex' => '#141416', 'stock_qty' => 12],
                ],
            ],
            [
                'category_slug'  => 'jackets',
                'name'           => 'Cropped Ivory Boucle Jacket',
                'slug'           => 'cropped-ivory-boucle-jacket',
                'sku_prefix'     => 'TBS-WJ-008',
                'gender_segment' => 'women',
                'short_desc'     => 'Textured cotton-wool boucle jacket with brushed champagne hardware.',
                'description'    => "Tailored in textured ivory boucle tweed with bespoke brushed gold buttons and crisp patch pockets. Pairs effortlessly with denim or tailored trousers.",
                'base_price'     => 245.00,
                'discount_price' => null,
                'is_featured'    => 1,
                'is_new_arrival' => 1,
                'sales_count'    => 37,
                'image'          => 'uploads/products/boucle-jacket.jpg',
                'variants'       => [
                    ['size' => 'XS', 'color_name' => 'Ivory Cream', 'color_hex' => '#F4EFE6', 'stock_qty' => 8],
                    ['size' => 'S',  'color_name' => 'Ivory Cream', 'color_hex' => '#F4EFE6', 'stock_qty' => 14],
                    ['size' => 'M',  'color_name' => 'Ivory Cream', 'color_hex' => '#F4EFE6', 'stock_qty' => 11],
                    ['size' => 'L',  'color_name' => 'Ivory Cream', 'color_hex' => '#F4EFE6', 'stock_qty' => 4], // low stock
                ],
            ],
            [
                'category_slug'  => 't-shirts',
                'name'           => 'Espresso Ribbed Supima Tee',
                'slug'           => 'espresso-ribbed-supima-tee',
                'sku_prefix'     => 'TBS-WT-009',
                'gender_segment' => 'women',
                'short_desc'     => 'Fine-gauge micro-ribbed Supima cotton jersey in a sculpted fit.',
                'description'    => "Knit from extra-long-staple Supima cotton with subtle elastane recovery, this sculpted everyday tee keeps its clean neckline and soft sheen.",
                'base_price'     => 52.00,
                'discount_price' => 29.00,
                'is_featured'    => 0,
                'is_new_arrival' => 0,
                'sales_count'    => 69,
                'image'          => 'uploads/products/women-supima-tee.jpg',
                'variants'       => [
                    ['size' => 'XS', 'color_name' => 'Espresso', 'color_hex' => '#43302A', 'stock_qty' => 20],
                    ['size' => 'S',  'color_name' => 'Espresso', 'color_hex' => '#43302A', 'stock_qty' => 24],
                    ['size' => 'M',  'color_name' => 'Espresso', 'color_hex' => '#43302A', 'stock_qty' => 18],
                    ['size' => 'L',  'color_name' => 'Ivory',    'color_hex' => '#F6F4EF', 'stock_qty' => 15],
                ],
            ],
            [
                'category_slug'  => 'jeans',
                'name'           => 'High-Rise Vintage Wide Jeans',
                'slug'           => 'high-rise-vintage-wide-jeans',
                'sku_prefix'     => 'TBS-WJ-010',
                'gender_segment' => 'women',
                'short_desc'     => '12oz organic rigid denim with an effortless vintage wash.',
                'description'    => "Cut high on the waist with an elongated wide leg and low-impact mineral wash for soft drape and vintage character.",
                'base_price'     => 160.00,
                'discount_price' => null,
                'is_featured'    => 0,
                'is_new_arrival' => 1,
                'sales_count'    => 45,
                'image'          => 'uploads/products/wide-leg-jeans.jpg',
                'variants'       => [
                    ['size' => '26', 'color_name' => 'Vintage Blue', 'color_hex' => '#7C98B3', 'stock_qty' => 14],
                    ['size' => '28', 'color_name' => 'Vintage Blue', 'color_hex' => '#7C98B3', 'stock_qty' => 19],
                    ['size' => '30', 'color_name' => 'Vintage Blue', 'color_hex' => '#7C98B3', 'stock_qty' => 16],
                    ['size' => '32', 'color_name' => 'Vintage Blue', 'color_hex' => '#7C98B3', 'stock_qty' => 10],
                ],
            ],
            [
                'category_slug'  => 'trousers',
                'name'           => 'Italian Twill Stone Chinos',
                'slug'           => 'italian-twill-stone-chinos',
                'sku_prefix'     => 'TBS-MT-011',
                'gender_segment' => 'men',
                'short_desc'     => 'Slim-straight tailored chinos in brushed cotton-gabardine.',
                'description'    => "Tailored with hidden interior waist construction and clean side-entry pockets from fine Italian cotton twill.",
                'base_price'     => 140.00,
                'discount_price' => 98.00,
                'is_featured'    => 0,
                'is_new_arrival' => 0,
                'sales_count'    => 79,
                'image'          => 'uploads/products/chino-trousers.jpg',
                'variants'       => [
                    ['size' => '30', 'color_name' => 'Olive Stone', 'color_hex' => '#7A7967', 'stock_qty' => 15],
                    ['size' => '32', 'color_name' => 'Olive Stone', 'color_hex' => '#7A7967', 'stock_qty' => 21],
                    ['size' => '34', 'color_name' => 'Olive Stone', 'color_hex' => '#7A7967', 'stock_qty' => 17],
                    ['size' => '36', 'color_name' => 'Obsidian',    'color_hex' => '#141416', 'stock_qty' => 12],
                ],
            ],
            [
                'category_slug'  => 'accessories',
                'name'           => 'Atelier Full-Grain Leather Tote',
                'slug'           => 'atelier-full-grain-leather-tote',
                'sku_prefix'     => 'TBS-AC-012',
                'gender_segment' => 'unisex',
                'short_desc'     => 'Vegetable-tanned Italian calfskin tote with padded 16" sleeve.',
                'description'    => "Hand-finished in Florence from full-grain vegetable-tanned leather with reinforced rolled handles, brushed brass feet, and an interior zip compartment.",
                'base_price'     => 295.00,
                'discount_price' => 210.00,
                'is_featured'    => 1,
                'is_new_arrival' => 1,
                'sales_count'    => 54,
                'image'          => 'uploads/products/leather-tote.jpg',
                'variants'       => [
                    ['size' => 'One Size', 'color_name' => 'Cognac Tan',     'color_hex' => '#8B5A3C', 'stock_qty' => 11],
                    ['size' => 'One Size', 'color_name' => 'Obsidian Black', 'color_hex' => '#141416', 'stock_qty' => 9],
                ],
            ],
        ];

        $variantMap = [];
        foreach ($products as $idx => $p) {
            $productId = null;
            $this->db->table('products')->insert([
                'category_id'    => $catMap[$p['category_slug']],
                'name'           => $p['name'],
                'slug'           => $p['slug'],
                'sku_prefix'     => $p['sku_prefix'],
                'gender_segment' => $p['gender_segment'],
                'short_desc'     => $p['short_desc'],
                'description'    => $p['description'],
                'base_price'     => $p['base_price'],
                'discount_price' => $p['discount_price'],
                'is_featured'    => $p['is_featured'],
                'is_new_arrival' => $p['is_new_arrival'],
                'is_active'      => 1,
                'sales_count'    => $p['sales_count'],
                'created_at'     => date('Y-m-d H:i:s', strtotime('-' . (30 - $idx * 2) . ' days')),
                'updated_at'     => $now,
            ]);
            $productId = (int) $this->db->insertID();

            $this->db->table('product_images')->insert([
                'product_id' => $productId,
                'image_path' => $p['image'],
                'alt_text'   => $p['name'],
                'is_primary' => 1,
                'sort_order' => 1,
                'created_at' => $now,
            ]);

            foreach ($p['variants'] as $vIdx => $v) {
                $sku = $p['sku_prefix'] . '-' . strtoupper(str_replace(' ', '', $v['size'])) . '-' . ($vIdx + 1);
                $this->db->table('product_variants')->insert([
                    'product_id'          => $productId,
                    'size'                => $v['size'],
                    'color_name'          => $v['color_name'],
                    'color_hex'           => $v['color_hex'],
                    'sku'                 => $sku,
                    'stock_qty'           => $v['stock_qty'],
                    'low_stock_threshold' => 5,
                    'is_active'           => 1,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ]);
                $variantId = (int) $this->db->insertID();

                $this->db->table('stock_movements')->insert([
                    'variant_id' => $variantId,
                    'admin_id'   => $adminId,
                    'change_qty' => $v['stock_qty'],
                    'reason'     => 'initial_stock',
                    'notes'      => 'Initial catalog inventory',
                    'created_at' => $now,
                ]);

                if (! isset($variantMap[$p['slug']])) {
                    $variantMap[$p['slug']] = [
                        'product_id'   => $productId,
                        'product_name' => $p['name'],
                        'unit_price'   => $p['discount_price'] ?? $p['base_price'],
                        'variant_id'   => $variantId,
                        'size'         => $v['size'],
                        'color_name'   => $v['color_name'],
                    ];
                }
            }
        }

        // 5. Promotions & Banners
        $this->db->table('promotions')->insertBatch([
            [
                'title'               => 'Architectural Tailoring. Effortless Form.',
                'subtitle'            => "Discover The Brand's Store signature seasonal wardrobe crafted from natural Italian wools, mulberry silk, and organic heavyweight cotton.",
                'badge_text'          => 'NEW SEASON COLLECTION',
                'cta_text'            => 'Explore Collection',
                'cta_url'             => '/shop',
                'banner_image'        => 'uploads/banners/hero-campaign.jpg',
                'placement'           => 'hero',
                'discount_percentage' => 0.00,
                'starts_at'           => date('Y-m-d H:i:s', strtotime('-30 days')),
                'ends_at'             => date('Y-m-d H:i:s', strtotime('+180 days')),
                'is_active'           => 1,
                'sort_order'          => 1,
                'created_at'          => $now,
                'updated_at'          => $now,
            ],
            [
                'title'               => 'SUMMER CLEARANCE SALE – UP TO 50% OFF',
                'subtitle'            => 'Enjoy curated markdowns across Normandy linen shirts, heavyweight tees, French terry hoodies, and signature leather goods.',
                'badge_text'          => 'LIMITED SEASONAL EVENT',
                'cta_text'            => 'Shop Clearance Sale',
                'cta_url'             => '/shop?sale=1',
                'banner_image'        => 'uploads/banners/summer-clearance.jpg',
                'placement'           => 'clearance_sale',
                'discount_percentage' => 50.00,
                'starts_at'           => date('Y-m-d H:i:s', strtotime('-15 days')),
                'ends_at'             => date('Y-m-d H:i:s', strtotime('+90 days')),
                'is_active'           => 1,
                'sort_order'          => 1,
                'created_at'          => $now,
                'updated_at'          => $now,
            ],
        ]);

        // 6. Coupons
        $this->db->table('coupons')->insertBatch([
            [
                'code'                => 'SUMMER20',
                'description'         => '20% off orders over $75 during Summer Clearance',
                'discount_type'       => 'percentage',
                'discount_value'      => 20.00,
                'min_order_amount'    => 75.00,
                'max_discount_amount' => 100.00,
                'usage_limit'         => 500,
                'used_count'          => 12,
                'starts_at'           => date('Y-m-d H:i:s', strtotime('-15 days')),
                'ends_at'             => date('Y-m-d H:i:s', strtotime('+90 days')),
                'is_active'           => 1,
                'created_at'          => $now,
                'updated_at'          => $now,
            ],
            [
                'code'                => 'WELCOME15',
                'description'         => '$15 welcome credit on orders $100+',
                'discount_type'       => 'fixed',
                'discount_value'      => 15.00,
                'min_order_amount'    => 100.00,
                'max_discount_amount' => null,
                'usage_limit'         => 1000,
                'used_count'          => 5,
                'starts_at'           => date('Y-m-d H:i:s', strtotime('-60 days')),
                'ends_at'             => date('Y-m-d H:i:s', strtotime('+365 days')),
                'is_active'           => 1,
                'created_at'          => $now,
                'updated_at'          => $now,
            ],
        ]);

        // 7. Historical & Recent Orders (so Weekly, Monthly, Yearly charts use real DB records)
        $seedOrders = [
            ['days_ago' => 120, 'customer' => $claire, 'status' => 'Delivered',  'items' => [['obsidian-cashmere-wool-overcoat', 1], ['champagne-mulberry-silk-blouse', 1]]],
            ['days_ago' => 75,  'customer' => $daniel, 'status' => 'Delivered',  'items' => [['atelier-japanese-selvedge-jeans', 1], ['mercer-heavyweight-tee', 2]]],
            ['days_ago' => 38,  'customer' => $claire, 'status' => 'Delivered',  'items' => [['pleated-camel-tailored-trousers', 1], ['cropped-ivory-boucle-jacket', 1]]],
            ['days_ago' => 19,  'customer' => $sophia, 'status' => 'Delivered',  'items' => [['atelier-full-grain-leather-tote', 1], ['espresso-ribbed-supima-tee', 2]]],
            ['days_ago' => 10,  'customer' => $daniel, 'status' => 'Shipped',    'items' => [['italian-twill-stone-chinos', 1], ['ivory-riviera-linen-shirt', 2]]],
            ['days_ago' => 4,   'customer' => $claire, 'status' => 'Processing', 'items' => [['structured-oatmeal-hoodie', 2]]],
            ['days_ago' => 2,   'customer' => $sophia, 'status' => 'Confirmed',  'items' => [['high-rise-vintage-wide-jeans', 1], ['champagne-mulberry-silk-blouse', 1]]],
            ['days_ago' => 1,   'customer' => $daniel, 'status' => 'Pending',    'items' => [['obsidian-cashmere-wool-overcoat', 1]]],
        ];

        $deliveredOrderIdsBySlug = [];

        foreach ($seedOrders as $i => $so) {
            $orderDate = date('Y-m-d H:i:s', strtotime("-{$so['days_ago']} days"));
            $subtotal  = 0.00;
            $lineItems = [];

            foreach ($so['items'] as [$slug, $qty]) {
                $item      = $variantMap[$slug];
                $lineTotal = round($item['unit_price'] * $qty, 2);
                $subtotal += $lineTotal;
                $lineItems[] = [
                    'slug'       => $slug,
                    'item'       => $item,
                    'qty'        => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $shipping = $subtotal >= 150 ? 0.00 : 12.00;
            $total    = round($subtotal + $shipping, 2);
            $ordNum   = 'TBS-' . date('Ymd', strtotime($orderDate)) . '-' . str_pad((string) ($i + 101), 4, '0', STR_PAD_LEFT);

            $this->db->table('orders')->insert([
                'order_number'     => $ordNum,
                'idempotency_key'  => 'seed-' . ($i + 101) . '-' . md5($ordNum),
                'customer_id'      => $so['customer']['id'],
                'customer_name'    => $so['customer']['full_name'],
                'customer_email'   => $so['customer']['email'],
                'customer_phone'   => $so['customer']['phone'],
                'shipping_address' => '78 Crosby Street, Suite 4B',
                'city'             => 'New York',
                'postal_code'      => '10012',
                'payment_method'   => 'cod',
                'payment_status'   => $so['status'] === 'Delivered' ? 'paid' : 'unpaid',
                'order_status'     => $so['status'],
                'subtotal'         => $subtotal,
                'discount_amount'  => 0.00,
                'shipping_fee'     => $shipping,
                'total_amount'     => $total,
                'created_at'       => $orderDate,
                'updated_at'       => $orderDate,
            ]);
            $orderId = (int) $this->db->insertID();

            foreach ($lineItems as $li) {
                $this->db->table('order_items')->insert([
                    'order_id'        => $orderId,
                    'product_id'      => $li['item']['product_id'],
                    'variant_id'      => $li['item']['variant_id'],
                    'product_name'    => $li['item']['product_name'],
                    'size'            => $li['item']['size'],
                    'color_name'      => $li['item']['color_name'],
                    'quantity'        => $li['qty'],
                    'unit_price'      => $li['item']['unit_price'],
                    'discount_amount' => 0.00,
                    'line_total'      => $li['line_total'],
                    'created_at'      => $orderDate,
                ]);

                if ($so['status'] === 'Delivered') {
                    $deliveredOrderIdsBySlug[$li['slug']] = [
                        'order_id'    => $orderId,
                        'customer_id' => $so['customer']['id'],
                        'product_id'  => $li['item']['product_id'],
                    ];
                }
            }

            $this->db->table('payments')->insert([
                'order_id'        => $orderId,
                'gateway'         => 'cod',
                'transaction_ref' => 'COD-' . $ordNum,
                'amount'          => $total,
                'status'          => $so['status'] === 'Delivered' ? 'completed' : 'pending',
                'paid_at'         => $so['status'] === 'Delivered' ? $orderDate : null,
                'created_at'      => $orderDate,
                'updated_at'      => $orderDate,
            ]);
        }

        // 8. Verified Customer Reviews
        $reviewsSeed = [
            [
                'slug'    => 'obsidian-cashmere-wool-overcoat',
                'rating'  => 5,
                'title'   => 'Impeccable drape and warmth',
                'comment' => 'The wool-cashmere weight feels genuinely substantial and the shoulder line sits like bespoke tailoring. Easily my favorite winter piece.',
            ],
            [
                'slug'    => 'champagne-mulberry-silk-blouse',
                'rating'  => 5,
                'title'   => 'Effortless luxury silk',
                'comment' => 'Beautiful subtle sheen without looking shiny. Pairs seamlessly with tailored trousers for work and denim on weekends.',
            ],
            [
                'slug'    => 'atelier-japanese-selvedge-jeans',
                'rating'  => 5,
                'title'   => 'True selvedge craftsmanship',
                'comment' => 'Heavyweight denim that softened after two wears while keeping a crisp straight leg. Worth every dollar.',
            ],
            [
                'slug'    => 'atelier-full-grain-leather-tote',
                'rating'  => 5,
                'title'   => 'Structured everyday carryall',
                'comment' => 'Fits my 16-inch laptop with room to spare and still stands upright on its brass feet. Rich leather aroma.',
            ],
        ];

        foreach ($reviewsSeed as $rev) {
            if (isset($deliveredOrderIdsBySlug[$rev['slug']])) {
                $ref = $deliveredOrderIdsBySlug[$rev['slug']];
                $this->db->table('reviews')->insert([
                    'product_id'           => $ref['product_id'],
                    'customer_id'          => $ref['customer_id'],
                    'order_id'             => $ref['order_id'],
                    'rating'               => $rev['rating'],
                    'title'                => $rev['title'],
                    'comment'              => $rev['comment'],
                    'is_verified_purchase' => 1,
                    'status'               => 'approved',
                    'created_at'           => date('Y-m-d H:i:s', strtotime('-5 days')),
                    'updated_at'           => $now,
                ]);
            }
        }

        // 9. Sample Complaint & Admin Response
        $this->db->table('complaints')->insert([
            'ticket_number' => 'CMP-2026-1001',
            'customer_id'   => $daniel['id'],
            'order_number'  => 'TBS-' . date('Ymd', strtotime('-10 days')) . '-0105',
            'category'      => 'Sizing/Fit',
            'contact_name'  => $daniel['full_name'],
            'contact_email' => $daniel['email'],
            'contact_phone' => $daniel['phone'],
            'description'   => 'I would like to exchange my Linen Shirt size L for size M if available.',
            'status'        => 'In Progress',
            'created_at'    => date('Y-m-d H:i:s', strtotime('-3 days')),
            'updated_at'    => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);
        $complaintId = (int) $this->db->insertID();

        $this->db->table('complaint_responses')->insert([
            'complaint_id' => $complaintId,
            'admin_id'     => $adminId,
            'sender_type'  => 'admin',
            'message'      => 'Hello Daniel, we have reserved size M in Natural Ivory for you and sent a prepaid return exchange label to your email.',
            'created_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);

        // 10. Newsletter Subscribers
        $this->db->table('newsletter_subscribers')->insertBatch([
            ['email' => 'claire.bennett@example.com', 'status' => 'subscribed', 'subscribed_at' => $now],
            ['email' => 'editorial@fashionpress.example', 'status' => 'subscribed', 'subscribed_at' => $now],
        ]);
    }
}
