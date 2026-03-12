<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoiTacSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('doi_tacs')->truncate();

        DB::table('doi_tacs')->insert([
            [
                'id_admin' => 1,
                'ho_va_ten' => 'Doi Tac A',
                'so_dien_thoai' => '0910000001',
                'email' => 'doitaca@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '123 Đường A, Quận 1',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 1,
                'ho_va_ten' => 'Doi Tac B',
                'so_dien_thoai' => '0910000002',
                'email' => 'doitacb@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '456 Đường B, Quận 2',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 1,
                'ho_va_ten' => 'Doi Tac C',
                'so_dien_thoai' => '0910000003',
                'email' => 'doitacc@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '789 Đường C, Quận 3',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 2,
                'ho_va_ten' => 'Doi Tac D',
                'so_dien_thoai' => '0910000004',
                'email' => 'doitacd@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '101 Đường D, Quận 4',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 2,
                'ho_va_ten' => 'Doi Tac E',
                'so_dien_thoai' => '0910000005',
                'email' => 'doitace@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '202 Đường E, Quận 5',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 2,
                'ho_va_ten' => 'Doi Tac F',
                'so_dien_thoai' => '0910000006',
                'email' => 'doitacf@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '303 Đường F, Quận 6',
                'trang_thai' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 3,
                'ho_va_ten' => 'Doi Tac G',
                'so_dien_thoai' => '0910000007',
                'email' => 'doitacg@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '404 Đường G, Quận 7',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 3,
                'ho_va_ten' => 'Doi Tac H',
                'so_dien_thoai' => '0910000008',
                'email' => 'doitach@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '505 Đường H, Quận 8',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 4,
                'ho_va_ten' => 'Doi Tac I',
                'so_dien_thoai' => '0910000009',
                'email' => 'doitaci@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '606 Đường I, Quận 9',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_admin' => 4,
                'ho_va_ten' => 'Doi Tac J',
                'so_dien_thoai' => '0910000010',
                'email' => 'doitacj@example.com',
                'password' => Hash::make('password'),
                'dia_chi' => '707 Đường J, Quận 10',
                'trang_thai' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
