<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => $this->faker->unique()->numerify('STU###'), // STU001, STU234...
            'status' => $this->faker->randomElement(['PRESENT', 'ABSENT', 'LATE']),
            'confirmed_at' => $this->faker->dateTime(),
            'created_at' => now(),
            'updated_at' => now(),
            'class_session_id' => $this->faker->numberBetween(1, 5),
            'arrival_time' => $this->faker->dateTime(),
            'remarks' => $this->faker->sentence(),
            'is_makeup_redeemed' => $this->faker->boolean(),
            'is_pop_in' => $this->faker->boolean(),
            'enrollment_type' => $this->faker->randomElement(['REGULAR', 'TRANSFER', 'SPECIAL']),
            'subject_id' => $this->faker->numberBetween(1, 5),
            'transferred_from_session_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}

