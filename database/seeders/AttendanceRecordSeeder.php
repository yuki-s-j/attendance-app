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
        // 全ユーザーの取得
        $users = User::orderBy('id')->get();

        // 基準日を取得
        $today = Carbon::today('Asia/Tokyo');

        // 休日パターン（日曜日 = 0、土曜日 = 6）
        $holidayPatterns = [
            [0, 6],
            [2, 3],
            [4, 5],
        ];

        // 勤務時間パターン
        $workPatterns = [
            [9, 0, 18, 0],
            [8, 30, 17, 30],
            [9, 30, 18, 30],
            [9, 0, 20, 0],
        ];

        foreach ($users as $index => $user) {

            // ユーザーごとに休日を設定
            $holidays = $holidayPatterns[$index % count($holidayPatterns)];

            // 過去60日間の勤怠記録を生成
            for ($i = 60; $i >= 1; $i--) {

                $date = $today->copy()->subDays($i);

                // 休日は除外
                if (in_array($date->dayOfWeek, $holidays, true)) {
                    continue;
                }

                // 勤務時間パターンを選択
                $workPattern = fake()->randomElement($workPatterns);

                // 勤怠記録の生成
                $attendanceRecord = AttendanceRecord::factory()->create([
                    'user_id' => $user->id,
                    'date' => $date->toDateString(),
                    'clock_in' => $date->copy()->setTime($workPattern[0], $workPattern[1])->utc(),
                    'clock_out' => $date->copy()->setTime($workPattern[2], $workPattern[3])->utc(),
                ]);

                // 休憩記録の生成
                if (fake()->boolean(20)) {

                    // 休憩2回（45分 + 15分）
                    BreakTime::factory()->create([
                        'attendance_record_id' => $attendanceRecord->id,
                        'break_in' => $date->copy()->setTime(12, 0)->utc(),
                        'break_out' => $date->copy()->setTime(12, 45)->utc(),
                    ]);

                    BreakTime::factory()->create([
                        'attendance_record_id' => $attendanceRecord->id,
                        'break_in' => $date->copy()->setTime(15, 0)->utc(),
                        'break_out' => $date->copy()->setTime(15, 15)->utc(),
                    ]);

                } else {

                    // 休憩1回（60分）
                    BreakTime::factory()->create([
                        'attendance_record_id' => $attendanceRecord->id,
                        'break_in' => $date->copy()->setTime(12, 0)->utc(),
                        'break_out' => $date->copy()->setTime(13, 0)->utc(),
                    ]);
                }
            }
        }
    }
}
