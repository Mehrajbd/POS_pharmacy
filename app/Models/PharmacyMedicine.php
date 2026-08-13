<?php

namespace App\Models;

use CodeIgniter\Model;

class PharmacyMedicine extends Model
{
    protected $table            = 'pharmacy_medicines';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'name',
        'sku',
        'category',
        'price',
        'cost_price',
        'stock',
        'min_stock',
        'rack_location',
        'batch_number',
        'expiry_date',
        'prescription_required',
        'manufacturer',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function searchMedicines(?string $search = null)
    {
        $builder = $this->builder();
        if (! empty($search)) {
            $builder->groupStart()
                ->like('name', $search)
                ->orLike('sku', $search)
                ->orLike('category', $search)
                ->orLike('batch_number', $search)
                ->orLike('manufacturer', $search)
                ->groupEnd();
        }

        return $builder->orderBy('name', 'ASC')->get()->getResult();
    }
}
