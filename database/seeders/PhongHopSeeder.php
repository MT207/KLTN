<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhongHopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('phong_hops')->truncate();

        DB::table('phong_hops')->insert([
            [
                'id_chu_phong' => 1,
                'ma_phong' => 'PH-001',
                'ten_phong' => 'Phòng họp A',
                'so_nguoi_toi_da' => 10,
                'thoi_gian_bat_dau' => now(),
                'thoi_gian_ket_thuc' => now()->addHour(),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 2,
                'ma_phong' => 'PH-002',
                'ten_phong' => 'Phòng họp B',
                'so_nguoi_toi_da' => 20,
                'thoi_gian_bat_dau' => now()->addDay(),
                'thoi_gian_ket_thuc' => now()->addDay()->addHour(),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 3,
                'ma_phong' => 'PH-003',
                'ten_phong' => 'Phòng họp C',
                'so_nguoi_toi_da' => 15,
                'thoi_gian_bat_dau' => now()->addDays(2),
                'thoi_gian_ket_thuc' => now()->addDays(2)->addHours(2),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 4,
                'ma_phong' => 'PH-004',
                'ten_phong' => 'Phòng họp D',
                'so_nguoi_toi_da' => 8,
                'thoi_gian_bat_dau' => now()->addDays(3),
                'thoi_gian_ket_thuc' => now()->addDays(3)->addHours(1),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 5,
                'ma_phong' => 'PH-005',
                'ten_phong' => 'Phòng họp E',
                'so_nguoi_toi_da' => 12,
                'thoi_gian_bat_dau' => now()->addDays(4),
                'thoi_gian_ket_thuc' => now()->addDays(4)->addHours(2),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 6,
                'ma_phong' => 'PH-006',
                'ten_phong' => 'Phòng họp F',
                'so_nguoi_toi_da' => 25,
                'thoi_gian_bat_dau' => now()->addDays(5),
                'thoi_gian_ket_thuc' => now()->addDays(5)->addHours(2),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 7,
                'ma_phong' => 'PH-007',
                'ten_phong' => 'Phòng họp G',
                'so_nguoi_toi_da' => 30,
                'thoi_gian_bat_dau' => now()->addDays(6),
                'thoi_gian_ket_thuc' => now()->addDays(6)->addHours(3),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 8,
                'ma_phong' => 'PH-008',
                'ten_phong' => 'Phòng họp H',
                'so_nguoi_toi_da' => 40,
                'thoi_gian_bat_dau' => now()->addDays(7),
                'thoi_gian_ket_thuc' => now()->addDays(7)->addHours(4),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 9,
                'ma_phong' => 'PH-009',
                'ten_phong' => 'Phòng họp I',
                'so_nguoi_toi_da' => 50,
                'thoi_gian_bat_dau' => now()->addDays(8),
                'thoi_gian_ket_thuc' => now()->addDays(8)->addHours(5),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_chu_phong' => 10,
                'ma_phong' => 'PH-010',
                'ten_phong' => 'Phòng họp J',
                'so_nguoi_toi_da' => 60,
                'thoi_gian_bat_dau' => now()->addDays(9),
                'thoi_gian_ket_thuc' => now()->addDays(9)->addHours(6),
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
