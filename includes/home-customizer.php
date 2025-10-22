<?php
/**
 * Fonctions du thème - Personnalisateur complet de la page d'accueil
 */

// Ajouter le support des images à la une
add_theme_support('post-thumbnails');

/**
 * Enqueue customizer assets
 */
function training_center_customizer_assets() {
    wp_enqueue_style(
        'training-center-customizer',
        get_template_directory_uri() . '/assets/css/customizer.css',
        array(),
        '1.0.0'
    );
    
    wp_enqueue_script(
        'training-center-customizer',
        get_template_directory_uri() . '/assets/js/customizer.js',
        array('jquery', 'jquery-ui-sortable'),
        '1.0.0',
        true
    );
}
add_action('customize_controls_enqueue_scripts', 'training_center_customizer_assets');

/**
 * Enqueue homepage styles and scripts
 */
function training_center_homepage_assets() {
    if (is_front_page()) {
        // Homepage CSS
        wp_enqueue_style(
            'training-center-homepage',
            get_template_directory_uri() . '/assets/css/homepage.css',
            array('training-center-style'), // Dépend du style principal
            '1.0.0'
        );
        
        // Homepage JS
        wp_enqueue_script(
            'training-center-homepage',
            get_template_directory_uri() . '/assets/js/homepage.js',
            array('jquery'),
            '1.0.0',
            true
        );
        
        // Localiser les variables pour JavaScript
        wp_localize_script('training-center-homepage', 'homepage_vars', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('homepage_nonce'),
        ));
    }
}
add_action('wp_enqueue_scripts', 'training_center_homepage_assets');

/**
 * Custom control for section ordering - Défini seulement dans le contexte du customizer
 */
if (class_exists('WP_Customize_Control')) {
    class Homepage_Sections_Order_Control extends WP_Customize_Control {
        public $type = 'sections_order';

        public function enqueue() {
            wp_enqueue_script('jquery-ui-sortable');
        }

        public function render_content() {
            $sections = array(
                'hero' => __('Section Hero/Slider', 'textdomain'),
                'stats' => __('Section Statistiques', 'textdomain'),
                'about' => __('Section À propos', 'textdomain'),
                'formations' => __('Section Formations', 'textdomain'),
                'why_us' => __('Section Pourquoi nous choisir', 'textdomain'),
                'testimonials' => __('Section Témoignages', 'textdomain'),
                'team' => __('Section Équipe', 'textdomain'),
                'cta' => __('Section Call-to-Action', 'textdomain')
            );

            $current_order = explode(',', $this->value());
            if (empty($current_order[0])) {
                $current_order = array_keys($sections);
            }

            ?>
            <label>
                <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                <?php if (!empty($this->description)) : ?>
                    <span class="description customize-control-description"><?php echo $this->description; ?></span>
                <?php endif; ?>
            </label>
            
            <div class="sections-order-container">
                <ul class="sections-order-list" id="sections-order-sortable">
                    <?php foreach ($current_order as $section_key) : 
                        if (isset($sections[$section_key])) : ?>
                            <li class="section-item" data-section="<?php echo esc_attr($section_key); ?>">
                                <span class="section-handle">
                                    <i class="dashicons dashicons-menu"></i>
                                </span>
                                <span class="section-name"><?php echo esc_html($sections[$section_key]); ?></span>
                                <span class="section-status">
                                    <?php $enabled = get_theme_mod($section_key . '_section_enabled', true); ?>
                                    <span class="status-indicator <?php echo $enabled ? 'enabled' : 'disabled'; ?>">
                                        <?php echo $enabled ? '●' : '○'; ?>
                                    </span>
                                </span>
                            </li>
                        <?php endif;
                    endforeach; ?>
                    
                    <?php foreach ($sections as $key => $name) : 
                        if (!in_array($key, $current_order)) : ?>
                            <li class="section-item" data-section="<?php echo esc_attr($key); ?>">
                                <span class="section-handle">
                                    <i class="dashicons dashicons-menu"></i>
                                </span>
                                <span class="section-name"><?php echo esc_html($name); ?></span>
                                <span class="section-status">
                                    <?php $enabled = get_theme_mod($key . '_section_enabled', true); ?>
                                    <span class="status-indicator <?php echo $enabled ? 'enabled' : 'disabled'; ?>">
                                        <?php echo $enabled ? '●' : '○'; ?>
                                    </span>
                                </span>
                            </li>
                        <?php endif;
                    endforeach; ?>
                </ul>
                
                <input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr($this->value()); ?>" />
            </div>
            
            <p class="description">
                <small><?php _e('Glissez-déposez les sections pour modifier leur ordre. Les points indiquent si la section est activée (●) ou désactivée (○).', 'textdomain'); ?></small>
            </p>
            <?php
        }
    }
}

/**
 * Personnalisateur WordPress - Page d'accueil
 * Chargé seulement quand le customizer est initialisé
 */
