<?php
/**
 * Template pour afficher un événement individuel
 */

get_header(); ?>

<style>
/* Styles pour la responsivité mobile */
.event-responsive {
    padding: 0 15px;
}

@media (max-width: 768px) {
    .event-header-flex {
        flex-direction: column !important;
        text-align: center !important;
        gap: 20px !important;
    }
    
    .event-featured-image img {
        height: 250px !important;
    }
    
    .event-meta-main {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 15px !important;
    }
    
    .event-speaker-flex {
        flex-direction: column !important;
        text-align: center !important;
        gap: 20px !important;
    }
    
    .event-speaker-flex img {
        width: 100px !important;
        height: 100px !important;
        margin: 0 auto !important;
    }
    
    .event-main-content {
        margin-bottom: 30px !important;
    }
    
    .event-sidebar {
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
    
    .registration-card .price {
        font-size: 24px !important;
    }
    
    .social-share-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
    }
    
    .event-badges {
        position: static !important;
        display: flex !important;
        justify-content: center !important;
        gap: 10px !important;
        margin-bottom: 15px !important;
    }
    
    .event-badges > div {
        position: static !important;
    }
}

@media (max-width: 480px) {
    .event-header {
        padding: 20px !important;
    }
    
    .event-title {
        font-size: 28px !important;
    }
    
    .event-meta-main {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }
    
    .meta-item {
        padding: 15px !important;
    }
    
    .section-padding {
        padding: 20px !important;
    }
    
    .registration-card {
        padding: 20px !important;
    }
    
    .social-share-grid {
        grid-template-columns: 1fr !important;
        gap: 8px !important;
    }
}

/* Styles pour les icônes Font Awesome */
.fa-icon {
    margin-right: 8px;
    color: var(--primary-color);
}

/* Styles pour les badges */
.event-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: bold;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.event-badge.today {
    background: #f44336;
    color: white;
}

.event-badge.past {
    background: #666;
    color: white;
}

.event-badge.upcoming {
    background: #4caf50;
    color: white;
}

.event-type-badge {
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: bold;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Styles pour les cartes */
.event-card {
    background: var(--white);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.event-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.event-card h2 {
    color: var(--text-dark);
    margin-bottom: 20px;
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Styles pour les méta-informations */
.meta-item {
    text-align: center;
    padding: 20px;
    background: var(--white);
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    transition: all 0.3s ease;
}

.meta-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.meta-icon {
    font-size: 24px;
    color: var(--primary-color);
    margin-bottom: 8px;
    display: block;
}

.meta-value {
    font-weight: bold;
    color: var(--text-dark);
    margin-bottom: 5px;
    font-size: 16px;
}

.meta-label {
    font-size: 12px;
    color: var(--text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Styles pour les boutons */
.btn {
    padding: 12px 24px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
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

/* Styles pour le partage social */
.social-share-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.social-btn {
    padding: 10px;
    border-radius: 6px;
    text-decoration: none;
    text-align: center;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.social-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.social-btn.facebook {
    background: #3b5998;
    color: white;
}

.social-btn.twitter {
    background: #1da1f2;
    color: white;
}

.social-btn.linkedin {
    background: #0077b5;
    color: white;
}

.social-btn.whatsapp {
    background: #25d366;
    color: white;
}

/* Styles pour les événements liés */
.related-event-item {
    padding: 15px 0;
    border-bottom: 1px solid #eee;
    transition: all 0.3s ease;
}

.related-event-item:hover {
    background: var(--background-light);
    margin: 0 -15px;
    padding: 15px;
    border-radius: 8px;
}

.related-event-item:last-child {
    border-bottom: none;
}

.related-event-title {
    margin: 0 0 8px 0;
    font-size: 14px;
    font-weight: 500;
}

.related-event-title a {
    color: var(--text-dark);
    text-decoration: none;
    transition: color 0.3s ease;
}

.related-event-title a:hover {
    color: var(--primary-color);
}

.related-event-meta {
    font-size: 12px;
    color: var(--text-light);
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Styles pour la localisation */
.location-info {
    background: var(--background-light);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid var(--primary-color);
}

.location-title {
    margin: 0 0 10px 0;
    color: var(--text-dark);
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.location-address {
    margin: 0;
    color: var(--text-light);
    line-height: 1.6;
}

/* Styles pour la carte placeholder */
.map-placeholder {
    background: #f0f0f0;
    height: 200px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    border: 2px dashed #ddd;
    transition: all 0.3s ease;
}

.map-placeholder:hover {
    background: #e8e8e8;
    border-color: var(--primary-color);
}

.map-placeholder-content {
    text-align: center;
}

.map-placeholder-icon {
    font-size: 32px;
    margin-bottom: 10px;
    color: var(--primary-color);
}

/* Styles pour les sections d'information */
.info-section {
    background: var(--background-light);
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid var(--primary-color);
    line-height: 1.8;
    color: var(--text-dark);
}

/* Animation pour les badges */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.event-badge.today {
    animation: pulse 2s infinite;
}
</style>

<main class="site-main">
    <div class="container event-responsive">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $event_date = get_post_meta(get_the_ID(), 'event_date', true);
            $event_time = get_post_meta(get_the_ID(), 'event_time', true);
            $event_end_time = get_post_meta(get_the_ID(), 'event_end_time', true);
            $event_location = get_post_meta(get_the_ID(), 'event_location', true);
            $event_address = get_post_meta(get_the_ID(), 'event_address', true);
            $event_capacity = get_post_meta(get_the_ID(), 'event_capacity', true);
            $event_price = get_post_meta(get_the_ID(), 'event_price', true);
            $event_type = get_post_meta(get_the_ID(), 'event_type', true);
            $event_speaker = get_post_meta(get_the_ID(), 'event_speaker', true);
            $registration_required = get_post_meta(get_the_ID(), 'event_registration_required', true);
            $registration_deadline = get_post_meta(get_the_ID(), 'event_registration_deadline', true);
            $target_audience = get_post_meta(get_the_ID(), 'event_target_audience', true);
            $materials = get_post_meta(get_the_ID(), 'event_materials', true);
            
            $is_past = $event_date && strtotime($event_date) < time();
            $is_today = $event_date && date('Y-m-d', strtotime($event_date)) === date('Y-m-d');
            
            $type_colors = array(
                'conference' => '#1e88e5',
                'atelier' => '#4caf50',
                'seminaire' => '#ff9800',
                'webinaire' => '#9c27b0',
                'formation' => '#f44336'
            );
            
            $type_icons = array(
                'conference' => 'fas fa-microphone',
                'atelier' => 'fas fa-tools',
                'seminaire' => 'fas fa-users',
                'webinaire' => 'fas fa-video',
                'formation' => 'fas fa-graduation-cap'
            );
            ?>
            
            <article id="evenement-<?php the_ID(); ?>" <?php post_class('evenement-single'); ?>>
                <div class="row row-responsive">
                    <div class="col-8 col-responsive event-main-content">
                        <!-- En-tête de l'événement -->
                        <header class="event-header" style="margin-bottom: 40px;">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="event-featured-image" style="margin-bottom: 30px; position: relative;">
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                         alt="<?php the_title(); ?>" 
                                         style="width: 100%; height: 400px; object-fit: cover; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                                    
                                    <!-- Badges pour mobile et desktop -->
                                    <div class="event-badges" style="position: absolute; top: 20px; right: 20px; display: flex; flex-direction: column; gap: 10px;">
                                        <!-- Badge de statut -->
                                        <?php if ($is_today) : ?>
                                            <span class="event-badge today">
                                                <i class="fas fa-clock"></i>
                                                <?php echo __tc('AUJOURD\'HUI', get_current_language()); ?>
                                            </span>
                                        <?php elseif ($is_past) : ?>
                                            <span class="event-badge past">
                                                <i class="fas fa-check-circle"></i>
                                                <?php echo __tc('TERMINÉ', get_current_language()); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="event-badge upcoming">
                                                <i class="fas fa-calendar-plus"></i>
                                                <?php echo __tc('À VENIR', get_current_language()); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Type d'événement -->
                                    <?php if ($event_type) : ?>
                                        <div style="position: absolute; top: 20px; left: 20px;">
                                            <span class="event-type-badge" style="background: <?php echo $type_colors[$event_type] ?? '#666'; ?>; color: white;">
                                                <i class="<?php echo $type_icons[$event_type] ?? 'fas fa-calendar'; ?>"></i>
                                                <?php echo strtoupper($event_type); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <h1 class="event-title" style="font-size: 42px; color: var(--text-dark); margin-bottom: 20px; line-height: 1.2;">
                                <?php the_title(); ?>
                            </h1>

                            <!-- Informations principales -->
                            <div class="event-meta-main" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                                <div class="meta-item">
                                    <i class="fas fa-calendar-alt meta-icon"></i>
                                    <div class="meta-value">
                                        <?php 
                                        if ($event_date) {
                                            echo date('d/m/Y', strtotime($event_date));
                                        } else {
                                            echo __tc('Date à définir', get_current_language());
                                        }
                                        ?>
                                    </div>
                                    <div class="meta-label"><?php echo __tc('Date', get_current_language()); ?></div>
                                </div>
                                
                                <div class="meta-item">
                                    <i class="fas fa-clock meta-icon"></i>
                                    <div class="meta-value">
                                        <?php 
                                        if ($event_time) {
                                            echo $event_time;
                                            if ($event_end_time) echo ' - ' . $event_end_time;
                                        } else {
                                            echo __tc('Heure à définir', get_current_language());
                                        }
                                        ?>
                                    </div>
                                    <div class="meta-label"><?php echo __tc('Horaire', get_current_language()); ?></div>
                                </div>
                                
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt meta-icon"></i>
                                    <div class="meta-value">
                                        <?php echo $event_location ?: __tc('Lieu à définir', get_current_language()); ?>
                                    </div>
                                    <div class="meta-label"><?php echo __tc('Lieu', get_current_language()); ?></div>
                                </div>
                                
                                <?php if ($event_capacity) : ?>
                                    <div class="meta-item">
                                        <i class="fas fa-users meta-icon"></i>
                                        <div class="meta-value">
                                            <?php echo $event_capacity; ?> <?php echo __tc('places', get_current_language()); ?>
                                        </div>
                                        <div class="meta-label"><?php echo __tc('Capacité', get_current_language()); ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($event_price) : ?>
                                    <div class="meta-item">
                                        <i class="fas fa-euro-sign meta-icon"></i>
                                        <div class="meta-value" style="color: var(--success-color); font-size: 18px;">
                                            <?php echo $event_price; ?>
                                        </div>
                                        <div class="meta-label"><?php echo __tc('Prix', get_current_language()); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </header>

                        <!-- Contenu de l'événement -->
                        <?php if (get_the_content()) : ?>
                            <div class="event-card">
                                <h2>
                                    <i class="fas fa-info-circle fa-icon"></i>
                                    <?php echo __tc('Description', get_current_language()); ?>
                                </h2>
                                <div class="content-text" style="line-height: 1.8; color: var(--text-dark);">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Intervenant -->
                        <?php if ($event_speaker && get_post($event_speaker)) : 
                            $speaker = get_post($event_speaker);
                            $speaker_photo = get_the_post_thumbnail_url($event_speaker, 'thumbnail');
                            $speaker_specialty = get_post_meta($event_speaker, 'specialty', true);
                            $speaker_bio = get_post_meta($event_speaker, 'bio', true);
                        ?>
                            <div class="event-card">
                                <h2>
                                    <i class="fas fa-user-tie fa-icon"></i>
                                    <?php echo __tc('Intervenant', get_current_language()); ?>
                                </h2>
                                
                                <div class="event-speaker-flex" style="display: flex; gap: 25px; align-items: flex-start;">
                                    <?php if ($speaker_photo) : ?>
                                        <img src="<?php echo $speaker_photo; ?>" 
                                             alt="<?php echo $speaker->post_title; ?>" 
                                             style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color);">
                                    <?php endif; ?>
                                    <div style="flex: 1;">
                                        <h3 style="margin: 0 0 8px 0; color: var(--text-dark); font-size: 24px;">
                                            <a href="<?php echo get_permalink($event_speaker); ?>" style="color: inherit; text-decoration: none;">
                                                <?php echo $speaker->post_title; ?>
                                            </a>
                                        </h3>
                                        <?php if ($speaker_specialty) : ?>
                                            <div style="color: var(--primary-color); font-weight: 500; margin-bottom: 15px; font-size: 16px;">
                                                <i class="fas fa-star fa-icon"></i><?php echo $speaker_specialty; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($speaker_bio) : ?>
                                            <p style="color: var(--text-dark); line-height: 1.6; margin: 0 0 15px 0;">
                                                <?php echo wp_trim_words($speaker_bio, 30); ?>
                                            </p>
                                        <?php endif; ?>
                                        <a href="<?php echo get_permalink($event_speaker); ?>" class="btn btn-secondary">
                                            <i class="fas fa-user"></i>
                                            <?php echo __tc('Voir le profil complet', get_current_language()); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Public cible -->
                        <?php if ($target_audience) : ?>
                            <div class="event-card">
                                <h2>
                                    <i class="fas fa-bullseye fa-icon"></i>
                                    <?php echo __tc('Public Cible', get_current_language()); ?>
                                </h2>
                                <div class="info-section">
                                    <?php echo wpautop($target_audience); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Matériel fourni -->
                        <?php if ($materials) : ?>
                            <div class="event-card">
                                <h2>
                                    <i class="fas fa-box fa-icon"></i>
                                    <?php echo __tc('Matériel Fourni', get_current_language()); ?>
                                </h2>
                                <div class="info-section">
                                    <?php echo wpautop($materials); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Adresse complète -->
                        <?php if ($event_address) : ?>
                            <div class="event-card">
                                <h2>
                                    <i class="fas fa-map-marked-alt fa-icon"></i>
                                    <?php echo __tc('Localisation', get_current_language()); ?>
                                </h2>
                                <div class="location-info">
                                    <h4 class="location-title">
                                        <i class="fas fa-building"></i>
                                        <?php echo $event_location; ?>
                                    </h4>
                                    <p class="location-address">
                                        <?php echo wpautop($event_address); ?>
                                    </p>
                                </div>
                                
                                <!-- Carte placeholder -->
                                <div class="map-placeholder">
                                    <div class="map-placeholder-content">
                                        <i class="fas fa-map map-placeholder-icon"></i>
                                        <div><?php echo __tc('Carte interactive (à intégrer)', get_current_language()); ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-4 col-responsive">
                        <!-- Sidebar -->
                        <div class="event-sidebar" style="position: sticky; top: 100px;">
                            <!-- Inscription -->
                            <div class="registration-card sidebar-widget" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <?php if ($is_past) : ?>
                                    <div style="text-align: center; padding: 20px; background: #f5f5f5; border-radius: 8px;">
                                        <i class="fas fa-check-circle" style="font-size: 32px; color: #666; margin-bottom: 10px;"></i>
                                        <h3 style="margin: 0 0 10px 0; color: #666;"><?php echo __tc('Événement Terminé', get_current_language()); ?></h3>
                                        <p style="margin: 0; color: #999; font-size: 14px;">
                                            <?php echo __tc('Cet événement a eu lieu le', get_current_language()); ?> 
                                            <?php echo date('d/m/Y', strtotime($event_date)); ?>
                                        </p>
                                    </div>
                                <?php else : ?>
                                    <?php if ($event_price) : ?>
                                        <div class="price" style="text-align: center; margin-bottom: 20px;">
                                            <span style="font-size: 32px; font-weight: bold; color: var(--success-color);">
                                                <i class="fas fa-euro-sign" style="font-size: 24px; margin-right: 5px;"></i>
                                                <?php echo $event_price; ?>
                                            </span>
                                        </div>
                                    <?php else : ?>
                                        <div class="price" style="text-align: center; margin-bottom: 20px;">
                                            <span style="font-size: 24px; font-weight: bold; color: var(--success-color);">
                                                <i class="fas fa-gift" style="margin-right: 8px;"></i>
                                                <?php echo __tc('GRATUIT', get_current_language()); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="event-info" style="margin-bottom: 25px;">
                                        <?php if ($event_capacity) : ?>
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; align-items: center;">
                                                <span><i class="fas fa-users fa-icon"></i><?php echo __tc('Places disponibles', get_current_language()); ?>:</span>
                                                <strong style="color: var(--success-color);"><?php echo $event_capacity; ?></strong>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($registration_deadline) : ?>
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; align-items: center;">
                                                <span><i class="fas fa-calendar-times fa-icon"></i><?php echo __tc('Inscription avant le', get_current_language()); ?>:</span>
                                                <strong><?php echo date('d/m/Y', strtotime($registration_deadline)); ?></strong>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($event_type) : ?>
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; align-items: center;">
                                                <span><i class="<?php echo $type_icons[$event_type] ?? 'fas fa-calendar'; ?> fa-icon"></i><?php echo __tc('Type', get_current_language()); ?>:</span>
                                                <strong><?php echo ucfirst($event_type); ?></strong>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($registration_required) : ?>
                                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('inscription'))); ?>?event=<?php echo get_the_ID(); ?>" 
                                           class="btn btn-primary" style="width: 100%; text-align: center; margin-bottom: 15px; font-size: 16px; padding: 15px;">
                                            <i class="fas fa-user-plus"></i>
                                            <?php echo __tc('S\'inscrire Maintenant', get_current_language()); ?>
                                        </a>
                                    <?php else : ?>
                                        <div style="background: var(--success-color); color: white; padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 15px;">
                                            <i class="fas fa-door-open" style="margin-right: 8px;"></i>
                                            <strong><?php echo __tc('Accès Libre', get_current_language()); ?></strong><br>
                                            <small><?php echo __tc('Aucune inscription requise', get_current_language()); ?></small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div style="text-align: center;">
                                        <small style="color: var(--text-light);">
                                            <i class="fas fa-question-circle"></i>
                                            <?php echo __tc('Questions ? Contactez-nous', get_current_language()); ?><br>
                                            <a href="mailto:events@centreformation.fr" style="color: var(--primary-color);">events@centreformation.fr</a>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Partage -->
                            <div class="social-share sidebar-widget" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                                <h3 style="margin-top: 0; color: var(--text-dark);">
                                    <i class="fas fa-share-alt fa-icon"></i>
                                    <?php echo __tc('Partager cet événement', get_current_language()); ?>
                                </h3>
                                <div class="social-share-grid">
                                    <a href="#" onclick="shareOnSocial('facebook')" class="social-btn facebook">
                                        <i class="fab fa-facebook-f"></i>
                                        Facebook
                                    </a>
                                    <a href="#" onclick="shareOnSocial('twitter')" class="social-btn twitter">
                                        <i class="fab fa-twitter"></i>
                                        Twitter
                                    </a>
                                    <a href="#" onclick="shareOnSocial('linkedin')" class="social-btn linkedin">
                                        <i class="fab fa-linkedin-in"></i>
                                        LinkedIn
                                    </a>
                                    <a href="#" onclick="shareOnSocial('whatsapp')" class="social-btn whatsapp">
                                        <i class="fab fa-whatsapp"></i>
                                        WhatsApp
                                    </a>
                                </div>
                            </div>

                            <!-- Autres événements -->
                            <div class="related-events sidebar-widget" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <h3 style="margin-top: 0; color: var(--text-dark);">
                                    <i class="fas fa-calendar-week fa-icon"></i>
                                    <?php echo __tc('Autres Événements', get_current_language()); ?>
                                </h3>
                                
                                <?php
                                $related_events = new WP_Query(array(
                                    'post_type' => 'evenement',
                                    'posts_per_page' => 3,
                                    'post__not_in' => array(get_the_ID()),
                                    'meta_key' => 'event_date',
                                    'orderby' => 'meta_value',
                                    'order' => 'ASC',
                                    'meta_query' => array(
                                        array(
                                            'key' => 'event_date',
                                            'value' => date('Y-m-d'),
                                            'compare' => '>='
                                        )
                                    )
                                ));

                                if ($related_events->have_posts()) :
                                    while ($related_events->have_posts()) : $related_events->the_post();
                                        $rel_event_date = get_post_meta(get_the_ID(), 'event_date', true);
                                        $rel_event_location = get_post_meta(get_the_ID(), 'event_location', true);
                                        $rel_event_type = get_post_meta(get_the_ID(), 'event_type', true);
                                        ?>
                                        <div class="related-event-item">
                                            <h4 class="related-event-title">
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php the_title(); ?>
                                                </a>
                                            </h4>
                                            <div class="related-event-meta">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo $rel_event_date ? date('d/m/Y', strtotime($rel_event_date)) : __tc('Date à définir', get_current_language()); ?>
                                            </div>
                                            <div class="related-event-meta">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?php echo $rel_event_location ?: __tc('Lieu à définir', get_current_language()); ?>
                                            </div>
                                            <?php if ($rel_event_type) : ?>
                                                <div class="related-event-meta">
                                                    <i class="<?php echo $type_icons[$rel_event_type] ?? 'fas fa-calendar'; ?>"></i>
                                                    <?php echo ucfirst($rel_event_type); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endwhile;
                                    wp_reset_postdata();
                                else : ?>
                                    <p style="color: var(--text-light); text-align: center; padding: 20px;">
                                        <i class="fas fa-calendar-times" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                        <?php echo __tc('Aucun autre événement programmé.', get_current_language()); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div style="text-align: center; margin-top: 20px;">
                                    <a href="<?php echo get_post_type_archive_link('evenement'); ?>" class="btn btn-secondary">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo __tc('Voir tous les événements', get_current_language()); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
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
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${title} ${url}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
}
</script>

<?php get_footer(); ?>