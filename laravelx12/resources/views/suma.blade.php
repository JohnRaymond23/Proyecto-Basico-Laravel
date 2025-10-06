@extends('layouts.app')
@section('content')

    <h2>Sumar 2 números</h2>

    <form action="/suma" method="POST">
        @csrf
        <label for="num1">Número 1:</label>
        <input type="number" id="num1" name="num1" required>
        <br>
        <label for="num2">Número 2:</label>
        <input type="number" id="num2" name="num2" required>
        <br><br>
        <button type="submit">Sumar</button>
    </form>

    @if(isset($answer))
        <h3>El resultado es: {{ $answer }}</h3>
    @endif
        

@endsection