function homepage_customize_register($wp_customize) {
    
    // === PANEL PRINCIPAL PAGE D'ACCUEIL ===
    $wp_customize->add_panel('homepage_panel', array(
        'title' => __('Page d\'accueil', 'textdomain'),
        'description' => __('Personnalisez entièrement votre page d\'accueil', 'textdomain'),
        'priority' => 30,
    ));

    // === SECTION ORDRE DES SECTIONS ===
    $wp_customize->add_section('homepage_sections_order', array(
        'title' => __('Ordre des sections', 'textdomain'),
        'description' => __('Réorganisez l\'ordre des sections de votre page d\'accueil en faisant glisser et déposer', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 5,
    ));

    // Ordre des sections
    $wp_customize->add_setting('homepage_sections_order', array(
        'default' => 'hero,stats,about,formations,why_us,testimonials,team,cta',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    // Vérifier que la classe existe avant de l'utiliser
    if (class_exists('Homepage_Sections_Order_Control')) {
        $wp_customize->add_control(new Homepage_Sections_Order_Control($wp_customize, 'homepage_sections_order', array(
            'label' => __('Ordre des sections', 'textdomain'),
            'description' => __('Glissez-déposez pour réorganiser les sections', 'textdomain'),
            'section' => 'homepage_sections_order',
            'settings' => 'homepage_sections_order',
        )));
    }

    // === SECTION HERO/SLIDER ===
    $wp_customize->add_section('hero_section', array(
        'title' => __('Section Hero/Slider', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 10,
    ));

    // Afficher/Masquer la section Hero
    $wp_customize->add_setting('hero_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('hero_section_enabled', array(
        'label' => __('Afficher la section Hero', 'textdomain'),
        'section' => 'hero_section',
        'type' => 'checkbox',
    ));

    // Nombre de slides
    $wp_customize->add_setting('hero_slides_count', array(
        'default' => 3,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('hero_slides_count', array(
        'label' => __('Nombre de slides', 'textdomain'),
        'section' => 'hero_section',
        'type' => 'number',
        'input_attrs' => array('min' => 1, 'max' => 5),
    ));

    // Configuration des slides (jusqu'à 5)
    for ($i = 1; $i <= 5; $i++) {
        // Image du slide
        $wp_customize->add_setting("hero_slide_{$i}_image", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "hero_slide_{$i}_image", array(
            'label' => sprintf(__('Slide %d - Image', 'textdomain'), $i),
            'section' => 'hero_section',
        )));

        // Titre du slide
        $wp_customize->add_setting("hero_slide_{$i}_title", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("hero_slide_{$i}_title", array(
            'label' => sprintf(__('Slide %d - Titre', 'textdomain'), $i),
            'section' => 'hero_section',
            'type' => 'text',
        ));

        // Sous-titre du slide
        $wp_customize->add_setting("hero_slide_{$i}_subtitle", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("hero_slide_{$i}_subtitle", array(
            'label' => sprintf(__('Slide %d - Sous-titre', 'textdomain'), $i),
            'section' => 'hero_section',
            'type' => 'textarea',
        ));

        // Position du texte
        $wp_customize->add_setting("hero_slide_{$i}_text_position", array(
            'default' => 'left',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("hero_slide_{$i}_text_position", array(
            'label' => sprintf(__('Slide %d - Position du texte', 'textdomain'), $i),
            'section' => 'hero_section',
            'type' => 'select',
            'choices' => array(
                'left' => __('Gauche', 'textdomain'),
                'center' => __('Centre', 'textdomain'),
                'right' => __('Droite', 'textdomain'),
            ),
        ));

        // Texte du bouton CTA
        $wp_customize->add_setting("hero_slide_{$i}_cta_text", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("hero_slide_{$i}_cta_text", array(
            'label' => sprintf(__('Slide %d - Texte bouton CTA', 'textdomain'), $i),
            'section' => 'hero_section',
            'type' => 'text',
        ));

        // Lien du bouton CTA
        $wp_customize->add_setting("hero_slide_{$i}_cta_link", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("hero_slide_{$i}_cta_link", array(
            'label' => sprintf(__('Slide %d - Lien bouton CTA', 'textdomain'), $i),
            'section' => 'hero_section',
            'type' => 'url',
        ));

        // Icône du bouton CTA
        $wp_customize->add_setting("hero_slide_{$i}_cta_icon", array(
            'default' => 'fas fa-arrow-right',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("hero_slide_{$i}_cta_icon", array(
            'label' => sprintf(__('Slide %d - Icône bouton CTA (FontAwesome)', 'textdomain'), $i),
            'section' => 'hero_section',
            'type' => 'text',
        ));
    }

    // Bouton secondaire
    $wp_customize->add_setting('hero_secondary_btn_text', array(
        'default' => 'En savoir plus',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_secondary_btn_text', array(
        'label' => __('Texte bouton secondaire', 'textdomain'),
        'section' => 'hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('hero_secondary_btn_link', array(
        'default' => '#about',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('hero_secondary_btn_link', array(
        'label' => __('Lien bouton secondaire', 'textdomain'),
        'section' => 'hero_section',
        'type' => 'url',
    ));

    $wp_customize->add_setting('hero_secondary_btn_icon', array(
        'default' => 'fas fa-play',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_secondary_btn_icon', array(
        'label' => __('Icône bouton secondaire (FontAwesome)', 'textdomain'),
        'section' => 'hero_section',
        'type' => 'text',
    ));

    // === SECTION STATISTIQUES ===
    $wp_customize->add_section('stats_section', array(
        'title' => __('Section Statistiques', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 15,
    ));

    // Afficher/Masquer la section Statistiques
    $wp_customize->add_setting('stats_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('stats_section_enabled', array(
        'label' => __('Afficher la section Statistiques', 'textdomain'),
        'section' => 'stats_section',
        'type' => 'checkbox',
    ));

    // Badge section
    $wp_customize->add_setting('stats_badge', array(
        'default' => 'Nos chiffres',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('stats_badge', array(
        'label' => __('Badge de section', 'textdomain'),
        'section' => 'stats_section',
        'type' => 'text',
    ));

    // Titre
    $wp_customize->add_setting('stats_title', array(
        'default' => 'Des Résultats qui Parlent',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('stats_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'stats_section',
        'type' => 'text',
    ));

    // Description
    $wp_customize->add_setting('stats_description', array(
        'default' => 'Découvrez les chiffres qui témoignent de notre excellence et de la satisfaction de nos étudiants',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('stats_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'stats_section',
        'type' => 'textarea',
    ));

    // Statistiques (4 maximum)
    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("stats_stat_{$i}_number", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("stats_stat_{$i}_number", array(
            'label' => sprintf(__('Statistique %d - Nombre', 'textdomain'), $i),
            'section' => 'stats_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("stats_stat_{$i}_label", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("stats_stat_{$i}_label", array(
            'label' => sprintf(__('Statistique %d - Libellé', 'textdomain'), $i),
            'section' => 'stats_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("stats_stat_{$i}_icon", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("stats_stat_{$i}_icon", array(
            'label' => sprintf(__('Statistique %d - Icône (FontAwesome)', 'textdomain'), $i),
            'section' => 'stats_section',
            'type' => 'text',
        ));
    }

    // === SECTION À PROPOS ===
    $wp_customize->add_section('about_section', array(
        'title' => __('Section À propos', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 20,
    ));

    // Afficher/Masquer la section À propos
    $wp_customize->add_setting('about_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('about_section_enabled', array(
        'label' => __('Afficher la section À propos', 'textdomain'),
        'section' => 'about_section',
        'type' => 'checkbox',
    ));

    // Badge section
    $wp_customize->add_setting('about_badge', array(
        'default' => 'À propos de nous',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_badge', array(
        'label' => __('Badge de section', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    // Titre
    $wp_customize->add_setting('about_title', array(
        'default' => 'Leader en Formation Professionnelle',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    // Description
    $wp_customize->add_setting('about_description', array(
        'default' => 'Depuis plus de 10 ans, nous accompagnons les professionnels dans leur développement de compétences avec des formations de qualité, adaptées aux besoins du marché.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('about_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'about_section',
        'type' => 'textarea',
    ));

    // Image principale
    $wp_customize->add_setting('about_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image', array(
        'label' => __('Image principale', 'textdomain'),
        'section' => 'about_section',
    )));

    // Caractéristiques/Features (4 maximum)
    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("about_feature_{$i}_icon", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("about_feature_{$i}_icon", array(
            'label' => sprintf(__('Caractéristique %d - Icône (FontAwesome)', 'textdomain'), $i),
            'section' => 'about_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("about_feature_{$i}_title", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("about_feature_{$i}_title", array(
            'label' => sprintf(__('Caractéristique %d - Titre', 'textdomain'), $i),
            'section' => 'about_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("about_feature_{$i}_desc", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("about_feature_{$i}_desc", array(
            'label' => sprintf(__('Caractéristique %d - Description', 'textdomain'), $i),
            'section' => 'about_section',
            'type' => 'textarea',
        ));
    }

    // Boutons d'action
    $wp_customize->add_setting('about_btn1_text', array(
        'default' => 'En savoir plus',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_btn1_text', array(
        'label' => __('Bouton 1 - Texte', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('about_btn1_link', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('about_btn1_link', array(
        'label' => __('Bouton 1 - Lien', 'textdomain'),
        'section' => 'about_section',
        'type' => 'url',
    ));

    $wp_customize->add_setting('about_btn1_icon', array(
        'default' => 'fas fa-arrow-right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_btn1_icon', array(
        'label' => __('Bouton 1 - Icône', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('about_btn2_text', array(
        'default' => 'Nous contacter',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_btn2_text', array(
        'label' => __('Bouton 2 - Texte', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('about_btn2_link', array(
        'default' => 'tel:+33123456789',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('about_btn2_link', array(
        'label' => __('Bouton 2 - Lien', 'textdomain'),
        'section' => 'about_section',
        'type' => 'url',
    ));

    $wp_customize->add_setting('about_btn2_icon', array(
        'default' => 'fas fa-phone',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_btn2_icon', array(
        'label' => __('Bouton 2 - Icône', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    // Badge d'expérience
    $wp_customize->add_setting('about_badge_number', array(
        'default' => '10+',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_badge_number', array(
        'label' => __('Badge - Nombre', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('about_badge_text', array(
        'default' => 'Années d\'expérience',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_badge_text', array(
        'label' => __('Badge - Texte', 'textdomain'),
        'section' => 'about_section',
        'type' => 'text',
    ));

    // === SECTION FORMATIONS ===
    $wp_customize->add_section('formations_section', array(
        'title' => __('Section Formations', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 30,
    ));

    // Afficher/Masquer la section Formations
    $wp_customize->add_setting('formations_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_section_enabled', array(
        'label' => __('Afficher la section Formations', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_badge', array(
        'default' => 'Nos formations',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_badge', array(
        'label' => __('Badge de section', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_title', array(
        'default' => 'Formations les Plus Populaires',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_description', array(
        'default' => 'Découvrez nos formations les plus demandées, conçues pour répondre aux besoins actuels du marché',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('formations_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'textarea',
    ));

    // Nombre de formations à afficher
    $wp_customize->add_setting('formations_posts_per_page', array(
        'default' => 6,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('formations_posts_per_page', array(
        'label' => __('Nombre de formations à afficher', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'number',
        'input_attrs' => array('min' => 1, 'max' => 12),
    ));

    // Sélection des formations spécifiques
    $wp_customize->add_setting('formations_featured_ids', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_featured_ids', array(
        'label' => __('IDs des formations à afficher (séparés par des virgules)', 'textdomain'),
        'description' => __('Laissez vide pour afficher automatiquement les dernières formations', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_btn_text', array(
        'default' => 'Voir toutes les formations',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_btn_text', array(
        'label' => __('Texte bouton principal', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_btn_link', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('formations_btn_link', array(
        'label' => __('Lien bouton principal', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'url',
    ));

    $wp_customize->add_setting('formations_btn_icon', array(
        'default' => 'fas fa-arrow-right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_btn_icon', array(
        'label' => __('Icône bouton principal', 'textdomain'),
        'section' => 'formations_section',
        'type' => 'text',
    ));

    // === SECTION POURQUOI NOUS CHOISIR ===
    $wp_customize->add_section('why_us_section', array(
        'title' => __('Section Pourquoi nous choisir', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 40,
    ));

    // Afficher/Masquer la section Pourquoi nous choisir
    $wp_customize->add_setting('why_us_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('why_us_section_enabled', array(
        'label' => __('Afficher la section Pourquoi nous choisir', 'textdomain'),
        'section' => 'why_us_section',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('why_us_badge', array(
        'default' => 'Pourquoi nous choisir',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('why_us_badge', array(
        'label' => __('Badge de section', 'textdomain'),
        'section' => 'why_us_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('why_us_title', array(
        'default' => 'L\'Excellence en Formation Professionnelle',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('why_us_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'why_us_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('why_us_description', array(
        'default' => 'Nous nous distinguons par notre approche personnalisée et notre engagement envers la réussite de chaque étudiant.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('why_us_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'why_us_section',
        'type' => 'textarea',
    ));

    // Image/Vidéo
    $wp_customize->add_setting('why_us_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'why_us_image', array(
        'label' => __('Image de présentation', 'textdomain'),
        'section' => 'why_us_section',
    )));

    $wp_customize->add_setting('why_us_video_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('why_us_video_url', array(
        'label' => __('URL de la vidéo (YouTube/Vimeo)', 'textdomain'),
        'section' => 'why_us_section',
        'type' => 'url',
    ));

    // Avantages (4 maximum)
    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("why_us_advantage_{$i}_icon", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("why_us_advantage_{$i}_icon", array(
            'label' => sprintf(__('Avantage %d - Icône (FontAwesome)', 'textdomain'), $i),
            'section' => 'why_us_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("why_us_advantage_{$i}_title", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("why_us_advantage_{$i}_title", array(
            'label' => sprintf(__('Avantage %d - Titre', 'textdomain'), $i),
            'section' => 'why_us_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("why_us_advantage_{$i}_desc", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("why_us_advantage_{$i}_desc", array(
            'label' => sprintf(__('Avantage %d - Description', 'textdomain'), $i),
            'section' => 'why_us_section',
            'type' => 'textarea',
        ));
    }

    // === SECTION TÉMOIGNAGES ===
    $wp_customize->add_section('testimonials_section', array(
        'title' => __('Section Témoignages', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 50,
    ));

    // Afficher/Masquer la section Témoignages
    $wp_customize->add_setting('testimonials_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('testimonials_section_enabled', array(
        'label' => __('Afficher la section Témoignages', 'textdomain'),
        'section' => 'testimonials_section',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('testimonials_badge', array(
        'default' => 'Témoignages',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('testimonials_badge', array(
        'label' => __('Badge de section', 'textdomain'),
        'section' => 'testimonials_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('testimonials_title', array(
        'default' => 'Ce Que Disent Nos Étudiants',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('testimonials_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'testimonials_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('testimonials_description', array(
        'default' => 'Découvrez les retours de nos anciens étudiants sur leur expérience de formation',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('testimonials_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'testimonials_section',
        'type' => 'textarea',
    ));

    // Témoignages individuels (jusqu'à 6)
    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("testimonial_{$i}_name", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("testimonial_{$i}_name", array(
            'label' => sprintf(__('Témoignage %d - Nom', 'textdomain'), $i),
            'section' => 'testimonials_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("testimonial_{$i}_role", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("testimonial_{$i}_role", array(
            'label' => sprintf(__('Témoignage %d - Poste', 'textdomain'), $i),
            'section' => 'testimonials_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("testimonial_{$i}_company", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("testimonial_{$i}_company", array(
            'label' => sprintf(__('Témoignage %d - Entreprise', 'textdomain'), $i),
            'section' => 'testimonials_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("testimonial_{$i}_image", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "testimonial_{$i}_image", array(
            'label' => sprintf(__('Témoignage %d - Photo', 'textdomain'), $i),
            'section' => 'testimonials_section',
        )));

        $wp_customize->add_setting("testimonial_{$i}_rating", array(
            'default' => 5,
            'sanitize_callback' => 'absint',
        ));
        $wp_customize->add_control("testimonial_{$i}_rating", array(
            'label' => sprintf(__('Témoignage %d - Note (1-5)', 'textdomain'), $i),
            'section' => 'testimonials_section',
            'type' => 'number',
            'input_attrs' => array('min' => 1, 'max' => 5),
        ));

        $wp_customize->add_setting("testimonial_{$i}_text", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("testimonial_{$i}_text", array(
            'label' => sprintf(__('Témoignage %d - Texte', 'textdomain'), $i),
            'section' => 'testimonials_section',
            'type' => 'textarea',
        ));
    }

    // === SECTION ÉQUIPE ===
    $wp_customize->add_section('team_section', array(
        'title' => __('Section Équipe', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 60,
    ));

    // Afficher/Masquer la section Équipe
    $wp_customize->add_setting('team_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('team_section_enabled', array(
        'label' => __('Afficher la section Équipe', 'textdomain'),
        'section' => 'team_section',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('team_badge', array(
        'default' => 'Notre équipe',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('team_badge', array(
        'label' => __('Badge de section', 'textdomain'),
        'section' => 'team_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('team_title', array(
        'default' => 'Formateurs Experts',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('team_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'team_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('team_description', array(
        'default' => 'Rencontrez notre équipe de formateurs passionnés et expérimentés',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('team_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'team_section',
        'type' => 'textarea',
    ));

    // Nombre de formateurs à afficher
    $wp_customize->add_setting('team_posts_per_page', array(
        'default' => 4,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('team_posts_per_page', array(
        'label' => __('Nombre de formateurs à afficher', 'textdomain'),
        'section' => 'team_section',
        'type' => 'number',
        'input_attrs' => array('min' => 1, 'max' => 12),
    ));

    // Sélection des formateurs spécifiques
    $wp_customize->add_setting('team_featured_ids', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('team_featured_ids', array(
        'label' => __('IDs des formateurs à afficher (séparés par des virgules)', 'textdomain'),
        'description' => __('Laissez vide pour afficher automatiquement les derniers formateurs', 'textdomain'),
        'section' => 'team_section',
        'type' => 'text',
    ));

    // Bouton voir tous les formateurs
    $wp_customize->add_setting('team_btn_text', array(
        'default' => 'Voir tous les formateurs',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('team_btn_text', array(
        'label' => __('Texte bouton "Voir tous"', 'textdomain'),
        'section' => 'team_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('team_btn_link', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('team_btn_link', array(
        'label' => __('Lien bouton "Voir tous"', 'textdomain'),
        'section' => 'team_section',
        'type' => 'url',
    ));

    $wp_customize->add_setting('team_btn_icon', array(
        'default' => 'fas fa-arrow-right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('team_btn_icon', array(
        'label' => __('Icône bouton "Voir tous"', 'textdomain'),
        'section' => 'team_section',
        'type' => 'text',
    ));

    // === SECTION CTA ===
    $wp_customize->add_section('cta_section', array(
        'title' => __('Section Call-to-Action', 'textdomain'),
        'panel' => 'homepage_panel',
        'priority' => 70,
    ));

    // Afficher/Masquer la section CTA
    $wp_customize->add_setting('cta_section_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('cta_section_enabled', array(
        'label' => __('Afficher la section Call-to-Action', 'textdomain'),
        'section' => 'cta_section',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('cta_title', array(
        'default' => 'Prêt à Transformer Votre Carrière ?',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cta_title', array(
        'label' => __('Titre principal', 'textdomain'),
        'section' => 'cta_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('cta_description', array(
        'default' => 'Rejoignez des milliers de professionnels qui ont déjà boosté leur carrière grâce à nos formations d\'excellence.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cta_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'cta_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('cta_btn_text', array(
        'default' => 'Commencer maintenant',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cta_btn_text', array(
        'label' => __('Texte du bouton', 'textdomain'),
        'section' => 'cta_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('cta_btn_link', array(
        'default' => '#contact',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('cta_btn_link', array(
        'label' => __('Lien du bouton', 'textdomain'),
        'section' => 'cta_section',
        'type' => 'url',
    ));

    $wp_customize->add_setting('cta_btn_icon', array(
        'default' => 'fas fa-arrow-right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cta_btn_icon', array(
        'label' => __('Icône du bouton', 'textdomain'),
        'section' => 'cta_section',
        'type' => 'text',
    ));

    // Couleur de fond de la section CTA
    $wp_customize->add_setting('cta_bg_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'cta_bg_color', array(
        'label' => __('Couleur de fond', 'textdomain'),
        'section' => 'cta_section',
    )));

    // === PANEL ARCHIVE FORMATIONS ===
    $wp_customize->add_panel('formations_archive_panel', array(
        'title' => __('Archive Formations', 'textdomain'),
        'description' => __('Personnalisez entièrement la page d\'archive des formations', 'textdomain'),
        'priority' => 35,
    ));

    // === SECTION EN-TÊTE ARCHIVE ===
    $wp_customize->add_section('formations_archive_header', array(
        'title' => __('En-tête de l\'archive', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 10,
    ));

    // Activer/Désactiver l'en-tête
    $wp_customize->add_setting('formations_archive_header_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_header_enabled', array(
        'label' => __('Afficher l\'en-tête', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'checkbox',
    ));

    // Icône de l'en-tête
    $wp_customize->add_setting('formations_archive_header_icon', array(
        'default' => 'fas fa-graduation-cap',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_icon', array(
        'label' => __('Icône (FontAwesome)', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Taille de l'icône
    $wp_customize->add_setting('formations_archive_header_icon_size', array(
        'default' => '48px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_icon_size', array(
        'label' => __('Taille de l\'icône', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Couleur de l'icône
    $wp_customize->add_setting('formations_archive_header_icon_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_header_icon_color', array(
        'label' => __('Couleur de l\'icône', 'textdomain'),
        'section' => 'formations_archive_header',
    )));

    // Titre
    $wp_customize->add_setting('formations_archive_title', array(
        'default' => 'Nos Formations',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_title', array(
        'label' => __('Titre', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Taille du titre
    $wp_customize->add_setting('formations_archive_title_size', array(
        'default' => '42px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_title_size', array(
        'label' => __('Taille du titre', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Couleur du titre
    $wp_customize->add_setting('formations_archive_title_color', array(
        'default' => '#1a202c',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_title_color', array(
        'label' => __('Couleur du titre', 'textdomain'),
        'section' => 'formations_archive_header',
    )));

    // Poids du titre
    $wp_customize->add_setting('formations_archive_title_weight', array(
        'default' => '700',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_title_weight', array(
        'label' => __('Poids du titre', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'select',
        'choices' => array(
            '300' => __('Léger', 'textdomain'),
            '400' => __('Normal', 'textdomain'),
            '500' => __('Moyen', 'textdomain'),
            '600' => __('Semi-gras', 'textdomain'),
            '700' => __('Gras', 'textdomain'),
            '800' => __('Extra-gras', 'textdomain'),
        ),
    ));

    // Description
    $wp_customize->add_setting('formations_archive_description', array(
        'default' => 'Découvrez notre catalogue complet de formations professionnelles conçues pour développer vos compétences.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('formations_archive_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'textarea',
    ));

    // Taille de la description
    $wp_customize->add_setting('formations_archive_desc_size', array(
        'default' => '18px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_desc_size', array(
        'label' => __('Taille de la description', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Couleur de la description
    $wp_customize->add_setting('formations_archive_desc_color', array(
        'default' => '#718096',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_desc_color', array(
        'label' => __('Couleur de la description', 'textdomain'),
        'section' => 'formations_archive_header',
    )));

    // Largeur max de la description
    $wp_customize->add_setting('formations_archive_desc_width', array(
        'default' => '600px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_desc_width', array(
        'label' => __('Largeur max de la description', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Padding de l'en-tête
    $wp_customize->add_setting('formations_archive_header_padding', array(
        'default' => '60px 0',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_padding', array(
        'label' => __('Padding de l\'en-tête', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Couleur de fond de l'en-tête
    $wp_customize->add_setting('formations_archive_header_bg', array(
        'default' => 'linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_bg', array(
        'label' => __('Arrière-plan de l\'en-tête', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Border radius de l'en-tête
    $wp_customize->add_setting('formations_archive_header_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_radius', array(
        'label' => __('Border radius de l\'en-tête', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Bouton dans l'en-tête
    $wp_customize->add_setting('formations_archive_header_btn_enabled', array(
        'default' => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_header_btn_enabled', array(
        'label' => __('Afficher un bouton dans l\'en-tête', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'checkbox',
    ));

    // Texte du bouton
    $wp_customize->add_setting('formations_archive_header_btn_text', array(
        'default' => 'Découvrir',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_btn_text', array(
        'label' => __('Texte du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Lien du bouton
    $wp_customize->add_setting('formations_archive_header_btn_link', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('formations_archive_header_btn_link', array(
        'label' => __('Lien du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'url',
    ));

    // Icône du bouton
    $wp_customize->add_setting('formations_archive_header_btn_icon', array(
        'default' => 'fas fa-play',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_btn_icon', array(
        'label' => __('Icône du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Couleur de fond du bouton
    $wp_customize->add_setting('formations_archive_header_btn_bg', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_header_btn_bg', array(
        'label' => __('Couleur de fond du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
    )));

    // Couleur du texte du bouton
    $wp_customize->add_setting('formations_archive_header_btn_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_header_btn_color', array(
        'label' => __('Couleur du texte du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
    )));

    // Padding du bouton
    $wp_customize->add_setting('formations_archive_header_btn_padding', array(
        'default' => '12px 24px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_btn_padding', array(
        'label' => __('Padding du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // Border radius du bouton
    $wp_customize->add_setting('formations_archive_header_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_header_btn_radius', array(
        'label' => __('Border radius du bouton', 'textdomain'),
        'section' => 'formations_archive_header',
        'type' => 'text',
    ));

    // === SECTION FILTRES ===
    $wp_customize->add_section('formations_archive_filters', array(
        'title' => __('Filtres', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 20,
    ));

    // Activer/Désactiver les filtres
    $wp_customize->add_setting('formations_archive_filters_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_filters_enabled', array(
        'label' => __('Afficher les filtres', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'checkbox',
    ));

    // Couleur de fond des filtres
    $wp_customize->add_setting('formations_archive_filters_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filters_bg', array(
        'label' => __('Couleur de fond', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    // Padding des filtres
    $wp_customize->add_setting('formations_archive_filters_padding', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filters_padding', array(
        'label' => __('Padding', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Border radius des filtres
    $wp_customize->add_setting('formations_archive_filters_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filters_radius', array(
        'label' => __('Border radius', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Ombre des filtres
    $wp_customize->add_setting('formations_archive_filters_shadow', array(
        'default' => '0 2px 10px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filters_shadow', array(
        'label' => __('Ombre', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Bordure des filtres
    $wp_customize->add_setting('formations_archive_filters_border', array(
        'default' => 'none',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filters_border', array(
        'label' => __('Bordure', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Couleur des labels
    $wp_customize->add_setting('formations_archive_filters_label_color', array(
        'default' => '#374151',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filters_label_color', array(
        'label' => __('Couleur des labels', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    // Couleur de bordure des inputs
    $wp_customize->add_setting('formations_archive_filters_border_color', array(
        'default' => '#e5e7eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filters_border_color', array(
        'label' => __('Couleur de bordure des inputs', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    // Border radius des inputs
    $wp_customize->add_setting('formations_archive_filters_input_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filters_input_radius', array(
        'label' => __('Border radius des inputs', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Couleur de fond des inputs
    $wp_customize->add_setting('formations_archive_filters_input_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filters_input_bg', array(
        'label' => __('Couleur de fond des inputs', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    // Filtre Catégorie
    $wp_customize->add_setting('formations_archive_filter_category_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_filter_category_enabled', array(
        'label' => __('Afficher le filtre Catégorie', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_filter_category_label', array(
        'default' => 'Catégorie:',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_category_label', array(
        'label' => __('Label Catégorie', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_category_icon', array(
        'default' => 'fas fa-folder',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_category_icon', array(
        'label' => __('Icône Catégorie', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_category_all', array(
        'default' => 'Toutes les catégories',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_category_all', array(
        'label' => __('Texte "Toutes les catégories"', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Filtre Niveau
    $wp_customize->add_setting('formations_archive_filter_level_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_filter_level_enabled', array(
        'label' => __('Afficher le filtre Niveau', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_filter_level_label', array(
        'default' => 'Niveau:',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_level_label', array(
        'label' => __('Label Niveau', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_level_icon', array(
        'default' => 'fas fa-signal',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_level_icon', array(
        'label' => __('Icône Niveau', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_level_all', array(
        'default' => 'Tous les niveaux',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_level_all', array(
        'label' => __('Texte "Tous les niveaux"', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Filtre Tri
    $wp_customize->add_setting('formations_archive_filter_sort_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_filter_sort_enabled', array(
        'label' => __('Afficher le filtre Tri', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_filter_sort_label', array(
        'default' => 'Trier par:',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_sort_label', array(
        'label' => __('Label Tri', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_sort_icon', array(
        'default' => 'fas fa-sort',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_sort_icon', array(
        'label' => __('Icône Tri', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_sort_date', array(
        'default' => 'Plus récent',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_sort_date', array(
        'label' => __('Texte "Plus récent"', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_sort_title', array(
        'default' => 'Nom A-Z',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_sort_title', array(
        'label' => __('Texte "Nom A-Z"', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_sort_popularity', array(
        'default' => 'Popularité',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_sort_popularity', array(
        'label' => __('Texte "Popularité"', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    // Boutons des filtres
    $wp_customize->add_setting('formations_archive_filter_btn_text', array(
        'default' => 'Filtrer',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_btn_text', array(
        'label' => __('Texte bouton Filtrer', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_btn_icon', array(
        'default' => 'fas fa-filter',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_btn_icon', array(
        'label' => __('Icône bouton Filtrer', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_btn_bg', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filter_btn_bg', array(
        'label' => __('Couleur de fond bouton Filtrer', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    $wp_customize->add_setting('formations_archive_filter_btn_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filter_btn_color', array(
        'label' => __('Couleur texte bouton Filtrer', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    $wp_customize->add_setting('formations_archive_filter_btn_padding', array(
        'default' => '8px 16px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_btn_padding', array(
        'label' => __('Padding boutons', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_btn_radius', array(
        'label' => __('Border radius boutons', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_reset_text', array(
        'default' => 'Réinitialiser',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_reset_text', array(
        'label' => __('Texte bouton Réinitialiser', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_reset_icon', array(
        'default' => 'fas fa-undo',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_filter_reset_icon', array(
        'label' => __('Icône bouton Réinitialiser', 'textdomain'),
        'section' => 'formations_archive_filters',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_filter_reset_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_filter_reset_color', array(
        'label' => __('Couleur bouton Réinitialiser', 'textdomain'),
        'section' => 'formations_archive_filters',
    )));

    // === SECTION MISE EN PAGE ===
    $wp_customize->add_section('formations_archive_layout', array(
        'title' => __('Mise en page', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 30,
    ));

    // Largeur du contenu principal
    $wp_customize->add_setting('formations_archive_content_width', array(
        'default' => 8,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('formations_archive_content_width', array(
        'label' => __('Largeur du contenu principal (sur 12)', 'textdomain'),
        'section' => 'formations_archive_layout',
        'type' => 'number',
        'input_attrs' => array('min' => 6, 'max' => 12),
    ));

    // Activer/Désactiver la sidebar
    $wp_customize->add_setting('formations_archive_sidebar_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_sidebar_enabled', array(
        'label' => __('Afficher la sidebar', 'textdomain'),
        'section' => 'formations_archive_layout',
        'type' => 'checkbox',
    ));

    // Position sticky de la sidebar
    $wp_customize->add_setting('formations_archive_sidebar_sticky_top', array(
        'default' => '100px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_sidebar_sticky_top', array(
        'label' => __('Position sticky de la sidebar', 'textdomain'),
        'section' => 'formations_archive_layout',
        'type' => 'text',
    ));

    // === SECTION CARTES FORMATIONS ===
    $wp_customize->add_section('formations_archive_cards', array(
        'title' => __('Cartes formations', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 40,
    ));

    // Largeur minimale des cartes
    $wp_customize->add_setting('formations_archive_card_min_width', array(
        'default' => '300px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_min_width', array(
        'label' => __('Largeur minimale des cartes', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Espacement entre les cartes
    $wp_customize->add_setting('formations_archive_card_gap', array(
        'default' => '30px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_gap', array(
        'label' => __('Espacement entre les cartes', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Couleur de fond des cartes
    $wp_customize->add_setting('formations_archive_card_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_bg', array(
        'label' => __('Couleur de fond des cartes', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    // Border radius des cartes
    $wp_customize->add_setting('formations_archive_card_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_radius', array(
        'label' => __('Border radius des cartes', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Ombre des cartes
    $wp_customize->add_setting('formations_archive_card_shadow', array(
        'default' => '0 4px 6px rgba(0, 0, 0, 0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_shadow', array(
        'label' => __('Ombre des cartes', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Ombre au survol
    $wp_customize->add_setting('formations_archive_card_hover_shadow', array(
        'default' => '0 8px 25px rgba(0, 0, 0, 0.15)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_hover_shadow', array(
        'label' => __('Ombre au survol', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Bordure des cartes
    $wp_customize->add_setting('formations_archive_card_border', array(
        'default' => 'none',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_border', array(
        'label' => __('Bordure des cartes', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Image des cartes
    $wp_customize->add_setting('formations_archive_card_image_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_image_enabled', array(
        'label' => __('Afficher les images', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    // Hauteur des images
    $wp_customize->add_setting('formations_archive_card_image_height', array(
        'default' => '200px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_image_height', array(
        'label' => __('Hauteur des images', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Image par défaut
    $wp_customize->add_setting('formations_archive_card_default_image', array(
        'default' => 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=400',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('formations_archive_card_default_image', array(
        'label' => __('Image par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'url',
    ));

    // Overlay au survol
    $wp_customize->add_setting('formations_archive_card_overlay_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_overlay_enabled', array(
        'label' => __('Afficher l\'overlay au survol', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    // Couleur de l'overlay
    $wp_customize->add_setting('formations_archive_card_overlay_bg', array(
        'default' => 'rgba(0, 0, 0, 0.5)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_overlay_bg', array(
        'label' => __('Couleur de l\'overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Bouton de l'overlay
    $wp_customize->add_setting('formations_archive_card_overlay_btn_text', array(
        'default' => 'Voir détails',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_overlay_btn_text', array(
        'label' => __('Texte bouton overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_overlay_btn_icon', array(
        'default' => 'fas fa-eye',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_overlay_btn_icon', array(
        'label' => __('Icône bouton overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_overlay_btn_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_overlay_btn_bg', array(
        'label' => __('Couleur de fond bouton overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_overlay_btn_color', array(
        'default' => '#1a202c',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_overlay_btn_color', array(
        'label' => __('Couleur texte bouton overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_overlay_btn_padding', array(
        'default' => '10px 20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_overlay_btn_padding', array(
        'label' => __('Padding bouton overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_overlay_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_overlay_btn_radius', array(
        'label' => __('Border radius bouton overlay', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Contenu des cartes
    $wp_customize->add_setting('formations_archive_card_content_padding', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_content_padding', array(
        'label' => __('Padding du contenu', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Titre des cartes
    $wp_customize->add_setting('formations_archive_card_title_size', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_title_size', array(
        'label' => __('Taille du titre', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_title_color', array(
        'default' => '#1a202c',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_title_color', array(
        'label' => __('Couleur du titre', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_title_weight', array(
        'default' => '600',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_title_weight', array(
        'label' => __('Poids du titre', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'select',
        'choices' => array(
            '300' => __('Léger', 'textdomain'),
            '400' => __('Normal', 'textdomain'),
            '500' => __('Moyen', 'textdomain'),
            '600' => __('Semi-gras', 'textdomain'),
            '700' => __('Gras', 'textdomain'),
        ),
    ));

    // Méta-informations
    $wp_customize->add_setting('formations_archive_card_meta_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_meta_enabled', array(
        'label' => __('Afficher les méta-informations', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_meta_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_meta_size', array(
        'label' => __('Taille des méta-informations', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_meta_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_meta_color', array(
        'label' => __('Couleur des méta-informations', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_meta_icon_color', array(
        'default' => '#9ca3af',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_meta_icon_color', array(
        'label' => __('Couleur des icônes méta', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    // Durée
    $wp_customize->add_setting('formations_archive_card_duration_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_duration_enabled', array(
        'label' => __('Afficher la durée', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_duration_icon', array(
        'default' => 'fas fa-clock',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_duration_icon', array(
        'label' => __('Icône durée', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_duration_default', array(
        'default' => '6 mois',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_duration_default', array(
        'label' => __('Durée par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Prix
    $wp_customize->add_setting('formations_archive_card_price_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_price_enabled', array(
        'label' => __('Afficher le prix', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_price_icon', array(
        'default' => 'fas fa-tag',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_price_icon', array(
        'label' => __('Icône prix', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_price_default', array(
        'default' => 'Sur devis',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_price_default', array(
        'label' => __('Prix par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Niveau
    $wp_customize->add_setting('formations_archive_card_level_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_level_enabled', array(
        'label' => __('Afficher le niveau', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_level_icon', array(
        'default' => 'fas fa-signal',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_level_icon', array(
        'label' => __('Icône niveau', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_level_default', array(
        'default' => 'Tous niveaux',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_level_default', array(
        'label' => __('Niveau par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Extrait
    $wp_customize->add_setting('formations_archive_card_excerpt_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_excerpt_enabled', array(
        'label' => __('Afficher l\'extrait', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_excerpt_length', array(
        'default' => 20,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('formations_archive_card_excerpt_length', array(
        'label' => __('Longueur de l\'extrait (mots)', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'number',
        'input_attrs' => array('min' => 5, 'max' => 50),
    ));

    $wp_customize->add_setting('formations_archive_card_excerpt_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_excerpt_size', array(
        'label' => __('Taille de l\'extrait', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_excerpt_color', array(
        'default' => '#4b5563',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_excerpt_color', array(
        'label' => __('Couleur de l\'extrait', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    // Catégories
    $wp_customize->add_setting('formations_archive_card_categories_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_categories_enabled', array(
        'label' => __('Afficher les catégories', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_category_bg', array(
        'default' => '#e5e7eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_category_bg', array(
        'label' => __('Couleur de fond des catégories', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_category_color', array(
        'default' => '#374151',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_category_color', array(
        'label' => __('Couleur du texte des catégories', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_category_padding', array(
        'default' => '4px 8px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_category_padding', array(
        'label' => __('Padding des catégories', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_category_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_category_radius', array(
        'label' => __('Border radius des catégories', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_category_size', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_category_size', array(
        'label' => __('Taille du texte des catégories', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Instructeur
    $wp_customize->add_setting('formations_archive_card_instructor_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_enabled', array(
        'label' => __('Afficher l\'instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_padding', array(
        'default' => '10px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_padding', array(
        'label' => __('Padding de la section instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_bg', array(
        'default' => '#f9fafb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_instructor_bg', array(
        'label' => __('Couleur de fond de la section instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_instructor_radius', array(
        'default' => '8px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_radius', array(
        'label' => __('Border radius de la section instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_avatar_size', array(
        'default' => '40px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_avatar_size', array(
        'label' => __('Taille de l\'avatar instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_default_avatar', array(
        'default' => 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=100',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_default_avatar', array(
        'label' => __('Avatar par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'url',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_default_name', array(
        'default' => 'Équipe Pédagogique',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_default_name', array(
        'label' => __('Nom par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_default_role', array(
        'default' => 'Formateurs Experts',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_default_role', array(
        'label' => __('Rôle par défaut', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_name_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_name_size', array(
        'label' => __('Taille du nom instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_name_color', array(
        'default' => '#1f2937',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_instructor_name_color', array(
        'label' => __('Couleur du nom instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_instructor_role_size', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_instructor_role_size', array(
        'label' => __('Taille du rôle instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_instructor_role_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_instructor_role_color', array(
        'label' => __('Couleur du rôle instructeur', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    // Actions (boutons)
    $wp_customize->add_setting('formations_archive_card_actions_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_card_actions_enabled', array(
        'label' => __('Afficher les boutons d\'action', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_card_actions_gap', array(
        'default' => '10px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_actions_gap', array(
        'label' => __('Espacement entre les boutons', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_btn_padding', array(
        'default' => '10px 15px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_btn_padding', array(
        'label' => __('Padding des boutons', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_btn_radius', array(
        'label' => __('Border radius des boutons', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    // Bouton 1 (En savoir plus)
    $wp_customize->add_setting('formations_archive_card_btn1_text', array(
        'default' => 'En savoir plus',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_btn1_text', array(
        'label' => __('Texte bouton 1', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_btn1_icon', array(
        'default' => 'fas fa-info-circle',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_btn1_icon', array(
        'label' => __('Icône bouton 1', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_btn1_bg', array(
        'default' => '#f3f4f6',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_btn1_bg', array(
        'label' => __('Couleur de fond bouton 1', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_btn1_color', array(
        'default' => '#374151',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_btn1_color', array(
        'label' => __('Couleur texte bouton 1', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_btn1_hover_bg', array(
        'default' => '#e5e7eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_btn1_hover_bg', array(
        'label' => __('Couleur de fond bouton 1 au survol', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    // Bouton 2 (S'inscrire)
    $wp_customize->add_setting('formations_archive_card_btn2_text', array(
        'default' => 'S\'inscrire',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_btn2_text', array(
        'label' => __('Texte bouton 2', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_btn2_icon', array(
        'default' => 'fas fa-user-plus',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_card_btn2_icon', array(
        'label' => __('Icône bouton 2', 'textdomain'),
        'section' => 'formations_archive_cards',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_card_btn2_bg', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_btn2_bg', array(
        'label' => __('Couleur de fond bouton 2', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_btn2_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_btn2_color', array(
        'label' => __('Couleur texte bouton 2', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    $wp_customize->add_setting('formations_archive_card_btn2_hover_bg', array(
        'default' => '#1d4ed8',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_card_btn2_hover_bg', array(
        'label' => __('Couleur de fond bouton 2 au survol', 'textdomain'),
        'section' => 'formations_archive_cards',
    )));

    // === SECTION PAGINATION ===
    $wp_customize->add_section('formations_archive_pagination', array(
        'title' => __('Pagination', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 50,
    ));

    // Activer/Désactiver la pagination
    $wp_customize->add_setting('formations_archive_pagination_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_pagination_enabled', array(
        'label' => __('Afficher la pagination', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_pagination_padding', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_padding', array(
        'label' => __('Padding de la pagination', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_pagination_bg', array(
        'default' => 'transparent',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_bg', array(
        'label' => __('Couleur de fond de la pagination', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_pagination_radius', array(
        'default' => '8px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_radius', array(
        'label' => __('Border radius de la pagination', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_pagination_prev_text', array(
        'default' => 'Précédent',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_prev_text', array(
        'label' => __('Texte "Précédent"', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_pagination_prev_icon', array(
        'default' => 'fas fa-chevron-left',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_prev_icon', array(
        'label' => __('Icône "Précédent"', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_pagination_next_text', array(
        'default' => 'Suivant',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_next_text', array(
        'label' => __('Texte "Suivant"', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_pagination_next_icon', array(
        'default' => 'fas fa-chevron-right',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_pagination_next_icon', array(
        'label' => __('Icône "Suivant"', 'textdomain'),
        'section' => 'formations_archive_pagination',
        'type' => 'text',
    ));

    // === SECTION AUCUN RÉSULTAT ===
    $wp_customize->add_section('formations_archive_no_results', array(
        'title' => __('Aucun résultat', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 60,
    ));

    $wp_customize->add_setting('formations_archive_no_results_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_no_results_bg', array(
        'label' => __('Couleur de fond', 'textdomain'),
        'section' => 'formations_archive_no_results',
    )));

    $wp_customize->add_setting('formations_archive_no_results_padding', array(
        'default' => '60px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_padding', array(
        'label' => __('Padding', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_radius', array(
        'label' => __('Border radius', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_shadow', array(
        'default' => '0 2px 10px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_shadow', array(
        'label' => __('Ombre', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_icon', array(
        'default' => 'fas fa-search',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_icon', array(
        'label' => __('Icône', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_icon_size', array(
        'default' => '48px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_icon_size', array(
        'label' => __('Taille de l\'icône', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_icon_color', array(
        'default' => '#9ca3af',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_no_results_icon_color', array(
        'label' => __('Couleur de l\'icône', 'textdomain'),
        'section' => 'formations_archive_no_results',
    )));

    $wp_customize->add_setting('formations_archive_no_results_title', array(
        'default' => 'Aucune formation trouvée',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_title', array(
        'label' => __('Titre', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_title_size', array(
        'default' => '24px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_title_size', array(
        'label' => __('Taille du titre', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_title_color', array(
        'default' => '#1f2937',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_no_results_title_color', array(
        'label' => __('Couleur du titre', 'textdomain'),
        'section' => 'formations_archive_no_results',
    )));

    $wp_customize->add_setting('formations_archive_no_results_description', array(
        'default' => 'Aucune formation ne correspond à vos critères de recherche.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_description', array(
        'label' => __('Description', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('formations_archive_no_results_desc_size', array(
        'default' => '16px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_desc_size', array(
        'label' => __('Taille de la description', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_desc_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_no_results_desc_color', array(
        'label' => __('Couleur de la description', 'textdomain'),
        'section' => 'formations_archive_no_results',
    )));

    $wp_customize->add_setting('formations_archive_no_results_btn_text', array(
        'default' => 'Voir toutes les formations',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_btn_text', array(
        'label' => __('Texte du bouton', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_btn_icon', array(
        'default' => 'fas fa-list',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_btn_icon', array(
        'label' => __('Icône du bouton', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_btn_bg', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_no_results_btn_bg', array(
        'label' => __('Couleur de fond du bouton', 'textdomain'),
        'section' => 'formations_archive_no_results',
    )));

    $wp_customize->add_setting('formations_archive_no_results_btn_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_no_results_btn_color', array(
        'label' => __('Couleur du texte du bouton', 'textdomain'),
        'section' => 'formations_archive_no_results',
    )));

    $wp_customize->add_setting('formations_archive_no_results_btn_padding', array(
        'default' => '12px 24px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_btn_padding', array(
        'label' => __('Padding du bouton', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_no_results_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_no_results_btn_radius', array(
        'label' => __('Border radius du bouton', 'textdomain'),
        'section' => 'formations_archive_no_results',
        'type' => 'text',
    ));

    // === SECTION WIDGETS SIDEBAR ===
    $wp_customize->add_section('formations_archive_sidebar_widgets', array(
        'title' => __('Widgets Sidebar', 'textdomain'),
        'panel' => 'formations_archive_panel',
        'priority' => 70,
    ));

    // Widget Statistiques
    $wp_customize->add_setting('formations_archive_stats_widget_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_stats_widget_enabled', array(
        'label' => __('Afficher le widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_stats_title', array(
        'default' => 'Nos Chiffres',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_title', array(
        'label' => __('Titre widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_title_icon', array(
        'default' => 'fas fa-chart-bar',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_title_icon', array(
        'label' => __('Icône titre Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_title_icon_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_title_icon_color', array(
        'label' => __('Couleur icône titre Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_bg', array(
        'label' => __('Couleur de fond widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_padding', array(
        'default' => '25px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_padding', array(
        'label' => __('Padding widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_radius', array(
        'label' => __('Border radius widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_shadow', array(
        'default' => '0 2px 10px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_shadow', array(
        'label' => __('Ombre widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_border', array(
        'default' => 'none',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_border', array(
        'label' => __('Bordure widget Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_title_color', array(
        'default' => '#1f2937',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_title_color', array(
        'label' => __('Couleur titre Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_title_size', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_title_size', array(
        'label' => __('Taille titre Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_columns', array(
        'default' => '1fr 1fr',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_columns', array(
        'label' => __('Colonnes grille Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_gap', array(
        'default' => '15px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_gap', array(
        'label' => __('Espacement grille Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_item_padding', array(
        'default' => '15px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_item_padding', array(
        'label' => __('Padding items Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_item_bg', array(
        'default' => '#f8fafc',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_item_bg', array(
        'label' => __('Couleur de fond items Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_item_radius', array(
        'default' => '8px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_item_radius', array(
        'label' => __('Border radius items Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_number_size', array(
        'default' => '24px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_number_size', array(
        'label' => __('Taille nombres Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_number_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_number_color', array(
        'label' => __('Couleur nombre 1 Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_number_color2', array(
        'default' => '#10b981',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_number_color2', array(
        'label' => __('Couleur nombre 2 Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_number_color3', array(
        'default' => '#f59e0b',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_number_color3', array(
        'label' => __('Couleur nombre 3 Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_number_color4', array(
        'default' => '#ef4444',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_number_color4', array(
        'label' => __('Couleur nombre 4 Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_label_size', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_label_size', array(
        'label' => __('Taille labels Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_label_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_stats_label_color', array(
        'label' => __('Couleur labels Statistiques', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_stats_formations_label', array(
        'default' => 'Formations',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_formations_label', array(
        'label' => __('Label Formations', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_students_label', array(
        'default' => 'Étudiants',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_students_label', array(
        'label' => __('Label Étudiants', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_instructors_label', array(
        'default' => 'Formateurs',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_instructors_label', array(
        'label' => __('Label Formateurs', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_success_rate', array(
        'default' => '95%',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_success_rate', array(
        'label' => __('Taux de réussite', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_stats_success_label', array(
        'default' => 'Réussite',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_stats_success_label', array(
        'label' => __('Label Réussite', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    // Widget Formations populaires
    $wp_customize->add_setting('formations_archive_popular_widget_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_popular_widget_enabled', array(
        'label' => __('Afficher le widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_popular_title', array(
        'default' => 'Formations Populaires',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_title', array(
        'label' => __('Titre widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_title_icon', array(
        'default' => 'fas fa-fire',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_title_icon', array(
        'label' => __('Icône titre Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_title_icon_color', array(
        'default' => '#f59e0b',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_popular_title_icon_color', array(
        'label' => __('Couleur icône titre Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_popular_count', array(
        'default' => 3,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('formations_archive_popular_count', array(
        'label' => __('Nombre de formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'number',
        'input_attrs' => array('min' => 1, 'max' => 10),
    ));

    $wp_customize->add_setting('formations_archive_popular_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_popular_bg', array(
        'label' => __('Couleur de fond widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_popular_padding', array(
        'default' => '25px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_padding', array(
        'label' => __('Padding widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_radius', array(
        'label' => __('Border radius widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_shadow', array(
        'default' => '0 2px 10px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_shadow', array(
        'label' => __('Ombre widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_border', array(
        'default' => 'none',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_border', array(
        'label' => __('Bordure widget Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_title_color', array(
        'default' => '#1f2937',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_popular_title_color', array(
        'label' => __('Couleur titre Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_popular_title_size', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_title_size', array(
        'label' => __('Taille titre Formations populaires', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_show_image', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_popular_show_image', array(
        'label' => __('Afficher les images', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_popular_image_size', array(
        'default' => '60px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_image_size', array(
        'label' => __('Taille des images', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_image_radius', array(
        'default' => '8px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_image_radius', array(
        'label' => __('Border radius des images', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_item_padding', array(
        'default' => '15px 0',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_item_padding', array(
        'label' => __('Padding des items', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_item_border_color', array(
        'default' => '#e5e7eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_popular_item_border_color', array(
        'label' => __('Couleur bordure des items', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_popular_item_title_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_item_title_size', array(
        'label' => __('Taille titre des items', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_item_title_color', array(
        'default' => '#1f2937',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_popular_item_title_color', array(
        'label' => __('Couleur titre des items', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_popular_item_meta_size', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_item_meta_size', array(
        'label' => __('Taille méta des items', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_item_meta_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_popular_item_meta_color', array(
        'label' => __('Couleur méta des items', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_popular_duration_icon', array(
        'default' => 'fas fa-clock',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_duration_icon', array(
        'label' => __('Icône durée', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_duration_default', array(
        'default' => '6 mois',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_duration_default', array(
        'label' => __('Durée par défaut', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_price_icon', array(
        'default' => 'fas fa-tag',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_price_icon', array(
        'label' => __('Icône prix', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_popular_price_default', array(
        'default' => 'Sur devis',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_popular_price_default', array(
        'label' => __('Prix par défaut', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    // Widget Contact
    $wp_customize->add_setting('formations_archive_contact_widget_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_contact_widget_enabled', array(
        'label' => __('Afficher le widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_contact_title', array(
        'default' => 'Besoin d\'aide ?',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_title', array(
        'label' => __('Titre widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_title_icon', array(
        'default' => 'fas fa-question-circle',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_title_icon', array(
        'label' => __('Icône titre Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_description', array(
        'default' => 'Notre équipe est là pour vous conseiller dans le choix de votre formation.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('formations_archive_contact_description', array(
        'label' => __('Description widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('formations_archive_contact_bg', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_contact_bg', array(
        'label' => __('Couleur de fond widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_contact_text_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_contact_text_color', array(
        'label' => __('Couleur texte widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_contact_padding', array(
        'default' => '25px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_padding', array(
        'label' => __('Padding widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_radius', array(
        'label' => __('Border radius widget Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_title_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_contact_title_color', array(
        'label' => __('Couleur titre Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_contact_title_size', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_title_size', array(
        'label' => __('Taille titre Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_desc_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_desc_size', array(
        'label' => __('Taille description Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_info_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_info_size', array(
        'label' => __('Taille infos Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_phone_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_contact_phone_enabled', array(
        'label' => __('Afficher le téléphone', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_contact_phone', array(
        'default' => '+33 1 23 45 67 89',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_phone', array(
        'label' => __('Numéro de téléphone', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_phone_icon', array(
        'default' => 'fas fa-phone',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_phone_icon', array(
        'label' => __('Icône téléphone', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_email_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_contact_email_enabled', array(
        'label' => __('Afficher l\'email', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_contact_email', array(
        'default' => 'conseil@centreformation.fr',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('formations_archive_contact_email', array(
        'label' => __('Adresse email', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'email',
    ));

    $wp_customize->add_setting('formations_archive_contact_email_icon', array(
        'default' => 'fas fa-envelope',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_email_icon', array(
        'label' => __('Icône email', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_btn_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_contact_btn_enabled', array(
        'label' => __('Afficher le bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_contact_btn_text', array(
        'default' => 'Nous Contacter',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_btn_text', array(
        'label' => __('Texte bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_btn_icon', array(
        'default' => 'fas fa-comments',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_btn_icon', array(
        'label' => __('Icône bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_btn_link', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('formations_archive_contact_btn_link', array(
        'label' => __('Lien bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'url',
    ));

    $wp_customize->add_setting('formations_archive_contact_btn_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_contact_btn_bg', array(
        'label' => __('Couleur de fond bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_contact_btn_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_contact_btn_color', array(
        'label' => __('Couleur texte bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_contact_btn_padding', array(
        'default' => '10px 20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_btn_padding', array(
        'label' => __('Padding bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_contact_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_contact_btn_radius', array(
        'label' => __('Border radius bouton Contact', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    // Widget Newsletter
    $wp_customize->add_setting('formations_archive_newsletter_widget_enabled', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('formations_archive_newsletter_widget_enabled', array(
        'label' => __('Afficher le widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_title', array(
        'default' => 'Newsletter',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_title', array(
        'label' => __('Titre widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_title_icon', array(
        'default' => 'fas fa-envelope-open',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_title_icon', array(
        'label' => __('Icône titre Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_title_icon_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_title_icon_color', array(
        'label' => __('Couleur icône titre Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_description', array(
        'default' => 'Recevez nos dernières formations et actualités.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_description', array(
        'label' => __('Description widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_bg', array(
        'label' => __('Couleur de fond widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_padding', array(
        'default' => '25px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_padding', array(
        'label' => __('Padding widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_radius', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_radius', array(
        'label' => __('Border radius widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_shadow', array(
        'default' => '0 2px 10px rgba(0,0,0,0.1)',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_shadow', array(
        'label' => __('Ombre widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_border', array(
        'default' => 'none',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_border', array(
        'label' => __('Bordure widget Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_title_color', array(
        'default' => '#1f2937',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_title_color', array(
        'label' => __('Couleur titre Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_title_size', array(
        'default' => '20px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_title_size', array(
        'label' => __('Taille titre Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_desc_color', array(
        'default' => '#6b7280',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_desc_color', array(
        'label' => __('Couleur description Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_desc_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_desc_size', array(
        'label' => __('Taille description Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_placeholder', array(
        'default' => 'Votre email',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_placeholder', array(
        'label' => __('Placeholder input Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_input_padding', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_input_padding', array(
        'label' => __('Padding input Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_input_border_color', array(
        'default' => '#e5e7eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_input_border_color', array(
        'label' => __('Couleur bordure input Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_input_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_input_radius', array(
        'label' => __('Border radius input Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_input_bg', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_input_bg', array(
        'label' => __('Couleur de fond input Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_input_size', array(
        'default' => '14px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_input_size', array(
        'label' => __('Taille texte input Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_btn_text', array(
        'default' => 'S\'abonner',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_btn_text', array(
        'label' => __('Texte bouton Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_btn_icon', array(
        'default' => 'fas fa-paper-plane',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_btn_icon', array(
        'label' => __('Icône bouton Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_btn_bg', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_btn_bg', array(
        'label' => __('Couleur de fond bouton Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_btn_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'formations_archive_newsletter_btn_color', array(
        'label' => __('Couleur texte bouton Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
    )));

    $wp_customize->add_setting('formations_archive_newsletter_btn_padding', array(
        'default' => '12px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_btn_padding', array(
        'label' => __('Padding bouton Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));

    $wp_customize->add_setting('formations_archive_newsletter_btn_radius', array(
        'default' => '6px',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('formations_archive_newsletter_btn_radius', array(
        'label' => __('Border radius bouton Newsletter', 'textdomain'),
        'section' => 'formations_archive_sidebar_widgets',
        'type' => 'text',
    ));
}
add_action('customize_register', 'homepage_customize_register');

/**
 * Get homepage sections in order
 */
function get_homepage_sections_order() {
    $order = get_theme_mod('homepage_sections_order', 'hero,stats,about,formations,why_us,testimonials,team,cta');
    return explode(',', $order);
}

/**
 * Enqueue FontAwesome et styles personnalisés
 */
function homepage_enqueue_scripts() {
    // FontAwesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    
    // Bootstrap (optionnel, à adapter selon votre thème)
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
    wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), null, true);
    
    // Scripts personnalisés pour le slider
    wp_enqueue_script('homepage-scripts', get_template_directory_uri() . '/js/homepage.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'homepage_enqueue_scripts');