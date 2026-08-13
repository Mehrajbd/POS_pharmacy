<?php

namespace App\Models;

use CodeIgniter\Model;

class PharmacyAuditLog extends Model
{
    protected $table            = 'pharmacy_audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = [
        'person_id',
        'username',
        'action',
        'entity_type',
        'entity_id',
        'details',
        'created_at',
    ];

    public function log(int $personId, string $username, string $action, string $entityType, ?string $entityId = null, ?string $details = null): bool
    {
        return (bool) $this->insert([
            'person_id'   => $personId,
            'username'    => $username,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'details'     => $details,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
