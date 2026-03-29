@extends('layouts.panel')

@section('title', 'Zapatoflex | Formales')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Modelos de Zapatos Formales</h1>
<form method="GET" class="mb-4">

    <div class="row">

        {{-- 🏷️ MARCA --}}
        <div class="col-md-3">
            <select name="marca" class="form-control">
                <option value="">Todas las marcas</option>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->marca }}"
                        {{ request('marca') == $marca->marca ? 'selected' : '' }}>
                        {{ $marca->marca }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ⚙️ TECNOLOGÍA --}}
        <div class="col-md-3">
            <input type="text" name="tecnologia"
                   class="form-control"
                   placeholder="Tecnología"
                   value="{{ request('tecnologia') }}">
        </div>

        {{-- 💰 ORDEN --}}
        <div class="col-md-3">
            <select name="orden" class="form-control">
                <option value="">Ordenar por</option>
                <option value="precio_asc"
                    {{ request('orden') == 'precio_asc' ? 'selected' : '' }}>
                    Precio: menor a mayor
                </option>
                <option value="precio_desc"
                    {{ request('orden') == 'precio_desc' ? 'selected' : '' }}>
                    Precio: mayor a menor
                </option>
            </select>
        </div>

        {{-- 🔘 BOTONES --}}
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary w-100">
                Filtrar
            </button>

            <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                Limpiar
            </a>
        </div>

    </div>

</form>
    <div class="row">
        @forelse($productos as $producto)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if($producto->imagen)
                        <img src="{{ asset('storage/'.$producto->imagen) }}"
                        class="card-img-top img-producto"
                        alt="{{ $producto->nombre }}">
                         @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-1">
                            {{ $producto->marca }} {{ $producto->nombre }}
                        </h5>

                        <p class="text-muted mb-2">
                            {{ ucfirst($producto->categoria) }}
                            @if($producto->tecnologia)
                                · {{ $producto->tecnologia }}
                            @endif
                        </p>

                        <p class="card-text flex-grow-1">
                            {{ $producto->descripcion }}
                        </p>

                        <div class="mt-2">
                            <span class="badge bg-primary fs-6">
                                {{ number_format($producto->precio, 0, ',', '.') }} COP
                            </span>
                        </div>

                        {{-- Botón carrito --}}
                        <form action="{{ route('carrito.agregar') }}" method="POST" class="mt-2">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                            <button type="submit" class="btn btn-success w-100">
                                Agregar al carrito
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        @empty
            <p>No hay productos registrados en esta categoría.</p>
        @endforelse
    </div>
</div>
<h4 class="mt-5">Productos recomendados</h4>

<div class="row">
    @foreach($relacionadosGlobal as $producto)
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">

                <img src="{{ asset('storage/'.$producto->imagen) }}" 
                     style="height:150px; object-fit:cover;">

                <div class="card-body text-center d-flex flex-column">

                    <h6>{{ $producto->nombre }}</h6>

                    <p class="text-muted">
                        {{ number_format($producto->precio,0,',','.') }} COP
                    </p>

                    {{-- 🔥 BOTÓN VER --}}
                    <a href="{{ route('producto.show', $producto->id) }}" 
                       class="btn btn-primary mt-auto">
                        Ver producto
                    </a>

                </div>

            </div>
        </div>
    @endforeach
</div>@endsection
