<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitante;

class SolicitanteController extends Controller
{

    // FORMULARIO
    public function create()
    {
        return view('solicitantes.create');
    }

    // LISTAR SOLICITANTES
    public function index()
    {

        $solicitantes = Solicitante::latest()->get();

        return view('solicitantes.index', compact('solicitantes'));

    }

    // GUARDAR
    public function store(Request $request)
    {

        $cv = null;

        // SUBIR CV
        if($request->hasFile('cv')){

            $cv = $request->file('cv')
                ->store('cv','public');

        }

        // GUARDAR EN BD
        Solicitante::create([

            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'entidad_federativa' => $request->entidad_federativa,
            'municipio' => $request->municipio,
            'domicilio' => $request->domicilio,
            'colonia' => $request->colonia,
            'cp' => $request->cp,
            'telefono1' => $request->telefono1,
            'telefono2' => $request->telefono2,
            'correo' => $request->correo,
            'curp' => $request->curp,
            'lugar_nacimiento' => $request->lugar_nacimiento,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'edad' => $request->edad,
            'mayor_edad' => $request->mayor_edad,
            'clave_elector' => $request->clave_elector,
            'discapacidad' => $request->discapacidad,
            'tipo_discapacidad' => $request->tipo_discapacidad,
            'grupo_vulnerable' => $request->grupo_vulnerable,
            'grado_estudios' => $request->grado_estudios,
            'carrera_especialidad' => $request->carrera_especialidad,
            'situacion_academica' => $request->situacion_academica,
            'habilidades' => $request->habilidades,
            'idioma' => $request->idioma,
            'nivel_idioma' => $request->nivel_idioma,
            'empresa' => $request->empresa,
            'puesto_ocupado' => $request->puesto_ocupado,
            'fecha_salio' => $request->fecha_salio,
            'puesto_deseado' => $request->puesto_deseado,
            'salario_pretendido' => $request->salario_pretendido,
            'vinculacion' => $request->vinculacion,
            'colocado' => $request->colocado,
            'cv' => $cv

        ]);

        return redirect('/')
            ->with('success','Registro guardado correctamente');

    }

}