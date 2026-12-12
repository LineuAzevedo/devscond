<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Unit;
use App\Models\UnitPeople;
use App\Models\UnitVehicle;
use App\Models\UnitPet;

class UnitController extends Controller{

    public function getInfo($id){

        $array = [];

        //Pega dados do usuário logado
        $user = auth()->user();

        //Pega dados da unidade
        $unit = Unit::find($id);

        //Se unidade não existir
        if(!$unit){
            return response()->json([
                'error'=>'Unidade inexistente'
            ],404);
        }

        //Propriedade relacionada a usuário logado
        $property = Unit::where('id',$id)
                ->where('id_user',$user['id']);

        if(!$property){
            return response->json([
                'error'=>'Não existe propriedade para usuário logado'
            ],404);
        }

        $peoples = UnitPeople::where('id_unit',$id)->get();
        $vehicles = UnitVehicle::where('id_unit',$id)->get();
        $pets = UnitPet::where('id_unit',$id)->get();

        foreach($peoples as $key=>$value){
            $peoples[$key]['birthdate'] = date('d/m/Y',strtotime($value['birthdate']));
        }

        $array['peoples'] = $peoples;
        $array['vehicles'] = $vehicles;
        $array['pets'] = $pets;
        $array['user'] = $user;

        //Insere a propriedade na resposta da requisição
        $array['unit'] = $unit;
     
        return response()->json([
            'array' => $array
        ],200);
    }

    public function addPerson($id,Request $request){

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'birthdate' => 'required|date'
        ]);

        //Se não passar na validação
        if($validator->fails()){
            return response()->json([
                'error' => $validator->errors()->first()
            ],400);
        }

        $name = $request->input('name');
        $birthdate = $request->input('birthdate');

        $newPerson = new UnitPeople();
        $newPerson->id_unit = $id;
        $newPerson->name = $name;
        $newPerson->birthdate = $birthdate;
        $newPerson->save();

        return response()->json([
            'msg' => 'Dados inseridos com sucesso'
        ],201);
    }

    public function addVehicle($id,Request $request){

        $validator = Validator::make($request->all(),[
            'title'=>'required',
            'color'=>'required',
            'plate'=>'required'
        ]);

        if($validator->fails()){

            return response()->json([
                'error'=>$validator->errors()->first()
            ],400);

        }

        $title = $request->input('title');
        $color = $request->input('color');
        $plate = $request->input('plate');

        $newVehicle = new UnitVehicle();
        $newVehicle->id_unit = $id;
        $newVehicle->title = $title;
        $newVehicle->color = $color;
        $newVehicle->plate = $plate;
        $newVehicle->save();

        return response()->json([
            'msg' => 'Dados inseridos com sucesso'
        ],201);

    }

    public function addPet($id,Request $request){

        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'race'=>'required'
        ]);

        if($validator->fails()){

            return response()->json([
                'error'=>$validator->errors()->first()
            ],400);

        }

        $name = $request->input('name');
        $race = $request->input('race');

        $newPet = new UnitPet();
        $newPet->id_unit = $id;
        $newPet->name = $name;
        $newPet->race = $race;
        $newPet->save();

        return response()->json([
            'msg' => 'Dados inseridos com sucesso'
        ],201);

    }

    public function removePerson($id, Request $request){

        //O id que vem do formulário (body / form-data)
        $idItem = $request->input('id');

        if(!$idItem){
            return response()->json([
                'id' => $idItem,
                'error' => 'ID inexistente'
            ],400);
        }

        //Procura na tabela o registro para excluir
        UnitPeople::where('id',$idItem)
                    ->where('id_unit',$id)
                    ->delete();

        return response()->json([
            'msg' => 'Dados removidos com sucesso'
        ]);

    }

    public function removeVehicle($id, Request $request){

        //O id que vem do formulário (body / form-data)
        $idItem = $request->input('id');

        if(!$idItem){
            return response()->json([
                'id' => $idItem,
                'error' => 'ID inexistente'
            ],400);
        }

        //Procura na tabela o registro para excluir
        UnitVehicle::where('id',$idItem)
                    ->where('id_unit',$id)
                    ->delete();

        return response()->json([
            'msg' => 'Dados removidos com sucesso'
        ]);

    }

    public function removePet($id, Request $request){

        //O id que vem do formulário (body / form-data)
        $idItem = $request->input('id');

        if(!$idItem){
            return response()->json([
                'id' => $idItem,
                'error' => 'ID inexistente'
            ],400);
        }

        //Procura na tabela o registro para excluir
        UnitPet::where('id',$idItem)
                    ->where('id_unit',$id)
                    ->delete();

        return response()->json([
            'msg' => 'Dados removidos com sucesso'
        ]);

    }
}
