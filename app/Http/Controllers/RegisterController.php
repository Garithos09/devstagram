<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class RegisterController extends Controller
{
    //
    public function index(){
        return view('auth.register');
    }
    public function store(Request $request){
        //dd($request->get('email')); para obtener un dato del post
        
        //validacion
        $this->validate($request, [
            'name'      =>'required|max:33',
            'username'  =>'required|unique:users|min:3|max:20',
            'email'     =>'required|unique:users|email|max:60',
            'password'  =>'required|confirmed|min:6'
        ]);
        
        // EQUIVALENTE A INSERT INTO
        User::create([
            'name'      =>$request->name,
            'username'  => Str::slug($request->username), /*STR convierte a minutscula */
            'email'     =>$request->email,
            'password'  =>$request->password,
        ]);
        
        //Autenticar al usuario forma 1
        /*
        auth()->attempt([
            'email'     => $request->email,
            'password'  => $request->password
        ]);      */
        
        // autentica al user forma 2
        auth()->attempt($request->only('email','password')); 
               
        //Redireccionar a UNA RUTA
        return redirect()->route('posts.index');
        
    }
}
