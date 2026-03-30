<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\DashboardTestSeeder;

class SeedDashboardTest extends Command
{
    protected $signature = 'seed:dashboard-test';
    protected $description = 'Crea datos de prueba para testear el dashboard';

    public function handle()
    {
        $this->info('🔄 Creando datos de prueba para el dashboard...');
        
        $this->call('db:seed', [
            '--class' => DashboardTestSeeder::class,
        ]);

        $this->info('✅ Dashboard test data creado correctamente');
        $this->info('Ve a: http://localhost:8000/dashboard');
    }
}
