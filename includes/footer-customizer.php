<?php
/**
 * Customizer pour le Footer
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

function training_center_footer_customize_register($wp_customize) {
    
    // Section Footer Principal
    $wp_customize->add_section('training_center_footer', array(
        'title' => __('Footer', 'training-center'),
        'priority' => 40,
    ));
    
    // === SECTION 1 - À PROPOS ===
    
    // Titre Section 1
    $wp_customize->add_setting('footer_section1_title', array(
        'default' => __('Centre de Formation', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_section1_title', array(
        'label' => __('Section 1 - Titre', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Description Section 1
    $wp_customize->add_setting('footer_section1_description', array(
        'default' => __('Développez vos compétences avec nos formations professionnelles de qualité.', 'training-center'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('footer_section1_description', array(
        'label' => __('Section 1 - Description', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'textarea',
    ));
    
    // Adresse
    $wp_customize->add_setting('footer_address', array(
        'default' => '123 Rue de la Formation, 75001 Paris',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_address', array(
        'label' => __('Adresse', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Téléphone
    $wp_customize->add_setting('footer_phone', array(
        'default' => '+33 1 23 45 67 89',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_phone', array(
        'label' => __('Téléphone', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('footer_email', array(
        'default' => 'contact@centreformation.fr',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('footer_email', array(
        'label' => __('Email', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'email',
    ));
    
    // === SECTION 2 - FORMATIONS ===
    
    // Titre Section 2
    $wp_customize->add_setting('footer_section2_title', array(
        'default' => __('Formations', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_section2_title', array(
        'label' => __('Section 2 - Titre', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Liens Section 2 (4 liens)
    for ($i = 1; $i <= 4; $i++) {
        // Texte du lien
        $wp_customize->add_setting("footer_section2_link{$i}_text", array(
            'default' => $i == 1 ? 'Marketing Numérique' : ($i == 2 ? 'Analyse de Données' : ($i == 3 ? 'Gestion de Projet' : 'Développement Web')),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("footer_section2_link{$i}_text", array(
            'label' => sprintf(__('Section 2 - Lien %d Texte', 'training-center'), $i),
            'section' => 'training_center_footer',
            'type' => 'text',
        ));
        
        // URL du lien
        $wp_customize->add_setting("footer_section2_link{$i}_url", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("footer_section2_link{$i}_url", array(
            'label' => sprintf(__('Section 2 - Lien %d URL', 'training-center'), $i),
            'section' => 'training_center_footer',
            'type' => 'url',
        ));
    }
    
    // === SECTION 3 - LIENS UTILES ===
    
    // Titre Section 3
    $wp_customize->add_setting('footer_section3_title', array(
        'default' => __('Liens Utiles', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_section3_title', array(
        'label' => __('Section 3 - Titre', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Liens Section 3 (4 liens)
    $default_links = array(
        1 => array('text' => 'Inscription', 'url' => '/inscription/'),
        2 => array('text' => 'Catalogue', 'url' => '/formations/'),
        3 => array('text' => 'Événements', 'url' => '/evenements/'),
        4 => array('text' => 'Contact', 'url' => '/contact/')
    );
    
    for ($i = 1; $i <= 4; $i++) {
        // Texte du lien
        $wp_customize->add_setting("footer_section3_link{$i}_text", array(
            'default' => $default_links[$i]['text'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("footer_section3_link{$i}_text", array(
            'label' => sprintf(__('Section 3 - Lien %d Texte', 'training-center'), $i),
            'section' => 'training_center_footer',
            'type' => 'text',
        ));
        
        // URL du lien
        $wp_customize->add_setting("footer_section3_link{$i}_url", array(
            'default' => $default_links[$i]['url'],
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("footer_section3_link{$i}_url", array(
            'label' => sprintf(__('Section 3 - Lien %d URL', 'training-center'), $i),
            'section' => 'training_center_footer',
            'type' => 'url',
        ));
    }
    
    // === SECTION 4 - NEWSLETTER ===
    
    // Titre Section 4
    $wp_customize->add_setting('footer_section4_title', array(
        'default' => __('Newsletter', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_section4_title', array(
        'label' => __('Section 4 - Titre', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Description Newsletter
    $wp_customize->add_setting('footer_newsletter_description', array(
        'default' => __('Restez informé de nos dernières formations et événements.', 'training-center'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('footer_newsletter_description', array(
        'label' => __('Newsletter - Description', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'textarea',
    ));
    
    // Placeholder Email
    $wp_customize->add_setting('footer_newsletter_placeholder', array(
        'default' => __('Votre email', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_newsletter_placeholder', array(
        'label' => __('Newsletter - Placeholder Email', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Texte Bouton Newsletter
    $wp_customize->add_setting('footer_newsletter_button', array(
        'default' => __('S\'abonner', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_newsletter_button', array(
        'label' => __('Newsletter - Texte Bouton', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // === FOOTER BOTTOM ===
    
    // Texte Copyright
    $wp_customize->add_setting('footer_copyright_text', array(
        'default' => __('Tous droits réservés.', 'training-center'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_copyright_text', array(
        'label' => __('Texte Copyright', 'training-center'),
        'section' => 'training_center_footer',
        'type' => 'text',
    ));
    
    // Liens Footer Bottom (3 liens)
    $bottom_links = array(
        1 => 'Mentions légales',
        2 => 'Politique de confidentialité', 
        3 => 'CGV'
    );
    
    for ($i = 1; $i <= 3; $i++) {
        // Texte du lien
        $wp_customize->add_setting("footer_bottom_link{$i}_text", array(
            'default' => $bottom_links[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control("footer_bottom_link{$i}_text", array(
            'label' => sprintf(__('Footer Bottom - Lien %d Texte', 'training-center'), $i),
            'section' => 'training_center_footer',
            'type' => 'text',
        ));
        
        // URL du lien
        $wp_customize->add_setting("footer_bottom_link{$i}_url", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("footer_bottom_link{$i}_url", array(
            'label' => sprintf(__('Footer Bottom - Lien %d URL', 'training-center'), $i),
            'section' => 'training_center_footer',
            'type' => 'url',
        ));
    }
    
    // === RÉSEAUX SOCIAUX ===
    
    // Section Réseaux Sociaux
    $wp_customize->add_section('training_center_social', array(
        'title' => __('Réseaux Sociaux', 'training-center'),
        'priority' => 41,
    ));
    
    // Activer les réseaux sociaux
    $wp_customize->add_setting('footer_social_enable', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('footer_social_enable', array(
        'label' => __('Afficher les Réseaux Sociaux', 'training-center'),
        'section' => 'training_center_social',
        'type' => 'checkbox',
    ));
    
    // Réseaux sociaux
    $social_networks = array(
        'facebook' => array('label' => 'Facebook', 'icon' => 'fab fa-facebook-f'),
        'twitter' => array('label' => 'Twitter', 'icon' => 'fab fa-twitter'),
        'linkedin' => array('label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in'),
        'instagram' => array('label' => 'Instagram', 'icon' => 'fab fa-instagram'),
        'youtube' => array('label' => 'YouTube', 'icon' => 'fab fa-youtube'),
        'tiktok' => array('label' => 'TikTok', 'icon' => 'fab fa-tiktok')
    );
    
    foreach ($social_networks as $network => $data) {
        $wp_customize->add_setting("footer_social_{$network}", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("footer_social_{$network}", array(
            'label' => sprintf(__('URL %s', 'training-center'), $data['label']),
            'section' => 'training_center_social',
            'type' => 'url',
        ));
    }
}
add_action('customize_register', 'training_center_footer_customize_register');

// Fonction pour obtenir les réseaux sociaux configurés
function get_footer_social_networks() {
    $social_networks = array(
        'facebook' => array('label' => 'Facebook', 'icon' => 'fab fa-facebook-f'),
        'twitter' => array('label' => 'Twitter', 'icon' => 'fab fa-twitter'),
        'linkedin' => array('label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in'),
        'instagram' => array('label' => 'Instagram', 'icon' => 'fab fa-instagram'),
        'youtube' => array('label' => 'YouTube', 'icon' => 'fab fa-youtube'),
        'tiktok' => array('label' => 'TikTok', 'icon' => 'fab fa-tiktok')
    );
    
    $configured_networks = array();
    
    foreach ($social_networks as $network => $data) {
        $url = get_theme_mod("footer_social_{$network}", '');
        if (!empty($url)) {
            $configured_networks[$network] = array(
                'url' => $url,
                'label' => $data['label'],
                'icon' => $data['icon']
            );
        }
    }
    
    return $configured_networks;
}