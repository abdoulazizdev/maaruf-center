<?php
/**
 * Customizer pour la page d'archive des événements
 */

function evenement_customize_register($wp_customize) {
    // Section principale
    $wp_customize->add_section('evenement_archive', array(
        'title' => __('Archive Événements', 'textdomain'),
        'priority' => 31,
        'description' => __('Personnalisez l\'apparence de la page d\'archive des événements.', 'textdomain'),
    ));

    // En-tête
    $wp_customize->add_setting('evenement_header_bg', array(
        'default' => '#f8f9fa',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_header_bg', array(
        'label' => __('Couleur de fond de l\'en-tête', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_header_bg',
    )));

    $wp_customize->add_setting('evenement_header_gradient', array(
        'default' => '#fff3e0',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_header_gradient', array(
        'label' => __('Couleur du dégradé de l\'en-tête', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_header_gradient',
    )));

    $wp_customize->add_setting('evenement_header_text_color', array(
        'default' => '#2c3e50',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_header_text_color', array(
        'label' => __('Couleur du titre principal', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_header_text_color',
    )));

    $wp_customize->add_setting('evenement_header_subtitle_color', array(
        'default' => '#6c757d',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_header_subtitle_color', array(
        'label' => __('Couleur du sous-titre', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_header_subtitle_color',
    )));

    // Cartes
    $wp_customize->add_setting('evenement_card_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_card_bg', array(
        'label' => __('Couleur de fond des cartes', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_card_bg',
    )));

    $wp_customize->add_setting('evenement_card_border_radius', array(
        'default' => 12,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('evenement_card_border_radius', array(
        'label' => __('Arrondi des cartes (px)', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_card_border_radius',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 0,
            'max' => 50,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('evenement_card_shadow', array(
        'default' => '0 4px 15px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('evenement_card_shadow', array(
        'label' => __('Ombre des cartes (CSS)', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_card_shadow',
        'type' => 'text',
        'description' => __('Exemple: 0 4px 15px rgba(0,0,0,0.1)', 'textdomain'),
    ));

    // Couleurs principales
    $wp_customize->add_setting('evenement_primary_color', array(
        'default' => '#007bff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_primary_color', array(
        'label' => __('Couleur principale', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_primary_color',
    )));

    $wp_customize->add_setting('evenement_secondary_color', array(
        'default' => '#6c757d',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_secondary_color', array(
        'label' => __('Couleur secondaire', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_secondary_color',
    )));

    $wp_customize->add_setting('evenement_success_color', array(
        'default' => '#28a745',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_success_color', array(
        'label' => __('Couleur succès', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_success_color',
    )));

    $wp_customize->add_setting('evenement_warning_color', array(
        'default' => '#ffc107',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_warning_color', array(
        'label' => __('Couleur attention', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_warning_color',
    )));

    $wp_customize->add_setting('evenement_danger_color', array(
        'default' => '#dc3545',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'evenement_danger_color', array(
        'label' => __('Couleur danger', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_danger_color',
    )));

    // Affichage des éléments
    $wp_customize->add_setting('evenement_show_calendar', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('evenement_show_calendar', array(
        'label' => __('Afficher le calendrier', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_show_calendar',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('evenement_show_newsletter', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('evenement_show_newsletter', array(
        'label' => __('Afficher la newsletter', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_show_newsletter',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('evenement_show_upcoming', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('evenement_show_upcoming', array(
        'label' => __('Afficher les prochains événements', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_show_upcoming',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('evenement_show_speaker', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('evenement_show_speaker', array(
        'label' => __('Afficher les intervenants', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_show_speaker',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('evenement_show_price', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('evenement_show_price', array(
        'label' => __('Afficher les prix', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_show_price',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('evenement_show_capacity', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('evenement_show_capacity', array(
        'label' => __('Afficher la capacité', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_show_capacity',
        'type' => 'checkbox',
    ));

    // Mise en page
    $wp_customize->add_setting('evenement_grid_columns', array(
        'default' => 2,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('evenement_grid_columns', array(
        'label' => __('Nombre de colonnes', 'textdomain'),
        'section' => 'evenement_archive',
        'settings' => 'evenement_grid_columns',
        'type' => 'select',
        'choices' => array(
            '1' => __('1 colonne', 'textdomain'),
            '2' => __('2 colonnes', 'textdomain'),
            '3' => __('3 colonnes', 'textdomain'),
        ),
    ));
}

add_action('customize_register', 'evenement_customize_register');