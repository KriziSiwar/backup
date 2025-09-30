<div class="table-responsive">
    <table class="table table-hover" id="tyresTable">
        <thead>
            <tr>
                <th>Équipement</th>
                <th>Dimensions</th>
                <th>Jantes</th>
                <th>Usure Moyenne</th>
                <th>Statut</th>
                <th>Stocké le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tyres as $tyre)
                <tr>
                    <td>
                        <div>
                            <strong>{{ $tyre->equipment_type ?? 'N/A' }}</strong>
                            @if($tyre->id)
                                <br><small class="text-muted">ID: #{{ $tyre->id }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div>
                            @if($tyre->front_tyres_dimension)
                                <div><strong>AV:</strong> {{ $tyre->front_tyres_dimension }}</div>
                            @endif
                            @if($tyre->rear_tyres_dimension)
                                <div><strong>AR:</strong> {{ $tyre->rear_tyres_dimension }}</div>
                            @endif
                            @if(!$tyre->front_tyres_dimension && !$tyre->rear_tyres_dimension)
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($tyre->wheels_type)
                            <span class="badge bg-info">{{ ucfirst($tyre->wheels_type) }}</span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($tyre->average_wear)
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 60px; height: 8px;">
                                    <div class="progress-bar bg-{{ $tyre->average_wear >= 7 ? 'success' : ($tyre->average_wear >= 5 ? 'warning' : 'danger') }}" 
                                         style="width: {{ ($tyre->average_wear / 10) * 100 }}%"></div>
                                </div>
                                <span class="badge bg-{{ $tyre->average_wear >= 7 ? 'success' : ($tyre->average_wear >= 5 ? 'warning' : 'danger') }}">
                                    {{ number_format($tyre->average_wear, 1) }}/10
                                </span>
                            </div>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusClass = [
                                'en_stock' => 'success',
                                'destocke' => 'warning',
                                'archive' => 'secondary'
                            ][$tyre->status] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $statusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $tyre->status)) }}
                        </span>
                    </td>
                    <td>{{ $tyre->created_at ? $tyre->created_at->format('d/m/Y') : 'N/A' }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="viewTyre({{ $tyre->id }})" title="Voir détails">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ route('tyres.edit', $tyre->id) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="generateQR({{ $tyre->id }})" title="Générer QR Code">
                                <i class="fas fa-qrcode"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="viewHistory({{ $tyre->id }})" title="Voir l'historique">
                                <i class="fas fa-history"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-tire fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucun pneu trouvé</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
