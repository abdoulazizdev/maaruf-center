<?php
/**
 * Page de scan du code pour détecter les chaînes traduisibles
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap tc-translations-scan">
    <h1 class="wp-heading-inline">
        <i class="material-icons">search</i>
        <?php _e('Scanner le Code', 'training-center'); ?>
    </h1>
    
    <div class="tc-scan-intro">
        <p><?php _e('Cette fonction analyse votre thème pour détecter automatiquement toutes les chaînes de texte traduisibles. Elle recherche les fonctions comme __(), _e(), __tc(), etc.', 'training-center'); ?></p>
    </div>

    <div class="tc-scan-options">
        <div class="tc-option-card">
            <h3>
                <i class="material-icons">auto_fix_high</i>
                <?php _e('Scan Automatique', 'training-center'); ?>
            </h3>
            <p><?php _e('Détecte automatiquement toutes les chaînes traduisibles dans le thème actuel.', 'training-center'); ?></p>
            <button id="tc-start-scan" class="button button-primary button-large">
                <i class="material-icons">play_arrow</i>
                <?php _e('Lancer le Scan', 'training-center'); ?>
            </button>
        </div>
        
        <div class="tc-option-card">
            <h3>
                <i class="material-icons">folder_open</i>
                <?php _e('Scan Personnalisé', 'training-center'); ?>
            </h3>
            <p><?php _e('Scannez des dossiers ou fichiers spécifiques selon vos besoins.', 'training-center'); ?></p>
            <button id="tc-custom-scan" class="button button-secondary button-large">
                <i class="material-icons">settings</i>
                <?php _e('Options Avancées', 'training-center'); ?>
            </button>
        </div>
    </div>

    <!-- Résultats du scan -->
    <div id="tc-scan-results" class="tc-scan-results" style="display: none;">
        <div class="tc-results-header">
            <h2><?php _e('Résultats du Scan', 'training-center'); ?></h2>
            <div class="tc-results-summary"></div>
        </div>
        
        <div class="tc-results-content">
            <div class="tc-results-stats">
                <div class="tc-stat-item">
                    <span class="tc-stat-number" id="tc-total-found">0</span>
                    <span class="tc-stat-label"><?php _e('Chaînes trouvées', 'training-center'); ?></span>
                </div>
                <div class="tc-stat-item">
                    <span class="tc-stat-number" id="tc-new-strings">0</span>
                    <span class="tc-stat-label"><?php _e('Nouvelles chaînes', 'training-center'); ?></span>
                </div>
                <div class="tc-stat-item">
                    <span class="tc-stat-number" id="tc-files-scanned">0</span>
                    <span class="tc-stat-label"><?php _e('Fichiers scannés', 'training-center'); ?></span>
                </div>
            </div>
            
            <div class="tc-results-actions">
                <button id="tc-import-found" class="button button-primary">
                    <i class="material-icons">add_circle</i>
                    <?php _e('Importer les Nouvelles Chaînes', 'training-center'); ?>
                </button>
                <a href="<?php echo admin_url('admin.php?page=tc-translations'); ?>" class="button button-secondary">
                    <i class="material-icons">list</i>
                    <?php _e('Voir Toutes les Traductions', 'training-center'); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Progress -->
    <div id="tc-scan-progress" class="tc-progress-container" style="display: none;">
        <div class="tc-progress-header">
            <h3><?php _e('Scan en cours...', 'training-center'); ?></h3>
            <div class="tc-progress-status"></div>
        </div>
        <div class="tc-progress-bar">
            <div class="tc-progress-fill" style="width: 0%"></div>
        </div>
        <div class="tc-progress-details">
            <span class="tc-current-file"></span>
        </div>
    </div>

    <!-- Options de scan personnalisé -->
    <div id="tc-custom-scan-options" class="tc-custom-options" style="display: none;">
        <h3><?php _e('Options de Scan Personnalisé', 'training-center'); ?></h3>
        
        <div class="tc-option-group">
            <label>
                <input type="checkbox" id="tc-scan-theme" checked>
                <?php _e('Scanner le thème actuel', 'training-center'); ?>
            </label>
        </div>
        
        <div class="tc-option-group">
            <label>
                <input type="checkbox" id="tc-scan-plugins">
                <?php _e('Scanner les plugins actifs', 'training-center'); ?>
            </label>
        </div>
        
        <div class="tc-option-group">
            <label for="tc-custom-path"><?php _e('Dossier personnalisé :', 'training-center'); ?></label>
            <input type="text" id="tc-custom-path" placeholder="/path/to/custom/directory">
        </div>
        
        <div class="tc-option-group">
            <label><?php _e('Fonctions à rechercher :', 'training-center'); ?></label>
            <div class="tc-function-list">
                <label><input type="checkbox" value="__" checked> __()</label>
                <label><input type="checkbox" value="_e" checked> _e()</label>
                <label><input type="checkbox" value="__tc" checked> __tc()</label>
                <label><input type="checkbox" value="esc_html__" checked> esc_html__()</label>
                <label><input type="checkbox" value="esc_attr__"> esc_attr__()</label>
                <label><input type="checkbox" value="_n"> _n()</label>
            </div>
        </div>
        
        <div class="tc-custom-actions">
            <button id="tc-start-custom-scan" class="button button-primary">
                <i class="material-icons">search</i>
                <?php _e('Lancer le Scan Personnalisé', 'training-center'); ?>
            </button>
            <button id="tc-cancel-custom" class="button">
                <?php _e('Annuler', 'training-center'); ?>
            </button>
        </div>
    </div>

    <!-- Historique des scans -->
    <div class="tc-scan-history">
        <h3><?php _e('Historique des Scans', 'training-center'); ?></h3>
        <div class="tc-history-list">
            <!-- Sera rempli via JavaScript -->
        </div>
    </div>
</div>

<style>
.tc-scan-intro {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.tc-scan-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 30px 0;
}

.tc-option-card {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.tc-option-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.tc-option-card h3 {
    color: #1976d2;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.tc-option-card .material-icons {
    font-size: 28px;
}

.tc-option-card p {
    color: #666;
    margin-bottom: 20px;
    line-height: 1.6;
}

.tc-progress-container {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.tc-progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.tc-progress-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 10px;
}

.tc-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #1976d2, #42a5f5);
    transition: width 0.3s ease;
}

.tc-progress-details {
    font-size: 12px;
    color: #666;
}

.tc-scan-results {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    margin: 20px 0;
    overflow: hidden;
}

.tc-results-header {
    background: #f8f9fa;
    padding: 20px;
    border-bottom: 1px solid #e1e5e9;
}

.tc-results-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 30px;
}

.tc-stat-item {
    text-align: center;
}

.tc-stat-number {
    display: block;
    font-size: 32px;
    font-weight: bold;
    color: #1976d2;
}

.tc-stat-label {
    display: block;
    color: #666;
    margin-top: 5px;
}

.tc-results-actions {
    padding: 20px;
    text-align: center;
    border-top: 1px solid #e1e5e9;
}

.tc-custom-options {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.tc-option-group {
    margin-bottom: 20px;
}

.tc-option-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

.tc-function-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-top: 10px;
}

.tc-function-list label {
    font-weight: normal;
    display: flex;
    align-items: center;
    gap: 5px;
}

.tc-scan-history {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #e1e5e9;
}

@media (max-width: 768px) {
    .tc-scan-options {
        grid-template-columns: 1fr;
    }
    
    .tc-results-stats {
        grid-template-columns: 1fr;
    }
    
    .tc-function-list {
        grid-template-columns: 1fr;
    }
}
</style>