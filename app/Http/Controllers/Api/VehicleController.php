<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    /**
     * Liste des véhicules
     */
    public function index()
    {
        try {
            $vehicles = Vehicle::orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $vehicles
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des véhicules',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer un véhicule
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
                'license_plate' => 'required|string|max:255|unique:vehicles',
                'type' => 'required|string|in:voiture,camion,moto,autre',
                'status' => 'required|string|in:actif,maintenance,inactif',
            ]);

            $vehicle = Vehicle::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Véhicule créé avec succès',
                'data' => $vehicle
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du véhicule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher un véhicule
     */
    public function show(Vehicle $vehicle)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $vehicle
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du véhicule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un véhicule
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        try {
            $request->validate([
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
                'license_plate' => 'required|string|max:255|unique:vehicles,license_plate,' . $vehicle->id,
                'type' => 'required|string|in:voiture,camion,moto,autre',
                'status' => 'required|string|in:actif,maintenance,inactif',
            ]);

            $vehicle->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Véhicule mis à jour avec succès',
                'data' => $vehicle
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du véhicule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un véhicule
     */
    public function destroy(Vehicle $vehicle)
    {
        try {
            $vehicle->delete();

            return response()->json([
                'success' => true,
                'message' => 'Véhicule supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du véhicule',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 