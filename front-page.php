<?php
/**
 * Template de la page d'accueil personnalisable avec ordre des sections
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <?php
    // Récupérer l'ordre des sections depuis le customizer
    $sections_order = get_homepage_sections_order();
    
    // Fonctions pour chaque section
    function render_hero_section() {
        if (!get_theme_mod('hero_section_enabled', true)) return;
        ?>
        <!-- Hero Section avec Slider -->
        <section class="hero-section">
            <div class="hero-slider">
                <div class="slides-container" id="heroSlider">
                    <?php 
                    $slides = array();
                    $slides_count = get_theme_mod('hero_slides_count', 3);
                    
                    for ($i = 1; $i <= $slides_count; $i++) {
                        $slide_image = get_theme_mod("hero_slide_{$i}_image");
                        $slide_title = get_theme_mod("hero_slide_{$i}_title");
                        $slide_subtitle = get_theme_mod("hero_slide_{$i}_subtitle");
                        $slide_cta_text = get_theme_mod("hero_slide_{$i}_cta_text");
                        $slide_cta_link = get_theme_mod("hero_slide_{$i}_cta_link");
                        $slide_cta_icon = get_theme_mod("hero_slide_{$i}_cta_icon", "fas fa-arrow-right");
                        $slide_text_position = get_theme_mod("hero_slide_{$i}_text_position", "left");
                        
                        if ($slide_title || $slide_image) {
                            $slides[] = array(
                                'image' => $slide_image ?: 'https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
                                'title' => $slide_title,
                                'subtitle' => $slide_subtitle,
                                'cta_text' => $slide_cta_text,
                                'cta_link' => $slide_cta_link,
                                'cta_icon' => $slide_cta_icon,
                                'text_position' => $slide_text_position
                            );
                        }
                    }
                    
                    // Slides par défaut si aucun configuré
                    if (empty($slides)) {
                        $slides = array(
                            array(
                                'image' => 'https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
                                'title' => 'Excellence en Formation Professionnelle',
                                'subtitle' => 'Développez vos compétences avec nos formateurs experts et nos méthodes pédagogiques innovantes',
                                'cta_text' => 'Découvrir nos formations',
                                'cta_link' => '#formations',
                                'cta_icon' => 'fas fa-arrow-right',
                                'text_position' => 'left'
                            ),
                            array(
                                'image' => 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
                                'title' => 'Formateurs Certifiés',
                                'subtitle' => 'Une équipe de professionnels expérimentés pour vous accompagner dans votre réussite',
                                'cta_text' => 'Rencontrer l\'équipe',
                                'cta_link' => '#equipe',
                                'cta_icon' => 'fas fa-users',
                                'text_position' => 'center'
                            ),
                            array(
                                'image' => 'https://images.pexels.com/photos/3184360/pexels-photo-3184360.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
                                'title' => 'Certifications Reconnues',
                                'subtitle' => 'Obtenez des certifications valorisées par les entreprises et boostez votre carrière',
                                'cta_text' => 'Voir les certifications',
                                'cta_link' => '#certifications',
                                'cta_icon' => 'fas fa-certificate',
                                'text_position' => 'right'
                            )
                        );
                    }
                    
                    foreach ($slides as $index => $slide) : ?>
                        <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo esc_url($slide['image']); ?>');">
                            <div class="hero-overlay"></div>
                            <div class="container">
                                <div class="hero-content">
                                    <div class="hero-text text-<?php echo esc_attr($slide['text_position']); ?>">
                                        <h1 class="hero-title"><?php echo esc_html($slide['title']); ?></h1>
                                        <p class="hero-subtitle"><?php echo esc_html($slide['subtitle']); ?></p>
                                        <div class="hero-actions">
                                            <?php if ($slide['cta_text'] && $slide['cta_link']) : ?>
                                                <a href="<?php echo esc_url($slide['cta_link']); ?>" class="btn btn-primary btn-lg">
                                                    <?php echo esc_html($slide['cta_text']); ?>
                                                    <i class="<?php echo esc_attr($slide['cta_icon']); ?>"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php 
                                            $secondary_btn_text = get_theme_mod('hero_secondary_btn_text', 'En savoir plus');
                                            $secondary_btn_link = get_theme_mod('hero_secondary_btn_link', '#about');
                                            $secondary_btn_icon = get_theme_mod('hero_secondary_btn_icon', 'fas fa-play');
                                            if ($secondary_btn_text) : ?>
                                                <a href="<?php echo esc_url($secondary_btn_link); ?>" class="btn btn-outline-light btn-lg">
                                                    <?php echo esc_html($secondary_btn_text); ?>
                                                    <i class="<?php echo esc_attr($secondary_btn_icon); ?>"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Navigation -->
                <?php if (count($slides) > 1) : ?>
                    <div class="hero-navigation">
                        <button class="hero-nav-btn hero-prev" aria-label="Slide précédent">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="hero-nav-btn hero-next" aria-label="Slide suivant">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    
                    <div class="hero-indicators">
                        <?php foreach ($slides as $index => $slide) : ?>
                            <button class="hero-indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }

    function render_stats_section() {
        if (!get_theme_mod('stats_section_enabled', true)) return;
        ?>
        <!-- Section Statistiques -->
        <section class="stats-section section-padding">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-badge"><?php echo esc_html(get_theme_mod('stats_badge', 'Nos chiffres')); ?></span>
                    <h2 class="section-title"><?php echo esc_html(get_theme_mod('stats_title', 'Des Résultats qui Parlent')); ?></h2>
                    <p class="section-description">
                        <?php echo esc_html(get_theme_mod('stats_description', 'Découvrez les chiffres qui témoignent de notre excellence et de la satisfaction de nos étudiants')); ?>
                    </p>
                </div>

                <div class="stats-grid">
                    <?php 
                    // Statistiques par défaut
                    $default_stats = array(
                        array('number' => '500+', 'label' => 'Étudiants formés', 'icon' => 'users'),
                        array('number' => '50+', 'label' => 'Formations', 'icon' => 'graduation-cap'),
                        array('number' => '95%', 'label' => 'Taux de réussite', 'icon' => 'trophy'),
                        array('number' => '10+', 'label' => 'Années d\'expérience', 'icon' => 'calendar-alt')
                    );
                    
                    for ($i = 1; $i <= 4; $i++) :
                        $stat_number = get_theme_mod("stats_stat_{$i}_number");
                        $stat_label = get_theme_mod("stats_stat_{$i}_label");
                        $stat_icon = get_theme_mod("stats_stat_{$i}_icon");
                        
                        // Utiliser les valeurs par défaut si rien n'est configuré
                        if (!$stat_number && !$stat_label && !$stat_icon && isset($default_stats[$i-1])) {
                            $stat_number = $default_stats[$i-1]['number'];
                            $stat_label = $default_stats[$i-1]['label'];
                            $stat_icon = $default_stats[$i-1]['icon'];
                        }
                        
                        if ($stat_number && $stat_label) : ?>
                            <div class="stat-item">
                                <?php if ($stat_icon) : ?>
                                    <div class="stat-icon">
                                        <i class="fas fa-<?php echo esc_attr($stat_icon); ?>"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="stat-number" data-target="<?php echo esc_attr(preg_replace('/[^0-9]/', '', $stat_number)); ?>"><?php echo esc_html($stat_number); ?></div>
                                <div class="stat-label"><?php echo esc_html($stat_label); ?></div>
                            </div>
                        <?php endif;
                    endfor; ?>
                </div>
            </div>
        </section>
        <?php
    }

    function render_about_section() {
        if (!get_theme_mod('about_section_enabled', true)) return;
        ?>
        <!-- Section À Propos -->
        <section id="about" class="about-section section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-header">
                                <span class="section-badge"><?php echo esc_html(get_theme_mod('about_badge', 'À propos de nous')); ?></span>
                                <h2 class="section-title">
                                    <?php echo esc_html(get_theme_mod('about_title', 'Leader en Formation Professionnelle')); ?>
                                </h2>
                                <p class="section-description">
                                    <?php echo esc_html(get_theme_mod('about_description', 'Depuis plus de 10 ans, nous accompagnons les professionnels dans leur développement de compétences avec des formations de qualité, adaptées aux besoins du marché.')); ?>
                                </p>
                            </div>
                            
                            <div class="about-features">
                                <?php 
                                // Caractéristiques par défaut
                                $default_features = array(
                                    array('icon' => 'graduation-cap', 'title' => 'Formations Certifiantes', 'desc' => 'Certifications reconnues par l\'industrie'),
                                    array('icon' => 'users', 'title' => 'Formateurs Experts', 'desc' => 'Professionnels expérimentés du secteur'),
                                    array('icon' => 'clock', 'title' => 'Flexibilité', 'desc' => 'Formations adaptées à votre emploi du temps'),
                                    array('icon' => 'trophy', 'title' => 'Taux de Réussite Élevé', 'desc' => '95% de nos étudiants réussissent')
                                );
                                
                                for ($i = 1; $i <= 4; $i++) :
                                    $feature_icon = get_theme_mod("about_feature_{$i}_icon");
                                    $feature_title = get_theme_mod("about_feature_{$i}_title");
                                    $feature_desc = get_theme_mod("about_feature_{$i}_desc");
                                    
                                    // Utiliser les valeurs par défaut si rien n'est configuré
                                    if (!$feature_icon && !$feature_title && !$feature_desc && isset($default_features[$i-1])) {
                                        $feature_icon = $default_features[$i-1]['icon'];
                                        $feature_title = $default_features[$i-1]['title'];
                                        $feature_desc = $default_features[$i-1]['desc'];
                                    }
                                    
                                    if ($feature_title) : ?>
                                        <div class="feature-item">
                                            <div class="feature-icon">
                                                <i class="fas fa-<?php echo esc_attr($feature_icon); ?>"></i>
                                            </div>
                                            <div class="feature-content">
                                                <h4><?php echo esc_html($feature_title); ?></h4>
                                                <p><?php echo esc_html($feature_desc); ?></p>
                                            </div>
                                        </div>
                                    <?php endif;
                                endfor; ?>
                            </div>
                            
                            <div class="about-actions">
                                <?php 
                                $btn1_text = get_theme_mod('about_btn1_text', 'En savoir plus');
                                $btn1_link = get_theme_mod('about_btn1_link', '#');
                                $btn1_icon = get_theme_mod('about_btn1_icon', 'fas fa-arrow-right');
                                if ($btn1_text) : ?>
                                    <a href="<?php echo esc_url($btn1_link); ?>" class="btn btn-primary">
                                        <?php echo esc_html($btn1_text); ?>
                                        <i class="<?php echo esc_attr($btn1_icon); ?>"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php 
                                $btn2_text = get_theme_mod('about_btn2_text', 'Nous contacter');
                                $btn2_link = get_theme_mod('about_btn2_link', 'tel:+33123456789');
                                $btn2_icon = get_theme_mod('about_btn2_icon', 'fas fa-phone');
                                if ($btn2_text) : ?>
                                    <a href="<?php echo esc_url($btn2_link); ?>" class="btn btn-outline">
                                        <i class="<?php echo esc_attr($btn2_icon); ?>"></i>
                                        <?php echo esc_html($btn2_text); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-visual">
                            <div class="about-image">
                                <?php 
                                $about_image = get_theme_mod('about_image', 'https://images.pexels.com/photos/3184338/pexels-photo-3184338.jpeg?auto=compress&cs=tinysrgb&w=800');
                                if ($about_image) : ?>
                                    <img src="<?php echo esc_url($about_image); ?>" alt="Centre de formation" class="img-fluid">
                                <?php endif; ?>
                                
                                <div class="about-badge">
                                    <div class="badge-content">
                                        <span class="badge-number"><?php echo esc_html(get_theme_mod('about_badge_number', '10+')); ?></span>
                                        <span class="badge-text"><?php echo esc_html(get_theme_mod('about_badge_text', 'Années d\'expérience')); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="about-pattern"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    function render_formations_section() {
        if (!get_theme_mod('formations_section_enabled', true)) return;
        ?>
        <!-- Section Formations Populaires -->
        <section id="formations" class="formations-section section-padding bg-light">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-badge"><?php echo esc_html(get_theme_mod('formations_badge', 'Nos formations')); ?></span>
                    <h2 class="section-title"><?php echo esc_html(get_theme_mod('formations_title', 'Formations les Plus Populaires')); ?></h2>
                    <p class="section-description">
                        <?php echo esc_html(get_theme_mod('formations_description', 'Découvrez nos formations les plus demandées, conçues pour répondre aux besoins actuels du marché')); ?>
                    </p>
                </div>

                <?php
                // Configuration de la requête
                $posts_per_page = get_theme_mod('formations_posts_per_page', 6);
                $featured_ids = get_theme_mod('formations_featured_ids', '');
                
                $query_args = array(
                    'post_type' => 'formation',
                    'posts_per_page' => $posts_per_page,
                    'post_status' => 'publish',
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                );
                
                // Si des IDs spécifiques sont définis
                if (!empty($featured_ids)) {
                    $ids_array = array_map('trim', explode(',', $featured_ids));
                    $ids_array = array_filter($ids_array, 'is_numeric');
                    if (!empty($ids_array)) {
                        $query_args['post__in'] = $ids_array;
                        $query_args['orderby'] = 'post__in';
                    }
                }
                
                $formations = new WP_Query($query_args);

                if ($formations->have_posts()) : ?>
                    <div class="formations-grid">
                        <?php while ($formations->have_posts()) : $formations->the_post(); 
                            $duration = get_post_meta(get_the_ID(), 'duration', true);
                            $price = get_post_meta(get_the_ID(), 'price', true);
                            $level = get_post_meta(get_the_ID(), 'level', true);
                            $rating = get_post_meta(get_the_ID(), 'rating', true) ?: '4.8';
                            $students = get_post_meta(get_the_ID(), 'students_count', true) ?: rand(50, 200);
                        ?>
                            <div class="formation-card">
                                <div class="card-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                             alt="<?php the_title(); ?>" class="img-fluid">
                                    <?php else : ?>
                                        <img src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=400" 
                                             alt="<?php the_title(); ?>" class="img-fluid">
                                    <?php endif; ?>
                                    
                                    <?php if ($level) : ?>
                                        <div class="card-badge"><?php echo esc_html($level); ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="card-overlay">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-white btn-sm">
                                            Voir détails
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="card-content">
                                    <div class="card-meta">
                                        <div class="rating">
                                            <div class="stars">
                                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                                    <i class="fas fa-star <?php echo $i <= floor($rating) ? 'active' : ''; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="rating-text">(<?php echo $rating; ?>)</span>
                                        </div>
                                        <div class="students-count">
                                            <i class="fas fa-users"></i>
                                            <?php echo $students; ?> étudiants
                                        </div>
                                    </div>
                                    
                                    <h3 class="card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    
                                    <p class="card-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                    
                                    <div class="card-info">
                                        <?php if ($duration) : ?>
                                            <div class="info-item">
                                                <i class="fas fa-clock"></i>
                                                <span><?php echo esc_html($duration); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($price) : ?>
                                            <div class="info-item price">
                                                <i class="fas fa-tag"></i>
                                                <span><?php echo esc_html($price); ?>€</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <!-- Formations par défaut si aucune n'existe -->
                    <div class="formations-grid">
                        <?php 
                        $default_formations = array(
                            array('title' => 'Développement Web', 'image' => 'https://images.pexels.com/photos/3861958/pexels-photo-3861958.jpeg?auto=compress&cs=tinysrgb&w=400', 'duration' => '40h', 'price' => '899'),
                            array('title' => 'Marketing Digital', 'image' => 'https://images.pexels.com/photos/265087/pexels-photo-265087.jpeg?auto=compress&cs=tinysrgb&w=400', 'duration' => '30h', 'price' => '699'),
                            array('title' => 'Gestion de Projet', 'image' => 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=400', 'duration' => '25h', 'price' => '599'),
                        );
                        
                        foreach ($default_formations as $formation) : ?>
                            <div class="formation-card">
                                <div class="card-image">
                                    <img src="<?php echo $formation['image']; ?>" alt="<?php echo $formation['title']; ?>" class="img-fluid">
                                    <div class="card-badge">Populaire</div>
                                    <div class="card-overlay">
                                        <a href="#" class="btn btn-white btn-sm">
                                            Voir détails
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-meta">
                                        <div class="rating">
                                            <div class="stars">
                                                <i class="fas fa-star active"></i>
                                                <i class="fas fa-star active"></i>
                                                <i class="fas fa-star active"></i>
                                                <i class="fas fa-star active"></i>
                                                <i class="fas fa-star active"></i>
                                            </div>
                                            <span class="rating-text">(4.9)</span>
                                        </div>
                                        <div class="students-count">
                                            <i class="fas fa-users"></i>
                                            <?php echo rand(80, 150); ?> étudiants
                                        </div>
                                    </div>
                                    <h3 class="card-title">
                                        <a href="#"><?php echo $formation['title']; ?></a>
                                    </h3>
                                    <p class="card-excerpt">Formation complète pour maîtriser les compétences essentielles.</p>
                                    <div class="card-info">
                                        <div class="info-item">
                                            <i class="fas fa-clock"></i>
                                            <span><?php echo $formation['duration']; ?></span>
                                        </div>
                                        <div class="info-item price">
                                            <i class="fas fa-tag"></i>
                                            <span><?php echo $formation['price']; ?>€</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="text-center mt-5">
                    <?php 
                    $formations_btn_text = get_theme_mod('formations_btn_text', 'Voir toutes les formations');
                    $formations_btn_link = get_theme_mod('formations_btn_link', '#');
                    $formations_btn_icon = get_theme_mod('formations_btn_icon', 'fas fa-arrow-right');
                    if ($formations_btn_text) : ?>
                        <a href="<?php echo esc_url($formations_btn_link); ?>" class="btn btn-primary btn-lg">
                            <?php echo esc_html($formations_btn_text); ?>
                            <i class="<?php echo esc_attr($formations_btn_icon); ?>"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
    }

    function render_why_us_section() {
        if (!get_theme_mod('why_us_section_enabled', true)) return;
        ?>
        <!-- Section Pourquoi Nous Choisir -->
        <section class="why-us-section section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="why-us-visual">
                            <div class="video-container">
                                <?php 
                                $why_us_image = get_theme_mod('why_us_image', 'https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=800');
                                $why_us_video = get_theme_mod('why_us_video_url');
                                ?>
                                <img src="<?php echo esc_url($why_us_image); ?>" alt="Pourquoi nous choisir" class="img-fluid">
                                <?php if ($why_us_video) : ?>
                                    <div class="play-button" data-video="<?php echo esc_url($why_us_video); ?>">
                                        <i class="fas fa-play"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="why-us-content">
                            <div class="section-header">
                                <span class="section-badge"><?php echo esc_html(get_theme_mod('why_us_badge', 'Pourquoi nous choisir')); ?></span>
                                <h2 class="section-title"><?php echo esc_html(get_theme_mod('why_us_title', 'L\'Excellence en Formation Professionnelle')); ?></h2>
                                <p class="section-description">
                                    <?php echo esc_html(get_theme_mod('why_us_description', 'Nous nous distinguons par notre approche personnalisée et notre engagement envers la réussite de chaque étudiant.')); ?>
                                </p>
                            </div>
                            
                            <div class="advantages-list">
                                <?php 
                                // Avantages par défaut
                                $default_advantages = array(
                                    array('icon' => 'certificate', 'title' => 'Certifications Reconnues', 'desc' => 'Nos certifications sont reconnues par les plus grandes entreprises du secteur.'),
                                    array('icon' => 'user-graduate', 'title' => 'Formateurs Experts', 'desc' => 'Une équipe de formateurs certifiés avec une expérience terrain significative.'),
                                    array('icon' => 'laptop', 'title' => 'Méthodes Innovantes', 'desc' => 'Pédagogie moderne alliant théorie, pratique et outils numériques.'),
                                    array('icon' => 'headset', 'title' => 'Support Personnalisé', 'desc' => 'Accompagnement individuel tout au long de votre parcours de formation.')
                                );
                                
                                for ($i = 1; $i <= 4; $i++) :
                                    $advantage_icon = get_theme_mod("why_us_advantage_{$i}_icon");
                                    $advantage_title = get_theme_mod("why_us_advantage_{$i}_title");
                                    $advantage_desc = get_theme_mod("why_us_advantage_{$i}_desc");
                                    
                                    // Utiliser les valeurs par défaut si rien n'est configuré
                                    if (!$advantage_icon && !$advantage_title && !$advantage_desc && isset($default_advantages[$i-1])) {
                                        $advantage_icon = $default_advantages[$i-1]['icon'];
                                        $advantage_title = $default_advantages[$i-1]['title'];
                                        $advantage_desc = $default_advantages[$i-1]['desc'];
                                    }
                                    
                                    if ($advantage_title) : ?>
                                        <div class="advantage-item" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                                            <div class="advantage-icon">
                                                <i class="fas fa-<?php echo esc_attr($advantage_icon); ?>"></i>
                                            </div>
                                            <div class="advantage-content">
                                                <h4><?php echo esc_html($advantage_title); ?></h4>
                                                <p><?php echo esc_html($advantage_desc); ?></p>
                                            </div>
                                        </div>
                                    <?php endif;
                                endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    function render_testimonials_section() {
        if (!get_theme_mod('testimonials_section_enabled', true)) return;
        ?>
        <!-- Section Témoignages -->
        <section class="testimonials-section section-padding bg-light">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-badge"><?php echo esc_html(get_theme_mod('testimonials_badge', 'Témoignages')); ?></span>
                    <h2 class="section-title"><?php echo esc_html(get_theme_mod('testimonials_title', 'Ce Que Disent Nos Étudiants')); ?></h2>
                    <p class="section-description">
                        <?php echo esc_html(get_theme_mod('testimonials_description', 'Découvrez les retours de nos anciens étudiants sur leur expérience de formation')); ?>
                    </p>
                </div>

                <div class="testimonials-slider" id="testimonialsSlider">
                    <div class="testimonials-container">
                        <?php 
                        // Témoignages par défaut
                        $default_testimonials = array(
                            array(
                                'name' => 'Marie Dubois',
                                'role' => 'Développeuse Web',
                                'company' => 'TechCorp',
                                'image' => 'https://images.pexels.com/photos/3763188/pexels-photo-3763188.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop',
                                'rating' => 5,
                                'text' => 'Excellente formation ! Les formateurs sont très compétents et l\'accompagnement est personnalisé.'
                            ),
                            array(
                                'name' => 'Pierre Martin',
                                'role' => 'Chef de Projet',
                                'company' => 'InnovCorp',
                                'image' => 'https://images.pexels.com/photos/3785079/pexels-photo-3785079.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop',
                                'rating' => 5,
                                'text' => 'Formation très complète en gestion de projet. Les méthodes enseignées sont directement applicables.'
                            ),
                            array(
                                'name' => 'Sophie Laurent',
                                'role' => 'Responsable Marketing',
                                'company' => 'DigitalPlus',
                                'image' => 'https://images.pexels.com/photos/3763152/pexels-photo-3763152.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop',
                                'rating' => 5,
                                'text' => 'Le programme de marketing digital m\'a permis de développer des compétences essentielles.'
                            )
                        );
                        
                        $testimonials = array();
                        for ($i = 1; $i <= 6; $i++) {
                            $name = get_theme_mod("testimonial_{$i}_name");
                            $role = get_theme_mod("testimonial_{$i}_role");
                            $company = get_theme_mod("testimonial_{$i}_company");
                            $image = get_theme_mod("testimonial_{$i}_image");
                            $rating = get_theme_mod("testimonial_{$i}_rating", 5);
                            $text = get_theme_mod("testimonial_{$i}_text");
                            
                            if ($name || $text) {
                                $testimonials[] = array(
                                    'name' => $name,
                                    'role' => $role,
                                    'company' => $company,
                                    'image' => $image,
                                    'rating' => $rating,
                                    'text' => $text
                                );
                            }
                        }
                        
                        // Utiliser les témoignages par défaut si aucun configuré
                        if (empty($testimonials)) {
                            $testimonials = $default_testimonials;
                        }
                        
                        foreach ($testimonials as $index => $testimonial) : ?>
                            <div class="testimonial-card <?php echo $index === 0 ? 'active' : ''; ?>">
                                <div class="testimonial-content">
                                    <div class="testimonial-rating">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'active' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="testimonial-text">"<?php echo esc_html($testimonial['text']); ?>"</p>
                                </div>
                                <div class="testimonial-author">
                                    <?php if ($testimonial['image']) : ?>
                                        <div class="author-image">
                                            <img src="<?php echo esc_url($testimonial['image']); ?>" alt="<?php echo esc_attr($testimonial['name']); ?>">
                                        </div>
                                    <?php endif; ?>
                                    <div class="author-info">
                                        <h4 class="author-name"><?php echo esc_html($testimonial['name']); ?></h4>
                                        <?php if ($testimonial['role']) : ?>
                                            <p class="author-role"><?php echo esc_html($testimonial['role']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($testimonial['company']) : ?>
                                            <p class="author-company"><?php echo esc_html($testimonial['company']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (count($testimonials) > 1) : ?>
                        <div class="testimonials-navigation">
                            <button class="testimonial-nav-btn testimonial-prev" aria-label="Témoignage précédent">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="testimonial-nav-btn testimonial-next" aria-label="Témoignage suivant">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        
                        <div class="testimonials-indicators">
                            <?php foreach ($testimonials as $index => $testimonial) : ?>
                                <button class="testimonial-indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-testimonial="<?php echo $index; ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
    }

    function render_team_section() {
        if (!get_theme_mod('team_section_enabled', true)) return;
        ?>
        <!-- Section Équipe -->
        <section id="equipe" class="team-section section-padding">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-badge"><?php echo esc_html(get_theme_mod('team_badge', 'Notre équipe')); ?></span>
                    <h2 class="section-title"><?php echo esc_html(get_theme_mod('team_title', 'Formateurs Experts')); ?></h2>
                    <p class="section-description">
                        <?php echo esc_html(get_theme_mod('team_description', 'Rencontrez notre équipe de formateurs passionnés et expérimentés')); ?>
                    </p>
                </div>

                <?php
                // Configuration de la requête
                $posts_per_page = get_theme_mod('team_posts_per_page', 4);
                $featured_ids = get_theme_mod('team_featured_ids', '');
                
                $query_args = array(
                    'post_type' => 'formateur',
                    'posts_per_page' => $posts_per_page,
                    'post_status' => 'publish',
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                );
                
                // Si des IDs spécifiques sont définis
                if (!empty($featured_ids)) {
                    $ids_array = array_map('trim', explode(',', $featured_ids));
                    $ids_array = array_filter($ids_array, 'is_numeric');
                    if (!empty($ids_array)) {
                        $query_args['post__in'] = $ids_array;
                        $query_args['orderby'] = 'post__in';
                    }
                }
                
                $team = new WP_Query($query_args);

                if ($team->have_posts()) : ?>
                    <div class="team-grid">
                        <?php while ($team->have_posts()) : $team->the_post(); 
                            $specialty = get_post_meta(get_the_ID(), 'specialty', true);
                            $experience = get_post_meta(get_the_ID(), 'experience', true);
                            $linkedin = get_post_meta(get_the_ID(), 'linkedin', true);
                            $twitter = get_post_meta(get_the_ID(), 'twitter', true);
                            $email = get_post_meta(get_the_ID(), 'email', true);
                        ?>
                            <div class="team-card">
                                <div class="team-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" 
                                             alt="<?php the_title(); ?>" class="img-fluid">
                                    <?php else : ?>
                                        <img src="https://images.pexels.com/photos/3785079/pexels-photo-3785079.jpeg?auto=compress&cs=tinysrgb&w=300" 
                                             alt="<?php the_title(); ?>" class="img-fluid">
                                    <?php endif; ?>
                                    
                                    <div class="team-overlay">
                                        <div class="team-social">
                                            <?php if ($linkedin) : ?>
                                                <a href="<?php echo esc_url($linkedin); ?>" target="_blank">
                                                    <i class="fab fa-linkedin-in"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($twitter) : ?>
                                                <a href="<?php echo esc_url($twitter); ?>" target="_blank">
                                                    <i class="fab fa-twitter"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($email) : ?>
                                                <a href="mailto:<?php echo esc_attr($email); ?>">
                                                    <i class="fas fa-envelope"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="team-content">
                                    <h3 class="team-name"><?php the_title(); ?></h3>
                                    <?php if ($specialty) : ?>
                                        <p class="team-role"><?php echo esc_html($specialty); ?></p>
                                    <?php endif; ?>
                                    <?php if ($experience) : ?>
                                        <p class="team-experience"><?php echo esc_html($experience); ?> ans d'expérience</p>
                                    <?php endif; ?>
                                    <p class="team-bio"><?php echo wp_trim_words(get_the_content(), 20); ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <!-- Équipe par défaut -->
                    <div class="team-grid">
                        <?php 
                        $default_team = array(
                            array('name' => 'Jean Dupont', 'role' => 'Expert Développement Web', 'image' => 'https://images.pexels.com/photos/3785079/pexels-photo-3785079.jpeg?auto=compress&cs=tinysrgb&w=300', 'experience' => '10'),
                            array('name' => 'Marie Leroy', 'role' => 'Spécialiste Marketing Digital', 'image' => 'https://images.pexels.com/photos/3763188/pexels-photo-3763188.jpeg?auto=compress&cs=tinysrgb&w=300', 'experience' => '8'),
                            array('name' => 'Paul Bernard', 'role' => 'Consultant Gestion de Projet', 'image' => 'https://images.pexels.com/photos/3785077/pexels-photo-3785077.jpeg?auto=compress&cs=tinysrgb&w=300', 'experience' => '12'),
                            array('name' => 'Sophie Moreau', 'role' => 'Formatrice Design UX/UI', 'image' => 'https://images.pexels.com/photos/3763152/pexels-photo-3763152.jpeg?auto=compress&cs=tinysrgb&w=300', 'experience' => '7')
                        );
                        
                        foreach ($default_team as $member) : ?>
                            <div class="team-card">
                                <div class="team-image">
                                    <img src="<?php echo $member['image']; ?>" alt="<?php echo $member['name']; ?>" class="img-fluid">
                                    <div class="team-overlay">
                                        <div class="team-social">
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fas fa-envelope"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="team-content">
                                    <h3 class="team-name"><?php echo $member['name']; ?></h3>
                                    <p class="team-role"><?php echo $member['role']; ?></p>
                                    <p class="team-experience"><?php echo $member['experience']; ?> ans d'expérience</p>
                                    <p class="team-bio">Expert passionné avec une solide expérience dans son domaine.</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="text-center mt-5">
                    <?php 
                    $team_btn_text = get_theme_mod('team_btn_text', 'Voir tous les formateurs');
                    $team_btn_link = get_theme_mod('team_btn_link', '#');
                    $team_btn_icon = get_theme_mod('team_btn_icon', 'fas fa-arrow-right');
                    if ($team_btn_text) : ?>
                        <a href="<?php echo esc_url($team_btn_link); ?>" class="btn btn-primary btn-lg">
                            <?php echo esc_html($team_btn_text); ?>
                            <i class="<?php echo esc_attr($team_btn_icon); ?>"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
    }

    function render_cta_section() {
        if (!get_theme_mod('cta_section_enabled', true)) return;
        ?>
        <!-- Section CTA -->
        <section class="cta-section section-padding" style="background: linear-gradient(135deg, <?php echo esc_attr(get_theme_mod('cta_bg_color', '#2563eb')); ?>, #0d9488);">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="cta-content">
                            <h2 class="cta-title"><?php echo esc_html(get_theme_mod('cta_title', 'Prêt à Transformer Votre Carrière ?')); ?></h2>
                            <p class="cta-description">
                                <?php echo esc_html(get_theme_mod('cta_description', 'Rejoignez des milliers de professionnels qui ont déjà boosté leur carrière grâce à nos formations d\'excellence.')); ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="cta-actions">
                            <?php 
                            $cta_btn_text = get_theme_mod('cta_btn_text', 'Commencer maintenant');
                            $cta_btn_link = get_theme_mod('cta_btn_link', '#contact');
                            $cta_btn_icon = get_theme_mod('cta_btn_icon', 'fas fa-arrow-right');
                            if ($cta_btn_text) : ?>
                                <a href="<?php echo esc_url($cta_btn_link); ?>" class="btn btn-white btn-lg">
                                    <?php echo esc_html($cta_btn_text); ?>
                                    <i class="<?php echo esc_attr($cta_btn_icon); ?>"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }

    // Afficher les sections dans l'ordre défini
    foreach ($sections_order as $section) {
        switch ($section) {
            case 'hero':
                render_hero_section();
                break;
            case 'stats':
                render_stats_section();
                break;
            case 'about':
                render_about_section();
                break;
            case 'formations':
                render_formations_section();
                break;
            case 'why_us':
                render_why_us_section();
                break;
            case 'testimonials':
                render_testimonials_section();
                break;
            case 'team':
                render_team_section();
                break;
            case 'cta':
                render_cta_section();
                break;
        }
    }
    ?>

</main>

<!-- Modal Vidéo -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="videoFrame" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>