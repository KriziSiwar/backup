@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-question-circle me-2"></i>Gestion FAQ
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active">FAQ</li>
        </ol>
    </nav>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Liste des FAQ</h4>
        <p class="text-muted mb-0">Gestion des questions fréquemment posées</p>
    </div>
    <a href="{{ route('admin.faq.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvelle FAQ
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($faqs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Ordre</th>
                            <th>Question</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $faq)
                        <tr>
                            <td>
                                <span class="badge bg-secondary">{{ $faq->order ?? 0 }}</span>
                            </td>
                            <td>{{ Str::limit($faq->question, 60) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $faq->category ?? 'Général' }}</span>
                            </td>
                            <td>
                                @if($faq->is_active ?? true)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </td>
                            <td>{{ $faq->created_at ? $faq->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.faq.show', $faq) }}" class="btn btn-outline-primary btn-sm" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.faq.edit', $faq) }}" class="btn btn-outline-warning btn-sm" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.faq.destroy', $faq) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette FAQ ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $faqs->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucune FAQ trouvée</h5>
                <p class="text-muted">Commencez par créer votre première FAQ.</p>
                <a href="{{ route('admin.faq.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Créer une FAQ
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
