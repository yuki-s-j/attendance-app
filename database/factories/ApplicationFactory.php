<?php

namespace Database\Factories;

use App\Models\AttendanceRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'attendance_record_id' => AttendanceRecord::factory(),
            'new_clock_in' => function (array $attributes) {
                $attendanceRecord = AttendanceRecord::findOrFail($attributes['attendance_record_id']);

                return Carbon::parse($attendanceRecord->date, 'Asia/Tokyo')->setTime(8, 30)->utc();
            },
            'new_clock_out' => function (array $attributes) {
                $attendanceRecord = AttendanceRecord::findOrFail($attributes['attendance_record_id']);

                return Carbon::parse($attendanceRecord->date, 'Asia/Tokyo')->setTime(18, 30)->utc();
            },
            'comment' => '打刻時刻の修正',
            'approval_status' => '承認待ち',
        ];
    }
}
