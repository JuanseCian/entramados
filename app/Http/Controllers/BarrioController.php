<?php

namespace App\Http\Controllers;

use App\Models\Barrio; 
use Illuminate\Http\Request;

class BarrioController extends Controller
{
    public function index()
    {
        $barrios = Barrio::all();

        return view('barrios.index', compact('barrios'));
    }

public function create()
    {
        $barrios = Barrio::all();
        return view('legajo.create', compact('barrios'));
    }
}
