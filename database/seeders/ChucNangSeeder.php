<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucNangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chuc_nangs')->truncate();

        DB::table('chuc_nangs')->insert([
            ['ten_chuc_nang' => 'Xem admin', 'ma_chuc_nang' => 'ADMIN_VIEW', 'url' => '/admin/data', 'mo_ta' => 'Xem danh sách tài khoản admin', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Tạo admin', 'ma_chuc_nang' => 'ADMIN_CREATE', 'url' => '/admin/create', 'mo_ta' => 'Tạo tài khoản admin', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Cập nhật admin', 'ma_chuc_nang' => 'ADMIN_UPDATE', 'url' => '/admin/update', 'mo_ta' => 'Cập nhật thông tin admin', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Xóa admin', 'ma_chuc_nang' => 'ADMIN_DELETE', 'url' => '/admin/delete', 'mo_ta' => 'Xóa tài khoản admin', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Xem người dùng', 'ma_chuc_nang' => 'USER_VIEW', 'url' => '/nguoi-dung/data', 'mo_ta' => 'Xem danh sách người dùng', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Tạo người dùng', 'ma_chuc_nang' => 'USER_CREATE', 'url' => '/nguoi-dung/create', 'mo_ta' => 'Tạo người dùng mới', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Cập nhật người dùng', 'ma_chuc_nang' => 'USER_UPDATE', 'url' => '/nguoi-dung/update', 'mo_ta' => 'Cập nhật thông tin người dùng', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Xóa người dùng', 'ma_chuc_nang' => 'USER_DELETE', 'url' => '/nguoi-dung/delete', 'mo_ta' => 'Xóa người dùng', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Xem đối tác', 'ma_chuc_nang' => 'DOITAC_VIEW', 'url' => '/doi-tac/data', 'mo_ta' => 'Xem danh sách đối tác', 'created_at' => now(), 'updated_at' => now()],
            ['ten_chuc_nang' => 'Tạo đối tác', 'ma_chuc_nang' => 'DOITAC_CREATE', 'url' => '/doi-tac/create', 'mo_ta' => 'Tạo đối tác mới', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
