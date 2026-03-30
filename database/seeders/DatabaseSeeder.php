<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Crear los Roles
        $roles = [
            [
                'nombre' => 'Super_admin', 
                'descripcion' => 'Control total del sistema. Administra: configuración global, catálogos, seguridad, usuarios/roles, bitácora completa.'
            ],
            [
                'nombre' => 'Administrador_Seguridad', 
                'descripcion' => 'Administra la operación del sitio. Crea/edita: puntos de acceso, reglas de acceso, catálogos, turnos, alertas.'
            ],
            [
                'nombre' => 'Jefe_de_Turno', 
                'descripcion' => 'Coordina guardias por turno. Autoriza accesos, revisa incidencias, valida cierres de visitas/vehículos.'
            ],
            [
                'nombre' => 'Guardia_de_Acceso', 
                'descripcion' => 'Operación diaria en caseta. Registra: entradas/salidas, pases temporales, novedades básicas.'
            ],
            [
                'nombre' => 'Operador_de_Monitoreo', 
                'descripcion' => 'Vigilancia y evidencia. Registra incidentes con evidencias (fotos/archivos).'
            ],
            [
                'nombre' => 'Auditor', 
                'descripcion' => 'Solo lectura. Puede ver bitácoras, reportes y trazabilidad.'
            ],
            [
                'nombre' => 'Recepcion', 
                'descripcion' => 'Genera pases de visita programada sin operar caseta.'
            ],
            [
                'nombre' => 'Inquilino', 
                'descripcion' => 'Usuario interno que aprueba/niega accesos a su área o visitas a su nombre.'
            ],
        ];
        

        foreach ($roles as $rol) {
            Rol::create($rol);
        }

        // 2. Buscar el ID del Super admin para asegurar la relación
        $superAdminRole = Rol::where('nombre', 'Super admin')->first();

        // 3. Crear un usuario con cada rol
        User::create([
            'name' => 'Admin Inicial',
            'email' => 'admin@ejemplo.com',
            'password' => Hash::make('password123'),
            'rol_id' => 1, // Asignación dinámica más segura
            'telefono' => '123456789',
            'activo' => true,
        ]);

        // Crear usuarios para los demás roles con teléfonos únicos
        $rolesData = [
            'Administrador_Seguridad' => ['name' => 'Admin Seguridad', 'email' => 'admin.seguridad@ejemplo.com', 'telefono' => '987654321'],
            'Jefe_de_Turno' => ['name' => 'Jefe Turno', 'email' => 'jefe.turno@ejemplo.com', 'telefono' => '456789123'],
            'Guardia_de_Acceso' => ['name' => 'Guardia Acceso', 'email' => 'guardia.acceso@ejemplo.com', 'telefono' => '321654987'],
            'Operador_de_Monitoreo' => ['name' => 'Operador Monitoreo', 'email' => 'operador.monitoreo@ejemplo.com', 'telefono' => '654321789'],
            'Auditor' => ['name' => 'Auditor Sistema', 'email' => 'auditor@ejemplo.com', 'telefono' => '789123456'],
            'Recepcion' => ['name' => 'Recepcionista', 'email' => 'recepcion@ejemplo.com', 'telefono' => '159753486'],
            'Inquilino' => ['name' => 'Inquilino', 'email' => 'inquilino@ejemplo.com', 'telefono' => '753159864'],
        ];

        foreach ($rolesData as $rolNombre => $userData) {
            $rol = Rol::where('nombre', $rolNombre)->first();
            User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make('password123'),
            'rol_id' => $rol->id,
            'telefono' => $userData['telefono'],
            'activo' => true,
            ]);
        }

        $this->call([
        CatalogoMotivosVisitaSeeder::class,
        CatalogoAreasDestinoSeeder::class,
        CatalogoTiposIdentificacionSeeder::class,
        CatalogoEmpresasSeeder::class,
        PuntosAccesosSeeder::class,
        TurnoSeeder::class,
       // DatosHistoricosSeeder::class,
    ]);
    }
}   
