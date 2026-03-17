<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    
        $productos = Post::latest()->get();
        return view('productos.index', compact('productos'));

        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'codigo'    => 'required|unique:productos,codigo|max:20',
        'nombre'    => 'required|min:3|max:255',
        'categoria' => 'required',
        'precio'    => 'required|numeric|min:0',
        'stock'     => 'required|integer|min:0',
    ]);

    Post::create($request->all());

    return redirect()->route('productos.index')->with('success', '¡Producto guardado correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
