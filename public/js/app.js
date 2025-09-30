// App.js - Fonctionnalités de base pour l'application

$(document).ready(function() {
    // Initialisation des tooltips Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-hide des alertes après 5 secondes
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Gestion des formulaires avec loading state
    $('form').on('submit', function() {
        var $form = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        
        if ($submitBtn.length) {
            var originalText = $submitBtn.text();
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Chargement...');
            
            // Réactiver le bouton après 10 secondes au cas où
            setTimeout(function() {
                $submitBtn.prop('disabled', false).text(originalText);
            }, 10000);
        }
    });

    // Recherche en temps réel dans les tableaux
    $('.table-search').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        var table = $($(this).data('table'));
        
        table.find('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Confirmation pour les actions destructives
    $('.btn-delete').on('click', function(e) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
            e.preventDefault();
        }
    });

    // Auto-refresh des statistiques (si configuré)
    if (typeof autoRefreshInterval !== 'undefined' && autoRefreshInterval > 0) {
        setInterval(function() {
            refreshStats();
        }, autoRefreshInterval);
    }
});

// Fonction pour rafraîchir les statistiques
function refreshStats() {
    $.get('/api/stats/dashboard', function(data) {
        // Mettre à jour les statistiques
        Object.keys(data).forEach(function(key) {
            $('[data-stat="' + key + '"]').text(data[key]);
        });
    });
}

// Fonction pour afficher une notification
function showNotification(message, type = 'info') {
    var alertClass = 'alert-' + type;
    var icon = '';
    
    switch(type) {
        case 'success':
            icon = 'fas fa-check-circle';
            break;
        case 'error':
        case 'danger':
            icon = 'fas fa-exclamation-circle';
            break;
        case 'warning':
            icon = 'fas fa-exclamation-triangle';
            break;
        default:
            icon = 'fas fa-info-circle';
    }
    
    var alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Ajouter l'alerte en haut de la page
    $('main').prepend(alertHtml);
    
    // Auto-hide après 5 secondes
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
}

// Fonction pour confirmer une action
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Fonction pour afficher/masquer le loading
function showLoading() {
    $('body').append('<div id="loading-overlay" class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" style="background: rgba(0,0,0,0.5); z-index: 9999;"><div class="spinner-border text-light" role="status"><span class="visually-hidden">Chargement...</span></div></div>');
}

function hideLoading() {
    $('#loading-overlay').remove();
}

// Fonction pour exporter en CSV
function exportToCSV(tableId, filename) {
    var table = document.getElementById(tableId);
    var csv = [];
    var rows = table.querySelectorAll('tr');
    
    for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll('td, th');
        
        for (var j = 0; j < cols.length; j++) {
            var text = cols[j].innerText.replace(/"/g, '""');
            row.push('"' + text + '"');
        }
        
        csv.push(row.join(','));
    }
    
    var csvContent = csv.join('\n');
    var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement('a');
    
    if (link.download !== undefined) {
        var url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

// Fonction pour imprimer un élément
function printElement(elementId) {
    var printContents = document.getElementById(elementId).innerHTML;
    var originalContents = document.body.innerHTML;
    
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}

// Fonction pour générer un QR code
function generateQRCode(data, elementId) {
    if (typeof QRCode !== 'undefined') {
        var container = document.getElementById(elementId);
        container.innerHTML = '';
        
        new QRCode(container, {
            text: data,
            width: 200,
            height: 200,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    }
}

// Raccourcis clavier
$(document).on('keydown', function(e) {
    // Ctrl+S pour sauvegarder
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        $('form:visible').first().submit();
    }
    
    // Ctrl+K pour focus sur la recherche
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        $('input[type="search"], .table-search').first().focus();
    }
    
    // Escape pour fermer les modals
    if (e.key === 'Escape') {
        $('.modal').modal('hide');
    }
});

// Fonction pour sauvegarder/restaurer les données de formulaire
function saveFormData(formId) {
    var form = $('#' + formId);
    var formData = {};
    
    form.find('input, select, textarea').each(function() {
        var $this = $(this);
        if ($this.attr('name')) {
            formData[$this.attr('name')] = $this.val();
        }
    });
    
    localStorage.setItem('form_' + formId, JSON.stringify(formData));
}

function restoreFormData(formId) {
    var savedData = localStorage.getItem('form_' + formId);
    if (savedData) {
        var formData = JSON.parse(savedData);
        var form = $('#' + formId);
        
        Object.keys(formData).forEach(function(key) {
            form.find('[name="' + key + '"]').val(formData[key]);
        });
    }
}

// Auto-sauvegarde des formulaires
$('form').on('change', function() {
    saveFormData($(this).attr('id'));
});

// Restauration au chargement
$('form').each(function() {
    restoreFormData($(this).attr('id'));
});

// Fonction utilitaire pour formater les dates
function formatDate(date, format = 'dd/mm/yyyy') {
    var d = new Date(date);
    var day = d.getDate().toString().padStart(2, '0');
    var month = (d.getMonth() + 1).toString().padStart(2, '0');
    var year = d.getFullYear();
    
    return format.replace('dd', day).replace('mm', month).replace('yyyy', year);
}

// Fonction utilitaire pour formater la monnaie
function formatCurrency(amount, currency = 'CHF') {
    return new Intl.NumberFormat('fr-CH', {
        style: 'currency',
        currency: currency
    }).format(amount);
}

// Fonction debounce pour les recherches
function debounce(func, wait) {
    var timeout;
    return function executedFunction() {
        var later = function() {
            clearTimeout(timeout);
            func();
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Fonction throttle pour les événements fréquents
function throttle(func, limit) {
    var inThrottle;
    return function() {
        var args = arguments;
        var context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(function() {
                inThrottle = false;
            }, limit);
        }
    };
} 