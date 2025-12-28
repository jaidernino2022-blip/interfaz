@extends('layouts.main')

@section('title', 'Ejercicio 2: Formulario Usable')

@section('content')
<div class="form-container">
    <h1>Formulario de Contacto</h1>
    <p class="text-center text-muted mb-4">Un formulario diseñado para una experiencia de usuario clara y sencilla.</p>
    
    <form action="#" method="POST" novalidate>
        <!-- Campo Nombre -->
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Ana García" required>
            <div class="invalid-feedback">
                Por favor, ingresa tu nombre.
            </div>
        </div>

        <!-- Campo Correo -->
        <div class="mb-3">
            <label for="correo" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
            <div class="invalid-feedback">
                Por favor, ingresa un correo electrónico válido.
            </div>
        </div>

        <!-- Campo Teléfono -->
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono (Opcional)</label>
            <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Ej: +52 1 55 1234 5678">
            {{-- No se requiere validación estricta para el campo opcional --}}
        </div>

        <!-- Campo Mensaje -->
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje</label>
            <textarea class="form-control" id="mensaje" name="mensaje" rows="4" placeholder="Escribe aquí tu consulta..." required></textarea>
            <div class="invalid-feedback">
                Por favor, escribe un mensaje.
            </div>
        </div>

        <!-- Botón de Envío -->
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg submit-btn">Enviar Mensaje</button>
        </div>
    </form>
    <div class="text-center mt-4">
         <a href="/" class="btn btn-secondary">Volver al Menú Principal</a>
    </div>
</div>
@endsection