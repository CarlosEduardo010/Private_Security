<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pagos_Sitios\pago_sitio;
use App\Models\Pagos_Sitios\sitio_inquilino;
use App\Models\Pagos_Sitios\sitio_renta;

class GenerarCargosMensuales extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generar-cargos-mensuales';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera los cargos mensuales de renta para inquilinos activos';

    /**
     * Execute the console command.
     */
    public function handle()
        {
            $asignaciones = sitio_inquilino::all(); // Obtener todos los inquilinos actuales
            $mes = now()->month;
            $anio = now()->year;

            foreach ($asignaciones as $asig) {
                $renta = sitio_renta::where('area_destino_id', $asig->area_destino_id)
                                    ->where('tipo', 'mensual')
                                    ->first();

                if ($renta) {
                    pago_sitio::firstOrCreate(
                        [
                            'sitio_inquilino_id' => $asig->id,
                            'mes_correspondiente' => $mes,
                            'anio_correspondiente' => $anio,
                        ],
                        [
                            'monto_pagado' => $renta->costo,
                            'pagado' => false,
                        ]
                    );
                }
            }
            $this->info("Cargos de renta generados para el mes $mes/$anio");
        }
}
