<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FoundAndLost;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class FoundAndLostController extends Controller{

    public function getMyFoundAndLost(){

    $array = ['error' => ''];

    //Pega todos os registros
    $lost = FoundAndLost::where('status','LOST')
            ->orderBy('datecreated','DESC')
            ->orderBy('id','DESC')
            ->get();

    foreach($lost as $key => $value){
        $lost[$key]['datecreated'] = date('d/m/Y',strtotime($value['datecreated']));
        $lost[$key]['photo'] = asset('storage/'.$value['photo']);
    }

    $array['lost'] = $lost;

        return response()->json([
            'array' => $array
        ]);

    }

    public function insert(Request $request){

        $array = ['error' => ''];

        //Faz a validação
        $validator = Validator::make($request->all(),[
            'description' => 'required',
            'location' => 'required',
            'photo' => 'required|file|mimes:jpg,png,jpeg'
        ]);

        //Se houver erro na validação
        if($validator->fails()){
            return response()->json([
                'error' => $validator->errors()->first()
            ],400);
        }

        //Pega os dados do formulário
        $description = $request->input('description');
        $location = $request->input('location');
        $file = $request->file('photo')->store('public');
        $file = explode('public/',$file);
        $photo = $file[1];

        //Insere no banco de dados
        $newLost = new FoundAndLost();
        $newLost->status = 'LOST';
        $newLost->photo = $photo;
        $newLost->description = $description;
        $newLost->location = $location;
        $newLost->datecreated = date('Y-m-d');
        $newLost->save();

        return response()->json([
            'array' => $array
        ],201);

    }

    public function update($id, Request $request){

        $array = ['error' => ''];

        //Pega o status do formulário
        $status = $request->input('status');

        //Se status for vazio ou null ou se $status não for lost ou recovered
        if(!$status || !in_array($status,['lost','recovered'])){
            return response()->json([
                'error'=>'esse status não pode ser atualizado',
                'status'=>$status,
                'id'=>$id
            ],400);
        }

        //Procura o item no banco de dados
        $item = foundAndLost::find($id);

        //Se o registro não for encontrado
        if(!$item){
            return response()->json([
                'error'=>'Registro inexistente'
            ],400);
        }
   
        $item->status = $status;
        $item->save();
        
        return response()->json([
            'array' => $array,
            'status'=>$status
        ]);

    }
}
