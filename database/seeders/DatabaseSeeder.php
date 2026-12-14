<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CurriculumSeeder::class);

        $adminEmail = Str::lower(trim((string) env('ADMIN_EMAIL')));
        $adminPassword = (string) env('ADMIN_PASSWORD');

        if ($adminEmail !== '' && $adminPassword !== '') {
            User::query()->firstOrCreate(
                ['correo_institucional' => $adminEmail],
                [
                    'nombre' => 'Administrador',
                    'apellido' => 'del sistema',
                    'password' => Hash::make($adminPassword),
                    'carrera' => '',
                    'rol' => 'ADMIN',
                    'is_active' => true,
                ],
            );
        }
    }
}
