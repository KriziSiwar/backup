@extends('layouts.app')

@section('title', 'Message de contact - ' . $contactMessage->subject)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">
        <i class="fas fa-envelope me-2"></i>Message de contact
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
        <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" 
              method="POST" 
              class="d-inline"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-trash me-1"></i> Supprimer
            </button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $contactMessage->subject }}</h5>
            <span class="badge {{ $contactMessage->is_read ? 'bg-secondary' : 'bg-primary' }}">
                {{ $contactMessage->is_read ? 'Lu' : 'Nouveau' }}
            </span>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-4">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6>De :</h6>
                    <p class="mb-1">{{ $contactMessage->name }}</p>
                    <p class="mb-1">{{ $contactMessage->email }}</p>
                    @if($contactMessage->phone)
                        <p class="mb-0">{{ $contactMessage->phone }}</p>
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <h6>Reçu le :</h6>
                    <p>{{ $contactMessage->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
            
            <div class="mb-3">
                <h6>Message :</h6>
                <div class="p-3 bg-light rounded">
                    {!! nl2br(e($contactMessage->message)) !!}
                </div>
            </div>
            
            @if($contactMessage->additional_data)
            <div class="mb-3">
                <h6>Informations complémentaires :</h6>
                <div class="p-3 bg-light rounded">
                    <pre class="mb-0">{{ json_encode(json_decode($contactMessage->additional_data), JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            @endif
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="mailto:{{ $contactMessage->email }}?subject=RE: {{ $contactMessage->subject }}" 
               class="btn btn-primary">
                <i class="fas fa-reply me-1"></i> Répondre
            </a>
            
            @if($contactMessage->phone)
            <a href="tel:{{ $contactMessage->phone }}" class="btn btn-outline-primary">
                <i class="fas fa-phone me-1"></i> Appeler
            </a>
            @endif
        </div>
    </div>
</div>

<div class="d-flex justify-content-between">
    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
    
    <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash me-1"></i> Supprimer ce message
        </button>
    </form>
</div>
@endsection
