<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run()
    {
        //
        $data = [
            [
                'name_member' => 'John Doe',
                'email_member' => 'john.doe@example.com',
                'contact_member' => '081234567890',
                'status_member' => 'Aktif',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name_member' => 'Jane Smith',
                'email_member' => 'jane.smith@example.com',
                'contact_member' => '081234567891',
                'status_member' => 'Aktif',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name_member' => 'Alice Johnson',
                'email_member' => 'alice.johnson@example.com',
                'contact_member' => '081234567892',
                'status_member' => 'Aktif',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('members')->insertBatch($data);
    }
}
