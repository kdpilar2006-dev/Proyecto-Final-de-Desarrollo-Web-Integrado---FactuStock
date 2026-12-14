<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

/**
 * Usuarios para ingresar al sistema, uno por rol.
 * Cambia las contraseñas antes de publicar el proyecto en un hosting.
 */
class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['Administrador', 'admin@factustock.pe', 'admin123', 'admin'],
            ['Vendedor', 'vendedor@factustock.pe', 'vendedor123', 'vendedor'],
        ];

        foreach ($usuarios as [$nombre, $correo, $clave, $rol]) {
            $usuario = User::firstOrNew(['email' => $correo]);
            // forceFill: "rol" no está en $fillable del modelo User de Laravel
            $usuario->forceFill([
                'name' => $nombre,
                'password' => Hash::make($clave),
                'rol' => $rol,
            ])->save();
        }
    }
}
