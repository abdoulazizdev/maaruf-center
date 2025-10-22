<?php
/**
 * Customizer pour l'Archive des Formations
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

function training_center_formations_archive_customize_register($wp_customize) {
    
    // === SECTION ARCHIVE HEADER ===
    $wp_customize->add_section('formations_archive_header', array(
        'title' => __('Archive Formations - En-tête', 'training-center'),
        'priority' => 50,
    ));
    
    // Titre de l'archive
    $wp_customize->add_setting('formations_archive_title', array(
        'default' => __('Nos Formations', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_archive_title', array(
        'label' => __('Titre de l\'archive', 'training-center'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));
    
    // Description de l'archive
    $wp_customize->add_setting('formations_archive_description', array(
        'default' => __('Découvrez notre catalogue complet de formations professionnelles conçues pour développer vos compétences.', 'training-center'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('formations_archive_description', array(
        'label' => __('Description de l\'archive', 'training-center'),
        'section' => 'formations_archive_header',
        'type' => 'textarea',
    ));
    
    // Image de fond de l'en-tête
    $wp_customize->add_setting('formations_archive_bg_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'formations_archive_bg_image', array(
        'label' => __('Image de fond de l\'en-tête', 'training-center'),
        'section' => 'formations_archive_header',
    )));
    
    // Afficher les statistiques
    $wp_customize->add_setting('formations_archive_show_stats', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_archive_show_stats', array(
        'label' => __('Afficher les statistiques', 'training-center'),
        'section' => 'formations_archive_header',
        'type' => 'checkbox',
    ));
    
    // Statistiques personnalisées (4 stats)
    for ($i = 1; $i <= 4; $i++) {
        // Icône
        $wp_customize->add_setting("formations_stat_{$i}_icon", array(
            'default' => $i == 1 ? 'fas fa-book-open' : ($i == 2 ? 'fas fa-users' : ($i == 3 ? 'fas fa-chalkboard-teacher' : 'fas fa-trophy')),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("formations_stat_{$i}_icon", array(
            'label' => sprintf(__('Statistique %d - Icône (Font Awesome)', 'training-center'), $i),
            'section' => 'formations_archive_header',
            'type' => 'text',
            'description' => __('Ex: fas fa-graduation-cap', 'training-center'),
        ));
        
        // Valeur
        $wp_customize->add_setting("formations_stat_{$i}_value", array(
            'default' => $i == 1 ? 'auto' : ($i == 2 ? 'auto' : ($i == 3 ? 'auto' : '95%')),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("formations_stat_{$i}_value", array(
            'label' => sprintf(__('Statistique %d - Valeur', 'training-center'), $i),
            'section' => 'formations_archive_header',
            'type' => 'text',
            'description' => __('Utilisez "auto" pour compter automatiquement', 'training-center'),
        ));
        
        // Label
        $wp_customize->add_setting("formations_stat_{$i}_label", array(
            'default' => $i == 1 ? __('Formations', 'training-center') : ($i == 2 ? __('Étudiants', 'training-center') : ($i == 3 ? __('Formateurs', 'training-center') : __('Réussite', 'training-center'))),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("formations_stat_{$i}_label", array(
            'label' => sprintf(__('Statistique %d - Label', 'training-center'), $i),
            'section' => 'formations_archive_header',
            'type' => 'text',
        ));
    }
    
    // === SECTION FILTRES ===
    $wp_customize->add_section('formations_archive_filters', array(
        'title' => __('Archive Formations - Filtres', 'training-center'),
        'priority' => 51,
    ));
    
    // Afficher les filtres
    $wp_customize->add_setting('formations_show_filters', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_show_filters', array(
        'label' => __('Afficher les filtres', 'training-center'),
        'section' => 'formations_archive_filters',
        'type' => 'checkbox',
    ));
    
    // Titre des filtres
    $wp_customize->add_setting('formations_filters_title', array(
        'default' => __('Filtrer les formations', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_filters_title', array(
        'label' => __('Titre des filtres', 'training-center'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));
    
    // Filtres à afficher
    $filter_options = array(
        'category' => __('Catégorie', 'training-center'),
        'level' => __('Niveau', 'training-center'),
        'mode' => __('Mode (Présentiel/Distanciel)', 'training-center'),
        'price' => __('Prix', 'training-center'),
        'duration' => __('Durée', 'training-center'),
        'instructor' => __('Formateur', 'training-center'),
    );
    
    foreach ($filter_options as $key => $label) {
        $wp_customize->add_setting("formations_filter_{$key}_enable", array(
            'default' => in_array($key, ['category', 'level', 'mode']) ? true : false,
            'sanitize_callback' => 'wp_validate_boolean',
        ));
        
        $wp_customize->add_control("formations_filter_{$key}_enable", array(
            'label' => sprintf(__('Afficher le filtre %s', 'training-center'), $label),
            'section' => 'formations_archive_filters',
            'type' => 'checkbox',
        ));
    }
    
    // Auto-submit des filtres
    $wp_customize->add_setting('formations_filters_autosubmit', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_filters_autosubmit', array(
        'label' => __('Soumission automatique des filtres', 'training-center'),
        'section' => 'formations_archive_filters',
        'type' => 'checkbox',
        'description' => __('Les filtres s\'appliquent automatiquement sans cliquer sur "Filtrer"', 'training-center'),
    ));
    
    // === SECTION AFFICHAGE DES CARTES ===
    $wp_customize->add_section('formations_archive_cards', array(
        'title' => __('Archive Formations - Cartes', 'training-center'),
        'priority' => 52,
    ));
    
    // Nombre de formations par page
    $wp_customize->add_setting('formations_per_page', array(
        'default' => 12,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('formations_per_page', array(
        'label' => __('Formations par page', 'training-center'),
        'section' => 'formations_archive_cards',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 6,
            'max' => 24,
            'step' => 3,
        ),
    ));
    
    // Colonnes de la grille
    $wp_customize->add_setting('formations_grid_columns', array(
        'default' => 3,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('formations_grid_columns', array(
        'label' => __('Colonnes de la grille (desktop)', 'training-center'),
        'section' => 'formations_archive_cards',
        'type' => 'select',
        'choices' => array(
            2 => '2 colonnes',
            3 => '3 colonnes',
            4 => '4 colonnes',
        ),
    ));
    
    // Afficher le sélecteur de vue
    $wp_customize->add_setting('formations_show_view_toggle', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_show_view_toggle', array(
        'label' => __('Afficher le sélecteur de vue (grille/liste)', 'training-center'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));
    
    // Éléments à afficher sur les cartes
    $card_elements = array(
        'image' => __('Image', 'training-center'),
        'level_badge' => __('Badge de niveau', 'training-center'),
        'mode_badge' => __('Badge de mode', 'training-center'),
        'duration' => __('Durée', 'training-center'),
        'price' => __('Prix', 'training-center'),
        'group_size' => __('Taille du groupe', 'training-center'),
        'excerpt' => __('Extrait', 'training-center'),
        'categories' => __('Catégories', 'training-center'),
        'next_session' => __('Prochaine session', 'training-center'),
        'instructor' => __('Formateur', 'training-center'),
        'available_spots' => __('Places disponibles', 'training-center'),
    );
    
    foreach ($card_elements as $key => $label) {
        $wp_customize->add_setting("formations_card_show_{$key}", array(
            'default' => true,
            'sanitize_callback' => 'wp_validate_boolean',
        ));
        
        $wp_customize->add_control("formations_card_show_{$key}", array(
            'label' => sprintf(__('Afficher %s', 'training-center'), $label),
            'section' => 'formations_archive_cards',
            'type' => 'checkbox',
        ));
    }
    
    // === SECTION SIDEBAR ===
    $wp_customize->add_section('formations_archive_sidebar', array(
        'title' => __('Archive Formations - Sidebar', 'training-center'),
        'priority' => 53,
    ));
    
    // Afficher la sidebar
    $wp_customize->add_setting('formations_show_sidebar', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_show_sidebar', array(
        'label' => __('Afficher la sidebar', 'training-center'),
        'section' => 'formations_archive_sidebar',
        'type' => 'checkbox',
    ));
    
    // Position de la sidebar
    $wp_customize->add_setting('formations_sidebar_position', array(
        'default' => 'right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_sidebar_position', array(
        'label' => __('Position de la sidebar', 'training-center'),
        'section' => 'formations_archive_sidebar',
        'type' => 'select',
        'choices' => array(
            'left' => __('À gauche', 'training-center'),
            'right' => __('À droite', 'training-center'),
        ),
    ));
    
    // Widgets de la sidebar
    $sidebar_widgets = array(
        'search' => __('Recherche rapide', 'training-center'),
        'popular' => __('Formations populaires', 'training-center'),
        'contact' => __('Contact rapide', 'training-center'),
        'newsletter' => __('Newsletter', 'training-center'),
        'testimonials' => __('Témoignages', 'training-center'),
        'stats' => __('Statistiques', 'training-center'),
    );
    
    foreach ($sidebar_widgets as $key => $label) {
        $wp_customize->add_setting("formations_sidebar_widget_{$key}", array(
            'default' => true,
            'sanitize_callback' => 'wp_validate_boolean',
        ));
        
        $wp_customize->add_control("formations_sidebar_widget_{$key}", array(
            'label' => sprintf(__('Widget %s', 'training-center'), $label),
            'section' => 'formations_archive_sidebar',
            'type' => 'checkbox',
        ));
    }
    
    // === SECTION CONTACT WIDGET ===
    $wp_customize->add_section('formations_contact_widget', array(
        'title' => __('Archive Formations - Widget Contact', 'training-center'),
        'priority' => 54,
    ));
    
    // Titre du widget contact
    $wp_customize->add_setting('formations_contact_title', array(
        'default' => __('Besoin d\'aide ?', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_contact_title', array(
        'label' => __('Titre du widget contact', 'training-center'),
        'section' => 'formations_contact_widget',
        'type' => 'text',
    ));
    
    // Description du widget contact
    $wp_customize->add_setting('formations_contact_description', array(
        'default' => __('Notre équipe est là pour vous conseiller dans le choix de votre formation.', 'training-center'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('formations_contact_description', array(
        'label' => __('Description du widget contact', 'training-center'),
        'section' => 'formations_contact_widget',
        'type' => 'textarea',
    ));
    
    // Téléphone
    $wp_customize->add_setting('formations_contact_phone', array(
        'default' => '+33 1 23 45 67 89',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_contact_phone', array(
        'label' => __('Numéro de téléphone', 'training-center'),
        'section' => 'formations_contact_widget',
        'type' => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('formations_contact_email', array(
        'default' => 'conseil@centreformation.fr',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('formations_contact_email', array(
        'label' => __('Adresse email', 'training-center'),
        'section' => 'formations_contact_widget',
        'type' => 'email',
    ));
    
    // Horaires
    $wp_customize->add_setting('formations_contact_hours', array(
        'default' => __('Lun-Ven: 9h-18h', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_contact_hours', array(
        'label' => __('Horaires d\'ouverture', 'training-center'),
        'section' => 'formations_contact_widget',
        'type' => 'text',
    ));
    
    // === SECTION TÉMOIGNAGES ===
    $wp_customize->add_section('formations_testimonials', array(
        'title' => __('Archive Formations - Témoignages', 'training-center'),
        'priority' => 55,
    ));
    
    // Titre des témoignages
    $wp_customize->add_setting('formations_testimonials_title', array(
        'default' => __('Témoignages', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_testimonials_title', array(
        'label' => __('Titre des témoignages', 'training-center'),
        'section' => 'formations_testimonials',
        'type' => 'text',
    ));
    
    // Témoignages (3 témoignages)
    for ($i = 1; $i <= 3; $i++) {
        // Contenu du témoignage
        $wp_customize->add_setting("formations_testimonial_{$i}_content", array(
            'default' => $i == 1 ? __('Excellente formation, très complète et pratique. Je recommande vivement !', 'training-center') : 
                        ($i == 2 ? __('Formateurs compétents et à l\'écoute. Formation très enrichissante.', 'training-center') : 
                        __('Un accompagnement personnalisé qui m\'a permis d\'atteindre mes objectifs.', 'training-center')),
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        
        $wp_customize->add_control("formations_testimonial_{$i}_content", array(
            'label' => sprintf(__('Témoignage %d - Contenu', 'training-center'), $i),
            'section' => 'formations_testimonials',
            'type' => 'textarea',
        ));
        
        // Nom de l'auteur
        $wp_customize->add_setting("formations_testimonial_{$i}_author", array(
            'default' => $i == 1 ? 'Marie D.' : ($i == 2 ? 'Pierre L.' : 'Sophie M.'),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("formations_testimonial_{$i}_author", array(
            'label' => sprintf(__('Témoignage %d - Auteur', 'training-center'), $i),
            'section' => 'formations_testimonials',
            'type' => 'text',
        ));
        
        // Formation suivie
        $wp_customize->add_setting("formations_testimonial_{$i}_formation", array(
            'default' => $i == 1 ? __('Marketing Digital', 'training-center') : 
                        ($i == 2 ? __('Développement Web', 'training-center') : 
                        __('Gestion de Projet', 'training-center')),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("formations_testimonial_{$i}_formation", array(
            'label' => sprintf(__('Témoignage %d - Formation', 'training-center'), $i),
            'section' => 'formations_testimonials',
            'type' => 'text',
        ));
        
        // Photo de l'auteur
        $wp_customize->add_setting("formations_testimonial_{$i}_photo", array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "formations_testimonial_{$i}_photo", array(
            'label' => sprintf(__('Témoignage %d - Photo', 'training-center'), $i),
            'section' => 'formations_testimonials',
        )));
    }
    
    // === SECTION COULEURS ET STYLE ===
    $wp_customize->add_section('formations_archive_style', array(
        'title' => __('Archive Formations - Style', 'training-center'),
        'priority' => 56,
    ));
    
    // Couleur de l'en-tête
    $wp_customize->add_setting('formations_header_bg_color', array(
        'default' => '#1e88e5',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_header_bg_color', array(
        'label' => __('Couleur de fond de l\'en-tête', 'training-center'),
        'section' => 'formations_archive_style',
    )));
    
    // Couleur secondaire de l'en-tête
    $wp_customize->add_setting('formations_header_bg_color_secondary', array(
        'default' => '#0d47a1',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_header_bg_color_secondary', array(
        'label' => __('Couleur secondaire de l\'en-tête (gradient)', 'training-center'),
        'section' => 'formations_archive_style',
    )));
    
    // Style des cartes
    $wp_customize->add_setting('formations_card_style', array(
        'default' => 'modern',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formations_card_style', array(
        'label' => __('Style des cartes', 'training-center'),
        'section' => 'formations_archive_style',
        'type' => 'select',
        'choices' => array(
            'modern' => __('Moderne (avec ombres)', 'training-center'),
            'flat' => __('Plat (sans ombres)', 'training-center'),
            'bordered' => __('Avec bordures', 'training-center'),
            'minimal' => __('Minimal', 'training-center'),
        ),
    ));
    
    // Rayon des bordures
    $wp_customize->add_setting('formations_card_border_radius', array(
        'default' => 16,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('formations_card_border_radius', array(
        'label' => __('Rayon des bordures des cartes (px)', 'training-center'),
        'section' => 'formations_archive_style',
        'type' => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 30,
            'step' => 2,
        ),
    ));
    
    // Espacement entre les cartes
    $wp_customize->add_setting('formations_card_gap', array(
        'default' => 30,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('formations_card_gap', array(
        'label' => __('Espacement entre les cartes (px)', 'training-center'),
        'section' => 'formations_archive_style',
        'type' => 'range',
        'input_attrs' => array(
            'min' => 15,
            'max' => 50,
            'step' => 5,
        ),
    ));
    
    // Animation des cartes
    $wp_customize->add_setting('formations_card_animation', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_card_animation', array(
        'label' => __('Animation des cartes au survol', 'training-center'),
        'section' => 'formations_archive_style',
        'type' => 'checkbox',
    ));
    
    // Animation au scroll
    $wp_customize->add_setting('formations_scroll_animation', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formations_scroll_animation', array(
        'label' => __('Animation d\'apparition au scroll', 'training-center'),
        'section' => 'formations_archive_style',
        'type' => 'checkbox',
    ));
}
add_action('customize_register', 'training_center_formations_archive_customize_register');

// Fonctions utilitaires pour récupérer les valeurs des statistiques
function get_formations_stat_value($stat_number) {
    $value = get_theme_mod("formations_stat_{$stat_number}_value", 'auto');
    
    if ($value === 'auto') {
        switch ($stat_number) {
            case 1:
                return wp_count_posts('formation')->publish;
            case 2:
                return wp_count_posts('etudiant')->publish . '+';
            case 3:
                return wp_count_posts('formateur')->publish;
            case 4:
                return '95%';
            default:
                return '0';
        }
    }
    
    return $value;
}

// CSS personnalisé pour les options du customizer
function formations_archive_customizer_css() {
    $header_bg_color = get_theme_mod('formations_header_bg_color', '#1e88e5');
    $header_bg_color_secondary = get_theme_mod('formations_header_bg_color_secondary', '#0d47a1');
    $card_border_radius = get_theme_mod('formations_card_border_radius', 16);
    $card_gap = get_theme_mod('formations_card_gap', 30);
    $card_animation = get_theme_mod('formations_card_animation', true);
    $scroll_animation = get_theme_mod('formations_scroll_animation', true);
    $card_style = get_theme_mod('formations_card_style', 'modern');
    $grid_columns = get_theme_mod('formations_grid_columns', 3);
    
    ?>
    <style type="text/css">
        /* Variables CSS personnalisées */
        :root {
            --formations-header-bg: <?php echo esc_html($header_bg_color); ?>;
            --formations-header-bg-secondary: <?php echo esc_html($header_bg_color_secondary); ?>;
            --formations-card-radius: <?php echo esc_html($card_border_radius); ?>px;
            --formations-card-gap: <?php echo esc_html($card_gap); ?>px;
            --formations-grid-columns: <?php echo esc_html($grid_columns); ?>;
        }
        
        /* En-tête personnalisé */
        .archive-header {
            background: linear-gradient(135deg, var(--formations-header-bg) 0%, var(--formations-header-bg-secondary) 100%);
        }
        
        /* Grille personnalisée */
        .formation-grid {
            grid-template-columns: repeat(auto-fill, minmax(calc((100% - (var(--formations-grid-columns) - 1) * var(--formations-card-gap)) / var(--formations-grid-columns)), 1fr));
            gap: var(--formations-card-gap);
        }
        
        /* Style des cartes */
        .formation-card {
            border-radius: var(--formations-card-radius);
            <?php if ($card_style === 'flat') : ?>
                box-shadow: none;
                border: 1px solid #e0e0e0;
            <?php elseif ($card_style === 'bordered') : ?>
                box-shadow: none;
                border: 2px solid var(--primary-color, #1e88e5);
            <?php elseif ($card_style === 'minimal') : ?>
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            <?php endif; ?>
        }
        
        .formation-image {
            border-radius: var(--formations-card-radius) var(--formations-card-radius) 0 0;
        }
        
        <?php if (!$card_animation) : ?>
        .formation-card:hover {
            transform: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        <?php endif; ?>
        
        <?php if (!$scroll_animation) : ?>
        .formation-card {
            opacity: 1 !important;
            transform: none !important;
        }
        <?php endif; ?>
        
        /* Responsive pour les colonnes */
        @media (max-width: 1024px) {
            .formation-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .formation-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <?php
}
add_action('wp_head', 'formations_archive_customizer_css');