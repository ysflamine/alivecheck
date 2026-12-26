<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use Illuminate\Support\Facades\Http;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        Service::create($request->validated());
        return redirect()->route('services.index')->with('exito', 'Servicio añadido al monitoreo correctamente.');
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(StoreServiceRequest $request, Service $service)
    {
        $service->update($request->validated());
        return redirect()->route('services.index')->with('exito', 'Servicio actualizado correctamente.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('exito', 'Servicio eliminado del monitoreo.');
    }


    public function check(Service $service)
    {
        $status = 'down';
        $responseTime = null;
        $httpStatus = null;

        try {
            $startTime = microtime(true);
            $respuesta = Http::timeout(5)->get($service->target);
            $responseTime = round((microtime(true) - $startTime) * 1000); // Milisegundos
            $httpStatus = $respuesta->status();

            if ($respuesta->successful()) {
                $status = 'up';
            }
        } catch (\Throwable $e) {
            $status = 'down';
        }

        $service->update([     
            'last_status'        => $status,         
            'last_checked_at'    => now(),
            'last_response_time' => $responseTime, 
        ]);

        if ($status === 'up') {
            $mensaje = "✓ Operativo. Latencia: {$responseTime}ms";
        } elseif ($httpStatus !== null) {
            $mensaje = "✕ Respondió con HTTP {$httpStatus}. Latencia: {$responseTime}ms.";
        } else {
            $mensaje = '✕ Sin respuesta: no se pudo completar la conexión.';
        }

        $tipoAlerta = $status === 'up' ? 'success' : 'danger';

        return redirect()
            ->route('services.index')
            ->with('exito', $mensaje)
            ->with('tipo_alerta', $tipoAlerta);
    }
}