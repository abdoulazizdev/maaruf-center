<?php
/**
 * Template pour afficher une formation individuelle
 */

get_header(); ?>

<style>
/* Styles pour la responsivité mobile */
.formation-responsive {
    padding: 0 15px;
}

@media (max-width: 768px) {
    .formation-header-flex {
        flex-direction: column !important;
        text-align: center !important;
        gap: 20px !important;
    }
    
    .formation-featured-image img {
        height: 200px !important;
    }
    
    .formation-meta {
        flex-direction: column !important;
        gap: 15px !important;
    }
    
    .formation-instructor {
        flex-direction: column !important;
        text-align: center !important;
        gap: 15px !important;
    }
    
    .formation-instructor img {
        width: 60px !important;
        height: 60px !important;
        margin: 0 auto !important;
    }
    
    .formation-main-content {
        margin-bottom: 30px !important;
    }
    
    .program-modules {
        grid-template-columns: 1fr !important;
    }
    
    .formation-sidebar {
        position: static !important;
        top: auto !important;
    }
    
    .sidebar-widget {
        margin-bottom: 20px !important;
    }
    
    .row-responsive {
        display: block !important;
    }
    
    .col-responsive {
        width: 100% !important;
    }
    
    .enrollment-card .price {
        font-size: 24px !important;
    }
    
    .social-share div {
        flex-direction: column !important;
        gap: 8px !important;
    }
    
    .formation-grid {
        grid-template-columns: 1fr !important;
    }
    
    .testimonials-grid {
        grid-template-columns: 1fr !important;
    }
}

@media (max-width: 480px) {
    .formation-header {
        padding: 20px !important;
    }
    
    .formation-title {
        font-size: 24px !important;
    }
    
    .meta-item {
        font-size: 14px !important;
    }
    
    .section-padding {
        padding: 20px !important;
    }
    
    .enrollment-card {
        padding: 20px !important;
    }
    
    .formation-details {
        padding: 20px !important;
    }
}

/* Styles pour les icônes Font Awesome */
.fa-icon {
    margin-right: 8px;
    color: var(--primary-color);
}

/* Grid responsive pour les formations */
.formation-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.formation-card {
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: white;
}

.formation-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.formation-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.formation-content {
    padding: 20px;
}

.formation-title {
    margin: 0 0 10px 0;
    font-size: 18px;
    color: var(--text-dark);
}

.formation-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 10px;
    font-size: 14px;
    color: var(--text-light);
}

.formation-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn {
    padding: 12px 24px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-block;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.btn-secondary {
    background: transparent;
    color: var(--primary-color);
    border: 2px solid var(--primary-color);
}

.btn-secondary:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
}

/* Styles pour les modules de programme */
.program-modules {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
}

.module {
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid var(--primary-color);
    transition: all 0.3s ease;
}

.module:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Styles pour les témoignages */
.testimonials-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
}

.testimonial {
    background: var(--white);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid var(--primary-color);
}

