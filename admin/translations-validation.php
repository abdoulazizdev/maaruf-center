<?php
/**
 * Page de validation des traductions
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap tc-translations-validation">
    <h1 class="wp-heading-inline">
        <i class="material-icons">check_circle</i>
        <?php _e('Validation des Traductions', 'training-center'); ?>
    </h1>
    
    <div class="tc-validation-intro">
        <p><?php _e('Cette page vous permet de valider la qualité et la cohérence de vos traductions. Lancez une analyse pour détecter les problèmes potentiels.', 'training-center'); ?></p>
    </div>

    <!-- Actions de validation -->
    <div class="tc-validation-actions">
        <button id="tc-start-validation" class="button button-primary button-large">
            <i class="material-icons">play_arrow</i>
            <?php _e('Lancer la Validation', 'training-center'); ?>
        </button>
        
        <button id="tc-auto-fix" class="button button-secondary" disabled>
            <i class="material-icons">auto_fix_high</i>
            <?php _e('Correction Automatique', 'training-center'); ?>
        </button>
        
        <button id="tc-export-report" class="button button-secondary" disabled>
            <i class="material-icons">file_download</i>
            <?php _e('Exporter le Rapport', 'training-center'); ?>
        </button>
    </div>

    <!-- Résultats de validation -->
    <div id="tc-validation-results" class="tc-validation-results" style="display: none;">
        <div class="tc-results-header">
            <h2><?php _e('Résultats de la Validation', 'training-center'); ?></h2>
            <div class="tc-results-summary"></div>
        </div>
        
        <div class="tc-validation-stats">
            <div class="tc-stat-card tc-stat-success">
                <div class="tc-stat-icon">
                    <i class="material-icons">check_circle</i>
                </div>
                <div class="tc-stat-content">
                    <span class="tc-stat-number" id="tc-valid-count">0</span>
                    <span class="tc-stat-label"><?php _e('Traductions Valides', 'training-center'); ?></span>
                </div>
            </div>
            
            <div class="tc-stat-card tc-stat-warning">
                <div class="tc-stat-icon">
                    <i class="material-icons">warning</i>
                </div>
                <div class="tc-stat-content">
                    <span class="tc-stat-number" id="tc-warning-count">0</span>
                    <span class="tc-stat-label"><?php _e('Avertissements', 'training-center'); ?></span>
                </div>
            </div>
            
            <div class="tc-stat-card tc-stat-error">
                <div class="tc-stat-icon">
                    <i class="material-icons">error</i>
                </div>
                <div class="tc-stat-content">
                    <span class="tc-stat-number" id="tc-error-count">0</span>
                    <span class="tc-stat-label"><?php _e('Erreurs', 'training-center'); ?></span>
                </div>
            </div>
            
            <div class="tc-stat-card tc-stat-info">
                <div class="tc-stat-icon">
                    <i class="material-icons">info</i>
                </div>
                <div class="tc-stat-content">
                    <span class="tc-stat-number" id="tc-info-count">0</span>
                    <span class="tc-stat-label"><?php _e('Informations', 'training-center'); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Filtres des problèmes -->
        <div class="tc-validation-filters">
            <div class="tc-filter-group">
                <label for="tc-filter-severity"><?php _e('Filtrer par sévérité', 'training-center'); ?></label>
                <select id="tc-filter-severity" class="tc-select">
                    <option value=""><?php _e('Tous les niveaux', 'training-center'); ?></option>
                    <option value="error"><?php _e('Erreurs', 'training-center'); ?></option>
                    <option value="warning"><?php _e('Avertissements', 'training-center'); ?></option>
                    <option value="info"><?php _e('Informations', 'training-center'); ?></option>
                </select>
            </div>
            
            <div class="tc-filter-group">
                <label for="tc-filter-type"><?php _e('Filtrer par type', 'training-center'); ?></label>
                <select id="tc-filter-type" class="tc-select">
                    <option value=""><?php _e('Tous les types', 'training-center'); ?></option>
                    <option value="empty"><?php _e('Traductions vides', 'training-center'); ?></option>
                    <option value="identical"><?php _e('Identiques à l\'original', 'training-center'); ?></option>
                    <option value="long"><?php _e('Trop longues', 'training-center'); ?></option>
                    <option value="short"><?php _e('Trop courtes', 'training-center'); ?></option>
                    <option value="special_chars"><?php _e('Caractères spéciaux', 'training-center'); ?></option>
                    <option value="formatting"><?php _e('Formatage', 'training-center'); ?></option>
                </select>
            </div>
            
            <div class="tc-filter-group">
                <label for="tc-filter-language"><?php _e('Filtrer par langue', 'training-center'); ?></label>
                <select id="tc-filter-language" class="tc-select">
                    <option value=""><?php _e('Toutes les langues', 'training-center'); ?></option>
                    <option value="fr">?? Français</option>
                    <option value="ar">?? ???????</option>
                </select>
            </div>
        </div>
        
        <!-- Liste des problèmes -->
        <div class="tc-issues-list" id="tc-issues-list">
            <!-- Sera rempli via JavaScript -->
        </div>
    </div>

    <!-- Progress -->
    <div id="tc-validation-progress" class="tc-progress-container" style="display: none;">
        <div class="tc-progress-header">
            <h3><?php _e('Validation en cours...', 'training-center'); ?></h3>
            <div class="tc-progress-status"></div>
        </div>
        <div class="tc-progress-bar">
            <div class="tc-progress-fill" style="width: 0%"></div>
        </div>
        <div class="tc-progress-details">
            <span class="tc-current-step"></span>
        </div>
    </div>

    <!-- Règles de validation -->
    <div class="tc-validation-rules">
        <h3><?php _e('Règles de Validation', 'training-center'); ?></h3>
        
        <div class="tc-rules-grid">
            <div class="tc-rule-card">
                <div class="tc-rule-header">
                    <i class="material-icons tc-rule-icon">error</i>
                    <h4><?php _e('Erreurs Critiques', 'training-center'); ?></h4>
                </div>
                <ul class="tc-rule-list">
                    <li><?php _e('Traductions marquées comme traduites mais vides', 'training-center'); ?></li>
                    <li><?php _e('Caractères de formatage manquants (%s, %d, etc.)', 'training-center'); ?></li>
                    <li><?php _e('Balises HTML non fermées', 'training-center'); ?></li>
                    <li><?php _e('Caractères d\'échappement incorrects', 'training-center'); ?></li>
                </ul>
            </div>
            
            <div class="tc-rule-card">
                <div class="tc-rule-header">
                    <i class="material-icons tc-rule-icon">warning</i>
                    <h4><?php _e('Avertissements', 'training-center'); ?></h4>
                </div>
                <ul class="tc-rule-list">
                    <li><?php _e('Traductions beaucoup plus longues que l\'original', 'training-center'); ?></li>
                    <li><?php _e('Traductions beaucoup plus courtes que l\'original', 'training-center'); ?></li>
                    <li><?php _e('Ponctuation incohérente', 'training-center'); ?></li>
                    <li><?php _e('Majuscules/minuscules incohérentes', 'training-center'); ?></li>
                </ul>
            </div>
            
            <div class="tc-rule-card">
                <div class="tc-rule-header">
                    <i class="material-icons tc-rule-icon">info</i>
                    <h4><?php _e('Informations', 'training-center'); ?></h4>
                </div>
                <ul class="tc-rule-list">
                    <li><?php _e('Traductions identiques à l\'original', 'training-center'); ?></li>
                    <li><?php _e('Traductions non approuvées depuis longtemps', 'training-center'); ?></li>
                    <li><?php _e('Chaînes avec contexte manquant', 'training-center'); ?></li>
                    <li><?php _e('Traductions obsolètes', 'training-center'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.tc-validation-intro {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.tc-validation-actions {
    display: flex;
    gap: 15px;
    margin: 30px 0;
    flex-wrap: wrap;
}

.tc-validation-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.tc-stat-card {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.tc-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.tc-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.tc-stat-success .tc-stat-icon {
    background: linear-gradient(135deg, #4caf50, #66bb6a);
}

.tc-stat-warning .tc-stat-icon {
    background: linear-gradient(135deg, #ff9800, #ffb74d);
}

.tc-stat-error .tc-stat-icon {
    background: linear-gradient(135deg, #f44336, #ef5350);
}

.tc-stat-info .tc-stat-icon {
    background: linear-gradient(135deg, #2196f3, #42a5f5);
}

.tc-stat-content {
    flex: 1;
}

.tc-stat-number {
    display: block;
    font-size: 28px;
    font-weight: bold;
    color: #333;
    line-height: 1;
}

.tc-stat-label {
    display: block;
    color: #666;
    font-size: 14px;
    margin-top: 5px;
}

.tc-validation-filters {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 30px 0;
    padding: 20px;
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
}

.tc-filter-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.tc-issues-list {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    overflow: hidden;
}

.tc-issue-item {
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: flex-start;
    gap: 15px;
    transition: background 0.3s ease;
}

.tc-issue-item:hover {
    background: #f8f9fa;
}

.tc-issue-item:last-child {
    border-bottom: none;
}

.tc-issue-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.tc-issue-error .tc-issue-icon {
    background: #f44336;
}

.tc-issue-warning .tc-issue-icon {
    background: #ff9800;
}

.tc-issue-info .tc-issue-icon {
    background: #2196f3;
}

.tc-issue-content {
    flex: 1;
}

.tc-issue-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}

.tc-issue-title {
    font-weight: 600;
    color: #333;
    margin: 0;
}

.tc-issue-severity {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
}

.tc-issue-severity.error {
    background: #ffebee;
    color: #c62828;
}

.tc-issue-severity.warning {
    background: #fff3e0;
    color: #ef6c00;
}

.tc-issue-severity.info {
    background: #e3f2fd;
    color: #1565c0;
}

.tc-issue-description {
    color: #666;
    margin-bottom: 15px;
    line-height: 1.5;
}

.tc-issue-translation {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 15px;
}

.tc-issue-original,
.tc-issue-translated {
    margin-bottom: 10px;
}

.tc-issue-original strong,
.tc-issue-translated strong {
    display: block;
    margin-bottom: 5px;
    color: #333;
    font-size: 12px;
    text-transform: uppercase;
}

.tc-issue-text {
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 10px;
    font-family: monospace;
    font-size: 14px;
    word-break: break-word;
}

.tc-issue-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.tc-issue-actions .button {
    font-size: 12px;
    padding: 6px 12px;
}

.tc-rules-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.tc-rule-card {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    overflow: hidden;
}

.tc-rule-header {
    background: #f8f9fa;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e1e5e9;
}

.tc-rule-icon {
    font-size: 24px;
}

.tc-rule-header h4 {
    margin: 0;
    color: #333;
}

.tc-rule-list {
    padding: 20px;
    margin: 0;
    list-style: none;
}

.tc-rule-list li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
    position: relative;
    padding-left: 20px;
}

.tc-rule-list li:last-child {
    border-bottom: none;
}

.tc-rule-list li::before {
    content: 'o';
    position: absolute;
    left: 0;
    color: #1976d2;
    font-weight: bold;
}

.tc-no-issues {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.tc-no-issues .material-icons {
    font-size: 64px;
    color: #4caf50;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .tc-validation-actions {
        flex-direction: column;
    }
    
    .tc-validation-stats {
        grid-template-columns: 1fr;
    }
    
    .tc-validation-filters {
        grid-template-columns: 1fr;
    }
    
    .tc-rules-grid {
        grid-template-columns: 1fr;
    }
    
    .tc-issue-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .tc-issue-actions {
        flex-direction: column;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    let validationResults = [];
    
    // Lancer la validation
    $('#tc-start-validation').on('click', function() {
        startValidation();
    });
    
    // Filtres
    $('#tc-filter-severity, #tc-filter-type, #tc-filter-language').on('change', function() {
        filterIssues();
    });
    
    // Correction automatique
    $('#tc-auto-fix').on('click', function() {
        autoFixIssues();
    });
    
    // Export du rapport
    $('#tc-export-report').on('click', function() {
        exportReport();
    });
    
    function startValidation() {
        $('#tc-validation-progress').show();
        $('#tc-validation-results').hide();
        $('#tc-start-validation').prop('disabled', true);
        
        updateProgress(0, 'Initialisation...');
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_validate_translations',
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    validationResults = response.data.issues;
                    displayResults(response.data);
                } else {
                    alert('Erreur: ' + response.data);
                }
            },
            error: function() {
                alert('Erreur lors de la validation');
            },
            complete: function() {
                $('#tc-validation-progress').hide();
                $('#tc-start-validation').prop('disabled', false);
            }
        });
    }
    
    function updateProgress(percent, message) {
        $('#tc-validation-progress .tc-progress-fill').css('width', percent + '%');
        $('#tc-validation-progress .tc-current-step').text(message);
    }
    
    function displayResults(data) {
        const issues = data.issues;
        
        // Compter par sévérité
        const counts = {
            error: issues.filter(i => i.severity === 'error').length,
            warning: issues.filter(i => i.severity === 'warning').length,
            info: issues.filter(i => i.severity === 'info').length
        };
        
        const valid = data.total - issues.length;
        
        // Mettre à jour les statistiques
        $('#tc-valid-count').text(valid);
        $('#tc-error-count').text(counts.error);
        $('#tc-warning-count').text(counts.warning);
        $('#tc-info-count').text(counts.info);
        
        // Afficher les résultats
        $('#tc-validation-results').show();
        
        // Activer les boutons
        $('#tc-auto-fix, #tc-export-report').prop('disabled', false);
        
        // Afficher les problèmes
        displayIssues(issues);
    }
    
    function displayIssues(issues) {
        const $list = $('#tc-issues-list');
        
        if (issues.length === 0) {
            $list.html(`
                <div class="tc-no-issues">
                    <i class="material-icons">check_circle</i>
                    <h3>Aucun problème détecté !</h3>
                    <p>Toutes vos traductions semblent être en bon état.</p>
                </div>
            `);
            return;
        }
        
        let html = '';
        
        issues.forEach(function(issue) {
            const translation = issue.translation;
            
            html += `
                <div class="tc-issue-item tc-issue-${issue.severity}" data-severity="${issue.severity}" data-type="${issue.type}" data-language="${translation.language}">
                    <div class="tc-issue-icon">
                        <i class="material-icons">${getSeverityIcon(issue.severity)}</i>
                    </div>
                    <div class="tc-issue-content">
                        <div class="tc-issue-header">
                            <h4 class="tc-issue-title">${issue.message}</h4>
                            <span class="tc-issue-severity ${issue.severity}">${issue.severity}</span>
                        </div>
                        <div class="tc-issue-description">
                            Type: ${issue.type} | Langue: ${translation.language} | ID: ${translation.id}
                        </div>
                        <div class="tc-issue-translation">
                            <div class="tc-issue-original">
                                <strong>Original:</strong>
                                <div class="tc-issue-text">${escapeHtml(translation.original_text)}</div>
                            </div>
                            <div class="tc-issue-translated">
                                <strong>Traduction:</strong>
                                <div class="tc-issue-text">${escapeHtml(translation.translated_text || '')}</div>
                            </div>
                        </div>
                        <div class="tc-issue-actions">
                            <button class="button button-primary button-small tc-edit-issue" data-id="${translation.id}">
                                <i class="material-icons">edit</i> Éditer
                            </button>
                            <button class="button button-secondary button-small tc-ignore-issue" data-id="${translation.id}">
                                <i class="material-icons">visibility_off</i> Ignorer
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $list.html(html);
        
        // Événements pour les actions
        $('.tc-edit-issue').on('click', function() {
            const id = $(this).data('id');
            // Ouvrir le modal d'édition (réutiliser la fonction existante)
            editTranslation(id);
        });
        
        $('.tc-ignore-issue').on('click', function() {
            $(this).closest('.tc-issue-item').fadeOut();
        });
    }
    
    function filterIssues() {
        const severity = $('#tc-filter-severity').val();
        const type = $('#tc-filter-type').val();
        const language = $('#tc-filter-language').val();
        
        $('.tc-issue-item').each(function() {
            const $item = $(this);
            let show = true;
            
            if (severity && $item.data('severity') !== severity) {
                show = false;
            }
            
            if (type && $item.data('type') !== type) {
                show = false;
            }
            
            if (language && $item.data('language') !== language) {
                show = false;
            }
            
            $item.toggle(show);
        });
    }
    
    function getSeverityIcon(severity) {
        const icons = {
            error: 'error',
            warning: 'warning',
            info: 'info'
        };
        return icons[severity] || 'help';
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function autoFixIssues() {
        if (!confirm('Voulez-vous vraiment appliquer les corrections automatiques ? Cette action ne peut pas être annulée.')) {
            return;
        }
        
        // Implémenter la correction automatique
        alert('Fonction de correction automatique en développement');
    }
    
    function exportReport() {
        // Implémenter l'export du rapport
        alert('Fonction d\'export en développement');
    }
});
</script>