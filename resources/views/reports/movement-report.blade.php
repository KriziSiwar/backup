@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-exchange-alt me-2"></i>Rapport des Mouvements de Stock
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Rapports</a></li>
            <li class="breadcrumb-item active">Mouvements de Stock</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Historique des Mouvements</h3>
            <div>
                <a href="{{ route('reports.export-stock') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-download me-1"></i> Exporter
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover card-table table-vcenter text-nowrap">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Pneu</th>
                        <th>Véhicule</th>
                        <th>Utilisateur</th>
                        <th>Détails</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($movement->type === 'entree')
                                <span class="badge bg-success">Entrée</span>
                            @else
                                <span class="badge bg-danger">Sortie</span>
                            @endif
                        </td>
                        <td>
                            @if($movement->tyre)
                                {{ $movement->tyre->dimension }}
                                @if($movement->tyre->season)
                                    <span class="badge bg-info">{{ ucfirst($movement->tyre->season) }}</span>
                                @endif
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($movement->tyre && $movement->tyre->vehicle)
                                {{ $movement->tyre->vehicle->marque }} {{ $movement->tyre->vehicle->modele }}
                                <small class="text-muted d-block">{{ $movement->tyre->vehicle->immatriculation }}</small>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $movement->user->name ?? 'Système' }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#movementDetails{{ $movement->id }}">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Aucun mouvement trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $movements->links() }}
        </div>
    </div>
</div>

<!-- Modals pour les détails des mouvements -->
@foreach($movements as $movement)
<div class="modal fade" id="movementDetails{{ $movement->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails du mouvement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations de base</h6>
                        <table class="table table-sm">
                            <tr>
                                <th>Date:</th>
                                <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td>
                                    @if($movement->type === 'entree')
                                        <span class="badge bg-success">Entrée en stock</span>
                                    @else
                                        <span class="badge bg-danger">Sortie de stock</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Utilisateur:</th>
                                <td>{{ $movement->user->name ?? 'Système' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Détails du pneu</h6>
                        @if($movement->tyre)
                            <table class="table table-sm">
                                <tr>
                                    <th>Dimension:</th>
                                    <td>{{ $movement->tyre->dimension }}</td>
                                </tr>
                                <tr>
                                    <th>Marque:</th>
                                    <td>{{ $movement->tyre->marque ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Saison:</th>
                                    <td>{{ ucfirst($movement->tyre->season ?? 'N/A') }}</td>
                                </tr>
                                <tr>
                                    <th>État:</th>
                                    <td>{{ $movement->tyre->wear ?? 'N/A' }}% d'usure</td>
                                </tr>
                            </table>
                        @else
                            <p class="text-muted">Aucune information sur le pneu disponible</p>
                        @endif
                    </div>
                </div>
                
                @if($movement->tyre && $movement->tyre->vehicle)
                <div class="mt-4">
                    <h6>Véhicule associé</h6>
                    <table class="table table-sm">
                        <tr>
                            <th>Véhicule:</th>
                            <td>{{ $movement->tyre->vehicle->marque }} {{ $movement->tyre->vehicle->modele }}</td>
                        </tr>
                        <tr>
                            <th>Immatriculation:</th>
                            <td>{{ $movement->tyre->vehicle->immatriculation ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Châssis:</th>
                            <td>{{ $movement->tyre->vehicle->chassis_number ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
                @endif
                
                @if($movement->notes)
                <div class="mt-3">
                    <h6>Notes</h6>
                    <div class="p-2 bg-light rounded">
                        {{ $movement->notes }}
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
