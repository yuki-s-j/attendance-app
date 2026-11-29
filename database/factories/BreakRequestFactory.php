<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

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

                return $application->attendanceRecord->date . ' 12:30:00';
            },
            'new_break_out' => function (array $attributes) {
                $application = Application::findOrFail($attributes['application_id']);

                return $application->attendanceRecord->date . ' 13:30:00';
            },
        ];
    }
}
