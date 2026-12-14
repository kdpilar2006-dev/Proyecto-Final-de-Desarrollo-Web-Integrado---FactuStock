@extends('layouts.app')
@section('titulo', 'Catálogos')

@section('contenido')
@include('partials.encabezado', ['titulo' => 'Catálogos del sistema', 'icono' => 'gear'])

<div class="row g-3">
    @foreach ($catalogos as $tabla => $cat)
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>{{ $cat['titulo'] }}</strong></div>
                <div class="card-body pb-0">
                    <form action="{{ route('catalogos.store', $tabla) }}" method="POST" class="input-group input-group-sm mb-3">
                        @csrf
                        <input type="text" name="descripcion" maxlength="{{ $cat['max'] }}" class="form-control" placeholder="Nuevo..." required>
                        <button class="btn btn-primary"><i class="bi bi-plus-lg"></i></button>
                    </form>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($cat['items'] as $item)
                        <li class="list-group-item py-1" data-catalogo-item>
                            <div class="d-flex justify-content-between align-items-center gap-2" data-vista>
                                <span><small class="text-muted">{{ $item->id }}.</small> {{ $item->descripcion }}</span>
                                <span class="d-flex gap-2 flex-shrink-0">
                                    <button type="button" class="btn btn-link btn-sm p-0" data-editar title="Editar"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('catalogos.destroy', [$tabla, $item->id]) }}" method="POST" data-confirmar="¿Eliminar «{{ $item->descripcion }}»?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-link btn-sm text-danger p-0" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </span>
                            </div>
                            <form action="{{ route('catalogos.update', [$tabla, $item->id]) }}" method="POST" class="input-group input-group-sm my-1 d-none" data-formulario>
                                @csrf @method('PUT')
                                <input type="text" name="descripcion" value="{{ $item->descripcion }}" maxlength="{{ $cat['max'] }}" class="form-control" required>
                                <button class="btn btn-primary" title="Guardar"><i class="bi bi-check-lg"></i></button>
                                <button type="button" class="btn btn-outline-secondary" data-cancelar title="Cancelar"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    // Edición en línea de catálogos
    document.querySelectorAll('[data-catalogo-item]').forEach(li => {
        const vista = li.querySelector('[data-vista]');
        const form = li.querySelector('[data-formulario]');
        const input = form.querySelector('input[name="descripcion"]');
        const original = input.value;
        li.querySelector('[data-editar]').addEventListener('click', () => {
            vista.classList.add('d-none'); form.classList.remove('d-none'); input.focus(); input.select();
        });
        const cancelar = () => { input.value = original; form.classList.add('d-none'); vista.classList.remove('d-none'); };
        form.querySelector('[data-cancelar]').addEventListener('click', cancelar);
        input.addEventListener('keydown', e => { if (e.key === 'Escape') cancelar(); });
    });
</script>
@endpush
