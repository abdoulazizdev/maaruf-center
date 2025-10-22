<?php
/**
 * Template part pour la page d'accueil
 */
?>

<!-- Slider d'actualités -->
<?php if (get_theme_mod('training_center_slider_enable', true)) : ?>
<section class="news-slider" style="margin-bottom: 60px;">
    <div class="slider-container" style="position: relative; overflow: hidden; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div class="slides-wrapper" style="display: flex; transition: transform 0.5s ease;" data-current="0">
            <?php for ($i = 1; $i <= 3; $i++) : 
                $slide_image = get_theme_mod("training_center_slide_{$i}_image");
                $slide_title = get_theme_mod("training_center_slide_{$i}_title");
                $slide_description = get_theme_mod("training_center_slide_{$i}_description");
                $slide_link = get_theme_mod("training_center_slide_{$i}_link");
                
                // Afficher seulement si des données réelles existent
                if ($slide_title || $slide_description || $slide_image) :
            ?>
                <div class="slide" style="min-width: 100%; height: 500px; position: relative; background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?php echo esc_url($slide_image); ?>'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
                    <div class="slide-content" style="text-align: center; color: white; max-width: 800px; padding: 0 20px;">
                        <?php if ($slide_title) : ?>
                        <h2 style="font-size: 48px; font-weight: bold; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
                            <?php echo esc_html($slide_title); ?>
                        </h2>
                        <?php endif; ?>
                        
                        <?php if ($slide_description) : ?>
                        <p style="font-size: 20px; margin-bottom: 30px; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                            <?php echo esc_html($slide_description); ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if ($slide_link) : ?>
                            <a href="<?php echo esc_url($slide_link); ?>" class="btn" style="background: white; color: var(--primary-color); padding: 15px 30px; font-size: 18px; font-weight: 600;">
                                <?php echo __tc('En savoir plus', get_current_language()); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; endfor; ?>
        </div>
        
        <!-- Navigation -->
        <button class="slider-prev" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 20px; transition: all 0.3s ease; z-index: 10;" onclick="changeSlide(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="slider-next" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 20px; transition: all 0.3s ease; z-index: 10;" onclick="changeSlide(1)">
            <i class="fas fa-chevron-right"></i>
        </button>
        
        <!-- Dots -->
        <div class="slider-dots" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); display: flex; gap: 10px;">
            <?php 
            $slide_count = 0;
            for ($i = 1; $i <= 3; $i++) {
                $slide_title = get_theme_mod("training_center_slide_{$i}_title");
                $slide_description = get_theme_mod("training_center_slide_{$i}_description");
                $slide_image = get_theme_mod("training_center_slide_{$i}_image");
                if ($slide_title || $slide_description || $slide_image) {
                    $slide_count++;
                }
            }
            for ($i = 0; $i < $slide_count; $i++) : ?>
                <button class="nav-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $i; ?>)" style="width: 12px; height: 12px; border-radius: 50%; border: none; background: rgba(255,255,255,0.5); cursor: pointer; transition: all 0.3s ease;"></button>
            <?php endfor; ?>
        </div>
    </div>
</section>

<script>
let currentSlide = 0;
const totalSlides = <?php echo $slide_count; ?>;

function changeSlide(direction) {
    const slidesWrapper = document.querySelector('.slides-wrapper');
    const dots = document.querySelectorAll('.nav-dot');
    
    currentSlide += direction;
    
    if (currentSlide >= totalSlides) {
        currentSlide = 0;
    } else if (currentSlide < 0) {
        currentSlide = totalSlides - 1;
    }
    
    const translateX = -currentSlide * 100;
    slidesWrapper.style.transform = `translateX(${translateX}%)`;
    
    // Update dots
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentSlide);
    });
}

function goToSlide(slideIndex) {
    const slidesWrapper = document.querySelector('.slides-wrapper');
    const dots = document.querySelectorAll('.nav-dot');
    
    currentSlide = slideIndex;
    const translateX = -currentSlide * 100;
    slidesWrapper.style.transform = `translateX(${translateX}%)`;
    
    // Update dots
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentSlide);
    });
}

