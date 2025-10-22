<?php
/**
 * Elegant Tags Theme Functions
 * Enqueue styles and scripts for the elegant tags page
 */

// Enqueue styles and scripts for the elegant tags page
function elegant_tags_enqueue_assets() {
    // Only enqueue on tag pages
    if (is_tag() || is_page_template('tag.php')) {
        wp_enqueue_style(
            'elegant-tags-style',
            get_template_directory_uri() . '/assets/css/elegant-tags.css',
            array(),
            '1.0.0'
        );
        
        wp_enqueue_script(
            'elegant-tags-script',
            get_template_directory_uri() . '/assets/js/elegant-tags.js',
            array(),
            '1.0.0',
            true
        );
        
        // Add Google Fonts
        wp_enqueue_style(
            'google-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
            array(),
            '1.0.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'elegant_tags_enqueue_assets');

// Add custom fields for tags
function elegant_tags_add_custom_fields() {
    add_action('edit_tag_form_fields', 'elegant_tags_edit_form_fields');
    add_action('add_tag_form_fields', 'elegant_tags_add_form_fields');
    add_action('edited_post_tag', 'elegant_tags_save_custom_fields');
    add_action('create_post_tag', 'elegant_tags_save_custom_fields');
}
add_action('init', 'elegant_tags_add_custom_fields');

// Add custom fields to edit tag form
function elegant_tags_edit_form_fields($tag) {
    $tag_color = get_term_meta($tag->term_id, 'tag_color', true);
    $tag_icon = get_term_meta($tag->term_id, 'tag_icon', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="tag_color"><?php _e('Couleur de l\'étiquette'); ?></label>
        </th>
        <td>
            <input type="color" name="tag_color" id="tag_color" value="<?php echo esc_attr($tag_color ? $tag_color : '#3B82F6'); ?>" />
            <p class="description"><?php _e('Choisissez une couleur pour cette étiquette'); ?></p>
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="tag_icon"><?php _e('Icône de l\'étiquette'); ?></label>
        </th>
        <td>
            <input type="text" name="tag_icon" id="tag_icon" value="<?php echo esc_attr($tag_icon); ?>" />
            <p class="description"><?php _e('Code d\'icône (optionnel)'); ?></p>
        </td>
    </tr>
    <?php
}

// Add custom fields to add tag form
function elegant_tags_add_form_fields() {
    ?>
    <div class="form-field">
        <label for="tag_color"><?php _e('Couleur de l\'étiquette'); ?></label>
        <input type="color" name="tag_color" id="tag_color" value="#3B82F6" />
        <p class="description"><?php _e('Choisissez une couleur pour cette étiquette'); ?></p>
    </div>
    <div class="form-field">
        <label for="tag_icon"><?php _e('Icône de l\'étiquette'); ?></label>
        <input type="text" name="tag_icon" id="tag_icon" value="" />
        <p class="description"><?php _e('Code d\'icône (optionnel)'); ?></p>
    </div>
    <?php
}

// Save custom fields
function elegant_tags_save_custom_fields($term_id) {
    if (isset($_POST['tag_color'])) {
        update_term_meta($term_id, 'tag_color', sanitize_hex_color($_POST['tag_color']));
    }
    if (isset($_POST['tag_icon'])) {
        update_term_meta($term_id, 'tag_icon', sanitize_text_field($_POST['tag_icon']));
    }
}

// Add custom body class for tags page
function elegant_tags_body_class($classes) {
    if (is_tag() || is_page_template('tag.php')) {
        $classes[] = 'elegant-tags-page-body';
    }
    return $classes;
}
add_filter('body_class', 'elegant_tags_body_class');

// Add custom title for tags page
function elegant_tags_wp_title($title, $sep) {
    if (is_tag()) {
        $tag = get_queried_object();
        $title = sprintf('Étiquette: %s | %s', $tag->name, get_bloginfo('name'));
    }
    return $title;
}
add_filter('wp_title', 'elegant_tags_wp_title', 10, 2);

// Add structured data for tags
function elegant_tags_structured_data() {
    if (is_tag()) {
        $tag = get_queried_object();
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $tag->name,
            'description' => $tag->description,
            'url' => get_tag_link($tag->term_id),
            'mainEntity' => array(
                '@type' => 'ItemList',
                'numberOfItems' => $tag->count,
                'name' => sprintf('Articles étiquetés "%s"', $tag->name)
            )
        );
        
        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'elegant_tags_structured_data');

// Add admin styles for custom fields
function elegant_tags_admin_styles() {
    ?>
    <style>
        .form-field input[type="color"] {
            width: 50px;
            height: 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .form-field input[type="color"]::-webkit-color-swatch-wrapper {
            padding: 0;
        }
        
        .form-field input[type="color"]::-webkit-color-swatch {
            border: none;
            border-radius: 4px;
        }
    </style>
    <?php
}
add_action('admin_head-edit-tags.php', 'elegant_tags_admin_styles');
add_action('admin_head-term.php', 'elegant_tags_admin_styles');

// Register custom REST API endpoints for AJAX functionality
function elegant_tags_register_rest_routes() {
    register_rest_route('elegant-tags/v1', '/search', array(
        'methods' => 'GET',
        'callback' => 'elegant_tags_search_callback',
        'permission_callback' => '__return_true'
    ));
}
add_action('rest_api_init', 'elegant_tags_register_rest_routes');

// Search callback for AJAX requests
function elegant_tags_search_callback($request) {
    $search = $request->get_param('search');
    $limit = $request->get_param('limit') ?: 20;
    
    $tags = get_tags(array(
        'search' => $search,
        'number' => $limit,
        'orderby' => 'count',
        'order' => 'DESC'
    ));
    
    $results = array();
    foreach ($tags as $tag) {
        $results[] = array(
            'id' => $tag->term_id,
            'name' => $tag->name,
            'count' => $tag->count,
            'link' => get_tag_link($tag->term_id),
            'color' => get_term_meta($tag->term_id, 'tag_color', true),
            'description' => $tag->description
        );
    }
    
    return rest_ensure_response($results);
}

// Add theme support
function elegant_tags_theme_support() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'elegant_tags_theme_support');

// Optimize tag queries
function elegant_tags_optimize_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_tag()) {
            $query->set('posts_per_page', 12);
            $query->set('meta_query', array(
                array(
                    'key' => '_thumbnail_id',
                    'compare' => 'EXISTS'
                )
            ));
        }
    }
}
add_action('pre_get_posts', 'elegant_tags_optimize_queries');