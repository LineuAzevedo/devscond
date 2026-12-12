<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Billet;
use App\Models\Unit;

class BilletController extends Controller{

    public function getAll(Request $request){

        $array = ['error' => ''];
        $status = 200;

        //Recebe o id da propriedade
        $property = $request->input('property');

        //Se há propriedade
        if($property){

            //Pega usuário logado
            $user = auth()->user();

            //O id do usuário logado deve ser o mesmo no campo id_user da tabela units
            $unit = Unit::where('id',$property)
                    ->where('id_user',$user['id'])->count();

            //Se o boleto corresponde a outra unidade
            if($unit > 0){

                //Pega os boletos de todas as unidades da qual o proprietario é dono
                $billets = Billet::where('id_unit',$property)->get();

                //Substitui o nome do arquivo do banco de dados pela url do arquivo
                foreach($billets as $key => $value){
                    $billets[$key]['fileurl'] = asset('storage/'.$value['fileurl']);
                }

                //Lança os boletos no array de resposta
                $array['list'] = $billets;
                
            }else{
                $array['error'] = 'Esta unidade não é sua';
                $status = 401;
            }

        }else{
            $array['error'] = 'A propriedade é obrigatória';
            $status = 400;
        }

        return response()->json([
             'array' => $array
        ],$status);
        
    }

}
