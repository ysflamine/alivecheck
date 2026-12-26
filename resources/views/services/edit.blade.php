<x-layouts.app titulo="AliveCheck - Editar servicio">

    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')

        <x-campo nombre="name" etiqueta="Nombre del servicio" placeholder="Nombre del servicio/web" :valor="$service->name"/>

        <x-campo nombre="target" etiqueta="URL o IP a comprobar" placeholder="Ej: https://www.google.com" :valor="$service->target"/>

        <button type="submit" class="btn btn-primary"> Guardar cambios </button>
    </form>

</x-layouts.app>