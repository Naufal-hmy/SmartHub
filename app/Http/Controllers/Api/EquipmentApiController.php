<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;

class EquipmentApiController extends Controller
{
    public function index()
    {
        $equipments = Equipment::all();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil data inventaris peralatan.',
            'data' => $equipments
        ]);
    }
}
