<?php
// Ajouter ces fonctions dans votre fichier functions.php

// Enregistrer les styles du sidebar
function enqueue_sidebar_styles() {
    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    wp_enqueue_style('sidebar-styles', get_template_directory_uri() . '/assets/css/sidebar-styles.css', array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'enqueue_sidebar_styles');

// Enregistrer la zone de widget pour le sidebar
function register_sidebar_widgets() {
    register_sidebar(array(
        'name'          => __('Sidebar Principal', 'textdomain'),
        'id'            => 'sidebar-main',
        'description'   => __('Zone de widgets pour le sidebar principal', 'textdomain'),
        'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="widget-header"><h3 class="widget-title">',
        'after_title'   => '</h3></div>',
    ));
}
add_action('widgets_init', 'register_sidebar_widgets');

// Ajouter le support pour les types de post personnalisï¿½s (ï¿½vï¿½nements)
function create_event_post_type() {
    register_post_type('evenement', array(
        'labels' => array(
            'name' => __('ï¿½vï¿½nements'),
            'singular_name' => __('ï¿½vï¿½nement'),
            'add_new' => __('Ajouter un ï¿½vï¿½nement'),
            'add_new_item' => __('Ajouter un nouvel ï¿½vï¿½nement'),
            'edit_item' => __('Modifier l\'ï¿½vï¿½nement'),
            'new_item' => __('Nouvel ï¿½vï¿½nement'),
            'view_item' => __('Voir l\'ï¿½vï¿½nement'),
            'search_items' => __('Rechercher des ï¿½vï¿½nements'),
            'not_found' => __('Aucun ï¿½vï¿½nement trouvï¿½'),
            'not_found_in_trash' => __('Aucun ï¿½vï¿½nement dans la corbeille'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'evenements'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-calendar-alt',
    ));
}
add_action('init', 'create_event_post_type');

// Ajouter les champs personnalisï¿½s pour les ï¿½vï¿½nements
function add_event_meta_boxes() {
    add_meta_box(
        'event_details',
        __('Dï¿½tails de l\'ï¿½vï¿½nement'),
        'event_details_callback',
        'evenement',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_event_meta_boxes');

function event_details_callback($post) {
    wp_nonce_field(basename(__FILE__), 'event_nonce');
    
    $event_date = get_post_meta($post->ID, 'event_date', true);
    $event_time = get_post_meta($post->ID, 'event_time', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="event_date">Date de l\'ï¿½vï¿½nement</label></th>';
    echo '<td><input type="date" id="event_date" name="event_date" value="' . esc_attr($event_date) . '" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="event_time">Heure de l\'ï¿½vï¿½nement</label></th>';
    echo '<td><input type="time" id="event_time" name="event_time" value="' . esc_attr($event_time) . '" /></td>';
    echo '</tr>';
    echo '</table>';
}

// Sauvegarder les champs personnalisï¿½s
function save_event_meta($post_id) {
    if (!isset($_POST['event_nonce']) || !wp_verify_nonce($_POST['event_nonce'], basename(__FILE__))) {
        return $post_id;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return $post_id;
    }
    
    if (isset($_POST['event_date'])) {
        update_post_meta($post_id, 'event_date', sanitize_text_field($_POST['event_date']));
    }
    
    if (isset($_POST['event_time'])) {
        update_post_meta($post_id, 'event_time', sanitize_text_field($_POST['event_time']));
    }
}
add_action('save_post', 'save_event_meta');

// Fonction pour gï¿½rer les traductions (si vous n'avez pas dï¿½jï¿½ cette fonction)
if (!function_exists('__tc')) {
    function __tc($text, $language = 'fr') {
        // Implï¿½mentation basique - vous devriez adapter selon votre systï¿½me de traduction
        return $text;
    }
}

// Fonction pour obtenir la langue courante (si vous n'avez pas dï¿½jï¿½ cette fonction)
if (!function_exists('get_current_language')) {
    function get_current_language() {
        return 'fr'; // Retourne 'fr' par dï¿½faut
    }
}

// Ajouter un script pour les animations et interactions
function enqueue_sidebar_scripts() {
    wp_enqueue_script('sidebar-interactions', get_template_directory_uri() . '/sidebar-interactions.js', array('jquery'), '1.0.0', true);
    
    // Enqueue script pour le Customizer
    if (is_customize_preview()) {
        wp_enqueue_script('customizer-controls', get_template_directory_uri() . '/assets/js/customizer-sidebar-controls.js', array('jquery', 'customize-preview'), '1.0.0', true);
    }
}
add_action('wp_enqueue_scripts', 'enqueue_sidebar_scripts');

// Ajouter les options de personnalisation du sidebar dans le Customizer
function sidebar_customize_register($wp_customize) {
    
    // Section principale du sidebar
    $wp_customize->add_section('sidebar_settings', array(
        'title'    => __('Sidebar Configuration'),
        'priority' => 120,
    ));
    
    // === WIDGET INSCRIPTION ===
    $wp_customize->add_setting('sidebar_show_registration', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_show_registration', array(
        'label'   => __('Afficher le widget d\'inscription'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_registration_title', array(
        'default'           => 'Inscription',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_registration_title', array(
        'label'   => __('Titre du widget inscription'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_registration_icon', array(
        'default'           => 'fa-graduation-cap',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_registration_icon', array(
        'label'       => __('Icï¿½ne du widget inscription (Font Awesome)'),
        'section'     => 'sidebar_settings',
        'type'        => 'text',
        'description' => __('Ex: fa-graduation-cap, fa-user-plus, fa-edit'),
    ));
    
    // Champs du formulaire
    $wp_customize->add_setting('sidebar_form_name_placeholder', array(
        'default'           => 'Nom complet',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_form_name_placeholder', array(
        'label'   => __('Placeholder champ nom'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_form_email_placeholder', array(
        'default'           => 'Email',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_form_email_placeholder', array(
        'label'   => __('Placeholder champ email'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_form_button_text', array(
        'default'           => 'S\'inscrire Maintenant',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_form_button_text', array(
        'label'   => __('Texte du bouton d\'inscription'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    // === WIDGET COURS ===
    $wp_customize->add_setting('sidebar_show_courses', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_show_courses', array(
        'label'   => __('Afficher le widget cours'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_courses_title', array(
        'default'           => 'Cours Proposï¿½s',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_courses_title', array(
        'label'   => __('Titre du widget cours'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_courses_icon', array(
        'default'           => 'fa-book',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_courses_icon', array(
        'label'   => __('Icï¿½ne du widget cours'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    // === WIDGET CERTIFICAT ===
    $wp_customize->add_setting('sidebar_show_certificate', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_show_certificate', array(
        'label'   => __('Afficher le widget certificat'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_certificate_title', array(
        'default'           => 'CERTIFICAT',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_certificate_title', array(
        'label'   => __('Titre du certificat'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_certificate_subtitle', array(
        'default'           => 'DE FORMATION',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_certificate_subtitle', array(
        'label'   => __('Sous-titre du certificat'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_certificate_description', array(
        'default'           => 'Certification reconnue par l\'industrie',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_certificate_description', array(
        'label'   => __('Description du certificat'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_certificate_icon', array(
        'default'           => 'fa-medal',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_certificate_icon', array(
        'label'   => __('Icï¿½ne du certificat'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    // === WIDGET ï¿½Vï¿½NEMENTS ===
    $wp_customize->add_setting('sidebar_show_events', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_show_events', array(
        'label'   => __('Afficher le widget ï¿½vï¿½nements'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_events_title', array(
        'default'           => 'Prochains ï¿½vï¿½nements',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_events_title', array(
        'label'   => __('Titre du widget ï¿½vï¿½nements'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_events_icon', array(
        'default'           => 'fa-calendar-alt',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_events_icon', array(
        'label'   => __('Icï¿½ne du widget ï¿½vï¿½nements'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_events_count', array(
        'default'           => 3,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('sidebar_events_count', array(
        'label'   => __('Nombre d\'ï¿½vï¿½nements ï¿½ afficher'),
        'section' => 'sidebar_settings',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 10,
        ),
    ));
    
    // === WIDGET CONTACT ===
    $wp_customize->add_setting('sidebar_show_contact', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_show_contact', array(
        'label'   => __('Afficher le widget contact'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_contact_title', array(
        'default'           => 'Contact Rapide',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_contact_title', array(
        'label'   => __('Titre du widget contact'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    // Tï¿½lï¿½phone
    $wp_customize->add_setting('sidebar_contact_show_phone', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_contact_show_phone', array(
        'label'   => __('Afficher le tï¿½lï¿½phone'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_contact_phone_number', array(
        'default'           => '+33123456789',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_contact_phone_number', array(
        'label'   => __('Numï¿½ro de tï¿½lï¿½phone (format lien)'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('sidebar_contact_phone_display', array(
        'default'           => '+33 1 23 45 67 89',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sidebar_contact_phone_display', array(
        'label'   => __('Numï¿½ro de tï¿½lï¿½phone (affichage)'),
        'section' => 'sidebar_settings',
        'type'    => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('sidebar_contact_show_email', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_contact_show_email', array(
        'label'   => __('Afficher l\'email'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_contact_email', array(
        'default'           => 'contact@centreformation.fr',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('sidebar_contact_email', array(
        'label'   => __('Adresse email'),
        'section' => 'sidebar_settings',
        'type'    => 'email',
    ));
    
    // Adresse
    $wp_customize->add_setting('sidebar_contact_show_address', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('sidebar_contact_show_address', array(
        'label'   => __('Afficher l\'adresse'),
        'section' => 'sidebar_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('sidebar_contact_address', array(
        'default'           => "123 Rue de la Formation\n75001 Paris, France",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('sidebar_contact_address', array(
        'label'   => __('Adresse complï¿½te'),
        'section' => 'sidebar_settings',
        'type'    => 'textarea',
    ));
    
    // === COULEURS ET STYLES ===
    $wp_customize->add_section('sidebar_colors', array(
        'title'    => __('Sidebar - Couleurs'),
        'priority' => 121,
    ));
    
    $wp_customize->add_setting('sidebar_primary_color', array(
        'default'           => '#667eea',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'sidebar_primary_color', array(
        'label'   => __('Couleur principale'),
        'section' => 'sidebar_colors',
    )));
    
    $wp_customize->add_setting('sidebar_secondary_color', array(
        'default'           => '#764ba2',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'sidebar_secondary_color', array(
        'label'   => __('Couleur secondaire'),
        'section' => 'sidebar_colors',
    )));
}
add_action('customize_register', 'sidebar_customize_register');

// Ajouter les variables CSS personnalisï¿½es
/*
function sidebar_custom_css() {
    $primary_color = get_theme_mod('sidebar_primary_color', '#667eea');
    $secondary_color = get_theme_mod('sidebar_secondary_color', '#764ba2');
    ?>
    <style type="text/css">
        :root {
            --sidebar-primary-color: <?php echo esc_attr($primary_color); ?>;
            --sidebar-secondary-color: <?php echo esc_attr($secondary_color); ?>;
        }
        
        .widget-header {
            background: linear-gradient(135deg, var(--sidebar-primary-color) 0%, var(--sidebar-secondary-color) 100%) !important;
        }
        
        .course-icon,
        .contact-icon {
            background: linear-gradient(135deg, var(--sidebar-primary-color) 0%, var(--sidebar-secondary-color) 100%) !important;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--sidebar-primary-color) 0%, var(--sidebar-secondary-color) 100%) !important;
        }
        
        .certificate-container {
            background: linear-gradient(135deg, var(--sidebar-primary-color) 0%, var(--sidebar-secondary-color) 100%) !important;
        }
        
        .event-date {
            background: linear-gradient(135deg, var(--sidebar-primary-color) 0%, var(--sidebar-secondary-color) 100%) !important;
        }
    </style>
    <?php
}
add_action('wp_head', 'sidebar_custom_css');

*/
?>