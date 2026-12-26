<x-layouts.app titulo="AliveCheck - Panel de Monitorización">
@if (session('exito'))
    <x-alert :type="session('tipo_alerta', 'success')" :message="session('exito')"/>
@endif
<div class="row">
@forelse ($services as $service)
    <!-- diseño de cada tarjeta -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $service->name }}</h5>
                <p class="card-text">{{ $service->target }}</p>
                <p class="card-text"><small class="text-muted">Última verificación: {{ $service->last_checked_at?->diffForHumans() ?? 'Nunca' }}</small></p> <!-- operador nullsafe, permite acceder a métodos y propiedades de un objeto que puede ser null -->
                <p class="card-text"><small class="text-muted">Estado: 
                    @if ($service->last_status === 'up')
                        <span class="badge bg-success">Activo</span>
                    @elseif ($service->last_status === 'down')
                        <span class="badge bg-danger">Caído</span>
                    @else
                        <span class="badge bg-secondary">Desconocido</span>
                    @endif
                </small></p>
                <p class="card-text">
                    <small class="text-muted">
                        Latencia:
                        @if ($service->last_response_time === null)
                            @if ($service->last_status === 'down')
                                <span class="badge bg-danger">Sin respuesta</span>
                            @else
                                <span class="badge bg-secondary">Sin medición</span>
                            @endif
                        @elseif ($service->last_response_time < 500)
                            <span class="badge bg-success">{{ $service->last_response_time }} ms</span>
                        @elseif ($service->last_response_time < 2000)
                            <span class="badge bg-warning text-dark">{{ $service->last_response_time }} ms</span>
                        @else
                            <span class="badge bg-danger">{{ $service->last_response_time }} ms</span>
                        @endif
                    </small>
                </p>
                <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil-fill"></i>
                        <span class="visually-hidden">Editar {{ $service->name }}</span>
                    </a>                    
                    <form action="{{ route('services.check', $service) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-primary" type="submit">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span class="visually-hidden">Comprobar servicio</span>
                        </button>
                    </form>
                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteServiceModal{{ $service->id }}">
                        <i class="bi bi-trash-fill"></i>
                        <span class="visually-hidden">Eliminar {{ $service->name }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteServiceModal{{ $service->id }}" tabindex="-1" aria-labelledby="deleteServiceModalLabel{{ $service->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteServiceModalLabel{{ $service->id }}">Eliminar servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que quieres eliminar <strong>{{ $service->name }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form action="{{ route('services.destroy', $service) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <!-- mensaje: "No hay servicios registrados aún" con una alerta de Bootstrap -->
    <div class="alert alert-info" role="alert"> No hay servicios registrados aún. <a href="{{ route('services.create') }}" class="alert-link">Añade un servicio</a> para empezar a monitorizar. </div>
@endforelse
</div>
</x-layouts.app>