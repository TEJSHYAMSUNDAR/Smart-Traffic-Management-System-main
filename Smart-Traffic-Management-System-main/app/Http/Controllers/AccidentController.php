<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccidentReport;

class AccidentController extends Controller
{
    
    public function showTrafficMap()
    {
        $reports = AccidentReport::all();
        return view('map', compact('reports'));
    }

    
    public function create()
    {
        return view('create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'nullable|string',
            'severity' => 'required|string',
        ]);

        AccidentReport::create([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'description' => $request->description,
            'severity' => $request->severity,
        ]);

        return redirect()->route('भारतीयमार्गसुरक्षाव्यवस्था')->with('success', 'Accident reported successfully!');
    }
}
