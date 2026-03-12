<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChatRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chat_rooms')->truncate();

        DB::table('chat_rooms')->insert([
            [
                'id_phong_hop' => 1,
                'id_chi_tiet' => 1,
                'id_nguoi_dung' => 1,
                'noi_dung' => 'Xin chào mọi người!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 1,
                'id_chi_tiet' => 2,
                'id_nguoi_dung' => 2,
                'noi_dung' => 'Chúng ta bắt đầu họp thôi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 2,
                'id_chi_tiet' => 3,
                'id_nguoi_dung' => 3,
                'noi_dung' => 'Hẹn gặp mọi người vào 2h chiều.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 2,
                'id_chi_tiet' => 4,
                'id_nguoi_dung' => 4,
                'noi_dung' => 'Tôi sẽ chuẩn bị slide.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 3,
                'id_chi_tiet' => 5,
                'id_nguoi_dung' => 5,
                'noi_dung' => 'Có ai tham gia không?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 3,
                'id_chi_tiet' => 6,
                'id_nguoi_dung' => 6,
                'noi_dung' => 'Tôi đang kết nối.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 4,
                'id_chi_tiet' => 7,
                'id_nguoi_dung' => 7,
                'noi_dung' => 'Ai có tài liệu họp?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 4,
                'id_chi_tiet' => 8,
                'id_nguoi_dung' => 8,
                'noi_dung' => 'Tôi gửi link tài liệu rồi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 5,
                'id_chi_tiet' => 9,
                'id_nguoi_dung' => 9,
                'noi_dung' => 'Ai làm trong dự án này?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 5,
                'id_chi_tiet' => 10,
                'id_nguoi_dung' => 10,
                'noi_dung' => 'Tôi mới vào.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 6,
                'id_chi_tiet' => 11,
                'id_nguoi_dung' => 11,
                'noi_dung' => 'Đã hoàn thành báo cáo.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 6,
                'id_chi_tiet' => 12,
                'id_nguoi_dung' => 12,
                'noi_dung' => 'Xin mời mọi người họp online.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 7,
                'id_chi_tiet' => 13,
                'id_nguoi_dung' => 13,
                'noi_dung' => 'Cần chuẩn bị tài liệu trước.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 7,
                'id_chi_tiet' => 14,
                'id_nguoi_dung' => 14,
                'noi_dung' => 'Tôi đã gửi email.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 8,
                'id_chi_tiet' => 15,
                'id_nguoi_dung' => 1,
                'noi_dung' => 'Tiếp tục phần trao đổi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 8,
                'id_chi_tiet' => 16,
                'id_nguoi_dung' => 2,
                'noi_dung' => 'Có bản ghi âm không?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 9,
                'id_chi_tiet' => 17,
                'id_nguoi_dung' => 3,
                'noi_dung' => 'Gặp lại vào sáng mai.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 9,
                'id_chi_tiet' => 18,
                'id_nguoi_dung' => 4,
                'noi_dung' => 'Tạm dừng tại đây.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 10,
                'id_chi_tiet' => 19,
                'id_nguoi_dung' => 5,
                'noi_dung' => 'Cuộc họp kết thúc.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_phong_hop' => 10,
                'id_chi_tiet' => 20,
                'id_nguoi_dung' => 6,
                'noi_dung' => 'Cảm ơn mọi người.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
