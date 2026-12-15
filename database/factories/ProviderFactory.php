<?php

namespace Database\Factories;

use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Provider> */
class ProviderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'business_name' => fake()->company(),
            'contact_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => 'secret-password-1',
            'ssm_number' => '201901000005',
            'whatsapp' => '+60123456789',
            'address' => '1 Jalan Contoh, 63000 Cyberjaya',
            'state' => 'Selangor',
        ];
    }
}
