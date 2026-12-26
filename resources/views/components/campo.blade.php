@props(['nombre', 'etiqueta', 'tipo' => 'text', 'placeholder' => '', 'valor' => '', 'requerido' => true])
<div class="mb-3">
    {{-- etiqueta--}}
    <label for="{{ $nombre }}" class="form-label fw-medium">{{ $etiqueta }}</label>
    {{-- input--}}
    {{-- old() es para que si hay error en el formulario el usuario no tenga que volver a escribirlo--}}
    {{-- para la seccion error/enderror, he copiado eso de la documentacion oficial, indica que si hay error en mi caso, metera la palabra is-invalid en meido "class="form-control is-invalid"" si no ignora y la clase quedaria normal "class="form-control" --}}
    <input type="{{ $tipo }}" name="{{ $nombre }}" id="{{ $nombre }}" value="{{ old($nombre, $valor) }}" placeholder="{{ $placeholder }}" class="form-control focus-ring focus-ring-primary @error($nombre) is-invalid @enderror" @if ($requerido) required @endif>
    {{-- mensaje de error--}}
    @error($nombre)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
