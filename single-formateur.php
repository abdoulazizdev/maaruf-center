<?php
/**
 * Template pour afficher un formateur individuel
 */

get_header(); ?>

<style>
/* Styles pour la responsivité mobile */
.formateur-responsive {
    padding: 0 15px;
}

@media (max-width: 768px) {
    .formateur-header-flex {
        flex-direction: column !important;
        text-align: center !important;
        gap: 20px !important;
    }
    
    .formateur-photo img {
        width: 150px !important;
        height: 150px !important;
        margin: 0 auto !important;
    }
    
    .quick-info {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }
    
    .contact-info {
        flex-direction: column !important;
        gap: 10px !important;
    }
    
    .contact-info a {
        justify-content: center !important;
    }
    
    .formateur-main-content {
        margin-bottom: 30px !important;
    }
    
    .education-certifications-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
    
    .formation-grid {
        grid-template-columns: 1fr !important;
    }
    
    .formateur-sidebar {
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
    
    .schedule-item {
        font-size: 11px !important;
        padding: 8px !important;
    }
}

@media (max-width: 480px) {
    .formateur-header {
        padding: 20px !important;
    }
    
    .formateur-info h1 {
        font-size: 24px !important;
    }
    
    .formateur-info .role {
        font-size: 16px !important;
    }
    
    .quick-info-item {
        padding: 10px !important;
    }
    
    .quick-info-number {
        font-size: 20px !important;
    }
    
    .section-padding {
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
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-secondary {
    background: var(--primary-color);
    color: white;
}

.btn-secondary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

/* Styles pour le planning */
.schedule-item {
    padding: 12px;
    background: var(--background-light);
    border-radius: 8px;
    margin-bottom: 10px;
    border-left: 4px solid var(--primary-color);
    transition: all 0.3s ease;
}

.schedule-item:hover {
    background: #f0f8ff;
    transform: translateX(5px);
}

.schedule-item.type-cours {
    border-left-color: #1e88e5;
}

.schedule-item.type-tp {
    border-left-color: #4caf50;
}

.schedule-item.type-examen {
    border-left-color: #f44336;
}

.schedule-item.type-conference {
    border-left-color: #ff9800;
}

.schedule-date {
    font-size: 12px;
    color: var(--text-light);
    margin-bottom: 5px;
}

.schedule-title {
    font-weight: bold;
    color: var(--text-dark);
    margin-bottom: 3px;
}

.schedule-time {
    font-size: 12px;
    color: var(--text-light);
    display: flex;
    align-items: center;
    gap: 5px;
}

.schedule-type {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    color: white;
    margin-top: 5px;
}

.schedule-type.type-cours {
    background: #1e88e5;
}

.schedule-type.type-tp {
    background: #4caf50;
}

.schedule-type.type-examen {
    background: #f44336;
}

.schedule-type.type-conference {
    background: #ff9800;
}
</style>

<main class="site-main">
    <div class="container formateur-responsive">
        <?php while (have_posts()) : the_post(); ?>
            <article id="formateur-<?php the_ID(); ?>" <?php post_class('formateur-single'); ?>>
                <div class="row row-responsive">
                    <div class="col-8 col-responsive formateur-main-content">
                        <!-- En-tête du formateur -->
                        <header class="formateur-header" style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 40px;">
                            <div class="formateur-header-flex" style="display: flex; gap: 30px; align-items: flex-start;">
                                <div class="formateur-photo">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                             alt="<?php the_title(); ?>" 
                                             style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 5px solid var(--primary-color);">
                                    <?php else : ?>
                                        <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=200" 
                                             alt="<?php the_title(); ?>" 
                                             style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 5px solid var(--primary-color);">
                                    <?php endif; ?>
                                </div>
                                
                                <div class="formateur-info" style="flex: 1;">
                                    <h1 style="font-size: 36px; color: var(--text-dark); margin-bottom: 10px;">
                                        <?php the_title(); ?>
                                    </h1>
                                    
                                    <div class="role" style="font-size: 20px; color: var(--primary-color); font-weight: 500; margin-bottom: 15px;">
                                        <i class="fas fa-user-tie fa-icon"></i>
                                        <?php echo get_post_meta(get_the_ID(), 'role', true) ?: __tc('Formateur', get_current_language()); ?>
                                    </div>
                                    
                                    <div style="font-size: 16px; color: var(--text-light); margin-bottom: 20px;">
                                        <i class="fas fa-star fa-icon"></i>
                                        <?php echo get_post_meta(get_the_ID(), 'specialty', true) ?: __tc('Expert en formation', get_current_language()); ?>
                                    </div>
                                    
                                    <!-- Informations rapides -->
                                    <div class="quick-info" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px;">
                                        <?php $experience = get_post_meta(get_the_ID(), 'experience', true); ?>
                                        <?php if ($experience) : ?>
                                            <div class="quick-info-item" style="text-align: center; padding: 15px; background: var(--background-light); border-radius: 8px;">
                                                <div class="quick-info-number" style="font-size: 24px; font-weight: bold; color: var(--primary-color);">
                                                    <i class="fas fa-calendar-alt" style="display: block; margin-bottom: 5px;"></i>
                                                    <?php echo $experience; ?>
                                                </div>
                                                <div style="font-size: 12px; color: var(--text-light);"><?php echo __tc('Ans d\'expérience', get_current_language()); ?></div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php
                                        $instructor_formations = get_posts(array(
                                            'post_type' => 'formation',
                                            'posts_per_page' => -1,
                                            'meta_key' => 'instructor',
                                            'meta_value' => get_the_ID()
                                        ));
                                        ?>
                                        <div class="quick-info-item" style="text-align: center; padding: 15px; background: var(--background-light); border-radius: 8px;">
                                            <div class="quick-info-number" style="font-size: 24px; font-weight: bold; color: var(--success-color);">
                                                <i class="fas fa-graduation-cap" style="display: block; margin-bottom: 5px;"></i>
                                                <?php echo count($instructor_formations); ?>
                                            </div>
                                            <div style="font-size: 12px; color: var(--text-light);"><?php echo __tc('Formations', get_current_language()); ?></div>
                                        </div>
                                        
                                        <?php
                                        $total_students = 0;
                                        foreach ($instructor_formations as $formation) {
                                            $formation_students = get_posts(array(
                                                'post_type' => 'etudiant',
                                                'posts_per_page' => -1,
                                                'meta_key' => 'formation',
                                                'meta_value' => $formation->ID
                                            ));
                                            $total_students += count($formation_students);
                                        }
                                        ?>
                                        <div class="quick-info-item" style="text-align: center; padding: 15px; background: var(--background-light); border-radius: 8px;">
                                            <div class="quick-info-number" style="font-size: 24px; font-weight: bold; color: var(--warning-color);">
                                                <i class="fas fa-users" style="display: block; margin-bottom: 5px;"></i>
                                                <?php echo $total_students; ?>
                                            </div>
                                            <div style="font-size: 12px; color: var(--text-light);"><?php echo __tc('Étudiants formés', get_current_language()); ?></div>
                                        </div>
                                        
                                        <!-- Disponibilité -->
                                        <?php 
                                        $availability = get_post_meta(get_the_ID(), 'availability', true);
                                        $availability_colors = array(
                                            'disponible' => '#4caf50',
                                            'occupe' => '#ff9800',
                                            'conge' => '#f44336'
                                        );
                                        $availability_labels = array(
                                            'disponible' => __tc('Disponible', get_current_language()),
                                            'occupe' => __tc('Occupé', get_current_language()),
                                            'conge' => __tc('En congé', get_current_language())
                                        );
                                        $availability_icons = array(
                                            'disponible' => 'fas fa-check-circle',
                                            'occupe' => 'fas fa-clock',
                                            'conge' => 'fas fa-times-circle'
                                        );
                                        ?>
                                        <div class="quick-info-item" style="text-align: center; padding: 15px; background: var(--background-light); border-radius: 8px;">
                                            <div class="quick-info-number" style="font-size: 16px; font-weight: bold; color: <?php echo $availability_colors[$availability] ?? '#666'; ?>;">
                                                <i class="<?php echo $availability_icons[$availability] ?? 'fas fa-question-circle'; ?>" style="display: block; margin-bottom: 5px; font-size: 20px;"></i>
                                                <?php echo $availability_labels[$availability] ?? __tc('Non défini', get_current_language()); ?>
                                            </div>
                                            <div style="font-size: 12px; color: var(--text-light);"><?php echo __tc('Statut', get_current_language()); ?></div>
                                        </div>
                                    </div>
                                    
                                    <!-- Contact -->
                                    <div class="contact-info" style="display: flex; gap: 15px; margin-top: 20px;">
                                        <?php $email = get_post_meta(get_the_ID(), 'email', true); ?>
                                        <?php if ($email) : ?>
                                            <a href="mailto:<?php echo esc_attr($email); ?>" 
                                               style="background: var(--primary-color); color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                                                <i class="fas fa-envelope"></i> <?php echo __tc('Contacter', get_current_language()); ?>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php $linkedin = get_post_meta(get_the_ID(), 'linkedin', true); ?>
                                        <?php if ($linkedin) : ?>
                                            <a href="<?php echo esc_url($linkedin); ?>" target="_blank"
                                               style="background: #0077b5; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                                                <i class="fab fa-linkedin"></i> LinkedIn
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php $website = get_post_meta(get_the_ID(), 'website', true); ?>
                                        <?php if ($website) : ?>
                                            <a href="<?php echo esc_url($website); ?>" target="_blank"
                                               style="background: var(--success-color); color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                                                <i class="fas fa-globe"></i> <?php echo __tc('Site web', get_current_language()); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </header>

                        <!-- Biographie -->
                        <?php $bio = get_post_meta(get_the_ID(), 'bio', true); ?>
                        <?php if ($bio || get_the_content()) : ?>
                            <section class="formateur-bio section-padding" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                                    <i class="fas fa-user-circle fa-icon"></i><?php echo __tc('Biographie', get_current_language()); ?>
                                </h2>
                                <div style="line-height: 1.8; color: var(--text-dark);">
                                    <?php if ($bio) : ?>
                                        <?php echo wpautop($bio); ?>
                                    <?php endif; ?>
                                    <?php the_content(); ?>
                                </div>
                            </section>
                        <?php endif; ?>

                        <!-- Formation et certifications -->
                        <div class="education-certifications-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                            <!-- Formation -->
                            <?php $education = get_post_meta(get_the_ID(), 'education', true); ?>
                            <?php if ($education) : ?>
                                <div class="formateur-education section-padding" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <h3 style="color: var(--text-dark); margin-bottom: 15px; border-bottom: 2px solid var(--success-color); padding-bottom: 8px;">
                                        <i class="fas fa-university fa-icon"></i><?php echo __tc('Formation', get_current_language()); ?>
                                    </h3>
                                    <div style="line-height: 1.6; color: var(--text-dark);">
                                        <?php echo wpautop($education); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Certifications -->
                            <?php $certifications = get_post_meta(get_the_ID(), 'certifications', true); ?>
                            <?php if ($certifications) : ?>
                                <div class="formateur-certifications section-padding" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <h3 style="color: var(--text-dark); margin-bottom: 15px; border-bottom: 2px solid var(--warning-color); padding-bottom: 8px;">
                                        <i class="fas fa-certificate fa-icon"></i><?php echo __tc('Certifications', get_current_language()); ?>
                                    </h3>
                                    <div style="line-height: 1.6; color: var(--text-dark);">
                                        <?php echo wpautop($certifications); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Formations enseignées -->
                        <?php if (!empty($instructor_formations)) : ?>
                            <section class="formateur-formations section-padding" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                                    <i class="fas fa-chalkboard-teacher fa-icon"></i><?php echo __tc('Formations Enseignées', get_current_language()); ?>
                                </h2>
                                
                                <div class="formation-grid">
                                    <?php foreach ($instructor_formations as $formation) : ?>
                                        <div class="formation-card">
                                            <?php if (has_post_thumbnail($formation->ID)) : ?>
                                                <img src="<?php echo get_the_post_thumbnail_url($formation->ID, 'formation-thumbnail'); ?>" 
                                                     alt="<?php echo $formation->post_title; ?>" class="formation-image">
                                            <?php else : ?>
                                                <img src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=400" 
                                                     alt="<?php echo $formation->post_title; ?>" class="formation-image">
                                            <?php endif; ?>
                                            
                                            <div class="formation-content">
                                                <h3 class="formation-title">
                                                    <a href="<?php echo get_permalink($formation->ID); ?>" style="color: inherit; text-decoration: none;">
                                                        <?php echo $formation->post_title; ?>
                                                    </a>
                                                </h3>
                                                
                                                <div class="formation-meta">
                                                    <span><i class="fas fa-clock"></i> <?php echo get_post_meta($formation->ID, 'duration', true) ?: __tc('6 mois', get_current_language()); ?></span>
                                                    <span><i class="fas fa-euro-sign"></i> <?php echo get_post_meta($formation->ID, 'price', true) ?: __tc('Sur devis', get_current_language()); ?></span>
                                                </div>
                                                
                                                <p><?php echo wp_trim_words(get_post_field('post_excerpt', $formation->ID), 15); ?></p>
                                                
                                                <!-- Nombre d'étudiants -->
                                                <?php
                                                $formation_students = get_posts(array(
                                                    'post_type' => 'etudiant',
                                                    'posts_per_page' => -1,
                                                    'meta_key' => 'formation',
                                                    'meta_value' => $formation->ID
                                                ));
                                                ?>
                                                <div style="margin: 10px 0; font-size: 14px; color: var(--text-light);">
                                                    <i class="fas fa-users"></i> <?php echo count($formation_students); ?> <?php echo __tc('étudiants inscrits', get_current_language()); ?>
                                                </div>
                                                
                                                <div style="display: flex; gap: 10px; margin-top: 15px;">
                                                    <a href="<?php echo get_permalink($formation->ID); ?>" class="btn btn-secondary" style="flex: 1; text-align: center; font-size: 14px;">
                                                        <i class="fas fa-eye"></i> <?php echo __tc('Voir la formation', get_current_language()); ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>

                        <!-- Témoignages d'étudiants -->
                        <section class="formateur-testimonials section-padding" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <h2 style="color: var(--text-dark); margin-bottom: 20px; border-bottom: 2px solid var(--success-color); padding-bottom: 10px;">
                                <i class="fas fa-quote-left fa-icon"></i><?php echo __tc('Témoignages d\'Étudiants', get_current_language()); ?>
                            </h2>
                            
                            <div style="display: grid; gap: 20px;">
                                <div class="testimonial" style="background: var(--background-light); padding: 20px; border-radius: 8px; border-left: 4px solid var(--primary-color);">
                                    <p style="margin: 0 0 15px 0; font-style: italic; color: var(--text-dark);">
                                        <i class="fas fa-quote-left" style="margin-right: 10px; color: var(--primary-color);"></i>
                                        "<?php echo __tc('Un formateur exceptionnel qui sait transmettre sa passion et ses connaissances avec clarté.', get_current_language()); ?>"
                                    </p>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=50" 
                                             alt="Témoignage" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <div>
                                            <strong style="color: var(--text-dark);"><?php echo __tc('Sophie Martin', get_current_language()); ?></strong><br>
                                            <small style="color: var(--text-light);"><i class="fas fa-graduation-cap"></i> <?php echo __tc('Diplômée 2023', get_current_language()); ?></small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="testimonial" style="background: var(--background-light); padding: 20px; border-radius: 8px; border-left: 4px solid var(--success-color);">
                                    <p style="margin: 0 0 15px 0; font-style: italic; color: var(--text-dark);">
                                        <i class="fas fa-quote-left" style="margin-right: 10px; color: var(--success-color);"></i>
                                        "<?php echo __tc('Grâce à ses conseils et son accompagnement, j\'ai pu développer mes compétences rapidement.', get_current_language()); ?>"
                                    </p>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <img src="https://images.pexels.com/photos/2379005/pexels-photo-2379005.jpeg?auto=compress&cs=tinysrgb&w=50" 
                                             alt="Témoignage" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <div>
                                            <strong style="color: var(--text-dark);"><?php echo __tc('Pierre Dubois', get_current_language()); ?></strong><br>
                                            <small style="color: var(--text-light);"><i class="fas fa-user-graduate"></i> <?php echo __tc('Étudiant actuel', get_current_language()); ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-4 col-responsive">
                        <!-- Sidebar -->
                        <div class="formateur-sidebar" style="position: sticky; top: 100px;">
                            <!-- Informations de contact -->
                            <div class="sidebar-widget" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <h3 style="margin-top: 0; color: var(--text-dark);">
                                    <i class="fas fa-info-circle fa-icon"></i><?php echo __tc('Informations', get_current_language()); ?>
                                </h3>
                                
                                <?php $phone = get_post_meta(get_the_ID(), 'phone', true); ?>
                                <?php if ($phone) : ?>
                                    <div style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                                        <span style="color: var(--primary-color); font-size: 18px;"><i class="fas fa-phone"></i></span>
                                        <div>
                                            <strong><?php echo __tc('Téléphone', get_current_language()); ?></strong><br>
                                            <a href="tel:<?php echo esc_attr($phone); ?>" style="color: var(--primary-color); text-decoration: none;">
                                                <?php echo $phone; ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php $email = get_post_meta(get_the_ID(), 'email', true); ?>
                                <?php if ($email) : ?>
                                    <div style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                                        <span style="color: var(--primary-color); font-size: 18px;"><i class="fas fa-envelope"></i></span>
                                        <div>
                                            <strong><?php echo __tc('Email', get_current_language()); ?></strong><br>
                                            <a href="mailto:<?php echo esc_attr($email); ?>" style="color: var(--primary-color); text-decoration: none;">
                                                <?php echo $email; ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php $languages = get_post_meta(get_the_ID(), 'languages', true); ?>
                                <?php if ($languages) : ?>
                                    <div style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                                        <span style="color: var(--primary-color); font-size: 18px;"><i class="fas fa-language"></i></span>
                                        <div>
                                            <strong><?php echo __tc('Langues', get_current_language()); ?></strong><br>
                                            <span style="color: var(--text-light);"><?php echo $languages; ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php $hourly_rate = get_post_meta(get_the_ID(), 'hourly_rate', true); ?>
                                <?php if ($hourly_rate) : ?>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span style="color: var(--primary-color); font-size: 18px;"><i class="fas fa-euro-sign"></i></span>
                                        <div>
                                            <strong><?php echo __tc('Tarif horaire', get_current_language()); ?></strong><br>
                                            <span style="color: var(--success-color); font-weight: bold;"><?php echo $hourly_rate; ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Spécialités -->
                            <?php 
                            $specialties = get_the_terms(get_the_ID(), 'formateur_specialty');
                            if ($specialties && !is_wp_error($specialties)) : ?>
                                <div class="sidebar-widget" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                    <h3 style="margin-top: 0; color: var(--text-dark);">
                                        <i class="fas fa-tags fa-icon"></i><?php echo __tc('Spécialités', get_current_language()); ?>
                                    </h3>
                                    
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                        <?php foreach ($specialties as $specialty) : ?>
                                            <span style="background: var(--primary-color); color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                                                <i class="fas fa-tag" style="margin-right: 5px;"></i><?php echo $specialty->name; ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Planning -->
                            <div class="sidebar-widget" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <h3 style="margin-top: 0; color: var(--text-dark);">
                                    <i class="fas fa-calendar-alt fa-icon"></i><?php echo __tc('Planning', get_current_language()); ?>
                                </h3>
                                
                                <div style="font-size: 14px; color: var(--text-light); margin-bottom: 15px;">
                                    <i class="fas fa-clock"></i> <?php echo __tc('Prochains cours:', get_current_language()); ?>
                                </div>
                                
                                <?php
                                // Récupérer les emplois du temps du formateur
                                $schedules = get_option('training_center_schedules', array());
                                $instructor_id = get_the_ID();
                                $limit_schedules = 5; // Limite des créneaux à afficher
                                
                                // Filtrer les créneaux pour ce formateur et les dates futures
                                $instructor_schedules = array_filter($schedules, function($schedule) use ($instructor_id) {
                                    return $schedule['instructor_id'] == $instructor_id && 
                                           strtotime($schedule['date'] . ' ' . $schedule['start_time']) >= time();
                                });
                                
                                // Trier par date et heure
                                usort($instructor_schedules, function($a, $b) {
                                    $datetime_a = strtotime($a['date'] . ' ' . $a['start_time']);
                                    $datetime_b = strtotime($b['date'] . ' ' . $b['start_time']);
                                    return $datetime_a - $datetime_b;
                                });
                                
                                // Limiter le nombre de créneaux affichés
                                $instructor_schedules = array_slice($instructor_schedules, 0, $limit_schedules);
                                
                                if (!empty($instructor_schedules)) :
                                    foreach ($instructor_schedules as $schedule) :
                                        $formation = get_post($schedule['formation_id']);
                                        $schedule_date = new DateTime($schedule['date']);
                                        $today = new DateTime();
                                        $tomorrow = new DateTime('+1 day');
                                        
                                        // Déterminer l'affichage de la date
                                        if ($schedule_date->format('Y-m-d') === $today->format('Y-m-d')) {
                                            $date_display = __tc('Aujourd\'hui', get_current_language());
                                        } elseif ($schedule_date->format('Y-m-d') === $tomorrow->format('Y-m-d')) {
                                            $date_display = __tc('Demain', get_current_language());
                                        } else {
                                            $date_display = $schedule_date->format('d/m/Y');
                                        }
                                        
                                        // Icônes selon le type de cours
                                        $type_icons = array(
                                            'cours' => 'fas fa-chalkboard-teacher',
                                            'tp' => 'fas fa-laptop-code',
                                            'examen' => 'fas fa-clipboard-check',
                                            'conference' => 'fas fa-bullhorn'
                                        );
                                        
                                        $type_labels = array(
                                            'cours' => __tc('Cours', get_current_language()),
                                            'tp' => __tc('TP', get_current_language()),
                                            'examen' => __tc('Examen', get_current_language()),
                                            'conference' => __tc('Conférence', get_current_language())
                                        );
                                ?>
                                        <div class="schedule-item type-<?php echo $schedule['type']; ?>">
                                            <div class="schedule-date">
                                                <i class="fas fa-calendar"></i> <?php echo $date_display; ?>
                                            </div>
                                            <div class="schedule-title">
                                                <i class="<?php echo $type_icons[$schedule['type']] ?? 'fas fa-book'; ?>" style="margin-right: 8px; color: var(--primary-color);"></i>
                                                <?php echo $formation ? $formation->post_title : __tc('Formation supprimée', get_current_language()); ?>
                                            </div>
                                            <div class="schedule-time">
                                                <i class="fas fa-clock"></i> 
                                                <?php echo $schedule['start_time'] . ' - ' . $schedule['end_time']; ?>
                                                <?php if ($schedule['room']) : ?>
                                                    • <i class="fas fa-map-marker-alt"></i> <?php echo $schedule['room']; ?>
                                                <?php endif; ?>
                                            </div>
                                            <span class="schedule-type type-<?php echo $schedule['type']; ?>">
                                                <?php echo $type_labels[$schedule['type']] ?? ucfirst($schedule['type']); ?>
                                            </span>
                                            <?php if ($schedule['notes']) : ?>
                                                <div style="margin-top: 8px; font-size: 11px; color: var(--text-light); font-style: italic;">
                                                    <i class="fas fa-sticky-note"></i> <?php echo wp_trim_words($schedule['notes'], 8); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                <?php 
                                    endforeach;
                                else : 
                                ?>
                                    <div style="text-align: center; padding: 20px; color: var(--text-light);">
                                        <i class="fas fa-calendar-times" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                        <p style="margin: 0; font-size: 14px;">
                                            <?php echo __tc('Aucun cours programmé prochainement', get_current_language()); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (count($instructor_schedules) >= $limit_schedules) : ?>
                                    <div style="text-align: center; margin-top: 15px;">
                                        <a href="<?php echo admin_url('admin.php?page=training-center-schedule&instructor=' . get_the_ID()); ?>" 
                                           style="color: var(--primary-color); text-decoration: none; font-size: 12px;">
                                            <i class="fas fa-calendar-alt"></i> <?php echo __tc('Voir tout le planning', get_current_language()); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Contact rapide -->
                            <div class="sidebar-widget" style="background: var(--primary-color); color: white; padding: 25px; border-radius: 12px;">
                                <h3 style="margin-top: 0; color: white;">
                                    <i class="fas fa-paper-plane fa-icon" style="color: white;"></i><?php echo __tc('Contacter ce Formateur', get_current_language()); ?>
                                </h3>
                                <p style="margin-bottom: 20px;"><?php echo __tc('Vous souhaitez en savoir plus sur ses formations ?', get_current_language()); ?></p>
                                
                                <?php if ($email) : ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>" 
                                       style="background: white; color: var(--primary-color); padding: 12px 20px; border-radius: 6px; text-decoration: none; display: block; text-align: center; font-weight: 500; margin-bottom: 10px;">
                                        <i class="fas fa-envelope"></i> <?php echo __tc('Envoyer un Email', get_current_language()); ?>
                                    </a>
                                <?php endif; ?>
                                
                                <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" 
                                   style="background: rgba(255,255,255,0.2); color: white; padding: 12px 20px; border-radius: 6px; text-decoration: none; display: block; text-align: center; font-weight: 500;">
                                    <i class="fas fa-form"></i> <?php echo __tc('Formulaire de Contact', get_current_language()); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>