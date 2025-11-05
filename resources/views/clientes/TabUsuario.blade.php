@extends('layouts.app')

@section('title','Usuarios registrados')

@section('content')
    <div>
        <h3>
            <i class="mdi mdi-account-multiple"></i>Usuarios registrados
        </h3>
    </div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4>Lista de Clientes</h4>
                <p>Aquí puedes visualizar los clientes registrados.</p>

                {{--crear la tabla--}}
                <div class="table-responsive">

                </div>

            </div>
        </div>
    </div>
</div>
