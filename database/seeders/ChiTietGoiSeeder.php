<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietGoiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chi_tiet_gois')->truncate();

        DB::table('chi_tiet_gois')->insert([
            [
                'id_goi' => 1,
                'id_nguoi_dung' => 1,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(30)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 2,
                'id_nguoi_dung' => 2,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(90)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 3,
                'id_nguoi_dung' => null,
                'id_doi_tac' => 1,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(365)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 4,
                'id_nguoi_dung' => 3,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(180)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 5,
                'id_nguoi_dung' => 4,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(120)->toDateString(),
                'trang_thai' => false,
                'is_active' => false,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 6,
                'id_nguoi_dung' => 5,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(90)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 7,
                'id_nguoi_dung' => 6,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->subDays(30)->toDateString(),
                'ngay_ket_thuc' => now()->addDays(5)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 8,
                'id_nguoi_dung' => 7,
                'id_doi_tac' => null,
                'ngay_bat_dau' => now()->subDays(10)->toDateString(),
                'ngay_ket_thuc' => now()->addDays(20)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 9,
                'id_nguoi_dung' => null,
                'id_doi_tac' => 2,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(365)->toDateString(),
                'trang_thai' => true,
                'is_active' => true,
                'is_nguoi_dung' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_goi' => 10,
                'id_nguoi_dung' => null,
                'id_doi_tac' => 3,
                'ngay_bat_dau' => now()->toDateString(),
                'ngay_ket_thuc' => now()->addDays(365)->toDateString(),
                'trang_thai' => false,
                'is_active' => false,
                'is_nguoi_dung' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
