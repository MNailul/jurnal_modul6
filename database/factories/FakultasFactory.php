<?php

namespace Database\Factories;

use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;

class FakultasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_fakultas' => $this->faker->company() . ' Fakultas',
            'kode_fakultas' => strtoupper($this->faker->unique()->bothify('FK##')),
        ];
    }
}
