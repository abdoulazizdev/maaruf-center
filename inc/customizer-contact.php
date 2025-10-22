<?php
/**
 * Customizer pour la page de contact
 */

// Sécurité : empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

class Contact_Customizer {
    
    public function __construct() {
        add_action('customize_register', array($this, 'register_controls'));
        add_action('wp_head', array($this, 'output_css'));
    }
    
    /**
     * Enregistrer les contrôles du customizer
     */
    public function register_controls($wp_customize) {
        
        // === SECTION PARENTE - PAGE DE CONTACT ===
        $wp_customize->add_panel('contact_page_panel', array(
            'title'       => __('Page de Contact', 'textdomain'),
            'description' => __('Personnalisez tous les aspects de votre page de contact : couleurs, contenu, informations et formulaire.', 'textdomain'),
            'priority'    => 30,
        ));
        
        // === SECTION COULEURS ===
        $wp_customize->add_section('contact_colors', array(
            'title'    => __('Couleurs', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 10,
        ));
        
        // Couleur primaire
        $wp_customize->add_setting('contact_primary_color', array(
            'default'           => '#007bff',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'contact_primary_color', array(
            'label'    => __('Couleur Primaire', 'textdomain'),
            'section'  => 'contact_colors',
            'settings' => 'contact_primary_color',
        )));
        
        // Couleur secondaire
        $wp_customize->add_setting('contact_secondary_color', array(
            'default'           => '#6c757d',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'contact_secondary_color', array(
            'label'    => __('Couleur Secondaire', 'textdomain'),
            'section'  => 'contact_colors',
            'settings' => 'contact_secondary_color',
        )));
        
        // Couleur de succès
        $wp_customize->add_setting('contact_success_color', array(
            'default'           => '#28a745',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'contact_success_color', array(
            'label'    => __('Couleur de Succès', 'textdomain'),
            'section'  => 'contact_colors',
            'settings' => 'contact_success_color',
        )));
        
        // Couleur d'alerte
        $wp_customize->add_setting('contact_warning_color', array(
            'default'           => '#ffc107',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'contact_warning_color', array(
            'label'    => __('Couleur d\'Alerte', 'textdomain'),
            'section'  => 'contact_colors',
            'settings' => 'contact_warning_color',
        )));
        
        // Couleur de danger
        $wp_customize->add_setting('contact_danger_color', array(
            'default'           => '#dc3545',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'contact_danger_color', array(
            'label'    => __('Couleur de Danger', 'textdomain'),
            'section'  => 'contact_colors',
            'settings' => 'contact_danger_color',
        )));
        
        // === SECTION CONTENU PRINCIPAL ===
        $wp_customize->add_section('contact_content', array(
            'title'    => __('Contenu Principal', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 20,
        ));
        
        // Titre de la page
        $wp_customize->add_setting('contact_page_title', array(
            'default'           => 'Contactez-nous',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_page_title', array(
            'label'    => __('Titre de la Page', 'textdomain'),
            'section'  => 'contact_content',
            'type'     => 'text',
        ));
        
        // Description de la page
        $wp_customize->add_setting('contact_page_description', array(
            'default'           => 'Notre équipe est à votre disposition pour répondre à toutes vos questions sur nos formations et services. N\'hésitez pas à nous contacter !',
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_page_description', array(
            'label'    => __('Description de la Page', 'textdomain'),
            'section'  => 'contact_content',
            'type'     => 'textarea',
        ));
        
        // Nom de l'établissement
        $wp_customize->add_setting('contact_establishment_name', array(
            'default'           => 'Centre de Formation Professionnelle',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_establishment_name', array(
            'label'    => __('Nom de l\'Établissement', 'textdomain'),
            'section'  => 'contact_content',
            'type'     => 'text',
        ));
        
        // === SECTION INFORMATIONS DE CONTACT ===
        $wp_customize->add_section('contact_info', array(
            'title'    => __('Informations de Contact', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 30,
        ));
        
        // Téléphone
        $wp_customize->add_setting('contact_phone', array(
            'default'           => '+33 1 23 45 67 89',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_phone', array(
            'label'    => __('Numéro de Téléphone', 'textdomain'),
            'section'  => 'contact_info',
            'type'     => 'text',
        ));
        
        // Email
        $wp_customize->add_setting('contact_email', array(
            'default'           => 'contact@centreformation.fr',
            'sanitize_callback' => 'sanitize_email',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_email', array(
            'label'    => __('Adresse Email', 'textdomain'),
            'section'  => 'contact_info',
            'type'     => 'email',
        ));
        
        // Adresse
        $wp_customize->add_setting('contact_address', array(
            'default'           => "123 Rue de la Formation\n75001 Paris, France",
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_address', array(
            'label'    => __('Adresse Complète', 'textdomain'),
            'section'  => 'contact_info',
            'type'     => 'textarea',
        ));
        
        // Station de métro
        $wp_customize->add_setting('contact_metro', array(
            'default'           => 'Métro: Châtelet-Les Halles',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_metro', array(
            'label'    => __('Information Transport', 'textdomain'),
            'section'  => 'contact_info',
            'type'     => 'text',
        ));
        
        // === SECTION HORAIRES ===
        $wp_customize->add_section('contact_hours', array(
            'title'    => __('Horaires d\'Ouverture', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 40,
        ));
        
        // Horaires semaine
        $wp_customize->add_setting('contact_hours_weekdays', array(
            'default'           => 'Lundi - Vendredi: 9h00 - 18h00',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_hours_weekdays', array(
            'label'    => __('Horaires Semaine', 'textdomain'),
            'section'  => 'contact_hours',
            'type'     => 'text',
        ));
        
        // Horaires samedi
        $wp_customize->add_setting('contact_hours_saturday', array(
            'default'           => 'Samedi: 9h00 - 12h00',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_hours_saturday', array(
            'label'    => __('Horaires Samedi', 'textdomain'),
            'section'  => 'contact_hours',
            'type'     => 'text',
        ));
        
        // Horaires dimanche
        $wp_customize->add_setting('contact_hours_sunday', array(
            'default'           => 'Dimanche: Fermé',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_hours_sunday', array(
            'label'    => __('Horaires Dimanche', 'textdomain'),
            'section'  => 'contact_hours',
            'type'     => 'text',
        ));
        
        // === SECTION RÉSEAUX SOCIAUX ===
        $wp_customize->add_section('contact_social', array(
            'title'    => __('Réseaux Sociaux', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 50,
        ));
        
        // Facebook
        $wp_customize->add_setting('contact_facebook_url', array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_facebook_url', array(
            'label'    => __('URL Facebook', 'textdomain'),
            'section'  => 'contact_social',
            'type'     => 'url',
        ));
        
        // Twitter
        $wp_customize->add_setting('contact_twitter_url', array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_twitter_url', array(
            'label'    => __('URL Twitter', 'textdomain'),
            'section'  => 'contact_social',
            'type'     => 'url',
        ));
        
        // LinkedIn
        $wp_customize->add_setting('contact_linkedin_url', array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_linkedin_url', array(
            'label'    => __('URL LinkedIn', 'textdomain'),
            'section'  => 'contact_social',
            'type'     => 'url',
        ));
        
        // Instagram
        $wp_customize->add_setting('contact_instagram_url', array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_instagram_url', array(
            'label'    => __('URL Instagram', 'textdomain'),
            'section'  => 'contact_social',
            'type'     => 'url',
        ));
        
        // === SECTION FAQ ===
        $wp_customize->add_section('contact_faq', array(
            'title'    => __('Questions Fréquentes', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 60,
        ));
        
        // FAQ 1
        $wp_customize->add_setting('contact_faq_1_question', array(
            'default'           => 'Comment s\'inscrire à une formation ?',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_faq_1_question', array(
            'label'    => __('FAQ 1 - Question', 'textdomain'),
            'section'  => 'contact_faq',
            'type'     => 'text',
        ));
        
        $wp_customize->add_setting('contact_faq_1_answer', array(
            'default'           => 'Utilisez notre formulaire d\'inscription en ligne ou contactez-nous directement par téléphone ou email.',
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_faq_1_answer', array(
            'label'    => __('FAQ 1 - Réponse', 'textdomain'),
            'section'  => 'contact_faq',
            'type'     => 'textarea',
        ));
        
        // FAQ 2
        $wp_customize->add_setting('contact_faq_2_question', array(
            'default'           => 'Les formations sont-elles certifiantes ?',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_faq_2_question', array(
            'label'    => __('FAQ 2 - Question', 'textdomain'),
            'section'  => 'contact_faq',
            'type'     => 'text',
        ));
        
        $wp_customize->add_setting('contact_faq_2_answer', array(
            'default'           => 'Oui, toutes nos formations délivrent un certificat reconnu par l\'industrie et peuvent être financées par le CPF.',
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_faq_2_answer', array(
            'label'    => __('FAQ 2 - Réponse', 'textdomain'),
            'section'  => 'contact_faq',
            'type'     => 'textarea',
        ));
        
        // FAQ 3
        $wp_customize->add_setting('contact_faq_3_question', array(
            'default'           => 'Proposez-vous des formations à distance ?',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_faq_3_question', array(
            'label'    => __('FAQ 3 - Question', 'textdomain'),
            'section'  => 'contact_faq',
            'type'     => 'text',
        ));
        
        $wp_customize->add_setting('contact_faq_3_answer', array(
            'default'           => 'Nous proposons des formations en présentiel, à distance et en mode hybride selon vos préférences.',
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_faq_3_answer', array(
            'label'    => __('FAQ 3 - Réponse', 'textdomain'),
            'section'  => 'contact_faq',
            'type'     => 'textarea',
        ));
        
        // === SECTION FORMULAIRE ===
        $wp_customize->add_section('contact_form', array(
            'title'    => __('Configuration Formulaire', 'textdomain'),
            'panel'    => 'contact_page_panel',
            'priority' => 70,
        ));
        
        // Titre du formulaire
        $wp_customize->add_setting('contact_form_title', array(
            'default'           => 'Envoyez-nous un message',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_form_title', array(
            'label'    => __('Titre du Formulaire', 'textdomain'),
            'section'  => 'contact_form',
            'type'     => 'text',
        ));
        
        // Email de réception
        $wp_customize->add_setting('contact_form_recipient', array(
            'default'           => get_option('admin_email'),
            'sanitize_callback' => 'sanitize_email',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_form_recipient', array(
            'label'    => __('Email de Réception', 'textdomain'),
            'section'  => 'contact_form',
            'type'     => 'email',
        ));
        
        // Activer/désactiver le champ téléphone
        $wp_customize->add_setting('contact_form_phone_required', array(
            'default'           => false,
            'sanitize_callback' => 'wp_validate_boolean',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control('contact_form_phone_required', array(
            'label'    => __('Téléphone Obligatoire', 'textdomain'),
            'section'  => 'contact_form',
            'type'     => 'checkbox',
        ));
    }
    
    /**
     * Générer le CSS personnalisé
     */
    public function output_css() {
        $primary_color = get_theme_mod('contact_primary_color', '#007bff');
        $secondary_color = get_theme_mod('contact_secondary_color', '#6c757d');
        $success_color = get_theme_mod('contact_success_color', '#28a745');
        $warning_color = get_theme_mod('contact_warning_color', '#ffc107');
        $danger_color = get_theme_mod('contact_danger_color', '#dc3545');
        
        ?>
        <style type="text/css" id="contact-customizer-css">
        :root {
            --contact-primary: <?php echo esc_attr($primary_color); ?>;
            --contact-secondary: <?php echo esc_attr($secondary_color); ?>;
            --contact-success: <?php echo esc_attr($success_color); ?>;
            --contact-warning: <?php echo esc_attr($warning_color); ?>;
            --contact-danger: <?php echo esc_attr($danger_color); ?>;
        }
        </style>
        <?php
    }
}

// Initialiser le customizer
new Contact_Customizer();

/**
 * Fonctions utilitaires pour récupérer les valeurs du customizer
 */

function get_contact_option($option, $default = '') {
    return get_theme_mod($option, $default);
}

function get_contact_phone() {
    return get_contact_option('contact_phone', '+33 1 23 45 67 89');
}

function get_contact_email() {
    return get_contact_option('contact_email', 'contact@centreformation.fr');
}

function get_contact_address() {
    return get_contact_option('contact_address', "123 Rue de la Formation\n75001 Paris, France");
}

function get_contact_hours() {
    return array(
        'weekdays' => get_contact_option('contact_hours_weekdays', 'Lundi - Vendredi: 9h00 - 18h00'),
        'saturday' => get_contact_option('contact_hours_saturday', 'Samedi: 9h00 - 12h00'),
        'sunday' => get_contact_option('contact_hours_sunday', 'Dimanche: Fermé')
    );
}

function get_contact_social() {
    return array(
        'facebook' => get_contact_option('contact_facebook_url', '#'),
        'twitter' => get_contact_option('contact_twitter_url', '#'),
        'linkedin' => get_contact_option('contact_linkedin_url', '#'),
        'instagram' => get_contact_option('contact_instagram_url', '#')
    );
}

function get_contact_faq() {
    return array(
        array(
            'question' => get_contact_option('contact_faq_1_question', 'Comment s\'inscrire à une formation ?'),
            'answer' => get_contact_option('contact_faq_1_answer', 'Utilisez notre formulaire d\'inscription en ligne ou contactez-nous directement par téléphone ou email.'),
            'icon' => 'fas fa-user-plus'
        ),
        array(
            'question' => get_contact_option('contact_faq_2_question', 'Les formations sont-elles certifiantes ?'),
            'answer' => get_contact_option('contact_faq_2_answer', 'Oui, toutes nos formations délivrent un certificat reconnu par l\'industrie et peuvent être financées par le CPF.'),
            'icon' => 'fas fa-certificate'
        ),
        array(
            'question' => get_contact_option('contact_faq_3_question', 'Proposez-vous des formations à distance ?'),
            'answer' => get_contact_option('contact_faq_3_answer', 'Nous proposons des formations en présentiel, à distance et en mode hybride selon vos préférences.'),
            'icon' => 'fas fa-laptop'
        )
    );
}