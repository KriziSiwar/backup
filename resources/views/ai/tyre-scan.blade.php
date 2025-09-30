@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-qrcode me-2"></i>Scan IA + Photo
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Analyse IA</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-robot me-2"></i>Analyse Intelligente de Pneu
                </h4>
                <p class="mb-0 mt-2 opacity-75">Scannez le QR code et prenez une photo pour une analyse IA complète</p>
            </div>
            <div class="card-body p-4">
                <form id="tyreAnalysisForm" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Étape 1: QR Code -->
                    <div class="step-section mb-4" id="step1">
                        <div class="d-flex align-items-center mb-3">
                            <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                1
                            </div>
                            <h5 class="mb-0">Scanner le QR Code</h5>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="qr_code" class="form-label">Code QR du pneu</label>
                                    <input type="text" class="form-control form-control-lg" id="qr_code" name="qr_code" 
                                           placeholder="Scannez ou saisissez le code QR" required>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Utilisez votre scanner QR ou saisissez manuellement le code
                                    </div>
                                </div>
                                
                                <button type="button" class="btn btn-outline-primary" id="scanQRBtn">
                                    <i class="fas fa-camera me-2"></i>Scanner QR Code
                                </button>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="qr-preview bg-light rounded p-3">
                                    <i class="fas fa-qrcode fa-3x text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">QR Code</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Étape 2: Photo -->
                    <div class="step-section mb-4" id="step2">
                        <div class="d-flex align-items-center mb-3">
                            <div class="step-number bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                2
                            </div>
                            <h5 class="mb-0">Prendre une Photo</h5>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="photo" class="form-label">Photo du pneu</label>
                                    <input type="file" class="form-control" id="photo" name="photo" 
                                           accept="image/jpeg,image/png,image/jpg" required>
                                    <div class="form-text">
                                        <i class="fas fa-camera me-1"></i>
                                        Prenez une photo claire de la bande de roulement (max 10MB)
                                    </div>
                                </div>
                                
                                <div class="photo-guidelines bg-info bg-opacity-10 p-3 rounded">
                                    <h6 class="text-info mb-2">
                                        <i class="fas fa-lightbulb me-1"></i>Conseils pour une bonne photo
                                    </h6>
                                    <ul class="mb-0 small">
                                        <li>Éclairage naturel ou bon éclairage artificiel</li>
                                        <li>Photo perpendiculaire à la bande de roulement</li>
                                        <li>Éviter les reflets et les ombres</li>
                                        <li>Inclure toute la largeur du pneu</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="photo-preview bg-light rounded p-3 text-center" style="min-height: 200px;">
                                    <div id="photoPreview">
                                        <i class="fas fa-camera fa-3x text-muted"></i>
                                        <p class="text-muted mt-2 mb-0">Aperçu photo</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Étape 3: Notes optionnelles -->
                    <div class="step-section mb-4" id="step3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="step-number bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                3
                            </div>
                            <h5 class="mb-0">Notes (Optionnel)</h5>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Observations particulières</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Notez ici toute observation particulière (vibrations, bruit, usure irrégulière, etc.)"></textarea>
                        </div>
                    </div>

                    <!-- Bouton d'analyse -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" id="analyzeBtn" disabled>
                            <i class="fas fa-robot me-2"></i>
                            <span class="btn-text">Analyser avec l'IA</span>
                            <div class="spinner-border spinner-border-sm ms-2 d-none" role="status">
                                <span class="visually-hidden">Analyse en cours...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Zone de résultats -->
        <div id="analysisResults" class="mt-4" style="display: none;">
            <!-- Les résultats seront injectés ici via JavaScript -->
        </div>
    </div>
</div>

<!-- Modal QR Scanner -->
<div class="modal fade" id="qrScannerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Scanner QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="qr-reader" style="width: 100%;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('tyreAnalysisForm');
    const qrInput = document.getElementById('qr_code');
    const photoInput = document.getElementById('photo');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const scanQRBtn = document.getElementById('scanQRBtn');
    
    let html5QrcodeScanner = null;

    // Validation en temps réel
    function validateForm() {
        const qrValid = qrInput.value.trim().length > 0;
        const photoValid = photoInput.files.length > 0;
        
        analyzeBtn.disabled = !(qrValid && photoValid);
        
        // Mise à jour visuelle des étapes
        updateStepStatus('step1', qrValid);
        updateStepStatus('step2', photoValid);
    }

    function updateStepStatus(stepId, isValid) {
        const step = document.getElementById(stepId);
        const stepNumber = step.querySelector('.step-number');
        
        if (isValid) {
            stepNumber.classList.remove('bg-secondary');
            stepNumber.classList.add('bg-success');
            stepNumber.innerHTML = '<i class="fas fa-check"></i>';
        } else {
            stepNumber.classList.remove('bg-success');
            stepNumber.classList.add('bg-secondary');
            stepNumber.textContent = stepId === 'step1' ? '1' : '2';
        }
    }

    // Aperçu photo
    photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreview').innerHTML = 
                    `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 180px;">`;
            };
            reader.readAsDataURL(file);
        }
        validateForm();
    });

    qrInput.addEventListener('input', validateForm);

    // Scanner QR
    scanQRBtn.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('qrScannerModal'));
        modal.show();
        
        html5QrcodeScanner = new Html5Qrcode("qr-reader");
        html5QrcodeScanner.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            (decodedText, decodedResult) => {
                qrInput.value = decodedText;
                html5QrcodeScanner.stop();
                modal.hide();
                validateForm();
            },
            (errorMessage) => {
                // Ignorer les erreurs de scan
            }
        );
    });

    // Soumission du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const btnText = analyzeBtn.querySelector('.btn-text');
        const spinner = analyzeBtn.querySelector('.spinner-border');
        
        // État de chargement
        analyzeBtn.disabled = true;
        btnText.textContent = 'Analyse en cours...';
        spinner.classList.remove('d-none');
        
        fetch('{{ route("ai.analyze-tyre") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayResults(data);
            } else {
                throw new Error(data.message || 'Erreur lors de l\'analyse');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'analyse: ' + error.message);
        })
        .finally(() => {
            // Restaurer l'état du bouton
            analyzeBtn.disabled = false;
            btnText.textContent = 'Analyser avec l\'IA';
            spinner.classList.add('d-none');
        });
    });

    function displayResults(data) {
        const resultsDiv = document.getElementById('analysisResults');
        const analysis = data.analysis;
        const predictions = data.predictions;
        
        resultsDiv.innerHTML = `
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>Résultats de l'Analyse IA
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="text-primary">État du Pneu</h5>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-${predictions.status_color} me-2">${predictions.status_label}</span>
                                    <strong>${predictions.km_remaining.toLocaleString()} km restants</strong>
                                </div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-${analysis.wear_percentage > 75 ? 'danger' : analysis.wear_percentage > 50 ? 'warning' : 'success'}" 
                                         style="width: ${analysis.wear_percentage}%"></div>
                                </div>
                                <small class="text-muted">Usure: ${analysis.wear_percentage}%</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="text-primary">Sécurité</h5>
                                <p class="mb-1">
                                    <strong>Niveau:</strong> 
                                    <span class="badge bg-${analysis.safety_level === 'excellent' ? 'success' : analysis.safety_level === 'bon' ? 'primary' : analysis.safety_level === 'moyen' ? 'warning' : 'danger'}">
                                        ${analysis.safety_level}
                                    </span>
                                </p>
                                <p class="mb-1"><strong>Score condition:</strong> ${analysis.condition_score}/10</p>
                                <p class="mb-0"><strong>Confiance IA:</strong> ${analysis.confidence}%</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Recommandations</h6>
                            <ul class="list-unstyled">
                                ${predictions.recommendations.map(rec => `<li class="mb-1">${rec}</li>`).join('')}
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Planification</h6>
                            <p class="mb-1"><strong>Prochaine inspection:</strong> ${predictions.next_inspection_date}</p>
                            <p class="mb-1"><strong>Remplacement estimé:</strong> ${predictions.estimated_replacement_date}</p>
                            <p class="mb-0"><strong>Urgence:</strong> ${predictions.replacement_urgency}</p>
                        </div>
                    </div>
                    
                    ${analysis.analysis_summary ? `
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6 class="text-primary mb-2">Résumé de l'Analyse IA</h6>
                        <p class="mb-0">${analysis.analysis_summary}</p>
                    </div>
                    ` : ''}
                </div>
            </div>
        `;
        
        resultsDiv.style.display = 'block';
        resultsDiv.scrollIntoView({ behavior: 'smooth' });
    }
});
</script>
@endpush

@push('styles')
<style>
.step-number {
    font-weight: bold;
    font-size: 1.1rem;
}

.photo-guidelines {
    border-left: 4px solid #0dcaf0;
}

.qr-preview, .photo-preview {
    border: 2px dashed #dee2e6;
    min-height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

#qr-reader {
    border-radius: 8px;
    overflow: hidden;
}

.progress {
    height: 8px;
}
</style>
@endpush
