<?php

namespace App\Http\Controllers;

use App\Models\Solicitante;
use App\Models\Vacante;

class AdminController extends Controller
{

    public function dashboard()
    {

        $solicitantes = Solicitante::count();

        $vacantes = Vacante::count();

        return view('admin.dashboard', compact(

            'solicitantes',
            'vacantes'

        ));

    }

    public function index()
{
    return view('admin.dashboard');
}

}