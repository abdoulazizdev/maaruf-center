<?php
/**
 * Customizer pour la page d'inscription
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ajouter les options de personnalisation pour la page d'inscription
 */
add_action('customize_register', 'inscription_page_customizer_settings');
function inscription_page_customizer_settings($wp_customize) {
    
    // Section principale pour la page d'inscription
    $wp_customize->add_section('inscription_page_settings', array(
        'title' => __('Page d\'Inscription', 'textdomain'),
        'priority' => 30,
        'description' => __('Personnalisez l\'apparence de la page d\'inscription aux formations', 'textdomain'),
    ));

    // === EN-TÊTE DE LA PAGE ===
    $wp_customize->add_setting('inscription_page_title', array(
        'default' => 'Inscription aux Formations',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_page_title', array(
        'label' => __('Titre de la page', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_page_description', array(
        'default' => 'Rejoignez notre centre de formation et développez vos compétences avec nos programmes certifiants.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('inscription_page_description', array(
        'label' => __('Description de la page', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'textarea',
    ));

    // === BANNIÈRE DE PRÉSÉLECTION ===
    $wp_customize->add_setting('inscription_preselection_bg_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'inscription_preselection_bg_color', array(
        'label' => __('Couleur de fond - Bannière présélection', 'textdomain'),
        'section' => 'inscription_page_settings',
    )));

    $wp_customize->add_setting('inscription_preselection_icon', array(
        'default' => 'fas fa-bullseye',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_preselection_icon', array(
        'label' => __('Icône bannière présélection', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
        'description' => __('Classe Font Awesome (ex: fas fa-bullseye)', 'textdomain'),
    ));

    // === SIDEBAR - AIDE ET CONTACT ===
    $wp_customize->add_setting('inscription_help_title', array(
        'default' => 'Besoin d\'aide ?',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_help_title', array(
        'label' => __('Titre section aide', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_help_description', array(
        'default' => 'Notre équipe est là pour vous accompagner dans votre inscription.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('inscription_help_description', array(
        'label' => __('Description section aide', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'textarea',
    ));

    // Contact - Téléphone
    $wp_customize->add_setting('inscription_phone_icon', array(
        'default' => 'fas fa-phone',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_phone_icon', array(
        'label' => __('Icône téléphone', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_phone_label', array(
        'default' => 'Téléphone',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_phone_label', array(
        'label' => __('Label téléphone', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_phone_number', array(
        'default' => '+33 1 23 45 67 89',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_phone_number', array(
        'label' => __('Numéro de téléphone', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    // Contact - Email
    $wp_customize->add_setting('inscription_email_icon', array(
        'default' => 'fas fa-envelope',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_email_icon', array(
        'label' => __('Icône email', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_email_label', array(
        'default' => 'Email',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_email_label', array(
        'label' => __('Label email', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_email_address', array(
        'default' => 'inscription@centreformation.fr',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('inscription_email_address', array(
        'label' => __('Adresse email', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'email',
    ));

    // Contact - Horaires
    $wp_customize->add_setting('inscription_hours_icon', array(
        'default' => 'fas fa-clock',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_hours_icon', array(
        'label' => __('Icône horaires', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_hours_label', array(
        'default' => 'Horaires',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_hours_label', array(
        'label' => __('Label horaires', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_hours_text', array(
        'default' => 'Lun-Ven: 9h-18h',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_hours_text', array(
        'label' => __('Texte horaires', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    // === PROCESSUS D'INSCRIPTION ===
    $wp_customize->add_setting('inscription_process_title', array(
        'default' => 'Processus d\'Inscription',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_process_title', array(
        'label' => __('Titre processus', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    // Étapes du processus
    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("inscription_process_step{$i}_title", array(
            'default' => $i == 1 ? 'Soumission' : ($i == 2 ? 'Validation' : ($i == 3 ? 'Entretien' : 'Confirmation')),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("inscription_process_step{$i}_title", array(
            'label' => sprintf(__('Étape %d - Titre', 'textdomain'), $i),
            'section' => 'inscription_page_settings',
            'type' => 'text',
        ));

        $default_descriptions = array(
            1 => 'Remplissez le formulaire d\'inscription',
            2 => 'Étude de votre dossier sous 24h',
            3 => 'Entretien téléphonique ou en personne',
            4 => 'Inscription confirmée et début de formation'
        );

        $wp_customize->add_setting("inscription_process_step{$i}_description", array(
            'default' => $default_descriptions[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("inscription_process_step{$i}_description", array(
            'label' => sprintf(__('Étape %d - Description', 'textdomain'), $i),
            'section' => 'inscription_page_settings',
            'type' => 'text',
        ));
    }

    // === TÉMOIGNAGE ===
    $wp_customize->add_setting('inscription_testimonial_title', array(
        'default' => 'Témoignage',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_testimonial_title', array(
        'label' => __('Titre témoignage', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_testimonial_text', array(
        'default' => 'L\'inscription était simple et l\'équipe très réactive. J\'ai été accompagné tout au long du processus.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('inscription_testimonial_text', array(
        'label' => __('Texte témoignage', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('inscription_testimonial_author', array(
        'default' => 'Sarah M.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_testimonial_author', array(
        'label' => __('Auteur témoignage', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_testimonial_role', array(
        'default' => 'Diplômée 2023',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_testimonial_role', array(
        'label' => __('Rôle auteur témoignage', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_testimonial_image', array(
        'default' => 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=50',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'inscription_testimonial_image', array(
        'label' => __('Photo témoignage', 'textdomain'),
        'section' => 'inscription_page_settings',
    )));

    // === BOUTON DE SOUMISSION ===
    $wp_customize->add_setting('inscription_submit_text', array(
        'default' => 'Envoyer ma Demande d\'Inscription',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('inscription_submit_text', array(
        'label' => __('Texte bouton soumission', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('inscription_submit_note', array(
        'default' => 'Votre demande sera traitée dans les 24h. Vous recevrez une confirmation par email.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('inscription_submit_note', array(
        'label' => __('Note sous le bouton', 'textdomain'),
        'section' => 'inscription_page_settings',
        'type' => 'textarea',
    ));

    // === COULEURS ===
    $wp_customize->add_setting('inscription_primary_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'inscription_primary_color', array(
        'label' => __('Couleur principale', 'textdomain'),
        'section' => 'inscription_page_settings',
    )));

    $wp_customize->add_setting('inscription_success_color', array(
        'default' => '#22c55e',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'inscription_success_color', array(
        'label' => __('Couleur succès', 'textdomain'),
        'section' => 'inscription_page_settings',
    )));

    $wp_customize->add_setting('inscription_error_color', array(
        'default' => '#ef4444',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'inscription_error_color', array(
        'label' => __('Couleur erreur', 'textdomain'),
        'section' => 'inscription_page_settings',
    )));
}