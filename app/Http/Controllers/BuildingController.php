<?php

namespace App\Http\Controllers;

use App\Models\buildings;

class BuildingController extends Controller
{
    public function index()
    {
        return buildings::all();
    }
}
