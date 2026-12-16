<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersAndCartTables extends Migration
{
    public function up()
    {
        // 10. Orders table
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_number'     => ['type' => 'VARCHAR', 'constraint' => 40],
            'idempotency_key'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'customer_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'coupon_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_name'    => ['type' => 'VARCHAR', 'constraint' => 120],
            'customer_email'   => ['type' => 'VARCHAR', 'constraint' => 191],
            'customer_phone'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'shipping_address' => ['type' => 'VARCHAR', 'constraint' => 255],
            'city'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'postal_code'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'payment_method'   => ['type' => 'ENUM', 'constraint' => ['cod', 'online'], 'default' => 'cod'],
            'payment_status'   => ['type' => 'ENUM', 'constraint' => ['unpaid', 'paid', 'refunded'], 'default' => 'unpaid'],
            'order_status'     => ['type' => 'ENUM', 'constraint' => ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'], 'default' => 'Pending'],
            'subtotal'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'discount_amount'  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'shipping_fee'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'total_amount'     => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_number');
        $this->forge->addUniqueKey('idempotency_key');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('order_status');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('coupon_id', 'coupons', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('orders', true);

        // 11. Order Items table
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'variant_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'product_name'    => ['type' => 'VARCHAR', 'constraint' => 180],
            'size'            => ['type' => 'VARCHAR', 'constraint' => 20],
            'color_name'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'quantity'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'unit_price'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'discount_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'line_total'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('variant_id', 'product_variants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('order_items', true);

        // 12. Payments table
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'gateway'         => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'cod'],
            'transaction_ref' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'amount'          => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'status'          => ['type' => 'ENUM', 'constraint' => ['pending', 'completed', 'failed', 'refunded'], 'default' => 'pending'],
            'payload_json'    => ['type' => 'TEXT', 'null' => true],
            'paid_at'         => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);

        // 13. Cart Items table (persists both session & logged-in customer carts)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'session_id'  => ['type' => 'VARCHAR', 'constraint' => 128],
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'product_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'variant_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantity'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('session_id');
        $this->forge->addKey('customer_id');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('variant_id', 'product_variants', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('cart_items', true);

        // 14. Stock Movements audit log
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'variant_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'admin_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'change_qty' => ['type' => 'INT', 'constraint' => 11],
            'reason'     => ['type' => 'ENUM', 'constraint' => ['initial_stock', 'order_placed', 'order_cancelled', 'manual_adjustment'], 'default' => 'manual_adjustment'],
            'notes'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('variant_id');
        $this->forge->addKey('order_id');
        $this->forge->addForeignKey('variant_id', 'product_variants', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('admin_id', 'admins', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('stock_movements', true);
    }

    public function down()
    {
        $this->forge->dropTable('stock_movements', true);
        $this->forge->dropTable('cart_items', true);
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
    }
}
