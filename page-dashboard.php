<?php
/**
 * Template pour le tableau de bord utilisateur
 */

// Vérifier si l'utilisateur est connecté
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
$user_role = $current_user->roles[0] ?? 'subscriber';

get_header(); ?>

<main class="site-main">
    <div class="container">
        <div class="dashboard-header" style="background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0 0 10px 0; color: var(--text-dark);">
                        <?php echo __tc('Tableau de Bord', get_current_language()); ?>
                    </h1>
                    <p style="margin: 0; color: var(--text-light);">
                        <?php echo __tc('Bienvenue', get_current_language()); ?>, <strong><?php echo $current_user->display_name; ?></strong>
                    </p>
                </div>
                <div>
                    <span style="background: var(--primary-color); color: white; padding: 6px 12px; border-radius: 15px; font-size: 12px;">
                        <?php 
                        $role_labels = array(
                            'administrator' => __tc('Administrateur', get_current_language()),
                            'training_manager' => __tc('Gestionnaire', get_current_language()),
                            'instructor' => __tc('Formateur', get_current_language()),
                            'student' => __tc('Étudiant', get_current_language())
                        );
                        echo $role_labels[$user_role] ?? ucfirst($user_role);
                        ?>
                    </span>
                </div>
            </div>
        </div>

        <?php if (in_array($user_role, ['administrator', 'training_manager'])) : ?>
            <!-- Dashboard Administrateur/Gestionnaire -->
            <?php include 'dashboard-parts/admin-dashboard.php'; ?>
            
        <?php elseif ($user_role === 'instructor') : ?>
            <!-- Dashboard Formateur -->
            <?php include 'dashboard-parts/instructor-dashboard.php'; ?>
            
        <?php elseif ($user_role === 'student') : ?>
            <!-- Dashboard Étudiant -->
            <?php include 'dashboard-parts/student-dashboard.php'; ?>
            
        <?php else : ?>
            <!-- Dashboard par défaut -->
            <div class="default-dashboard">
                <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                    <h2><?php echo __tc('Accès Limité', get_current_language()); ?></h2>
                    <p><?php echo __tc('Votre compte n\'a pas encore été configuré pour accéder au tableau de bord.', get_current_language()); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn">
                        <?php echo __tc('Contacter l\'Administration', get_current_language()); ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>