<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Wall;
use App\Models\WallLike;

class WallController extends Controller{
    
    public function getAll(){

        $list = [];

        //Pega os dados do usuário logado
        $user = auth()->user();

        //Pega todos os avisos do mural
        $walls = Wall::all();

        foreach($walls as $key => $value){
            
            //Cria um campo chamado likes se não tiver
            $walls[$key]['likes'] = 0;

            //Cria um campo chamado liked se não tiver
            $walls[$key]['liked'] = false;

            //Pega quantidade de likes da tabela WallLike do post específico
            $likes = WallLike::where('id_wall',$value['id'])->count();

            //Verifica se o usuário logado deu like no post específico
            $meLikes = WallLike::where('id_wall',$value['id'])
            ->where('id_user',$user['id'])
            ->count();

            //Se o usuário deu like
            if($meLikes > 0) {
                $walls[$key]['liked'] = true;
            }

            //Atualiza a quantidade de likes
            $walls[$key]['likes'] = $likes;
        }

        $list[] = $walls;

        return response()->json([
            'list' => $list
        ],200);
    }

    public function like($id){

        $array['likes'] = 0;
        $array['liked'] = false;

        $user = auth()->user();

        //Verifica se o usuário logado deu like no post específico
        $meLikes = WallLike::where('id_wall',$id)
        ->where('id_user',$user['id'])
        ->count();

        //Se o usuário logado não deu like nesse post
        if($meLikes > 0){
            //Remove o like
            WallLike::where('id_wall',$id)
            ->where('id_user',$user['id'])
            ->delete();
            $status = 204;
        }else{
            //Adiciona like
            $newLike = new WallLike();
            $newLike->id_wall = $id;
            $newLike->id_user = $user['id'];
            $newLike->save();
            $array['liked'] = true;
            $status = 201;
        }
       
        //Reconta quantos likes o post tem depois de adicionar/remover
        $array['likes'] = WallLike::where('id_wall',$id)->count();

        return response()->json([
            'array' => $array
        ],$status);

    }

}
