<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AttendanceRecord;
use App\Models\BreakTime;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AttendanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //一般ユーザーの取得
        $users = User::where('admin_status', false)->get();

        foreach ($users as $user) {

            //　過去30日間の勤怠記録を生成
            for ($i = 30; $i >= 1; $i--) {

                $date = Carbon::today('Asia/Tokyo')->subDays($i);

                // 土日は除外
                if ($date->isWeekend()) {
                    continue;
                }

                // 勤怠記録の生成
                $attendanceRecord = AttendanceRecord::factory()->create([
                    'user_id' => $user->id,
                    'date' => $date->toDateString(),
                    'clock_in' => $date->copy()->setTime(9, 0)->utc(),
                    'clock_out' => $date->copy()->setTime(18, 0)->utc(),
                ]);

                // 休憩記録の生成
                 BreakTime::factory()->create([
                    'attendance_record_id' => $attendanceRecord->id,
                    'break_in' => $date->copy()->setTime(12, 0)->utc(),
                    'break_out' => $date->copy()->setTime(13, 0)->utc(),
                ]);
            }
        }
    }
}
