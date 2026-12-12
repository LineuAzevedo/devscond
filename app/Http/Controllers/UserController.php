<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller{
    
    //Pega dados do usuário logado
    public function getUser(){

        $array = [];
        $user = auth('api')->user();
        $array = ['user'=>$user];

        return response()->json([
            'array'=>$array
        ]);
    }

    public function updateUser(){

        $array = [];

        return response()->json([
            'array'=>$array
        ]);
    }
}