// Auto-slide
setInterval(() => {
    if (totalSlides > 1) {
        changeSlide(1);
    }
}, 5000);
</script>
<?php endif; ?>

<div class="container">
    <!-- Section Pourquoi nous choisir -->
    <?php 
    $why_us_title = get_theme_mod('training_center_why_us_title');
    $why_us_subtitle = get_theme_mod('training_center_why_us_subtitle');
    $has_advantages = false;
    
    // Vérifier s'il y a des avantages réels
    for ($i = 1; $i <= 4; $i++) {
        $title = get_theme_mod("training_center_advantage_{$i}_title");
        if ($title) {
            $has_advantages = true;
            break;
        }
    }
    
    if ($why_us_title || $why_us_subtitle || $has_advantages) : ?>
    <section class="why-us-section" style="margin-bottom: 80px;">
        <?php if ($why_us_title || $why_us_subtitle) : ?>
        <div class="text-center mb-30">
            <?php if ($why_us_title) : ?>
            <h2 class="section-title"><?php echo esc_html($why_us_title); ?></h2>
            <?php endif; ?>
            <?php if ($why_us_subtitle) : ?>
            <p class="section-subtitle"><?php echo esc_html($why_us_subtitle); ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($has_advantages) : ?>
        <div class="advantages-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <?php for ($i = 1; $i <= 4; $i++) : 
                $icon = get_theme_mod("training_center_advantage_{$i}_icon");
                $title = get_theme_mod("training_center_advantage_{$i}_title");
                $description = get_theme_mod("training_center_advantage_{$i}_description");
                
                if ($title) : ?>
                <div class="advantage-card" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;">
                    <?php if ($icon) : ?>
                    <div style="font-size: 48px; margin-bottom: 20px; color: var(--primary-color);">
                        <i class="fas fa-<?php echo esc_attr($icon); ?>"></i>
                    </div>
                    <?php endif; ?>
                    <h3 style="color: var(--text-dark); margin-bottom: 15px; font-size: 20px;"><?php echo esc_html($title); ?></h3>
                    <?php if ($description) : ?>
                    <p style="color: var(--text-light); line-height: 1.6; margin: 0;"><?php echo esc_html($description); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <!-- Section Formations -->
    <section class="formations-section" style="margin-bottom: 80px;">
        <div class="text-center mb-30">
            <h2 class="section-title"><?php echo __tc('Nos Formations', get_current_language()); ?></h2>
            <p class="section-subtitle"><?php echo __tc('Découvrez notre gamme complète de formations professionnelles', get_current_language()); ?></p>
        </div>

        <?php
        $formations = new WP_Query(array(
            'post_type' => 'formation',
            'posts_per_page' => 3,
            'post_status' => 'publish',
        ));

        if ($formations->have_posts()) : ?>
            <div class="formation-grid">
                <?php while ($formations->have_posts()) : $formations->the_post(); ?>
                    <div class="formation-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'formation-thumbnail'); ?>" 
                                 alt="<?php the_title(); ?>" class="formation-image">
                        <?php endif; ?>
                        
                        <div class="formation-content">
                            <h3 class="formation-title">
                                <a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            
                            <div class="formation-meta">
                                <?php if (tc_should_display(get_post_meta(get_the_ID(), 'duration', true))) : ?>
                                    <span><i class="fas fa-clock"></i> <?php echo get_post_meta(get_the_ID(), 'duration', true); ?></span>
                                <?php endif; ?>
                                <?php if (tc_should_display(get_post_meta(get_the_ID(), 'price', true))) : ?>
                                    <span><i class="fas fa-euro-sign"></i> <?php echo get_post_meta(get_the_ID(), 'price', true); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="formation-excerpt">
                                <?php 
                                $excerpt = get_the_excerpt();
                                if ($excerpt) echo $excerpt;
                                ?>
                            </div>
                            
                            <?php 
                            $instructor_id = get_post_meta(get_the_ID(), 'instructor', true);
                            if ($instructor_id && get_post($instructor_id)) :
                                $instructor = get_post($instructor_id);
                                $instructor_photo = get_the_post_thumbnail_url($instructor_id, 'thumbnail');
                                $instructor_specialty = get_post_meta($instructor_id, 'specialty', true);
                            ?>
                                <div class="formation-instructor">
                                    <?php if ($instructor_photo) : ?>
                                    <img src="<?php echo $instructor_photo; ?>" 
                                         class="instructor-avatar" alt="<?php echo $instructor->post_title; ?>">
                                    <?php endif; ?>
                                    <div class="instructor-info">
                                        <h4><?php echo $instructor->post_title; ?></h4>
                                        <?php if (tc_should_display($instructor_specialty)) : ?>
                                            <span><?php echo $instructor_specialty; ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
            
            <div class="text-center mt-30">
                <a href="<?php echo esc_url(get_post_type_archive_link('formation')); ?>" class="btn btn-secondary">
                    <?php echo __tc('Voir Toutes les Formations', get_current_language()); ?>
                </a>
            </div>
        <?php endif; ?>
    </section>

    <!-- Section Statistiques -->
    <?php 
    if (get_theme_mod('training_center_stats_enable', false)) {
        $has_stats = false;
        for ($i = 1; $i <= 4; $i++) {
            $number = get_theme_mod("training_center_stat_{$i}_number");
            if ($number) {
                $has_stats = true;
                break;
            }
        }
        
        if ($has_stats) : ?>
    <section class="stats-section" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 60px 0; border-radius: 12px; margin-bottom: 80px;">
        <div class="container">
            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; text-align: center;">
                <?php for ($i = 1; $i <= 4; $i++) : 
                    $number = get_theme_mod("training_center_stat_{$i}_number");
                    $label = get_theme_mod("training_center_stat_{$i}_label");
                    
                    if ($number) : ?>
                    <div class="stat-item">
                        <div class="stat-number" style="font-size: 48px; font-weight: bold; color: white; margin-bottom: 10px;" data-target="<?php echo esc_attr($number); ?>">
                            <?php echo esc_html($number); ?>
                        </div>
                        <?php if ($label) : ?>
                        <div class="stat-label" style="color: rgba(255,255,255,0.9); font-size: 16px; font-weight: 500;">
                            <?php echo esc_html($label); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>
        <?php endif; ?>
    <?php } ?>

    <!-- Section Équipe -->
    <?php
    $team = new WP_Query(array(
        'post_type' => 'formateur',
        'posts_per_page' => 4,
        'post_status' => 'publish',
    ));

    if ($team->have_posts()) : ?>
    <section class="team-section" style="margin-bottom: 80px;">
        <div class="text-center mb-30">
            <h2 class="section-title"><?php echo __tc('Notre Équipe Pédagogique', get_current_language()); ?></h2>
            <p class="section-subtitle"><?php echo __tc('Des formateurs expérimentés et passionnés', get_current_language()); ?></p>
        </div>

        <div class="team-grid">
            <?php while ($team->have_posts()) : $team->the_post(); ?>
                <div class="team-member">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'team-thumbnail'); ?>" 
                             alt="<?php the_title(); ?>" class="member-photo">
                    <?php endif; ?>
                    
                    <h4 class="member-name"><?php the_title(); ?></h4>
                    <?php if (tc_should_display(get_post_meta(get_the_ID(), 'role', true))) : ?>
                        <p class="member-role"><?php echo get_post_meta(get_the_ID(), 'role', true); ?></p>
                    <?php endif; ?>
                    <?php if (tc_should_display(get_post_meta(get_the_ID(), 'specialty', true))) : ?>
                        <p class="member-specialty"><?php echo get_post_meta(get_the_ID(), 'specialty', true); ?></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
        
        <div class="text-center mt-30">
            <a href="<?php echo esc_url(get_post_type_archive_link('formateur')); ?>" class="btn btn-secondary">
                <?php echo __tc('Découvrir Toute l\'Équipe', get_current_language()); ?>
            </a>
        </div>
    </section>
    <?php wp_reset_postdata(); endif; ?>

    <!-- Section Événements -->
    <?php
    $events = new WP_Query(array(
        'post_type' => 'evenement',
        'posts_per_page' => 2,
        'post_status' => 'publish',
        'meta_key' => 'event_date',
        'orderby' => 'meta_value',
        'order' => 'ASC',
    ));

    if ($events->have_posts()) : ?>
    <section class="events-section" style="margin-bottom: 80px;">
        <div class="text-center mb-30">
            <h2 class="section-title"><?php echo __tc('Événements à la Une', get_current_language()); ?></h2>
            <p class="section-subtitle"><?php echo __tc('Participez à nos événements et conférences', get_current_language()); ?></p>
        </div>

        <div class="events-grid">
            <?php while ($events->have_posts()) : $events->the_post(); ?>
                <div class="event-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'event-thumbnail'); ?>" 
                             alt="<?php the_title(); ?>" class="event-image">
                    <?php endif; ?>
                    
                    <div class="event-content">
                        <h3 class="event-title">
                            <a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <div class="event-meta">
                            <?php if (tc_should_display(get_post_meta(get_the_ID(), 'event_date', true))) : ?>
                                <div><i class="fas fa-calendar"></i> <?php echo date('d/m/Y', strtotime(get_post_meta(get_the_ID(), 'event_date', true))); ?></div>
                            <?php endif; ?>
                            <?php if (tc_should_display(get_post_meta(get_the_ID(), 'event_location', true))) : ?>
                                <div><i class="fas fa-map-marker-alt"></i> <?php echo get_post_meta(get_the_ID(), 'event_location', true); ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="event-excerpt">
                            <?php 
                            $excerpt = get_the_excerpt();
                            if ($excerpt) echo $excerpt;
                            ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <div class="text-center mt-30">
            <a href="<?php echo esc_url(get_post_type_archive_link('evenement')); ?>" class="btn btn-secondary">
                <?php echo __tc('Voir Tous les Événements', get_current_language()); ?>
            </a>
        </div>
    </section>
    <?php wp_reset_postdata(); endif; ?>

    <!-- Section CTA -->
    <section class="cta-section" style="background: linear-gradient(135deg, var(--background-light) 0%, #e8f5e8 100%); padding: 60px 40px; border-radius: 12px; text-align: center;">
        <h2 style="font-size: 36px; color: var(--text-dark); margin-bottom: 20px;">
            <?php echo __tc('Prêt à Commencer Votre Formation ?', get_current_language()); ?>
        </h2>
        <p style="font-size: 18px; color: var(--text-light); margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
            <?php echo __tc('Rejoignez des milliers d\'étudiants qui ont déjà transformé leur carrière grâce à nos formations.', get_current_language()); ?>
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('inscription'))); ?>" class="btn" style="padding: 15px 30px; font-size: 18px;">
                <?php echo __tc('S\'inscrire Maintenant', get_current_language()); ?>
            </a>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-secondary" style="padding: 15px 30px; font-size: 18px;">
                <?php echo __tc('Nous Contacter', get_current_language()); ?>
            </a>
        </div>
    </section>
</div>

<style>
.advantage-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.slider-prev:hover,
.slider-next:hover {
    background: rgba(255,255,255,0.4);
}

.nav-dot.active {
    background: white !important;
}

.nav-dot:hover {
    background: rgba(255,255,255,0.8);
}

.stat-item {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s ease forwards;
}

.stat-item:nth-child(1) { animation-delay: 0.1s; }
.stat-item:nth-child(2) { animation-delay: 0.2s; }
.stat-item:nth-child(3) { animation-delay: 0.3s; }
.stat-item:nth-child(4) { animation-delay: 0.4s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RTL Support for Arabic */
[dir="rtl"] .slides-wrapper {
    direction: ltr; /* Keep slides in original order */
}

[dir="rtl"] .slider-prev {
    right: 20px;
    left: auto;
}

[dir="rtl"] .slider-next {
    left: 20px;
    right: auto;
}

@media (max-width: 768px) {
    .slide-content h2 {
        font-size: 32px !important;
    }
    
    .slide-content p {
        font-size: 16px !important;
    }
    
    .advantages-grid {
        grid-template-columns: 1fr !important;
    }
    
    .stats-grid {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .cta-section > div {
        flex-direction: column !important;
        align-items: center;
    }
}
</style>