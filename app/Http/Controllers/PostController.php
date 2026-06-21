<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function __construct(){
        $this->middleware('auth')->except('show');
    }
    
    public function index(User $user){
        
        $posts = Post::Where('user_id',$user->id)->paginate(8);
        return view('dashboard', [
            'user'  => $user,
            'posts' => $posts
        ]);
    }
    public function create(){
        return view('posts.create');
    }
    
    public function store(Request $request){
        $this->validate($request,[
           'titulo'     => 'required|max:255',
           'descripcion'=> 'required',
           'imagen'     => 'required'
        ]);
        
        //REQUIERE AGREGAR EN EL MODELO
        Post::create([
          'titulo'      => $request->titulo,
          'descripcion' => $request->descripcion,
          'imagen'      => $request->imagen,
          'user_id'     => auth()->user()->id
        ]);
        
        //NO REQUIERE MODELOS
        // FORMA ALTERNA PARA ALMACENAR DATOS EN LA DB
        /* 
        $post = new Post;
        $post->titulo       = $request->titulo;
        $post->descripcion  = $request->descripcion;
        $post->imagen       =$request->imagen;
        $post->save();
        */
        
        return redirect()->route('posts.index',auth()->user()->username);
    }
    
    public function show(User $user, Post $post){
        return view('posts.show',[
           'post'   => $post,
           'user'   => $user
        ]);
    }
    
    public function destroy(Post $post){
        if($post->user_id === auth()->user()->id){
            dd('si es la misma user');
        }else{
            dd('no eres el user');
        }
    }
    
}
