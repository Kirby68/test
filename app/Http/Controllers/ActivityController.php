<?php

namespace App\Http\Controllers;

use App\Models\activities;

class ActivityController extends Controller
{
    public function index()
    {
        return activities::withChildren(3)->whereNull('parent_id')->get();
    }
}
