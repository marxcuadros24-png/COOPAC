<?php

namespace Database\Seeders;

use App\Models\Comunicado;
use App\Models\Convocatoria;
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
                'password' => Hash::make((string) env('ADMIN_INITIAL_PASSWORD', 'coopancas2026')),
            ]
        );

        if (Comunicado::query()->count() === 0) {
            Comunicado::query()->create([
                'image_path' => 'comunicados/comunicado-inicio-clases.jpg',
                'alt' => 'Campaña Escolar COOPANCAS: Préstamos Inicio de Clases',
                'sort_order' => 1,
                'is_active' => true,
            ]);

            Comunicado::query()->create([
                'image_path' => 'comunicados/comunicado-ahorro.jpg',
                'alt' => 'Comunicado COOPANCAS: Campaña de Ahorro 2026 en Coracora',
                'sort_order' => 2,
                'is_active' => true,
            ]);

            Comunicado::query()->create([
                'image_path' => 'comunicados/comunicado-estudios.jpg',
                'alt' => 'Comunicado COOPANCAS: Créditos para Estudios — Horario de atención',
                'sort_order' => 3,
                'is_active' => true,
            ]);
        }

        if (Convocatoria::query()->count() === 0) {
            Convocatoria::query()->create([
                'image_path' => 'convocatorias/convocatoria-analista.jpg',
                'bases_pdf_path' => 'convocatorias/bases-analista-creditos.pdf',
                'alt' => 'Convocatoria Laboral COOPANCAS: Analista de Créditos en Coracora',
                'sort_order' => 1,
                'is_active' => true,
            ]);

            Convocatoria::query()->create([
                'image_path' => 'convocatorias/convocatoria-caja.jpg',
                'bases_pdf_path' => 'convocatorias/bases-asistente-caja.pdf',
                'alt' => 'Convocatoria COOPANCAS 2026: Asistente de Operaciones y Caja',
                'sort_order' => 2,
                'is_active' => true,
            ]);
        }
    }
}
