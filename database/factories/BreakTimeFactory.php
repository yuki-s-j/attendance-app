<?php

namespace Database\Factories;

use App\Models\AttendanceRecord;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BreakTime>
 */
class BreakTimeFactory extends Factory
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
            'break_in' => function (array $attributes) {
                $attendanceRecord = AttendanceRecord::findOrFail($attributes['attendance_record_id']);

                return Carbon::parse($attendanceRecord->date, 'Asia/Tokyo')->setTime(12, 0)->utc();
            },

            'break_out' => function (array $attributes) {
                $attendanceRecord = AttendanceRecord::findOrFail($attributes['attendance_record_id']);

                return Carbon::parse($attendanceRecord->date, 'Asia/Tokyo')->setTime(13, 0)->utc();
            },
        ];
    }
}
