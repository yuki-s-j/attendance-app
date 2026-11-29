<?php

namespace Database\Factories;

use App\Models\AttendanceRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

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

                return $attendanceRecord->date . ' 08:30:00';
            },
            'new_clock_out' => function (array $attributes) {
                $attendanceRecord = AttendanceRecord::findOrFail($attributes['attendance_record_id']);

                return $attendanceRecord->date . ' 18:30:00';
            },
            'comment' => '打刻時刻の修正',
            'approval_status' => '承認待ち',
        ];
    }
}
