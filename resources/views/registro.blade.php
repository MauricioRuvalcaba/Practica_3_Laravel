@extends('app.base')

@section('title')
    Registro Completo
@endsection

@section('content')

<div class="bg-gray-100 min-h-screen flex items-center justify-center py-12">

    <div class="bg-white p-8 rounded-lg shadow-sm w-full max-w-md">
        
        <div class="flex justify-center mb-6">
            <img class="w-24 h-24 object-contain" src="{{ asset('Imagenes/img/img1.png') }}" alt="logo">
        </div>
        <h1 class="text-2xl font-bold text-center mb-6">Crear una Cuenta</h1>

        {{-- Importante: Se añade enctype para permitir la subida de archivos --}}
        <form action="{{ route('registrar') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- Script de SweetAlert para mostrar mensaje de éxito --}}
            @if(session('creado'))
            <script>
                document.addEventListener('DOMContentLoaded', function(){
                    Swal.fire({
                        title: "¡Éxito!",
                        text: @json(session('creado')),
                        icon: "success",
                        confirmButtonColor: '#3B82F6'
                    });
                });
            </script>
            @endif

            {{-- Campo Nombre --}}
            <div class="mb-4">
                <label for="name" class="block mb-1 font-medium text-gray-700">Nombre</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full p-2 border rounded @error('name') border-red-500 @enderror" required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo Email --}}
            <div class="mb-4">
                <label for="email" class="block mb-1 font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full p-2 border rounded @error('email') border-red-500 @enderror" required>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo Contraseña --}}
            <div class="mb-4">
                <label for="password" class="block mb-1 font-medium text-gray-700">Contraseña</label>
                <input type="password" name="password" id="password" class="w-full p-2 border rounded @error('password') border-red-500 @enderror" required>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo Confirmar Contraseña --}}
            <div class="mb-6">
                <label for="password_confirmation" class="block mb-1 font-medium text-gray-700">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full p-2 border rounded" required>
            </div>
            
            {{-- Campo Foto de Perfil --}}
            <div class="mb-6">
                <label for="img" class="block mb-1 font-medium text-gray-700">Foto de Perfil (Opcional)</label>
                <input type="file" name="img" id="img" class="w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-700
                    hover:file:bg-blue-100">
                @error('img')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
                Registrar
            </button>

            <p class="text-center text-sm text-gray-600 mt-4">
                ¿Ya tienes cuenta? <a href="#" class="text-blue-500 hover:underline">Inicia sesión</a>
            </p>
        </form>
    </div>
</div>

@endsection