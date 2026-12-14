@extends('layouts.app')
@section('titulo', 'Acceso restringido')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card text-center">
            <div class="card-body py-5">
                <span class="fs-burbuja d-inline-grid mx-auto mb-3" style="width: 72px; height: 72px; border-radius: 22px; place-items: center; background: var(--fs-degradado); color: #fff; font-size: 2rem;">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <h1 class="h3">Acceso restringido</h1>
                <p class="text-muted mb-4">
                    Esta sección es solo para el <strong>administrador</strong>.<br>
                    Con el rol de vendedor puedes facturar, registrar clientes y devoluciones, y consultar los artículos.
                </p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="bi bi-grid-1x2"></i> Volver al panel</a>
            </div>
        </div>
    </div>
</div>
@endsection
