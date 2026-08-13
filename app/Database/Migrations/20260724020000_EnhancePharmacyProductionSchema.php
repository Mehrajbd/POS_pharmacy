<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhancePharmacyProductionSchema extends Migration
{
    public function up(): void
    {
        // 1. Create Audit Logs Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'person_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'action' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'entity_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'entity_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'details' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pharmacy_audit_logs', true);

        // 2. Add performance indexes
        $this->db->query('ALTER TABLE ospos_pharmacy_medicines ADD INDEX idx_sku (sku)');
        $this->db->query('ALTER TABLE ospos_pharmacy_medicines ADD INDEX idx_category (category)');
        $this->db->query('ALTER TABLE ospos_pharmacy_medicines ADD INDEX idx_expiry (expiry_date)');

        $this->db->query('ALTER TABLE ospos_pharmacy_sales ADD INDEX idx_invoice (invoice_number)');
        $this->db->query('ALTER TABLE ospos_pharmacy_sales ADD INDEX idx_sale_time (sale_time)');
    }

    public function down(): void
    {
        $this->forge->dropTable('pharmacy_audit_logs', true);
    }
}
