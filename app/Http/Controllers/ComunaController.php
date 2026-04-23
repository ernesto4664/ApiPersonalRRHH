<?php

namespace App\Http\Controllers;

use App\Models\Comuna;
use Illuminate\Http\Request;

class ComunaController extends Controller
{
    public function index()
    {
        $comunas = Comuna::all();
        return response()->json($comunas);
    }
}