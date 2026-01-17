<?php

namespace App\Http\Controllers;

abstract class Controller
{

    public function lista($post){
        $post->Product::all();
        return view('lista', compact('post'));
    }
}
