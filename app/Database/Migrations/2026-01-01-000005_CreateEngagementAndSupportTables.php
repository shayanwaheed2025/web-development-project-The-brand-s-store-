<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEngagementAndSupportTables extends Migration
{
    public function up()
    {
        // 15. Product Reviews (verified purchase gated)
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rating'               => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
            'title'                => ['type' => 'VARCHAR', 'constraint' => 150],
            'comment'              => ['type' => 'TEXT'],
            'is_verified_purchase' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'status'               => ['type' => 'ENUM', 'constraint' => ['pending', 'approved', 'rejected'], 'default' => 'pending'],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['product_id', 'status']);
        $this->forge->addUniqueKey(['product_id', 'customer_id', 'order_id']);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reviews', true);

        // 16. Customer Complaints
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ticket_number' => ['type' => 'VARCHAR', 'constraint' => 40],
            'customer_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'order_number'  => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'category'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'contact_name'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'contact_email' => ['type' => 'VARCHAR', 'constraint' => 191],
            'contact_phone' => ['type' => 'VARCHAR', 'constraint' => 30],
            'description'   => ['type' => 'TEXT'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Open', 'In Progress', 'Resolved', 'Closed'], 'default' => 'Open'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ticket_number');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('complaints', true);

        // 17. Complaint Responses thread
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'complaint_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'admin_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sender_type'  => ['type' => 'ENUM', 'constraint' => ['admin', 'customer'], 'default' => 'admin'],
            'message'      => ['type' => 'TEXT'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('complaint_id');
        $this->forge->addForeignKey('complaint_id', 'complaints', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('admin_id', 'admins', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('complaint_responses', true);

        // 18. Newsletter Subscribers
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 191],
            'status'        => ['type' => 'ENUM', 'constraint' => ['subscribed', 'unsubscribed'], 'default' => 'subscribed'],
            'subscribed_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('newsletter_subscribers', true);

        // 19. Contact Us Messages
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 191],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 180],
            'message'    => ['type' => 'TEXT'],
            'is_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('contact_messages', true);
    }

    public function down()
    {
        $this->forge->dropTable('contact_messages', true);
        $this->forge->dropTable('newsletter_subscribers', true);
        $this->forge->dropTable('complaint_responses', true);
        $this->forge->dropTable('complaints', true);
        $this->forge->dropTable('reviews', true);
    }
}
