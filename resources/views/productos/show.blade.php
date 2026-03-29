@extends('layouts.panel')

@section('content')
<div class="container">

    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset('storage/'.$producto->imagen) }}" 
                 class="img-fluid">
        </div>

        <div class="col-md-6">
            <h2>{{ $producto->nombre }}</h2>
            <p>{{ $producto->descripcion }}</p>
            <h4>{{ number_format($producto->precio,0,',','.') }} COP</h4>
            {{-- 🛒 FORMULARIO AGREGAR AL CARRITO --}}
<form action="{{ route('carrito.agregar') }}" method="POST" class="mt-3">
    @csrf

    <input type="hidden" name="producto_id" value="{{ $producto->id }}">

    <button type="submit" class="btn btn-success btn-lg">
        🛒 Agregar al carrito
    </button>
</form>
        </div>
        
    </div>

    {{-- 🔥 RELACIONADOS --}}
    <h3 class="mt-5">Productos relacionados</h3>

    <div class="row">
        @foreach($relacionados as $rel)
            <div class="col-md-3">
                <div class="card">
                    <img src="{{ asset('storage/'.$rel->imagen) }}" 
                         style="height:150px; object-fit:cover;">
                    <div class="card-body text-center">
                        <h6>{{ $rel->nombre }}</h6>
                        <a href="{{ route('producto.show', $rel->id) }}" 
                           class="btn btn-primary btn-sm">
                            Ver
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection