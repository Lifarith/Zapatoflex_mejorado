<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
public function deportivos(Request $request)
{
    $query = Producto::where('categoria', 'deportivos');

    // 🔎 FILTRO POR MARCA
    if ($request->filled('marca')) {
        $query->where('marca', $request->marca);
    }

    // ⚙️ FILTRO POR TECNOLOGÍA
    if ($request->filled('tecnologia')) {
        $query->where('tecnologia', 'like', '%' . $request->tecnologia . '%');
    }

    // 💰 ORDENAR POR PRECIO
    if ($request->filled('orden')) {
        if ($request->orden == 'precio_asc') {
            $query->orderBy('precio', 'asc');
        } elseif ($request->orden == 'precio_desc') {
            $query->orderBy('precio', 'desc');
        }
    }

    $productos = $query->get();

    // 🔥 MARCAS DINÁMICAS
    $marcas = Producto::where('categoria', 'deportivos')
        ->select('marca')
        ->distinct()
        ->get();

    return view('deportivos', compact('productos', 'marcas'));
}
public function casuales(Request $request)
{
    $query = Producto::where('categoria', 'casuales');

    // 🔎 FILTRO POR MARCA
    if ($request->filled('marca')) {
        $query->where('marca', $request->marca);
    }

    // ⚙️ FILTRO POR TECNOLOGÍA
    if ($request->filled('tecnologia')) {
        $query->where('tecnologia', 'like', '%' . $request->tecnologia . '%');
    }

    // 💰 ORDENAR POR PRECIO
    if ($request->filled('orden')) {
        if ($request->orden == 'precio_asc') {
            $query->orderBy('precio', 'asc');
        } elseif ($request->orden == 'precio_desc') {
            $query->orderBy('precio', 'desc');
        }
    }

    $productos = $query->get();

    // 🔥 MARCAS DINÁMICAS PARA EL SELECT
    $marcas = Producto::where('categoria', 'casuales')
        ->select('marca')
        ->distinct()
        ->get();

    return view('casuales', compact('productos', 'marcas'));
}
public function formales(Request $request)
{
    $query = Producto::where('categoria', 'formales');

    // 🔎 FILTRO POR MARCA
    if ($request->filled('marca')) {
        $query->where('marca', $request->marca);
    }

    // ⚙️ FILTRO POR TECNOLOGÍA
    if ($request->filled('tecnologia')) {
        $query->where('tecnologia', 'like', '%' . $request->tecnologia . '%');
    }

    // 💰 ORDENAR POR PRECIO
    if ($request->filled('orden')) {
        if ($request->orden == 'precio_asc') {
            $query->orderBy('precio', 'asc');
        } elseif ($request->orden == 'precio_desc') {
            $query->orderBy('precio', 'desc');
        }
    }

    $productos = $query->get();

    // 🔥 MARCAS DINÁMICAS
    $marcas = Producto::where('categoria', 'formales')
        ->select('marca')
        ->distinct()
        ->get();

    return view('formales', compact('productos', 'marcas'));
}
public function otros(Request $request)
{
    $query = Producto::where('categoria', 'otros');

    // 🔎 FILTRO POR MARCA
    if ($request->filled('marca')) {
        $query->where('marca', $request->marca);
    }

    // ⚙️ FILTRO POR TECNOLOGÍA
    if ($request->filled('tecnologia')) {
        $query->where('tecnologia', 'like', '%' . $request->tecnologia . '%');
    }

    // 💰 ORDENAR POR PRECIO
    if ($request->filled('orden')) {
        if ($request->orden == 'precio_asc') {
            $query->orderBy('precio', 'asc');
        } elseif ($request->orden == 'precio_desc') {
            $query->orderBy('precio', 'desc');
        }
    }

    $productos = $query->get();

    // 🔥 MARCAS DINÁMICAS
    $marcas = Producto::where('categoria', 'otros')
        ->select('marca')
        ->distinct()
        ->get();

    return view('otros', compact('productos', 'marcas'));
}    public function index(Request $request)
    {
        $query = Producto::query();

        // Filtro por marca
        if ($request->filled('marca')) {
            $query->where('marca', $request->marca);
        }

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        // Filtro por precio mínimo
        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', $request->precio_min);
        }

        // Filtro por precio máximo
        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', $request->precio_max);
        }

        $productos = $query->paginate(10)->withQueryString();

        return view('productos.index', compact('productos'));
    }
    public function create()
    {
        return view('productos.create');
    }
    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'marca' => 'required',
        'categoria' => 'required',
        'precio' => 'required|numeric',
        'imagen' => 'image|mimes:jpg,jpeg,png',
        'stock' => 'required|integer|min:0',
    ]);

    if ($request->hasFile('imagen')) {
        $imagenPath = $request->file('imagen')
            ->store('productos', 'public');
    }

    Producto::create([
        'nombre' => $request->nombre,
        'marca' => $request->marca,
        'categoria' => $request->categoria,
        'tecnologia' => $request->tecnologia,
        'descripcion' => $request->descripcion,
        'precio' => $request->precio,
        'imagen' => $imagenPath ?? null,
        'stock' => $request->stock,
    ]);

    return redirect()->route('productos.index')
        ->with('success', 'Producto creado correctamente');
    }
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }
    public function update(Request $request, Producto $producto)
{
    $request->validate([
        'nombre' => 'required',
        'marca' => 'required',
        'categoria' => 'required',
        'precio' => 'required|numeric',
        'stock' => 'required|integer|min:0',
        ]);

    if ($request->hasFile('imagen')) {
        $imagenPath = $request->file('imagen')
            ->store('productos', 'public');

        $producto->imagen = $imagenPath;
    }

    $producto->update($request->except('imagen'));

    return redirect()->route('productos.index')
        ->with('success', 'Producto actualizado correctamente');
}
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente');
    }


    public function inventario()
    {
        $productos = Producto::all();
        return view('inventario', compact('productos'));
    }

    public function actualizarStock(Request $request, $id)
{
    $request->validate([
        'stock' => 'required|integer|min:0'
    ]);

    $producto = Producto::findOrFail($id);
    $producto->stock = $request->stock;
    $producto->save();

    return back()->with('success', 'Stock actualizado correctamente');
}

//* PRUEBA*//

public function show($id)
{
    $producto = \App\Models\Producto::findOrFail($id);

    // 🎯 relacionados por categoría
    $relacionados = \App\Models\Producto::where('categoria', $producto->categoria)
        ->where('id', '!=', $producto->id)
        ->take(4)
        ->get();

    // 🚀 SI HAY MENOS DE 4 → COMPLETA CON OTROS
    if ($relacionados->count() < 4) {

        $faltantes = 4 - $relacionados->count();

        $otros = \App\Models\Producto::where('id', '!=', $producto->id)
            ->whereNotIn('id', $relacionados->pluck('id'))
            ->inRandomOrder()
            ->take($faltantes)
            ->get();

        $relacionados = $relacionados->merge($otros);
    }

    return view('productos.show', compact('producto', 'relacionados'));
}
}
