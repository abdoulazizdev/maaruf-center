<?php
/**
 * Fonctions du thème Centre de Formation avec Système de Traduction Intégré
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

// Configuration du thème
function training_center_setup() {
    // Support des fonctionnalités WordPress
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');

    // Tailles d'images personnalisées
    add_image_size('formation-thumbnail', 400, 250, true);
    add_image_size('event-thumbnail', 350, 200, true);
    add_image_size('team-thumbnail', 200, 200, true);
    add_image_size('slider-image', 1200, 500, true);

    // Menus
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'training-center'),
        'footer' => __('Menu Footer', 'training-center'),
    ));
}
add_action('after_setup_theme', 'training_center_setup');

// Enqueue des styles et scripts
function training_center_scripts() {
    wp_enqueue_style('training-center-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('training-center-rtl', get_template_directory_uri() . '/rtl.css', array('training-center-style'), '1.0.0');
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
        array(),
        '6.5.0'
    );
    
    wp_enqueue_script('training-center-main', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);
    
    // Variables pour AJAX
    wp_localize_script('training-center-main', 'training_center_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('training_center_nonce'),
        'current_lang' => get_current_language()
    ));
}
add_action('wp_enqueue_scripts', 'training_center_scripts');

// Inclure les fichiers de fonctions
require_once get_template_directory() . '/includes/absence-functions.php';
require_once get_template_directory() . '/includes/absence-ajax.php';
require_once get_template_directory() . '/includes/absence-widgets.php';

// Inclure les nouveaux systèmes
require_once get_template_directory() . '/includes/student-management-system.php';
require_once get_template_directory() . '/includes/payment-management-system.php';

// Inclure les systèmes d'examen modulaires
require_once get_template_directory() . '/includes/exam-core-system.php';
require_once get_template_directory() . '/includes/exam-grades-system.php';
require_once get_template_directory() . '/includes/exam-convocations-system.php';
require_once get_template_directory() . '/includes/exam-report-cards-system.php';
require_once get_template_directory() . '/includes/exam-schedule-system.php';
require_once get_template_directory() . '/includes/exam-management-coordinator.php';

// Initialiser les systèmes
add_action('init', function() {
    // Initialiser le coordinateur principal qui gère tous les sous-systèmes
    global $exam_management_coordinator;
    if (class_exists('ExamManagementCoordinator')) {
        $exam_management_coordinator = new ExamManagementCoordinator();
    }
});

// Inclusion des customizers
require_once get_template_directory() . '/includes/home-customizer.php';
require_once get_template_directory() . '/includes/footer-customizer.php';
require_once get_template_directory() . '/includes/header-customizer.php';
require_once get_template_directory() . '/inc/customizer-formateur.php';
require_once get_template_directory() . '/inc/customizer-evenement.php';
require_once get_template_directory() . '/inc/customizer-contact.php';
require_once get_template_directory() . '/inc/customizer-search.php';
require_once get_template_directory() . '/inc/customizer-sidebar.php';
require_once get_template_directory() . '/inc/customizer-page-inscription.php';

// Initialiser le système de traduction
add_action('after_setup_theme', function() {
    if (function_exists('init_translation_system')) {
        init_translation_system();
    }
}, 20);
// ============================================================================
// SYSTÈME DE TRADUCTION AVANCÉ
// ============================================================================

// Inclure le système de traduction
require_once get_template_directory() . '/includes/translation-system.php';

/**
 * Fonction principale de traduction avec support de cache
 */
function __tc($text, $lang = null) {
    static $cache = array();
    
    if (!$lang) {
        $lang = get_current_language();
    }
    
    // Vérifier le cache
    $cache_key = $lang . '_' . md5($text);
    if (isset($cache[$cache_key])) {
        return $cache[$cache_key];
    }
    
    // Récupérer depuis la base de données
    global $wpdb;
    $table_name = $wpdb->prefix . 'tc_translations';
    
    $translation = $wpdb->get_var($wpdb->prepare(
        "SELECT translated_text FROM {$table_name} WHERE original_text = %s AND language = %s AND status IN ('translated', 'approved')",
        $text,
        $lang
    ));
    
    $result = $translation ? $translation : $text;
    
    // Mettre en cache
    $cache[$cache_key] = $result;
    
    return $result;
}

/**
 * Fonction de traduction avec echo
 */
function _etc($text, $lang = null) {
    echo __tc($text, $lang);
}

/**
 * Fonction pour obtenir la langue actuelle
 */
function get_current_language() {
    // Vérifier l'URL
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'ar'])) {
        return $_GET['lang'];
    }
    
    // Vérifier la session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['training_center_lang']) && in_array($_SESSION['training_center_lang'], ['fr', 'ar'])) {
        return $_SESSION['training_center_lang'];
    }
    
    // Langue par défaut
    return 'fr';
}

/**
 * Définir la langue actuelle
 */
function set_current_language($lang) {
    if (in_array($lang, ['fr', 'ar'])) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['training_center_lang'] = $lang;
    }
}

/**
 * Obtenir toutes les langues supportées
 */
function get_supported_languages() {
    return array(
        'fr' => array(
            'name' => get_theme_mod('label_lang_fr', 'Français'),
            'native' => 'Français',
            'flag' => 'ðÂÂ«ðÂÂ·', // France
            'direction' => 'ltr'
        ),
        'ar' => array(
            'name' => get_theme_mod('label_lang_ar', 'Ø§ÙÂØ¹Ø±Ø¨ÙÂØ©'),
            'native' => 'Ø§ÙÂØ¹Ø±Ø¨ÙÂØ©',
            'flag' => 'ðÂÂ¸ðÂÂ¦', // Arabie Saoudite ou autre pays arabe
            'direction' => 'rtl'
        ),
        'en' => array(
            'name' => get_theme_mod('label_lang_en', 'English'),
            'native' => 'English',
            'flag' => 'ðÂÂ¬ðÂÂ§', // Royaume-Uni, ou utiliser ðÂÂºðÂÂ¸ pour l’anglais américain
            'direction' => 'ltr'
        )
    );
}


/**
 * Hook pour initialiser les traductions au démarrage de WordPress
 */
add_action('init', function() {
    // Créer les tables si elles n'existent pas
    $translation_system = new TrainingCenterTranslationSystem();
    $translation_system->create_tables();
    
    // Enregistrer la langue actuelle
    $current_lang = get_current_language();
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'ar'])) {
        set_current_language($_GET['lang']);
    }
});

/**
 * Ajouter la classe CSS pour la direction RTL
 */
add_filter('body_class', function($classes) {
    if (get_current_language() === 'ar') {
        $classes[] = 'rtl';
        $classes[] = 'lang-ar';
    } else {
        $classes[] = 'ltr';
        $classes[] = 'lang-fr';
    }
    return $classes;
});

/**
 * Ajouter l'attribut dir pour l'HTML
 */
add_filter('language_attributes', function($output) {
    $lang = get_current_language();
    $languages = get_supported_languages();
    
    if (isset($languages[$lang])) {
        $output .= ' dir="' . $languages[$lang]['direction'] . '"';
        $output .= ' lang="' . $lang . '"';
    }
    
    return $output;
});

// Shortcode pour le sélecteur de langue amélioré
function language_switcher_shortcode($atts = array()) {
    $atts = shortcode_atts(array(
        'style' => 'buttons', // dropdown, buttons, links
        'show_flags' => 'true',
        'show_names' => 'true',
        'class' => ''
    ), $atts);
    
    $current_lang = get_current_language();
    $current_url = home_url($_SERVER['REQUEST_URI']);
    $base_url = remove_query_arg('lang', $current_url);
    $separator = strpos($base_url, '?') !== false ? '&' : '?';
    $languages = get_supported_languages();
    
    $output = '<div class="language-switcher ' . esc_attr($atts['class']) . '">';
    
    if ($atts['style'] === 'dropdown') {
        $output .= '<select class="lang-dropdown" onchange="window.location.href=this.value">';
        
        foreach ($languages as $code => $info) {
            $url = $code === 'fr' ? remove_query_arg('lang', $current_url) : $base_url . $separator . 'lang=' . $code;
            $selected = $current_lang === $code ? 'selected' : '';
            
            $label = '';
            if ($atts['show_flags'] === 'true') $label .= $info['flag'] . ' ';
            if ($atts['show_names'] === 'true') $label .= $info['name'];
            
            $output .= '<option value="' . esc_url($url) . '" ' . $selected . '>' . $label . '</option>';
        }
        
        $output .= '</select>';
    } else {
        foreach ($languages as $code => $info) {
            $url = $code === 'fr' ? remove_query_arg('lang', $current_url) : $base_url . $separator . 'lang=' . $code;
            $is_active = $current_lang === $code;
            $class = $is_active ? 'active' : '';
            
            if ($atts['style'] === 'buttons') {
                $class .= ' lang-button';
            } else {
                $class .= ' lang-link';
            }
            
            $label = '';
            if ($atts['show_flags'] === 'true') $label .= '<span class="flag">' . $info['flag'] . '</span>';
            if ($atts['show_names'] === 'true') $label .= '<span class="name">' . esc_html($info['name']) . '</span>';
            
            $output .= '<a href="' . esc_url($url) . '" class="' . esc_attr($class) . '" data-lang="' . esc_attr($code) . '">' . $label . '</a>';
        }
    }
    
    $output .= '</div>';
    
    return $output;
}
add_shortcode('language_switcher', 'language_switcher_shortcode');

