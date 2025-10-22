<?php
/**
 * Système Complet de Gestion des Traductions - Admin WordPress
 * 
 * @package TrainingCenter
 * @version 3.0.0
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Classe principale pour la gestion des traductions en admin
 */
class TrainingCenter_Translation_Admin {
    
    private $supported_languages = array('fr', 'ar');
    private $default_language = 'fr';
    private $current_language;
    private $translations_option = 'tc_translations';
    private $detected_strings_option = 'tc_detected_strings';
    private $translation_log_option = 'tc_translation_log';
    
    public function __construct() {
        $this->current_language = $this->get_current_language();
        $this->init_hooks();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    private function init_hooks() {
        // Menu admin
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Scripts et styles admin
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        
        // Actions AJAX
        add_action('wp_ajax_tc_save_translation', array($this, 'ajax_save_translation'));
        add_action('wp_ajax_tc_delete_translation', array($this, 'ajax_delete_translation'));
        add_action('wp_ajax_tc_bulk_translate', array($this, 'ajax_bulk_translate'));
        add_action('wp_ajax_tc_scan_strings', array($this, 'ajax_scan_strings'));
        add_action('wp_ajax_tc_export_translations', array($this, 'ajax_export_translations'));
        add_action('wp_ajax_tc_import_translations', array($this, 'ajax_import_translations'));
        add_action('wp_ajax_tc_search_translations', array($this, 'ajax_search_translations'));
        add_action('wp_ajax_tc_auto_translate', array($this, 'ajax_auto_translate'));
        
        // Détection automatique des chaînes
        add_action('wp_footer', array($this, 'detect_frontend_strings'));
        add_action('admin_footer', array($this, 'detect_admin_strings'));
        
        // Hook pour capturer les appels de traduction
        add_filter('gettext', array($this, 'capture_translation_strings'), 10, 3);
        add_filter('ngettext', array($this, 'capture_plural_strings'), 10, 5);
    }
    
    /**
     * Ajouter le menu admin
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Gestionnaire de Traductions', 'training-center'),
            __('? Traductions', 'training-center'),
            'manage_options',
            'tc-translations',
            array($this, 'admin_page'),
            'dashicons-translation',
            25
        );
        
        // Sous-menus
        add_submenu_page(
            'tc-translations',
            __('Gestionnaire Principal', 'training-center'),
            __('Gestionnaire', 'training-center'),
            'manage_options',
            'tc-translations',
            array($this, 'admin_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Détection Automatique', 'training-center'),
            __('Détection Auto', 'training-center'),
            'manage_options',
            'tc-translations-scanner',
            array($this, 'scanner_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Import/Export', 'training-center'),
            __('Import/Export', 'training-center'),
            'manage_options',
            'tc-translations-import-export',
            array($this, 'import_export_page')
        );
        
        add_submenu_page(
            'tc-translations',
            __('Statistiques', 'training-center'),
            __('Statistiques', 'training-center'),
            'manage_options',
            'tc-translations-stats',
            array($this, 'stats_page')
        );
    }
    
    /**
     * Enqueue des scripts et styles admin
     */
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'tc-translations') !== false) {
            wp_enqueue_style('tc-translation-admin', get_template_directory_uri() . '/assets/css/translation-admin.css', array(), '3.0.0');
            wp_enqueue_style('tc-translation-admin-enhanced', get_template_directory_uri() . '/assets/css/translation-admin-enhanced.css', array(), '3.0.0');
            wp_enqueue_script('tc-translation-admin', get_template_directory_uri() . '/assets/js/translation-admin.js', array('jquery', 'jquery-ui-sortable', 'jquery-ui-dialog'), '3.0.0', true);
            
            wp_localize_script('tc-translation-admin', 'tcTranslationAdmin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('tc_translation_nonce'),
                'messages' => array(
                    'saving' => __('Sauvegarde en cours...', 'training-center'),
                    'saved' => __('Traduction sauvegardée !', 'training-center'),
                    'error' => __('Erreur lors de la sauvegarde', 'training-center'),
                    'confirm_delete' => __('Êtes-vous sûr de vouloir supprimer cette traduction ?', 'training-center'),
                    'scanning' => __('Analyse en cours...', 'training-center'),
                    'scan_complete' => __('Analyse terminée !', 'training-center'),
                    'translating' => __('Traduction en cours...', 'training-center'),
                    'translation_complete' => __('Traduction terminée !', 'training-center')
                ),
                'languages' => array(
                    'fr' => array('name' => 'Français', 'flag' => '??'),
                    'ar' => array('name' => '???????', 'flag' => '??')
                )
            ));
        }
    }
    
    /**
     * Page principale d'administration
     */
    public function admin_page() {
        $translations = get_option($this->translations_option, array());
        $detected_strings = get_option($this->detected_strings_option, array());
        
        // Statistiques
        $stats = $this->get_translation_stats();
        
        include get_template_directory() . '/admin/translation-manager-main.php';
    }
    
    /**
     * Page de détection automatique
     */
    public function scanner_page() {
        $detected_strings = get_option($this->detected_strings_option, array());
        $scan_log = get_option('tc_scan_log', array());
        
        include get_template_directory() . '/admin/translation-scanner.php';
    }
    
    /**
     * Page d'import/export
     */
    public function import_export_page() {
        $translations = get_option($this->translations_option, array());
        
        include get_template_directory() . '/admin/translation-import-export.php';
    }
    
    /**
     * Page de statistiques
     */
    public function stats_page() {
        $stats = $this->get_detailed_stats();
        $log = get_option($this->translation_log_option, array());
        
        include get_template_directory() . '/admin/translation-stats.php';
    }
    
    /**
     * Obtenir les statistiques de traduction
     */
    private function get_translation_stats() {
        $translations = get_option($this->translations_option, array());
        $detected_strings = get_option($this->detected_strings_option, array());
        
        $stats = array(
            'total_strings' => count($detected_strings),
            'fr_translations' => isset($translations['fr']) ? count($translations['fr']) : 0,
            'ar_translations' => isset($translations['ar']) ? count($translations['ar']) : 0,
            'missing_fr' => 0,
            'missing_ar' => 0,
            'completion_fr' => 0,
            'completion_ar' => 0,
            'last_scan' => get_option('tc_last_scan_date', 'Jamais'),
            'last_update' => get_option('tc_last_translation_update', 'Jamais')
        );
        
        // Calculer les traductions manquantes
        foreach ($detected_strings as $string) {
            if (!isset($translations['fr'][$string])) {
                $stats['missing_fr']++;
            }
            if (!isset($translations['ar'][$string])) {
                $stats['missing_ar']++;
            }
        }
        
        // Calculer les pourcentages de complétude
        if ($stats['total_strings'] > 0) {
            $stats['completion_fr'] = round((($stats['total_strings'] - $stats['missing_fr']) / $stats['total_strings']) * 100);
            $stats['completion_ar'] = round((($stats['total_strings'] - $stats['missing_ar']) / $stats['total_strings']) * 100);
        }
        
        return $stats;
    }
    
    /**
     * Obtenir des statistiques détaillées
     */
    private function get_detailed_stats() {
        $basic_stats = $this->get_translation_stats();
        $translations = get_option($this->translations_option, array());
        
        // Statistiques par catégorie
        $categories = array(
            'navigation' => array('home', 'about', 'contact', 'menu', 'search'),
            'forms' => array('name', 'email', 'phone', 'message', 'submit', 'cancel'),
            'buttons' => array('read_more', 'learn_more', 'register', 'download', 'view_all'),
            'status' => array('active', 'inactive', 'pending', 'approved', 'rejected'),
            'dates' => array('date', 'time', 'today', 'yesterday', 'tomorrow'),
            'common' => array('yes', 'no', 'save', 'edit', 'delete', 'back', 'next')
        );
        
        $category_stats = array();
        foreach ($categories as $category => $strings) {
            $total = count($strings);
            $translated_fr = 0;
            $translated_ar = 0;
            
            foreach ($strings as $string) {
                if (isset($translations['fr'][$string]) && !empty($translations['fr'][$string])) {
                    $translated_fr++;
                }
                if (isset($translations['ar'][$string]) && !empty($translations['ar'][$string])) {
                    $translated_ar++;
                }
            }
            
            $category_stats[$category] = array(
                'total' => $total,
                'fr_translated' => $translated_fr,
                'ar_translated' => $translated_ar,
                'fr_percentage' => $total > 0 ? round(($translated_fr / $total) * 100) : 0,
                'ar_percentage' => $total > 0 ? round(($translated_ar / $total) * 100) : 0
            );
        }
        
        return array_merge($basic_stats, array('categories' => $category_stats));
    }
    
    /**
     * Détecter automatiquement les chaînes de traduction
     */
    public function detect_frontend_strings() {
        if (!is_admin() && current_user_can('manage_options')) {
            $this->scan_page_content();
        }
    }
    
    public function detect_admin_strings() {
        if (is_admin() && current_user_can('manage_options')) {
            $this->scan_admin_content();
        }
    }
    
    /**
     * Scanner le contenu de la page
     */
    private function scan_page_content() {
        $detected_strings = get_option($this->detected_strings_option, array());
        $new_strings = array();
        
        // Scanner les éléments communs
        $common_selectors = array(
            'nav a', 'menu a', '.menu-item a',
            'button', 'input[type="submit"]', 'input[type="button"]',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            '.widget-title', '.page-title', '.post-title',
            'label', 'placeholder', 'title', 'alt'
        );
        
        // Ajouter à la liste des chaînes détectées
        foreach ($new_strings as $string) {
            if (!in_array($string, $detected_strings)) {
                $detected_strings[] = $string;
            }
        }
        
        update_option($this->detected_strings_option, $detected_strings);
    }
    
    /**
     * Capturer les chaînes de traduction via gettext
     */
    public function capture_translation_strings($translation, $text, $domain) {
        if ($domain === 'training-center' || $domain === 'default') {
            $this->add_detected_string($text);
        }
        return $translation;
    }
    
    public function capture_plural_strings($translation, $single, $plural, $number, $domain) {
        if ($domain === 'training-center' || $domain === 'default') {
            $this->add_detected_string($single);
            $this->add_detected_string($plural);
        }
        return $translation;
    }
    
    /**
     * Ajouter une chaîne détectée
     */
    private function add_detected_string($string) {
        $string = trim($string);
        if (empty($string) || strlen($string) > 255) {
            return;
        }
        
        $detected_strings = get_option($this->detected_strings_option, array());
        
        if (!in_array($string, $detected_strings)) {
            $detected_strings[] = $string;
            update_option($this->detected_strings_option, $detected_strings);
            
            // Logger la nouvelle détection
            $this->log_detected_string($string);
        }
    }
    
    /**
     * Logger une nouvelle chaîne détectée
     */
    private function log_detected_string($string) {
        $log = get_option('tc_detection_log', array());
        $log[] = array(
            'string' => $string,
            'date' => current_time('mysql'),
            'page' => $_SERVER['REQUEST_URI'],
            'user' => get_current_user_id()
        );
        
        // Garder seulement les 500 dernières entrées
        $log = array_slice($log, -500);
        update_option('tc_detection_log', $log);
    }
    
    /**
     * AJAX: Sauvegarder une traduction
     */
    public function ajax_save_translation() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Permissions insuffisantes', 'training-center'));
        }
        
        $key = sanitize_text_field($_POST['key']);
        $language = sanitize_text_field($_POST['language']);
        $value = sanitize_text_field($_POST['value']);
        
        if (empty($key) || !in_array($language, $this->supported_languages)) {
            wp_send_json_error(__('Données invalides', 'training-center'));
        }
        
        $translations = get_option($this->translations_option, array());
        
        if (!isset($translations[$language])) {
            $translations[$language] = array();
        }
        
        $translations[$language][$key] = $value;
        
        if (update_option($this->translations_option, $translations)) {
            // Logger la modification
            $this->log_translation_update($key, $language, $value);
            
            wp_send_json_success(__('Traduction sauvegardée avec succès', 'training-center'));
        } else {
            wp_send_json_error(__('Erreur lors de la sauvegarde', 'training-center'));
        }
    }
    
    /**
     * AJAX: Supprimer une traduction
     */
    public function ajax_delete_translation() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Permissions insuffisantes', 'training-center'));
        }
        
        $key = sanitize_text_field($_POST['key']);
        $language = sanitize_text_field($_POST['language']);
        
        $translations = get_option($this->translations_option, array());
        
        if (isset($translations[$language][$key])) {
            unset($translations[$language][$key]);
            
            if (update_option($this->translations_option, $translations)) {
                wp_send_json_success(__('Traduction supprimée', 'training-center'));
            } else {
                wp_send_json_error(__('Erreur lors de la suppression', 'training-center'));
            }
        } else {
            wp_send_json_error(__('Traduction non trouvée', 'training-center'));
        }
    }
    
    /**
     * AJAX: Scanner les chaînes
     */
    public function ajax_scan_strings() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Permissions insuffisantes', 'training-center'));
        }
        
        $scan_results = $this->perform_full_scan();
        
        update_option('tc_last_scan_date', current_time('mysql'));
        
        wp_send_json_success(array(
            'message' => sprintf(__('%d nouvelles chaînes détectées', 'training-center'), $scan_results['new_strings']),
            'results' => $scan_results
        ));
    }
    
    /**
     * Effectuer un scan complet
     */
    private function perform_full_scan() {
        $detected_strings = get_option($this->detected_strings_option, array());
        $initial_count = count($detected_strings);
        
        // Scanner les fichiers du thème
        $theme_strings = $this->scan_theme_files();
        
        // Scanner la base de données
        $db_strings = $this->scan_database_content();
        
        // Scanner les menus WordPress
        $menu_strings = $this->scan_wordpress_menus();
        
        // Scanner les widgets
        $widget_strings = $this->scan_wordpress_widgets();
        
        // Combiner toutes les chaînes
        $all_strings = array_merge($theme_strings, $db_strings, $menu_strings, $widget_strings);
        $all_strings = array_unique($all_strings);
        
        // Filtrer les chaînes valides
        $valid_strings = array();
        foreach ($all_strings as $string) {
            $string = trim($string);
            if (!empty($string) && strlen($string) <= 255 && !is_numeric($string)) {
                $valid_strings[] = $string;
            }
        }
        
        // Fusionner avec les chaînes existantes
        $detected_strings = array_unique(array_merge($detected_strings, $valid_strings));
        update_option($this->detected_strings_option, $detected_strings);
        
        $new_count = count($detected_strings);
        
        return array(
            'total_strings' => $new_count,
            'new_strings' => $new_count - $initial_count,
            'theme_strings' => count($theme_strings),
            'db_strings' => count($db_strings),
            'menu_strings' => count($menu_strings),
            'widget_strings' => count($widget_strings)
        );
    }
    
    /**
     * Scanner les fichiers du thème
     */
    private function scan_theme_files() {
        $strings = array();
        $theme_dir = get_template_directory();
        
        // Extensions de fichiers à scanner
        $extensions = array('php', 'js');
        
        // Patterns de recherche pour les fonctions de traduction
        $patterns = array(
            '/__\(\s*[\'"]([^\'"]+)[\'"]\s*,?\s*[\'"]?[^\'"]*[\'"]?\s*\)/',
            '/_e\(\s*[\'"]([^\'"]+)[\'"]\s*,?\s*[\'"]?[^\'"]*[\'"]?\s*\)/',
            '/_x\(\s*[\'"]([^\'"]+)[\'"]\s*,?\s*[\'"]?[^\'"]*[\'"]?\s*,?\s*[\'"]?[^\'"]*[\'"]?\s*\)/',
            '/esc_html__\(\s*[\'"]([^\'"]+)[\'"]\s*,?\s*[\'"]?[^\'"]*[\'"]?\s*\)/',
            '/esc_attr__\(\s*[\'"]([^\'"]+)[\'"]\s*,?\s*[\'"]?[^\'"]*[\'"]?\s*\)/',
            '/__tc\(\s*[\'"]([^\'"]+)[\'"]\s*\)/'
        );
        
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($theme_dir, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $extension = pathinfo($file->getFilename(), PATHINFO_EXTENSION);
                
                if (in_array($extension, $extensions)) {
                    $content = file_get_contents($file->getPathname());
                    
                    foreach ($patterns as $pattern) {
                        if (preg_match_all($pattern, $content, $matches)) {
                            $strings = array_merge($strings, $matches[1]);
                        }
                    }
                }
            }
        }
        
        return array_unique($strings);
    }
    
    /**
     * Scanner le contenu de la base de données
     */
    private function scan_database_content() {
        global $wpdb;
        $strings = array();
        
        // Scanner les titres et contenus des posts
        $posts = $wpdb->get_results("
            SELECT post_title, post_content, post_excerpt 
            FROM {$wpdb->posts} 
            WHERE post_status = 'publish' 
            AND post_type IN ('post', 'page', 'formation', 'formateur', 'evenement')
            LIMIT 100
        ");
        
        foreach ($posts as $post) {
            // Extraire les mots et phrases courtes du titre
            $title_words = $this->extract_translatable_strings($post->post_title);
            $strings = array_merge($strings, $title_words);
            
            // Extraire du contenu (limité)
            $content_strings = $this->extract_translatable_strings($post->post_content, 50);
            $strings = array_merge($strings, $content_strings);
        }
        
        // Scanner les métadonnées
        $meta_values = $wpdb->get_col("
            SELECT DISTINCT meta_value 
            FROM {$wpdb->postmeta} 
            WHERE meta_key IN ('duration', 'level', 'location', 'instructor', 'status')
            AND LENGTH(meta_value) < 100
            LIMIT 200
        ");
        
        $strings = array_merge($strings, $meta_values);
        
        return array_unique($strings);
    }
    
    /**
     * Scanner les menus WordPress
     */
    private function scan_wordpress_menus() {
        $strings = array();
        $menus = wp_get_nav_menus();
        
        foreach ($menus as $menu) {
            $menu_items = wp_get_nav_menu_items($menu->term_id);
            
            foreach ($menu_items as $item) {
                if (!empty($item->title)) {
                    $strings[] = $item->title;
                }
                if (!empty($item->attr_title)) {
                    $strings[] = $item->attr_title;
                }
            }
        }
        
        return array_unique($strings);
    }
    
    /**
     * Scanner les widgets WordPress
     */
    private function scan_wordpress_widgets() {
        $strings = array();
        $sidebars = wp_get_sidebars_widgets();
        
        foreach ($sidebars as $sidebar_id => $widget_ids) {
            if (is_array($widget_ids)) {
                foreach ($widget_ids as $widget_id) {
                    $widget_data = get_option('widget_' . $widget_id);
                    if (is_array($widget_data)) {
                        foreach ($widget_data as $instance) {
                            if (is_array($instance)) {
                                if (isset($instance['title']) && !empty($instance['title'])) {
                                    $strings[] = $instance['title'];
                                }
                                if (isset($instance['text']) && !empty($instance['text'])) {
                                    $text_strings = $this->extract_translatable_strings($instance['text'], 20);
                                    $strings = array_merge($strings, $text_strings);
                                }
                            }
                        }
                    }
                }
            }
        }
        
        return array_unique($strings);
    }
    
    /**
     * Extraire les chaînes traduisibles d'un texte
     */
    private function extract_translatable_strings($text, $limit = 10) {
        $strings = array();
        
        // Nettoyer le texte
        $text = strip_tags($text);
        $text = html_entity_decode($text);
        
        // Extraire les mots et phrases courtes
        $sentences = preg_split('/[.!?]+/', $text);
        
        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            
            if (strlen($sentence) > 3 && strlen($sentence) < 100) {
                $strings[] = $sentence;
            }
            
            // Extraire aussi les mots individuels
            $words = preg_split('/\s+/', $sentence);
            foreach ($words as $word) {
                $word = trim($word, '.,!?;:()[]{}"\'-');
                if (strlen($word) > 2 && strlen($word) < 30 && !is_numeric($word)) {
                    $strings[] = $word;
                }
            }
            
            if (count($strings) >= $limit) {
                break;
            }
        }
        
        return array_slice(array_unique($strings), 0, $limit);
    }
    
    /**
     * AJAX: Traduction automatique
     */
    public function ajax_auto_translate() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Permissions insuffisantes', 'training-center'));
        }
        
        $key = sanitize_text_field($_POST['key']);
        $from_lang = sanitize_text_field($_POST['from_lang']);
        $to_lang = sanitize_text_field($_POST['to_lang']);
        
        $translations = get_option($this->translations_option, array());
        $source_text = isset($translations[$from_lang][$key]) ? $translations[$from_lang][$key] : $key;
        
        // Utiliser le dictionnaire de traductions automatiques
        $auto_translation = $this->get_auto_translation($source_text, $to_lang);
        
        if ($auto_translation) {
            wp_send_json_success(array(
                'translation' => $auto_translation,
                'message' => __('Traduction automatique générée', 'training-center')
            ));
        } else {
            wp_send_json_error(__('Aucune traduction automatique disponible', 'training-center'));
        }
    }
    
    /**
     * Obtenir une traduction automatique
     */
    private function get_auto_translation($text, $target_lang) {
        $text = strtolower(trim($text));
        
        // Dictionnaire de traductions automatiques FR -> AR
        $auto_translations = array(
            // Navigation
            'accueil' => '????????',
            'home' => '????????',
            'à propos' => '???',
            'about' => '???',
            'contact' => '???? ???',
            'formations' => '?????????',
            'formateurs' => '????????',
            'événements' => '?????????',
            'events' => '?????????',
            'rechercher' => '?????',
            'search' => '?????',
            'menu' => '???????',
            
            // Boutons et actions
            'inscription' => '???????',
            'register' => '???????',
            'connexion' => '????? ??????',
            'login' => '????? ??????',
            'déconnexion' => '????? ??????',
            'logout' => '????? ??????',
            'en savoir plus' => '???? ??????',
            'learn more' => '???? ??????',
            'lire plus' => '???? ??????',
            'read more' => '???? ??????',
            'voir tout' => '??? ????',
            'view all' => '??? ????',
            'télécharger' => '?????',
            'download' => '?????',
            'envoyer' => '?????',
            'send' => '?????',
            'submit' => '?????',
            'sauvegarder' => '???',
            'save' => '???',
            'annuler' => '?????',
            'cancel' => '?????',
            'modifier' => '?????',
            'edit' => '?????',
            'supprimer' => '???',
            'delete' => '???',
            'retour' => '??????',
            'back' => '??????',
            'suivant' => '??????',
            'next' => '??????',
            'précédent' => '??????',
            'previous' => '??????',
            
            // Formulaires
            'nom' => '?????',
            'name' => '?????',
            'prénom' => '????? ?????',
            'first name' => '????? ?????',
            'nom de famille' => '????? ??????',
            'last name' => '????? ??????',
            'email' => '?????? ??????????',
            'téléphone' => '??????',
            'phone' => '??????',
            'message' => '???????',
            'sujet' => '???????',
            'subject' => '???????',
            'adresse' => '???????',
            'address' => '???????',
            
            // Dates et temps
            'date' => '???????',
            'heure' => '?????',
            'time' => '?????',
            'aujourd\'hui' => '?????',
            'today' => '?????',
            'hier' => '???',
            'yesterday' => '???',
            'demain' => '???',
            'tomorrow' => '???',
            
            // Statuts
            'actif' => '???',
            'active' => '???',
            'inactif' => '??? ???',
            'inactive' => '??? ???',
            'en attente' => '?? ????????',
            'pending' => '?? ????????',
            'approuvé' => '????? ????',
            'approved' => '????? ????',
            'rejeté' => '?????',
            'rejected' => '?????',
            'terminé' => '?????',
            'completed' => '?????',
            'disponible' => '????',
            'available' => '????',
            'indisponible' => '??? ????',
            'unavailable' => '??? ????',
            
            // Formations
            'durée' => '?????',
            'duration' => '?????',
            'prix' => '?????',
            'price' => '?????',
            'niveau' => '???????',
            'level' => '???????',
            'formateur' => '??????',
            'instructor' => '??????',
            'lieu' => '??????',
            'location' => '??????',
            'capacité' => '?????',
            'capacity' => '?????',
            'places disponibles' => '??????? ???????',
            'available spots' => '??????? ???????',
            'prérequis' => '????????? ???????',
            'prerequisites' => '????????? ???????',
            'objectifs' => '???????',
            'objectives' => '???????',
            'programme' => '????????',
            'program' => '????????',
            'certification' => '???????',
            
            // Mots courants
            'oui' => '???',
            'yes' => '???',
            'non' => '??',
            'no' => '??',
            'ou' => '??',
            'or' => '??',
            'et' => '?',
            'and' => '?',
            'de' => '??',
            'of' => '??',
            'par' => '??????',
            'by' => '??????',
            'dans' => '??',
            'in' => '??',
            'à' => '??',
            'at' => '??',
            'sur' => '???',
            'on' => '???',
            'pour' => '??',
            'for' => '??',
            'avec' => '??',
            'with' => '??',
            'sans' => '????',
            'without' => '????',
            'plus' => '????',
            'more' => '????',
            'moins' => '???',
            'less' => '???',
            'tout' => '??',
            'all' => '??',
            'aucun' => '?? ???',
            'none' => '?? ???'
        );
        
        if ($target_lang === 'ar' && isset($auto_translations[$text])) {
            return $auto_translations[$text];
        }
        
        // Traduction inverse AR -> FR
        if ($target_lang === 'fr') {
            $reverse_translations = array_flip($auto_translations);
            if (isset($reverse_translations[$text])) {
                return $reverse_translations[$text];
            }
        }
        
        return false;
    }
    
    /**
     * Logger une mise à jour de traduction
     */
    private function log_translation_update($key, $language, $value) {
        $log = get_option($this->translation_log_option, array());
        $log[] = array(
            'key' => $key,
            'language' => $language,
            'value' => $value,
            'date' => current_time('mysql'),
            'user' => get_current_user_id(),
            'action' => 'update'
        );
        
        // Garder seulement les 1000 dernières entrées
        $log = array_slice($log, -1000);
        update_option($this->translation_log_option, $log);
        
        // Mettre à jour la date de dernière modification
        update_option('tc_last_translation_update', current_time('mysql'));
    }
    
    /**
     * Obtenir la langue actuelle
     */
    private function get_current_language() {
        // Logique de détection de langue (similaire au système précédent)
        if (isset($_GET['lang']) && in_array($_GET['lang'], $this->supported_languages)) {
            return $_GET['lang'];
        }
        
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['tc_language']) && in_array($_SESSION['tc_language'], $this->supported_languages)) {
            return $_SESSION['tc_language'];
        }
        
        return $this->default_language;
    }
    
    /**
     * AJAX: Export des traductions
     */
    public function ajax_export_translations() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Permissions insuffisantes', 'training-center'));
        }
        
        $translations = get_option($this->translations_option, array());
        $detected_strings = get_option($this->detected_strings_option, array());
        
        $export_data = array(
            'translations' => $translations,
            'detected_strings' => $detected_strings,
            'export_date' => current_time('mysql'),
            'site_url' => home_url(),
            'version' => '3.0.0',
            'stats' => $this->get_translation_stats()
        );
        
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="tc-translations-' . date('Y-m-d-H-i-s') . '.json"');
        echo json_encode($export_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * AJAX: Import des traductions
     */
    public function ajax_import_translations() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Permissions insuffisantes', 'training-center'));
        }
        
        if (!isset($_FILES['translation_file'])) {
            wp_send_json_error(__('Aucun fichier sélectionné', 'training-center'));
        }
        
        $file = $_FILES['translation_file'];
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            wp_send_json_error(__('Erreur lors du téléchargement du fichier', 'training-center'));
        }
        
        $file_content = file_get_contents($file['tmp_name']);
        $import_data = json_decode($file_content, true);
        
        if (!$import_data || !isset($import_data['translations'])) {
            wp_send_json_error(__('Fichier de traductions invalide', 'training-center'));
        }
        
        // Sauvegarder les traductions
        if (isset($import_data['translations'])) {
            update_option($this->translations_option, $import_data['translations']);
        }
        
        // Sauvegarder les chaînes détectées si disponibles
        if (isset($import_data['detected_strings'])) {
            $existing_strings = get_option($this->detected_strings_option, array());
            $merged_strings = array_unique(array_merge($existing_strings, $import_data['detected_strings']));
            update_option($this->detected_strings_option, $merged_strings);
        }
        
        wp_send_json_success(__('Import réussi !', 'training-center'));
    }
    
    /**
     * AJAX: Recherche dans les traductions
     */
    public function ajax_search_translations() {
        check_ajax_referer('tc_translation_nonce', 'nonce');
        
        $query = sanitize_text_field($_POST['query']);
        $language = sanitize_text_field($_POST['language']);
        
        $translations = get_option($this->translations_option, array());
        $results = array();
        
        if (isset($translations[$language])) {
            foreach ($translations[$language] as $key => $value) {
                if (stripos($key, $query) !== false || stripos($value, $query) !== false) {
                    $results[$key] = $value;
                }
            }
        }
        
        wp_send_json_success($results);
    }
}

// Initialiser le système
new TrainingCenter_Translation_Admin();