<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, User $user, Post $post){
        //VALIDAMOS EL COMENTARIO ESCRITO
        $this->validate($request,[
            'comentario'    => 'required|max:255'
        ]);
        
        //ALMACENAMOS EL COMENTARIO 
        Comentario::create([
            'user_id'       => auth()->user()->id,
            'post_id'       => $post->id,
            'comentario'    => $request->comentario,
        ]);
        
        //IMPRIMIR EL COMENTARIO
        return back()->with('mensaje', 'Comentario agregado exitosamente');
    }
    
}
