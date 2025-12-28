@extends('layouts.main')

@section('title', 'Ejercicio 3: Dashboard Responsive')

@section('content')
<div class="row g-0">
    <!-- Sidebar -->
    <div class="col-lg-2 col-md-3">
        <aside class="sidebar">
            <h4 class="text-white text-center mb-4">AdminPanel</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="fas fa-tachometer-alt fa"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-users fa"></i> Usuarios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-chart-bar fa"></i> Reportes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-box fa"></i> Productos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-cog fa"></i> Configuración
                    </a>
                </li>
                 <li class="nav-item mt-5">
                    <a class="nav-link" href="/">
                        <i class="fas fa-arrow-left fa"></i> Volver al Menú
                    </a>
                </li>
            </ul>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="col-lg-10 col-md-9 p-4">
        <h1 class="mb-4">Dashboard Principal</h1>

        <!-- Info Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="card info-card bg-primary text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Usuarios Activos</h5>
                            <p class="card-text fs-4 fw-bold">1,250</p>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card info-card bg-success text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Ventas del Mes</h5>
                            <p class="card-text fs-4 fw-bold">$15,800</p>
                        </div>
                        <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card info-card bg-warning text-dark">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Nuevos Tickets</h5>
                            <p class="card-text fs-4 fw-bold">85</p>
                        </div>
                        <i class="fas fa-ticket-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card info-card bg-danger text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Carga del Servidor</h5>
                            <p class="card-text fs-4 fw-bold">72%</p>
                        </div>
                        <i class="fas fa-server fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card">
            <div class="card-header">
                Últimos Registros
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Correo</th>
                                <th scope="col">Rol</th>
                                <th scope="col">Fecha de Registro</th>
                                <th scope="col">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">101</th>
                                <td>Carlos Ruiz</td>
                                <td>carlos.r@example.com</td>
                                <td>Admin</td>
                                <td>2023-10-26</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                            <tr>
                                <th scope="row">102</th>
                                <td>Laura Méndez</td>
                                <td>laura.m@example.com</td>
                                <td>Editor</td>
                                <td>2023-10-25</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                            <tr>
                                <th scope="row">103</th>
                                <td>Pedro Gómez</td>
                                <td>pedro.g@example.com</td>
                                <td>Visitante</td>
                                <td>2023-10-25</td>
                                <td><span class="badge bg-warning text-dark">Pendiente</span></td>
                            </tr>
                            <tr>
                                <th scope="row">104</th>
                                <td>Ana Torres</td>
                                <td>ana.t@example.com</td>
                                <td>Editor</td>
                                <td>2023-10-24</td>
                                <td><span class="badge bg-danger">Inactivo</span></td>
                            </tr>
                             <tr>
                                <th scope="row">105</th>
                                <td>Jorge Campos</td>
                                <td>jorge.c@example.com</td>
                                <td>Admin</td>
                                <td>2023-10-22</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection