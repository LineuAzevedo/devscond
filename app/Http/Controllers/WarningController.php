<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warning;
use App\Models\Unit;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WarningController extends Controller{

    public function getMyWarnings(Request $request){

        $array = ['error' => ''];

        //Retorna o id da propriedade digitada na url
        $property = $request->query('property');

        if ($property === null || $property === '') {
            return response()->json([
                'array' => ['error' => 'A propriedade é obrigatória']
            ], 400);
        }

        //Pega dados do usuário não autenticado
        $user = auth()->user();

        //Se não houver usuário autenticado
        if (!$user) {
            return response()->json([
                'array' => ['error' => 'Não autenticado']
            ], 401);
        }

        //Verifica se o usuário logado é proprietário de alguma unidade (retorna um booleano)
        $unitExists = Unit::where('id', $property)//Verifique no campo id
            ->where('id_user', $user->id)   //se o id do usuário é igual ao id do usuário logado
            ->exists();

        if (!$unitExists) {
            return response()->json([
                'array' => ['error' => 'Essa unidade não pertence ao usuário logado']
            ], 401);
        }

        //Retorna a lista de ocorrências da unidade
        $warnings = Warning::where('id_unit', $property)
            ->orderBy('datecreated', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        foreach($warnings as $key => $value){
            //Formata a data
            $warnings[$key]['datecreated'] = date('d/m/Y',strtotime($value['datecreated']));
            //Formata as fotos para ficar em array separadas
            $photoList = [];
            $photos = explode(',',$value['photos']);
            foreach($photos as $photo){
                if(!empty($photo)){
                    $photoList[] = asset('storage/'.$photo);
                }
            }
            $warnings[$key]['photos'] = $photoList;
        }

        $array['list'] = $warnings;

        return response()->json([
            'array' => $array
        ], 200);
    }

    public function addWarningFile(Request $request){

        $array = ['error' => ''];

        //Validação do campo
        $validator = Validator::make($request->all(),[
            'photo' => 'required|file|mimes:jpg,jpeg,png'
        ]);

        //Se não der falha
        if(!$validator->fails()){

            //Monta o caminho até o arquivo (storage/public/warnings)
            $path = $request->file('photo')->store('warnings', 'public');

            //Monta o arquivo na url
            $array['photo'] = Storage::disk('public')->url($path);

        }else{
            return response()->json([
                'error'=>$validator->errors()->first()
            ],400);
        }

        return response()->json([
            'array'=>$array
        ],200);

    }

    public function setWarning (Request $request) {

        $array = ['error'=>''];

        $validator = Validator::make($request->all(),[
            'title' => 'required|string|max:255',
            'property' => 'required|integer|exists:units,id'
        ]);

        if($validator->fails()){
            $array['error'] = $validator->errors()->first();
            return response()->json([
            'array'=>$array
            ],400);
        }

        $user = auth()->user();

        //Pega os dados do formulário
        $title = $request->input('title');
        $property = $request->input('property');
        $list = $request->input('list');

        //Lança os dados no banco
        $newWarn = new Warning();
        $newWarn->id_unit = $property;
        $newWarn->title = $title;
        $newWarn->status = 'IN_REVIEW';
        $newWarn->datecreated = date('Y-m-d');

        if($list && is_array($list)){
            $photos = [];
            foreach($list as $item){
                $url = explode('/',$item);
                $photos[] = basename(parse_url($item,PHP_URL_PATH));
            }
            $newWarn->photos = implode(',',$photos);
        }else{
            $newWarn->photos = '';
        }

        $newWarn->save();

        return response()->json([
            'array' => $array
        ],201);

    }
}






