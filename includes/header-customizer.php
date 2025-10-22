<?php
/**
 * Customizer pour le Header
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

function training_center_header_customize_register($wp_customize) {
    
    // === SECTION HEADER TOP ===
    $wp_customize->add_section('training_center_header_top', array(
        'title' => __('Header - Barre Supérieure', 'training-center'),
        'priority' => 25,
    ));
    
    // Activer la barre supérieure
    $wp_customize->add_setting('header_top_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('header_top_enable', array(
        'label' => __('Afficher la barre supérieure', 'training-center'),
        'section' => 'training_center_header_top',
        'type' => 'checkbox',
    ));
    
    // Téléphone
    $wp_customize->add_setting('header_phone', array(
        'default' => '+33 1 23 45 67 89',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('header_phone', array(
        'label' => __('Numéro de téléphone', 'training-center'),
        'section' => 'training_center_header_top',
        'type' => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('header_email', array(
        'default' => 'contact@centreformation.fr',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('header_email', array(
        'label' => __('Adresse email', 'training-center'),
        'section' => 'training_center_header_top',
        'type' => 'email',
    ));
    
    // Horaires d'ouverture
    $wp_customize->add_setting('header_hours', array(
        'default' => 'Lun-Ven: 9h-18h',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('header_hours', array(
        'label' => __('Horaires d\'ouverture', 'training-center'),
        'section' => 'training_center_header_top',
        'type' => 'text',
    ));
    
    // Afficher les réseaux sociaux dans le header
    $wp_customize->add_setting('header_social_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('header_social_enable', array(
        'label' => __('Afficher les réseaux sociaux', 'training-center'),
        'section' => 'training_center_header_top',
        'type' => 'checkbox',
    ));
    
    // === SECTION HEADER MAIN ===
    $wp_customize->add_section('training_center_header_main', array(
        'title' => __('Header - Navigation Principale', 'training-center'),
        'priority' => 26,
    ));
    
    // Style du header
    $wp_customize->add_setting('header_style', array(
        'default' => 'default',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('header_style', array(
        'label' => __('Style du header', 'training-center'),
        'section' => 'training_center_header_main',
        'type' => 'select',
        'choices' => array(
            'default' => __('Par défaut', 'training-center'),
            'transparent' => __('Transparent', 'training-center'),
            'centered' => __('Centré', 'training-center'),
            'minimal' => __('Minimal', 'training-center'),
        ),
    ));
    
    // Position du logo
    $wp_customize->add_setting('logo_position', array(
        'default' => 'left',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('logo_position', array(
        'label' => __('Position du logo', 'training-center'),
        'section' => 'training_center_header_main',
        'type' => 'select',
        'choices' => array(
            'left' => __('À gauche', 'training-center'),
            'center' => __('Au centre', 'training-center'),
            'right' => __('À droite', 'training-center'),
        ),
    ));
    
    // Taille du logo
    $wp_customize->add_setting('logo_height', array(
        'default' => 60,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('logo_height', array(
        'label' => __('Hauteur du logo (px)', 'training-center'),
        'section' => 'training_center_header_main',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 30,
            'max' => 150,
            'step' => 5,
        ),
    ));
    
    // Afficher le tagline
    $wp_customize->add_setting('header_tagline_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('header_tagline_enable', array(
        'label' => __('Afficher le slogan sous le logo', 'training-center'),
        'section' => 'training_center_header_main',
        'type' => 'checkbox',
    ));
    
    // === SECTION HEADER ACTIONS ===
    $wp_customize->add_section('training_center_header_actions', array(
        'title' => __('Header - Boutons d\'Action', 'training-center'),
        'priority' => 27,
    ));
    
    // Texte bouton inscription
    $wp_customize->add_setting('header_signup_text', array(
        'default' => __('S\'inscrire', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('header_signup_text', array(
        'label' => __('Texte bouton inscription', 'training-center'),
        'section' => 'training_center_header_actions',
        'type' => 'text',
    ));
    
    // URL bouton inscription
    $wp_customize->add_setting('header_signup_url', array(
        'default' => '/inscription/',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('header_signup_url', array(
        'label' => __('URL bouton inscription', 'training-center'),
        'section' => 'training_center_header_actions',
        'type' => 'url',
    ));
    
    // Texte bouton connexion
    $wp_customize->add_setting('header_login_text', array(
        'default' => __('Connexion', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('header_login_text', array(
        'label' => __('Texte bouton connexion', 'training-center'),
        'section' => 'training_center_header_actions',
        'type' => 'text',
    ));
    
    // Afficher bouton recherche
    $wp_customize->add_setting('header_search_enable', array(
        'default' => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('header_search_enable', array(
        'label' => __('Afficher le bouton de recherche', 'training-center'),
        'section' => 'training_center_header_actions',
        'type' => 'checkbox',
    ));
    
    // Afficher bouton panier (si WooCommerce)
    $wp_customize->add_setting('header_cart_enable', array(
        'default' => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('header_cart_enable', array(
        'label' => __('Afficher le panier (WooCommerce)', 'training-center'),
        'section' => 'training_center_header_actions',
        'type' => 'checkbox',
    ));
    
    // === SECTION HEADER STICKY ===
    $wp_customize->add_section('training_center_header_sticky', array(
        'title' => __('Header - Navigation Fixe', 'training-center'),
        'priority' => 28,
    ));
    
    // Activer header sticky
    $wp_customize->add_setting('header_sticky_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('header_sticky_enable', array(
        'label' => __('Header fixe au scroll', 'training-center'),
        'section' => 'training_center_header_sticky',
        'type' => 'checkbox',
    ));
    
    // Offset pour le sticky
    $wp_customize->add_setting('header_sticky_offset', array(
        'default' => 100,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('header_sticky_offset', array(
        'label' => __('Distance de scroll avant activation (px)', 'training-center'),
        'section' => 'training_center_header_sticky',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 0,
            'max' => 500,
            'step' => 10,
        ),
    ));
    
    // === SECTION HEADER MOBILE ===
    $wp_customize->add_section('training_center_header_mobile', array(
        'title' => __('Header - Version Mobile', 'training-center'),
        'priority' => 29,
    ));
    
    // Style du menu mobile
    $wp_customize->add_setting('mobile_menu_style', array(
        'default' => 'slide',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('mobile_menu_style', array(
        'label' => __('Style du menu mobile', 'training-center'),
        'section' => 'training_center_header_mobile',
        'type' => 'select',
        'choices' => array(
            'slide' => __('Glissement', 'training-center'),
            'overlay' => __('Superposition', 'training-center'),
            'dropdown' => __('Déroulant', 'training-center'),
        ),
    ));
    
    // Position du bouton menu
    $wp_customize->add_setting('mobile_menu_position', array(
        'default' => 'right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('mobile_menu_position', array(
        'label' => __('Position du bouton menu', 'training-center'),
        'section' => 'training_center_header_mobile',
        'type' => 'select',
        'choices' => array(
            'left' => __('À gauche', 'training-center'),
            'right' => __('À droite', 'training-center'),
        ),
    ));
    
    // Breakpoint mobile
    $wp_customize->add_setting('mobile_breakpoint', array(
        'default' => 768,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('mobile_breakpoint', array(
        'label' => __('Point de rupture mobile (px)', 'training-center'),
        'section' => 'training_center_header_mobile',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 480,
            'max' => 1024,
            'step' => 1,
        ),
    ));
}
add_action('customize_register', 'training_center_header_customize_register');

// Fonction pour obtenir les réseaux sociaux configurés pour le header
function get_header_social_networks() {
    return get_footer_social_networks(); // Réutilise la fonction du footer
}