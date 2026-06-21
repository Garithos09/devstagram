@extends('layouts.app')

@section('titulo')
    Inicia sesion Pe
@endsection

@section('contenido')
    <div class="md:flex md:justify-center md:gap-10 md:items-center">
        <div class="md:w-6/12 p-5">
            <img src="{{asset('img/login.jpg')}}" alt="login de usuario">
        </div>
        
        <div class="md:w-4/12 m-5 bg-white p-6 rounded-lg shadow-xl">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                @if(session('mensaje'))
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                        {{session('mensaje')}}
                    </p>
                @endif
                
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
                
                <div>
                    <input type="checkbox" name="remember" class="mb-4"><label class=" text-gray-500 text-2x1 m-4" for="remember" id="remember">Mantener mi sesion abierta</label>
                </div>
                
                
                <input type="submit" value="Iniciar sesion" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg shadow" >
                
            </form>
        </div>                        
    </div>
@endsection