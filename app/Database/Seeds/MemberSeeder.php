<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'code_member'    => 'MBR-001',
                'name_member'    => 'John Doe',
                'email_member'   => 'john.doe@example.com',
                'phone_member'   => '081234567890',
                'address_member' => 'Jl. Merdeka No. 1, Jakarta',
                'join_date'      => '2024-01-15',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'code_member'    => 'MBR-002',
                'name_member'    => 'Jane Smith',
                'email_member'   => 'jane.smith@example.com',
                'phone_member'   => '081234567891',
                'address_member' => 'Jl. Sudirman No. 10, Bandung',
                'join_date'      => '2024-03-20',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'code_member'    => 'MBR-003',
                'name_member'    => 'Alice Johnson',
                'email_member'   => 'alice.johnson@example.com',
                'phone_member'   => '081234567892',
                'address_member' => 'Jl. Gatot Subroto No. 5, Surabaya',
                'join_date'      => '2024-06-10',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('members')->insertBatch($data);
    }
}
