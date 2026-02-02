<?php

namespace App\Http\Controllers;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {   
        $libros = Libro::all();
        
        return view('libros.index', compact('libros'));
    }       
}
