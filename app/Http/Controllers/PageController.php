<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function projects()
    {
        // Más adelante esto vendrá de una base de datos
        $proyectos = [
            ['titulo' => 'Proyecto 1', 'descripcion' => 'Mi primera app en Laravel'],
            ['titulo' => 'Proyecto 2', 'descripcion' => 'API RESTful con autenticación'],
        ];

        return view('projects', compact('proyectos'));
    }

    public function proyectos()
    {
        // Cambia 'en-construccion' por 'proyectos' cuando tengas lista esa vista
        return view('en-construccion'); 
    }

    public function contacto()
    {
        // Cambia 'en-construccion' por 'contacto' cuando tengas lista esa vista
        return view('en-construccion'); 
    }
}