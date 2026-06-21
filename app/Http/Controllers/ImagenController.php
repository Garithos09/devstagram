<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;


class ImagenController extends Controller
{
    public function store(Request $request){
        $imagen = $request->file('file');
        
        //GENERAMOS UN NOMBRE UNICO A LA IMAGEN Que se guardara en la DB
        $nombreImagen = Str::uuid() . "." . $imagen->extension();
        
        //PONEMOS EL TAMAÑO DE LA IMAGEN A CORTAR 
        $imagenServidor = Image::read($imagen);
        //existen varias formas no solo cover buscar en imagen intervention
        $imagenServidor->cover(1000,1000,'center');
        
        //DECIMOS DONDE GUARDAR LA IMAGEN
        $imagenPath = public_path('uploads'). '/'.$nombreImagen;
        $imagenServidor->save($imagenPath);
        
        return response()->json(['imagen' => $nombreImagen]);
    }
}
