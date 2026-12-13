<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 動作確認用の一般ユーザー1
        User::factory()->create([
            'name' => '山田 太郎',
            'email' => 'user1@example.com',
            'admin_status' => false,
        ]);

        // 動作確認用の一般ユーザー2
        User::factory()->create([
            'name' => '佐藤 花子',
            'email' => 'user2@example.com',
            'admin_status' => false,
        ]);

        // 動作確認用の管理者ユーザー
        User::factory()->create([
            'name' => '管理者',
            'email' => 'user3@example.com',
            'admin_status' => true,
        ]);

        // その他のユーザー
        User::factory()->count(8)->create();
    }
}
