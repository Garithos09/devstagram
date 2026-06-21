<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    
    @stack('styles')
    
</head>
<body class="bg-gray-100">
    <header class="p-5 bg-white shadow">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-black">
                Devstagram
            </h1>    
            
            @auth
                <nav class="flex gab-2 items-center">
                    <a href="{{route('posts.create')}}" class="flex items-center gap-2 bg-white border p-2 text-gray-600 rounded text-sm uppercase font-bold cursor-pointer">
                        <img src="{{ asset('img/camara.svg') }}" class="w-6 h-6" alt="Cámara"/>
                        Crear
                    </a>
                    
                    <a href="{{route('posts.index',auth()->user()->username)}}" class="font-bold p-1 text-gray-600 text-sm">
                        Hola: <span class="font-normal"> {{ auth()->user()->username}}       
                    </a>
                    <form method="POST" action="{{route('logout')}}">
                        @csrf
                        <button type="submit" href="{{ route('logout') }}" class="font-bold p-1 uppercase text-gray-600 text-sm cursor-pointer">Cerrar sesion
                        </button>
                    </form>
                </nav> 
            @endauth   
            
            @guest
                <nav class="flex gab-2 items-center">
                    <a href="{{ route('login') }}" class="font-bold p-1 uppercase text-gray-600 text-sm">Login</a>
                    <a href="{{ route('register') }}" class="font-bold p-1 uppercase text-gray-600 text-sm">Crear Cuenta</a>
                </nav>                
            @endguest

        </div>
    </header>

    <main class="container mx-auto mt-4">
        <h2 class="font-black text-center text-3xl mb-4">
            @yield('titulo')
        </h2>
        
        @yield('contenido')        
    </main>
    
    <footer class="mt-10 text-center p-5 text-gray-500 font-bold uppercase">
        Devstagram - Todos los derechos reservados {{now()->year}}
    </footer>
</body>
</html>

