<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function cities($id)
    {
        $cities = City::where('province_id', $id)->get(['id', 'title']);

        return response()->json([
            'data' => $cities->toArray()
        ]);
    }
}
