<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Unit;

class AuthController extends Controller {

    public function unauthorized(){
        return response()->json([
            'error'=>'Não autorizado'
        ],401);
    }

    public function register(Request $request){

        $array = ['error' => ''];

        //Valida os campos
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|max:255|unique:users,email',
            'cpf'              => 'required|digits:11|unique:users,cpf',
            'password'         => 'required|min:8',
            'password_confirm' => 'required|same:password',
        ]);

        //Se alguma validação der falha
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        //Cria novo usuário
        $newUser = new User();
        $newUser->name     = $request->input('name');
        $newUser->email    = $request->input('email');
        $newUser->cpf      = $request->input('cpf');
        $newUser->password = password_hash($request->input('password'), PASSWORD_DEFAULT);

        //Cria novo usuário no banco de dados
        $newUser->save();

        //Tentativa de autenticação (ok retorna um token JWT)
        $token = auth('api')->attempt([
            'cpf'      => $request->input('cpf'),
            'password' => $request->input('password'),
        ]);

        //Tratamento de falha na autenticação
        if (!$token) {
            return response()->json(['error' => 'Ocorreu um erro ao autenticar!'], 401);
        }

        //Recupera dados do usuário
        $user = auth('api')->user();

        $properties = Unit::select(['id', 'address'])
            ->where('id_user', $user->id) 
            ->get();

        $user['properties'] = $properties;

        return response()->json([
            'error' => '',
            'token' => $token,
            'user' => $user
        ],201);
    }

    public function login(Request $request){
        $array = ['error' => ''];

        $validator = Validator::make($request->all(),[
            'cpf' => 'required|digits:11',
            'password' => 'required|min:8'
        ]);

        //Se alguma validação der falha
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        // 1. Autentica — retorna o token JWT ou null
        $token = auth('api')->attempt([
            'cpf'      => $request->input('cpf'),
            'password' => $request->input('password'),
        ]);

        if (!$token) {
            return response()->json(['error' => 'Credenciais inválidas'], 401);
        }

        //Recupera dados do usuário
        $user = auth('api')->user();

        $properties = Unit::select(['id', 'address'])
            ->where('id_user', $user->id) 
            ->get();

        $user['properties'] = $properties;

        return response()->json([
            'error' => '',
            'token' => $token,
            'user' => $user
        ],200);
    }

    public function validateToken(){
        // o middleware auth:api já garantiu que o token é válido
        // se chegou aqui, há usuário autenticado
        $user = auth('api')->user();

        $properties = Unit::select(['id', 'address'])
            ->where('id_user', $user->id)
            ->get();

        $userArray = $user->toArray();
        $userArray['properties'] = $properties;

        return response()->json([
            'error' => '',
            'user'  => $userArray,
        ], 200);
    }

    public function logout(){

        auth()->logout();

        return response()->json([
            'msg' => 'Logout feito com sucesso'
        ]);

    }
}
