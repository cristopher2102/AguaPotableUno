<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UsuarioSistemaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'usuario' => fake()->userName(),
            'password_hash' => Hash::make('password'),
            'activo' => true,
            'idPersona' => null,
        ];
    }
}
