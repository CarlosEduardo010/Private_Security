<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Usuarios\persona;
use App\Models\Vehiculos\vehiculos;
use App\Models\Vehiculos\accesos_vehiculares;
use App\Models\Visitas_bloqueos\visitas;
use App\Models\Evidencias_Incidentes\incidentes;
use App\Models\Visitas_bloqueos\bloqueo;
use App\Models\Catalogos\catalogo_empresas;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Catalogos\catalogo_motivos_visita;
use App\Models\Catalogos\catalogo_tipos_identificacion;
use App\Models\Condominios_Accesos\puntos_acceso;
use Database\Seeders\CatalogoEmpresasSeeder;
use Database\Seeders\CatalogoAreasDestinoSeeder;
use Database\Seeders\CatalogoMotivosVisitaSeeder;
use Database\Seeders\CatalogoTiposIdentificacionSeeder;
use Database\Seeders\PuntosAccesosSeeder;

class DatosHistoricosSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCatalogosIfEmpty();
        $this->seedUsersIfEmpty();

        $this->seedPersonasVehiculos();

        $desde = now()->subMonths(4)->startOfDay();
        $hasta = now();

        $this->seedVisitas($desde, $hasta);
        $this->seedAccesosVehiculares($desde, $hasta);
        $this->seedIncidentes($desde, $hasta);
        $this->seedBloqueos();
        $this->seedAlertasRecientes();
    }

    private function seedCatalogosIfEmpty(): void
    {
        if (catalogo_empresas::query()->count() === 0) {
            $this->call(CatalogoEmpresasSeeder::class);
        }
        if (catalogo_areas_destino::query()->count() === 0) {
            $this->call(CatalogoAreasDestinoSeeder::class);
        }
        if (catalogo_motivos_visita::query()->count() === 0) {
            $this->call(CatalogoMotivosVisitaSeeder::class);
        }
        if (catalogo_tipos_identificacion::query()->count() === 0) {
            $this->call(CatalogoTiposIdentificacionSeeder::class);
        }
        if (puntos_acceso::query()->count() === 0) {
            $this->call(PuntosAccesosSeeder::class);
        }
    }

    private function seedUsersIfEmpty(): void
    {
        if (User::query()->count() === 0) {
            User::factory()->count(8)->create();
        }
    }

    private function seedPersonasVehiculos(): void
    {
        $personasTarget = 80;
        $vehiculosTarget = 50;

        $personasFaltantes = max(0, $personasTarget - persona::query()->count());
        if ($personasFaltantes > 0) {
            persona::factory()->count($personasFaltantes)->create();
        }

        $vehiculosFaltantes = max(0, $vehiculosTarget - vehiculos::query()->count());
        if ($vehiculosFaltantes > 0) {
            vehiculos::factory()->count($vehiculosFaltantes)->create();
        }
    }

    private function seedVisitas(Carbon $desde, Carbon $hasta): void
    {
        $visitasTarget = 50;
        $faltantes = max(0, $visitasTarget - visitas::query()->count());

        if ($faltantes <= 0) {
            return;
        }

        visitas::factory()
            ->count($faltantes)
            ->state(new Sequence(function () use ($desde, $hasta) {
                $entrada = fake()->dateTimeBetween($desde, $hasta);
                $status = fake()->randomElement(['ACTIVA', 'CERRADA']);
                $salida = null;

                if ($status === 'CERRADA') {
                    $salida = Carbon::instance($entrada)->addMinutes(fake()->numberBetween(30, 240));
                    if ($salida->greaterThan(now())) {
                        $salida = now();
                    }
                }

                return [
                    'fecha_hora_entrada' => $entrada,
                    'fecha_hora_salida' => $salida,
                    'status' => $status,
                    'created_at' => $entrada,
                    'updated_at' => $salida ?? $entrada,
                ];
            }))
            ->create();
    }

    private function seedAccesosVehiculares(Carbon $desde, Carbon $hasta): void
    {
        $accesosTarget = 30;
        $faltantes = max(0, $accesosTarget - accesos_vehiculares::query()->count());

        if ($faltantes <= 0) {
            return;
        }

        accesos_vehiculares::factory()
            ->count($faltantes)
            ->state(new Sequence(function () use ($desde, $hasta) {
                $entrada = fake()->dateTimeBetween($desde, $hasta);
                $status = fake()->randomElement(['ACTIVA', 'CERRADA']);
                $salida = null;

                if ($status === 'CERRADA') {
                    $salida = Carbon::instance($entrada)->addMinutes(fake()->numberBetween(30, 240));
                    if ($salida->greaterThan(now())) {
                        $salida = now();
                    }
                }

                return [
                    'fecha_hora_entrada' => $entrada,
                    'fecha_hora_salida' => $salida,
                    'status' => $status,
                    'created_at' => $entrada,
                    'updated_at' => $salida ?? $entrada,
                ];
            }))
            ->create();
    }

    private function seedIncidentes(Carbon $desde, Carbon $hasta): void
    {
        $incidentesTarget = 40;
        $faltantes = max(0, $incidentesTarget - incidentes::query()->count());

        if ($faltantes <= 0) {
            return;
        }

        $visitasIds = visitas::query()->pluck('id');
        $accesosIds = accesos_vehiculares::query()->pluck('id');

        incidentes::factory()
            ->count($faltantes)
            ->state(new Sequence(function () use ($desde, $hasta, $visitasIds, $accesosIds) {
                $fecha = fake()->dateTimeBetween($desde, $hasta);
                $link = fake()->randomElement(['visita', 'vehiculo', 'none']);

                return [
                    'fecha_hora' => $fecha,
                    'created_at' => $fecha,
                    'updated_at' => $fecha,
                    'visita_id' => $link === 'visita' && $visitasIds->isNotEmpty() ? $visitasIds->random() : null,
                    'acceso_vehicular_id' => $link === 'vehiculo' && $accesosIds->isNotEmpty() ? $accesosIds->random() : null,
                    'tipo' => fake()->randomElement(['ACCESO_DENEGADO', 'ALTERCADO', 'OBJETO', 'ROBO', 'OTRO']),
                    'prioridad' => fake()->randomElement(['BAJA', 'MEDIA', 'ALTA']),
                    'status' => fake()->randomElement(['ABIERTO', 'SEGUIMIENTO', 'CERRADO']),
                ];
            }))
            ->create();
    }

    private function seedBloqueos(): void
    {
        $bloqueosTarget = 20;
        $faltantes = max(0, $bloqueosTarget - bloqueo::query()->count());

        if ($faltantes <= 0) {
            return;
        }

        $incidentesIds = incidentes::query()->pluck('id');

        bloqueo::factory()
            ->count($faltantes)
            ->state(new Sequence(function () use ($incidentesIds) {
                return [
                    'incidente_id' => $incidentesIds->isNotEmpty() ? $incidentesIds->random() : null,
                ];
            }))
            ->create();
    }

    private function seedAlertasRecientes(): void
    {
        $guardiaId = User::query()->inRandomOrder()->value('id');
        $puntoId = puntos_acceso::query()->inRandomOrder()->value('id');

        if ($guardiaId && $puntoId) {
            incidentes::factory()
                ->count(5)
                ->state(new Sequence(function () use ($guardiaId, $puntoId) {
                    $fecha = now()->subMinutes(fake()->numberBetween(10, 600));

                    return [
                        'tipo' => 'ACCESO_DENEGADO',
                        'prioridad' => fake()->randomElement(['MEDIA', 'ALTA']),
                        'status' => 'ABIERTO',
                        'reportado_por_id' => $guardiaId,
                        'punto_acceso_id' => $puntoId,
                        'fecha_hora' => $fecha,
                        'created_at' => $fecha,
                        'updated_at' => $fecha,
                    ];
                }))
                ->create();
        }

        visitas::factory()
            ->count(6)
            ->state(new Sequence(function () {
                $entrada = now()->subHours(fake()->numberBetween(13, 36));

                return [
                    'status' => 'ACTIVA',
                    'fecha_hora_entrada' => $entrada,
                    'fecha_hora_salida' => null,
                    'created_at' => $entrada,
                    'updated_at' => $entrada,
                ];
            }))
            ->create();

        accesos_vehiculares::factory()
            ->count(6)
            ->state(new Sequence(function () {
                $entrada = now()->subHours(fake()->numberBetween(13, 36));

                return [
                    'status' => 'ACTIVA',
                    'fecha_hora_entrada' => $entrada,
                    'fecha_hora_salida' => null,
                    'created_at' => $entrada,
                    'updated_at' => $entrada,
                ];
            }))
            ->create();
    }
}
