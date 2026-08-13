<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePharmacyTables extends Migration
{
    public function up(): void
    {
        // 1. Medicines Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'sku' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'cost_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'stock' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'min_stock' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 10,
            ],
            'rack_location' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'batch_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'expiry_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'prescription_required' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'manufacturer' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pharmacy_medicines', true);

        // 2. Shifts Table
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
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'start_float' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'cash_sales' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'expected_closing' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'actual_closing' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'discrepancy' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'closed'],
                'default'    => 'active',
            ],
            'start_time' => [
                'type' => 'DATETIME',
            ],
            'end_time' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pharmacy_shifts', true);

        // 3. Sales Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'invoice_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'person_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'shift_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'customer_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'doctor_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'prescription_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'subtotal' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'discount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'total_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'payment_method' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'Cash',
            ],
            'sale_time' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pharmacy_sales', true);

        // 4. Sale Items Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'sale_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'medicine_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'medicine_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'batch_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
            'unit_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
            'total_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pharmacy_sale_items', true);

        // Seed Sample Medicines
        $sampleMedicines = [
            [
                'name'                  => 'Amoxicillin 500mg',
                'sku'                   => '8901234567890',
                'price'                 => 18.50,
                'cost_price'            => 9.20,
                'stock'                 => 120,
                'min_stock'             => 30,
                'category'              => 'Antibiotics',
                'rack_location'         => 'Rack A-1',
                'expiry_date'           => '2027-08-15',
                'prescription_required' => 1,
                'manufacturer'          => 'GSK Pharma',
                'batch_number'          => 'AMX9082',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Paracetamol 500mg (Panadol)',
                'sku'                   => '8901234567891',
                'price'                 => 3.20,
                'cost_price'            => 0.80,
                'stock'                 => 408,
                'min_stock'             => 50,
                'category'              => 'Analgesics',
                'rack_location'         => 'Rack B-3',
                'expiry_date'           => '2028-01-10',
                'prescription_required' => 0,
                'manufacturer'          => 'Haleon',
                'batch_number'          => 'PAN4431',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Ibuprofen 400mg',
                'sku'                   => '8901234567892',
                'price'                 => 6.50,
                'cost_price'            => 2.10,
                'stock'                 => 15,
                'min_stock'             => 25,
                'category'              => 'Analgesics',
                'rack_location'         => 'Rack B-4',
                'expiry_date'           => '2027-03-24',
                'prescription_required' => 0,
                'manufacturer'          => 'Abbott',
                'batch_number'          => 'IBU8822',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Lipitor 20mg (Atorvastatin)',
                'sku'                   => '8901234567893',
                'price'                 => 45.00,
                'cost_price'            => 22.50,
                'stock'                 => 65,
                'min_stock'             => 15,
                'category'              => 'Cardiovascular',
                'rack_location'         => 'Rack C-1',
                'expiry_date'           => '2026-10-30',
                'prescription_required' => 1,
                'manufacturer'          => 'Pfizer',
                'batch_number'          => 'LIP3391',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Metformin 850mg',
                'sku'                   => '8901234567894',
                'price'                 => 12.00,
                'cost_price'            => 5.50,
                'stock'                 => 80,
                'min_stock'             => 20,
                'category'              => 'Antidiabetic',
                'rack_location'         => 'Rack C-4',
                'expiry_date'           => '2027-12-05',
                'prescription_required' => 1,
                'manufacturer'          => 'Merck',
                'batch_number'          => 'MET1102',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Cetirizine 10mg (Zyrtec)',
                'sku'                   => '8901234567895',
                'price'                 => 8.90,
                'cost_price'            => 3.20,
                'stock'                 => 110,
                'min_stock'             => 20,
                'category'              => 'Antihistamine',
                'rack_location'         => 'Rack B-1',
                'expiry_date'           => '2026-08-20',
                'prescription_required' => 0,
                'manufacturer'          => 'Johnson & Johnson',
                'batch_number'          => 'ZYR7721',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Albuterol Inhaler (Ventolin)',
                'sku'                   => '8901234567896',
                'price'                 => 24.50,
                'cost_price'            => 11.00,
                'stock'                 => 45,
                'min_stock'             => 10,
                'category'              => 'Respiratory',
                'rack_location'         => 'Cabinet E',
                'expiry_date'           => '2027-05-18',
                'prescription_required' => 1,
                'manufacturer'          => 'GSK Pharma',
                'batch_number'          => 'VTL5508',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Omeprazole 20mg',
                'sku'                   => '8901234567897',
                'price'                 => 14.20,
                'cost_price'            => 6.00,
                'stock'                 => 5,
                'min_stock'             => 20,
                'category'              => 'Gastrointestinal',
                'rack_location'         => 'Rack D-2',
                'expiry_date'           => '2027-02-14',
                'prescription_required' => 0,
                'manufacturer'          => 'Sandoz',
                'batch_number'          => 'OMP0023',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Multivitamin Gummies (A-Z)',
                'sku'                   => '8901234567898',
                'price'                 => 19.99,
                'cost_price'            => 10.00,
                'stock'                 => 35,
                'min_stock'             => 10,
                'category'              => 'Vitamins/Supplements',
                'rack_location'         => 'Aisle 1-A',
                'expiry_date'           => '2026-09-01',
                'prescription_required' => 0,
                'manufacturer'          => 'Nature\'s Bounty',
                'batch_number'          => 'VIT4492',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
            [
                'name'                  => 'Lisinopril 10mg',
                'sku'                   => '8901234567899',
                'price'                 => 11.50,
                'cost_price'            => 4.80,
                'stock'                 => 84,
                'min_stock'             => 20,
                'category'              => 'Cardiovascular',
                'rack_location'         => 'Rack C-2',
                'expiry_date'           => '2027-11-22',
                'prescription_required' => 1,
                'manufacturer'          => 'Lupin',
                'batch_number'          => 'LIS4852',
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('pharmacy_medicines')->ignore(true)->insertBatch($sampleMedicines);
    }

    public function down(): void
    {
        $this->forge->dropTable('pharmacy_sale_items', true);
        $this->forge->dropTable('pharmacy_sales', true);
        $this->forge->dropTable('pharmacy_shifts', true);
        $this->forge->dropTable('pharmacy_medicines', true);
    }
}
