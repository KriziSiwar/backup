<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    public $sections = [];

    public function __construct()
    {
        $this->sections = $this->getAllowedSections();
    }

    protected function getAllowedSections()
    {
        $user = Auth::user();
        $sidebarConfig = config('sidebar');
        $allowedSections = [];

        foreach ($sidebarConfig as $key => $section) {
            // Vérifier si la section est autorisée pour le rôle de l'utilisateur
            if ($this->isSectionAllowed($key, $user)) {
                $allowedSections[$key] = $section;
            }
        }

        return $allowedSections;
    }

    protected function isSectionAllowed($sectionKey, $user)
    {
        $role = $user->role ?? 'bureau';
        
        // Définir les autorisations par rôle
        $permissions = [
            'admin' => ['admin', 'stock', 'ai', 'consultation', 'account'],
            'direction' => ['stock', 'ai', 'consultation', 'account'],
            'logistique' => ['stock', 'ai', 'consultation', 'account'],
            'bureau' => ['consultation', 'account'],
        ];

        return in_array($sectionKey, $permissions[$role] ?? []);
    }

    public function render()
    {
        return view('components.sidebar', [
            'sections' => $this->sections
        ]);
    }
}
