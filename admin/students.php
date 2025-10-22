<?php
/**
 * Page de gestion des étudiants avec filtres avancés
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Traitement des actions
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'student_action')) {
    $student_id = intval($_POST['student_id']);
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'approve':
            update_post_meta($student_id, 'status', 'approved');
            echo '<div class="notice notice-success"><p>' . __('Étudiant approuvé avec succès.', 'training-center') . '</p></div>';
            break;
        case 'reject':
            update_post_meta($student_id, 'status', 'rejected');
            echo '<div class="notice notice-warning"><p>' . __('Inscription rejetée.', 'training-center') . '</p></div>';
            break;
        case 'delete':
            wp_delete_post($student_id, true);
            echo '<div class="notice notice-success"><p>' . __('Étudiant supprimé.', 'training-center') . '</p></div>';
            break;
        case 'bulk_approve':
            $student_ids = array_map('intval', $_POST['student_ids']);
            foreach ($student_ids as $id) {
                update_post_meta($id, 'status', 'approved');
            }
            echo '<div class="notice notice-success"><p>' . sprintf(__('%d étudiants approuvés.', 'training-center'), count($student_ids)) . '</p></div>';
            break;
        case 'bulk_delete':
            $student_ids = array_map('intval', $_POST['student_ids']);
            foreach ($student_ids as $id) {
                wp_delete_post($id, true);
            }
            echo '<div class="notice notice-success"><p>' . sprintf(__('%d étudiants supprimés.', 'training-center'), count($student_ids)) . '</p></div>';
            break;
    }
}

// Paramètres de filtrage et recherche
$paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$per_page = 20;
$search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
$formation_filter = isset($_GET['formation']) ? intval($_GET['formation']) : '';
$instructor_filter = isset($_GET['instructor']) ? intval($_GET['instructor']) : '';
$date_from = isset($_GET['date_from']) ? sanitize_text_field($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? sanitize_text_field($_GET['date_to']) : '';
$education_level_filter = isset($_GET['education_level']) ? sanitize_text_field($_GET['education_level']) : '';
$sort_by = isset($_GET['sort_by']) ? sanitize_text_field($_GET['sort_by']) : 'date';
$sort_order = isset($_GET['sort_order']) ? sanitize_text_field($_GET['sort_order']) : 'DESC';

// Construction de la requête
$args = array(
    'post_type' => 'etudiant',
    'posts_per_page' => $per_page,
    'paged' => $paged,
    'post_status' => 'publish',
    'orderby' => $sort_by === 'name' ? 'title' : 'date',
    'order' => $sort_order
);

// Recherche par nom ou email
if (!empty($search)) {
    $args['meta_query'] = array(
        'relation' => 'OR',
        array(
            'key' => 'email',
            'value' => $search,
            'compare' => 'LIKE'
        )
    );
    $args['s'] = $search;
}

// Filtres par métadonnées
$meta_query = array('relation' => 'AND');

if (!empty($status_filter)) {
    $meta_query[] = array(
        'key' => 'status',
        'value' => $status_filter,
        'compare' => '='
    );
}

if (!empty($formation_filter)) {
    $meta_query[] = array(
        'key' => 'formation',
        'value' => $formation_filter,
        'compare' => '='
    );
}

if (!empty($education_level_filter)) {
    $meta_query[] = array(
        'key' => 'education_level',
        'value' => $education_level_filter,
        'compare' => '='
    );
}

// Filtre par formateur (via formation)
if (!empty($instructor_filter)) {
    $instructor_formations = get_posts(array(
        'post_type' => 'formation',
        'posts_per_page' => -1,
        'meta_key' => 'instructor',
        'meta_value' => $instructor_filter,
        'fields' => 'ids'
    ));
    
    if (!empty($instructor_formations)) {
        $meta_query[] = array(
            'key' => 'formation',
            'value' => $instructor_formations,
            'compare' => 'IN'
        );
    }
}

// Filtre par date d'inscription
if (!empty($date_from) || !empty($date_to)) {
    $date_query = array();
    
    if (!empty($date_from)) {
        $date_query['after'] = $date_from;
    }
    
    if (!empty($date_to)) {
        $date_query['before'] = $date_to;
    }
    
    $args['date_query'] = array($date_query);
}

if (!empty($meta_query) && count($meta_query) > 1) {
    $args['meta_query'] = $meta_query;
}

$students_query = new WP_Query($args);
$total_students = $students_query->found_posts;
$total_pages = ceil($total_students / $per_page);

// Statistiques
$stats = array(
    'total' => wp_count_posts('etudiant')->publish,
    'pending' => count(get_posts(array('post_type' => 'etudiant', 'meta_key' => 'status', 'meta_value' => 'pending', 'posts_per_page' => -1))),
    'approved' => count(get_posts(array('post_type' => 'etudiant', 'meta_key' => 'status', 'meta_value' => 'approved', 'posts_per_page' => -1))),
    'active' => count(get_posts(array('post_type' => 'etudiant', 'meta_key' => 'status', 'meta_value' => 'active', 'posts_per_page' => -1))),
    'completed' => count(get_posts(array('post_type' => 'etudiant', 'meta_key' => 'status', 'meta_value' => 'completed', 'posts_per_page' => -1))),
    'rejected' => count(get_posts(array('post_type' => 'etudiant', 'meta_key' => 'status', 'meta_value' => 'rejected', 'posts_per_page' => -1)))
);

// Récupérer les formations et formateurs pour les filtres
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
$instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));
?>

<div class="wrap">
    <h1><?php _e('Gestion des Étudiants', 'training-center'); ?></h1>

    <!-- Statistiques -->
    <div class="student-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin: 20px 0;">
        <div class="stat-box" style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; min-width: 120px;">
            <div style="font-size: 24px; font-weight: bold; color: #1e88e5;"><?php echo $stats['total']; ?></div>
            <div style="font-size: 12px; color: #666;"><?php _e('Total', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; min-width: 120px;">
            <div style="font-size: 24px; font-weight: bold; color: #ff9800;"><?php echo $stats['pending']; ?></div>
            <div style="font-size: 12px; color: #666;"><?php _e('En attente', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; min-width: 120px;">
            <div style="font-size: 24px; font-weight: bold; color: #4caf50;"><?php echo $stats['approved']; ?></div>
            <div style="font-size: 12px; color: #666;"><?php _e('Approuvés', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; min-width: 120px;">
            <div style="font-size: 24px; font-weight: bold; color: #2196f3;"><?php echo $stats['active']; ?></div>
            <div style="font-size: 12px; color: #666;"><?php _e('Actifs', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; min-width: 120px;">
            <div style="font-size: 24px; font-weight: bold; color: #9c27b0;"><?php echo $stats['completed']; ?></div>
            <div style="font-size: 12px; color: #666;"><?php _e('Diplômés', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; min-width: 120px;">
            <div style="font-size: 24px; font-weight: bold; color: #f44336;"><?php echo $stats['rejected']; ?></div>
            <div style="font-size: 12px; color: #666;"><?php _e('Rejetés', 'training-center'); ?></div>
        </div>
    </div>

    <!-- Actions de synchronisation et gestion -->
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            <span class="dashicons dashicons-admin-tools"></span> <?php _e('Outils de Synchronisation et Gestion', 'training-center'); ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <button type="button" class="button button-primary" onclick="syncStudentAccounts()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-update"></span> <?php _e('Synchroniser les Comptes', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showRegenerateNumbersModal()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-admin-generic"></span> <?php _e('Régénérer Numéros', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showFormatModal()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-edit"></span> <?php _e('Configurer Format', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="exportStudents()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-download"></span> <?php _e('Exporter Étudiants', 'training-center'); ?>
            </button>
        </div>
    </div>

    <!-- Filtres avancés -->
    <div class="student-filters" style="background: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            🔍 <?php _e('Recherche et Filtres Avancés', 'training-center'); ?>
        </h3>
        
        <form method="get" style="display: grid; gap: 15px;">
            <input type="hidden" name="page" value="training-center-students">
            
            <!-- Première ligne : Recherche et statut -->
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 15px; align-items: end;">
                <div>
                    <label for="search" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Recherche par nom/email:', 'training-center'); ?></label>
                    <input type="text" id="search" name="search" value="<?php echo esc_attr($search); ?>" 
                           placeholder="<?php _e('Nom, prénom ou email...', 'training-center'); ?>"
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div>
                    <label for="status-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Statut:', 'training-center'); ?></label>
                    <select name="status" id="status-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Tous les statuts', 'training-center'); ?></option>
                        <option value="pending" <?php selected($status_filter, 'pending'); ?>><?php _e('En attente', 'training-center'); ?></option>
                        <option value="approved" <?php selected($status_filter, 'approved'); ?>><?php _e('Approuvés', 'training-center'); ?></option>
                        <option value="active" <?php selected($status_filter, 'active'); ?>><?php _e('Actifs', 'training-center'); ?></option>
                        <option value="completed" <?php selected($status_filter, 'completed'); ?>><?php _e('Diplômés', 'training-center'); ?></option>
                        <option value="rejected" <?php selected($status_filter, 'rejected'); ?>><?php _e('Rejetés', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div>
                    <button type="submit" class="button button-primary" style="width: 100%; padding: 8px;">
                        <?php _e('🔍 Rechercher', 'training-center'); ?>
                    </button>
                </div>
            </div>
            
            <!-- Deuxième ligne : Filtres par formation et formateur -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 15px;">
                <div>
                    <label for="formation-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Formation:', 'training-center'); ?></label>
                    <select name="formation" id="formation-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Toutes les formations', 'training-center'); ?></option>
                        <?php foreach ($formations as $formation) : ?>
                            <option value="<?php echo $formation->ID; ?>" <?php selected($formation_filter, $formation->ID); ?>>
                                <?php echo $formation->post_title; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="instructor-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Formateur:', 'training-center'); ?></label>
                    <select name="instructor" id="instructor-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Tous les formateurs', 'training-center'); ?></option>
                        <?php foreach ($instructors as $instructor) : ?>
                            <option value="<?php echo $instructor->ID; ?>" <?php selected($instructor_filter, $instructor->ID); ?>>
                                <?php echo $instructor->post_title; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="education-level-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Niveau d\'études:', 'training-center'); ?></label>
                    <select name="education_level" id="education-level-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Tous les niveaux', 'training-center'); ?></option>
                        <option value="high_school" <?php selected($education_level_filter, 'high_school'); ?>><?php _e('Baccalauréat', 'training-center'); ?></option>
                        <option value="bachelor" <?php selected($education_level_filter, 'bachelor'); ?>><?php _e('Licence/Bachelor', 'training-center'); ?></option>
                        <option value="master" <?php selected($education_level_filter, 'master'); ?>><?php _e('Master', 'training-center'); ?></option>
                        <option value="phd" <?php selected($education_level_filter, 'phd'); ?>><?php _e('Doctorat', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div>
                    <a href="<?php echo admin_url('admin.php?page=training-center-students'); ?>" class="button" style="width: 100%; text-align: center; padding: 8px; text-decoration: none;">
                        <?php _e('🔄 Réinitialiser', 'training-center'); ?>
                    </a>
                </div>
            </div>
            
            <!-- Troisième ligne : Filtres par date et tri -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 15px;">
                <div>
                    <label for="date-from" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Inscrit après le:', 'training-center'); ?></label>
                    <input type="date" id="date-from" name="date_from" value="<?php echo esc_attr($date_from); ?>" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div>
                    <label for="date-to" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Inscrit avant le:', 'training-center'); ?></label>
                    <input type="date" id="date-to" name="date_to" value="<?php echo esc_attr($date_to); ?>" 
                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div>
                    <label for="sort-by" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Trier par:', 'training-center'); ?></label>
                    <select name="sort_by" id="sort-by" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="date" <?php selected($sort_by, 'date'); ?>><?php _e('Date d\'inscription', 'training-center'); ?></option>
                        <option value="name" <?php selected($sort_by, 'name'); ?>><?php _e('Nom', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div>
                    <label for="sort-order" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Ordre:', 'training-center'); ?></label>
                    <select name="sort_order" id="sort-order" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="DESC" <?php selected($sort_order, 'DESC'); ?>><?php _e('Décroissant', 'training-center'); ?></option>
                        <option value="ASC" <?php selected($sort_order, 'ASC'); ?>><?php _e('Croissant', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <!-- Actions rapides -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                <div style="display: flex; align-items: end;">
                    <a href="<?php echo admin_url('post-new.php?post_type=etudiant'); ?>" class="button button-primary" style="width: 100%; text-align: center; padding: 8px; text-decoration: none;">
                        ➕ <?php _e('Ajouter un Étudiant', 'training-center'); ?>
                    </a>
                </div>
                
                <div style="display: flex; align-items: end;">
                    <a href="<?php echo admin_url('admin.php?page=training-center-absences'); ?>" class="button button-secondary" style="width: 100%; text-align: center; padding: 8px; text-decoration: none;">
                        📊 <?php _e('Gestion Absences', 'training-center'); ?>
                    </a>
                </div>
                
                <div style="display: flex; align-items: end;">
                    <button type="button" onclick="exportStudents()" class="button button-secondary" style="width: 100%; padding: 8px;">
                        📥 <?php _e('Exporter CSV', 'training-center'); ?>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Résultats de recherche -->
    <?php if (!empty($search) || !empty($status_filter) || !empty($formation_filter) || !empty($instructor_filter) || !empty($date_from) || !empty($date_to) || !empty($education_level_filter)) : ?>
        <div style="background: #e3f2fd; padding: 15px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #1e88e5;">
            <strong><?php _e('Filtres actifs:', 'training-center'); ?></strong>
            <?php if (!empty($search)) echo ' • ' . __('Recherche:', 'training-center') . ' "' . esc_html($search) . '"'; ?>
            <?php if (!empty($status_filter)) echo ' • ' . __('Statut:', 'training-center') . ' ' . ucfirst($status_filter); ?>
            <?php if (!empty($formation_filter)) {
                $formation = get_post($formation_filter);
                echo ' • ' . __('Formation:', 'training-center') . ' ' . ($formation ? $formation->post_title : 'N/A');
            } ?>
            <?php if (!empty($instructor_filter)) {
                $instructor = get_post($instructor_filter);
                echo ' • ' . __('Formateur:', 'training-center') . ' ' . ($instructor ? $instructor->post_title : 'N/A');
            } ?>
            <span style="float: right; color: #666;">
                <?php printf(__('%d résultat(s) trouvé(s)', 'training-center'), $total_students); ?>
            </span>
        </div>
    <?php endif; ?>

    <!-- Actions en lot -->
    <div style="background: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <form method="post" id="bulk-actions-form">
            <?php wp_nonce_field('student_action'); ?>
            <div style="display: flex; gap: 15px; align-items: center;">
                <label>
                    <input type="checkbox" id="select-all" onchange="toggleAllCheckboxes(this)">
                    <?php _e('Tout sélectionner', 'training-center'); ?>
                </label>
                
                <select name="action" id="bulk-action" style="padding: 6px;">
                    <option value=""><?php _e('Actions en lot', 'training-center'); ?></option>
                    <option value="bulk_approve"><?php _e('Approuver sélectionnés', 'training-center'); ?></option>
                    <option value="bulk_delete"><?php _e('Supprimer sélectionnés', 'training-center'); ?></option>
                </select>
                
                <button type="submit" class="button" onclick="return confirmBulkAction()"><?php _e('Appliquer', 'training-center'); ?></button>
                
                <span style="margin-left: auto; color: #666;">
                    <span id="selected-count">0</span> <?php _e('élément(s) sélectionné(s)', 'training-center'); ?>
                </span>
            </div>
        </form>
    </div>

    <!-- Liste des étudiants -->
    <?php if ($students_query->have_posts()) : ?>
        <div class="students-table" style="background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width: 30px;"><input type="checkbox" id="select-all-header" onchange="toggleAllCheckboxes(this)"></th>
                        <th style="width: 50px;"><?php _e('ID', 'training-center'); ?></th>
                        <th><?php _e('Nom', 'training-center'); ?></th>
                        <th><?php _e('Email', 'training-center'); ?></th>
                        <th><?php _e('Téléphone', 'training-center'); ?></th>
                        <th><?php _e('Formation', 'training-center'); ?></th>
                        <th><?php _e('Formateur', 'training-center'); ?></th>
                        <th><?php _e('Statut', 'training-center'); ?></th>
                        <th><?php _e('Date d\'inscription', 'training-center'); ?></th>
                        <th style="width: 180px;"><?php _e('Actions', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($students_query->have_posts()) : $students_query->the_post(); ?>
                        <?php
                        $student_id = get_the_ID();
                        $email = get_post_meta($student_id, 'email', true);
                        $phone = get_post_meta($student_id, 'phone', true);
                        $formation_id = get_post_meta($student_id, 'formation', true);
                        $formation = $formation_id ? get_post($formation_id) : null;
                        $instructor_id = $formation ? get_post_meta($formation->ID, 'instructor', true) : null;
                        $instructor = $instructor_id ? get_post($instructor_id) : null;
                        $status = get_post_meta($student_id, 'status', true) ?: 'pending';
                        
                        $status_colors = array(
                            'pending' => '#ff9800',
                            'approved' => '#4caf50',
                            'active' => '#2196f3',
                            'completed' => '#9c27b0',
                            'rejected' => '#f44336'
                        );
                        
                        $status_labels = array(
                            'pending' => __('En attente', 'training-center'),
                            'approved' => __('Approuvé', 'training-center'),
                            'active' => __('Actif', 'training-center'),
                            'completed' => __('Diplômé', 'training-center'),
                            'rejected' => __('Rejeté', 'training-center')
                        );
                        ?>
                        <tr>
                            <td><input type="checkbox" name="student_ids[]" value="<?php echo $student_id; ?>" class="student-checkbox" onchange="updateSelectedCount()"></td>
                                                    <td><?php echo $student_id; ?></td>
                        <td>
                            <strong><?php the_title(); ?></strong>
                            <?php
                            // Afficher le numéro d'étudiant
                            $student_management = new StudentManagementSystem();
                            $student_number = $student_management->get_student_number($student_id);
                            if ($student_number) {
                                echo '<br><small style="color: #1e88e5; font-weight: bold;">' . esc_html($student_number) . '</small>';
                            }
                            ?>
                        </td>
                            <td>
                                <?php if ($email) : ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($phone) : ?>
                                    <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($formation) : ?>
                                    <a href="<?php echo get_edit_post_link($formation->ID); ?>" style="text-decoration: none;">
                                        <?php echo $formation->post_title; ?>
                                    </a>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($instructor) : ?>
                                    <a href="<?php echo get_edit_post_link($instructor->ID); ?>" style="text-decoration: none;">
                                        <?php echo $instructor->post_title; ?>
                                    </a>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="background: <?php echo $status_colors[$status]; ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                    <?php echo $status_labels[$status]; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo get_the_date('d/m/Y H:i'); ?>
                            </td>
                            <td>
                                <div class="student-actions" style="display: flex; gap: 3px; flex-wrap: wrap;">
                                    <?php if ($status === 'pending') : ?>
                                        <form method="post" style="display: inline;">
                                            <?php wp_nonce_field('student_action'); ?>
                                            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" class="button button-small" style="background: #4caf50; color: white; border: none; padding: 4px 8px;" title="<?php _e('Approuver', 'training-center'); ?>">
                                                ✓
                                            </button>
                                        </form>
                                        
                                        <form method="post" style="display: inline;">
                                            <?php wp_nonce_field('student_action'); ?>
                                            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="button button-small" style="background: #f44336; color: white; border: none; padding: 4px 8px;" title="<?php _e('Rejeter', 'training-center'); ?>">
                                                ✗
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <a href="<?php echo get_edit_post_link($student_id); ?>" class="button button-small" style="padding: 4px 8px;" title="<?php _e('Modifier', 'training-center'); ?>">
                                        ✏️
                                    </a>
                                    
                                    <a href="<?php echo admin_url('admin.php?page=training-center-absences&student=' . $student_id); ?>" class="button button-small" style="padding: 4px 8px;" title="<?php _e('Absences', 'training-center'); ?>">
                                        📊
                                    </a>
                                    
                                    <a href="<?php echo admin_url('admin.php?page=training-center-payments&student=' . $student_id); ?>" class="button button-small" style="padding: 4px 8px;" title="<?php _e('Paiements', 'training-center'); ?>">
                                        💰
                                    </a>
                                    
                                    <form method="post" style="display: inline;" onsubmit="return confirm('<?php _e('Êtes-vous sûr de vouloir supprimer cet étudiant ?', 'training-center'); ?>')">
                                        <?php wp_nonce_field('student_action'); ?>
                                        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="button button-small" style="background: #666; color: white; border: none; padding: 4px 8px;" title="<?php _e('Supprimer', 'training-center'); ?>">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1) : ?>
            <div class="pagination-wrapper" style="margin-top: 20px; text-align: center;">
                <?php
                $pagination_args = array(
                    'base' => add_query_arg('paged', '%#%'),
                    'format' => '',
                    'prev_text' => __('&laquo; Précédent', 'training-center'),
                    'next_text' => __('Suivant &raquo;', 'training-center'),
                    'total' => $total_pages,
                    'current' => $paged
                );
                echo paginate_links($pagination_args);
                ?>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <div class="no-students" style="background: #fff; padding: 40px; text-align: center; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3><?php _e('Aucun étudiant trouvé', 'training-center'); ?></h3>
            <p><?php _e('Aucun étudiant ne correspond à vos critères de recherche.', 'training-center'); ?></p>
            <a href="<?php echo admin_url('post-new.php?post_type=etudiant'); ?>" class="button button-primary">
                <?php _e('Ajouter le Premier Étudiant', 'training-center'); ?>
            </a>
        </div>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</div>

<!-- Modal pour régénérer les numéros d'étudiant -->
<div id="regenerate-numbers-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 500px; max-width: 90%; max-height: 90%; overflow-y: auto;">
        <h2><span class="dashicons dashicons-admin-generic"></span> <?php _e('Régénérer les Numéros d\'Étudiant', 'training-center'); ?></h2>
        
        <form id="regenerate-numbers-form">
            <table class="form-table">
                <tr>
                    <th><label for="regenerate_formation"><?php _e('Formation:', 'training-center'); ?></label></th>
                    <td>
                        <select name="formation_id" id="regenerate_formation" style="width: 100%;">
                            <option value=""><?php _e('Toutes les formations', 'training-center'); ?></option>
                            <?php foreach ($formations as $formation) : ?>
                                <option value="<?php echo $formation->ID; ?>"><?php echo $formation->post_title; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="force_regenerate"><?php _e('Forcer la régénération:', 'training-center'); ?></label></th>
                    <td>
                        <input type="checkbox" name="force" id="force_regenerate" value="1">
                        <label for="force_regenerate"><?php _e('Régénérer même les numéros existants', 'training-center'); ?></label>
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="button" onclick="closeModal('regenerate-numbers-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                <button type="submit" class="button button-primary"><?php _e('Régénérer', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pour configurer le format des numéros -->
<div id="format-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 500px; max-width: 90%; max-height: 90%; overflow-y: auto;">
        <h2><span class="dashicons dashicons-edit"></span> <?php _e('Configurer le Format des Numéros', 'training-center'); ?></h2>
        
        <form id="format-form">
            <table class="form-table">
                <tr>
                    <th><label for="number_format"><?php _e('Format:', 'training-center'); ?></label></th>
                    <td>
                        <input type="text" name="format" id="number_format" value="<?php echo esc_attr(get_option('student_number_format', '{PREFIX}{YEAR}{SEQUENCE}')); ?>" style="width: 100%; font-family: monospace;">
                        <p class="description">
                            <?php _e('Placeholders disponibles:', 'training-center'); ?><br>
                            <code>{PREFIX}</code> - <?php _e('Préfixe (ETU)', 'training-center'); ?><br>
                            <code>{YEAR}</code> - <?php _e('Année courante', 'training-center'); ?><br>
                            <code>{SEQUENCE}</code> - <?php _e('Numéro séquentiel', 'training-center'); ?><br>
                            <code>{FORMATION}</code> - <?php _e('Code de formation', 'training-center'); ?><br>
                            <code>{RANDOM}</code> - <?php _e('Chaîne aléatoire', 'training-center'); ?>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th><label><?php _e('Exemples:', 'training-center'); ?></label></th>
                    <td>
                        <ul style="list-style: none; padding: 0;">
                            <li><code>{PREFIX}{YEAR}{SEQUENCE}</code> → ETU20240001</li>
                            <li><code>{FORMATION}{YEAR}{SEQUENCE}</code> → DEV20240001</li>
                            <li><code>{PREFIX}{YEAR}{RANDOM}</code> → ETU2024A1B2</li>
                        </ul>
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="button" onclick="closeModal('format-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                <button type="submit" class="button button-primary"><?php _e('Enregistrer', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleAllCheckboxes(source) {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = source.checked;
    });
    updateSelectedCount();
}

function updateSelectedCount() {
    const checked = document.querySelectorAll('.student-checkbox:checked').length;
    document.getElementById('selected-count').textContent = checked;
}

function confirmBulkAction() {
    const action = document.getElementById('bulk-action').value;
    const checked = document.querySelectorAll('.student-checkbox:checked').length;
    
    if (!action) {
        alert('<?php _e("Veuillez sélectionner une action.", "training-center"); ?>');
        return false;
    }
    
    if (checked === 0) {
        alert('<?php _e("Veuillez sélectionner au moins un étudiant.", "training-center"); ?>');
        return false;
    }
    
    const actionText = action === 'bulk_approve' ? 
        '<?php _e("approuver", "training-center"); ?>' : 
        '<?php _e("supprimer", "training-center"); ?>';
    
    return confirm(`<?php _e("Êtes-vous sûr de vouloir", "training-center"); ?> ${actionText} ${checked} <?php _e("étudiant(s) ?", "training-center"); ?>`);
}

function exportStudents() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.href = window.location.pathname + '?' + params.toString();
}

// Fonctions pour la synchronisation et gestion
function syncStudentAccounts() {
    if (confirm('<?php _e('Synchroniser tous les comptes étudiants avec WordPress ?', 'training-center'); ?>')) {
        jQuery.post(ajaxurl, {
            action: 'sync_student_accounts',
            nonce: '<?php echo wp_create_nonce('student_sync_nonce'); ?>'
        }, function(response) {
            if (response.success) {
                alert(response.data.message);
                location.reload();
            } else {
                alert(response.data.message);
            }
        });
    }
}

function showRegenerateNumbersModal() {
    document.getElementById('regenerate-numbers-modal').style.display = 'block';
}

function showFormatModal() {
    document.getElementById('format-modal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Gestion des formulaires modaux
document.addEventListener('DOMContentLoaded', function() {
    // Formulaire de régénération des numéros
    document.getElementById('regenerate-numbers-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formationId = document.getElementById('regenerate_formation').value;
        const force = document.getElementById('force_regenerate').checked;
        
        jQuery.post(ajaxurl, {
            action: 'regenerate_student_numbers',
            formation_id: formationId,
            force: force,
            nonce: '<?php echo wp_create_nonce('student_regenerate_nonce'); ?>'
        }, function(response) {
            if (response.success) {
                alert(response.data.message);
                closeModal('regenerate-numbers-modal');
                location.reload();
            } else {
                alert(response.data.message);
            }
        });
    });
    
    // Formulaire de configuration du format
    document.getElementById('format-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const format = document.getElementById('number_format').value;
        
        jQuery.post(ajaxurl, {
            action: 'update_student_number_format',
            format: format,
            nonce: '<?php echo wp_create_nonce('student_format_nonce'); ?>'
        }, function(response) {
            if (response.success) {
                alert(response.data.message);
                closeModal('format-modal');
            } else {
                alert(response.data.message);
            }
        });
    });
});

// Auto-complétion formation basée sur le formateur sélectionné
document.getElementById('instructor-filter').addEventListener('change', function() {
    const instructorId = this.value;
    const formationSelect = document.getElementById('formation-filter');
    
    if (instructorId) {
        // Ici vous pourriez ajouter une requête AJAX pour filtrer les formations
        console.log('Formateur sélectionné:', instructorId);
    }
});
</script>

<style>
.student-actions button:hover {
    transform: scale(1.1);
    transition: transform 0.2s ease;
}

.students-table tr:hover {
    background-color: #f8f9fa;
}

.stat-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

@media (max-width: 768px) {
    .student-stats {
        grid-template-columns: 1fr 1fr 1fr !important;
    }
    
    .student-filters form > div {
        grid-template-columns: 1fr !important;
    }
    
    .students-table {
        overflow-x: auto;
    }
    
    .students-table table {
        min-width: 1000px;
    }
}
</style>