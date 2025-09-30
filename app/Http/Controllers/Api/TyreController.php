<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tyre;

class TyreController extends Controller
{
    /**
     * Liste des pneus
     */
    public function index()
    {
        try {
            $tyres = Tyre::orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $tyres
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des pneus',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer un pneu
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'size' => 'required|string|max:255',
                'quantity' => 'required|integer|min:0',
                'status' => 'required|string|in:en_stock,en_utilisation,maintenance',
            ]);

            $tyre = Tyre::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pneu créé avec succès',
                'data' => $tyre
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du pneu',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher un pneu
     */
    public function show(Tyre $tyre)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $tyre
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du pneu',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un pneu
     */
    public function update(Request $request, Tyre $tyre)
    {
        try {
            $request->validate([
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'size' => 'required|string|max:255',
                'quantity' => 'required|integer|min:0',
                'status' => 'required|string|in:en_stock,en_utilisation,maintenance',
            ]);

            $tyre->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pneu mis à jour avec succès',
                'data' => $tyre
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du pneu',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un pneu
     */
    public function destroy(Tyre $tyre)
    {
        try {
            $tyre->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pneu supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du pneu',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 