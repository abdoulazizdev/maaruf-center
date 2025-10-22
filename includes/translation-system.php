<?php
/**
 * Système de Gestion des Traductions - Version Corrigée
 * Singleton pour éviter les duplications
 */

if (!defined('ABSPATH')) {
    exit;
}

class TrainingCenterTranslationSystem {
    
    public static $instance = null;
    public $table_name;
    public $history_table_name;
    public $version = '2.1.0';
    
    /**
     * Singleton - Une seule instance
     */
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructeur privé pour singleton
     */
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'tc_translations';
        $this->history_table_name = $wpdb->prefix . 'tc_translation_history';
        
        $this->init();
    }
    
    /**
     * Initialisation
     */
    public function init() {
        // Hooks d'activation/désactivation
        register_activation_hook(__FILE__, array($this, 'create_tables'));
        
        // Actions WordPress
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_tc_get_translation', array($this, 'ajax_get_translation'));
        add_action('wp_ajax_tc_save_translation', array($this, 'ajax_save_translation'));
        add_action('wp_ajax_tc_delete_translation', array($this, 'ajax_delete_translation'));
        add_action('wp_ajax_tc_bulk_action', array($this, 'ajax_bulk_action'));
        add_action('wp_ajax_tc_scan_code', array($this, 'ajax_scan_code'));
        add_action('wp_ajax_tc_export_translations', array($this, 'ajax_export_translations'));
        add_action('wp_ajax_tc_import_translations', array($this, 'ajax_import_translations'));
        add_action('wp_ajax_tc_validate_translations', array($this, 'ajax_validate_translations'));
        add_action('wp_ajax_tc_get_translation_history', array($this, 'ajax_get_translation_history'));
        add_action('wp_ajax_tc_save_settings', array($this, 'ajax_save_settings'));
        
        // Vérifier et créer les tables si nécessaire
        $this->maybe_create_tables();
    }
    
    /**
     * Créer les tables de base de données
     */
    public function create_tables() {
        global $wpdb;
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // Table des traductions
        $sql_translations = "CREATE TABLE IF NOT EXISTS {$this->table_name} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            hash varchar(32) NOT NULL,
            original_text longtext NOT NULL,
            translated_text longtext,
            language varchar(10) NOT NULL DEFAULT 'fr',
            context varchar(255),
            domain varchar(100) DEFAULT 'training-center',
            status enum('new','translated','approved','outdated','fuzzy') DEFAULT 'new',
            file_path varchar(500),
            line_number int(11),
            translator varchar(100),
            notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            last_modified datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            version varchar(10) DEFAULT '1.0',
            PRIMARY KEY (id),
            UNIQUE KEY unique_translation (hash, language),
            KEY idx_language (language),
            KEY idx_status (status),
            KEY idx_domain (domain),
            KEY idx_hash (hash)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        // Table de l'historique
        $sql_history = "CREATE TABLE IF NOT EXISTS {$this->history_table_name} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            translation_id bigint(20) unsigned NOT NULL,
            action varchar(50) NOT NULL,
            old_value longtext,
            new_value longtext,
            user_id bigint(20) unsigned,
            user_name varchar(100),
            timestamp datetime DEFAULT CURRENT_TIMESTAMP,
            ip_address varchar(45),
            user_agent text,
            PRIMARY KEY (id),
            KEY idx_translation_id (translation_id),
            KEY idx_action (action),
            KEY idx_timestamp (timestamp),
            FOREIGN KEY (translation_id) REFERENCES {$this->table_name}(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        dbDelta($sql_translations);
        dbDelta($sql_history);
        
        // Mettre à jour la version
        update_option('tc_translation_system_version', $this->version);
    }
    
    /**
     * Vérifier et créer les tables si nécessaire
     */
    public function maybe_create_tables() {
        $installed_version = get_option('tc_translation_system_version', '0.0.0');
        
        if (version_compare($installed_version, $this->version, '<')) {
            $this->create_tables();
        }
    }
    
    /**
     * Ajouter le menu d'administration - UNE SEULE FOIS
     */
    public function add_admin_menu() {
        // Vérifier si le menu existe déjà pour éviter les doublons
        global $admin_page_hooks;
        if (isset($admin_page_hooks['tc-translations'])) {
            return;
        }
        
        $capability = 'manage_options';
        
        // Menu principal
        add_menu_page(
            __('Gestion des Traductions', 'training-center'),
            __('Traductions', 'training-center'),
            $capability,
            'tc-translations',
            array($this, 'admin_page'),
            'dashicons-translation',
            35
        );
        
        // Sous-menus
        add_submenu_page(
            'tc-translations',
            __('Toutes les Traductions', 'training-center'),
            __('Toutes les Traductions', 'training-center'),
            $capability,
            'tc-translations',
            array($this, 'admin_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Scanner le Code', 'training-center'),
            __('Scanner le Code', 'training-center'),
            $capability,
            'tc-translations-scan',
            array($this, 'scan_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Import/Export', 'training-center'),
            __('Import/Export', 'training-center'),
            $capability,
            'tc-translations-import-export',
            array($this, 'import_export_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Validation', 'training-center'),
            __('Validation', 'training-center'),
            $capability,
            'tc-translations-validation',
            array($this, 'validation_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Paramètres', 'training-center'),
            __('Paramètres', 'training-center'),
            $capability,
            'tc-translations-settings',
            array($this, 'settings_page')
        );
    }
    
    /**
     * Enqueue des scripts et styles
     */
    public function enqueue_admin_scripts($hook) {
        // Charger seulement sur nos pages
        if (strpos($hook, 'tc-translations') === false) {
            return;
        }
        
        // CSS
        wp_enqueue_style(
            'tc-translations-admin',
            get_template_directory_uri() . '/assets/css/translations-admin.css',
            array(),
            $this->version
        );
        
        // Material Icons
        wp_enqueue_style(
            'material-icons',
            'https://fonts.googleapis.com/icon?family=Material+Icons',
            array(),
            $this->version
        );
        
        // JavaScript
        wp_enqueue_script(
            'tc-translations-admin',
            get_template_directory_uri() . '/assets/js/translations-admin.js',
            array('jquery'),
            $this->version,
            true
        );
        
        // Variables pour AJAX
        wp_localize_script('tc-translations-admin', 'tcTranslations', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('tc_translations_nonce'),
            'messages' => array(
                'saved' => __('Traduction sauvegardée avec succès !', 'training-center'),
                'error' => __('Une erreur est survenue.', 'training-center'),
                'confirm_delete' => __('Êtes-vous sûr de vouloir supprimer cette traduction ?', 'training-center'),
                'bulk_confirm' => __('Êtes-vous sûr de vouloir appliquer cette action aux éléments sélectionnés ?', 'training-center'),
                'saving' => __('Sauvegarde en cours...', 'training-center'),
                'add_translation' => __('Ajouter une Traduction', 'training-center'),
                'edit_translation' => __('Éditer la Traduction', 'training-center')
            )
        ));
    }
    
    /**
     * Page principale d'administration
     */
    public function admin_page() {
        include get_template_directory() . '/admin/translations-main.php';
    }
    
    /**
     * Page de scan du code
     */
    public function scan_page() {
        include get_template_directory() . '/admin/translations-scan.php';
    }
    
    /**
     * Page d'import/export
     */
    public function import_export_page() {
        include get_template_directory() . '/admin/translations-import-export.php';
    }
    
    /**
     * Page de validation
     */
    public function validation_page() {
        include get_template_directory() . '/admin/translations-validation.php';
    }
    
    /**
     * Page des paramètres
     */
    public function settings_page() {
        include get_template_directory() . '/admin/translations-settings.php';
    }
    
    /**
     * Récupérer les traductions avec pagination et filtres
     */
    public function get_translations($page = 1, $per_page = 25, $filters = array()) {
        global $wpdb;
        
        $offset = ($page - 1) * $per_page;
        $where_clauses = array('1=1');
        $where_values = array();
        
        // Filtres
        if (!empty($filters['language'])) {
            $where_clauses[] = 'language = %s';
            $where_values[] = $filters['language'];
        }
        
        if (!empty($filters['status'])) {
            $where_clauses[] = 'status = %s';
            $where_values[] = $filters['status'];
        }
        
        if (!empty($filters['domain'])) {
            $where_clauses[] = 'domain = %s';
            $where_values[] = $filters['domain'];
        }
        
        if (!empty($filters['search'])) {
            $where_clauses[] = '(original_text LIKE %s OR translated_text LIKE %s OR context LIKE %s)';
            $search_term = '%' . $wpdb->esc_like($filters['search']) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }
        
        $where_sql = implode(' AND ', $where_clauses);
        
        // Ordre
        $orderby = !empty($filters['orderby']) ? $filters['orderby'] : 'last_modified';
        $order = !empty($filters['order']) ? $filters['order'] : 'DESC';
        
        // Requête principale
        $sql = "SELECT * FROM {$this->table_name} WHERE {$where_sql} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d";
        $where_values[] = $per_page;
        $where_values[] = $offset;
        
        $translations = $wpdb->get_results($wpdb->prepare($sql, $where_values));
        
        // Compter le total
        $count_sql = "SELECT COUNT(*) FROM {$this->table_name} WHERE {$where_sql}";
        $total = $wpdb->get_var($wpdb->prepare($count_sql, array_slice($where_values, 0, -2)));
        
        return array(
            'translations' => $translations,
            'total' => $total,
            'pages' => ceil($total / $per_page),
            'current_page' => $page
        );
    }
    
    /**
     * Récupérer les statistiques
     */
    public function get_statistics() {
        global $wpdb;
        
        $languages = array('fr', 'ar');
        $stats = array();
        
        foreach ($languages as $lang) {
            $total = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->table_name} WHERE language = %s",
                $lang
            ));
            
            $translated = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->table_name} WHERE language = %s AND status IN ('translated', 'approved')",
                $lang
            ));
            
            $approved = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->table_name} WHERE language = %s AND status = 'approved'",
                $lang
            ));
            
            $new = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->table_name} WHERE language = %s AND status = 'new'",
                $lang
            ));
            
            $outdated = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->table_name} WHERE language = %s AND status = 'outdated'",
                $lang
            ));
            
            $percentage = $total > 0 ? round(($translated / $total) * 100, 1) : 0;
            $approval_rate = $translated > 0 ? round(($approved / $translated) * 100, 1) : 0;
            
            $stats[$lang] = array(
                'total' => $total,
                'translated' => $translated,
                'approved' => $approved,
                'new' => $new,
                'outdated' => $outdated,
                'percentage' => $percentage,
                'approval_rate' => $approval_rate
            );
        }
        
        return $stats;
    }
    
    /**
     * Récupérer les domaines
     */
    public function get_domains() {
        global $wpdb;
        
        return $wpdb->get_col("SELECT DISTINCT domain FROM {$this->table_name} WHERE domain IS NOT NULL ORDER BY domain");
    }
    
    /**
     * AJAX: Récupérer une traduction
     */
    public function ajax_get_translation() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $id = intval($_POST['id']);
        
        global $wpdb;
        $translation = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE id = %d",
            $id
        ));
        
        if ($translation) {
            wp_send_json_success($translation);
        } else {
            wp_send_json_error('Traduction non trouvée');
        }
    }
    
    /**
     * AJAX: Sauvegarder une traduction
     */
    public function ajax_save_translation() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $id = intval($_POST['id']);
        $original_text = sanitize_textarea_field($_POST['original_text']);
        $translated_text = sanitize_textarea_field($_POST['translated_text']);
        $language = sanitize_text_field($_POST['language']);
        $context = sanitize_text_field($_POST['context']);
        $notes = sanitize_textarea_field($_POST['notes']);
        $status = sanitize_text_field($_POST['status']);
        
        // Validation
        if (empty($original_text) || empty($language)) {
            wp_send_json_error('Données manquantes');
        }
        
        $hash = md5($original_text . '|' . $context);
        
        global $wpdb;
        
        $data = array(
            'hash' => $hash,
            'original_text' => $original_text,
            'translated_text' => $translated_text,
            'language' => $language,
            'context' => $context,
            'notes' => $notes,
            'status' => $status,
            'translator' => wp_get_current_user()->display_name,
            'last_modified' => current_time('mysql')
        );
        
        if ($id > 0) {
            // Mise à jour
            $old_translation = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$this->table_name} WHERE id = %d",
                $id
            ));
            
            $result = $wpdb->update(
                $this->table_name,
                $data,
                array('id' => $id),
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'),
                array('%d')
            );
            
            if ($result !== false) {
                // Enregistrer l'historique
                $this->add_history_entry($id, 'update', $old_translation->translated_text, $translated_text);
                
                wp_send_json_success(array(
                    'message' => 'Traduction mise à jour',
                    'translation' => (object) array_merge($data, array('id' => $id))
                ));
            }
        } else {
            // Création
            $data['created_at'] = current_time('mysql');
            
            $result = $wpdb->insert(
                $this->table_name,
                $data,
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
            );
            
            if ($result !== false) {
                $new_id = $wpdb->insert_id;
                
                // Enregistrer l'historique
                $this->add_history_entry($new_id, 'create', '', $translated_text);
                
                wp_send_json_success(array(
                    'message' => 'Traduction créée',
                    'translation' => (object) array_merge($data, array('id' => $new_id))
                ));
            }
        }
        
        wp_send_json_error('Erreur lors de la sauvegarde');
    }
    
    /**
     * AJAX: Supprimer une traduction
     */
    public function ajax_delete_translation() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $id = intval($_POST['id']);
        
        global $wpdb;
        
        // Récupérer la traduction avant suppression pour l'historique
        $translation = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE id = %d",
            $id
        ));
        
        if ($translation) {
            $result = $wpdb->delete(
                $this->table_name,
                array('id' => $id),
                array('%d')
            );
            
            if ($result !== false) {
                // Enregistrer l'historique
                $this->add_history_entry($id, 'delete', $translation->translated_text, '');
                
                wp_send_json_success('Traduction supprimée');
            }
        }
        
        wp_send_json_error('Erreur lors de la suppression');
    }
    
    /**
     * AJAX: Actions en lot
     */
    public function ajax_bulk_action() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $action = sanitize_text_field($_POST['action_type']);
        $ids = array_map('intval', $_POST['ids']);
        
        if (empty($ids)) {
            wp_send_json_error('Aucun élément sélectionné');
        }
        
        global $wpdb;
        $updated = 0;
        
        foreach ($ids as $id) {
            switch ($action) {
                case 'delete':
                    $result = $wpdb->delete(
                        $this->table_name,
                        array('id' => $id),
                        array('%d')
                    );
                    break;
                    
                case 'mark_translated':
                case 'mark_approved':
                case 'mark_new':
                case 'mark_outdated':
                    $status = str_replace('mark_', '', $action);
                    $result = $wpdb->update(
                        $this->table_name,
                        array('status' => $status, 'last_modified' => current_time('mysql')),
                        array('id' => $id),
                        array('%s', '%s'),
                        array('%d')
                    );
                    
                    if ($result !== false) {
                        $this->add_history_entry($id, 'bulk_' . $action, '', $status);
                    }
                    break;
            }
            
            if ($result !== false) {
                $updated++;
            }
        }
        
        wp_send_json_success(sprintf('%d éléments traités', $updated));
    }
    
    /**
     * AJAX: Scanner le code
     */
    public function ajax_scan_code() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $scan_path = get_template_directory();
        $found_strings = $this->scan_directory($scan_path);
        
        $imported = 0;
        foreach ($found_strings as $string_data) {
            if ($this->import_string($string_data)) {
                $imported++;
            }
        }
        
        wp_send_json_success(array(
            'found' => count($found_strings),
            'imported' => $imported,
            'message' => sprintf('%d nouvelles chaînes importées sur %d trouvées', $imported, count($found_strings))
        ));
    }
    
    /**
     * Scanner un répertoire pour les chaînes traduisibles
     */
    public function scan_directory($path) {
        $strings = array();
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $file_strings = $this->scan_file($file->getPathname());
                $strings = array_merge($strings, $file_strings);
            }
        }
        
        return $strings;
    }
    
    /**
     * Scanner un fichier pour les chaînes traduisibles
     */
    public function scan_file($file_path) {
        $content = file_get_contents($file_path);
        $strings = array();
        
        // Patterns pour différentes fonctions de traduction
        $patterns = array(
            '/__\s*\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*[\'"]([^\'"]*)[\'"]/' => 'standard',
            '/_e\s*\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*[\'"]([^\'"]*)[\'"]/' => 'echo',
            '/__tc\s*\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*[\'"]([^\'"]*)[\'"]/' => 'custom',
            '/esc_html__\s*\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*[\'"]([^\'"]*)[\'"]/' => 'escaped',
        );
        
        $lines = explode("\n", $content);
        
        foreach ($patterns as $pattern => $type) {
            preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE);
            
            for ($i = 0; $i < count($matches[1]); $i++) {
                $text = $matches[1][$i][0];
                $domain = isset($matches[2][$i][0]) ? $matches[2][$i][0] : 'training-center';
                $offset = $matches[0][$i][1];
                
                // Trouver le numéro de ligne
                $line_number = substr_count(substr($content, 0, $offset), "\n") + 1;
                
                $strings[] = array(
                    'original_text' => $text,
                    'domain' => $domain,
                    'file_path' => str_replace(get_template_directory(), '', $file_path),
                    'line_number' => $line_number,
                    'type' => $type
                );
            }
        }
        
        return $strings;
    }
    
    /**
     * Importer une chaîne trouvée
     */
    public function import_string($string_data) {
        global $wpdb;
        
        $hash = md5($string_data['original_text'] . '|' . ($string_data['context'] ?? ''));
        
        // Vérifier si la chaîne existe déjà
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name} WHERE hash = %s",
            $hash
        ));
        
        if ($existing > 0) {
            return false; // Déjà existe
        }
        
        // Insérer pour chaque langue
        $languages = array('fr', 'ar');
        $inserted = false;
        
        foreach ($languages as $lang) {
            $data = array(
                'hash' => $hash,
                'original_text' => $string_data['original_text'],
                'language' => $lang,
                'domain' => $string_data['domain'],
                'file_path' => $string_data['file_path'],
                'line_number' => $string_data['line_number'],
                'status' => 'new',
                'created_at' => current_time('mysql'),
                'last_modified' => current_time('mysql')
            );
            
            $result = $wpdb->insert(
                $this->table_name,
                $data,
                array('%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s')
            );
            
            if ($result !== false) {
                $this->add_history_entry($wpdb->insert_id, 'import_create', '', $string_data['original_text']);
                $inserted = true;
            }
        }
        
        return $inserted;
    }
    
    /**
     * AJAX: Exporter les traductions
     */
    public function ajax_export_translations() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $format = sanitize_text_field($_POST['format']);
        $language = sanitize_text_field($_POST['language']);
        $status = sanitize_text_field($_POST['status']);
        
        global $wpdb;
        
        $where_clauses = array('1=1');
        $where_values = array();
        
        if (!empty($language)) {
            $where_clauses[] = 'language = %s';
            $where_values[] = $language;
        }
        
        if (!empty($status)) {
            $where_clauses[] = 'status = %s';
            $where_values[] = $status;
        }
        
        $where_sql = implode(' AND ', $where_clauses);
        $sql = "SELECT * FROM {$this->table_name} WHERE {$where_sql} ORDER BY language, original_text";
        
        $translations = $wpdb->get_results($wpdb->prepare($sql, $where_values));
        
        switch ($format) {
            case 'json':
                $data = $this->export_to_json($translations);
                break;
            case 'csv':
                $data = $this->export_to_csv($translations);
                break;
            case 'po':
                $data = $this->export_to_po($translations);
                break;
            default:
                wp_send_json_error('Format non supporté');
        }
        
        wp_send_json_success($data);
    }
    
    /**
     * Exporter en JSON
     */
    public function export_to_json($translations) {
        $data = array();
        
        foreach ($translations as $translation) {
            $data[] = array(
                'original' => $translation->original_text,
                'translated' => $translation->translated_text,
                'language' => $translation->language,
                'context' => $translation->context,
                'status' => $translation->status,
                'domain' => $translation->domain
            );
        }
        
        return array(
            'content' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'filename' => 'translations_' . date('Y-m-d_H-i-s') . '.json',
            'mime_type' => 'application/json'
        );
    }
    
    /**
     * Exporter en CSV
     */
    public function export_to_csv($translations) {
        $output = fopen('php://temp', 'r+');
        
        // En-têtes
        fputcsv($output, array('Original', 'Traduction', 'Langue', 'Contexte', 'Statut', 'Domaine'));
        
        foreach ($translations as $translation) {
            fputcsv($output, array(
                $translation->original_text,
                $translation->translated_text,
                $translation->language,
                $translation->context,
                $translation->status,
                $translation->domain
            ));
        }
        
        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);
        
        return array(
            'content' => $content,
            'filename' => 'translations_' . date('Y-m-d_H-i-s') . '.csv',
            'mime_type' => 'text/csv'
        );
    }
    
    /**
     * Exporter en PO
     */
    public function export_to_po($translations) {
        $content = "# Translation file\n";
        $content .= "# Generated on " . date('Y-m-d H:i:s') . "\n\n";
        
        foreach ($translations as $translation) {
            if (!empty($translation->context)) {
                $content .= "msgctxt \"{$translation->context}\"\n";
            }
            $content .= "msgid \"{$translation->original_text}\"\n";
            $content .= "msgstr \"{$translation->translated_text}\"\n\n";
        }
        
        return array(
            'content' => $content,
            'filename' => 'translations_' . date('Y-m-d_H-i-s') . '.po',
            'mime_type' => 'text/plain'
        );
    }
    
    /**
     * AJAX: Importer les traductions
     */
    public function ajax_import_translations() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        if (!isset($_FILES['file'])) {
            wp_send_json_error('Aucun fichier fourni');
        }
        
        $file = $_FILES['file'];
        $language = sanitize_text_field($_POST['language']);
        $mode = sanitize_text_field($_POST['mode']);
        
        $content = file_get_contents($file['tmp_name']);
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        
        switch ($extension) {
            case 'json':
                $result = $this->import_from_json($content, $language, $mode);
                break;
            case 'csv':
                $result = $this->import_from_csv($content, $language, $mode);
                break;
            case 'po':
                $result = $this->import_from_po($content, $language, $mode);
                break;
            default:
                wp_send_json_error('Format de fichier non supporté');
        }
        
        wp_send_json_success($result);
    }
    
    /**
     * Importer depuis JSON
     */
    public function import_from_json($content, $language, $mode) {
        $data = json_decode($content, true);
        
        if (!$data) {
            return array('error' => 'Fichier JSON invalide');
        }
        
        $imported = 0;
        $updated = 0;
        $skipped = 0;
        
        foreach ($data as $item) {
            $result = $this->import_translation_item($item, $language, $mode);
            
            switch ($result) {
                case 'imported':
                    $imported++;
                    break;
                case 'updated':
                    $updated++;
                    break;
                case 'skipped':
                    $skipped++;
                    break;
            }
        }
        
        return array(
            'imported' => $imported,
            'updated' => $updated,
            'skipped' => $skipped,
            'message' => sprintf('%d importées, %d mises à jour, %d ignorées', $imported, $updated, $skipped)
        );
    }
    
    /**
     * Importer un élément de traduction
     */
    public function import_translation_item($item, $target_language, $mode) {
        global $wpdb;
        
        $original = $item['original'] ?? $item['original_text'] ?? '';
        $translated = $item['translated'] ?? $item['translated_text'] ?? '';
        $language = $target_language ?: ($item['language'] ?? 'fr');
        $context = $item['context'] ?? '';
        $domain = $item['domain'] ?? 'training-center';
        
        if (empty($original)) {
            return 'skipped';
        }
        
        $hash = md5($original . '|' . $context);
        
        // Vérifier si existe
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE hash = %s AND language = %s",
            $hash, $language
        ));
        
        if ($existing) {
            if ($mode === 'new-only') {
                return 'skipped';
            }
            
            if ($mode === 'overwrite' || ($mode === 'merge' && empty($existing->translated_text))) {
                // Mettre à jour
                $wpdb->update(
                    $this->table_name,
                    array(
                        'translated_text' => $translated,
                        'status' => 'translated',
                        'last_modified' => current_time('mysql')
                    ),
                    array('id' => $existing->id),
                    array('%s', '%s', '%s'),
                    array('%d')
                );
                
                $this->add_history_entry($existing->id, 'import_update', $existing->translated_text, $translated);
                return 'updated';
            }
            
            return 'skipped';
        } else {
            // Créer nouveau
            $data = array(
                'hash' => $hash,
                'original_text' => $original,
                'translated_text' => $translated,
                'language' => $language,
                'context' => $context,
                'domain' => $domain,
                'status' => 'translated',
                'created_at' => current_time('mysql'),
                'last_modified' => current_time('mysql')
            );
            
            $result = $wpdb->insert(
                $this->table_name,
                $data,
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
            );
            
            if ($result !== false) {
                $this->add_history_entry($wpdb->insert_id, 'import_create', '', $translated);
                return 'imported';
            }
        }
        
        return 'skipped';
    }
    
    /**
     * AJAX: Valider les traductions
     */
    public function ajax_validate_translations() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        global $wpdb;
        
        $issues = array();
        
        // Traductions vides
        $empty_translations = $wpdb->get_results(
            "SELECT * FROM {$this->table_name} WHERE (translated_text IS NULL OR translated_text = '') AND status != 'new'"
        );
        
        foreach ($empty_translations as $translation) {
            $issues[] = array(
                'type' => 'empty',
                'severity' => 'warning',
                'message' => 'Traduction vide',
                'translation' => $translation
            );
        }
        
        // Traductions identiques à l'original
        $identical_translations = $wpdb->get_results(
            "SELECT * FROM {$this->table_name} WHERE original_text = translated_text AND language != 'fr'"
        );
        
        foreach ($identical_translations as $translation) {
            $issues[] = array(
                'type' => 'identical',
                'severity' => 'info',
                'message' => 'Traduction identique à l\'original',
                'translation' => $translation
            );
        }
        
        // Traductions très longues
        $long_translations = $wpdb->get_results(
            "SELECT * FROM {$this->table_name} WHERE CHAR_LENGTH(translated_text) > CHAR_LENGTH(original_text) * 2"
        );
        
        foreach ($long_translations as $translation) {
            $issues[] = array(
                'type' => 'long',
                'severity' => 'info',
                'message' => 'Traduction beaucoup plus longue que l\'original',
                'translation' => $translation
            );
        }
        
        wp_send_json_success(array(
            'issues' => $issues,
            'total' => count($issues)
        ));
    }
    
    /**
     * AJAX: Récupérer l'historique d'une traduction
     */
    public function ajax_get_translation_history() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $id = intval($_POST['id']);
        
        global $wpdb;
        
        $history = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->history_table_name} WHERE translation_id = %d ORDER BY timestamp DESC",
            $id
        ));
        
        wp_send_json_success($history);
    }
    
    /**
     * AJAX: Sauvegarder les paramètres
     */
    public function ajax_save_settings() {
        check_ajax_referer('tc_translations_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission refusée');
        }
        
        $settings = array(
            'auto_scan' => isset($_POST['auto_scan']) ? 1 : 0,
            'scan_frequency' => sanitize_text_field($_POST['scan_frequency']),
            'default_language' => sanitize_text_field($_POST['default_language']),
            'enabled_languages' => array_map('sanitize_text_field', $_POST['enabled_languages']),
            'auto_approve' => isset($_POST['auto_approve']) ? 1 : 0,
            'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
            'notification_email' => sanitize_email($_POST['notification_email'])
        );
        
        update_option('tc_translation_settings', $settings);
        
        wp_send_json_success('Paramètres sauvegardés');
    }
    
    /**
     * Ajouter une entrée dans l'historique
     */
    public function add_history_entry($translation_id, $action, $old_value, $new_value) {
        global $wpdb;
        
        $user = wp_get_current_user();
        
        $wpdb->insert(
            $this->history_table_name,
            array(
                'translation_id' => $translation_id,
                'action' => $action,
                'old_value' => $old_value,
                'new_value' => $new_value,
                'user_id' => $user->ID,
                'user_name' => $user->display_name,
                'timestamp' => current_time('mysql'),
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'user_agent' => $_SERVER['HTTP_USER_AGENT']
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s')
        );
    }
}

// Initialiser le système - UNE SEULE FOIS
function init_translation_system() {
    // Vérifier si la classe existe et n'est pas déjà initialisée
    if (class_exists('TrainingCenterTranslationSystem')) {
        return TrainingCenterTranslationSystem::get_instance();
    }
    return null;
}

// Hook d'initialisation