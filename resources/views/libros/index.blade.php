@extends('layouts.app')
@section('content')
</head>
<h1>libros</h1>

<div class="container ">
<table class="table table-hover table-bordered p-3">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Año de Publicación</th>
            <th>Fecha de creación</th>
            
        </tr>
    </thead>
    <tbody class="table-group-divider">
        @foreach ($libros as $libro)
        <tr>
            <td>{{ $libro->id }}</td>
            <td>{{ $libro->titulo }}</td>
            <td>{{ $libro->año_publicacion }}</td>
            <td>{{ $libro->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection