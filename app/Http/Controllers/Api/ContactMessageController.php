<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    /**
     * Liste des messages de contact
     */
    public function index()
    {
        try {
            $messages = ContactMessage::orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $messages
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des messages',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher un message de contact
     */
    public function show(ContactMessage $message)
    {
        try {
            // Marquer comme lu
            if (!$message->is_read) {
                $message->update(['is_read' => true]);
            }

            return response()->json([
                'success' => true,
                'data' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du message',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un message de contact
     */
    public function destroy(ContactMessage $message)
    {
        try {
            $message->delete();

            return response()->json([
                'success' => true,
                'message' => 'Message supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du message',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 