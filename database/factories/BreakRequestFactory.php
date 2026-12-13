<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BreakRequest>
 */
class BreakRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'new_break_in' => function (array $attributes) {
                $application = Application::findOrFail($attributes['application_id']);

                return Carbon::parse($application->attendanceRecord->date, 'Asia/Tokyo')->setTime(12, 30)->utc();
            },
            'new_break_out' => function (array $attributes) {
                $application = Application::findOrFail($attributes['application_id']);

                return Carbon::parse($application->attendanceRecord->date, 'Asia/Tokyo')->setTime(13, 30)->utc();
            },
        ];
    }
}
