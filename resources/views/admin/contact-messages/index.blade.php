@extends('layouts.app')

@section('title', 'Messages de contact - Administration')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-envelope me-2"></i>Messages de contact
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('admin.contact-messages.export') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-file-export me-1"></i>Exporter en CSV
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body p-0">
        @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Expéditeur</th>
                            <th>Sujet</th>
                            <th>Message</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                        <tr class="{{ $message->is_read ? '' : 'table-primary' }}">
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div>{{ $message->name }}</div>
                                <small class="text-muted">{{ $message->email }}</small>
                            </td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ Str::limit($message->message, 50) }}</td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge bg-secondary">Lu</span>
                                @else
                                    <span class="badge bg-primary">Nouveau</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.contact-messages.show', $message) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Voir le message">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.contact-messages.destroy', $message) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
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
            
            <div class="card-footer">
                {{ $messages->links() }}
            </div>
        @else
            <div class="text-center p-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4>Aucun message</h4>
                <p class="text-muted">Aucun message de contact n'a été trouvé.</p>
            </div>
        @endif
    </div>
</div>
@endsection
