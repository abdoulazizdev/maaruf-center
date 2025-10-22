<?php
/**
 * Template pour l'archive des formations - Entièrement personnalisable
 */

get_header(); ?>

<main class="site-main formations-archive">
    <!-- En-tête de l'archive -->
    <?php if (get_theme_mod('formations_archive_header_enabled', true)) : ?>
    <header class="archive-header" style="
        text-align: center; 
        margin-bottom: 50px; 
        padding: <?php echo get_theme_mod('formations_archive_header_padding', '60px 0'); ?>; 
        background: <?php echo get_theme_mod('formations_archive_header_bg', 'linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%)'); ?>; 
        border-radius: <?php echo get_theme_mod('formations_archive_header_radius', '12px'); ?>;
    ">
        <div class="container">
            <?php if (get_theme_mod('formations_archive_header_icon')) : ?>
                <div class="archive-icon" style="
                    font-size: <?php echo get_theme_mod('formations_archive_header_icon_size', '48px'); ?>; 
                    color: <?php echo get_theme_mod('formations_archive_header_icon_color', '#2563eb'); ?>; 
                    margin-bottom: 20px;
                ">
                    <i class="<?php echo esc_attr(get_theme_mod('formations_archive_header_icon', 'fas fa-graduation-cap')); ?>"></i>
                </div>
            <?php endif; ?>
            
            <h1 class="archive-title" style="
                font-size: <?php echo get_theme_mod('formations_archive_title_size', '42px'); ?>; 
                color: <?php echo get_theme_mod('formations_archive_title_color', '#1a202c'); ?>; 
                margin-bottom: 15px;
                font-weight: <?php echo get_theme_mod('formations_archive_title_weight', '700'); ?>;
            ">
                <?php echo esc_html(get_theme_mod('formations_archive_title', 'Nos Formations')); ?>
            </h1>
            
            <?php if (get_theme_mod('formations_archive_description')) : ?>
                <p class="archive-description" style="
                    font-size: <?php echo get_theme_mod('formations_archive_desc_size', '18px'); ?>; 
                    color: <?php echo get_theme_mod('formations_archive_desc_color', '#718096'); ?>; 
                    max-width: <?php echo get_theme_mod('formations_archive_desc_width', '600px'); ?>; 
                    margin: 0 auto;
                ">
                    <?php echo esc_html(get_theme_mod('formations_archive_description', 'Découvrez notre catalogue complet de formations professionnelles conçues pour développer vos compétences.')); ?>
                </p>
            <?php endif; ?>
            
            <?php if (get_theme_mod('formations_archive_header_btn_enabled', false)) : ?>
                <div style="margin-top: 30px;">
                    <a href="<?php echo esc_url(get_theme_mod('formations_archive_header_btn_link', '#')); ?>" 
                       class="btn btn-primary" 
                       style="
                           background: <?php echo get_theme_mod('formations_archive_header_btn_bg', '#2563eb'); ?>;
                           color: <?php echo get_theme_mod('formations_archive_header_btn_color', '#ffffff'); ?>;
                           padding: <?php echo get_theme_mod('formations_archive_header_btn_padding', '12px 24px'); ?>;
                           border-radius: <?php echo get_theme_mod('formations_archive_header_btn_radius', '6px'); ?>;
                           text-decoration: none;
                           display: inline-flex;
                           align-items: center;
                           gap: 8px;
                       ">
                        <?php if (get_theme_mod('formations_archive_header_btn_icon')) : ?>
                            <i class="<?php echo esc_attr(get_theme_mod('formations_archive_header_btn_icon', 'fas fa-play')); ?>"></i>
                        <?php endif; ?>
                        <?php echo esc_html(get_theme_mod('formations_archive_header_btn_text', 'Découvrir')); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <?php endif; ?>

    <div class="container">
        <div class="row">
            <!-- Contenu principal -->
            <div class="col-<?php echo get_theme_mod('formations_archive_content_width', '8'); ?>">
                <!-- Filtres -->
                <?php if (get_theme_mod('formations_archive_filters_enabled', true)) : ?>
                <div class="formations-filters" style="
                    background: <?php echo get_theme_mod('formations_archive_filters_bg', '#ffffff'); ?>; 
                    padding: <?php echo get_theme_mod('formations_archive_filters_padding', '20px'); ?>; 
                    border-radius: <?php echo get_theme_mod('formations_archive_filters_radius', '12px'); ?>; 
                    box-shadow: <?php echo get_theme_mod('formations_archive_filters_shadow', '0 2px 10px rgba(0,0,0,0.1)'); ?>; 
                    margin-bottom: 30px;
                    border: <?php echo get_theme_mod('formations_archive_filters_border', 'none'); ?>;
                ">
                    <form method="get" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                        <?php if (get_theme_mod('formations_archive_filter_category_enabled', true)) : ?>
                            <label for="category-filter" style="color: <?php echo get_theme_mod('formations_archive_filters_label_color', '#374151'); ?>;">
                                <i class="<?php echo esc_attr(get_theme_mod('formations_archive_filter_category_icon', 'fas fa-folder')); ?>"></i>
                                <?php echo esc_html(get_theme_mod('formations_archive_filter_category_label', 'Catégorie:')); ?>
                            </label>
                            <select name="formation_category" id="category-filter" style="
                                padding: 8px 12px; 
                                border: 2px solid <?php echo get_theme_mod('formations_archive_filters_border_color', '#e5e7eb'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_filters_input_radius', '6px'); ?>;
                                background: <?php echo get_theme_mod('formations_archive_filters_input_bg', '#ffffff'); ?>;
                            ">
                                <option value=""><?php echo esc_html(get_theme_mod('formations_archive_filter_category_all', 'Toutes les catégories')); ?></option>
                                <?php
                                $categories = get_terms(array(
                                    'taxonomy' => 'formation_category',
                                    'hide_empty' => false,
                                ));
                                foreach ($categories as $category) {
                                    $selected = isset($_GET['formation_category']) && $_GET['formation_category'] === $category->slug ? 'selected' : '';
                                    echo '<option value="' . $category->slug . '" ' . $selected . '>' . $category->name . '</option>';
                                }
                                ?>
                            </select>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('formations_archive_filter_level_enabled', true)) : ?>
                            <label for="level-filter" style="color: <?php echo get_theme_mod('formations_archive_filters_label_color', '#374151'); ?>;">
                                <i class="<?php echo esc_attr(get_theme_mod('formations_archive_filter_level_icon', 'fas fa-signal')); ?>"></i>
                                <?php echo esc_html(get_theme_mod('formations_archive_filter_level_label', 'Niveau:')); ?>
                            </label>
                            <select name="formation_level" id="level-filter" style="
                                padding: 8px 12px; 
                                border: 2px solid <?php echo get_theme_mod('formations_archive_filters_border_color', '#e5e7eb'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_filters_input_radius', '6px'); ?>;
                                background: <?php echo get_theme_mod('formations_archive_filters_input_bg', '#ffffff'); ?>;
                            ">
                                <option value=""><?php echo esc_html(get_theme_mod('formations_archive_filter_level_all', 'Tous les niveaux')); ?></option>
                                <?php
                                $levels = get_terms(array(
                                    'taxonomy' => 'formation_level',
                                    'hide_empty' => false,
                                ));
                                foreach ($levels as $level) {
                                    $selected = isset($_GET['formation_level']) && $_GET['formation_level'] === $level->slug ? 'selected' : '';
                                    echo '<option value="' . $level->slug . '" ' . $selected . '>' . $level->name . '</option>';
                                }
                                ?>
                            </select>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('formations_archive_filter_sort_enabled', true)) : ?>
                            <label for="sort-filter" style="color: <?php echo get_theme_mod('formations_archive_filters_label_color', '#374151'); ?>;">
                                <i class="<?php echo esc_attr(get_theme_mod('formations_archive_filter_sort_icon', 'fas fa-sort')); ?>"></i>
                                <?php echo esc_html(get_theme_mod('formations_archive_filter_sort_label', 'Trier par:')); ?>
                            </label>
                            <select name="sort" id="sort-filter" style="
                                padding: 8px 12px; 
                                border: 2px solid <?php echo get_theme_mod('formations_archive_filters_border_color', '#e5e7eb'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_filters_input_radius', '6px'); ?>;
                                background: <?php echo get_theme_mod('formations_archive_filters_input_bg', '#ffffff'); ?>;
                            ">
                                <option value="date" <?php selected(isset($_GET['sort']) ? $_GET['sort'] : '', 'date'); ?>><?php echo esc_html(get_theme_mod('formations_archive_filter_sort_date', 'Plus récent')); ?></option>
                                <option value="title" <?php selected(isset($_GET['sort']) ? $_GET['sort'] : '', 'title'); ?>><?php echo esc_html(get_theme_mod('formations_archive_filter_sort_title', 'Nom A-Z')); ?></option>
                                <option value="popularity" <?php selected(isset($_GET['sort']) ? $_GET['sort'] : '', 'popularity'); ?>><?php echo esc_html(get_theme_mod('formations_archive_filter_sort_popularity', 'Popularité')); ?></option>
                            </select>
                        <?php endif; ?>
                        
                        <button type="submit" class="btn btn-secondary" style="
                            background: <?php echo get_theme_mod('formations_archive_filter_btn_bg', '#6b7280'); ?>;
                            color: <?php echo get_theme_mod('formations_archive_filter_btn_color', '#ffffff'); ?>;
                            padding: <?php echo get_theme_mod('formations_archive_filter_btn_padding', '8px 16px'); ?>;
                            border: none;
                            border-radius: <?php echo get_theme_mod('formations_archive_filter_btn_radius', '6px'); ?>;
                            cursor: pointer;
                        ">
                            <i class="<?php echo esc_attr(get_theme_mod('formations_archive_filter_btn_icon', 'fas fa-filter')); ?>"></i>
                            <?php echo esc_html(get_theme_mod('formations_archive_filter_btn_text', 'Filtrer')); ?>
                        </button>
                        
                        <a href="<?php echo get_post_type_archive_link('formation'); ?>" class="btn btn-outline" style="
                            background: transparent;
                            color: <?php echo get_theme_mod('formations_archive_filter_reset_color', '#6b7280'); ?>;
                            padding: <?php echo get_theme_mod('formations_archive_filter_btn_padding', '8px 16px'); ?>;
                            border: 2px solid <?php echo get_theme_mod('formations_archive_filter_reset_color', '#6b7280'); ?>;
                            border-radius: <?php echo get_theme_mod('formations_archive_filter_btn_radius', '6px'); ?>;
                            text-decoration: none;
                        ">
                            <i class="<?php echo esc_attr(get_theme_mod('formations_archive_filter_reset_icon', 'fas fa-undo')); ?>"></i>
                            <?php echo esc_html(get_theme_mod('formations_archive_filter_reset_text', 'Réinitialiser')); ?>
                        </a>
                    </form>
                </div>
                <?php endif; ?>

                <!-- Grille des formations -->
                <?php if (have_posts()) : ?>
                    <div class="formation-grid" style="
                        display: grid; 
                        grid-template-columns: repeat(auto-fit, minmax(<?php echo get_theme_mod('formations_archive_card_min_width', '300px'); ?>, 1fr)); 
                        gap: <?php echo get_theme_mod('formations_archive_card_gap', '30px'); ?>;
                    ">
                        <?php while (have_posts()) : the_post(); ?>
                            <div class="formation-card" style="
                                background: <?php echo get_theme_mod('formations_archive_card_bg', '#ffffff'); ?>;
                                border-radius: <?php echo get_theme_mod('formations_archive_card_radius', '12px'); ?>;
                                box-shadow: <?php echo get_theme_mod('formations_archive_card_shadow', '0 4px 6px rgba(0, 0, 0, 0.1)'); ?>;
                                overflow: hidden;
                                transition: transform 0.3s ease, box-shadow 0.3s ease;
                                border: <?php echo get_theme_mod('formations_archive_card_border', 'none'); ?>;
                            " onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='<?php echo get_theme_mod('formations_archive_card_hover_shadow', '0 8px 25px rgba(0, 0, 0, 0.15)'); ?>'" 
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='<?php echo get_theme_mod('formations_archive_card_shadow', '0 4px 6px rgba(0, 0, 0, 0.1)'); ?>'">
                                
                                <?php if (get_theme_mod('formations_archive_card_image_enabled', true)) : ?>
                                    <div class="formation-image" style="
                                        height: <?php echo get_theme_mod('formations_archive_card_image_height', '200px'); ?>;
                                        overflow: hidden;
                                        position: relative;
                                    ">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                                 alt="<?php the_title(); ?>" 
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else : ?>
                                            <img src="<?php echo get_theme_mod('formations_archive_card_default_image', 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=400'); ?>" 
                                                 alt="<?php the_title(); ?>" 
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php endif; ?>
                                        
                                        <?php if (get_theme_mod('formations_archive_card_overlay_enabled', true)) : ?>
                                            <div class="card-overlay" style="
                                                position: absolute;
                                                top: 0;
                                                left: 0;
                                                right: 0;
                                                bottom: 0;
                                                background: <?php echo get_theme_mod('formations_archive_card_overlay_bg', 'rgba(0, 0, 0, 0.5)'); ?>;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                opacity: 0;
                                                transition: opacity 0.3s ease;
                                            " onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                                                <a href="<?php the_permalink(); ?>" style="
                                                    background: <?php echo get_theme_mod('formations_archive_card_overlay_btn_bg', '#ffffff'); ?>;
                                                    color: <?php echo get_theme_mod('formations_archive_card_overlay_btn_color', '#1a202c'); ?>;
                                                    padding: <?php echo get_theme_mod('formations_archive_card_overlay_btn_padding', '10px 20px'); ?>;
                                                    border-radius: <?php echo get_theme_mod('formations_archive_card_overlay_btn_radius', '6px'); ?>;
                                                    text-decoration: none;
                                                    font-weight: 500;
                                                    display: inline-flex;
                                                    align-items: center;
                                                    gap: 8px;
                                                ">
                                                    <i class="<?php echo esc_attr(get_theme_mod('formations_archive_card_overlay_btn_icon', 'fas fa-eye')); ?>"></i>
                                                    <?php echo esc_html(get_theme_mod('formations_archive_card_overlay_btn_text', 'Voir détails')); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="formation-content" style="padding: <?php echo get_theme_mod('formations_archive_card_content_padding', '20px'); ?>;">
                                    <h3 class="formation-title" style="
                                        margin: 0 0 15px 0;
                                        font-size: <?php echo get_theme_mod('formations_archive_card_title_size', '20px'); ?>;
                                        color: <?php echo get_theme_mod('formations_archive_card_title_color', '#1a202c'); ?>;
                                        font-weight: <?php echo get_theme_mod('formations_archive_card_title_weight', '600'); ?>;
                                        line-height: 1.3;
                                    ">
                                        <a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    
                                    <?php if (get_theme_mod('formations_archive_card_meta_enabled', true)) : ?>
                                        <div class="formation-meta" style="
                                            display: flex;
                                            gap: 15px;
                                            margin-bottom: 15px;
                                            font-size: <?php echo get_theme_mod('formations_archive_card_meta_size', '14px'); ?>;
                                            color: <?php echo get_theme_mod('formations_archive_card_meta_color', '#6b7280'); ?>;
                                            flex-wrap: wrap;
                                        ">
                                            <?php if (get_theme_mod('formations_archive_card_duration_enabled', true)) : ?>
                                                <span style="display: flex; align-items: center; gap: 5px;">
                                                    <i class="<?php echo esc_attr(get_theme_mod('formations_archive_card_duration_icon', 'fas fa-clock')); ?>" style="color: <?php echo get_theme_mod('formations_archive_card_meta_icon_color', '#9ca3af'); ?>;"></i>
                                                    <?php echo esc_html(get_post_meta(get_the_ID(), 'duration', true) ?: get_theme_mod('formations_archive_card_duration_default', '6 mois')); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if (get_theme_mod('formations_archive_card_price_enabled', true)) : ?>
                                                <span style="display: flex; align-items: center; gap: 5px;">
                                                    <i class="<?php echo esc_attr(get_theme_mod('formations_archive_card_price_icon', 'fas fa-tag')); ?>" style="color: <?php echo get_theme_mod('formations_archive_card_meta_icon_color', '#9ca3af'); ?>;"></i>
                                                    <?php echo esc_html(get_post_meta(get_the_ID(), 'price', true) ?: get_theme_mod('formations_archive_card_price_default', 'Sur devis')); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if (get_theme_mod('formations_archive_card_level_enabled', true)) : ?>
                                                <span style="display: flex; align-items: center; gap: 5px;">
                                                    <i class="<?php echo esc_attr(get_theme_mod('formations_archive_card_level_icon', 'fas fa-signal')); ?>" style="color: <?php echo get_theme_mod('formations_archive_card_meta_icon_color', '#9ca3af'); ?>;"></i>
                                                    <?php echo esc_html(get_post_meta(get_the_ID(), 'level', true) ?: get_theme_mod('formations_archive_card_level_default', 'Tous niveaux')); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (get_theme_mod('formations_archive_card_excerpt_enabled', true)) : ?>
                                        <div class="formation-excerpt" style="
                                            margin-bottom: 15px;
                                            color: <?php echo get_theme_mod('formations_archive_card_excerpt_color', '#4b5563'); ?>;
                                            font-size: <?php echo get_theme_mod('formations_archive_card_excerpt_size', '14px'); ?>;
                                            line-height: 1.5;
                                        ">
                                            <?php echo wp_trim_words(get_the_excerpt(), get_theme_mod('formations_archive_card_excerpt_length', 20)); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (get_theme_mod('formations_archive_card_categories_enabled', true)) : ?>
                                        <?php 
                                        $categories = get_the_terms(get_the_ID(), 'formation_category');
                                        if ($categories && !is_wp_error($categories)) : ?>
                                            <div class="formation-categories" style="margin-bottom: 15px;">
                                                <?php foreach ($categories as $category) : ?>
                                                    <span style="
                                                        background: <?php echo get_theme_mod('formations_archive_card_category_bg', '#e5e7eb'); ?>;
                                                        color: <?php echo get_theme_mod('formations_archive_card_category_color', '#374151'); ?>;
                                                        padding: <?php echo get_theme_mod('formations_archive_card_category_padding', '4px 8px'); ?>;
                                                        border-radius: <?php echo get_theme_mod('formations_archive_card_category_radius', '12px'); ?>;
                                                        font-size: <?php echo get_theme_mod('formations_archive_card_category_size', '12px'); ?>;
                                                        margin-right: 5px;
                                                        display: inline-block;
                                                    ">
                                                        <?php echo $category->name; ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php if (get_theme_mod('formations_archive_card_instructor_enabled', true)) : ?>
                                        <div class="formation-instructor" style="
                                            display: flex;
                                            align-items: center;
                                            gap: 10px;
                                            margin-bottom: 15px;
                                            padding: <?php echo get_theme_mod('formations_archive_card_instructor_padding', '10px'); ?>;
                                            background: <?php echo get_theme_mod('formations_archive_card_instructor_bg', '#f9fafb'); ?>;
                                            border-radius: <?php echo get_theme_mod('formations_archive_card_instructor_radius', '8px'); ?>;
                                        ">
                                            <?php 
                                            $instructor_id = get_post_meta(get_the_ID(), 'instructor', true);
                                            if ($instructor_id && get_post($instructor_id)) {
                                                $instructor = get_post($instructor_id);
                                                $instructor_photo = get_the_post_thumbnail_url($instructor_id, 'thumbnail');
                                                $instructor_specialty = get_post_meta($instructor_id, 'specialty', true);
                                                ?>
                                                <img src="<?php echo $instructor_photo ?: get_theme_mod('formations_archive_card_instructor_default_avatar', 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=100'); ?>" 
                                                     class="instructor-avatar" alt="<?php echo $instructor->post_title; ?>"
                                                     style="
                                                         width: <?php echo get_theme_mod('formations_archive_card_instructor_avatar_size', '40px'); ?>;
                                                         height: <?php echo get_theme_mod('formations_archive_card_instructor_avatar_size', '40px'); ?>;
                                                         border-radius: 50%;
                                                         object-fit: cover;
                                                     ">
                                                <div class="instructor-info">
                                                    <h4 style="
                                                        margin: 0;
                                                        font-size: <?php echo get_theme_mod('formations_archive_card_instructor_name_size', '14px'); ?>;
                                                        color: <?php echo get_theme_mod('formations_archive_card_instructor_name_color', '#1f2937'); ?>;
                                                        font-weight: 600;
                                                    "><?php echo $instructor->post_title; ?></h4>
                                                    <span style="
                                                        font-size: <?php echo get_theme_mod('formations_archive_card_instructor_role_size', '12px'); ?>;
                                                        color: <?php echo get_theme_mod('formations_archive_card_instructor_role_color', '#6b7280'); ?>;
                                                    "><?php echo $instructor_specialty ?: get_theme_mod('formations_archive_card_instructor_default_role', 'Formateur Expert'); ?></span>
                                                </div>
                                            <?php } else { ?>
                                                <img src="<?php echo get_theme_mod('formations_archive_card_instructor_default_avatar', 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=100'); ?>" 
                                                     class="instructor-avatar" alt="Instructeur"
                                                     style="
                                                         width: <?php echo get_theme_mod('formations_archive_card_instructor_avatar_size', '40px'); ?>;
                                                         height: <?php echo get_theme_mod('formations_archive_card_instructor_avatar_size', '40px'); ?>;
                                                         border-radius: 50%;
                                                         object-fit: cover;
                                                     ">
                                                <div class="instructor-info">
                                                    <h4 style="
                                                        margin: 0;
                                                        font-size: <?php echo get_theme_mod('formations_archive_card_instructor_name_size', '14px'); ?>;
                                                        color: <?php echo get_theme_mod('formations_archive_card_instructor_name_color', '#1f2937'); ?>;
                                                        font-weight: 600;
                                                    "><?php echo get_theme_mod('formations_archive_card_instructor_default_name', 'Équipe Pédagogique'); ?></h4>
                                                    <span style="
                                                        font-size: <?php echo get_theme_mod('formations_archive_card_instructor_role_size', '12px'); ?>;
                                                        color: <?php echo get_theme_mod('formations_archive_card_instructor_role_color', '#6b7280'); ?>;
                                                    "><?php echo get_theme_mod('formations_archive_card_instructor_default_role', 'Formateurs Experts'); ?></span>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (get_theme_mod('formations_archive_card_actions_enabled', true)) : ?>
                                        <div class="formation-actions" style="
                                            display: flex; 
                                            gap: <?php echo get_theme_mod('formations_archive_card_actions_gap', '10px'); ?>;
                                            margin-top: 15px;
                                        ">
                                            <a href="<?php the_permalink(); ?>" style="
                                                flex: 1;
                                                text-align: center;
                                                background: <?php echo get_theme_mod('formations_archive_card_btn1_bg', '#f3f4f6'); ?>;
                                                color: <?php echo get_theme_mod('formations_archive_card_btn1_color', '#374151'); ?>;
                                                padding: <?php echo get_theme_mod('formations_archive_card_btn_padding', '10px 15px'); ?>;
                                                border-radius: <?php echo get_theme_mod('formations_archive_card_btn_radius', '6px'); ?>;
                                                text-decoration: none;
                                                font-weight: 500;
                                                display: inline-flex;
                                                align-items: center;
                                                justify-content: center;
                                                gap: 5px;
                                                transition: all 0.3s ease;
                                            " onmouseover="this.style.background='<?php echo get_theme_mod('formations_archive_card_btn1_hover_bg', '#e5e7eb'); ?>'" 
                                               onmouseout="this.style.background='<?php echo get_theme_mod('formations_archive_card_btn1_bg', '#f3f4f6'); ?>'">
                                                <i class="<?php echo esc_attr(get_theme_mod('formations_archive_card_btn1_icon', 'fas fa-info-circle')); ?>"></i>
                                                <?php echo esc_html(get_theme_mod('formations_archive_card_btn1_text', 'En savoir plus')); ?>
                                            </a>
                                            
                                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('inscription'))); ?>?formation=<?php echo get_the_ID(); ?>" 
                                               style="
                                                   flex: 1;
                                                   text-align: center;
                                                   background: <?php echo get_theme_mod('formations_archive_card_btn2_bg', '#2563eb'); ?>;
                                                   color: <?php echo get_theme_mod('formations_archive_card_btn2_color', '#ffffff'); ?>;
                                                   padding: <?php echo get_theme_mod('formations_archive_card_btn_padding', '10px 15px'); ?>;
                                                   border-radius: <?php echo get_theme_mod('formations_archive_card_btn_radius', '6px'); ?>;
                                                   text-decoration: none;
                                                   font-weight: 500;
                                                   display: inline-flex;
                                                   align-items: center;
                                                   justify-content: center;
                                                   gap: 5px;
                                                   transition: all 0.3s ease;
                                               " onmouseover="this.style.background='<?php echo get_theme_mod('formations_archive_card_btn2_hover_bg', '#1d4ed8'); ?>'" 
                                                  onmouseout="this.style.background='<?php echo get_theme_mod('formations_archive_card_btn2_bg', '#2563eb'); ?>'">
                                                <i class="<?php echo esc_attr(get_theme_mod('formations_archive_card_btn2_icon', 'fas fa-user-plus')); ?>"></i>
                                                <?php echo esc_html(get_theme_mod('formations_archive_card_btn2_text', 'S\'inscrire')); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if (get_theme_mod('formations_archive_pagination_enabled', true)) : ?>
                        <div class="pagination-wrapper" style="
                            margin-top: 40px; 
                            text-align: center;
                            padding: <?php echo get_theme_mod('formations_archive_pagination_padding', '20px'); ?>;
                            background: <?php echo get_theme_mod('formations_archive_pagination_bg', 'transparent'); ?>;
                            border-radius: <?php echo get_theme_mod('formations_archive_pagination_radius', '8px'); ?>;
                        ">
                            <?php
                            the_posts_pagination(array(
                                'prev_text' => '<i class="' . esc_attr(get_theme_mod('formations_archive_pagination_prev_icon', 'fas fa-chevron-left')) . '"></i> ' . esc_html(get_theme_mod('formations_archive_pagination_prev_text', 'Précédent')),
                                'next_text' => esc_html(get_theme_mod('formations_archive_pagination_next_text', 'Suivant')) . ' <i class="' . esc_attr(get_theme_mod('formations_archive_pagination_next_icon', 'fas fa-chevron-right')) . '"></i>',
                            ));
                            ?>
                        </div>
                    <?php endif; ?>

                <?php else : ?>
                    <div class="no-formations" style="
                        background: <?php echo get_theme_mod('formations_archive_no_results_bg', '#ffffff'); ?>; 
                        padding: <?php echo get_theme_mod('formations_archive_no_results_padding', '60px'); ?>; 
                        text-align: center; 
                        border-radius: <?php echo get_theme_mod('formations_archive_no_results_radius', '12px'); ?>; 
                        box-shadow: <?php echo get_theme_mod('formations_archive_no_results_shadow', '0 2px 10px rgba(0,0,0,0.1)'); ?>;
                    ">
                        <?php if (get_theme_mod('formations_archive_no_results_icon')) : ?>
                            <div style="
                                font-size: <?php echo get_theme_mod('formations_archive_no_results_icon_size', '48px'); ?>; 
                                color: <?php echo get_theme_mod('formations_archive_no_results_icon_color', '#9ca3af'); ?>; 
                                margin-bottom: 20px;
                            ">
                                <i class="<?php echo esc_attr(get_theme_mod('formations_archive_no_results_icon', 'fas fa-search')); ?>"></i>
                            </div>
                        <?php endif; ?>
                        
                        <h3 style="
                            color: <?php echo get_theme_mod('formations_archive_no_results_title_color', '#1f2937'); ?>;
                            font-size: <?php echo get_theme_mod('formations_archive_no_results_title_size', '24px'); ?>;
                            margin-bottom: 15px;
                        "><?php echo esc_html(get_theme_mod('formations_archive_no_results_title', 'Aucune formation trouvée')); ?></h3>
                        
                        <p style="
                            color: <?php echo get_theme_mod('formations_archive_no_results_desc_color', '#6b7280'); ?>;
                            font-size: <?php echo get_theme_mod('formations_archive_no_results_desc_size', '16px'); ?>;
                            margin-bottom: 30px;
                        "><?php echo esc_html(get_theme_mod('formations_archive_no_results_description', 'Aucune formation ne correspond à vos critères de recherche.')); ?></p>
                        
                        <a href="<?php echo get_post_type_archive_link('formation'); ?>" style="
                            background: <?php echo get_theme_mod('formations_archive_no_results_btn_bg', '#2563eb'); ?>;
                            color: <?php echo get_theme_mod('formations_archive_no_results_btn_color', '#ffffff'); ?>;
                            padding: <?php echo get_theme_mod('formations_archive_no_results_btn_padding', '12px 24px'); ?>;
                            border-radius: <?php echo get_theme_mod('formations_archive_no_results_btn_radius', '6px'); ?>;
                            text-decoration: none;
                            display: inline-flex;
                            align-items: center;
                            gap: 8px;
                            font-weight: 500;
                        ">
                            <i class="<?php echo esc_attr(get_theme_mod('formations_archive_no_results_btn_icon', 'fas fa-list')); ?>"></i>
                            <?php echo esc_html(get_theme_mod('formations_archive_no_results_btn_text', 'Voir toutes les formations')); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <?php if (get_theme_mod('formations_archive_sidebar_enabled', true)) : ?>
                <div class="col-<?php echo 12 - get_theme_mod('formations_archive_content_width', 8); ?>">
                    <div class="formations-sidebar" style="position: sticky; top: <?php echo get_theme_mod('formations_archive_sidebar_sticky_top', '100px'); ?>;">
                        
                        <!-- Widget Statistiques -->
                        <?php if (get_theme_mod('formations_archive_stats_widget_enabled', true)) : ?>
                            <div class="sidebar-widget stats-widget" style="
                                background: <?php echo get_theme_mod('formations_archive_stats_bg', '#ffffff'); ?>; 
                                padding: <?php echo get_theme_mod('formations_archive_stats_padding', '25px'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_stats_radius', '12px'); ?>; 
                                box-shadow: <?php echo get_theme_mod('formations_archive_stats_shadow', '0 2px 10px rgba(0,0,0,0.1)'); ?>; 
                                margin-bottom: 30px;
                                border: <?php echo get_theme_mod('formations_archive_stats_border', 'none'); ?>;
                            ">
                                <h3 style="
                                    margin-top: 0; 
                                    color: <?php echo get_theme_mod('formations_archive_stats_title_color', '#1f2937'); ?>;
                                    font-size: <?php echo get_theme_mod('formations_archive_stats_title_size', '20px'); ?>;
                                    margin-bottom: 20px;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                ">
                                    <?php if (get_theme_mod('formations_archive_stats_title_icon')) : ?>
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_stats_title_icon', 'fas fa-chart-bar')); ?>" style="color: <?php echo get_theme_mod('formations_archive_stats_title_icon_color', '#2563eb'); ?>;"></i>
                                    <?php endif; ?>
                                    <?php echo esc_html(get_theme_mod('formations_archive_stats_title', 'Nos Chiffres')); ?>
                                </h3>
                                
                                <?php
                                $total_formations = wp_count_posts('formation')->publish;
                                $total_students = wp_count_posts('etudiant')->publish;
                                $total_instructors = wp_count_posts('formateur')->publish;
                                ?>
                                
                                <div class="stats-grid" style="
                                    display: grid; 
                                    grid-template-columns: <?php echo get_theme_mod('formations_archive_stats_columns', '1fr 1fr'); ?>; 
                                    gap: <?php echo get_theme_mod('formations_archive_stats_gap', '15px'); ?>;
                                ">
                                    <div style="
                                        text-align: center; 
                                        padding: <?php echo get_theme_mod('formations_archive_stats_item_padding', '15px'); ?>; 
                                        background: <?php echo get_theme_mod('formations_archive_stats_item_bg', '#f8fafc'); ?>; 
                                        border-radius: <?php echo get_theme_mod('formations_archive_stats_item_radius', '8px'); ?>;
                                    ">
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_number_size', '24px'); ?>; 
                                            font-weight: bold; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_number_color', '#2563eb'); ?>;
                                            margin-bottom: 5px;
                                        "><?php echo $total_formations; ?></div>
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_label_size', '12px'); ?>; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_label_color', '#6b7280'); ?>;
                                        "><?php echo esc_html(get_theme_mod('formations_archive_stats_formations_label', 'Formations')); ?></div>
                                    </div>
                                    
                                    <div style="
                                        text-align: center; 
                                        padding: <?php echo get_theme_mod('formations_archive_stats_item_padding', '15px'); ?>; 
                                        background: <?php echo get_theme_mod('formations_archive_stats_item_bg', '#f8fafc'); ?>; 
                                        border-radius: <?php echo get_theme_mod('formations_archive_stats_item_radius', '8px'); ?>;
                                    ">
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_number_size', '24px'); ?>; 
                                            font-weight: bold; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_number_color2', '#10b981'); ?>;
                                            margin-bottom: 5px;
                                        "><?php echo $total_students; ?></div>
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_label_size', '12px'); ?>; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_label_color', '#6b7280'); ?>;
                                        "><?php echo esc_html(get_theme_mod('formations_archive_stats_students_label', 'Étudiants')); ?></div>
                                    </div>
                                    
                                    <div style="
                                        text-align: center; 
                                        padding: <?php echo get_theme_mod('formations_archive_stats_item_padding', '15px'); ?>; 
                                        background: <?php echo get_theme_mod('formations_archive_stats_item_bg', '#f8fafc'); ?>; 
                                        border-radius: <?php echo get_theme_mod('formations_archive_stats_item_radius', '8px'); ?>;
                                    ">
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_number_size', '24px'); ?>; 
                                            font-weight: bold; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_number_color3', '#f59e0b'); ?>;
                                            margin-bottom: 5px;
                                        "><?php echo $total_instructors; ?></div>
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_label_size', '12px'); ?>; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_label_color', '#6b7280'); ?>;
                                        "><?php echo esc_html(get_theme_mod('formations_archive_stats_instructors_label', 'Formateurs')); ?></div>
                                    </div>
                                    
                                    <div style="
                                        text-align: center; 
                                        padding: <?php echo get_theme_mod('formations_archive_stats_item_padding', '15px'); ?>; 
                                        background: <?php echo get_theme_mod('formations_archive_stats_item_bg', '#f8fafc'); ?>; 
                                        border-radius: <?php echo get_theme_mod('formations_archive_stats_item_radius', '8px'); ?>;
                                    ">
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_number_size', '24px'); ?>; 
                                            font-weight: bold; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_number_color4', '#ef4444'); ?>;
                                            margin-bottom: 5px;
                                        "><?php echo esc_html(get_theme_mod('formations_archive_stats_success_rate', '95%')); ?></div>
                                        <div style="
                                            font-size: <?php echo get_theme_mod('formations_archive_stats_label_size', '12px'); ?>; 
                                            color: <?php echo get_theme_mod('formations_archive_stats_label_color', '#6b7280'); ?>;
                                        "><?php echo esc_html(get_theme_mod('formations_archive_stats_success_label', 'Réussite')); ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Widget Formations populaires -->
                        <?php if (get_theme_mod('formations_archive_popular_widget_enabled', true)) : ?>
                            <div class="sidebar-widget popular-widget" style="
                                background: <?php echo get_theme_mod('formations_archive_popular_bg', '#ffffff'); ?>; 
                                padding: <?php echo get_theme_mod('formations_archive_popular_padding', '25px'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_popular_radius', '12px'); ?>; 
                                box-shadow: <?php echo get_theme_mod('formations_archive_popular_shadow', '0 2px 10px rgba(0,0,0,0.1)'); ?>; 
                                margin-bottom: 30px;
                                border: <?php echo get_theme_mod('formations_archive_popular_border', 'none'); ?>;
                            ">
                                <h3 style="
                                    margin-top: 0; 
                                    color: <?php echo get_theme_mod('formations_archive_popular_title_color', '#1f2937'); ?>;
                                    font-size: <?php echo get_theme_mod('formations_archive_popular_title_size', '20px'); ?>;
                                    margin-bottom: 20px;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                ">
                                    <?php if (get_theme_mod('formations_archive_popular_title_icon')) : ?>
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_popular_title_icon', 'fas fa-fire')); ?>" style="color: <?php echo get_theme_mod('formations_archive_popular_title_icon_color', '#f59e0b'); ?>;"></i>
                                    <?php endif; ?>
                                    <?php echo esc_html(get_theme_mod('formations_archive_popular_title', 'Formations Populaires')); ?>
                                </h3>
                                
                                <?php
                                $popular_formations = new WP_Query(array(
                                    'post_type' => 'formation',
                                    'posts_per_page' => get_theme_mod('formations_archive_popular_count', 3),
                                    'meta_key' => 'views',
                                    'orderby' => 'meta_value_num',
                                    'order' => 'DESC'
                                ));
                                
                                if ($popular_formations->have_posts()) :
                                    while ($popular_formations->have_posts()) : $popular_formations->the_post(); ?>
                                        <div style="
                                            display: flex; 
                                            gap: 15px; 
                                            padding: <?php echo get_theme_mod('formations_archive_popular_item_padding', '15px 0'); ?>; 
                                            border-bottom: 1px solid <?php echo get_theme_mod('formations_archive_popular_item_border_color', '#e5e7eb'); ?>;
                                        ">
                                            <?php if (has_post_thumbnail() && get_theme_mod('formations_archive_popular_show_image', true)) : ?>
                                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>" 
                                                     alt="<?php the_title(); ?>" 
                                                     style="
                                                         width: <?php echo get_theme_mod('formations_archive_popular_image_size', '60px'); ?>; 
                                                         height: <?php echo get_theme_mod('formations_archive_popular_image_size', '60px'); ?>; 
                                                         object-fit: cover; 
                                                         border-radius: <?php echo get_theme_mod('formations_archive_popular_image_radius', '8px'); ?>;
                                                     ">
                                            <?php endif; ?>
                                            <div style="flex: 1;">
                                                <h4 style="
                                                    margin: 0 0 5px 0; 
                                                    font-size: <?php echo get_theme_mod('formations_archive_popular_item_title_size', '14px'); ?>;
                                                    line-height: 1.3;
                                                ">
                                                    <a href="<?php the_permalink(); ?>" style="
                                                        color: <?php echo get_theme_mod('formations_archive_popular_item_title_color', '#1f2937'); ?>; 
                                                        text-decoration: none;
                                                    ">
                                                        <?php the_title(); ?>
                                                    </a>
                                                </h4>
                                                <div style="
                                                    font-size: <?php echo get_theme_mod('formations_archive_popular_item_meta_size', '12px'); ?>; 
                                                    color: <?php echo get_theme_mod('formations_archive_popular_item_meta_color', '#6b7280'); ?>;
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 10px;
                                                ">
                                                    <span style="display: flex; align-items: center; gap: 3px;">
                                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_popular_duration_icon', 'fas fa-clock')); ?>"></i>
                                                        <?php echo esc_html(get_post_meta(get_the_ID(), 'duration', true) ?: get_theme_mod('formations_archive_popular_duration_default', '6 mois')); ?>
                                                    </span>
                                                    <span style="display: flex; align-items: center; gap: 3px;">
                                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_popular_price_icon', 'fas fa-tag')); ?>"></i>
                                                        <?php echo esc_html(get_post_meta(get_the_ID(), 'price', true) ?: get_theme_mod('formations_archive_popular_price_default', 'Sur devis')); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile;
                                    wp_reset_postdata();
                                endif;
                                ?>
                            </div>
                        <?php endif; ?>

                        <!-- Widget Contact -->
                        <?php if (get_theme_mod('formations_archive_contact_widget_enabled', true)) : ?>
                            <div class="sidebar-widget contact-widget" style="
                                background: <?php echo get_theme_mod('formations_archive_contact_bg', '#2563eb'); ?>; 
                                color: <?php echo get_theme_mod('formations_archive_contact_text_color', '#ffffff'); ?>; 
                                padding: <?php echo get_theme_mod('formations_archive_contact_padding', '25px'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_contact_radius', '12px'); ?>; 
                                margin-bottom: 30px;
                            ">
                                <h3 style="
                                    margin-top: 0; 
                                    color: <?php echo get_theme_mod('formations_archive_contact_title_color', '#ffffff'); ?>;
                                    font-size: <?php echo get_theme_mod('formations_archive_contact_title_size', '20px'); ?>;
                                    margin-bottom: 15px;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                ">
                                    <?php if (get_theme_mod('formations_archive_contact_title_icon')) : ?>
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_contact_title_icon', 'fas fa-question-circle')); ?>"></i>
                                    <?php endif; ?>
                                    <?php echo esc_html(get_theme_mod('formations_archive_contact_title', 'Besoin d\'aide ?')); ?>
                                </h3>
                                
                                <p style="
                                    margin-bottom: 20px;
                                    font-size: <?php echo get_theme_mod('formations_archive_contact_desc_size', '14px'); ?>;
                                    line-height: 1.5;
                                "><?php echo esc_html(get_theme_mod('formations_archive_contact_description', 'Notre équipe est là pour vous conseiller dans le choix de votre formation.')); ?></p>
                                
                                <?php if (get_theme_mod('formations_archive_contact_phone_enabled', true)) : ?>
                                    <div style="
                                        margin-bottom: 15px;
                                        display: flex;
                                        align-items: center;
                                        gap: 10px;
                                        font-size: <?php echo get_theme_mod('formations_archive_contact_info_size', '14px'); ?>;
                                    ">
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_contact_phone_icon', 'fas fa-phone')); ?>"></i>
                                        <strong><?php echo esc_html(get_theme_mod('formations_archive_contact_phone', '+33 1 23 45 67 89')); ?></strong>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (get_theme_mod('formations_archive_contact_email_enabled', true)) : ?>
                                    <div style="
                                        margin-bottom: 20px;
                                        display: flex;
                                        align-items: center;
                                        gap: 10px;
                                        font-size: <?php echo get_theme_mod('formations_archive_contact_info_size', '14px'); ?>;
                                    ">
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_contact_email_icon', 'fas fa-envelope')); ?>"></i>
                                        <strong><?php echo esc_html(get_theme_mod('formations_archive_contact_email', 'conseil@centreformation.fr')); ?></strong>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (get_theme_mod('formations_archive_contact_btn_enabled', true)) : ?>
                                    <a href="<?php echo esc_url(get_theme_mod('formations_archive_contact_btn_link', get_permalink(get_page_by_path('contact')))); ?>" 
                                       style="
                                           background: <?php echo get_theme_mod('formations_archive_contact_btn_bg', '#ffffff'); ?>; 
                                           color: <?php echo get_theme_mod('formations_archive_contact_btn_color', '#2563eb'); ?>; 
                                           padding: <?php echo get_theme_mod('formations_archive_contact_btn_padding', '10px 20px'); ?>; 
                                           border-radius: <?php echo get_theme_mod('formations_archive_contact_btn_radius', '6px'); ?>; 
                                           text-decoration: none; 
                                           display: inline-flex;
                                           align-items: center;
                                           gap: 8px;
                                           font-weight: 500;
                                           transition: all 0.3s ease;
                                       ">
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_contact_btn_icon', 'fas fa-comments')); ?>"></i>
                                        <?php echo esc_html(get_theme_mod('formations_archive_contact_btn_text', 'Nous Contacter')); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Widget Newsletter -->
                        <?php if (get_theme_mod('formations_archive_newsletter_widget_enabled', true)) : ?>
                            <div class="sidebar-widget newsletter-widget" style="
                                background: <?php echo get_theme_mod('formations_archive_newsletter_bg', '#ffffff'); ?>; 
                                padding: <?php echo get_theme_mod('formations_archive_newsletter_padding', '25px'); ?>; 
                                border-radius: <?php echo get_theme_mod('formations_archive_newsletter_radius', '12px'); ?>; 
                                box-shadow: <?php echo get_theme_mod('formations_archive_newsletter_shadow', '0 2px 10px rgba(0,0,0,0.1)'); ?>;
                                border: <?php echo get_theme_mod('formations_archive_newsletter_border', 'none'); ?>;
                            ">
                                <h3 style="
                                    margin-top: 0; 
                                    color: <?php echo get_theme_mod('formations_archive_newsletter_title_color', '#1f2937'); ?>;
                                    font-size: <?php echo get_theme_mod('formations_archive_newsletter_title_size', '20px'); ?>;
                                    margin-bottom: 15px;
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                ">
                                    <?php if (get_theme_mod('formations_archive_newsletter_title_icon')) : ?>
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_newsletter_title_icon', 'fas fa-envelope-open')); ?>" style="color: <?php echo get_theme_mod('formations_archive_newsletter_title_icon_color', '#2563eb'); ?>;"></i>
                                    <?php endif; ?>
                                    <?php echo esc_html(get_theme_mod('formations_archive_newsletter_title', 'Newsletter')); ?>
                                </h3>
                                
                                <p style="
                                    margin-bottom: 20px; 
                                    color: <?php echo get_theme_mod('formations_archive_newsletter_desc_color', '#6b7280'); ?>;
                                    font-size: <?php echo get_theme_mod('formations_archive_newsletter_desc_size', '14px'); ?>;
                                    line-height: 1.5;
                                "><?php echo esc_html(get_theme_mod('formations_archive_newsletter_description', 'Recevez nos dernières formations et actualités.')); ?></p>
                                
                                <form class="newsletter-form" method="post">
                                    <input type="email" placeholder="<?php echo esc_attr(get_theme_mod('formations_archive_newsletter_placeholder', 'Votre email')); ?>" 
                                           style="
                                               width: 100%; 
                                               padding: <?php echo get_theme_mod('formations_archive_newsletter_input_padding', '12px'); ?>; 
                                               border: 2px solid <?php echo get_theme_mod('formations_archive_newsletter_input_border_color', '#e5e7eb'); ?>; 
                                               border-radius: <?php echo get_theme_mod('formations_archive_newsletter_input_radius', '6px'); ?>; 
                                               margin-bottom: 15px;
                                               background: <?php echo get_theme_mod('formations_archive_newsletter_input_bg', '#ffffff'); ?>;
                                               font-size: <?php echo get_theme_mod('formations_archive_newsletter_input_size', '14px'); ?>;
                                           " required>
                                    <button type="submit" style="
                                        width: 100%;
                                        background: <?php echo get_theme_mod('formations_archive_newsletter_btn_bg', '#2563eb'); ?>;
                                        color: <?php echo get_theme_mod('formations_archive_newsletter_btn_color', '#ffffff'); ?>;
                                        padding: <?php echo get_theme_mod('formations_archive_newsletter_btn_padding', '12px'); ?>;
                                        border: none;
                                        border-radius: <?php echo get_theme_mod('formations_archive_newsletter_btn_radius', '6px'); ?>;
                                        cursor: pointer;
                                        font-weight: 500;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 8px;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="<?php echo esc_attr(get_theme_mod('formations_archive_newsletter_btn_icon', 'fas fa-paper-plane')); ?>"></i>
                                        <?php echo esc_html(get_theme_mod('formations_archive_newsletter_btn_text', 'S\'abonner')); ?>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>