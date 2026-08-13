<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPharmacyModule extends Migration
{
    public function up(): void
    {
        // 1. Add module
        $moduleData = [
            'module_id'     => 'pharmacy',
            'name_lang_key' => 'module_pharmacy',
            'desc_lang_key' => 'module_pharmacy_desc',
            'sort'          => 5,
        ];

        $this->db->table('modules')->ignore(true)->insert($moduleData);

        // 2. Add permission
        $permissionData = [
            'permission_id' => 'pharmacy',
            'module_id'     => 'pharmacy',
            'location_id'   => null,
        ];

        $this->db->table('permissions')->ignore(true)->insert($permissionData);

        // 3. Grant permission to all existing employees
        $people = $this->db->table('employees')->select('person_id')->get()->getResultArray();

        $grants = [];

        foreach ($people as $person) {
            $grants[] = [
                'permission_id' => 'pharmacy',
                'person_id'     => $person['person_id'],
                'menu_group'    => 'home',
            ];
        }

        if (! empty($grants)) {
            $this->db->table('grants')->ignore(true)->insertBatch($grants);
        }
    }

    public function down(): void
    {
        $this->db->table('grants')->where('permission_id', 'pharmacy')->delete();
        $this->db->table('permissions')->where('permission_id', 'pharmacy')->delete();
        $this->db->table('modules')->where('module_id', 'pharmacy')->delete();
    }
}
