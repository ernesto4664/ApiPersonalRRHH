<?php

namespace App\Http\Controllers;

use App\Models\Region;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::all();
        return response()->json($regions); // Usa response()->json() directamente
    }

    public function getComunas($regionId)
    {
        $region = Region::with('comunas')->find($regionId);

        if (!$region) {
            return response()->json(['message' => 'Región no encontrada'], 404);
        }

        return response()->json($region->comunas);
    }

}
