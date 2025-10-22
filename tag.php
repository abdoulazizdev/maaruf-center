<?php
/**
 * Template Name: Page d'étiquettes élégante
 * Description: Template moderne pour l'affichage des étiquettes
 * 
 * @package ElegantTheme
 * @version 1.0
 */

get_header(); ?>

<div class="elegant-tags-page">
    <!-- Hero Section -->
    <section class="tags-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="gradient-text">Découvrez</span>
                    <span class="hero-highlight">nos étiquettes</span>
                </h1>
                <p class="hero-description">
                    Explorez notre collection d'étiquettes organisées pour vous aider à trouver exactement ce que vous cherchez
                </p>
                
                <!-- Search & Filter Bar -->
                <div class="search-filter-bar">
                    <div class="search-wrapper">
                        <input type="text" id="tag-search" placeholder="Rechercher une étiquette..." class="search-input">
                        <div class="search-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="filter-controls">
                        <select id="sort-tags" class="filter-select">
                            <option value="name">Trier par nom</option>
                            <option value="count">Trier par popularité</option>
                            <option value="recent">Plus récentes</option>
                        </select>
                        
                        <button class="view-toggle" data-view="grid">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                        </button>
                        
                        <button class="view-toggle" data-view="cloud">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="tags-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo wp_count_terms('post_tag'); ?></h3>
                        <p>Étiquettes totales</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo wp_count_posts()->publish; ?></h3>
                        <p>Articles publiés</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="22,12 18,12 15,21 9,3 6,12 2,12"></polyline>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo wp_count_terms('category'); ?></h3>
                        <p>Catégories</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tags Content -->
    <section class="tags-content">
        <div class="container">
            <!-- Grid View -->
            <div id="tags-grid" class="tags-grid active">
                <?php
                $tags = get_tags(array(
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'number' => 50
                ));
                
                if ($tags) :
                    foreach ($tags as $tag) :
                        $tag_color = get_term_meta($tag->term_id, 'tag_color', true);
                        if (empty($tag_color)) {
                            $colors = ['#3B82F6', '#8B5CF6', '#EC4899', '#10B981', '#F59E0B', '#EF4444'];
                            $tag_color = $colors[array_rand($colors)];
                        }
                ?>
                    <div class="tag-card" data-tag="<?php echo esc_attr($tag->name); ?>" data-count="<?php echo $tag->count; ?>">
                        <div class="tag-header">
                            <div class="tag-icon" style="background: <?php echo esc_attr($tag_color); ?>">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </div>
                            <div class="tag-actions">
                                <button class="tag-action" title="Suivre cette étiquette">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <div class="tag-content">
                            <h3 class="tag-title">
                                <a href="<?php echo get_tag_link($tag->term_id); ?>"><?php echo esc_html($tag->name); ?></a>
                            </h3>
                            <p class="tag-description">
                                <?php echo esc_html($tag->description ?: 'Découvrez tous les articles liés à cette étiquette'); ?>
                            </p>
                        </div>
                        
                        <div class="tag-footer">
                            <div class="tag-stats">
                                <span class="tag-count"><?php echo $tag->count; ?> article<?php echo $tag->count > 1 ? 's' : ''; ?></span>
                            </div>
                            <div class="tag-trending">
                                <?php if ($tag->count > 10) : ?>
                                    <span class="trending-badge">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="22,7 13.5,15.5 8.5,10.5 2,17"></polyline>
                                            <polyline points="16,7 22,7 22,13"></polyline>
                                        </svg>
                                        Populaire
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>

            <!-- Cloud View -->
            <div id="tags-cloud" class="tags-cloud">
                <div class="cloud-wrapper">
                    <?php
                    if ($tags) :
                        foreach ($tags as $tag) :
                            $font_size = min(30, max(14, ($tag->count * 2) + 14));
                            $opacity = min(1, max(0.6, $tag->count / 20));
                    ?>
                        <a href="<?php echo get_tag_link($tag->term_id); ?>" 
                           class="cloud-tag" 
                           style="font-size: <?php echo $font_size; ?>px; opacity: <?php echo $opacity; ?>;"
                           data-count="<?php echo $tag->count; ?>">
                            <?php echo esc_html($tag->name); ?>
                        </a>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Tags Section -->
    <section class="popular-tags">
        <div class="container">
            <h2 class="section-title">Étiquettes populaires</h2>
            <div class="popular-tags-list">
                <?php
                $popular_tags = get_tags(array(
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'number' => 10
                ));
                
                if ($popular_tags) :
                    foreach ($popular_tags as $tag) :
                ?>
                    <a href="<?php echo get_tag_link($tag->term_id); ?>" class="popular-tag">
                        <span class="tag-name"><?php echo esc_html($tag->name); ?></span>
                        <span class="tag-count"><?php echo $tag->count; ?></span>
                    </a>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>