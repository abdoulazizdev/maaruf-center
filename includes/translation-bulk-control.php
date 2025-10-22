<?php
/**
 * Contrôle personnalisé pour la gestion en masse des traductions
 * 
 * @package TrainingCenter
 * @version 2.0.0
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Contrôle personnalisé pour la gestion en masse
 */
class Translation_Bulk_Control extends WP_Customize_Control {
    public $type = 'translation_bulk';
    
    public function render_content() {
        ?>
        <div class="translation-bulk-interface">
            <h3><?php echo esc_html($this->label); ?></h3>
            
            <div class="bulk-actions">
                <button type="button" class="button button-secondary" onclick="openTranslationManager()">
                    ? <?php _e('Gestionnaire Complet', 'training-center'); ?>
                </button>
                
                <button type="button" class="button button-secondary" onclick="autoTranslateMissing()">
                    ? <?php _e('Traduction Auto', 'training-center'); ?>
                </button>
                
                <button type="button" class="button button-secondary" onclick="exportTranslations()">
                    ? <?php _e('Exporter', 'training-center'); ?>
                </button>
                
                <button type="button" class="button button-secondary" onclick="importTranslations()">
                    ? <?php _e('Importer', 'training-center'); ?>
                </button>
            </div>
            
            <div class="translation-stats">
                <?php
                $translations = get_option('tc_translations', array());
                $fr_count = isset($translations['fr']) ? count($translations['fr']) : 0;
                $ar_count = isset($translations['ar']) ? count($translations['ar']) : 0;
                ?>
                
                <div class="stat-item">
                    <span class="stat-label">?? Français:</span>
                    <span class="stat-value"><?php echo $fr_count; ?> traductions</span>
                </div>
                
                <div class="stat-item">
                    <span class="stat-label">?? Arabe:</span>
                    <span class="stat-value"><?php echo $ar_count; ?> traductions</span>
                </div>
                
                <div class="stat-item">
                    <span class="stat-label">? Complétude:</span>
                    <span class="stat-value"><?php echo $fr_count > 0 ? round(($ar_count / $fr_count) * 100) : 0; ?>%</span>
                </div>
            </div>
        </div>
        
        <style>
        .translation-bulk-interface {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #dee2e6;
            border-radius: 12px;
            padding: 24px;
            margin: 16px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .translation-bulk-interface h3 {
            margin: 0 0 20px 0;
            color: #495057;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
        }
        
        .bulk-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .bulk-actions button {
            padding: 14px 18px;
            border: 2px solid #007cba;
            background: white;
            color: #007cba;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .bulk-actions button:hover {
            background: #007cba;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 124, 186, 0.3);
        }
        
        .translation-stats {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid #007cba;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .stat-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .stat-label {
            font-weight: 500;
            color: #495057;
        }
        
        .stat-value {
            color: #007cba;
            font-weight: 700;
            font-size: 14px;
        }
        
        @media (max-width: 600px) {
            .bulk-actions {
                grid-template-columns: 1fr;
            }
        }
        </style>
        
        <script>
        function openTranslationManager() {
            window.open('<?php echo admin_url('themes.php?page=tc-translations'); ?>', '_blank');
        }
        
        function autoTranslateMissing() {
            if (confirm('Voulez-vous lancer la traduction automatique des textes manquants ?')) {
                jQuery.post(ajaxurl, {
                    action: 'save_bulk_translations',
                    bulk_action: 'auto_translate',
                    nonce: '<?php echo wp_create_nonce('translation_admin_nonce'); ?>'
                }).done(function(response) {
                    if (response.success) {
                        alert('Traduction automatique terminée !');
                        location.reload();
                    } else {
                        alert('Erreur: ' + response.data);
                    }
                }).fail(function() {
                    alert('Erreur de connexion');
                });
            }
        }
        
        function exportTranslations() {
            window.location.href = ajaxurl + '?action=export_translations&nonce=' + '<?php echo wp_create_nonce('translation_admin_nonce'); ?>';
        }
        
        function importTranslations() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.json';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    const formData = new FormData();
                    formData.append('action', 'import_translations');
                    formData.append('translation_file', file);
                    formData.append('nonce', '<?php echo wp_create_nonce('translation_admin_nonce'); ?>');
                    
                    jQuery.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false
                    }).done(function(response) {
                        if (response.success) {
                            alert('Import réussi !');
                            location.reload();
                        } else {
                            alert('Erreur: ' + response.data);
                        }
                    }).fail(function() {
                        alert('Erreur de connexion');
                    });
                }
            };
            input.click();
        }
        </script>
        <?php
    }
}