@extends('layouts.app')
@section('content')
<h1>
Suma de dos números
</h1>
<form action="/suma" method="POST">
    @csrf
    <label for="num1">Número 1:</label>
    <input type="number" id="num1" name="num1" required>
    <br>
    <label for="num2">Número 2:</label>
    <input type="number" id="num2" name="num2" required>
    <br>
    <button type="submit">Sumar</button>
</form>
<br>
@if(isset($suma))
<h4>Resultado de la suma:{{$suma}} .</h4
>@endif

@endsection
