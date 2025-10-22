<?php
/**
 * Page des paramètres du système de traduction
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

// Récupérer les paramètres actuels
$settings = get_option('tc_translation_settings', array(
    'auto_scan' => 0,
    'scan_frequency' => 'weekly',
    'default_language' => 'fr',
    'enabled_languages' => array('fr', 'ar'),
    'auto_approve' => 0,
    'email_notifications' => 0,
    'notification_email' => get_option('admin_email'),
    'backup_enabled' => 1,
    'backup_frequency' => 'daily',
    'max_backups' => 30,
    'cache_enabled' => 1,
    'debug_mode' => 0
));
?>

<div class="wrap tc-translations-settings">
    <h1 class="wp-heading-inline">
        <i class="material-icons">settings</i>
        <?php _e('Paramètres des Traductions', 'training-center'); ?>
    </h1>
    
    <div class="tc-settings-intro">
        <p><?php _e('Configurez le comportement du système de traduction selon vos besoins.', 'training-center'); ?></p>
    </div>

    <form id="tc-settings-form" class="tc-settings-form">
        <?php wp_nonce_field('tc_translations_nonce', 'nonce'); ?>
        
        <!-- Section Général -->
        <div class="tc-settings-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">tune</i>
                    <?php _e('Paramètres Généraux', 'training-center'); ?>
                </h2>
                <p><?php _e('Configuration de base du système de traduction.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-settings-grid">
                <div class="tc-setting-group">
                    <label for="default_language"><?php _e('Langue par défaut', 'training-center'); ?></label>
                    <select id="default_language" name="default_language" class="tc-select">
                        <option value="fr" <?php selected($settings['default_language'], 'fr'); ?>>?? Français</option>
                        <option value="ar" <?php selected($settings['default_language'], 'ar'); ?>>?? ???????</option>
                    </select>
                    <p class="tc-setting-description"><?php _e('Langue utilisée par défaut pour les nouvelles traductions.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label><?php _e('Langues activées', 'training-center'); ?></label>
                    <div class="tc-checkbox-group">
                        <label class="tc-checkbox-item">
                            <input type="checkbox" name="enabled_languages[]" value="fr" <?php checked(in_array('fr', $settings['enabled_languages'])); ?>>
                            <span class="tc-checkbox-label">?? Français</span>
                        </label>
                        <label class="tc-checkbox-item">
                            <input type="checkbox" name="enabled_languages[]" value="ar" <?php checked(in_array('ar', $settings['enabled_languages'])); ?>>
                            <span class="tc-checkbox-label">?? ???????</span>
                        </label>
                    </div>
                    <p class="tc-setting-description"><?php _e('Langues disponibles dans le système.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label class="tc-toggle-label">
                        <input type="checkbox" name="auto_approve" value="1" <?php checked($settings['auto_approve']); ?>>
                        <span class="tc-toggle-slider"></span>
                        <?php _e('Approbation automatique', 'training-center'); ?>
                    </label>
                    <p class="tc-setting-description"><?php _e('Approuver automatiquement les traductions importées.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label class="tc-toggle-label">
                        <input type="checkbox" name="debug_mode" value="1" <?php checked($settings['debug_mode']); ?>>
                        <span class="tc-toggle-slider"></span>
                        <?php _e('Mode débogage', 'training-center'); ?>
                    </label>
                    <p class="tc-setting-description"><?php _e('Activer les logs détaillés pour le débogage.', 'training-center'); ?></p>
                </div>
            </div>
        </div>

        <!-- Section Scanner -->
        <div class="tc-settings-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">search</i>
                    <?php _e('Scanner de Code', 'training-center'); ?>
                </h2>
                <p><?php _e('Configuration du scanner automatique de chaînes traduisibles.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-settings-grid">
                <div class="tc-setting-group">
                    <label class="tc-toggle-label">
                        <input type="checkbox" name="auto_scan" value="1" <?php checked($settings['auto_scan']); ?>>
                        <span class="tc-toggle-slider"></span>
                        <?php _e('Scanner automatique', 'training-center'); ?>
                    </label>
                    <p class="tc-setting-description"><?php _e('Scanner automatiquement le code pour détecter de nouvelles chaînes.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label for="scan_frequency"><?php _e('Fréquence du scanner', 'training-center'); ?></label>
                    <select id="scan_frequency" name="scan_frequency" class="tc-select">
                        <option value="hourly" <?php selected($settings['scan_frequency'], 'hourly'); ?>><?php _e('Toutes les heures', 'training-center'); ?></option>
                        <option value="daily" <?php selected($settings['scan_frequency'], 'daily'); ?>><?php _e('Quotidien', 'training-center'); ?></option>
                        <option value="weekly" <?php selected($settings['scan_frequency'], 'weekly'); ?>><?php _e('Hebdomadaire', 'training-center'); ?></option>
                        <option value="monthly" <?php selected($settings['scan_frequency'], 'monthly'); ?>><?php _e('Mensuel', 'training-center'); ?></option>
                    </select>
                    <p class="tc-setting-description"><?php _e('À quelle fréquence scanner le code.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group tc-setting-full">
                    <label for="scan_paths"><?php _e('Dossiers à scanner', 'training-center'); ?></label>
                    <textarea id="scan_paths" name="scan_paths" rows="4" class="tc-textarea" placeholder="/themes/mon-theme/&#10;/plugins/mon-plugin/"><?php echo esc_textarea(implode("\n", $settings['scan_paths'] ?? array())); ?></textarea>
                    <p class="tc-setting-description"><?php _e('Un chemin par ligne. Laissez vide pour scanner le thème actuel.', 'training-center'); ?></p>
                </div>
            </div>
        </div>

        <!-- Section Notifications -->
        <div class="tc-settings-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">notifications</i>
                    <?php _e('Notifications', 'training-center'); ?>
                </h2>
                <p><?php _e('Configuration des notifications par email.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-settings-grid">
                <div class="tc-setting-group">
                    <label class="tc-toggle-label">
                        <input type="checkbox" name="email_notifications" value="1" <?php checked($settings['email_notifications']); ?>>
                        <span class="tc-toggle-slider"></span>
                        <?php _e('Notifications par email', 'training-center'); ?>
                    </label>
                    <p class="tc-setting-description"><?php _e('Recevoir des notifications pour les nouvelles traductions.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label for="notification_email"><?php _e('Email de notification', 'training-center'); ?></label>
                    <input type="email" id="notification_email" name="notification_email" value="<?php echo esc_attr($settings['notification_email']); ?>" class="tc-input">
                    <p class="tc-setting-description"><?php _e('Adresse email pour recevoir les notifications.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group tc-setting-full">
                    <label><?php _e('Types de notifications', 'training-center'); ?></label>
                    <div class="tc-checkbox-group">
                        <label class="tc-checkbox-item">
                            <input type="checkbox" name="notify_new_strings" value="1" <?php checked($settings['notify_new_strings'] ?? 0); ?>>
                            <span class="tc-checkbox-label"><?php _e('Nouvelles chaînes détectées', 'training-center'); ?></span>
                        </label>
                        <label class="tc-checkbox-item">
                            <input type="checkbox" name="notify_translations_needed" value="1" <?php checked($settings['notify_translations_needed'] ?? 0); ?>>
                            <span class="tc-checkbox-label"><?php _e('Traductions en attente', 'training-center'); ?></span>
                        </label>
                        <label class="tc-checkbox-item">
                            <input type="checkbox" name="notify_validation_issues" value="1" <?php checked($settings['notify_validation_issues'] ?? 0); ?>>
                            <span class="tc-checkbox-label"><?php _e('Problèmes de validation', 'training-center'); ?></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Sauvegarde -->
        <div class="tc-settings-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">backup</i>
                    <?php _e('Sauvegarde', 'training-center'); ?>
                </h2>
                <p><?php _e('Configuration des sauvegardes automatiques.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-settings-grid">
                <div class="tc-setting-group">
                    <label class="tc-toggle-label">
                        <input type="checkbox" name="backup_enabled" value="1" <?php checked($settings['backup_enabled']); ?>>
                        <span class="tc-toggle-slider"></span>
                        <?php _e('Sauvegardes automatiques', 'training-center'); ?>
                    </label>
                    <p class="tc-setting-description"><?php _e('Créer automatiquement des sauvegardes des traductions.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label for="backup_frequency"><?php _e('Fréquence des sauvegardes', 'training-center'); ?></label>
                    <select id="backup_frequency" name="backup_frequency" class="tc-select">
                        <option value="daily" <?php selected($settings['backup_frequency'], 'daily'); ?>><?php _e('Quotidien', 'training-center'); ?></option>
                        <option value="weekly" <?php selected($settings['backup_frequency'], 'weekly'); ?>><?php _e('Hebdomadaire', 'training-center'); ?></option>
                        <option value="monthly" <?php selected($settings['backup_frequency'], 'monthly'); ?>><?php _e('Mensuel', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="tc-setting-group">
                    <label for="max_backups"><?php _e('Nombre max de sauvegardes', 'training-center'); ?></label>
                    <input type="number" id="max_backups" name="max_backups" value="<?php echo esc_attr($settings['max_backups']); ?>" min="1" max="100" class="tc-input">
                    <p class="tc-setting-description"><?php _e('Nombre maximum de sauvegardes à conserver.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group tc-setting-full">
                    <div class="tc-backup-actions">
                        <button type="button" id="tc-create-backup" class="button button-secondary">
                            <i class="material-icons">backup</i>
                            <?php _e('Créer une sauvegarde maintenant', 'training-center'); ?>
                        </button>
                        <button type="button" id="tc-restore-backup" class="button button-secondary">
                            <i class="material-icons">restore</i>
                            <?php _e('Restaurer une sauvegarde', 'training-center'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Performance -->
        <div class="tc-settings-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">speed</i>
                    <?php _e('Performance', 'training-center'); ?>
                </h2>
                <p><?php _e('Optimisations pour améliorer les performances.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-settings-grid">
                <div class="tc-setting-group">
                    <label class="tc-toggle-label">
                        <input type="checkbox" name="cache_enabled" value="1" <?php checked($settings['cache_enabled']); ?>>
                        <span class="tc-toggle-slider"></span>
                        <?php _e('Cache des traductions', 'training-center'); ?>
                    </label>
                    <p class="tc-setting-description"><?php _e('Mettre en cache les traductions pour améliorer les performances.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label for="cache_duration"><?php _e('Durée du cache', 'training-center'); ?></label>
                    <select id="cache_duration" name="cache_duration" class="tc-select">
                        <option value="3600" <?php selected($settings['cache_duration'] ?? 3600, 3600); ?>><?php _e('1 heure', 'training-center'); ?></option>
                        <option value="21600" <?php selected($settings['cache_duration'] ?? 3600, 21600); ?>><?php _e('6 heures', 'training-center'); ?></option>
                        <option value="86400" <?php selected($settings['cache_duration'] ?? 3600, 86400); ?>><?php _e('24 heures', 'training-center'); ?></option>
                        <option value="604800" <?php selected($settings['cache_duration'] ?? 3600, 604800); ?>><?php _e('1 semaine', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="tc-setting-group">
                    <label for="batch_size"><?php _e('Taille des lots', 'training-center'); ?></label>
                    <input type="number" id="batch_size" name="batch_size" value="<?php echo esc_attr($settings['batch_size'] ?? 100); ?>" min="10" max="1000" class="tc-input">
                    <p class="tc-setting-description"><?php _e('Nombre d\'éléments traités par lot lors des opérations en masse.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group tc-setting-full">
                    <div class="tc-cache-actions">
                        <button type="button" id="tc-clear-cache" class="button button-secondary">
                            <i class="material-icons">clear_all</i>
                            <?php _e('Vider le cache', 'training-center'); ?>
                        </button>
                        <button type="button" id="tc-optimize-db" class="button button-secondary">
                            <i class="material-icons">tune</i>
                            <?php _e('Optimiser la base de données', 'training-center'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Avancé -->
        <div class="tc-settings-section">
            <div class="tc-section-header">
                <h2>
                    <i class="material-icons">code</i>
                    <?php _e('Paramètres Avancés', 'training-center'); ?>
                </h2>
                <p><?php _e('Configuration avancée pour les développeurs.', 'training-center'); ?></p>
            </div>
            
            <div class="tc-settings-grid">
                <div class="tc-setting-group tc-setting-full">
                    <label for="custom_functions"><?php _e('Fonctions de traduction personnalisées', 'training-center'); ?></label>
                    <textarea id="custom_functions" name="custom_functions" rows="4" class="tc-textarea" placeholder="__custom&#10;_e_custom&#10;translate_custom"><?php echo esc_textarea(implode("\n", $settings['custom_functions'] ?? array())); ?></textarea>
                    <p class="tc-setting-description"><?php _e('Fonctions personnalisées à rechercher lors du scan (une par ligne).', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group tc-setting-full">
                    <label for="excluded_paths"><?php _e('Chemins exclus du scan', 'training-center'); ?></label>
                    <textarea id="excluded_paths" name="excluded_paths" rows="4" class="tc-textarea" placeholder="/vendor/&#10;/node_modules/&#10;*.min.js"><?php echo esc_textarea(implode("\n", $settings['excluded_paths'] ?? array())); ?></textarea>
                    <p class="tc-setting-description"><?php _e('Chemins et patterns à exclure du scan (un par ligne).', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label for="api_key"><?php _e('Clé API de traduction', 'training-center'); ?></label>
                    <input type="password" id="api_key" name="api_key" value="<?php echo esc_attr($settings['api_key'] ?? ''); ?>" class="tc-input">
                    <p class="tc-setting-description"><?php _e('Clé API pour les services de traduction automatique.', 'training-center'); ?></p>
                </div>
                
                <div class="tc-setting-group">
                    <label for="translation_service"><?php _e('Service de traduction', 'training-center'); ?></label>
                    <select id="translation_service" name="translation_service" class="tc-select">
                        <option value=""><?php _e('Aucun', 'training-center'); ?></option>
                        <option value="google" <?php selected($settings['translation_service'] ?? '', 'google'); ?>><?php _e('Google Translate', 'training-center'); ?></option>
                        <option value="deepl" <?php selected($settings['translation_service'] ?? '', 'deepl'); ?>><?php _e('DeepL', 'training-center'); ?></option>
                        <option value="azure" <?php selected($settings['translation_service'] ?? '', 'azure'); ?>><?php _e('Azure Translator', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="tc-settings-actions">
            <button type="submit" class="button button-primary button-large">
                <i class="material-icons">save</i>
                <?php _e('Sauvegarder les Paramètres', 'training-center'); ?>
            </button>
            
            <button type="button" id="tc-reset-settings" class="button button-secondary">
                <i class="material-icons">restore</i>
                <?php _e('Réinitialiser', 'training-center'); ?>
            </button>
            
            <button type="button" id="tc-export-settings" class="button button-secondary">
                <i class="material-icons">file_download</i>
                <?php _e('Exporter la Configuration', 'training-center'); ?>
            </button>
            
            <button type="button" id="tc-import-settings" class="button button-secondary">
                <i class="material-icons">file_upload</i>
                <?php _e('Importer la Configuration', 'training-center'); ?>
            </button>
        </div>
    </form>

    <!-- Informations système -->
    <div class="tc-system-info">
        <h3><?php _e('Informations Système', 'training-center'); ?></h3>
        
        <div class="tc-info-grid">
            <div class="tc-info-item">
                <strong><?php _e('Version du système', 'training-center'); ?>:</strong>
                <span>2.1.0</span>
            </div>
            <div class="tc-info-item">
                <strong><?php _e('Base de données', 'training-center'); ?>:</strong>
                <span><?php echo $GLOBALS['wpdb']->db_version(); ?></span>
            </div>
            <div class="tc-info-item">
                <strong><?php _e('PHP', 'training-center'); ?>:</strong>
                <span><?php echo PHP_VERSION; ?></span>
            </div>
            <div class="tc-info-item">
                <strong><?php _e('WordPress', 'training-center'); ?>:</strong>
                <span><?php echo get_bloginfo('version'); ?></span>
            </div>
            <div class="tc-info-item">
                <strong><?php _e('Nombre de traductions', 'training-center'); ?>:</strong>
                <span><?php 
                global $wpdb;
                $table_name = $wpdb->prefix . 'tc_translations';
                $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
                echo number_format($count);
                ?></span>
            </div>
            <div class="tc-info-item">
                <strong><?php _e('Taille de la base', 'training-center'); ?>:</strong>
                <span><?php 
                $size = $wpdb->get_var("SELECT ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'DB Size in MB' FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '$table_name'");
                echo $size ? $size . ' MB' : 'N/A';
                ?></span>
            </div>
        </div>
    </div>
</div>

<style>
.tc-settings-intro {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.tc-settings-section {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 12px;
    margin-bottom: 30px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
    font-size: 20px;
}

.tc-section-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.tc-settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    padding: 30px;
}

.tc-setting-group {
    display: flex;
    flex-direction: column;
}

.tc-setting-group.tc-setting-full {
    grid-column: 1 / -1;
}

.tc-setting-group label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    display: block;
}

.tc-input,
.tc-select,
.tc-textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
    font-family: inherit;
}

.tc-input:focus,
.tc-select:focus,
.tc-textarea:focus {
    border-color: #1976d2;
    outline: none;
    box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
}

.tc-textarea {
    resize: vertical;
    min-height: 100px;
}

.tc-setting-description {
    margin-top: 8px;
    font-size: 13px;
    color: #666;
    font-style: italic;
}

/* Toggle Switch */
.tc-toggle-label {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    font-weight: 600;
    color: #333;
}

.tc-toggle-label input[type="checkbox"] {
    display: none;
}

.tc-toggle-slider {
    position: relative;
    width: 50px;
    height: 24px;
    background: #ccc;
    border-radius: 24px;
    transition: background 0.3s ease;
}

.tc-toggle-slider::before {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    transition: transform 0.3s ease;
}

.tc-toggle-label input[type="checkbox"]:checked + .tc-toggle-slider {
    background: #1976d2;
}

.tc-toggle-label input[type="checkbox"]:checked + .tc-toggle-slider::before {
    transform: translateX(26px);
}

/* Checkbox Group */
.tc-checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.tc-checkbox-item {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 8px;
    border-radius: 6px;
    transition: background 0.3s ease;
}

.tc-checkbox-item:hover {
    background: #f8f9fa;
}

.tc-checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin: 0;
}

.tc-checkbox-label {
    font-weight: normal;
    margin: 0;
}

/* Actions */
.tc-settings-actions {
    display: flex;
    gap: 15px;
    padding: 30px;
    background: #f8f9fa;
    border-top: 1px solid #e1e5e9;
    flex-wrap: wrap;
}

.tc-backup-actions,
.tc-cache-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

/* System Info */
.tc-system-info {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    padding: 30px;
    margin-top: 30px;
}

