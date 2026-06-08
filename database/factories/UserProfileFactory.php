<?php

namespace Database\Factories;

use App\Models\UserProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserProfileFactory extends Factory
{
    protected $model = UserProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'institution' => fake()->company(),
            'department' => fake()->randomElement(['Computer Science', 'Engineering', 'Mathematics', 'Physics']),
            'academic_role' => fake()->randomElement(['Professor', 'Associate Professor', 'Lecturer', 'Researcher']),
            'phone' => fake()->phoneNumber(),
            'biography' => fake()->paragraph(),
            'photo' => null,
            'header_image' => null,
            'language' => 'id',
            'notification_email' => true,
            'notification_push' => true,
            'notification_weekly' => false,
        ];
    }
}
