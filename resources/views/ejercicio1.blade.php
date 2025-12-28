@extends('layouts.main')

@section('title', 'Ejercicio 1: Landing Page')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-rocket me-2"></i>
                    Mi Marca
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Servicios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contacto</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="text-center text-white d-flex align-items-center justify-content-center" style="height: 60vh; background: url('https://placehold.co/1920x1080/343a40/ffffff?text=Hero+Image') no-repeat center center; background-size: cover;">
            <div class="p-5" style="background-color: rgba(0, 0, 0, 0.5); border-radius: 15px;">
                <h1 class="display-4 fw-bold">Innovación y Diseño a tu Alcance</h1>
                <p class="lead my-3">Creamos soluciones digitales que impulsan el crecimiento de tu negocio.</p>
                <a href="#" class="btn btn-primary btn-lg mt-3">¡Comienza Ahora!</a>
            </div>
        </section>

        <!-- Services/Features Section -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-5">Nuestros Servicios</h2>
                <div class="row g-4">
                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Desarrollo Web</h5>
                                <p class="card-text">Aplicaciones web a medida, rápidas, seguras y escalables para cumplir tus objetivos.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="fas fa-palette fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Diseño UI/UX</h5>
                                <p class="card-text">Interfaces intuitivas y atractivas que garantizan la mejor experiencia de usuario.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Desarrollo Móvil</h5>
                                <p class="card-text">Creamos apps para iOS y Android que conectan con tus clientes dondequiera que estén.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-4">
        <div class="container">
            <p class="mb-0">&copy; 2025 Mi Marca. Todos los derechos reservados.</p>
            <p class="mb-0">Contacto: <a href="mailto:info@mimarca.com" class="text-white">info@mimarca.com</a></p>
            <div>
                <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
            </div>
             <a href="/" class="btn btn-secondary mt-3">Volver al Menú Principal</a>
        </div>
    </footer>
</div>
@endsection