.tc-system-info h3 {
    margin: 0 0 20px 0;
    color: #333;
}

.tc-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.tc-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 6px;
}

.tc-info-item strong {
    color: #333;
}

.tc-info-item span {
    color: #666;
    font-family: monospace;
}

/* Responsive */
@media (max-width: 768px) {
    .tc-settings-grid {
        grid-template-columns: 1fr;
        padding: 20px;
    }
    
    .tc-settings-actions {
        flex-direction: column;
    }
    
    .tc-backup-actions,
    .tc-cache-actions {
        flex-direction: column;
    }
    
    .tc-info-grid {
        grid-template-columns: 1fr;
    }
    
    .tc-info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}

/* Loading states */
.tc-loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 100000;
}

.tc-loading-content {
    background: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.tc-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #1976d2;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 15px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
jQuery(document).ready(function($) {
    
    // Sauvegarder les paramètres
    $('#tc-settings-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'tc_save_settings');
        
        showLoading('Sauvegarde en cours...');
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Paramètres sauvegardés avec succès !');
                } else {
                    showToast('error', response.data || 'Erreur lors de la sauvegarde');
                }
            },
            error: function() {
                showToast('error', 'Erreur lors de la sauvegarde');
            },
            complete: function() {
                hideLoading();
            }
        });
    });
    
    // Réinitialiser les paramètres
    $('#tc-reset-settings').on('click', function() {
        if (confirm('Êtes-vous sûr de vouloir réinitialiser tous les paramètres ?')) {
            location.reload();
        }
    });
    
    // Créer une sauvegarde
    $('#tc-create-backup').on('click', function() {
        showLoading('Création de la sauvegarde...');
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_create_backup',
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Sauvegarde créée avec succès !');
                } else {
                    showToast('error', response.data || 'Erreur lors de la création');
                }
            },
            error: function() {
                showToast('error', 'Erreur lors de la création de la sauvegarde');
            },
            complete: function() {
                hideLoading();
            }
        });
    });
    
    // Vider le cache
    $('#tc-clear-cache').on('click', function() {
        showLoading('Vidage du cache...');
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_clear_cache',
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Cache vidé avec succès !');
                } else {
                    showToast('error', response.data || 'Erreur lors du vidage');
                }
            },
            error: function() {
                showToast('error', 'Erreur lors du vidage du cache');
            },
            complete: function() {
                hideLoading();
            }
        });
    });
    
    // Optimiser la base de données
    $('#tc-optimize-db').on('click', function() {
        if (confirm('Voulez-vous optimiser la base de données ? Cette opération peut prendre quelques minutes.')) {
            showLoading('Optimisation en cours...');
            
            $.ajax({
                url: tcTranslations.ajax_url,
                type: 'POST',
                data: {
                    action: 'tc_optimize_database',
                    nonce: tcTranslations.nonce
                },
                success: function(response) {
                    if (response.success) {
                        showToast('success', 'Base de données optimisée avec succès !');
                    } else {
                        showToast('error', response.data || 'Erreur lors de l\'optimisation');
                    }
                },
                error: function() {
                    showToast('error', 'Erreur lors de l\'optimisation');
                },
                complete: function() {
                    hideLoading();
                }
            });
        }
    });
    
    // Exporter la configuration
    $('#tc-export-settings').on('click', function() {
        const settings = {};
        
        // Collecter tous les paramètres
        $('#tc-settings-form').find('input, select, textarea').each(function() {
            const $field = $(this);
            const name = $field.attr('name');
            
            if (name) {
                if ($field.attr('type') === 'checkbox') {
                    if (name.includes('[]')) {
                        const baseName = name.replace('[]', '');
                        if (!settings[baseName]) settings[baseName] = [];
                        if ($field.is(':checked')) {
                            settings[baseName].push($field.val());
                        }
                    } else {
                        settings[name] = $field.is(':checked') ? 1 : 0;
                    }
                } else {
                    settings[name] = $field.val();
                }
            }
        });
        
        // Créer et télécharger le fichier
        const dataStr = JSON.stringify(settings, null, 2);
        const dataBlob = new Blob([dataStr], {type: 'application/json'});
        const url = URL.createObjectURL(dataBlob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'tc-translation-settings-' + new Date().toISOString().split('T')[0] + '.json';
        link.click();
        URL.revokeObjectURL(url);
        
        showToast('success', 'Configuration exportée !');
    });
    
    // Importer la configuration
    $('#tc-import-settings').on('click', function() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = '.json';
        
        input.onchange = function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const settings = JSON.parse(e.target.result);
                    
                    // Appliquer les paramètres au formulaire
                    Object.keys(settings).forEach(function(key) {
                        const value = settings[key];
                        const $field = $(`[name="${key}"], [name="${key}[]"]`);
                        
                        if ($field.length) {
                            if ($field.attr('type') === 'checkbox') {
                                if (Array.isArray(value)) {
                                    $field.each(function() {
                                        $(this).prop('checked', value.includes($(this).val()));
                                    });
                                } else {
                                    $field.prop('checked', value == 1);
                                }
                            } else {
                                $field.val(value);
                            }
                        }
                    });
                    
                    showToast('success', 'Configuration importée ! N\'oubliez pas de sauvegarder.');
                } catch (error) {
                    showToast('error', 'Fichier de configuration invalide');
                }
            };
            reader.readAsText(file);
        };
        
        input.click();
    });
    
    function showLoading(message) {
        const overlay = $(`
            <div class="tc-loading-overlay">
                <div class="tc-loading-content">
                    <div class="tc-spinner"></div>
                    <p>${message}</p>
                </div>
            </div>
        `);
        $('body').append(overlay);
    }
    
    function hideLoading() {
        $('.tc-loading-overlay').remove();
    }
    
    function showToast(type, message) {
        const iconMap = {
            success: 'check_circle',
            error: 'error',
            warning: 'warning',
            info: 'info'
        };
        
        const toast = $(`
            <div class="tc-toast ${type}" style="position: fixed; top: 32px; right: 20px; background: white; border: 1px solid #e1e5e9; border-radius: 8px; padding: 15px 20px; box-shadow: 0 4px 16px rgba(0,0,0,0.15); z-index: 100000; min-width: 300px; display: flex; align-items: center; gap: 10px; transform: translateX(100%); transition: transform 0.3s ease;">
                <i class="material-icons" style="color: ${type === 'success' ? '#4caf50' : type === 'error' ? '#f44336' : type === 'warning' ? '#ff9800' : '#2196f3'};">${iconMap[type]}</i>
                <span style="flex: 1;">${message}</span>
                <button class="tc-toast-close" style="background: none; border: none; cursor: pointer; padding: 4px; border-radius: 50%; transition: background 0.3s ease;">
                    <i class="material-icons" style="font-size: 18px; color: #666;">close</i>
                </button>
            </div>
        `);
        
        $('body').append(toast);
        
        setTimeout(() => toast.css('transform', 'translateX(0)'), 100);
        
        toast.find('.tc-toast-close').on('click', function() {
            toast.css('transform', 'translateX(100%)');
            setTimeout(() => toast.remove(), 300);
        });
        
        setTimeout(() => {
            toast.css('transform', 'translateX(100%)');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }
});
</script>