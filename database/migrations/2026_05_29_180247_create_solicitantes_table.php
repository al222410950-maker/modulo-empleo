<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('solicitantes', function (Blueprint $table) {

            $table->id();

            // DATOS PERSONALES
            $table->string('nombre')->nullable();
            $table->string('apellido_paterno')->nullable();
            $table->string('apellido_materno')->nullable();
            $table->string('entidad_federativa')->nullable();
            $table->string('municipio')->nullable();
            $table->string('domicilio')->nullable();
            $table->string('colonia')->nullable();
            $table->string('cp')->nullable();
            $table->string('telefono1')->nullable();
            $table->string('telefono2')->nullable();
            $table->string('correo')->nullable();
            $table->string('curp')->nullable();
            $table->string('lugar_nacimiento')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('edad')->nullable();
            $table->string('mayor_edad')->nullable();
            $table->string('clave_elector')->nullable();

            // INCLUSION LABORAL
            $table->string('discapacidad')->nullable();
            $table->string('tipo_discapacidad')->nullable();
            $table->string('grupo_vulnerable')->nullable();

            // ESCOLARIDAD
            $table->string('grado_estudios')->nullable();
            $table->string('carrera_especialidad')->nullable();
            $table->string('situacion_academica')->nullable();
            $table->text('habilidades')->nullable();
            $table->string('idioma')->nullable();
            $table->string('nivel_idioma')->nullable();

            // PERFIL LABORAL
            $table->string('empresa')->nullable();
            $table->string('puesto_ocupado')->nullable();
            $table->date('fecha_salio')->nullable();

            // PUESTO DESEADO
            $table->string('puesto_deseado')->nullable();
            $table->string('salario_pretendido')->nullable();
            $table->string('vinculacion')->nullable();
            $table->string('colocado')->nullable();

            // CV
            $table->string('cv')->nullable();

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('solicitantes');
    }
};