/* Styles pour les détails de formation */
.detail-item {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.detail-item .fa-icon {
    margin-top: 2px;
    font-size: 16px;
}
</style>

<main class="site-main">
    <div class="container formation-responsive">
        <?php while (have_posts()) : the_post(); ?>
            <article id="formation-<?php the_ID(); ?>" <?php post_class('formation-single'); ?>>
                <div class="row row-responsive">
                    <div class="col-8 col-responsive formation-main-content">
                        <!-- En-tête de la formation -->
                        <header class="formation-header" style="margin-bottom: 40px;">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="formation-featured-image" style="margin-bottom: 30px;">
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                         alt="<?php the_title(); ?>" 
                                         style="width: 100%; height: 300px; object-fit: cover; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                                </div>
                            <?php endif; ?>

                            <h1 class="formation-title" style="font-size: 36px; color: var(--text-dark); margin-bottom: 20px;">
                                <?php the_title(); ?>
                            </h1>

                            <?php 
                            $duration = get_post_meta(get_the_ID(), 'duration', true);
                            $price = get_post_meta(get_the_ID(), 'price', true);
                            $level = get_post_meta(get_the_ID(), 'level', true);
                            $mode = get_post_meta(get_the_ID(), 'mode', true);
                            
                            if ($duration || $price || $level || $mode) : ?>
                                <div class="formation-meta" style="display: flex; gap: 30px; margin-bottom: 30px; padding: 20px; background: var(--background-light); border-radius: 8px; flex-wrap: wrap;">
                                    <?php if ($duration) : ?>
                                        <div class="meta-item">
                                            <i class="fas fa-clock fa-icon"></i>
                                            <strong><?php echo __tc('Durée', get_current_language()); ?>:</strong>
                                            <span><?php echo $duration; ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($price) : ?>
                                        <div class="meta-item">
                                            <i class="fas fa-euro-sign fa-icon"></i>
                                            <strong><?php echo __tc('Prix', get_current_language()); ?>:</strong>
                                            <span><?php echo $price; ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($level) : ?>
                                        <div class="meta-item">
                                            <i class="fas fa-signal fa-icon"></i>
                                            <strong><?php echo __tc('Niveau', get_current_language()); ?>:</strong>
                                            <span><?php echo $level; ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($mode) : ?>
                                        <div class="meta-item">
                                            <i class="fas fa-laptop fa-icon"></i>
                                            <strong><?php echo __tc('Mode', get_current_language()); ?>:</strong>
                                            <span><?php echo $mode; ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Formateur -->
                            <?php 
                            $instructor_id = get_post_meta(get_the_ID(), 'instructor', true);
                            if ($instructor_id && get_post($instructor_id)) :
                                $instructor = get_post($instructor_id);
                                $instructor_photo = get_the_post_thumbnail_url($instructor_id, 'thumbnail');
                                $instructor_specialty = get_post_meta($instructor_id, 'specialty', true);
                                $instructor_bio = get_post_meta($instructor_id, 'bio', true);
                            ?>
                                <div class="formation-instructor" style="display: flex; align-items: center; gap: 20px; padding: 20px; background: var(--white); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                    <?php if ($instructor_photo) : ?>
                                        <img src="<?php echo $instructor_photo; ?>" 
                                             alt="<?php echo $instructor->post_title; ?>" 
                                             style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                                    <?php endif; ?>
                                    <div>
                                        <h3 style="margin: 0 0 5px 0; color: var(--text-dark);">
                                            <i class="fas fa-user-tie fa-icon"></i>
                                            <a href="<?php echo get_permalink($instructor_id); ?>" style="color: inherit; text-decoration: none;">
                                                <?php echo $instructor->post_title; ?>
                                            </a>
                                        </h3>
                                        <?php if ($instructor_specialty) : ?>
                                            <p style="margin: 0 0 10px 0; color: var(--primary-color); font-weight: 500;">
                                                <i class="fas fa-star fa-icon"></i><?php echo $instructor_specialty; ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($instructor_bio) : ?>
                                            <p style="margin: 0; color: var(--text-light); font-size: 14px;"><?php echo wp_trim_words($instructor_bio, 20); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </header>

                        <!-- Contenu de la formation -->
                        <?php if (get_the_content()) : ?>
                            <div class="formation-content section-padding" style="margin-bottom: 40px; background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                                    <i class="fas fa-info-circle fa-icon"></i><?php echo __tc('Description de la Formation', get_current_language()); ?>
                                </h2>
                                <div class="content-text" style="line-height: 1.8; color: var(--text-dark);">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Programme de la formation -->
                        <?php 
                        $program = get_post_meta(get_the_ID(), 'program', true);
                        if ($program) : ?>
                            <div class="formation-program section-padding" style="margin-bottom: 40px; background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--success-color); padding-bottom: 10px;">
                                    <i class="fas fa-list-alt fa-icon"></i><?php echo __tc('Programme de Formation', get_current_language()); ?>
                                </h2>
                                <div class="program-content" style="line-height: 1.8; color: var(--text-dark);">
                                    <?php echo wpautop($program); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Objectifs pédagogiques -->
                        <?php 
                        $objectives = get_post_meta(get_the_ID(), 'objectives', true);
                        if ($objectives) : ?>
                            <div class="formation-objectives section-padding" style="margin-bottom: 40px; background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--warning-color); padding-bottom: 10px;">
                                    <i class="fas fa-bullseye fa-icon"></i><?php echo __tc('Objectifs Pédagogiques', get_current_language()); ?>
                                </h2>
                                <div class="objectives-content" style="line-height: 1.8; color: var(--text-dark);">
                                    <?php echo wpautop($objectives); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Prérequis -->
                        <?php 
                        $prerequisites = get_post_meta(get_the_ID(), 'prerequisites', true);
                        if ($prerequisites) : ?>
                            <div class="formation-prerequisites section-padding" style="margin-bottom: 40px; background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--error-color); padding-bottom: 10px;">
                                    <i class="fas fa-exclamation-triangle fa-icon"></i><?php echo __tc('Prérequis', get_current_language()); ?>
                                </h2>
                                <div class="prerequisites-content" style="background: #fff3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107; line-height: 1.8; color: var(--text-dark);">
                                    <?php echo wpautop($prerequisites); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Étudiants inscrits -->
                        <?php
                        $enrolled_students = get_posts(array(
                            'post_type' => 'etudiant',
                            'posts_per_page' => -1,
                            'meta_key' => 'formation',
                            'meta_value' => get_the_ID()
                        ));
                        
                        if (!empty($enrolled_students)) : ?>
                            <div class="formation-students section-padding" style="margin-bottom: 40px; background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--success-color); padding-bottom: 10px;">
                                    <i class="fas fa-users fa-icon"></i><?php echo __tc('Étudiants Inscrits', get_current_language()); ?> (<?php echo count($enrolled_students); ?>)
                                </h2>
                                
                                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                                    <?php foreach (array_slice($enrolled_students, 0, 6) as $student) : 
                                        $student_photo = get_the_post_thumbnail_url($student->ID, 'thumbnail');
                                        $student_email = get_post_meta($student->ID, 'email', true);
                                    ?>
                                        <div style="display: flex; align-items: center; gap: 10px; padding: 10px; background: var(--background-light); border-radius: 8px;">
                                            <?php if ($student_photo) : ?>
                                                <img src="<?php echo $student_photo; ?>" 
                                                     alt="<?php echo $student->post_title; ?>" 
                                                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                            <?php else : ?>
                                                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                    <?php echo strtoupper(substr($student->post_title, 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div style="flex: 1; min-width: 0;">
                                                <div style="font-weight: 500; color: var(--text-dark); font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                    <?php echo $student->post_title; ?>
                                                </div>
                                                <?php if ($student_email) : ?>
                                                    <div style="font-size: 12px; color: var(--text-light); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                        <?php echo $student_email; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <?php if (count($enrolled_students) > 6) : ?>
                                    <div style="text-align: center; margin-top: 15px;">
                                        <span style="color: var(--text-light); font-size: 14px;">
                                            <i class="fas fa-plus-circle"></i> <?php echo sprintf(__tc('et %d autres étudiants', get_current_language()), count($enrolled_students) - 6); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-4 col-responsive">
                        <!-- Sidebar avec informations de la formation -->
                        <div class="formation-sidebar" style="position: sticky; top: 100px;">
                            <!-- Carte d'inscription -->
                            <div class="enrollment-card sidebar-widget" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <?php if ($price) : ?>
                                    <div class="price" style="text-align: center; margin-bottom: 20px;">
                                        <span style="font-size: 32px; font-weight: bold; color: var(--primary-color);">
                                            <!--   <i class="fas fa-euro-sign" style="font-size: 24px; margin-right: 5px;"></i> -->
                                            <?php echo $price; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="enrollment-info" style="margin-bottom: 25px;">
                                    <?php if ($duration) : ?>
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                            <span><i class="fas fa-clock fa-icon"></i><?php echo __tc('Durée', get_current_language()); ?>:</span>
                                            <strong><?php echo $duration; ?></strong>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    $available_spots = get_post_meta(get_the_ID(), 'available_spots', true);
                                    if ($available_spots) : ?>
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                            <span><i class="fas fa-users fa-icon"></i><?php echo __tc('Places disponibles', get_current_language()); ?>:</span>
                                            <strong style="color: var(--success-color);"><?php echo $available_spots; ?></strong>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    $next_session = get_post_meta(get_the_ID(), 'next_session', true);
                                    if ($next_session) : ?>
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                            <span><i class="fas fa-calendar-alt fa-icon"></i><?php echo __tc('Prochaine session', get_current_language()); ?>:</span>
                                            <strong><?php echo $next_session; ?></strong>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <a href="<?php echo esc_url(get_permalink(get_page_by_path('inscription'))); ?>?formation=<?php echo get_the_ID(); ?>" 
                                   class="btn btn-primary" style="width: 100%; text-align: center; margin-bottom: 15px;">
                                    <i class="fas fa-user-plus"></i> <?php echo __tc('S\'inscrire Maintenant', get_current_language()); ?>
                                </a>
                                
                                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>?formation=<?php echo get_the_ID(); ?>" 
                                   class="btn btn-secondary" style="width: 100%; text-align: center;">
                                    <i class="fas fa-info-circle"></i> <?php echo __tc('Demander des Informations', get_current_language()); ?>
                                </a>
                            </div>

                            <!-- Informations complémentaires -->
                            <div class="formation-details sidebar-widget" style="background: var(--background-light); padding: 25px; border-radius: 12px; margin-bottom: 30px;">
                                <h3 style="margin-top: 0; color: var(--text-dark);">
                                    <i class="fas fa-info-circle fa-icon"></i><?php echo __tc('Détails de la Formation', get_current_language()); ?>
                                </h3>
                                
                                <?php 
                                $schedule = get_post_meta(get_the_ID(), 'schedule', true);
                                if ($schedule) : ?>
                                    <div class="detail-item">
                                        <i class="fas fa-clock fa-icon"></i>
                                        <div>
                                            <strong><?php echo __tc('Horaires', get_current_language()); ?>:</strong><br>
                                            <small><?php echo $schedule; ?></small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php 
                                $location = get_post_meta(get_the_ID(), 'location', true);
                                if ($location) : ?>
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt fa-icon"></i>
                                        <div>
                                            <strong><?php echo __tc('Lieu', get_current_language()); ?>:</strong><br>
                                            <small><?php echo $location; ?></small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php 
                                $certification = get_post_meta(get_the_ID(), 'certification', true);
                                if ($certification) : ?>
                                    <div class="detail-item">
                                        <i class="fas fa-certificate fa-icon"></i>
                                        <div>
                                            <strong><?php echo __tc('Certification', get_current_language()); ?>:</strong><br>
                                            <small><?php echo $certification; ?></small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php 
                                $group_size = get_post_meta(get_the_ID(), 'group_size', true);
                                if ($group_size) : ?>
                                    <div class="detail-item">
                                        <i class="fas fa-users fa-icon"></i>
                                        <div>
                                            <strong><?php echo __tc('Groupe', get_current_language()); ?>:</strong><br>
                                            <small><?php echo $group_size; ?></small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Partage social -->
                            <div class="social-share sidebar-widget" style="background: var(--white); padding: 20px; border-radius: 12px; text-align: center;">
                                <h4 style="margin-top: 0; color: var(--text-dark);">
                                    <i class="fas fa-share-alt fa-icon"></i><?php echo __tc('Partager cette formation', get_current_language()); ?>
                                </h4>
                                <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                                    <a href="#" onclick="shareOnSocial('facebook')" style="background: #3b5998; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                        <i class="fab fa-facebook-f"></i> Facebook
                                    </a>
                                    <a href="#" onclick="shareOnSocial('twitter')" style="background: #1da1f2; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                        <i class="fab fa-twitter"></i> Twitter
                                    </a>
                                    <a href="#" onclick="shareOnSocial('linkedin')" style="background: #0077b5; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                        <i class="fab fa-linkedin-in"></i> LinkedIn
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Formations similaires -->
            <?php
            $related_formations = new WP_Query(array(
                'post_type' => 'formation',
                'posts_per_page' => 3,
                'post__not_in' => array(get_the_ID()),
                'orderby' => 'rand'
            ));

            if ($related_formations->have_posts()) : ?>
                <section class="related-formations" style="margin-top: 60px;">
                    <h2 style="text-align: center; color: var(--text-dark); margin-bottom: 40px;">
                        <i class="fas fa-graduation-cap fa-icon"></i><?php echo __tc('Formations Similaires', get_current_language()); ?>
                    </h2>
                    
                    <div class="formation-grid">
                        <?php while ($related_formations->have_posts()) : $related_formations->the_post(); ?>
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
                                        <?php 
                                        $duration = get_post_meta(get_the_ID(), 'duration', true);
                                        $price = get_post_meta(get_the_ID(), 'price', true);
                                        ?>
                                        <?php if ($duration) : ?>
                                            <span><i class="fas fa-clock"></i> <?php echo $duration; ?></span>
                                        <?php endif; ?>
                                        <?php if ($price) : ?>
                                            <span><i class="fas fa-euro-sign"></i> <?php echo $price; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (get_the_excerpt()) : ?>
                                        <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                    <?php endif; ?>
                                    
                                    <a href="<?php the_permalink(); ?>" class="btn btn-primary" style="margin-top: 10px;">
                                        <i class="fas fa-eye"></i> <?php echo __tc('Voir la formation', get_current_language()); ?>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                </section>
            <?php endif; ?>

        <?php endwhile; ?>
    </div>
</main>

<script>
function shareOnSocial(platform) {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
            break;
        case 'linkedin':
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
}
</script>

<?php get_footer(); ?>