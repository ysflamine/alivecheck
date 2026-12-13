<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Service;
use Illuminate\Support\Facades\Http;

#[Signature('services:check-all')]
#[Description('Comprueba automáticamente el estado y la latencia de todos los servicios registrados')]
class CheckAllServices extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $services = Service::all();
        
        if ($services->isEmpty()) {
            $this->warn('⚠︎ No hay servicios registrados para comprobar.');
            return Command::SUCCESS;
        }

        $this->info("↻ Iniciando comprobación de {$services->count()} servicios...");

        foreach ($services as $service) {
            $status = 'down';
            $responseTime = null;

            try {
                $startTime = microtime(true);
                $respuesta = Http::timeout(5)->get($service->target);
                $responseTime = round((microtime(true) - $startTime) * 1000); //milisegundos

                if ($respuesta->successful()) {
                    $status = 'up';
                }
            } catch (\Throwable $e) {
                $status = 'down';
            }

            // actualiza el servicio en la base de datos
            $service->update([
                'last_status'        => $status,
                'last_checked_at'    => now(),
                'last_response_time' => $responseTime,
            ]);

            // salida para la consola
            $icon = $status === 'up' ? '✓' : '✕';
            $this->line("{$icon} {$service->name}: {$status} ({$responseTime}ms)");
        }

        $this->info('✦ Comprobación de servicios finalizada correctamente.');
        
        return Command::SUCCESS;
    }
}