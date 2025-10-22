<?php
// === TRADUCTION PERSONNALISÉE VIA CUSTOMIZER ===

// Charger les traductions depuis la base
function tc_get_translations() {
    return get_option('tc_translations', []);
}

// Enregistrer les traductions
function tc_save_translations($translations) {
    update_option('tc_translations', $translations);
}

// Langues supportées (modifiable dynamiquement si besoin)
function tc_get_supported_languages() {
    return get_option('tc_supported_languages', ['fr', 'ar']);
}

// Ajouter une page dans le menu admin
add_action('customize_register', 'tc_customize_register');
function tc_customize_register($wp_customize) {
    $languages = tc_get_supported_languages();
    $translations = tc_get_translations();

    // Section principale
    $wp_customize->add_section('tc_translations_section', [
        'title'    => __('Traductions personnalisées', 'tc'),
        'priority' => 30,
    ]);

    // Ajouter un champ pour chaque texte/langue
    foreach ($translations as $lang => $texts) {
        foreach ($texts as $key => $value) {
            $setting_id = "tc_translations[{$lang}][{$key}]";

            $wp_customize->add_setting($setting_id, [
                'default' => $value,
                'sanitize_callback' => 'sanitize_text_field',
                'type' => 'option',
            ]);

            $label = ucfirst($lang) . ' : "' . $key . '"';

            $wp_customize->add_control($setting_id, [
                'label'    => $label,
                'section'  => 'tc_translations_section',
                'type'     => 'text',
            ]);
        }
    }
}

// Utilitaire d'affichage multilingue
function get_current_language() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], tc_get_supported_languages())) {
        return $_GET['lang'];
    }

    return 'fr';
}

function __tc($text, $lang = null) {
    if (!$lang) $lang = get_current_language();

    $translations = tc_get_translations();

    if (!empty($translations[$lang][$text])) {
        return $translations[$lang][$text];
    } elseif (!empty($translations['fr'][$text])) {
        return $translations['fr'][$text];
    }

    return $text;
}

// Ajouter l'option d'exportation des traductions
add_action('admin_menu', function () {
    add_submenu_page(
        'themes.php',
        'Exporter les traductions',
        'Exporter traductions',
        'manage_options',
        'tc-export-translations',
        'tc_export_translations_page'
    );
});

// Page d'exportation
function tc_export_translations_page() {
    if (!current_user_can('manage_options')) return;

    $translations = tc_get_translations();
    $json = json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    echo '<div class="wrap"><h1>Exportation des traductions</h1>';
    echo '<textarea readonly rows="20" style="width:100%; font-family:monospace;">' . esc_textarea($json) . '</textarea>';
    echo '</div>';
}

// Ajouter automatiquement dir="rtl" pour l'arabe
add_filter('language_attributes', function ($output) {
    $lang = get_current_language();
    if ($lang === 'ar') {
        $output .= ' dir="rtl"';
    }
    return $output;
});

add_action('admin_menu', 'tc_add_admin_menu');

function tc_add_admin_menu() {
    add_menu_page(
        'Traductions personnalisées',
        'Traductions',
        'manage_options',
        'tc-translations',
        'tc_translations_page',
        'dashicons-translation',
        80
    );
}
function tc_translations_page() {
    if (!current_user_can('manage_options')) return;

    $supported_langs = ['fr', 'ar']; // tu peux le rendre dynamique plus tard
    $translations = get_option('tc_translations', []);
    $message = '';

    // Enregistrement
    if (isset($_POST['tc_save_translations'])) {
        foreach ($supported_langs as $lang) {
            foreach ($_POST['translations'][$lang] as $key => $value) {
                $translations[$lang][$key] = sanitize_text_field($value);
            }
        }
        update_option('tc_translations', $translations);
        $message = '<div class="updated"><p>Traductions enregistrées avec succès.</p></div>';
    }

    // Formulaire HTML
    echo '<div class="wrap"><h1>Traductions personnalisées</h1>';
    echo $message;
    echo '<form method="post">';
    echo '<table class="widefat fixed striped"><thead><tr><th>Texte</th>';
    foreach ($supported_langs as $lang) {
        echo "<th>Traduction ($lang)</th>";
    }
    echo '</tr></thead><tbody>';

    // Liste des textes à traduire
    $texts_to_translate = array_unique(array_merge(
        array_keys($translations['fr'] ?? []),
        array_keys($translations['ar'] ?? [])
    ));

    foreach ($texts_to_translate as $text) {
        echo '<tr>';
        echo '<td><strong>' . esc_html($text) . '</strong></td>';
        foreach ($supported_langs as $lang) {
            $value = $translations[$lang][$text] ?? '';
            echo '<td><input type="text" name="translations[' . $lang . '][' . esc_attr($text) . ']" value="' . esc_attr($value) . '" style="width: 100%;" /></td>';
        }
        echo '</tr>';
    }

    // Ligne vide pour ajout
    echo '<tr>';
    echo '<td><input type="text" name="new_text" placeholder="Nouveau texte..." /></td>';
    foreach ($supported_langs as $lang) {
        echo '<td><input type="text" name="translations[' . $lang . '][__new__]" placeholder="Traduction..." /></td>';
    }
    echo '</tr>';

    echo '</tbody></table><br>';
    echo '<input type="submit" name="tc_save_translations" class="button button-primary" value="Enregistrer les traductions">';
    echo '</form></div>';

    // Gestion du nouveau texte à traduire
    if (!empty($_POST['new_text']) && !empty($_POST['translations'])) {
        $new_key = sanitize_text_field($_POST['new_text']);
        foreach ($supported_langs as $lang) {
            $translations[$lang][$new_key] = sanitize_text_field($_POST['translations'][$lang]['__new__'] ?? '');
        }
        update_option('tc_translations', $translations);
        echo '<script>location.reload();</script>'; // Recharge la page pour voir les nouveaux champs
    }
}

