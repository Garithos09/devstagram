@extends('layouts.app')

@section('titulo')
    Registrate Pe
@endsection

@section('contenido')
    <div class="md:flex md:justify-center md:gap-10 md:items-center">
        <div class="md:w-6/12 p-5">
            <img src="{{asset('img/registrar.jpg')}}" alt="imagen registro de usuario">
        </div>
        
        <div class="md:w-4/12 m-5 bg-white p-6 rounded-lg shadow-xl">
            <form action="{{route('register')}}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="mb-2 block uppercase text-gray-500 font-bold">Nombre 
                    </label>
                    <input id="name" name="name" type="text" placeholder="Tu Nombre" class="border-gray-200 p-3 w-full rounded-lg bg-white shadow" value="{{old('name')}}">
                </div>
                @error('name')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{$message}}</p>
                @enderror
                <div class="mb-3">
                    <label for="username" class="mb-2 block uppercase text-gray-500 font-bold">username 
                    </label>
                    <input id="username" name="username" type="text" placeholder="Tu username" class="border-gray-200 p-3 w-full rounded-lg bg-white shadow">
                    @error('username')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{$message}}</p>
                @enderror
                </div>
                
                <div class="mb-3">
                    <label for="email" class="mb-2 block uppercase text-gray-500 font-bold">email 
                    </label>
                    <input id="email" name="email" type="email" placeholder="Tu email" class="border-gray-200 p-3 w-full rounded-lg bg-white shadow">
                    @error('email')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{$message}}</p>
                @enderror
                </div>
                
                <div class="mb-3">
                    <label for="password" class="mb-2 block uppercase text-gray-500 font-bold">password 
                    </label>
                    <input id="password" name="password" type="password" placeholder="Tu password" class="border-gray-200 p-3 w-full rounded-lg bg-white shadow">
                    @error('password')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{$message}}</p>
                @enderror
                </div>
                
                <div class="mb-3">
                    <label for="password_confirmation" class="mb-2 block uppercase text-gray-500 font-bold">repetir password
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repite Tu password" class="border-gray-200 p-3 w-full rounded-lg bg-white shadow">
                    @error('password_confirmation')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{$message}}</p>
                @enderror
                </div>
                
                <input type="submit" value="Crear Cuenta" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg shadow" >
                
            </form>
        </div>                        
    </div>
@endsection