<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Doc;

class DocController extends Controller{
    
    public function getAll(){

        //Cria um array padrão para resposta
        $array = ['error'=>''];

        //Pega o link de todos os documentos
        $docs = Doc::all();

        //Insere no array de resposta
        $array['list'] = $docs;

        //Monta a url com base no nome do arquivo
        foreach($docs as $key => $value){
            $docs[$key]['fileurl'] = asset('storage/'.$value['fileurl']);
        }

        return response()->json([
            '' => $array
        ],200);
        
    }
}
