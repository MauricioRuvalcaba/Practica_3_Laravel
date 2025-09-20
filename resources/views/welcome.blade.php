@extends('app.base')

@section('title')
    Bienvenido
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm text-center">
        <h1 class="text-2xl font-bold mb-6">Bienvenido a la aplicación</h1>
        <p class="mb-4">Por favor, <a href="{{ route('acceso.form') }}" class="text-blue-500 hover:underline">inicia sesión aquí</a> para continuar.</p>
        <p>¿No tienes una cuenta? <a href="{{ route('registrar') }}" class="text-blue-500 hover:underline">Regístrate</a></p>
    </div>
</div>
@endsection