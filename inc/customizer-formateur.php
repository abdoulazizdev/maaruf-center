<?php
/**
 * Customizer pour la page d'archive des formateurs
 */

function formateur_customize_register($wp_customize) {
    // Section principale
    $wp_customize->add_section('formateur_archive', array(
        'title' => __('Archive Formateurs', 'textdomain'),
        'priority' => 30,
        'description' => __('Personnalisez l\'apparence de la page d\'archive des formateurs.', 'textdomain'),
    ));

    // En-tête
    $wp_customize->add_setting('formateur_header_bg', array(
        'default' => '#f8f9fa',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_header_bg', array(
        'label' => __('Couleur de fond de l\'en-tête', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_header_bg',
    )));

    $wp_customize->add_setting('formateur_header_gradient', array(
        'default' => '#e8f5e8',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_header_gradient', array(
        'label' => __('Couleur du dégradé de l\'en-tête', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_header_gradient',
    )));

    $wp_customize->add_setting('formateur_header_text_color', array(
        'default' => '#2c3e50',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_header_text_color', array(
        'label' => __('Couleur du titre principal', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_header_text_color',
    )));

    $wp_customize->add_setting('formateur_header_subtitle_color', array(
        'default' => '#6c757d',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_header_subtitle_color', array(
        'label' => __('Couleur du sous-titre', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_header_subtitle_color',
    )));

    // Cartes
    $wp_customize->add_setting('formateur_card_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_card_bg', array(
        'label' => __('Couleur de fond des cartes', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_card_bg',
    )));

    $wp_customize->add_setting('formateur_card_border_radius', array(
        'default' => 12,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('formateur_card_border_radius', array(
        'label' => __('Arrondi des cartes (px)', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_card_border_radius',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 0,
            'max' => 50,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('formateur_card_shadow', array(
        'default' => '0 4px 15px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('formateur_card_shadow', array(
        'label' => __('Ombre des cartes (CSS)', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_card_shadow',
        'type' => 'text',
        'description' => __('Exemple: 0 4px 15px rgba(0,0,0,0.1)', 'textdomain'),
    ));

    // Couleurs principales
    $wp_customize->add_setting('formateur_primary_color', array(
        'default' => '#007bff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_primary_color', array(
        'label' => __('Couleur principale', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_primary_color',
    )));

    $wp_customize->add_setting('formateur_secondary_color', array(
        'default' => '#6c757d',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_secondary_color', array(
        'label' => __('Couleur secondaire', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_secondary_color',
    )));

    $wp_customize->add_setting('formateur_success_color', array(
        'default' => '#28a745',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_success_color', array(
        'label' => __('Couleur succès', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_success_color',
    )));

    $wp_customize->add_setting('formateur_warning_color', array(
        'default' => '#ffc107',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_warning_color', array(
        'label' => __('Couleur attention', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_warning_color',
    )));

    $wp_customize->add_setting('formateur_danger_color', array(
        'default' => '#dc3545',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formateur_danger_color', array(
        'label' => __('Couleur danger', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_danger_color',
    )));

    // Affichage des éléments
    $wp_customize->add_setting('formateur_show_stats', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formateur_show_stats', array(
        'label' => __('Afficher les statistiques', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_show_stats',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formateur_show_testimonials', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formateur_show_testimonials', array(
        'label' => __('Afficher les témoignages', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_show_testimonials',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formateur_show_recruitment', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formateur_show_recruitment', array(
        'label' => __('Afficher le recrutement', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_show_recruitment',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formateur_show_experience', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formateur_show_experience', array(
        'label' => __('Afficher l\'expérience', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_show_experience',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formateur_show_languages', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formateur_show_languages', array(
        'label' => __('Afficher les langues', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_show_languages',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formateur_show_formations', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('formateur_show_formations', array(
        'label' => __('Afficher les formations', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_show_formations',
        'type' => 'checkbox',
    ));

    // Mise en page
    $wp_customize->add_setting('formateur_grid_columns', array(
        'default' => 3,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('formateur_grid_columns', array(
        'label' => __('Nombre de colonnes', 'textdomain'),
        'section' => 'formateur_archive',
        'settings' => 'formateur_grid_columns',
        'type' => 'select',
        'choices' => array(
            '2' => __('2 colonnes', 'textdomain'),
            '3' => __('3 colonnes', 'textdomain'),
            '4' => __('4 colonnes', 'textdomain'),
        ),
    ));
}

add_action('customize_register', 'formateur_customize_register');