// ============================================================================
// RESTE DU CODE EXISTANT (inchangé)
// ============================================================================

// Fonction utilitaire pour vérifier si une valeur doit être affichée
function tc_should_display($value) {
    return !empty($value) && $value !== '' && $value !== 'N/A' && $value !== 'Non défini';
}

// Types de contenu personnalisés
function create_custom_post_types() {
    // Formation
    register_post_type('formation', array(
        'labels' => array(
            'name' => __('Formations', 'training-center'),
            'singular_name' => __('Formation', 'training-center'),
            'add_new' => __('Ajouter une formation', 'training-center'),
            'add_new_item' => __('Ajouter une nouvelle formation', 'training-center'),
            'edit_item' => __('Modifier la formation', 'training-center'),
            'new_item' => __('Nouvelle formation', 'training-center'),
            'view_item' => __('Voir la formation', 'training-center'),
            'search_items' => __('Rechercher des formations', 'training-center'),
            'not_found' => __('Aucune formation trouvée', 'training-center'),
            'not_found_in_trash' => __('Aucune formation dans la corbeille', 'training-center'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-book-alt',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'formations'),
    ));

    // Formateur
    register_post_type('formateur', array(
        'labels' => array(
            'name' => __('Formateurs', 'training-center'),
            'singular_name' => __('Formateur', 'training-center'),
            'add_new' => __('Ajouter un formateur', 'training-center'),
            'add_new_item' => __('Ajouter un nouveau formateur', 'training-center'),
            'edit_item' => __('Modifier le formateur', 'training-center'),
            'new_item' => __('Nouveau formateur', 'training-center'),
            'view_item' => __('Voir le formateur', 'training-center'),
            'search_items' => __('Rechercher des formateurs', 'training-center'),
            'not_found' => __('Aucun formateur trouvé', 'training-center'),
            'not_found_in_trash' => __('Aucun formateur dans la corbeille', 'training-center'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-groups',
        'supports' => array('title', 'editor', 'thumbnail'),
        'rewrite' => array('slug' => 'formateurs'),
    ));

    // Étudiant
    register_post_type('etudiant', array(
        'labels' => array(
            'name' => __('Étudiants', 'training-center'),
            'singular_name' => __('Étudiant', 'training-center'),
            'add_new' => __('Ajouter un étudiant', 'training-center'),
            'add_new_item' => __('Ajouter un nouvel étudiant', 'training-center'),
            'edit_item' => __('Modifier l\'étudiant', 'training-center'),
            'new_item' => __('Nouvel étudiant', 'training-center'),
            'view_item' => __('Voir l\'étudiant', 'training-center'),
            'search_items' => __('Rechercher des étudiants', 'training-center'),
            'not_found' => __('Aucun étudiant trouvé', 'training-center'),
            'not_found_in_trash' => __('Aucun étudiant dans la corbeille', 'training-center'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-academic-cap',
        'supports' => array('title'),
        'capabilities' => array(
            'edit_post' => 'manage_students',
            'read_post' => 'manage_students',
            'delete_post' => 'manage_students',
            'edit_posts' => 'manage_students',
            'edit_others_posts' => 'manage_students',
            'publish_posts' => 'manage_students',
            'read_private_posts' => 'manage_students',
        ),
    ));

    // Événement
    register_post_type('evenement', array(
        'labels' => array(
            'name' => __('Événements', 'training-center'),
            'singular_name' => __('Événement', 'training-center'),
            'add_new' => __('Ajouter un événement', 'training-center'),
            'add_new_item' => __('Ajouter un nouvel événement', 'training-center'),
            'edit_item' => __('Modifier l\'événement', 'training-center'),
            'new_item' => __('Nouvel événement', 'training-center'),
            'view_item' => __('Voir l\'événement', 'training-center'),
            'search_items' => __('Rechercher des événements', 'training-center'),
            'not_found' => __('Aucun événement trouvé', 'training-center'),
            'not_found_in_trash' => __('Aucun événement dans la corbeille', 'training-center'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'evenements'),
    ));
    
    // Examen
    register_post_type('examen', array(
        'labels' => array(
            'name' => __('Examens', 'training-center'),
            'singular_name' => __('Examen', 'training-center'),
            'add_new' => __('Ajouter un examen', 'training-center'),
            'add_new_item' => __('Ajouter un nouvel examen', 'training-center'),
            'edit_item' => __('Modifier l\'Examen', 'training-center'),
            'new_item' => __('Nouvel examen', 'training-center'),
            'view_item' => __('Voir l\'examen', 'training-center'),
            'search_items' => __('Rechercher des examens', 'training-center'),
            'not_found' => __('Aucun examen trouvé', 'training-center'),
            'not_found_in_trash' => __('Aucun examen dans la corbeille', 'training-center'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-clipboard',
        'supports' => array('title', 'editor'),
        'capabilities' => array(
            'edit_post' => 'manage_students',
            'read_post' => 'manage_students',
            'delete_post' => 'manage_students',
            'edit_posts' => 'manage_students',
            'edit_others_posts' => 'manage_students',
            'publish_posts' => 'manage_students',
            'read_private_posts' => 'manage_students',
        ),
    ));
}
add_action('init', 'create_custom_post_types');

// Taxonomies personnalisées
function create_custom_taxonomies() {
    // Catégories de formation
    register_taxonomy('formation_category', 'formation', array(
        'labels' => array(
            'name' => __('Catégories de Formation', 'training-center'),
            'singular_name' => __('Catégorie de Formation', 'training-center'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'rewrite' => array('slug' => 'categorie-formation'),
    ));

    // Niveaux de formation
    register_taxonomy('formation_level', 'formation', array(
        'labels' => array(
            'name' => __('Niveaux de Formation', 'training-center'),
            'singular_name' => __('Niveau de Formation', 'training-center'),
        ),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'rewrite' => array('slug' => 'niveau-formation'),
    ));

    // Spécialités des formateurs
    register_taxonomy('formateur_specialty', 'formateur', array(
        'labels' => array(
            'name' => __('Spécialités', 'training-center'),
            'singular_name' => __('Spécialité', 'training-center'),
        ),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'rewrite' => array('slug' => 'specialite'),
    ));
}
add_action('init', 'create_custom_taxonomies');

// Champs personnalisés
function add_custom_meta_boxes() {
    // Formation
    add_meta_box('formation_details', __('Détails de la Formation', 'training-center'), 'formation_meta_box_callback', 'formation', 'normal', 'high');
    
    // Formateur
    add_meta_box('formateur_details', __('Informations du Formateur', 'training-center'), 'formateur_meta_box_callback', 'formateur', 'normal', 'high');
    
    // Étudiant
    add_meta_box('etudiant_details', __('Informations de l\'Étudiant', 'training-center'), 'etudiant_meta_box_callback', 'etudiant', 'normal', 'high');
    
    // Événement
    add_meta_box('evenement_details', __('Détails de l\'Événement', 'training-center'), 'evenement_meta_box_callback', 'evenement', 'normal', 'high');
    
    // Examen
    add_meta_box('examen_details', __('Détails de l\'Examen', 'training-center'), 'examen_meta_box_callback', 'examen', 'normal', 'high');
}
add_action('add_meta_boxes', 'add_custom_meta_boxes');

// Callback pour les champs de formation
function formation_meta_box_callback($post) {
    wp_nonce_field('formation_meta_box', 'formation_meta_box_nonce');
    
    $fields = array(
        'duration' => __('Durée', 'training-center'),
        'price' => __('Prix', 'training-center'),
        'level' => __('Niveau', 'training-center'),
        'mode' => __('Mode (Présentiel/Distanciel)', 'training-center'),
        'instructor' => __('Formateur', 'training-center'),
        'schedule' => __('Horaires', 'training-center'),
        'location' => __('Lieu', 'training-center'),
        'group_size' => __('Taille du groupe', 'training-center'),
        'available_spots' => __('Places disponibles', 'training-center'),
        'next_session' => __('Prochaine session', 'training-center'),
        'program' => __('Programme détaillé', 'training-center'),
        'objectives' => __('Objectifs pédagogiques', 'training-center'),
        'prerequisites' => __('Prérequis', 'training-center'),
    );
    
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th scope="row"><label for="' . $key . '">' . $label . '</label></th>';
        echo '<td>';
        
        if ($key === 'instructor') {
            $instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="">Sélectionner un formateur</option>';
            foreach ($instructors as $instructor) {
                $selected = ($value == $instructor->ID) ? 'selected' : '';
                echo '<option value="' . $instructor->ID . '" ' . $selected . '>' . $instructor->post_title . '</option>';
            }
            echo '</select>';
        } elseif (in_array($key, ['program', 'objectives', 'prerequisites'])) {
            echo '<textarea id="' . $key . '" name="' . $key . '" rows="5" style="width: 100%;">' . esc_textarea($value) . '</textarea>';
        } else {
            echo '<input type="text" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        }
        
        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// Callback pour les champs de formateur
function formateur_meta_box_callback($post) {
    wp_nonce_field('formateur_meta_box', 'formateur_meta_box_nonce');
    
    $fields = array(
        'role' => __('Rôle/Poste', 'training-center'),
        'specialty' => __('Spécialité', 'training-center'),
        'experience' => __('Années d\'expérience', 'training-center'),
        'email' => __('Email', 'training-center'),
        'phone' => __('Téléphone', 'training-center'),
        'linkedin' => __('LinkedIn', 'training-center'),
        'website' => __('Site web', 'training-center'),
        'languages' => __('Langues parlées', 'training-center'),
        'availability' => __('Disponibilité', 'training-center'),
        'hourly_rate' => __('Tarif horaire', 'training-center'),
        'bio' => __('Biographie', 'training-center'),
        'education' => __('Formation académique', 'training-center'),
        'certifications' => __('Certifications', 'training-center'),
    );
    
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th scope="row"><label for="' . $key . '">' . $label . '</label></th>';
        echo '<td>';
        
        if ($key === 'availability') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                'disponible' => __('Disponible', 'training-center'),
                'occupe' => __('Occupé', 'training-center'),
                'conge' => __('En congé', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif (in_array($key, ['bio', 'education', 'certifications'])) {
            echo '<textarea id="' . $key . '" name="' . $key . '" rows="5" style="width: 100%;">' . esc_textarea($value) . '</textarea>';
        } else {
            $type = ($key === 'email') ? 'email' : (($key === 'phone') ? 'tel' : 'text');
            echo '<input type="' . $type . '" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        }
        
        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// Callback pour les champs d'étudiant
function etudiant_meta_box_callback($post) {
    wp_nonce_field('etudiant_meta_box', 'etudiant_meta_box_nonce');
    
    $fields = array(
        'email' => __('Email', 'training-center'),
        'phone' => __('Téléphone', 'training-center'),
        'birth_date' => __('Date de naissance', 'training-center'),
        'gender' => __('Genre', 'training-center'),
        'address' => __('Adresse', 'training-center'),
        'formation' => __('Formation', 'training-center'),
        'status' => __('Statut', 'training-center'),
        'registration_date' => __('Date d\'inscription', 'training-center'),
        'start_date' => __('Date de début', 'training-center'),
        'session_preference' => __('Préférence de session', 'training-center'),
        'education_level' => __('Niveau d\'études', 'training-center'),
        'professional_status' => __('Statut professionnel', 'training-center'),
        'motivation' => __('Motivation', 'training-center'),
        'how_did_you_hear' => __('Comment nous avez-vous connu ?', 'training-center'),
    );
    
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th scope="row"><label for="' . $key . '">' . $label . '</label></th>';
        echo '<td>';
        
        if ($key === 'formation') {
            $formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="">Sélectionner une formation</option>';
            foreach ($formations as $formation) {
                $selected = ($value == $formation->ID) ? 'selected' : '';
                echo '<option value="' . $formation->ID . '" ' . $selected . '>' . $formation->post_title . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'status') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                'pending' => __('En attente', 'training-center'),
                'approved' => __('Approuvé', 'training-center'),
                'active' => __('Actif', 'training-center'),
                'completed' => __('Terminé', 'training-center'),
                'rejected' => __('Rejeté', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'gender') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                '' => __('Sélectionner', 'training-center'),
                'male' => __('Homme', 'training-center'),
                'female' => __('Femme', 'training-center'),
                'other' => __('Autre', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif (in_array($key, ['address', 'motivation'])) {
            echo '<textarea id="' . $key . '" name="' . $key . '" rows="3" style="width: 100%;">' . esc_textarea($value) . '</textarea>';
        } elseif (in_array($key, ['birth_date', 'registration_date', 'start_date'])) {
            echo '<input type="date" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        } else {
            $type = ($key === 'email') ? 'email' : (($key === 'phone') ? 'tel' : 'text');
            echo '<input type="' . $type . '" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        }
        
        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// Callback pour les champs d'événement
function evenement_meta_box_callback($post) {
    wp_nonce_field('evenement_meta_box', 'evenement_meta_box_nonce');
    
    $fields = array(
        'event_date' => __('Date de l\'événement', 'training-center'),
        'event_time' => __('Heure de début', 'training-center'),
        'event_end_time' => __('Heure de fin', 'training-center'),
        'event_location' => __('Lieu', 'training-center'),
        'event_address' => __('Adresse complète', 'training-center'),
        'event_capacity' => __('Capacité (nombre de places)', 'training-center'),
        'event_price' => __('Prix', 'training-center'),
        'event_type' => __('Type d\'événement', 'training-center'),
        'event_speaker' => __('Intervenant', 'training-center'),
        'event_registration_required' => __('Inscription requise', 'training-center'),
        'event_registration_deadline' => __('Date limite d\'inscription', 'training-center'),
        'target_audience' => __('Public cible', 'training-center'),
        'materials' => __('Matériel fourni', 'training-center'),
    );
    
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th scope="row"><label for="' . $key . '">' . $label . '</label></th>';
        echo '<td>';
        
        if ($key === 'event_type') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                '' => __('Sélectionner un type', 'training-center'),
                'conference' => __('Conférence', 'training-center'),
                'atelier' => __('Atelier', 'training-center'),
                'seminaire' => __('Séminaire', 'training-center'),
                'webinaire' => __('Webinaire', 'training-center'),
                'formation' => __('Formation', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'event_speaker') {
            $speakers = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="">Sélectionner un intervenant</option>';
            foreach ($speakers as $speaker) {
                $selected = ($value == $speaker->ID) ? 'selected' : '';
                echo '<option value="' . $speaker->ID . '" ' . $selected . '>' . $speaker->post_title . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'event_registration_required') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="1" ' . selected($value, '1', false) . '>' . __('Oui', 'training-center') . '</option>';
            echo '<option value="0" ' . selected($value, '0', false) . '>' . __('Non', 'training-center') . '</option>';
            echo '</select>';
        } elseif (in_array($key, ['event_address', 'target_audience', 'materials'])) {
            echo '<textarea id="' . $key . '" name="' . $key . '" rows="3" style="width: 100%;">' . esc_textarea($value) . '</textarea>';
        } elseif (in_array($key, ['event_date', 'event_registration_deadline'])) {
            echo '<input type="date" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        } elseif (in_array($key, ['event_time', 'event_end_time'])) {
            echo '<input type="time" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        } else {
            echo '<input type="text" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        }
        
        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// Callback pour les champs d'examen
function examen_meta_box_callback($post) {
    wp_nonce_field('examen_meta_box', 'examen_meta_box_nonce');
    
    $fields = array(
        'formation_id' => __('Formation', 'training-center'),
        'subject_id' => __('Matière', 'training-center'),
        'instructor_id' => __('Formateur', 'training-center'),
        'exam_type' => __('Type d\'examen', 'training-center'),
        'exam_date' => __('Date de l\'examen', 'training-center'),
        'exam_time' => __('Heure de l\'examen', 'training-center'),
        'duration' => __('Durée (minutes)', 'training-center'),
        'room' => __('Salle', 'training-center'),
        'session' => __('Session', 'training-center'),
        'status' => __('Statut', 'training-center'),
        'notes' => __('Notes', 'training-center'),
    );
    
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th scope="row"><label for="' . $key . '">' . $label . '</label></th>';
        echo '<td>';
        
        if ($key === 'formation_id') {
            $formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="">' . __('Sélectionner une formation', 'training-center') . '</option>';
            foreach ($formations as $formation) {
                $selected = ($value == $formation->ID) ? 'selected' : '';
                echo '<option value="' . $formation->ID . '" ' . $selected . '>' . $formation->post_title . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'subject_id') {
            $subjects = get_posts(array('post_type' => 'matiere', 'posts_per_page' => -1));
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="">' . __('Sélectionner une matière', 'training-center') . '</option>';
            foreach ($subjects as $subject) {
                $selected = ($value == $subject->ID) ? 'selected' : '';
                echo '<option value="' . $subject->ID . '" ' . $selected . '>' . $subject->post_title . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'instructor_id') {
            $instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            echo '<option value="">' . __('Sélectionner un formateur', 'training-center') . '</option>';
            foreach ($instructors as $instructor) {
                $selected = ($value == $instructor->ID) ? 'selected' : '';
                echo '<option value="' . $instructor->ID . '" ' . $selected . '>' . $instructor->post_title . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'exam_type') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                '' => __('Sélectionner un type', 'training-center'),
                'theoretical' => __('Théorique', 'training-center'),
                'practical' => __('Pratique', 'training-center'),
                'both' => __('Théorique et Pratique', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'session') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                '' => __('Sélectionner une session', 'training-center'),
                'session1' => __('Session 1', 'training-center'),
                'session2' => __('Session 2', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'status') {
            echo '<select id="' . $key . '" name="' . $key . '" style="width: 100%;">';
            $options = array(
                '' => __('Sélectionner un statut', 'training-center'),
                'scheduled' => __('Programmé', 'training-center'),
                'completed' => __('Terminé', 'training-center'),
                'cancelled' => __('Annulé', 'training-center')
            );
            foreach ($options as $option_value => $option_label) {
                $selected = ($value === $option_value) ? 'selected' : '';
                echo '<option value="' . $option_value . '" ' . $selected . '>' . $option_label . '</option>';
            }
            echo '</select>';
        } elseif ($key === 'exam_date') {
            echo '<input type="date" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        } elseif ($key === 'exam_time') {
            echo '<input type="time" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        } elseif ($key === 'duration') {
            echo '<input type="number" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value ?: 120) . '" min="30" max="480" style="width: 100%;" />';
        } elseif ($key === 'notes') {
            echo '<textarea id="' . $key . '" name="' . $key . '" rows="3" style="width: 100%;">' . esc_textarea($value) . '</textarea>';
        } else {
            echo '<input type="text" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" style="width: 100%;" />';
        }
        
        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// Sauvegarde des champs personnalisés
function save_custom_meta_boxes($post_id) {
    // Vérifications de sécurité
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    $post_type = get_post_type($post_id);
    
    // Champs selon le type de contenu
    $fields_by_type = array(
        'formation' => array('duration', 'price', 'level', 'mode', 'instructor', 'schedule', 'location', 'group_size', 'available_spots', 'next_session', 'program', 'objectives', 'prerequisites'),
        'formateur' => array('role', 'specialty', 'experience', 'email', 'phone', 'linkedin', 'website', 'languages', 'availability', 'hourly_rate', 'bio', 'education', 'certifications'),
        'etudiant' => array('email', 'phone', 'birth_date', 'gender', 'address', 'formation', 'status', 'registration_date', 'start_date', 'session_preference', 'education_level', 'professional_status', 'motivation', 'how_did_you_hear'),
        'evenement' => array('event_date', 'event_time', 'event_end_time', 'event_location', 'event_address', 'event_capacity', 'event_price', 'event_type', 'event_speaker', 'event_registration_required', 'event_registration_deadline', 'target_audience', 'materials'),
        'examen' => array('formation_id', 'subject_id', 'instructor_id', 'exam_type', 'exam_date', 'exam_time', 'duration', 'room', 'session', 'status', 'notes')
    );
    
    if (isset($fields_by_type[$post_type])) {
        $nonce_field = $post_type . '_meta_box_nonce';
        $nonce_action = $post_type . '_meta_box';
        
        if (!isset($_POST[$nonce_field]) || !wp_verify_nonce($_POST[$nonce_field], $nonce_action)) {
            return;
        }
        
        foreach ($fields_by_type[$post_type] as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}
add_action('save_post', 'save_custom_meta_boxes');

// Gestion des inscriptions AJAX
function handle_student_registration() {
    // Vérification du nonce
    if (!wp_verify_nonce($_POST['nonce'], 'training_center_nonce')) {
        wp_die('Erreur de sécurité');
    }
    
    // Récupération et validation des données
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $formation = sanitize_text_field($_POST['formation']);
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($formation)) {
        wp_send_json_error(array('message' => __tc('Veuillez remplir tous les champs obligatoires.', get_current_language())));
    }
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => __tc('Adresse email invalide.', get_current_language())));
    }
    
    // Créer l'étudiant
    $student_data = array(
        'post_title' => $first_name . ' ' . $last_name,
        'post_type' => 'etudiant',
        'post_status' => 'publish',
    );
    
    $student_id = wp_insert_post($student_data);
    
    if ($student_id) {
        // Ajouter les métadonnées
        $meta_fields = array(
            'email' => $email,
            'phone' => $phone,
            'formation' => $formation,
            'status' => 'pending',
            'registration_date' => current_time('Y-m-d'),
            'birth_date' => sanitize_text_field($_POST['birth_date']),
            'gender' => sanitize_text_field($_POST['gender']),
            'address' => sanitize_textarea_field($_POST['address']),
            'session_preference' => sanitize_text_field($_POST['session_preference']),
            'start_date' => sanitize_text_field($_POST['start_date']),
            'education_level' => sanitize_text_field($_POST['education_level']),
            'professional_status' => sanitize_text_field($_POST['professional_status']),
            'motivation' => sanitize_textarea_field($_POST['motivation']),
            'how_did_you_hear' => sanitize_text_field($_POST['how_did_you_hear'])
        );
        
        foreach ($meta_fields as $key => $value) {
            if (!empty($value)) {
                update_post_meta($student_id, $key, $value);
            }
        }
        
        wp_send_json_success(array('message' => __tc('Inscription enregistrée avec succès ! Nous vous contacterons bientôt.', get_current_language())));
    } else {
        wp_send_json_error(array('message' => __tc('Erreur lors de l\'enregistrement. Veuillez réessayer.', get_current_language())));
    }
}
add_action('wp_ajax_student_registration', 'handle_student_registration');
add_action('wp_ajax_nopriv_student_registration', 'handle_student_registration');

// Rôles et capacités personnalisés
function add_custom_roles() {
    // Gestionnaire de formation
    add_role('training_manager', __('Gestionnaire de Formation', 'training-center'), array(
        'read' => true,
        'manage_students' => true,
        'manage_instructors' => true,
        'view_reports' => true,
        'generate_certificates' => true,
    ));
    
    // Formateur
    add_role('instructor', __('Formateur', 'training-center'), array(
        'read' => true,
        'edit_posts' => true,
        'upload_files' => true,
    ));
    
    // Étudiant
    add_role('student', __('Étudiant', 'training-center'), array(
        'read' => true,
    ));
    
    // Ajouter les capacités à l'administrateur
    $admin = get_role('administrator');
    $admin->add_cap('manage_students');
    $admin->add_cap('manage_instructors');
    $admin->add_cap('view_reports');
    $admin->add_cap('generate_certificates');
}
add_action('init', 'add_custom_roles');

// Menu d'administration
function training_center_admin_menu() {
    add_menu_page(
        __('Centre de Formation', 'training-center'),
        __('Centre de Formation', 'training-center'),
        'manage_students',
        'training-center-dashboard',
        'training_center_dashboard_page',
        'dashicons-graduation-cap',
        3
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Tableau de Bord', 'training-center'),
        __('Tableau de Bord', 'training-center'),
        'manage_students',
        'training-center-dashboard',
        'training_center_dashboard_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Gestion des Étudiants', 'training-center'),
        __('Étudiants', 'training-center'),
        'manage_students',
        'training-center-students',
        'training_center_students_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Gestion des Absences', 'training-center'),
        __('Absences', 'training-center'),
        'manage_students',
        'training-center-absences',
        'training_center_absences_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Emplois du Temps', 'training-center'),
        __('Emplois du Temps', 'training-center'),
        'manage_students',
        'training-center-schedule',
        'training_center_schedule_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Certificats', 'training-center'),
        __('Certificats', 'training-center'),
        'generate_certificates',
        'training-center-certificates',
        'training_center_certificates_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Paiements', 'training-center'),
        __('Paiements', 'training-center'),
        'manage_students',
        'training-center-payments',
        'training_center_payments_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Gestion des Examens', 'training-center'),
        __('Examens', 'training-center'),
        'manage_students',
        'training-center-exams',
        'training_center_exams_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Rapports', 'training-center'),
        __('Rapports', 'training-center'),
        'view_reports',
        'training-center-reports',
        'training_center_reports_page'
    );
    
    add_submenu_page(
        'training-center-dashboard',
        __('Personnalisation', 'training-center'),
        __('Personnalisation', 'training-center'),
        'manage_options',
        'training-center-customization',
        'training_center_customization_page'
    );
}
add_action('admin_menu', 'training_center_admin_menu');

// Pages d'administration
function training_center_dashboard_page() {
    include get_template_directory() . '/admin/dashboard.php';
}

function training_center_students_page() {
    include get_template_directory() . '/admin/students.php';
}

function training_center_absences_page() {
    include get_template_directory() . '/admin/absences.php';
}

function training_center_schedule_page() {
    include get_template_directory() . '/admin/schedule.php';
}

function training_center_certificates_page() {
    include get_template_directory() . '/admin/certificates.php';
}

function training_center_reports_page() {
    include get_template_directory() . '/admin/reports.php';
}

function training_center_payments_page() {
    include get_template_directory() . '/admin/payments.php';
}

function training_center_exams_page() {
    include get_template_directory() . '/admin/exams-new.php';
}

function training_center_customization_page() {
    include get_template_directory() . '/admin/customization.php';
}

// Widgets
function training_center_widgets_init() {
    register_sidebar(array(
        'name' => __('Sidebar Principal', 'training-center'),
        'id' => 'sidebar-main',
        'description' => __('Widgets pour la sidebar principale', 'training-center'),
        'before_widget' => '<div class="sidebar-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer 1', 'training-center'),
        'id' => 'footer-1',
        'description' => __('Première colonne du footer', 'training-center'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer 2', 'training-center'),
        'id' => 'footer-2',
        'description' => __('Deuxième colonne du footer', 'training-center'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer 3', 'training-center'),
        'id' => 'footer-3',
        'description' => __('Troisième colonne du footer', 'training-center'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'training_center_widgets_init');

// Customizer
function training_center_customize_register($wp_customize) {
    // Section Identité
    $wp_customize->add_section('training_center_identity', array(
        'title' => __('Identité du Centre', 'training-center'),
        'priority' => 30,
    ));
    
    // Nom du centre
    $wp_customize->add_setting('training_center_name', array(
        'default' => __('Centre de Formation', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('training_center_name', array(
        'label' => __('Nom du Centre', 'training-center'),
        'section' => 'training_center_identity',
        'type' => 'text',
    ));
    
    // Slogan
    $wp_customize->add_setting('training_center_tagline', array(
        'default' => __('Développez vos compétences avec nos formations', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('training_center_tagline', array(
        'label' => __('Slogan', 'training-center'),
        'section' => 'training_center_identity',
        'type' => 'text',
    ));
    
    // Logo
    $wp_customize->add_setting('training_center_logo', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'training_center_logo', array(
        'label' => __('Logo', 'training-center'),
        'section' => 'training_center_identity',
    )));
    
    // Section Hero
    $wp_customize->add_section('training_center_hero', array(
        'title' => __('Section Hero', 'training-center'),
        'priority' => 31,
    ));
    
    // Image hero
    $wp_customize->add_setting('training_center_hero_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'training_center_hero_image', array(
        'label' => __('Image Hero', 'training-center'),
        'section' => 'training_center_hero',
    )));
    
    // Texte du bouton hero
    $wp_customize->add_setting('training_center_hero_button_text', array(
        'default' => __('Voir les Formations', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('training_center_hero_button_text', array(
        'label' => __('Texte du Bouton', 'training-center'),
        'section' => 'training_center_hero',
        'type' => 'text',
    ));
    
    // Section Slider
    $wp_customize->add_section('training_center_slider', array(
        'title' => __('Slider d\'Actualités', 'training-center'),
        'priority' => 32,
    ));
    
    // Activer le slider
    $wp_customize->add_setting('training_center_slider_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('training_center_slider_enable', array(
        'label' => __('Activer le Slider', 'training-center'),
        'section' => 'training_center_slider',
        'type' => 'checkbox',
    ));
    
    // Slides (3 slides)
    for ($i = 1; $i <= 3; $i++) {
        // Image du slide
        $wp_customize->add_setting("training_center_slide_{$i}_image", array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "training_center_slide_{$i}_image", array(
            'label' => sprintf(__('Image Slide %d', 'training-center'), $i),
            'section' => 'training_center_slider',
        )));
        
        // Titre du slide
        $wp_customize->add_setting("training_center_slide_{$i}_title", array(
            'default' => sprintf(__('Actualité %d', 'training-center'), $i),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("training_center_slide_{$i}_title", array(
            'label' => sprintf(__('Titre Slide %d', 'training-center'), $i),
            'section' => 'training_center_slider',
            'type' => 'text',
        ));
        
        // Description du slide
        $wp_customize->add_setting("training_center_slide_{$i}_description", array(
            'default' => sprintf(__('Description de l\'actualité %d', 'training-center'), $i),
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        
        $wp_customize->add_control("training_center_slide_{$i}_description", array(
            'label' => sprintf(__('Description Slide %d', 'training-center'), $i),
            'section' => 'training_center_slider',
            'type' => 'textarea',
        ));
        
        // Lien du slide
        $wp_customize->add_setting("training_center_slide_{$i}_link", array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("training_center_slide_{$i}_link", array(
            'label' => sprintf(__('Lien Slide %d', 'training-center'), $i),
            'section' => 'training_center_slider',
            'type' => 'url',
        ));
    }
    
    // Section Pourquoi nous
    $wp_customize->add_section('training_center_why_us', array(
        'title' => __('Pourquoi Nous Choisir', 'training-center'),
        'priority' => 33,
    ));
    
    // Titre de la section
    $wp_customize->add_setting('training_center_why_us_title', array(
        'default' => __('Pourquoi Nous Choisir ?', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('training_center_why_us_title', array(
        'label' => __('Titre de la Section', 'training-center'),
        'section' => 'training_center_why_us',
        'type' => 'text',
    ));
    
    // Sous-titre
    $wp_customize->add_setting('training_center_why_us_subtitle', array(
        'default' => __('Découvrez les avantages de notre centre de formation', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('training_center_why_us_subtitle', array(
        'label' => __('Sous-titre', 'training-center'),
        'section' => 'training_center_why_us',
        'type' => 'text',
    ));
    
    // Avantages (4 avantages)
    for ($i = 1; $i <= 4; $i++) {
        // Icône
        $wp_customize->add_setting("training_center_advantage_{$i}_icon", array(
            'default' => 'ðÂÂÂÂÂÂÂÂÂÂÂÂÂÂÂ',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("training_center_advantage_{$i}_icon", array(
            'label' => sprintf(__('Icône Avantage %d (Emoji)', 'training-center'), $i),
            'section' => 'training_center_why_us',
            'type' => 'text',
        ));
        
        // Titre
        $wp_customize->add_setting("training_center_advantage_{$i}_title", array(
            'default' => sprintf(__('Avantage %d', 'training-center'), $i),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("training_center_advantage_{$i}_title", array(
            'label' => sprintf(__('Titre Avantage %d', 'training-center'), $i),
            'section' => 'training_center_why_us',
            'type' => 'text',
        ));
        
        // Description
        $wp_customize->add_setting("training_center_advantage_{$i}_description", array(
            'default' => sprintf(__('Description de l\'avantage %d', 'training-center'), $i),
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        
        $wp_customize->add_control("training_center_advantage_{$i}_description", array(
            'label' => sprintf(__('Description Avantage %d', 'training-center'), $i),
            'section' => 'training_center_why_us',
            'type' => 'textarea',
        ));
    }
    
    // Section Statistiques
    $wp_customize->add_section('training_center_stats', array(
        'title' => __('Statistiques', 'training-center'),
        'priority' => 34,
    ));
    
    // Activer les statistiques
    $wp_customize->add_setting('training_center_stats_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('training_center_stats_enable', array(
        'label' => __('Afficher les Statistiques', 'training-center'),
        'section' => 'training_center_stats',
        'type' => 'checkbox',
    ));
    
    // Statistiques (4 stats)
    for ($i = 1; $i <= 4; $i++) {
        // Nombre
        $wp_customize->add_setting("training_center_stat_{$i}_number", array(
            'default' => '100+',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("training_center_stat_{$i}_number", array(
            'label' => sprintf(__('Nombre Statistique %d', 'training-center'), $i),
            'section' => 'training_center_stats',
            'type' => 'text',
        ));
        
        // Label
        $wp_customize->add_setting("training_center_stat_{$i}_label", array(
            'default' => sprintf(__('Statistique %d', 'training-center'), $i),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("training_center_stat_{$i}_label", array(
            'label' => sprintf(__('Label Statistique %d', 'training-center'), $i),
            'section' => 'training_center_stats',
            'type' => 'text',
        ));
    }
    
    // Section Couleurs
    $wp_customize->add_section('training_center_colors', array(
        'title' => __('Couleurs', 'training-center'),
        'priority' => 35,
    ));
    
    // Couleur principale
    $wp_customize->add_setting('training_center_primary_color', array(
        'default' => '#1e88e5',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'training_center_primary_color', array(
        'label' => __('Couleur Principale', 'training-center'),
        'section' => 'training_center_colors',
    )));
    
    // Couleur secondaire
    $wp_customize->add_setting('training_center_secondary_color', array(
        'default' => '#0d47a1',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'training_center_secondary_color', array(
        'label' => __('Couleur Secondaire', 'training-center'),
        'section' => 'training_center_colors',
    )));
    
    
     // Section personnalisée pour les langues
    $wp_customize->add_section('language_labels_section', array(
        'title' => __('Libellés des langues', 'training-center'),
        'priority' => 30,
    ));

   // Langue française
    $wp_customize->add_setting('label_lang_fr', array(
        'default' => 'Français',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('label_lang_fr', array(
        'label' => __('Nom de la langue française', 'training-center'),
        'section' => 'language_labels_section',
        'type' => 'text',
    ));
    
    // Langue arabe
    $wp_customize->add_setting('label_lang_ar', array(
        'default' => 'Ø§ÙÂØ¹Ø±Ø¨ÙÂØ©', // Corrigé en UTF-8
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('label_lang_ar', array(
        'label' => __('Nom de la langue arabe', 'training-center'),
        'section' => 'language_labels_section',
        'type' => 'text',
    ));
    
    // Langue anglaise
    $wp_customize->add_setting('label_lang_en', array(
        'default' => 'English',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('label_lang_en', array(
        'label' => __('Nom de la langue anglaise', 'training-center'),
        'section' => 'language_labels_section',
        'type' => 'text',
    ));

}
add_action('customize_register', 'training_center_customize_register');

// CSS personnalisé pour le customizer
function training_center_customizer_css() {
    $primary_color = get_theme_mod('training_center_primary_color', '#1e88e5');
    $secondary_color = get_theme_mod('training_center_secondary_color', '#0d47a1');
    ?>
    <style type="text/css">
        :root {
            --primary-color: <?php echo esc_html($primary_color); ?>;
            --secondary-color: <?php echo esc_html($secondary_color); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'training_center_customizer_css');

// Redirection après connexion selon le rôle
function training_center_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('administrator', $user->roles) || in_array('training_manager', $user->roles)) {
            return admin_url('admin.php?page=training-center-dashboard');
        } elseif (in_array('instructor', $user->roles) || in_array('student', $user->roles)) {
            return home_url('/dashboard/');
        }
    }
    return $redirect_to;
}
add_filter('login_redirect', 'training_center_login_redirect', 10, 3);

// Masquer la barre d'admin pour les étudiants
function training_center_hide_admin_bar($show) {
    if (current_user_can('student')) {
        return false;
    }
    return $show;
}
add_filter('show_admin_bar', 'training_center_hide_admin_bar');

// Gestion des langues dans les URLs
function training_center_init() {
    // Ajouter la langue à l'URL si nécessaire
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'ar'])) {
        $current_lang = $_GET['lang'];
        
        // Stocker la langue dans la session
        if (!session_id()) {
            session_start();
        }
        $_SESSION['training_center_lang'] = $current_lang;
        
        // Ajouter la direction RTL pour l'arabe
        if ($current_lang === 'ar') {
            add_action('wp_head', function() {
                echo '<style>body { direction: rtl; }</style>';
            });
        }
    }
}
add_action('init', 'training_center_init');

// JavaScript pour le slider
function training_center_slider_script() {
    if (is_front_page() && get_theme_mod('training_center_slider_enable', true)) {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.slides-wrapper');
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.nav-dot');
            const prevBtn = document.querySelector('.slider-prev');
            const nextBtn = document.querySelector('.slider-next');
            
            if (!slider || slides.length === 0) return;
            
            let currentSlide = 0;
            const totalSlides = slides.length;
            
            function updateSlider() {
                slider.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                    dot.style.background = index === currentSlide ? 'white' : 'rgba(255,255,255,0.5)';
                });
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            }
            
            function prevSlide() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateSlider();
            }
            
            // Navigation par points
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentSlide = index;
                    updateSlider();
                });
            });
            
            // Navigation par flèches
            if (nextBtn) nextBtn.addEventListener('click', nextSlide);
            if (prevBtn) prevBtn.addEventListener('click', prevSlide);
            
            // Auto-play
            setInterval(nextSlide, 5000);
            
            // Hover effects
            const sliderContainer = document.querySelector('.slider-container');
            if (sliderContainer) {
                sliderContainer.addEventListener('mouseenter', () => {
                    document.querySelector('.slider-prev').style.background = 'rgba(255,255,255,0.8)';
                    document.querySelector('.slider-next').style.background = 'rgba(255,255,255,0.8)';
                });
                
                sliderContainer.addEventListener('mouseleave', () => {
                    document.querySelector('.slider-prev').style.background = 'rgba(255,255,255,0.2)';
                    document.querySelector('.slider-next').style.background = 'rgba(255,255,255,0.2)';
                });
            }
            
            // Initialiser
            updateSlider();
        });
        </script>
        <?php
    }
}
add_action('wp_footer', 'training_center_slider_script');

/**
 * Inclure le customizer de contact
 */
function include_contact_customizer() {
    require_once get_template_directory() . '/inc/customizer-contact.php';
}
add_action('after_setup_theme', 'include_contact_customizer');

/**
 * Inclure le gestionnaire de formulaire de contact
 */
function include_contact_form_handler() {
    require_once get_template_directory() . '/inc/contact-form-handler.php';
}
add_action('after_setup_theme', 'include_contact_form_handler');

/**
 * Ajouter des styles pour le customizer dans l'admin
 */
function contact_customizer_admin_styles() {
    ?>
    <style>
    /* Styles pour le panel principal */
    #accordion-panel-contact_page_panel .accordion-section-title {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        font-weight: 600;
    }
    
    #accordion-panel-contact_page_panel .accordion-section-title:hover,
    #accordion-panel-contact_page_panel .accordion-section-title:focus {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        color: white;
    }
    
    /* Styles pour les sections */
    .customize-control-title {
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .customize-control-description {
        font-style: italic;
        color: #666;
        margin-bottom: 10px;
    }
    
    /* Mise en évidence des contrôles importants */
    #customize-control-contact_page_title .customize-control-title,
    #customize-control-contact_form_title .customize-control-title,
    #customize-control-contact_faq_1_question .customize-control-title,
    #customize-control-contact_faq_2_question .customize-control-title,
    #customize-control-contact_faq_3_question .customize-control-title {
        border-left: 3px solid #0073aa;
        padding-left: 10px;
    }
    
    /* Styles pour les sections de couleurs */
    #accordion-section-contact_colors .customize-control-color {
        margin-bottom: 15px;
    }
    
    /* Amélioration visuelle des textarea */
    .customize-control-textarea textarea {
        min-height: 80px;
    }
    </style>
    <?php
}
add_action('customize_controls_print_styles', 'contact_customizer_admin_styles');

/**
 * Ajouter un préfixe de sélectivité pour les styles du customizer
 */
function contact_customizer_preview_styles() {
    if (is_customize_preview()) {
        ?>
        <style>
        .contact-page {
            position: relative;
        }
        .contact-page::before {
            content: "Mode Prévisualisation - Page de Contact";
            position: fixed;
            top: 32px;
            left: 0;
            right: 0;
            background: #0073aa;
            color: white;
            text-align: center;
            padding: 5px;
            font-size: 12px;
            z-index: 999999;
        }
        </style>
        <?php
    }
}
add_action('wp_head', 'contact_customizer_preview_styles');

/**
 * Enregistrer les scripts pour le formulaire de contact
 */
function enqueue_contact_scripts() {
    // Charger sur toutes les pages pour le debug, puis restreindre
    if (is_page_template('page-contact.php') || is_page('contact') || is_contact_page()) {
        wp_enqueue_script('contact-form', get_template_directory_uri() . '/js/contact-form.js', array('jquery'), '1.0.1', true);
        
        // Variables pour AJAX
        wp_localize_script('contact-form', 'contact_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('contact_form_nonce'),
            'messages' => array(
                'sending' => __('Envoi en cours...', 'textdomain'),
                'success' => __('Message envoyé avec succès !', 'textdomain'),
                'error' => __('Une erreur est survenue.', 'textdomain'),
                'required' => __('Ce champ est obligatoire', 'textdomain'),
                'email_invalid' => __('Email invalide', 'textdomain'),
                'phone_invalid' => __('Numéro de téléphone invalide', 'textdomain')
            )
        ));
    }
}
add_action('wp_enqueue_scripts', 'enqueue_contact_scripts');

/**
 * Fonction utilitaire pour vérifier si on est sur la page de contact
 */
function is_contact_page() {
    return is_page_template('page-contact.php') || (is_page() && get_page_template_slug() == 'page-contact.php');
}

/**
 * Ajouter un menu dans l'admin pour voir les soumissions de contact
 */
function add_contact_submissions_menu() {
    add_menu_page(
        __('Messages de Contact', 'textdomain'),
        __('Messages de Contact', 'textdomain'),
        'manage_options',
        'contact-submissions',
        'display_contact_submissions',
        'dashicons-email-alt',
        30
    );
}
add_action('admin_menu', 'add_contact_submissions_menu');

/**
 * Afficher les soumissions de contact dans l'admin
 */
function display_contact_submissions() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_submissions';
    
    $submissions = $wpdb->get_results("SELECT * FROM $table_name ORDER BY submitted_at DESC LIMIT 50");
    
    ?>
    <div class="wrap">
        <h1><?php _e('Messages de Contact', 'textdomain'); ?></h1>
        
        <?php if (empty($submissions)): ?>
            <p><?php _e('Aucun message reçu pour le moment.', 'textdomain'); ?></p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Date', 'textdomain'); ?></th>
                        <th><?php _e('Nom', 'textdomain'); ?></th>
                        <th><?php _e('Email', 'textdomain'); ?></th>
                        <th><?php _e('Sujet', 'textdomain'); ?></th>
                        <th><?php _e('Message', 'textdomain'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($submissions as $submission): ?>
                    <tr>
                        <td><?php echo esc_html(mysql2date('d/m/Y H:i', $submission->submitted_at)); ?></td>
                        <td><?php echo esc_html($submission->name); ?></td>
                        <td><a href="mailto:<?php echo esc_attr($submission->email); ?>"><?php echo esc_html($submission->email); ?></a></td>
                        <td><?php echo esc_html($submission->subject); ?></td>
                        <td><?php echo esc_html(wp_trim_words($submission->message, 20)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}

// Solution 1: Intercepter la requête avant qu'elle soit traitée
add_action('parse_request', 'handle_inscription_formation_request');
function handle_inscription_formation_request($wp) {
    // Vérifier si l'URL contient inscription et formation
    if (isset($wp->query_vars['pagename']) && $wp->query_vars['pagename'] === 'inscription' && isset($_GET['formation'])) {
        // Forcer l'affichage de la page inscription
        $wp->query_vars = array(
            'pagename' => 'inscription',
            'page' => '',
            'name' => 'inscription'
        );
    }
}

// Solution 2: Hook très précoce pour empêcher l'interférence
add_action('init', 'prevent_formation_interference', 1);
function prevent_formation_interference() {
    if (isset($_GET['formation']) && strpos($_SERVER['REQUEST_URI'], '/inscription') !== false) {
        // Supprimer temporairement le paramètre formation de la requête WordPress
        add_filter('request', function($query_vars) {
            if (isset($query_vars['formation'])) {
                unset($query_vars['formation']);
            }
            // Forcer la page inscription
            $query_vars['pagename'] = 'inscription';
            return $query_vars;
        });
    }
}

// Solution 3: Redirection si nécessaire
add_action('template_redirect', 'fix_inscription_404');
function fix_inscription_404() {
    global $wp_query;
    
    // Si on a une 404 et que l'URL contient inscription avec formation
    if (is_404() && isset($_GET['formation']) && strpos($_SERVER['REQUEST_URI'], '/inscription') !== false) {
        // Récupérer la page d'inscription
        $inscription_page = get_page_by_path('inscription');
        
        if ($inscription_page) {
            // Réinitialiser la requête
            $wp_query = new WP_Query(array(
                'page_id' => $inscription_page->ID
            ));
            
            // Définir les flags corrects
            $wp_query->is_page = true;
            $wp_query->is_singular = true;
            $wp_query->is_404 = false;
            $wp_query->is_home = false;
            $wp_query->is_front_page = false;
            
            // Définir le post global
            global $post;
            $post = $inscription_page;
            setup_postdata($post);
            
            status_header(200);
        }
    }
}

// Solution 4: Utiliser un nom de paramètre différent
add_action('wp_loaded', 'handle_formation_param_redirect');
function handle_formation_param_redirect() {
    // Si on accède à inscription avec le paramètre formation, rediriger vers un paramètre sûr
    if (isset($_GET['formation']) && strpos($_SERVER['REQUEST_URI'], '/inscription') !== false) {
        $formation_id = intval($_GET['formation']);
        if ($formation_id > 0) {
            // Rediriger vers un paramètre qui ne cause pas de conflit
            $new_url = remove_query_arg('formation');
            $new_url = add_query_arg('f_id', $formation_id, $new_url);
            
            // Seulement rediriger si ce n'est pas déjà le bon paramètre
            if (!isset($_GET['f_id'])) {
                wp_redirect($new_url, 301);
                exit;
            }
        }
    }
}

/**
 * Fonction helper pour récupérer les textes personnalisés avec support multilingue
 */
function get_inscription_customizer_text($setting_name, $default = '') {
    $value = get_theme_mod($setting_name, $default);
    
    // Si une fonction de traduction existe, l'utiliser
    if (function_exists('__tc')) {
        return __tc($value, get_current_language());
    }
    
    return $value;
}

/**
 * Enqueue Font Awesome
 */
add_action('wp_enqueue_scripts', 'enqueue_font_awesome');
function enqueue_font_awesome() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
}

/**
 * Améliorer la recherche WordPress
 */
add_action('pre_get_posts', 'improve_search_query');
function improve_search_query($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        // Inclure tous les types de posts publics dans les résultats de recherche
        $public_post_types = get_post_types(array('public' => true), 'names');
        $query->set('post_type', array_values($public_post_types));
        
        // Gérer le tri personnalisé
        if (isset($_GET['orderby'])) {
            switch ($_GET['orderby']) {
                case 'date':
                    $query->set('orderby', 'date');
                    $query->set('order', 'DESC');
                    break;
                case 'title':
                    $query->set('orderby', 'title');
                    $query->set('order', 'ASC');
                    break;
                case 'modified':
                    $query->set('orderby', 'modified');
                    $query->set('order', 'DESC');
                    break;
                case 'relevance':
                default:
                    $query->set('orderby', 'relevance');
                    break;
            }
        }
        
        // Gérer le filtrage par type de contenu
        if (isset($_GET['post_type']) && !empty($_GET['post_type'])) {
            $post_type = sanitize_text_field($_GET['post_type']);
            if (post_type_exists($post_type)) {
                $query->set('post_type', $post_type);
            }
        }
    }
}

/**
 * Ajouter un compteur de vues pour les posts populaires
 */
add_action('wp_head', 'track_post_views');
function track_post_views() {
    if (is_single()) {
        global $post;
        $post_id = $post->ID;
        $count = get_post_meta($post_id, 'post_views_count', true);
        $count = $count ? $count + 1 : 1;
        update_post_meta($post_id, 'post_views_count', $count);
    }
}

/**
 * Fonction pour mettre en évidence les termes de recherche
 */
function highlight_search_terms($text, $search_terms) {
    if (empty($search_terms)) return $text;
    
    $terms = explode(' ', $search_terms);
    foreach ($terms as $term) {
        if (strlen($term) > 2) {
            $text = preg_replace('/(' . preg_quote($term, '/') . ')/i', '<mark style="background: #fef08a; padding: 2px 4px; border-radius: 3px; font-weight: 600;">$1</mark>', $text);
        }
    }
    return $text;
}

/**
 * Ajouter le support pour tous les types de posts dans la recherche
 */
add_filter('posts_search', 'extend_search_to_custom_fields', 20, 2);
function extend_search_to_custom_fields($search, $wp_query) {
    global $wpdb;

    if (empty($search) || !$wp_query->is_search()) {
        return $search;
    }

    $search_term = $wp_query->get('s');
    if (empty($search_term)) {
        return $search;
    }

    // Recherche dans les métadonnées personnalisées
    $meta_search = " OR EXISTS (
        SELECT * FROM {$wpdb->postmeta} 
        WHERE {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
        AND {$wpdb->postmeta}.meta_value LIKE '%{$search_term}%'
    )";

    $search = preg_replace('/\)\s*$/', $meta_search . ')', $search);

    return $search;
}

/**
 * Configuration des types de contenu pour la recherche
 */
function get_content_type_config($post_type) {
    $configs = array(
        // Types éducatifs
        'formation' => array('icon' => 'fas fa-graduation-cap', 'color' => '#3b82f6', 'label' => 'Formation'),
        'cours' => array('icon' => 'fas fa-book-open', 'color' => '#8b5cf6', 'label' => 'Cours'),
        'module' => array('icon' => 'fas fa-puzzle-piece', 'color' => '#06b6d4', 'label' => 'Module'),
        'certification' => array('icon' => 'fas fa-certificate', 'color' => '#f59e0b', 'label' => 'Certification'),
        'diplome' => array('icon' => 'fas fa-medal', 'color' => '#eab308', 'label' => 'Diplôme'),
        
        // Types de personnes
        'formateur' => array('icon' => 'fas fa-chalkboard-teacher', 'color' => '#10b981', 'label' => 'Formateur'),
        'etudiant' => array('icon' => 'fas fa-user-graduate', 'color' => '#6366f1', 'label' => 'Étudiant'),
        'equipe' => array('icon' => 'fas fa-users', 'color' => '#8b5cf6', 'label' => 'Équipe'),
        'staff' => array('icon' => 'fas fa-id-badge', 'color' => '#64748b', 'label' => 'Staff'),
        
        // Types d'événements
        'event' => array('icon' => 'fas fa-calendar-alt', 'color' => '#ef4444', 'label' => 'Événement'),
        'evenement' => array('icon' => 'fas fa-calendar-alt', 'color' => '#ef4444', 'label' => 'Événement'),
        'conference' => array('icon' => 'fas fa-microphone', 'color' => '#dc2626', 'label' => 'Conférence'),
        'webinaire' => array('icon' => 'fas fa-video', 'color' => '#7c3aed', 'label' => 'Webinaire'),
        'atelier' => array('icon' => 'fas fa-tools', 'color' => '#059669', 'label' => 'Atelier'),
        
        // Types institutionnels
        'etablissement' => array('icon' => 'fas fa-university', 'color' => '#1f2937', 'label' => 'Établissement'),
        'campus' => array('icon' => 'fas fa-building', 'color' => '#374151', 'label' => 'Campus'),
        'laboratoire' => array('icon' => 'fas fa-flask', 'color' => '#0891b2', 'label' => 'Laboratoire'),
        'bibliotheque' => array('icon' => 'fas fa-book', 'color' => '#7c2d12', 'label' => 'Bibliothèque'),
        'service' => array('icon' => 'fas fa-cogs', 'color' => '#6b7280', 'label' => 'Service'),
        'administration' => array('icon' => 'fas fa-clipboard-list', 'color' => '#4b5563', 'label' => 'Administration'),
        'partenaire' => array('icon' => 'fas fa-handshake', 'color' => '#059669', 'label' => 'Partenaire'),
        
        // Types de contenu
        'post' => array('icon' => 'fas fa-newspaper', 'color' => '#6b7280', 'label' => 'Article'),
        'page' => array('icon' => 'fas fa-file-alt', 'color' => '#64748b', 'label' => 'Page'),
        'blog' => array('icon' => 'fas fa-blog', 'color' => '#7c3aed', 'label' => 'Blog'),
        'actualite' => array('icon' => 'fas fa-rss', 'color' => '#dc2626', 'label' => 'Actualité'),
        'annonce' => array('icon' => 'fas fa-bullhorn', 'color' => '#f59e0b', 'label' => 'Annonce'),
        'document' => array('icon' => 'fas fa-file-pdf', 'color' => '#dc2626', 'label' => 'Document'),
        'ressource' => array('icon' => 'fas fa-folder-open', 'color' => '#0891b2', 'label' => 'Ressource'),
        'guide' => array('icon' => 'fas fa-map', 'color' => '#059669', 'label' => 'Guide'),
        'tutoriel' => array('icon' => 'fas fa-play-circle', 'color' => '#7c3aed', 'label' => 'Tutoriel'),
        'manuel' => array('icon' => 'fas fa-book', 'color' => '#1f2937', 'label' => 'Manuel'),
        'video' => array('icon' => 'fas fa-video', 'color' => '#dc2626', 'label' => 'Vidéo'),
        'galerie' => array('icon' => 'fas fa-images', 'color' => '#7c3aed', 'label' => 'Galerie'),
        'portfolio' => array('icon' => 'fas fa-briefcase', 'color' => '#374151', 'label' => 'Portfolio'),
        'projet' => array('icon' => 'fas fa-project-diagram', 'color' => '#0891b2', 'label' => 'Projet'),
        
        // Types professionnels
        'emploi' => array('icon' => 'fas fa-briefcase', 'color' => '#059669', 'label' => 'Emploi'),
        'stage' => array('icon' => 'fas fa-user-tie', 'color' => '#7c3aed', 'label' => 'Stage'),
        'offre' => array('icon' => 'fas fa-handshake', 'color' => '#0891b2', 'label' => 'Offre'),
        'bourse' => array('icon' => 'fas fa-money-bill-wave', 'color' => '#059669', 'label' => 'Bourse'),
        'financement' => array('icon' => 'fas fa-coins', 'color' => '#f59e0b', 'label' => 'Financement'),
        'rapport' => array('icon' => 'fas fa-chart-line', 'color' => '#6b7280', 'label' => 'Rapport'),
        'evaluation' => array('icon' => 'fas fa-star', 'color' => '#f59e0b', 'label' => 'Évaluation'),
        'resultat' => array('icon' => 'fas fa-trophy', 'color' => '#eab308', 'label' => 'Résultat'),
        'planning' => array('icon' => 'fas fa-calendar', 'color' => '#6366f1', 'label' => 'Planning'),
    );
    
    // Configuration par défaut
    $default = array('icon' => 'fas fa-file', 'color' => '#6b7280', 'label' => ucfirst($post_type));
    
    
// ============================================================================
// INCLUSION DES MODULES D'EXAMENS
// ============================================================================

require_once get_template_directory() . '/includes/exam-core-system.php';
require_once get_template_directory() . '/includes/exam-grades-system.php';
require_once get_template_directory() . '/includes/exam-convocations-system.php';
require_once get_template_directory() . '/includes/exam-report-cards-system.php';
require_once get_template_directory() . '/includes/exam-schedule-system.php';
require_once get_template_directory() . '/includes/exam-management-coordinator.php';

// Initialiser le coordinateur des examens
global $exam_management_coordinator;
if (!$exam_management_coordinator) {
    $exam_management_coordinator = new ExamManagementCoordinator();
}

// Initialiser les systèmes globaux
global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
       $exam_report_cards_system, $exam_schedule_system;

if (!$exam_core_system) {
    $exam_core_system = new ExamCoreSystem();
}
if (!$exam_grades_system) {
    $exam_grades_system = new ExamGradesSystem();
}
if (!$exam_convocations_system) {
    $exam_convocations_system = new ExamConvocationsSystem();
}
if (!$exam_report_cards_system) {
    $exam_report_cards_system = new ExamReportCardsSystem();
}
if (!$exam_schedule_system) {
    $exam_schedule_system = new ExamScheduleSystem();
}

return isset($configs[$post_type]) ? $configs[$post_type] : $default;
}

/**
 * Obtenir les métadonnées spécifiques selon le type de contenu
 */
function get_content_metadata($post_id, $post_type) {
    $metadata = array();
    
    switch ($post_type) {
        case 'formation':
            $duration = get_post_meta($post_id, 'formation_duration', true);
            $level = get_post_meta($post_id, 'formation_level', true);
            $price = get_post_meta($post_id, 'formation_price', true);
            $capacity = get_post_meta($post_id, 'formation_capacity', true);
            $start_date = get_post_meta($post_id, 'formation_start_date', true);
            
            if ($duration) $metadata[] = array('icon' => 'fas fa-clock', 'label' => 'Durée', 'value' => $duration);
            if ($level) $metadata[] = array('icon' => 'fas fa-signal', 'label' => 'Niveau', 'value' => $level);
            if ($price) $metadata[] = array('icon' => 'fas fa-euro-sign', 'label' => 'Prix', 'value' => $price . '€');
            if ($capacity) $metadata[] = array('icon' => 'fas fa-users', 'label' => 'Places', 'value' => $capacity);
            if ($start_date) $metadata[] = array('icon' => 'fas fa-calendar-start', 'label' => 'Début', 'value' => date('d/m/Y', strtotime($start_date)));
            break;
            
        case 'formateur':
            $specialty = get_post_meta($post_id, 'formateur_specialty', true);
            $experience = get_post_meta($post_id, 'formateur_experience', true);
            $email = get_post_meta($post_id, 'formateur_email', true);
            $phone = get_post_meta($post_id, 'formateur_phone', true);
            
            if ($specialty) $metadata[] = array('icon' => 'fas fa-star', 'label' => 'Spécialité', 'value' => $specialty);
            if ($experience) $metadata[] = array('icon' => 'fas fa-calendar', 'label' => 'Expérience', 'value' => $experience . ' ans');
            if ($email) $metadata[] = array('icon' => 'fas fa-envelope', 'label' => 'Email', 'value' => $email);
            if ($phone) $metadata[] = array('icon' => 'fas fa-phone', 'label' => 'Téléphone', 'value' => $phone);
            break;
            
        case 'etudiant':
            $promotion = get_post_meta($post_id, 'etudiant_promotion', true);
            $filiere = get_post_meta($post_id, 'etudiant_filiere', true);
            $niveau = get_post_meta($post_id, 'etudiant_niveau', true);
            $statut = get_post_meta($post_id, 'etudiant_statut', true);
            
            if ($promotion) $metadata[] = array('icon' => 'fas fa-graduation-cap', 'label' => 'Promotion', 'value' => $promotion);
            if ($filiere) $metadata[] = array('icon' => 'fas fa-stream', 'label' => 'Filière', 'value' => $filiere);
            if ($niveau) $metadata[] = array('icon' => 'fas fa-layer-group', 'label' => 'Niveau', 'value' => $niveau);
            if ($statut) $metadata[] = array('icon' => 'fas fa-info-circle', 'label' => 'Statut', 'value' => $statut);
            break;
            
        case 'event':
        case 'evenement':
            $event_date = get_post_meta($post_id, 'event_date', true);
            $event_time = get_post_meta($post_id, 'event_time', true);
            $event_location = get_post_meta($post_id, 'event_location', true);
            $event_organizer = get_post_meta($post_id, 'event_organizer', true);
            $event_price = get_post_meta($post_id, 'event_price', true);
            
            if ($event_date) $metadata[] = array('icon' => 'fas fa-calendar', 'label' => 'Date', 'value' => date('d/m/Y', strtotime($event_date)));
            if ($event_time) $metadata[] = array('icon' => 'fas fa-clock', 'label' => 'Heure', 'value' => $event_time);
            if ($event_location) $metadata[] = array('icon' => 'fas fa-map-marker-alt', 'label' => 'Lieu', 'value' => $event_location);
            if ($event_organizer) $metadata[] = array('icon' => 'fas fa-user', 'label' => 'Organisateur', 'value' => $event_organizer);
            if ($event_price) $metadata[] = array('icon' => 'fas fa-euro-sign', 'label' => 'Prix', 'value' => $event_price . '€');
            break;
            
        case 'emploi':
            $company = get_post_meta($post_id, 'emploi_company', true);
            $contract_type = get_post_meta($post_id, 'emploi_contract_type', true);
            $salary = get_post_meta($post_id, 'emploi_salary', true);
            $location = get_post_meta($post_id, 'emploi_location', true);
            
            if ($company) $metadata[] = array('icon' => 'fas fa-building', 'label' => 'Entreprise', 'value' => $company);
            if ($contract_type) $metadata[] = array('icon' => 'fas fa-file-contract', 'label' => 'Contrat', 'value' => $contract_type);
            if ($salary) $metadata[] = array('icon' => 'fas fa-euro-sign', 'label' => 'Salaire', 'value' => $salary);
            if ($location) $metadata[] = array('icon' => 'fas fa-map-marker-alt', 'label' => 'Lieu', 'value' => $location);
            break;
            
        default:
            // Métadonnées génériques
            $author = get_the_author_meta('display_name', get_post_field('post_author', $post_id));
            $date = get_the_date('d/m/Y', $post_id);
            $comments_count = get_comments_number($post_id);
            
            if ($author) $metadata[] = array('icon' => 'fas fa-user', 'label' => 'Auteur', 'value' => $author);
            if ($date) $metadata[] = array('icon' => 'fas fa-calendar', 'label' => 'Date', 'value' => $date);
            if ($comments_count > 0) $metadata[] = array('icon' => 'fas fa-comments', 'label' => 'Commentaires', 'value' => $comments_count);
            break;
    }
    
    return $metadata;
}