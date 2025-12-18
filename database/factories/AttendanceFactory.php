<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Attendance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = $this->faker->time('H:i:s');
        $checkOut = $this->faker->time('H:i:s');

        // Ensure check_out is after check_in
        if (strtotime($checkOut) <= strtotime($checkIn)) {
            $checkOut = date('H:i:s', strtotime($checkIn) + rand(3600, 28800)); // 1-8 hours later
        }

        $workingHours = (strtotime($checkOut) - strtotime($checkIn)) / 3600;

        return [
            'user_id' => User::factory(),
            'date' => $this->faker->dateTimeBetween('-7 days', 'now')->format('Y-m-d'),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'working_hours' => round($workingHours, 2),
            'status' => $this->faker->randomElement(['present', 'absent', 'late', 'half_day']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
