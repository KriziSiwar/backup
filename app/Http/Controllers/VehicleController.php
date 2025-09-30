<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vehicles = Vehicle::orderBy('created_at', 'desc')->get();
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('vehicles.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'chassis_number' => 'required|string|unique:vehicles,chassis_number',
            'registration_number' => 'nullable|string|unique:vehicles,registration_number',
            'brand' => 'required|string',
            'model' => 'required|string',
            'class' => 'nullable|string',
            'year' => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'color' => 'nullable|string',
            'owner_first_name' => 'required|string',
            'owner_last_name' => 'required|string',
            'owner_phone' => 'nullable|string',
            'owner_email' => 'nullable|email',
            'status' => 'required|in:en_stock,destocke,archive',
        ]);
        
        Vehicle::create($validated);
        return redirect()->route('vehicles.index')->with('success', 'Véhicule ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        $validated = $request->validate([
            'chassis_number' => 'required|string|unique:vehicles,chassis_number,' . $vehicle->id,
            'registration_number' => 'nullable|string|unique:vehicles,registration_number,' . $vehicle->id,
            'brand' => 'required|string',
            'model' => 'required|string',
            'class' => 'nullable|string',
            'year' => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'color' => 'nullable|string',
            'owner_first_name' => 'required|string',
            'owner_last_name' => 'required|string',
            'owner_phone' => 'nullable|string',
            'owner_email' => 'nullable|email',
            'status' => 'required|in:en_stock,destocke,archive',
        ]);
        
        $vehicle->update($validated);
        return redirect()->route('vehicles.index')->with('success', 'Véhicule modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
