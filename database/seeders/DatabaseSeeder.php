<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ChucVuSeeder::class,
            ChucNangSeeder::class,
            ChiTietPhanQuyenSeeder::class,
            AdminSeeder::class,
            DoiTacSeeder::class,
            NguoiDungSeeder::class,
            GoiSeeder::class,
            ChiTietGoiSeeder::class,
            PhongHopSeeder::class,
            ChiTietPhongHopSeeder::class,
            ChatRoomSeeder::class,
            HoaDonSeeder::class,
        ]);
    }
}
