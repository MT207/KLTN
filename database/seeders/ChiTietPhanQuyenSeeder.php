<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietPhanQuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chi_tiet_phan_quyens')->truncate();

        DB::table('chi_tiet_phan_quyens')->insert([
            // Super Admin có toàn quyền
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 6, 'created_at' => now(), 'updated_at' => now()],

            // Content Admin chỉ xem & tạo
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Marketing chỉ xem
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Support chỉ xem
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Khách hàng chỉ xem người dùng
            ['id_chuc_vu' => 10, 'id_chuc_nang' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
