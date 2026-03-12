<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HoaDonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('hoa_dons')->truncate();

        DB::table('hoa_dons')->insert([
            [
                'id_nguoi_dung' => 1,
                'id_goi' => 1,
                'so_tien' => 1000000,
                'ma_giao_dich' => 'TXN0001',
                'phuong_thuc_thanh_toan' => 'credit_card',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 2,
                'id_goi' => 2,
                'so_tien' => 2500000,
                'ma_giao_dich' => 'TXN0002',
                'phuong_thuc_thanh_toan' => 'bank_transfer',
                'trang_thai_thanh_toan' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 3,
                'id_goi' => 3,
                'so_tien' => 5000000,
                'ma_giao_dich' => 'TXN0003',
                'phuong_thuc_thanh_toan' => 'momo',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 4,
                'id_goi' => 4,
                'so_tien' => 7500000,
                'ma_giao_dich' => 'TXN0004',
                'phuong_thuc_thanh_toan' => 'credit_card',
                'trang_thai_thanh_toan' => 'failed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 5,
                'id_goi' => 5,
                'so_tien' => 1200000,
                'ma_giao_dich' => 'TXN0005',
                'phuong_thuc_thanh_toan' => 'bank_transfer',
                'trang_thai_thanh_toan' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 6,
                'id_goi' => 6,
                'so_tien' => 1500000,
                'ma_giao_dich' => 'TXN0006',
                'phuong_thuc_thanh_toan' => 'credit_card',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 7,
                'id_goi' => 7,
                'so_tien' => 2000000,
                'ma_giao_dich' => 'TXN0007',
                'phuong_thuc_thanh_toan' => 'momo',
                'trang_thai_thanh_toan' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 8,
                'id_goi' => 8,
                'so_tien' => 1800000,
                'ma_giao_dich' => 'TXN0008',
                'phuong_thuc_thanh_toan' => 'bank_transfer',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 9,
                'id_goi' => 9,
                'so_tien' => 2500000,
                'ma_giao_dich' => 'TXN0009',
                'phuong_thuc_thanh_toan' => 'credit_card',
                'trang_thai_thanh_toan' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 10,
                'id_goi' => 10,
                'so_tien' => 3000000,
                'ma_giao_dich' => 'TXN0010',
                'phuong_thuc_thanh_toan' => 'momo',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 11,
                'id_goi' => 1,
                'so_tien' => 1000000,
                'ma_giao_dich' => 'TXN0011',
                'phuong_thuc_thanh_toan' => 'credit_card',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 12,
                'id_goi' => 2,
                'so_tien' => 2500000,
                'ma_giao_dich' => 'TXN0012',
                'phuong_thuc_thanh_toan' => 'bank_transfer',
                'trang_thai_thanh_toan' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 13,
                'id_goi' => 3,
                'so_tien' => 5000000,
                'ma_giao_dich' => 'TXN0013',
                'phuong_thuc_thanh_toan' => 'momo',
                'trang_thai_thanh_toan' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 14,
                'id_goi' => 4,
                'so_tien' => 7500000,
                'ma_giao_dich' => 'TXN0014',
                'phuong_thuc_thanh_toan' => 'credit_card',
                'trang_thai_thanh_toan' => 'failed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
