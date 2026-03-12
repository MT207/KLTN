<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietPhongHopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chi_tiet_phong_hops')->truncate();

        DB::table('chi_tiet_phong_hops')->insert([
            [
                'id_nguoi_dung' => 1,
                'id_phong_hop' => 1,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 2,
                'id_phong_hop' => 1,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 3,
                'id_phong_hop' => 2,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 4,
                'id_phong_hop' => 2,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 5,
                'id_phong_hop' => 3,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 6,
                'id_phong_hop' => 3,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 7,
                'id_phong_hop' => 4,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 8,
                'id_phong_hop' => 5,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 9,
                'id_phong_hop' => 6,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => true,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 10,
                'id_phong_hop' => 7,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 11,
                'id_phong_hop' => 8,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 12,
                'id_phong_hop' => 9,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 13,
                'id_phong_hop' => 10,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => true,
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_nguoi_dung' => 14,
                'id_phong_hop' => 10,
                'xac_thuc_khuon_mat' => null,
                'is_vi_pham' => false,
                'is_nguoi_dung' => true,
                'is_active' => false,
                'trang_thai' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
