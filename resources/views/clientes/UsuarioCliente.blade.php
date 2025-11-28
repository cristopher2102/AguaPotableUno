@extends('layouts.app')

@section('title', 'Registro de Clientes')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                {{-- Encabezado: título, contador, buscadores y botón --}}
                @include('clientes.partials.encabezado')

                {{-- Tabla de clientes --}}
                @include('clientes.partials.tabla_clientes')

                {{-- Modales --}}
                @include('clientes.partials.modal_crear')
                @include('clientes.partials.modal_ver')
                @include('clientes.partials.modal_editar')
                @include('clientes.partials.modal_inactivar')

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('clientes.scripts.usuarios_js')
@endpush
