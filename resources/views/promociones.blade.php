@extends('layouts.panel')

@section('title', 'Promociones')

@section('content')

<div class="container mt-4">
    <h1 class="mb-4 text-center">🔥 Promociones Especiales</h1>

    <div class="row">

        <!-- PROMO 1 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="{{ asset('img/deportivos.jpg') }}" class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title">Deportivos</h5>
                    <p class="card-text">20% de descuento en toda la línea deportiva.</p>
                    <span class="badge bg-success">20% OFF</span>
                </div>
            </div>
        </div>

        <!-- PROMO 2 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="{{ asset('img/formales.jpg') }}" class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title">Formales</h5>
                    <p class="card-text">15% de descuento en zapatos formales.</p>
                    <span class="badge bg-primary">15% OFF</span>
                </div>
            </div>
        </div>

        <!-- PROMO 3 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="{{ asset('img/casuales.jpg') }}" class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title">Casuales</h5>
                    <p class="card-text">Compra 2 y obtén envío GRATIS.</p>
                    <span class="badge bg-warning text-dark">Promo Especial</span>
                </div>
            </div>
        </div>

    </div>

    <!-- BOTÓN VOLVER -->
    <div class="text-center mt-4">
        <a href="{{ url('/inicio') }}" class="btn btn-secondary">
            ⬅ Volver al inicio
        </a>
    </div>
</div>

@endsection