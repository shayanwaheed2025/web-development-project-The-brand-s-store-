<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePromotionsAndCouponsTables extends Migration
{
    public function up()
    {
        // 8. Coupons table
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'                => ['type' => 'VARCHAR', 'constraint' => 60],
            'description'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'discount_type'       => ['type' => 'ENUM', 'constraint' => ['percentage', 'fixed'], 'default' => 'percentage'],
            'discount_value'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'min_order_amount'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'max_discount_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'usage_limit'         => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'used_count'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'starts_at'           => ['type' => 'DATETIME', 'null' => true],
            'ends_at'             => ['type' => 'DATETIME', 'null' => true],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('coupons', true);

        // 9. Promotions / Banners table (Hero, Summer Clearance Sale, Campaigns)
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'               => ['type' => 'VARCHAR', 'constraint' => 180],
            'subtitle'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'badge_text'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'cta_text'            => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Shop Now'],
            'cta_url'             => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => '/shop?sale=1'],
            'banner_image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'placement'           => ['type' => 'ENUM', 'constraint' => ['hero', 'clearance_sale', 'mid_page'], 'default' => 'clearance_sale'],
            'discount_percentage' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'starts_at'           => ['type' => 'DATETIME', 'null' => true],
            'ends_at'             => ['type' => 'DATETIME', 'null' => true],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['placement', 'is_active']);
        $this->forge->createTable('promotions', true);
    }

    public function down()
    {
        $this->forge->dropTable('promotions', true);
        $this->forge->dropTable('coupons', true);
    }
}
