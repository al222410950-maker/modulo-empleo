<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitante extends Model
{

    protected $fillable = [

        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'entidad_federativa',
        'municipio',
        'domicilio',
        'colonia',
        'cp',
        'telefono1',
        'telefono2',
        'correo',
        'curp',
        'lugar_nacimiento',
        'fecha_nacimiento',
        'edad',
        'mayor_edad',
        'clave_elector',

        'discapacidad',
        'tipo_discapacidad',
        'grupo_vulnerable',

        'grado_estudios',
        'carrera_especialidad',
        'situacion_academica',
        'habilidades',
        'idioma',
        'nivel_idioma',

        'empresa',
        'puesto_ocupado',
        'fecha_salio',

        'puesto_deseado',
        'salario_pretendido',
        'vinculacion',
        'colocado',

        'cv'

    ];

}