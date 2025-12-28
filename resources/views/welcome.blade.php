@extends('layouts.main')

@section('title', 'Página Principal - Ejercicios UI/UX')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="text-center p-5 bg-white shadow-lg rounded-3">
        <h1 class="display-5 fw-bold mb-4">Tarea: Diseño de Interfaz UX/UI</h1>
        <p class="lead mb-5">
            Navega a través de los diferentes ejercicios para evaluar la implementación de los prototipos.
        </p>
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <a href="{{ url('/ejercicio1') }}" class="btn btn-primary btn-lg px-4 gap-3">
                <i class="fas fa-desktop me-2"></i>
                Ejercicio 1: Landing Page
            </a>
            <a href="{{ url('/ejercicio2') }}" class="btn btn-success btn-lg px-4 gap-3">
                <i class="fas fa-edit me-2"></i>
                Ejercicio 2: Formulario
            </a>
            <a href="{{ url('/ejercicio3') }}" class="btn btn-info btn-lg px-4 gap-3 text-dark">
                <i class="fas fa-chart-line me-2"></i>
                Ejercicio 3: Dashboard
            </a>
        </div>
    </div>
</div>
@endsection