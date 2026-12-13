<?php

namespace Database\Factories;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AttendanceRecord>
 */
class AttendanceRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-1 month', '-1 day', 'Asia/Tokyo')->format('Y-m-d');

        $clockIn = Carbon::parse($date, 'Asia/Tokyo')->setTime(9, 0)->utc();

        $clockOut = Carbon::parse($date, 'Asia/Tokyo')->setTime(18, 0)->utc();

        return [
            'user_id' => User::factory(),
            'date' => $date,
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'comment' => null,
        ];
    }
}
