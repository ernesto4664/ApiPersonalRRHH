<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function index()
    {
        // Implementación básica de prueba
        return response()->json(['message' => 'Bitácora index']);
    }
}