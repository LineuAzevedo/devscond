<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\Unit;
use App\Models\AreaDisabledDay;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller{

    //Pega as reservas
    public function getReservations(){

        $array = ['list'=>[]];

        //Pega as áreas disponíveis
        $areas = Area::where('allowed',1)->get();

        $daysHelper = ['dom','seg','ter','qua','qui','sex','sab'];

        foreach($areas as $area){
            $dayList = explode(',',$area['days']);

            $dayGroups = [];

            //Adicionando o primeiro dia
            $lastDay = intval(current($dayList));
            $dayGroups[] = $daysHelper[$lastDay];
            array_shift($dayList);

            //Adicionando dias relevantes
            foreach($dayList as $day){
                if(intval($day) != $lastDay + 1){
                    $dayGroups[] = $daysHelper[$lastDay];
                    $dayGroups[] = $daysHelper[$day];
                }
                $lastDay = intval($day);
            }

            //Adicionando o último dia
            $lastDay = intval(end($dayList));
            $dayGroups[] = $daysHelper[$lastDay];

            $dates = '';
            $close = 0;
            foreach($dayGroups as $group){
                if($close === 0){
                    $dates .= $group;
                }else{
                    $dates .= '-'.$group.',';
                }
                $close = 1 - $close;
            }

            $dates = explode(',',$dates);
            array_pop($dates);

            //Adicionando a hora e o minuto
            $start = date('H:i',strtotime($area['start_time']));
            $end = date('H:i',strtotime($area['end_time']));

            foreach($dates as $key=>$value){
                $dates[$key] .= ', das '.$start.' as '.$end;
            }

            $array['list'][] = [
                'id'=>$area['id'],
                'cover'=>asset('storage/'.$area['cover']),
                'title'=>$area['title'],
                'dates'=>$dates
            ];

        }

        return response()->json([
            'array' => $array
        ],200);

    }

    //Cria uma reserva
    public function setReservation($id, Request $request){

        $validator = Validator::make($request->all(),[
            'date'=>'required | date_format:Y-m-d',
            'time'=>'required | date_format:H:i:s',
            'property'=>'required'
        ]);

        //Faz validação dos dados do formulário
        if($validator->fails()){
            return response()->json([
                $validator->errors()->first()
            ],400);
        }

        //Pega as informações
        $date = $request->input('date');
        $time = $request->input('time');
        $propertyForm = $request->input('property');

        //Recupera id do usuário logado
        $user = auth('api')->user();

        //Verifica se essa propriedade e a área existem
        $property = Unit::find($propertyForm);//Vem do formulário(propriedade)
        $area = Area::find($id);//Vem do parâmetro(unidade)

        //Se unidade e área não existirem
        if(!$property){
            return response()->json([
                'error'=>'Propriedade inexistente'
            ],400);
        }

        if(!$area){
            return response()->json([
                'error'=>'Unidade inexistente'
            ],400);
        }

        //Verifica se a unidade pertence ao usuário logado
        if($property['id_user'] !== $user['id']){
            return response()->json([
                'error'=>'Essa propriedade não pertence ao usuário logado'
            ]);
        }

        //Pega o dia da semana relativa à data solicitada
        $weekday = date('w',strtotime($date));

        //Insere em um array os dias da semana disponíveis da unidade
        $allowedDays = explode(',',$area['days']);

        //Verifica se o dia solicitado para reserva está disponível
        if(!in_array($weekday,$allowedDays)){
            return response()->json([
                'error'=>'Reserva indisponível para esse dia'
            ],400);
        }else{
            $start = strtotime($area['start_time']);
            $end = strtotime('-1 hour',strtotime($area['end_time']));
            //Pego o timestamp da hora que eu quero fazer a reserva
            $revtime = strtotime($time);
            if($revtime < $start || $revtime > $end){
                return response()->json([
                    'error'=>'Reserva não permitida para esse horário'
                ],400);
            }
        }

        //Verifica se a unidade solicitada foi reservada por outra propriedade
        $existingDisabledDay = AreaDisabledDay::where('id_area',$id)
        ->where('day',$date)
        ->count();

        //Se a unidade foi bloqueada para reservas nesse dia
        if($existingDisabledDay){
            return response()->json([
                'error'=>'Unidade bloqueada para reserva pela administração nesse dia'
            ],400);
        }

        //Verifica se não existe outra reserva no mesmo dia/hora
        $existingReservations = Reservation::where('id_area',$id)
        ->where('reservation_date',$date.' '.$time)
        ->count();

        if($existingReservations > 0){
            return response()->json([
                'error'=>'Unidade reservada para outra propriedade'
            ],400);
        }

        //Faz a reserva
        $newReservation = new Reservation();
        $newReservation->id_unit = $propertyForm;
        $newReservation->id_area = $id;
        $newReservation->reservation_date = $date.' '.$time;
        $newReservation->save();

        return response()->json([
            'msg'=>'Reserva feita com sucesso'
        ],201);
    }

    //Consulta dias indisponíveis para reserva de uma unidade
    public function getDisabledDates($id){

        $array = ['list'=>[]];

        //Retorna os dados da área
        $area = Area::find($id);

        //Verifica se a área existe
        if(!$area){
            return response()->json([
                'error'=>'Área inexistente'
            ]);
        }

        //Pega todos os dias que estão desabilitados para a unidade solicitada
        $disabledDays = AreaDisabledDay::where('id_area',$id)->get();

        //Insere todos os dias desabilitados para reserva em uma lista
        foreach($disabledDays as $value){
            $array['list'][] = $value['day'];
        }

        //Pega os dias disponíveis da semana
        $allowedDays = explode(',',$area['days']);
        $offDays = [];
        for($q=0;$q<7;$q++){
            if(!in_array($q,$allowedDays)){
                $offDays[] = $q;
            }
        }

        //Pega o timestamp do dia atual
        $start = time();
        //Pega o timestamp daqui a três meses
        $end = strtotime('+3 months');

        for(
            $current = $start;
            $current < $end;
            $current = strtotime('+1 day',$current)
        ){
            $wd = date('w',$current);
            if(in_array($wd,$offDays)){
                $array['list'][] = date('Y-m-d',$current);
            }   
        }

        return response()->json([
            'array' => $array
        ],200);
    }

    //Pega os horários do dia selecionado
    public function getTimes($id,Request $request){
        $array = [];

        //Faz validação de entrada de dados do formulário
        $validator = Validator::make($request->all(),[
            'date'=>'required|date_format:Y-m-d'
        ]);

        if(!$validator){
            return response()->json([
                $validator->errors()->first()
            ]);
        }

        //Pega data do formulário
        $date = $request->input('date');
        //Pega id da área da rota
        $area = Area::find($id);

        //Se área não existe
        if(!$area){
            return response()->json([
                'error'=>'Unidade não existe'
            ],400);
        }

        //Pega quantidade de registros de dias desabilitados
        $existingDisableDay = AreaDisabledDay::where('id_area',$id)
        ->where('day',$date)
        ->count();

        //Se a unidade estiver indisponível para o dia passado como parâmetro
        if($existingDisableDay > 0){
            return response()->json([
                'error'=>'Unidade indisponível para reserva nesse dia pela administração'
            ],400);
        }

        //Pega os dias permitidos
        $allowedDays = explode(',',$area['days']);
        //Pega o dia da semana relativa à data enviada pelo usuário
        $weekday = date('w',strtotime($date));
        //Se o dia da semana não tiver na lista de dias permitidos
        if(!in_array($weekday,$allowedDays)){
            return response()->json([
                'error'=>'Unidade indisponível para reserva nesse dia'
            ],400);
        }

        $start = strtotime($area['start_time']);
        $end = strtotime($area['end_time']);
        $times = [];

        for(
            $lastTime = $start;
            $lastTime < $end;
            $lastTime = strtotime('+1 hour',$lastTime)
        ){
            $times[] = $lastTime;
        }

        //Insere os dados para a view
        $timeList = [];
        foreach($times as $time){
            $timeList[] = [
                'id'=>date('H:i:s',$time),
                'title'=>date('H:i',$time).' - '.date('H:i',strtotime('+1 hour',$time))
            ];
        }

        //Tira os horários que tem reserva
        $reservations = Reservation::where('id_area',$id)
        ->whereBetween('reservation_date',[
            $date.' 00:00:00',
            $date.' 23:59:59'
        ])
        ->get();

        $toRemove = [];
        foreach($reservations as $reservation){
            $time = date('H:i:s',strtotime($reservation['reservation_date']));
            $toRemove[] = $time;
        }

        foreach($timeList as $timeItem){
            if(!in_array($timeItem['id'],$toRemove)){
                $array['list'][] = $timeItem;
            }
        }

        return response()->json([

            'array' => $array

        ],200);
    }

    //Consulta minhas reservas
    public function getMyReservations($id){
        $array = [];

        //Pega o id do usuário logado
        $user = auth('api')->user();

        //Pega a primeira propriedade
        $property = Unit::find($id);

        //Se a propriedade não pertencer ao usuário logado
        if($property['id_user'] !== $user['id']){
            return response()->json([
                'error'=>'Propriedade não pertence ao usuário logado'
            ]);
        }

        if(!$property){
             return response()->json([
                'error'=>'Unidade inexistente'
            ],400);
        }

        //Pega todas as reservas
        $reservations = Reservation::where('id_unit',$id)
        ->orderBy('reservation_date','DESC')
        ->get();


        //Detalha informações da unidade para o usuário final
        foreach($reservations as $reservation){
            $area = Area::find($reservation['id_area']);

            $daterev = date('d/m/Y - H:i',strtotime($reservation['reservation_date']));
            $aftertime = date('H:i',strtotime('+1 hour',strtotime($reservation['reservation_date'])));
            $daterev .= ' às '.$aftertime;

            $array['list'][] = [
                'id'=>$reservation['id'],
                'id_area'=>$reservation['id_area'],
                'title'=>$area['title'],
                'cover'=>asset('storage/'.$area['cover']),
                'datereserved'=>$daterev
            ];
        }

        return response()->json([
            'list'=>$array
        ],200);
    }

    //Exclui uma reserva
    public function delMyReservation($id){
        $array = ['error'=>''];

        //Pega a reserva
        $reservation = Reservation::find($id);

        //Verifica se a reserva existe
        if(!$reservation){
            return response()->json([
                'error'=>'Reserva inexistente'
            ],400);
        }

        //Pega dados do usuário logado
        $user = auth()->user();

        $unit = Unit::where('id',$reservation['id_unit'])
        ->where('id_user',$user['id'])
        ->count();

        //Se a reserva não corresponder ao do usuário logado
        if($unit < 1){
            return response()->json([
                'error'=>'A reserva não corresponde à propriedade do usuário logado'
            ],400);
        }

        Reservation::find($id)->delete();

        return response()->json([
            'array'=>$array
        ],200);
    }
}
