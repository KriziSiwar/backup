@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-envelope me-2"></i>Messages de Contact
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Messages</li>
        </ol>
    </nav>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Liste des Messages</h4>
        <p class="text-muted mb-0">Gestion des messages de contact reçus</p>
    </div>
    <a href="{{ route('admin.contact-messages.export') }}" class="btn btn-success">
        <i class="fas fa-file-csv me-2"></i>Exporter CSV
    </a>
</div>
<div class="card">
    <div class="card-body">
        @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Sujet</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $msg)
                            <tr>
                                <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $msg->name }}</td>
                                <td><a href="mailto:{{ $msg->email }}" class="text-decoration-none">{{ $msg->email }}</a></td>
                                <td>{{ Str::limit($msg->subject, 50) }}</td>
                                <td>
                                    @if($msg->is_read ?? false)
                                        <span class="badge bg-success">Lu</span>
                                    @else
                                        <span class="badge bg-warning">Non lu</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.contact-messages.show', $msg->id) }}" class="btn btn-outline-primary btn-sm" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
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
                {{ $messages->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun message de contact</h5>
                <p class="text-muted">Les messages de contact apparaîtront ici.</p>
            </div>
        @endif
    </div>
</div>
@endsection 