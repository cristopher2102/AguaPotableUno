@extends('layouts.app')

@section('title', 'Registro de secciones')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                {{-- Encabezado--}}
                @include('secciones.partials.encabezado')
                <div class="mb-3">
                    <button class="btn btn-success btn-sm" onclick="mostrarActivos()">Mostrar activos</button>
                    <button class="btn btn-secondary btn-sm" onclick="mostrarInactivos()">Mostrar inactivos</button>
                    <button class="btn btn-info btn-sm" onclick="mostrarTodos()">Mostrar todos</button>
                </div>

                {{-- tabla de clientes --}}
                @include('secciones.partials.tabla_clientes')

                {{-- Modales --}}
                @include('secciones.partials.modal_crear')
                @include('secciones.partials.modal_ver')
                @include('secciones.partials.modal_editar')
                @include('secciones.partials.modal_inactivar')

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('secciones.scripts.secciones_js')
@endpush
