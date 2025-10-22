<?php
/**
 * Dashboard pour Administrateur/Gestionnaire
 */

// Récupérer les statistiques
$total_students = wp_count_posts('etudiant')->publish;
$total_formations = wp_count_posts('formation')->publish;
$total_instructors = wp_count_posts('formateur')->publish;
$total_events = wp_count_posts('evenement')->publish;

// Inscriptions récentes
$recent_students = get_posts(array(
    'post_type' => 'etudiant',
    'posts_per_page' => 5,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));

// Événements à venir
$upcoming_events = get_posts(array(
    'post_type' => 'evenement',
    'posts_per_page' => 3,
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

// Alertes
$pending_students = get_posts(array(
    'post_type' => 'etudiant',
    'meta_key' => 'status',
    'meta_value' => 'pending',
    'posts_per_page' => -1
));
?>

<!-- Statistiques principales -->
<div class="admin-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
            <?php echo $total_students; ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px; margin-bottom: 15px;">
            <i class="fas fa-user-graduate" style="margin-right: 5px;"></i>
            <?php echo __tc('Étudiants Inscrits', get_current_language()); ?>
        </div>
        <a href="<?php echo admin_url('admin.php?page=training-center-students'); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
            <i class="fas fa-cog" style="margin-right: 5px;"></i>
            <?php echo __tc('Gérer', get_current_language()); ?>
        </a>
    </div>

    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
            <?php echo $total_formations; ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px; margin-bottom: 15px;">
            <i class="fas fa-book" style="margin-right: 5px;"></i>
            <?php echo __tc('Formations Actives', get_current_language()); ?>
        </div>
        <a href="<?php echo admin_url('edit.php?post_type=formation'); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
            <i class="fas fa-cog" style="margin-right: 5px;"></i>
            <?php echo __tc('Gérer', get_current_language()); ?>
        </a>
    </div>

    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
            <?php echo $total_instructors; ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px; margin-bottom: 15px;">
            <i class="fas fa-chalkboard-teacher" style="margin-right: 5px;"></i>
            <?php echo __tc('Formateurs', get_current_language()); ?>
        </div>
        <a href="<?php echo admin_url('edit.php?post_type=formateur'); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
            <i class="fas fa-cog" style="margin-right: 5px;"></i>
            <?php echo __tc('Gérer', get_current_language()); ?>
        </a>
    </div>

    <div class="stat-card" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <div style="font-size: 36px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
            <?php echo $total_events; ?>
        </div>
        <div style="color: var(--text-light); font-size: 14px; margin-bottom: 15px;">
            <i class="fas fa-star" style="margin-right: 5px;"></i>
            <?php echo __tc('Événements', get_current_language()); ?>
        </div>
        <a href="<?php echo admin_url('edit.php?post_type=evenement'); ?>" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">
            <i class="fas fa-cog" style="margin-right: 5px;"></i>
            <?php echo __tc('Gérer', get_current_language()); ?>
        </a>
    </div>
</div>

<!-- Alertes -->
<?php if (!empty($pending_students)) : ?>
<div class="dashboard-alerts" style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
    <h4 style="color: #856404; margin-top: 0; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-triangle"></i>
        <?php echo __tc('Alertes', get_current_language()); ?>
    </h4>
    <p style="color: #856404; margin-bottom: 15px;">
        <?php printf(__tc('Vous avez %d inscription(s) en attente de validation.', get_current_language()), count($pending_students)); ?>
    </p>
    <a href="<?php echo admin_url('admin.php?page=training-center-students&status=pending'); ?>" class="btn btn-secondary">
        <i class="fas fa-eye" style="margin-right: 5px;"></i>
        <?php echo __tc('Voir les inscriptions en attente', get_current_language()); ?>
    </a>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-8">
        <!-- Actions rapides -->
        <div class="quick-actions" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                <i class="fas fa-bolt" style="margin-right: 8px;"></i>
                <?php echo __tc('Actions Rapides', get_current_language()); ?>
            </h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                <a href="<?php echo admin_url('post-new.php?post_type=etudiant'); ?>" class="action-button" style="background: #e3f2fd; color: #1976d2; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.3s ease;">
                    <div style="font-size: 24px; margin-bottom: 10px;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div style="font-weight: 500;"><?php echo __tc('Ajouter un Étudiant', get_current_language()); ?></div>
                </a>
                
                <a href="<?php echo admin_url('post-new.php?post_type=formation'); ?>" class="action-button" style="background: #e8f5e8; color: #388e3c; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.3s ease;">
                    <div style="font-size: 24px; margin-bottom: 10px;">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div style="font-weight: 500;"><?php echo __tc('Créer une Formation', get_current_language()); ?></div>
                </a>
                
                <a href="<?php echo admin_url('post-new.php?post_type=formateur'); ?>" class="action-button" style="background: #fff3e0; color: #f57c00; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.3s ease;">
                    <div style="font-size: 24px; margin-bottom: 10px;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div style="font-weight: 500;"><?php echo __tc('Ajouter un Formateur', get_current_language()); ?></div>
                </a>
                
                <a href="<?php echo admin_url('post-new.php?post_type=evenement'); ?>" class="action-button" style="background: #f3e5f5; color: #7b1fa2; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.3s ease;">
                    <div style="font-size: 24px; margin-bottom: 10px;">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div style="font-weight: 500;"><?php echo __tc('Créer un Événement', get_current_language()); ?></div>
                </a>
                
                <a href="<?php echo admin_url('admin.php?page=training-center-certificates'); ?>" class="action-button" style="background: #e0f2f1; color: #00695c; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.3s ease;">
                    <div style="font-size: 24px; margin-bottom: 10px;">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div style="font-weight: 500;"><?php echo __tc('Générer Certificats', get_current_language()); ?></div>
                </a>
                
                <a href="<?php echo admin_url('admin.php?page=training-center-reports'); ?>" class="action-button" style="background: #fce4ec; color: #c2185b; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.3s ease;">
                    <div style="font-size: 24px; margin-bottom: 10px;">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div style="font-weight: 500;"><?php echo __tc('Voir les Rapports', get_current_language()); ?></div>
                </a>
            </div>
        </div>

        <!-- Inscriptions récentes -->
        <div class="recent-registrations" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--success-color); padding-bottom: 10px;">
                <i class="fas fa-user-clock" style="margin-right: 8px;"></i>
                <?php echo __tc('Inscriptions Récentes', get_current_language()); ?>
            </h3>
            
            <?php if (!empty($recent_students)) : ?>
                <div class="students-list">
                    <?php foreach ($recent_students as $student) : 
                        $email = get_post_meta($student->ID, 'email', true);
                        $status = get_post_meta($student->ID, 'status', true) ?: 'pending';
                        $formation_id = get_post_meta($student->ID, 'formation', true);
                        $formation = $formation_id ? get_post($formation_id) : null;
                        
                        $status_colors = array(
                            'pending' => '#ff9800',
                            'approved' => '#4caf50',
                            'rejected' => '#f44336'
                        );
                    ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong style="color: var(--text-dark);">
                                    <i class="fas fa-user" style="margin-right: 5px;"></i>
                                    <?php echo $student->post_title; ?>
                                </strong><br>
                                <small style="color: var(--text-light);">
                                    <i class="fas fa-envelope" style="margin-right: 3px;"></i>
                                    <?php echo $email; ?> • 
                                    <i class="fas fa-book" style="margin-right: 3px;"></i>
                                    <?php echo $formation ? $formation->post_title : __tc('Aucune formation', get_current_language()); ?>
                                </small>
                            </div>
                            <div style="text-align: right;">
                                <small style="color: var(--text-light);">
                                    <i class="fas fa-calendar" style="margin-right: 3px;"></i>
                                    <?php echo date('d/m/Y', strtotime($student->post_date)); ?>
                                </small><br>
                                <span style="background: <?php echo $status_colors[$status]; ?>; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px;">
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="<?php echo admin_url('admin.php?page=training-center-students'); ?>" class="btn btn-secondary">
                        <i class="fas fa-users" style="margin-right: 5px;"></i>
                        <?php echo __tc('Voir Tous les Étudiants', get_current_language()); ?>
                    </a>
                </div>
            <?php else : ?>
                <p style="color: var(--text-light); text-align: center; padding: 20px;">
                    <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                    <?php echo __tc('Aucune inscription récente.', get_current_language()); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-4">
        <!-- Événements à venir -->
        <div class="upcoming-events" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--warning-color); padding-bottom: 10px;">
                <i class="fas fa-calendar-alt" style="margin-right: 8px;"></i>
                <?php echo __tc('Événements à Venir', get_current_language()); ?>
            </h3>
            
            <?php if (!empty($upcoming_events)) : ?>
                <div class="events-list">
                    <?php foreach ($upcoming_events as $event) : 
                        $event_date = get_post_meta($event->ID, 'event_date', true);
                        $event_time = get_post_meta($event->ID, 'event_time', true);
                        $event_location = get_post_meta($event->ID, 'event_location', true);
                    ?>
                        <div style="padding: 15px 0; border-bottom: 1px solid #eee;">
                            <h4 style="margin: 0 0 8px 0; font-size: 14px; color: var(--text-dark);">
                                <i class="fas fa-star" style="margin-right: 5px;"></i>
                                <?php echo $event->post_title; ?>
                            </h4>
                            <div style="font-size: 12px; color: var(--text-light); margin-bottom: 5px;">
                                <i class="fas fa-calendar" style="margin-right: 5px;"></i>
                                <?php echo $event_date ? date('d/m/Y', strtotime($event_date)) : __tc('Date à définir', get_current_language()); ?>
                                <?php if ($event_time) echo ' • ' . $event_time; ?>
                            </div>
                            <div style="font-size: 12px; color: var(--text-light);">
                                <i class="fas fa-map-marker-alt" style="margin-right: 5px;"></i>
                                <?php echo $event_location ?: __tc('Lieu à définir', get_current_language()); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="<?php echo admin_url('edit.php?post_type=evenement'); ?>" class="btn btn-secondary">
                        <i class="fas fa-cog" style="margin-right: 5px;"></i>
                        <?php echo __tc('Gérer les Événements', get_current_language()); ?>
                    </a>
                </div>
            <?php else : ?>
                <p style="color: var(--text-light); text-align: center; padding: 20px;">
                    <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                    <?php echo __tc('Aucun événement programmé.', get_current_language()); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Liens rapides -->
        <div class="quick-links" style="background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: var(--text-dark); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                <i class="fas fa-link" style="margin-right: 8px;"></i>
                <?php echo __tc('Liens Rapides', get_current_language()); ?>
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a href="<?php echo admin_url('admin.php?page=training-center-schedule'); ?>" style="color: var(--text-dark); text-decoration: none; padding: 10px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-calendar-week"></i>
                    <?php echo __tc('Emplois du Temps', get_current_language()); ?>
                </a>
                
                <a href="<?php echo admin_url('admin.php?page=training-center-customization'); ?>" style="color: var(--text-dark); text-decoration: none; padding: 10px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-cogs"></i>
                    <?php echo __tc('Personnalisation', get_current_language()); ?>
                </a>
                
                <a href="<?php echo admin_url('customize.php'); ?>" style="color: var(--text-dark); text-decoration: none; padding: 10px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-palette"></i>
                    <?php echo __tc('Customizer', get_current_language()); ?>
                </a>
                
                <a href="<?php echo home_url(); ?>" target="_blank" style="color: var(--text-dark); text-decoration: none; padding: 10px; background: var(--background-light); border-radius: 6px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-external-link-alt"></i>
                    <?php echo __tc('Voir le Site', get_current_language()); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.action-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .admin-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .quick-actions > div {
        grid-template-columns: 1fr !important;
    }
}
</style>