<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chuc_vus')->truncate();

        DB::table('chuc_vus')->insert([
            ['ten_chuc_vu' => 'Super Admin', 'mo_ta' => 'Toàn quyền hệ thống', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Content Admin', 'mo_ta' => 'Quản lý nội dung', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Marketing', 'mo_ta' => 'Quản lý marketing và chiến dịch', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Support', 'mo_ta' => 'Hỗ trợ người dùng', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Sales', 'mo_ta' => 'Quản lý bán hàng và khách hàng', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Kế toán', 'mo_ta' => 'Quản lý hoá đơn và thanh toán', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Kỹ thuật', 'mo_ta' => 'Hỗ trợ kỹ thuật và vận hành hệ thống', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Nhân sự', 'mo_ta' => 'Quản lý nhân sự', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Quản lý', 'mo_ta' => 'Quản lý toàn bộ hoạt động', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_vu' => 'Khách hàng', 'mo_ta' => 'Người dùng cuối', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
