<?php
/**
 * Page du tableau de bord administrateur
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Récupérer les statistiques
$total_students = wp_count_posts('etudiant')->publish;
$total_formations = wp_count_posts('formation')->publish;
$total_instructors = wp_count_posts('formateur')->publish;
$total_events = wp_count_posts('evenement')->publish;

// Récupérer les inscriptions récentes
$recent_students = get_posts(array(
    'post_type' => 'etudiant',
    'posts_per_page' => 5,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));

// Récupérer les événements à venir
$upcoming_events = get_posts(array(
    'post_type' => 'evenement',
    'posts_per_page' => 5,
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
?>

<div class="wrap">
    <h1><?php _e('Tableau de Bord - Centre de Formation', 'training-center'); ?></h1>

    <!-- Statistiques principales -->
    <div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
                <?php echo $total_students; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Étudiants Inscrits', 'training-center'); ?>
            </div>
        </div>

        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
                <?php echo $total_formations; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Formations Actives', 'training-center'); ?>
            </div>
        </div>

        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
                <?php echo $total_instructors; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Formateurs', 'training-center'); ?>
            </div>
        </div>

        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
                <?php echo $total_events; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Événements', 'training-center'); ?>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
        <!-- Inscriptions récentes -->
        <div class="dashboard-widget" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
                <?php _e('Inscriptions Récentes', 'training-center'); ?>
            </h3>
            
            <?php if (!empty($recent_students)) : ?>
                <div class="recent-students">
                    <?php foreach ($recent_students as $student) : ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong><?php echo $student->post_title; ?></strong><br>
                                <small style="color: #666;">
                                    <?php echo get_post_meta($student->ID, 'email', true); ?>
                                </small>
                            </div>
                            <div style="text-align: right;">
                                <small style="color: #999;">
                                    <?php echo date('d/m/Y', strtotime($student->post_date)); ?>
                                </small><br>
                                <span style="background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 11px;">
                                    <?php echo get_post_meta($student->ID, 'status', true) ?: 'En attente'; ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="<?php echo admin_url('admin.php?page=training-center-students'); ?>" class="button button-primary">
                        <?php _e('Voir Tous les Étudiants', 'training-center'); ?>
                    </a>
                </div>
            <?php else : ?>
                <p style="color: #666; text-align: center; padding: 20px;">
                    <?php _e('Aucune inscription récente.', 'training-center'); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Événements à venir -->
        <div class="dashboard-widget" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #4caf50; padding-bottom: 10px;">
                <?php _e('Événements à Venir', 'training-center'); ?>
            </h3>
            
            <?php if (!empty($upcoming_events)) : ?>
                <div class="upcoming-events">
                    <?php foreach ($upcoming_events as $event) : ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong><?php echo $event->post_title; ?></strong><br>
                                <small style="color: #666;">
                                    📍 <?php echo get_post_meta($event->ID, 'event_location', true) ?: 'À définir'; ?>
                                </small>
                            </div>
                            <div style="text-align: right;">
                                <small style="color: #4caf50; font-weight: bold;">
                                    <?php 
                                    $event_date = get_post_meta($event->ID, 'event_date', true);
                                    echo $event_date ? date('d/m/Y', strtotime($event_date)) : 'Date à définir';
                                    ?>
                                </small><br>
                                <small style="color: #999;">
                                    <?php echo get_post_meta($event->ID, 'event_time', true) ?: ''; ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="<?php echo admin_url('edit.php?post_type=evenement'); ?>" class="button button-primary">
                        <?php _e('Gérer les Événements', 'training-center'); ?>
                    </a>
                </div>
            <?php else : ?>
                <p style="color: #666; text-align: center; padding: 20px;">
                    <?php _e('Aucun événement programmé.', 'training-center'); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="dashboard-actions" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 30px;">
        <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #ff9800; padding-bottom: 10px;">
            <?php _e('Actions Rapides', 'training-center'); ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
            <a href="<?php echo admin_url('post-new.php?post_type=etudiant'); ?>" class="button button-large" style="text-align: center; padding: 15px;">
                👥 <?php _e('Ajouter un Étudiant', 'training-center'); ?>
            </a>
            
            <a href="<?php echo admin_url('post-new.php?post_type=formation'); ?>" class="button button-large" style="text-align: center; padding: 15px;">
                📚 <?php _e('Créer une Formation', 'training-center'); ?>
            </a>
            
            <a href="<?php echo admin_url('post-new.php?post_type=formateur'); ?>" class="button button-large" style="text-align: center; padding: 15px;">
                👨‍🏫 <?php _e('Ajouter un Formateur', 'training-center'); ?>
            </a>
            
            <a href="<?php echo admin_url('post-new.php?post_type=evenement'); ?>" class="button button-large" style="text-align: center; padding: 15px;">
                📅 <?php _e('Créer un Événement', 'training-center'); ?>
            </a>
            
            <a href="<?php echo admin_url('admin.php?page=training-center-certificates'); ?>" class="button button-large" style="text-align: center; padding: 15px;">
                🏆 <?php _e('Générer Certificats', 'training-center'); ?>
            </a>
            
            <a href="<?php echo admin_url('admin.php?page=training-center-reports'); ?>" class="button button-large" style="text-align: center; padding: 15px;">
                📊 <?php _e('Voir les Rapports', 'training-center'); ?>
            </a>
        </div>
    </div>

    <!-- Graphiques et statistiques avancées -->
    <div class="dashboard-charts" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 30px;">
        <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #9c27b0; padding-bottom: 10px;">
            <?php _e('Statistiques Mensuelles', 'training-center'); ?>
        </h3>
        
        <div id="monthly-stats" style="height: 300px; display: flex; align-items: center; justify-content: center; color: #666;">
            <?php _e('Graphiques des inscriptions et formations (à implémenter avec Chart.js)', 'training-center'); ?>
        </div>
    </div>

    <!-- Notifications et alertes -->
    <?php
    // Vérifier s'il y a des alertes
    $pending_students = get_posts(array(
        'post_type' => 'etudiant',
        'meta_key' => 'status',
        'meta_value' => 'pending',
        'posts_per_page' => -1
    ));

    if (!empty($pending_students)) :
    ?>
    <div class="dashboard-alerts" style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 8px; margin-top: 20px;">
        <h4 style="color: #856404; margin-top: 0;">
            ⚠️ <?php _e('Alertes', 'training-center'); ?>
        </h4>
        <p style="color: #856404; margin-bottom: 10px;">
            <?php printf(__('Vous avez %d inscription(s) en attente de validation.', 'training-center'), count($pending_students)); ?>
        </p>
        <a href="<?php echo admin_url('admin.php?page=training-center-students&status=pending'); ?>" class="button button-secondary">
            <?php _e('Voir les inscriptions en attente', 'training-center'); ?>
        </a>
    </div>
    <?php endif; ?>
</div>

<style>
.dashboard-stats .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.dashboard-actions .button:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

.recent-students > div:hover,
.upcoming-events > div:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}

@media (max-width: 768px) {
    .dashboard-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
    
    .dashboard-actions div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
// JavaScript pour améliorer l'interactivité du dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Animation des cartes de statistiques
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        const number = card.querySelector('div:first-child');
        const target = parseInt(number.textContent);
        let current = 0;
        const increment = target / 50;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            number.textContent = Math.floor(current);
        }, 30);
    });
    
    // Actualisation automatique des données (toutes les 5 minutes)
    setInterval(function() {
        // Ici, vous pouvez ajouter du code AJAX pour actualiser les données
        console.log('Actualisation des données du dashboard...');
    }, 300000); // 5 minutes
});
</script>