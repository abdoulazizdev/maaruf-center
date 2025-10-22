<?php
/**
 * Page d'import/export des traductions
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap tc-translations-import-export">
    <h1 class="wp-heading-inline">
        <i class="material-icons">import_export</i>
        <?php _e('Import/Export des Traductions', 'training-center'); ?>
    </h1>

    <div class="tc-import-export-grid">
        
        <!-- Section Export -->
        <div class="tc-section tc-export-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">file_download</i>
                    <?php _e('Exporter les Traductions', 'training-center'); ?>
                </h2>
                <p><?php _e('Téléchargez vos traductions dans différents formats pour sauvegarde ou partage.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-export-form">
                <div class="tc-form-row">
                    <div class="tc-form-group">
                        <label for="export-language"><?php _e('Langue à exporter', 'training-center'); ?></label>
                        <select id="export-language" class="tc-select">
                            <option value=""><?php _e('Toutes les langues', 'training-center'); ?></option>
                            <option value="fr">Français</option>
                            <option value="ar">???????</option>
                        </select>
                    </div>
                    
                    <div class="tc-form-group">
                        <label for="export-format"><?php _e('Format d\'export', 'training-center'); ?></label>
                        <select id="export-format" class="tc-select">
                            <option value="json">JSON</option>
                            <option value="csv">CSV</option>
                            <option value="po">PO (GetText)</option>
                            <option value="xml">XML</option>
                        </select>
                    </div>
                </div>
                
                <div class="tc-form-row">
                    <div class="tc-form-group">
                        <label for="export-status"><?php _e('Statut des traductions', 'training-center'); ?></label>
                        <select id="export-status" class="tc-select">
                            <option value=""><?php _e('Tous les statuts', 'training-center'); ?></option>
                            <option value="translated"><?php _e('Traduites uniquement', 'training-center'); ?></option>
                            <option value="new"><?php _e('Nouvelles uniquement', 'training-center'); ?></option>
                            <option value="approved"><?php _e('Approuvées uniquement', 'training-center'); ?></option>
                        </select>
                    </div>
                    
                    <div class="tc-form-group">
                        <label><?php _e('Options d\'export', 'training-center'); ?></label>
                        <div class="tc-checkbox-group">
                            <label>
                                <input type="checkbox" id="export-include-meta" checked>
                                <?php _e('Inclure les métadonnées', 'training-center'); ?>
                            </label>
                            <label>
                                <input type="checkbox" id="export-include-context">
                                <?php _e('Inclure le contexte', 'training-center'); ?>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="tc-export-actions">
                    <button id="tc-export-btn" class="button button-primary button-large">
                        <i class="material-icons">download</i>
                        <?php _e('Télécharger', 'training-center'); ?>
                    </button>
                    <button id="tc-preview-export" class="button button-secondary">
                        <i class="material-icons">visibility</i>
                        <?php _e('Aperçu', 'training-center'); ?>
                    </button>
                </div>
            </div>
        </div>

        <!-- Section Import -->
        <div class="tc-section tc-import-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">file_upload</i>
                    <?php _e('Importer les Traductions', 'training-center'); ?>
                </h2>
                <p><?php _e('Importez des traductions depuis un fichier externe. Formats supportés : JSON, CSV, PO, XML.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-import-form">
                <div class="tc-upload-area" id="tc-upload-area">
                    <div class="tc-upload-content">
                        <i class="material-icons tc-upload-icon">cloud_upload</i>
                        <h3><?php _e('Glissez votre fichier ici', 'training-center'); ?></h3>
                        <p><?php _e('ou cliquez pour sélectionner un fichier', 'training-center'); ?></p>
                        <input type="file" id="tc-import-file" accept=".json,.csv,.po,.xml" style="display: none;">
                    </div>
                </div>
                
                <div class="tc-import-options" id="tc-import-options" style="display: none;">
                    <div class="tc-form-row">
                        <div class="tc-form-group">
                            <label for="import-language"><?php _e('Langue cible', 'training-center'); ?></label>
                            <select id="import-language" class="tc-select">
                                <option value="fr">Français</option>
                                <option value="ar">???????</option>
                            </select>
                        </div>
                        
                        <div class="tc-form-group">
                            <label for="import-mode"><?php _e('Mode d\'import', 'training-center'); ?></label>
                            <select id="import-mode" class="tc-select">
                                <option value="merge"><?php _e('Fusionner (conserver existant)', 'training-center'); ?></option>
                                <option value="overwrite"><?php _e('Écraser (remplacer existant)', 'training-center'); ?></option>
                                <option value="new-only"><?php _e('Nouvelles chaînes uniquement', 'training-center'); ?></option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="tc-checkbox-group">
                        <label>
                            <input type="checkbox" id="import-validate" checked>
                            <?php _e('Valider les traductions avant import', 'training-center'); ?>
                        </label>
                        <label>
                            <input type="checkbox" id="import-backup" checked>
                            <?php _e('Créer une sauvegarde avant import', 'training-center'); ?>
                        </label>
                    </div>
                </div>
                
                <div class="tc-import-preview" id="tc-import-preview" style="display: none;">
                    <h3><?php _e('Aperçu du fichier', 'training-center'); ?></h3>
                    <div class="tc-preview-stats"></div>
                    <div class="tc-preview-table"></div>
                </div>
                
                <div class="tc-import-actions" id="tc-import-actions" style="display: none;">
                    <button id="tc-import-btn" class="button button-primary button-large">
                        <i class="material-icons">upload</i>
                        <?php _e('Importer', 'training-center'); ?>
                    </button>
                    <button id="tc-cancel-import" class="button">
                        <?php _e('Annuler', 'training-center'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Templates -->
    <div class="tc-section tc-templates-section">
        <div class="tc-section-header">
            <h2>
                <i class="material-icons">description</i>
                <?php _e('Modèles et Outils', 'training-center'); ?>
            </h2>
        </div>
        
        <div class="tc-tools-grid">
            <div class="tc-tool-card">
                <h3><?php _e('Modèle CSV', 'training-center'); ?></h3>
                <p><?php _e('Téléchargez un modèle CSV pour créer vos propres traductions.', 'training-center'); ?></p>
                <button class="button button-secondary" id="tc-download-csv-template">
                    <i class="material-icons">get_app</i>
                    <?php _e('Télécharger', 'training-center'); ?>
                </button>
            </div>
            
            <div class="tc-tool-card">
                <h3><?php _e('Modèle JSON', 'training-center'); ?></h3>
                <p><?php _e('Structure JSON pour les développeurs et intégrations automatiques.', 'training-center'); ?></p>
                <button class="button button-secondary" id="tc-download-json-template">
                    <i class="material-icons">get_app</i>
                    <?php _e('Télécharger', 'training-center'); ?>
                </button>
            </div>
            
            <div class="tc-tool-card">
                <h3><?php _e('Sauvegarde Complète', 'training-center'); ?></h3>
                <p><?php _e('Exportez toutes vos traductions pour une sauvegarde complète.', 'training-center'); ?></p>
                <button class="button button-primary" id="tc-full-backup">
                    <i class="material-icons">backup</i>
                    <?php _e('Créer Sauvegarde', 'training-center'); ?>
                </button>
            </div>
            
            <div class="tc-tool-card">
                <h3><?php _e('Validation', 'training-center'); ?></h3>
                <p><?php _e('Vérifiez la cohérence et la qualité de vos traductions.', 'training-center'); ?></p>
                <button class="button button-secondary" id="tc-validate-translations">
                    <i class="material-icons">check_circle</i>
                    <?php _e('Valider', 'training-center'); ?>
                </button>
            </div>
        </div>
    </div>

    <!-- Section Historique -->
    <div class="tc-section tc-history-section">
        <div class="tc-section-header">
            <h2>
                <i class="material-icons">history</i>
                <?php _e('Historique des Imports/Exports', 'training-center'); ?>
            </h2>
        </div>
        
        <div class="tc-history-table">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Date', 'training-center'); ?></th>
                        <th><?php _e('Action', 'training-center'); ?></th>
                        <th><?php _e('Fichier', 'training-center'); ?></th>
                        <th><?php _e('Langue', 'training-center'); ?></th>
                        <th><?php _e('Éléments', 'training-center'); ?></th>
                        <th><?php _e('Statut', 'training-center'); ?></th>
                        <th><?php _e('Actions', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody id="tc-history-tbody">
                    <!-- Sera rempli via JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div id="tc-progress-modal" class="tc-modal" style="display: none;">
    <div class="tc-modal-content">
        <div class="tc-modal-header">
            <h2 id="tc-progress-title"><?php _e('Traitement en cours...', 'training-center'); ?></h2>
        </div>
        <div class="tc-modal-body">
            <div class="tc-progress-container">
                <div class="tc-progress-bar">
                    <div class="tc-progress-fill" id="tc-progress-fill" style="width: 0%"></div>
                </div>
                <div class="tc-progress-text" id="tc-progress-text">0%</div>
            </div>
            <div class="tc-progress-details" id="tc-progress-details"></div>
        </div>
    </div>
</div>

<style>
.tc-import-export-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-top: 20px;
}

.tc-section {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 12px;
    overflow: hidden;
}

.tc-section-header {
    background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
    color: white;
    padding: 30px;
}

.tc-section-header h2 {
    color: white;
    margin: 0 0 10px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.tc-section-header p {
    margin: 0;
    opacity: 0.9;
}

.tc-export-form,
.tc-import-form {
    padding: 30px;
}

.tc-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.tc-form-group {
    margin-bottom: 20px;
}

.tc-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.tc-select {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.tc-select:focus {
    border-color: #1976d2;
    outline: none;
}

.tc-checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.tc-checkbox-group label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: normal;
}

.tc-upload-area {
    border: 3px dashed #e1e5e9;
    border-radius: 12px;
    padding: 40px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 20px;
}

.tc-upload-area:hover,
.tc-upload-area.dragover {
    border-color: #1976d2;
    background: #f8f9ff;
}

.tc-upload-icon {
    font-size: 48px;
    color: #1976d2;
    margin-bottom: 15px;
}

.tc-upload-content h3 {
    margin: 0 0 10px 0;
    color: #333;
}

.tc-upload-content p {
    margin: 0;
    color: #666;
}

.tc-templates-section {
    grid-column: span 2;
    margin-top: 30px;
}

.tc-tools-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding: 30px;
}

.tc-tool-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.tc-tool-card h3 {
    margin: 0 0 10px 0;
    color: #333;
}

.tc-tool-card p {
    margin: 0 0 15px 0;
    color: #666;
    font-size: 14px;
    line-height: 1.4;
}

.tc-history-section {
    grid-column: span 2;
    margin-top: 30px;
}

.tc-history-table {
    padding: 30px;
}

.tc-import-preview {
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
    background: #f8f9fa;
}

.tc-preview-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}

.tc-preview-stat {
    text-align: center;
    padding: 15px;
    background: white;
    border-radius: 8px;
}

.tc-preview-stat .number {
    display: block;
    font-size: 24px;
    font-weight: bold;
    color: #1976d2;
}

.tc-preview-stat .label {
    display: block;
    color: #666;
    font-size: 12px;
    margin-top: 5px;
}

@media (max-width: 1024px) {
    .tc-import-export-grid {
        grid-template-columns: 1fr;
    }
    
    .tc-templates-section,
    .tc-history-section {
        grid-column: span 1;
    }
    
    .tc-tools-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .tc-form-row {
        grid-template-columns: 1fr;
    }
    
    .tc-tools-grid {
        grid-template-columns: 1fr;
    }
}
</style>