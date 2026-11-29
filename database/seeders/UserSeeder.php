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
        //　管理者ユーザー
        User::factory()->create([
            'name' => '管理者',
            'email' => 'admin@example.com',
            'admin_status' => true,
        ]);

        //　動作確認用の一般ユーザー
        User::factory()->create([
            'name' => '一般ユーザー',
            'email' => 'user@example.com',
            'admin_status' => false,
        ]);

        //　その他の一般ユーザー
        User::factory()->count(9)->create();
    }
}
