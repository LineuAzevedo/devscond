<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Lineu Azevedo',
            'email' => 'lineugomes34@gmail.com',
            'cpf' => '58477080178',
            'password' => Hash::make('12345678')
        ]);
        DB::table('users')->insert([
            'name' => 'Leandro Mota',
            'email' => 'leandro222@hotmail.com',
            'cpf' => '12345678911',
            'password' => Hash::make('12345678')
        ]);
        DB::table('users')->insert([
            'name' => 'Silvio de Abreu',
            'email' => 'silvio_abreu@yahoo.com.br',
            'cpf' => '12345678912',
            'password' => Hash::make('12345678')
        ]);
        DB::table('users')->insert([
            'name' => 'Jorge Amado',
            'email' => 'jorge123@hotmail.com',
            'cpf' => '12345678913',
            'password' => Hash::make('12345678')
        ]);
        DB::table('units')->insert([
            'address' => 'APTO 100', 
            'id_user' => 1
        ]);
        DB::table('units')->insert([
            'address' => 'APTO 202', 
            'id_user' => 2
        ]);
        DB::table('units')->insert([
            'address' => 'APTO 303', 
            'id_user' => 3
        ]);
        DB::table('units')->insert([
            'address' => 'APTO 303', 
            'id_user' => 4
        ]);

        DB::table('areas')->insert([
            'allowed' => 1, 
            'title' => 'Academia',
            'cover' => 'gym.jpg',
            'days' => '1,2,4,5',
            'start_time' => '06:00:00',
            'end_time' => '22:00:00'        
        ]);

        DB::table('areas')->insert([
            'allowed' => 1, 
            'title' => 'Piscina',
            'cover' => 'pool',
            'days' => '1,2,3,4,5',
            'start_time' => '07:00:00',
            'end_time' => '23:00:00'        
        ]);

        DB::table('areas')->insert([
            'allowed' => 1, 
            'title' => 'Churrasqueira',
            'cover' => 'barbecue.jpg',
            'days' => '4,5,6',
            'start_time' => '09:00:00',
            'end_time' => '23:00:00'        
        ]);        

        //Mural de avisos
        DB::table('walls')->insert([
            'title' => 'Tìtulos de aviso de teste',
            'body' => 'Corpo do aviso de teste',
            'datecreated' => '2020-12-20 15:00',
            'id_user' => 1
        ]);

        DB::table('walls')->insert([
            'title' => 'Alerta geral para todos',
            'body' => 'A partir do dia 16/12/2020 não terá luz no condomínio por 2 horas',
            'datecreated' => '2020-12-20 18:00',
            'id_user' => 2
        ]);

    }
}
