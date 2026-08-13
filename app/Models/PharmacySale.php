<?php

namespace App\Models;

use CodeIgniter\Model;

class PharmacySale extends Model
{
    protected $table            = 'pharmacy_sales';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = [
        'invoice_number',
        'person_id',
        'shift_id',
        'customer_name',
        'doctor_name',
        'prescription_number',
        'subtotal',
        'discount',
        'total_amount',
        'payment_method',
        'sale_time',
    ];

    public function getSaleItems(int $saleId): array
    {
        return $this->db->table('pharmacy_sale_items')
            ->where('sale_id', $saleId)
            ->get()
            ->getResult();
    }
}
