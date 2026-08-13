<?php

namespace App\Models;

use CodeIgniter\Model;

class PharmacyShift extends Model
{
    protected $table            = 'pharmacy_shifts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = [
        'person_id',
        'username',
        'start_float',
        'cash_sales',
        'expected_closing',
        'actual_closing',
        'discrepancy',
        'status',
        'start_time',
        'end_time',
    ];

    public function getActiveShift(int $personId)
    {
        return $this->where('person_id', $personId)
            ->where('status', 'active')
            ->orderBy('id', 'DESC')
            ->first();
    }
}
