<?php
/**
 * Dashboard pour Formateur
 */

$instructor_id = $current_user->ID;

// Récupérer le profil formateur associé
$instructor_post = get_posts(array(
    'post_type' => 'formateur',
    'meta_key' => 'email',
    'meta_value' => $current_user->user_email,
    'posts_per_page' => 1
));

$instructor_post_id = $instructor_post ? $instructor_post[0]->ID : null;

// Formations enseignées
$my_formations = array();
if ($instructor_post_id) {
    $my_formations = get_posts(array(
        'post_type' => 'formation',
        'posts_per_page' => -1,
        'meta_key' => 'instructor',
        'meta_value' => $instructor_post_id
    ));
}

// Étudiants total
$total_students = 0;
foreach ($my_formations as $formation) {
    $formation_students = get_posts(array(
        'post_type' => 'etudiant',
        'posts_per_page' => -1,
        'meta_key' => 'formation',
        'meta_value' => $formation->ID
    ));
    $total_students += count($formation_students);
}

// Événements où je suis intervenant
$my_events = array();
if ($instructor_post_id) {
    $my_events = get_posts(array(
        'post_type' => 'evenement',
        'posts_per_page' => -1,
        'meta_key' => 'event_speaker',
        'meta_value' => $instructor_post_id
    ));
}

// Prochains cours (emploi du temps)
$schedules = get_option('training_center_schedules', array());
$my_schedules = array_filter($schedules, function($schedule) use ($instructor_post_id) {
    return $schedule['instructor_id'] == $instructor_post_id && strtotime($schedule['date']) >= time();
});

// Trier par date
usort($my_schedules, function($a, $b) {
    return strtotime($a['date'] . ' ' . $a['start_time']) - strtotime($b['date'] . ' ' . $b['start_time']);
});
?>

