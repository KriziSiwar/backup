<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|direction']);
    }

    /**
     * Afficher la liste des messages de contact
     */
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.contact-messages.index', compact('messages'));
    }

    /**
     * Afficher un message spécifique
     */
    public function show(ContactMessage $contactMessage)
    {
        // Marquer le message comme lu
        if (!$contactMessage->is_read) {
            $contactMessage->update(['is_read' => true]);
        }
        
        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    /**
     * Supprimer un message
     */
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();
        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Message supprimé avec succès');
    }

    /**
     * Exporter les messages au format CSV
     */
    public function export()
    {
        $fileName = 'messages-contact-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $messages = ContactMessage::latest()->get();
        $columns = ['ID', 'Nom', 'Email', 'Sujet', 'Message', 'Date'];

        $callback = function() use($messages, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            foreach ($messages as $message) {
                $row['ID'] = $message->id;
                $row['Nom'] = $message->name;
                $row['Email'] = $message->email;
                $row['Sujet'] = $message->subject;
                $row['Message'] = str_replace("\n", " ", $message->message);
                $row['Date'] = $message->created_at->format('d/m/Y H:i');

                fputcsv($file, $row, ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
