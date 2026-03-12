<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GoiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gois')->truncate();

        DB::table('gois')->insert([
            [
                'ten_goi' => 'Gói Basic',
                'so_nguoi_toi_da' => 10,
                'so_phong_toi_da' => 2,
                'thoi_han' => 30,
                'mo_ta' => 'Gói cơ bản cho cá nhân hoặc nhóm nhỏ',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Starter',
                'so_nguoi_toi_da' => 20,
                'so_phong_toi_da' => 3,
                'thoi_han' => 60,
                'mo_ta' => 'Gói dành cho nhóm nhỏ và khởi nghiệp',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Pro',
                'so_nguoi_toi_da' => 50,
                'so_phong_toi_da' => 5,
                'thoi_han' => 90,
                'mo_ta' => 'Gói dành cho doanh nghiệp nhỏ',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Advanced',
                'so_nguoi_toi_da' => 80,
                'so_phong_toi_da' => 10,
                'thoi_han' => 180,
                'mo_ta' => 'Gói nâng cao cho doanh nghiệp vừa và nhỏ',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Doanh nghiệp',
                'so_nguoi_toi_da' => 200,
                'so_phong_toi_da' => 20,
                'thoi_han' => 365,
                'mo_ta' => 'Gói cho công ty lớn với nhiều nhu cầu',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Ưu đãi',
                'so_nguoi_toi_da' => 100,
                'so_phong_toi_da' => 10,
                'thoi_han' => 120,
                'mo_ta' => 'Gói ưu đãi dành cho khách hàng thân thiết',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Thử nghiệm',
                'so_nguoi_toi_da' => 5,
                'so_phong_toi_da' => 1,
                'thoi_han' => 7,
                'mo_ta' => 'Gói dùng thử trong 7 ngày',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Truyền thông',
                'so_nguoi_toi_da' => 30,
                'so_phong_toi_da' => 4,
                'thoi_han' => 60,
                'mo_ta' => 'Gói dành cho đội truyền thông',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Giáo dục',
                'so_nguoi_toi_da' => 150,
                'so_phong_toi_da' => 15,
                'thoi_han' => 365,
                'mo_ta' => 'Gói dành cho trường học và tổ chức giáo dục',
                'is_nguoi_dung' => true,
                'is_open' => true,
                'is_hien_thi' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_goi' => 'Gói Đóng cửa',
                'so_nguoi_toi_da' => 1,
                'so_phong_toi_da' => 1,
                'thoi_han' => 365,
                'mo_ta' => 'Gói dành cho thử nghiệm nội bộ (không hiển thị)',
                'is_nguoi_dung' => true,
                'is_open' => false,
                'is_hien_thi' => false,
                'trang_thai' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
