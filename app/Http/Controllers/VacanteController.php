<?php

namespace App\Http\Controllers;

use App\Models\Vacante;
use Illuminate\Http\Request;

class VacanteController extends Controller
{
    /**
     * Mostrar vacantes
     */
    public function index()
    {
        $vacantes = Vacante::latest()->get();

        return view('vacantes.index', compact('vacantes'));
    }

    /**
     * Formulario crear vacante
     */
    public function create()
    {
        return view('vacantes.create');
    }

    /**
     * Guardar vacante
     */
    public function store(Request $request)
    {

        $imagen = null;

        // SUBIR IMAGEN
        if($request->hasFile('imagen')){

            $imagen = $request->file('imagen')
                ->store('vacantes','public');

        }

        // GUARDAR
        Vacante::create([

            'empresa' => $request->empresa,

            'vacante' => $request->vacante,

            'descripcion' => $request->descripcion,

            'imagen' => $imagen

        ]);

        return redirect('/vacantes')
            ->with('success','Vacante agregada correctamente');

    }

    /**
     * Mostrar vacante individual
     */
    public function show(Vacante $vacante)
    {
        //
    }

    /**
     * Formulario editar
     */
    public function edit(Vacante $vacante)
    {
        return view('vacantes.edit', compact('vacante'));
    }

    /**
     * Actualizar vacante
     */
    public function update(Request $request, Vacante $vacante)
    {

        $imagen = $vacante->imagen;

        if($request->hasFile('imagen')){

            $imagen = $request->file('imagen')
                ->store('vacantes','public');

        }

        $vacante->update([

            'empresa' => $request->empresa,

            'vacante' => $request->vacante,

            'descripcion' => $request->descripcion,

            'imagen' => $imagen

        ]);

        return redirect('/vacantes')
            ->with('success','Vacante actualizada');

    }

    /**
     * Eliminar vacante
     */
    public function destroy(Vacante $vacante)
    {

        $vacante->delete();

        return redirect('/vacantes')
            ->with('success','Vacante eliminada');

    }
}