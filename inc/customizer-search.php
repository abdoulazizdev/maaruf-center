<?php
/**
 * Customizer pour la page de recherche
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ajouter les options de personnalisation pour la page de recherche
 */
add_action('customize_register', 'search_page_customizer_settings');
function search_page_customizer_settings($wp_customize) {
    
    // Section pour la page de recherche
    $wp_customize->add_section('search_page_settings', array(
        'title' => __('Page de Recherche', 'textdomain'),
        'priority' => 31,
        'description' => __('Personnalisez l\'apparence de la page de résultats de recherche', 'textdomain'),
    ));

    // === EN-TÊTE DE RECHERCHE ===
    $wp_customize->add_setting('search_header_bg_start', array(
        'default' => '#f8fafc',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_header_bg_start', array(
        'label' => __('Couleur de fond début - En-tête', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    $wp_customize->add_setting('search_header_bg_end', array(
        'default' => '#e2e8f0',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_header_bg_end', array(
        'label' => __('Couleur de fond fin - En-tête', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    $wp_customize->add_setting('search_header_title_color', array(
        'default' => '#1e293b',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_header_title_color', array(
        'label' => __('Couleur titre', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    $wp_customize->add_setting('search_header_subtitle_color', array(
        'default' => '#64748b',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_header_subtitle_color', array(
        'label' => __('Couleur sous-titre', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    // === COULEURS PRINCIPALES ===
    $wp_customize->add_setting('search_primary_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_primary_color', array(
        'label' => __('Couleur principale', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    $wp_customize->add_setting('search_primary_hover_color', array(
        'default' => '#1d4ed8',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_primary_hover_color', array(
        'label' => __('Couleur principale au survol', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    $wp_customize->add_setting('search_success_color', array(
        'default' => '#22c55e',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'search_success_color', array(
        'label' => __('Couleur succès', 'textdomain'),
        'section' => 'search_page_settings',
    )));

    // === ICÔNES ===
    $wp_customize->add_setting('search_button_icon', array(
        'default' => 'fas fa-search',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('search_button_icon', array(
        'label' => __('Icône bouton recherche', 'textdomain'),
        'section' => 'search_page_settings',
        'type' => 'text',
        'description' => __('Classe Font Awesome (ex: fas fa-search)', 'textdomain'),
    ));

    $wp_customize->add_setting('search_filter_icon', array(
        'default' => 'fas fa-filter',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('search_filter_icon', array(
        'label' => __('Icône filtres', 'textdomain'),
        'section' => 'search_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('search_sort_icon', array(
        'default' => 'fas fa-sort',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('search_sort_icon', array(
        'label' => __('Icône tri', 'textdomain'),
        'section' => 'search_page_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('search_no_results_icon', array(
        'default' => 'fas fa-search',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('search_no_results_icon', array(
        'label' => __('Icône aucun résultat', 'textdomain'),
        'section' => 'search_page_settings',
        'type' => 'text',
    ));

    // === TEXTES PERSONNALISABLES ===
    $search_texts = array(
        'search_results_title' => array('default' => 'Résultats de recherche', 'label' => 'Titre résultats'),
        'search_empty_title' => array('default' => 'Rechercher du contenu', 'label' => 'Titre page vide'),
        'search_empty_subtitle' => array('default' => 'Utilisez le formulaire ci-dessous pour rechercher du contenu', 'label' => 'Sous-titre page vide'),
        'search_placeholder' => array('default' => 'Rechercher des formations, formateurs, étudiants, événements...', 'label' => 'Placeholder recherche'),
        'search_button_text' => array('default' => 'Rechercher', 'label' => 'Texte bouton'),
        'search_filter_title' => array('default' => 'Filtrer par type :', 'label' => 'Titre filtres'),
        'search_filter_all' => array('default' => 'Tout', 'label' => 'Filtre tout'),
        'search_sort_title' => array('default' => 'Trier par :', 'label' => 'Titre tri'),
        'search_sort_relevance' => array('default' => 'Pertinence', 'label' => 'Tri pertinence'),
        'search_sort_date' => array('default' => 'Plus récent', 'label' => 'Tri date'),
        'search_sort_title_az' => array('default' => 'Titre A-Z', 'label' => 'Tri titre'),
        'search_sort_modified' => array('default' => 'Dernière modification', 'label' => 'Tri modification'),
        'search_read_more' => array('default' => 'Voir plus', 'label' => 'Voir plus'),
        'search_prev' => array('default' => 'Précédent', 'label' => 'Précédent'),
        'search_next' => array('default' => 'Suivant', 'label' => 'Suivant'),
        'search_no_results_title' => array('default' => 'Aucun résultat trouvé', 'label' => 'Titre aucun résultat'),
        'search_no_results_text' => array('default' => 'Désolé, aucun contenu ne correspond à votre recherche. Essayez avec des mots-clés différents.', 'label' => 'Texte aucun résultat'),
        'search_suggestions_title' => array('default' => 'Suggestions :', 'label' => 'Titre suggestions'),
        'search_suggestion_1' => array('default' => 'Vérifiez l\'orthographe', 'label' => 'Suggestion 1'),
        'search_suggestion_2' => array('default' => 'Utilisez des mots-clés plus généraux', 'label' => 'Suggestion 2'),
        'search_suggestion_3' => array('default' => 'Essayez des synonymes', 'label' => 'Suggestion 3'),
        'search_suggestion_4' => array('default' => 'Réduisez le nombre de mots', 'label' => 'Suggestion 4'),
        'search_popular_title' => array('default' => 'Contenu populaire :', 'label' => 'Titre contenu populaire'),
    );

    foreach ($search_texts as $key => $config) {
        $wp_customize->add_setting($key, array(
            'default' => $config['default'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control($key, array(
            'label' => __($config['label'], 'textdomain'),
            'section' => 'search_page_settings',
            'type' => strpos($config['default'], '\n') !== false ? 'textarea' : 'text',
        ));
    }
}