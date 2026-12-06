<?php

namespace Database\Seeders;

use App\Models\Comunicado;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@coopancascocha.com'],
            [
                'name' => 'Administrador COOPANCAS',
                'password' => Hash::make('coopancas2026'),
            ]
        );

        if (Comunicado::query()->count() === 0) {
            Comunicado::query()->create([
                'image_path' => 'comunicados/comunicado-ahorro.jpg',
                'alt' => 'Comunicado COOPANCAS: Campaña de Ahorro 2026 en Coracora',
                'sort_order' => 1,
                'is_active' => true,
            ]);

            Comunicado::query()->create([
                'image_path' => 'comunicados/comunicado-estudios.jpg',
                'alt' => 'Comunicado COOPANCAS: Créditos para Estudios — Horario de atención',
                'sort_order' => 2,
                'is_active' => true,
            ]);
        }
    }
}