<!-- Statistiques formateur -->
<div class="instructor-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
            <?php echo count($my_formations); ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px;">
            <i class="fas fa-book" style="margin-right: 5px;"></i>
            <?php echo __tc('Formations Enseignées', get_current_language()); ?>
        </div>
    </div>

    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
            <?php echo $total_students; ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px;">
            <i class="fas fa-user-graduate" style="margin-right: 5px;"></i>
            <?php echo __tc('Étudiants Formés', get_current_language()); ?>
        </div>
    </div>

    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
            <?php echo count($my_events); ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px;">
            <i class="fas fa-star" style="margin-right: 5px;"></i>
            <?php echo __tc('Événements', get_current_language()); ?>
        </div>
    </div>

    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
            <?php echo count($my_schedules); ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px;">
            <i class="fas fa-calendar-alt" style="margin-right: 5px;"></i>
            <?php echo __tc('Prochains Cours', get_current_language()); ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-8">
        <!-- Mes formations -->
        <div class="my-formations" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                <i class="fas fa-book" style="margin-right: 8px;"></i><?php echo __tc('Mes Formations', get_current_language()); ?>
            </h3>
            
            <?php if (!empty($my_formations)) : ?>
                <div style="display: grid; gap: 20px;">
                    <?php foreach ($my_formations as $formation) : 
                        $formation_students = get_posts(array(
                            'post_type' => 'etudiant',
                            'posts_per_page' => -1,
                            'meta_key' => 'formation',
                            'meta_value' => $formation->ID
                        ));
                        
                        $active_students = array_filter($formation_students, function($student) {
                            $status = get_post_meta($student->ID, 'status', true);
                            return in_array($status, ['active', 'approved']);
                        });
                        
                        $completed_students = array_filter($formation_students, function($student) {
                            return get_post_meta($student->ID, 'status', true) === 'completed';
                        });
                    ?>
                        <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                <div>
                                    <h4 style="margin: 0 0 8px 0; color: var(--text-dark);">
                                        <a href="<?php echo get_permalink($formation->ID); ?>" style="color: inherit; text-decoration: none;">
                                            <?php echo $formation->post_title; ?>
                                        </a>
                                    </h4>
                                    <div style="font-size: 14px; color: var(--text-light);">
                                        <i class="fas fa-clock" style="margin-right: 5px;"></i>
                                        <?php echo get_post_meta($formation->ID, 'duration', true) ?: __tc('6 mois', get_current_language()); ?> • 
                                        <i class="fas fa-layer-group" style="margin-right: 5px;"></i>
                                        <?php echo get_post_meta($formation->ID, 'level', true) ?: __tc('Tous niveaux', get_current_language()); ?>
                                    </div>
                                </div>
                                <a href="<?php echo admin_url('post.php?post=' . $formation->ID . '&action=edit'); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
                                    <i class="fas fa-edit" style="margin-right: 5px;"></i>
                                    <?php echo __tc('Modifier', get_current_language()); ?>
                                </a>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 15px; margin-bottom: 15px;">
                                <div style="text-align: center; padding: 10px; background: var(--background-light); border-radius: 6px;">
                                    <div style="font-size: 18px; font-weight: bold; color: var(--primary-color);"><?php echo count($formation_students); ?></div>
                                    <div style="font-size: 11px; color: var(--text-light);"><?php echo __tc('Total inscrits', get_current_language()); ?></div>
                                </div>
                                <div style="text-align: center; padding: 10px; background: var(--background-light); border-radius: 6px;">
                                    <div style="font-size: 18px; font-weight: bold; color: var(--success-color);"><?php echo count($active_students); ?></div>
                                    <div style="font-size: 11px; color: var(--text-light);"><?php echo __tc('Actifs', get_current_language()); ?></div>
                                </div>
                                <div style="text-align: center; padding: 10px; background: var(--background-light); border-radius: 6px;">
                                    <div style="font-size: 18px; font-weight: bold; color: var(--warning-color);"><?php echo count($completed_students); ?></div>
                                    <div style="font-size: 11px; color: var(--text-light);"><?php echo __tc('Diplômés', get_current_language()); ?></div>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 10px;">
                                <a href="<?php echo admin_url('admin.php?page=training-center-students&formation=' . $formation->ID); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
                                    <i class="fas fa-users" style="margin-right: 5px;"></i>
                                    <?php echo __tc('Voir les étudiants', get_current_language()); ?>
                                </a>
                                <a href="<?php echo get_permalink($formation->ID); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
                                    <i class="fas fa-external-link-alt" style="margin-right: 5px;"></i>
                                    <?php echo __tc('Page publique', get_current_language()); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div style="text-align: center; padding: 40px; color: var(--text-light);">
                    <div style="font-size: 48px; margin-bottom: 20px;">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h4><?php echo __tc('Aucune formation assignée', get_current_language()); ?></h4>
                    <p><?php echo __tc('Contactez l\'administration pour vous assigner des formations.', get_current_language()); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Mes événements -->
        <div class="my-events" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--warning-color); padding-bottom: 10px;">
                <i class="fas fa-star" style="margin-right: 8px;"></i><?php echo __tc('Mes Événements', get_current_language()); ?>
            </h3>
            
            <?php if (!empty($my_events)) : ?>
                <div style="display: grid; gap: 15px;">
                    <?php foreach ($my_events as $event) : 
                        $event_date = get_post_meta($event->ID, 'event_date', true);
                        $event_time = get_post_meta($event->ID, 'event_time', true);
                        $event_location = get_post_meta($event->ID, 'event_location', true);
                        $event_type = get_post_meta($event->ID, 'event_type', true);
                        
                        $is_past = $event_date && strtotime($event_date) < time();
                    ?>
                        <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; <?php echo $is_past ? 'opacity: 0.7;' : ''; ?>">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <h4 style="margin: 0 0 8px 0; color: var(--text-dark);">
                                        <a href="<?php echo get_permalink($event->ID); ?>" style="color: inherit; text-decoration: none;">
                                            <?php echo $event->post_title; ?>
                                        </a>
                                    </h4>
                                    <div style="font-size: 14px; color: var(--text-light); margin-bottom: 8px;">
                                        <i class="fas fa-calendar" style="margin-right: 5px;"></i>
                                        <?php echo $event_date ? date('d/m/Y', strtotime($event_date)) : __tc('Date à définir', get_current_language()); ?>
                                        <?php if ($event_time) echo ' • ' . $event_time; ?>
                                    </div>
                                    <div style="font-size: 14px; color: var(--text-light);">
                                        <i class="fas fa-map-marker-alt" style="margin-right: 5px;"></i>
                                        <?php echo $event_location ?: __tc('Lieu à définir', get_current_language()); ?>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <?php if ($event_type) : ?>
                                        <span style="background: var(--primary-color); color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                            <?php echo ucfirst($event_type); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($is_past) : ?>
                                        <div style="margin-top: 5px;">
                                            <span style="background: #666; color: white; padding: 2px 6px; border-radius: 8px; font-size: 10px;">
                                                <?php echo __tc('Terminé', get_current_language()); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div style="text-align: center; padding: 40px; color: var(--text-light);">
                    <div style="font-size: 48px; margin-bottom: 20px;">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <h4><?php echo __tc('Aucun événement assigné', get_current_language()); ?></h4>
                    <p><?php echo __tc('Vous serez notifié lorsque vous serez assigné à des événements.', get_current_language()); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-4">
        <!-- Mon planning -->
        <div class="my-schedule" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--success-color); padding-bottom: 10px;">
                <i class="fas fa-calendar-alt" style="margin-right: 8px;"></i><?php echo __tc('Mon Planning', get_current_language()); ?>
            </h3>
            
            <?php if (!empty($my_schedules)) : ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach (array_slice($my_schedules, 0, 5) as $schedule) : 
                        $formation = get_post($schedule['formation_id']);
                        $is_today = date('Y-m-d', strtotime($schedule['date'])) === date('Y-m-d');
                    ?>
                        <div style="padding: 12px; background: <?php echo $is_today ? '#e8f5e8' : 'var(--background-light)'; ?>; border-radius: 8px; border-left: 4px solid <?php echo $is_today ? '#4caf50' : 'var(--primary-color)'; ?>;">
                            <div style="font-weight: bold; color: var(--text-dark); margin-bottom: 5px;">
                                <?php echo $formation ? $formation->post_title : __tc('Formation supprimée', get_current_language()); ?>
                            </div>
                            <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">
                                <i class="fas fa-calendar" style="margin-right: 5px;"></i>
                                <?php echo date('d/m/Y', strtotime($schedule['date'])); ?>
                                <?php if ($is_today) : ?>
                                    <span style="background: #4caf50; color: white; padding: 1px 6px; border-radius: 8px; font-size: 10px; margin-left: 5px;">
                                        <?php echo __tc('AUJOURD\'HUI', get_current_language()); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">
                                <i class="fas fa-clock" style="margin-right: 5px;"></i>
                                <?php echo $schedule['start_time'] . ' - ' . $schedule['end_time']; ?>
                            </div>
                            <?php if ($schedule['room']) : ?>
                                <div style="font-size: 12px; color: var(--text-light);">
                                    <i class="fas fa-map-marker-alt" style="margin-right: 5px;"></i>
                                    <?php echo $schedule['room']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="<?php echo admin_url('admin.php?page=training-center-schedule&instructor=' . $instructor_post_id); ?>" class="btn btn-secondary">
                        <i class="fas fa-calendar-week" style="margin-right: 5px;"></i>
                        <?php echo __tc('Voir Planning Complet', get_current_language()); ?>
                    </a>
                </div>
            <?php else : ?>
                <div style="text-align: center; padding: 30px; color: var(--text-light);">
                    <div style="font-size: 36px; margin-bottom: 15px;">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <p><?php echo __tc('Aucun cours programmé.', get_current_language()); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Mon profil -->
        <div class="my-profile" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                <i class="fas fa-user" style="margin-right: 8px;"></i><?php echo __tc('Mon Profil', get_current_language()); ?>
            </h3>
            
            <?php if ($instructor_post_id) : 
                $instructor = $instructor_post[0];
                $specialty = get_post_meta($instructor_post_id, 'specialty', true);
                $experience = get_post_meta($instructor_post_id, 'experience', true);
                $availability = get_post_meta($instructor_post_id, 'availability', true);
            ?>
                <div style="text-align: center; margin-bottom: 20px;">
                    <?php if (has_post_thumbnail($instructor_post_id)) : ?>
                        <img src="<?php echo get_the_post_thumbnail_url($instructor_post_id, 'thumbnail'); ?>" 
                             alt="<?php echo $instructor->post_title; ?>" 
                             style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">
                    <?php endif; ?>
                    <h4 style="margin: 0; color: var(--text-dark);"><?php echo $instructor->post_title; ?></h4>
                    <div style="color: var(--text-light); font-size: 14px;"><?php echo $specialty; ?></div>
                </div>
                
                <div style="display: grid; gap: 10px;">
                    <?php if ($experience) : ?>
                        <div style="display: flex; justify-content: space-between;">
                            <span><i class="fas fa-briefcase" style="margin-right: 5px;"></i><?php echo __tc('Expérience', get_current_language()); ?>:</span>
                            <strong><?php echo $experience; ?> <?php echo __tc('ans', get_current_language()); ?></strong>
                        </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; justify-content: space-between;">
                        <span><i class="fas fa-circle" style="margin-right: 5px;"></i><?php echo __tc('Statut', get_current_language()); ?>:</span>
                        <span style="color: <?php echo $availability === 'disponible' ? '#4caf50' : '#ff9800'; ?>;">
                            <?php echo ucfirst($availability ?: 'disponible'); ?>
                        </span>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between;">
                        <span><i class="fas fa-book" style="margin-right: 5px;"></i><?php echo __tc('Formations', get_current_language()); ?>:</span>
                        <strong><?php echo count($my_formations); ?></strong>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="<?php echo admin_url('post.php?post=' . $instructor_post_id . '&action=edit'); ?>" class="btn btn-secondary">
                        <i class="fas fa-edit" style="margin-right: 5px;"></i>
                        <?php echo __tc('Modifier mon Profil', get_current_language()); ?>
                    </a>
                </div>
            <?php else : ?>
                <div style="text-align: center; padding: 20px; color: var(--text-light);">
                    <div style="font-size: 48px; margin-bottom: 15px;">
                        <i class="fas fa-user-times"></i>
                    </div>
                    <p><?php echo __tc('Profil formateur non trouvé.', get_current_language()); ?></p>
                    <p style="font-size: 14px;"><?php echo __tc('Contactez l\'administration pour créer votre profil.', get_current_language()); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Liens utiles -->
        <div class="useful-links" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--warning-color); padding-bottom: 10px;">
                <i class="fas fa-link" style="margin-right: 8px;"></i><?php echo __tc('Liens Utiles', get_current_language()); ?>
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <a href="<?php echo admin_url('edit.php?post_type=formation'); ?>" style="color: var(--text-dark); text-decoration: none; padding: 8px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-book"></i><?php echo __tc('Toutes les Formations', get_current_language()); ?>
                </a>
                
                <a href="<?php echo admin_url('edit.php?post_type=evenement'); ?>" style="color: var(--text-dark); text-decoration: none; padding: 8px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-star"></i><?php echo __tc('Tous les Événements', get_current_language()); ?>
                </a>
                
                <a href="<?php echo get_post_type_archive_link('formateur'); ?>" target="_blank" style="color: var(--text-dark); text-decoration: none; padding: 8px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-users"></i><?php echo __tc('Page Équipe', get_current_language()); ?>
                </a>
                
                <a href="<?php echo home_url(); ?>" target="_blank" style="color: var(--text-dark); text-decoration: none; padding: 8px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-home"></i><?php echo __tc('Site Public', get_current_language()); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .instructor-stats {
        grid-template-columns: 1fr 1fr !important;
    }
}
</style>