<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //Usuários
        Schema::create('users',function(Blueprint $table){

        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('cpf')->unique();
        $table->string('password');

        }); 

        //Unidades (apartamentos, lotes, casas, etc)
        Schema::create('units',function(Blueprint $table){

            $table->id();
            $table->string('address');//AP 201, LOTE 08 QUADRA 27, etc
            $table->foreignId('id_user')->default(0)->constrained('users');//Usuário

        });

        //Pessoas que moram na unidade
        Schema::create('unitpeoples',function(Blueprint $table){
            $table->id();
            $table->foreignId('id_unit')->constrained('units');//Unidade ao qual pertence
            $table->string('name');//nome do morador
            $table->date('birthdate');//data de nascimento
        });

        //Veículos da unidade
        Schema::create('unitvehicles',function(Blueprint $table){
            $table->id();
            $table->foreignId('id_unit')->constrained('units');
            $table->string('title');//Nome de modelo do carro
            $table->string('color');
            $table->string('plate');//placa
        });

        //Animais da unidade
        Schema::create('unitpets',function(Blueprint $table){
            $table->id();
            $table->foreignId('id_unit')->constrained('units');
            $table->string('name');
            $table->string('race');//Raça
        });

        //Informações do mural
        Schema::create('walls',function(Blueprint $table){
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->foreignId('id_user')->constrained('users');//Quem publicou
            $table->timestamp('datecreated')->useCurrent();
        });

        //Likes para o mural
        Schema::create('walllikes',function(Blueprint $table){
            $table->id();
            $table->foreignId('id_wall')->constrained('walls');//Id do post
            $table->foreignId('id_user')->constrained('users');//Id do usuário que deu o like
            $table->unique(['id_wall','id_user']);//Um usuário só pode curtir um post uma vez
        });

        //Documentos oficiais do condomínio
        Schema::create('docs',function(Blueprint $table){
            $table->id();
            $table->string('title');
            $table->string('fileurl');
        });

        //Boletos das unidades
        Schema::create('billets',function(Blueprint $table){
            $table->id();
            $table->foreignId('id_unit')->constrained('units');
            $table->string('title');
            $table->string('fileurl');
        });

        //Livro de ocorrências
        Schema::create('warnings',function(Blueprint $table){
            $table->id();
            //Id da unidade onde teve a ocorrência
            $table->foreignId('id_unit')->constrained('units');
            $table->string('title');
            $table->string('status')->default('IN_REVIEW');//IN_REVIEW / RESOLVED
            $table->timestamp('datecreated')->useCurrent();
            $table->text('photos');//foto001.jpg, foto002.jpg,...
        });

        //Achados e perdidos
         Schema::create('foundandlost',function(Blueprint $table){
            $table->id();
            $table->string('status')->default('LOST');//LOST / RECOVERED
            $table->string('photo');//Foto do documento
            $table->text('description');//Descrição do documento
            $table->string('location');//Onde o documento foi encontrado
            $table->timestamp('datecreated')->useCurrent();//Data do cadastro
        });

        //Áreas
        Schema::create('areas',function(Blueprint $table){
            $table->id();
            $table->boolean('allowed')->default(1);//Se disponível ou não (0/1)
            $table->string('title');//Nome da área (piscina, academia)
            $table->string('cover');//Capa geral (foto da área)
            $table->string('days');//Dias disponíveis (0,1,2,3,4,5,6)
            $table->time('start_time');//Início de funcionamento
            $table->time('end_time');//Fim de funcionamento
        });

        //Dias indisponíveis das áreas
        Schema::create('areadisableddays',function(Blueprint $table){
            $table->id();
            $table->foreignId('id_area')->constrained('areas');//Identifica a área
            $table->date('day');//Dia que a área ficará indisponível para reserva
            $table->unique(['id_area','day']);//Uma área não pode ter o mesmo dia bloqueado duas vezes
        });

        //Reservas
        Schema::create('reservations',function(Blueprint $table){
            $table->id();//Id da reserva
            $table->foreignId('id_unit')->constrained('units');//A unidade que fará a reserva
            $table->foreignId('id_area')->constrained('areas');//A área que será reservada pela unidade
            $table->datetime('reservation_date');//Data da reserva
            $table->unique(['id_area','reservation_date']);//Duas unidades não podem reservar a mesma área no mesmo horário
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('areadisableddays');
        Schema::dropIfExists('areas');
        Schema::dropIfExists('foundandlost');
        Schema::dropIfExists('warnings');
        Schema::dropIfExists('billets');
        Schema::dropIfExists('docs');
        Schema::dropIfExists('walllikes');
        Schema::dropIfExists('walls');
        Schema::dropIfExists('unitpets');
        Schema::dropIfExists('unitvehicles');
        Schema::dropIfExists('unitpeoples');
        Schema::dropIfExists('units');
        Schema::dropIfExists('users');
    }
};
