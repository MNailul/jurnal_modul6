<?php

namespace Database\Factories;

use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramStudiFactory extends Factory
{

    public function definition(): array
    {
        return [
            'nama_program_studi' => $this->faker->jobTitle(),
            'kode_program_studi' => strtoupper($this->faker->unique->bothify('PRD##')),
            'fakultas_id' => Fakultas::factory(),
        ];
    }
}
