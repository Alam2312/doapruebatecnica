@extends('layouts.principal')

@section('title', 'Inicio - Sistema de Gestión de Citas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="jumbotron p-5 rounded mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 mb-3">Sistema de Gestión de Citas</h1>
                    <p class="lead mb-3">Administra tus clientes y citas de manera eficiente y profesional</p>
                    <hr class="my-4" style="border-color: var(--corporate-yellow);">
                    <p class="mb-0">Utiliza las opciones del menú para gestionar clientes y programar citas con total control y seguimiento.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-calendar-check fa-5x mb-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x mb-3"></i>
                <h5 class="card-title">Gestión de Clientes</h5>
                <p class="card-text">Administra la información de tus clientes, crea, edita y elimina registros de manera eficiente.</p>
                <a href="{{ route('clientes') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right me-1"></i>Ir a Clientes
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                <h5 class="card-title">Gestión de Citas</h5>
                <p class="card-text">Programa, modifica y gestiona las citas de tus clientes con filtros avanzados y validaciones.</p>
                <a href="{{ route('citas') }}" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i>Ir a Citas
                </a>
            </div>
        </div>
    </div>
</div>

@endsection