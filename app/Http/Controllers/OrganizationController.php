<?php

namespace App\Http\Controllers;

use App\Models\organizations;
use App\Models\activities;
use App\Models\buildings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    public function index()
    {
        return organizations::with(['building', 'phones', 'activities'])->get();
    }

    public function show($id)
    {
        $organization = organizations::with(['building', 'phones', 'activities'])->find($id);
        
        if (!$organization) {
            return response()->json(['error' => 'Organization not found'], 404);
        }
        
        return $organization;
    }

    public function byBuilding($buildingId)
    {
        $organizations = organizations::with(['building', 'phones', 'activities'])
            ->where('building_id', $buildingId)
            ->get();
            
        return $organizations;
    }

    public function byActivity($activityId)
    {
        $activity = activities::find($activityId);
        
        if (!$activity) {
            return response()->json(['error' => 'Activity not found'], 404);
        }

        $descendantIds = $activity->getDescendantsAndSelf()->pluck('id');
        
        $organizations = organizations::with(['building', 'phones', 'activities'])
            ->whereHas('activities', function ($query) use ($descendantIds) {
                $query->whereIn('activities.id', $descendantIds);
            })
            ->get();
            
        return $organizations;
    }

    public function byRadius(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|numeric'
        ]);

        $lat = $request->lat;
        $lng = $request->lng;
        $radius = $request->radius;

        $organizations = organizations::with(['building', 'phones', 'activities'])
            ->whereHas('building', function ($query) use ($lat, $lng, $radius) {
                $query->select('*')
                    ->selectRaw(
                        '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                        [$lat, $lng, $lat]
                    )
                    ->havingRaw('distance < ?', [$radius]);
            })
            ->get();

        return $organizations;
    }

    public function byRectangle(Request $request)
    {
        $request->validate([
            'north' => 'required|numeric',
            'south' => 'required|numeric',
            'east' => 'required|numeric',
            'west' => 'required|numeric'
        ]);

        $organizations = organizations::with(['building', 'phones', 'activities'])
            ->whereHas('building', function ($query) use ($request) {
                $query->whereBetween('latitude', [$request->south, $request->north])
                      ->whereBetween('longitude', [$request->west, $request->east]);
            })
            ->get();

        return $organizations;
    }

    public function searchByName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2'
        ]);

        $organizations = organizations::with(['building', 'phones', 'activities'])
            ->where('name', 'like', '%' . $request->name . '%')
            ->get();

        return $organizations;
    }

    public function searchByActivity(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id'
        ]);

        return $this->byActivity($request->activity_id);
    }
}
