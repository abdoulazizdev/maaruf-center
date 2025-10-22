<?php
/**
 * Page de gestion des absences avec bilans automatiques
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Traitement des actions
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'absence_action')) {
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'add_absence':
            $absence_data = array(
                'student_id' => intval($_POST['student_id']),
                'formation_id' => intval($_POST['formation_id']),
                'date' => sanitize_text_field($_POST['date']),
                'session_type' => sanitize_text_field($_POST['session_type']),
                'duration' => floatval($_POST['duration']),
                'reason' => sanitize_text_field($_POST['reason']),
                'justified' => isset($_POST['justified']) ? 1 : 0,
                'justification' => sanitize_textarea_field($_POST['justification']),
                'recorded_by' => get_current_user_id(),
                'recorded_at' => current_time('mysql')
            );
            
            $absences = get_option('training_center_absences', array());
            $absences[] = array_merge($absence_data, array('id' => uniqid()));
            update_option('training_center_absences', $absences);
            
            echo '<div class="notice notice-success"><p>' . __('Absence enregistrée avec succès.', 'training-center') . '</p></div>';
            break;
            
        case 'edit_absence':
            $absence_id = sanitize_text_field($_POST['absence_id']);
            $absences = get_option('training_center_absences', array());
            
            foreach ($absences as &$absence) {
                if ($absence['id'] === $absence_id) {
                    $absence['student_id'] = intval($_POST['student_id']);
                    $absence['formation_id'] = intval($_POST['formation_id']);
                    $absence['date'] = sanitize_text_field($_POST['date']);
                    $absence['session_type'] = sanitize_text_field($_POST['session_type']);
                    $absence['duration'] = floatval($_POST['duration']);
                    $absence['reason'] = sanitize_text_field($_POST['reason']);
                    $absence['justified'] = isset($_POST['justified']) ? 1 : 0;
                    $absence['justification'] = sanitize_textarea_field($_POST['justification']);
                    break;
                }
            }
            
            update_option('training_center_absences', $absences);
            echo '<div class="notice notice-success"><p>' . __('Absence modifiée avec succès.', 'training-center') . '</p></div>';
            break;
            
        case 'delete_absence':
            $absence_id = sanitize_text_field($_POST['absence_id']);
            $absences = get_option('training_center_absences', array());
            $absences = array_filter($absences, function($absence) use ($absence_id) {
                return $absence['id'] !== $absence_id;
            });
            update_option('training_center_absences', array_values($absences));
            
            echo '<div class="notice notice-success"><p>' . __('Absence supprimée.', 'training-center') . '</p></div>';
            break;
            
        case 'bulk_add_absences':
            $formation_id = intval($_POST['bulk_formation_id']);
            $date = sanitize_text_field($_POST['bulk_date']);
            $session_type = sanitize_text_field($_POST['bulk_session_type']);
            $duration = floatval($_POST['bulk_duration']);
            $absent_students = array_map('intval', $_POST['absent_students'] ?? array());
            
            $absences = get_option('training_center_absences', array());
            $added_count = 0;
            
            foreach ($absent_students as $student_id) {
                $absences[] = array(
                    'id' => uniqid(),
                    'student_id' => $student_id,
                    'formation_id' => $formation_id,
                    'date' => $date,
                    'session_type' => $session_type,
                    'duration' => $duration,
                    'reason' => 'non_justifiee',
                    'justified' => 0,
                    'justification' => '',
                    'recorded_by' => get_current_user_id(),
                    'recorded_at' => current_time('mysql')
                );
                $added_count++;
            }
            
            update_option('training_center_absences', $absences);
            echo '<div class="notice notice-success"><p>' . sprintf(__('%d absences enregistrées.', 'training-center'), $added_count) . '</p></div>';
            break;
    }
}

// Récupérer les données
$absences = get_option('training_center_absences', array());
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
$students = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => -1));

// Filtres
$selected_formation = isset($_GET['formation']) ? intval($_GET['formation']) : '';
$selected_student = isset($_GET['student']) ? intval($_GET['student']) : '';
$date_from = isset($_GET['date_from']) ? sanitize_text_field($_GET['date_from']) : date('Y-m-01');
$date_to = isset($_GET['date_to']) ? sanitize_text_field($_GET['date_to']) : date('Y-m-t');
$view_mode = isset($_GET['view']) ? sanitize_text_field($_GET['view']) : 'list';

// Filtrer les absences
$filtered_absences = $absences;

if ($selected_formation) {
    $filtered_absences = array_filter($filtered_absences, function($absence) use ($selected_formation) {
        return $absence['formation_id'] == $selected_formation;
    });
}

if ($selected_student) {
    $filtered_absences = array_filter($filtered_absences, function($absence) use ($selected_student) {
        return $absence['student_id'] == $selected_student;
    });
}

if ($date_from || $date_to) {
    $filtered_absences = array_filter($filtered_absences, function($absence) use ($date_from, $date_to) {
        $absence_date = $absence['date'];
        return (!$date_from || $absence_date >= $date_from) && (!$date_to || $absence_date <= $date_to);
    });
}

// Calculer les statistiques
function calculate_absence_stats($absences, $formations, $students) {
    $stats = array(
        'total_absences' => count($absences),
        'justified_absences' => 0,
        'unjustified_absences' => 0,
        'total_hours_lost' => 0,
        'students_with_absences' => array(),
        'formations_affected' => array()
    );
    
    foreach ($absences as $absence) {
        if ($absence['justified']) {
            $stats['justified_absences']++;
        } else {
            $stats['unjustified_absences']++;
        }
        
        $stats['total_hours_lost'] += $absence['duration'];
        $stats['students_with_absences'][$absence['student_id']] = true;
        $stats['formations_affected'][$absence['formation_id']] = true;
    }
    
    $stats['unique_students'] = count($stats['students_with_absences']);
    $stats['unique_formations'] = count($stats['formations_affected']);
    
    return $stats;
}

$stats = calculate_absence_stats($filtered_absences, $formations, $students);

// Récupérer l'absence à modifier
$edit_absence = null;
if (isset($_GET['edit']) && $_GET['edit']) {
    $edit_id = sanitize_text_field($_GET['edit']);
    foreach ($absences as $absence) {
        if ($absence['id'] === $edit_id) {
            $edit_absence = $absence;
            break;
        }
    }
}
?>

<div class="wrap">
    <h1><?php _e('Gestion des Absences', 'training-center'); ?></h1>

    <!-- Statistiques -->
    <div class="absence-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin: 20px 0;">
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #f44336; margin-bottom: 10px;">
                <?php echo $stats['total_absences']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Total Absences', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
                <?php echo $stats['justified_absences']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Justifiées', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
                <?php echo $stats['unjustified_absences']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Non Justifiées', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
                <?php echo number_format($stats['total_hours_lost'], 1); ?>h
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Heures Perdues', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
                <?php echo $stats['unique_students']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Étudiants Concernés', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #607d8b; margin-bottom: 10px;">
                <?php echo $stats['unique_formations']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Formations Affectées', 'training-center'); ?>
            </div>
        </div>
    </div>

    <!-- Filtres et actions -->
    <div class="absence-controls" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0;"><?php _e('Gestion des Absences', 'training-center'); ?></h2>
            <div style="display: flex; gap: 10px;">
                <button type="button" class="button button-primary" onclick="toggleAddForm()">
                    <?php _e('Ajouter une Absence', 'training-center'); ?>
                </button>
                <button type="button" class="button button-secondary" onclick="toggleBulkForm()">
                    <?php _e('Saisie en Lot', 'training-center'); ?>
                </button>
                <button type="button" class="button button-secondary" onclick="exportAbsences()">
                    <?php _e('Exporter', 'training-center'); ?>
                </button>
            </div>
        </div>

        <!-- Filtres -->
        <form method="get" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; align-items: center;">
            <input type="hidden" name="page" value="training-center-absences">
            
            <div>
                <label for="formation-filter"><?php _e('Formation:', 'training-center'); ?></label>
                <select name="formation" id="formation-filter" onchange="this.form.submit()">
                    <option value=""><?php _e('Toutes', 'training-center'); ?></option>
                    <?php foreach ($formations as $formation) : ?>
                        <option value="<?php echo $formation->ID; ?>" <?php selected($selected_formation, $formation->ID); ?>>
                            <?php echo $formation->post_title; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="student-filter"><?php _e('Étudiant:', 'training-center'); ?></label>
                <select name="student" id="student-filter" onchange="this.form.submit()">
                    <option value=""><?php _e('Tous', 'training-center'); ?></option>
                    <?php foreach ($students as $student) : ?>
                        <option value="<?php echo $student->ID; ?>" <?php selected($selected_student, $student->ID); ?>>
                            <?php echo $student->post_title; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="date-from"><?php _e('Du:', 'training-center'); ?></label>
                <input type="date" id="date-from" name="date_from" value="<?php echo esc_attr($date_from); ?>" onchange="this.form.submit()">
            </div>
            
            <div>
                <label for="date-to"><?php _e('Au:', 'training-center'); ?></label>
                <input type="date" id="date-to" name="date_to" value="<?php echo esc_attr($date_to); ?>" onchange="this.form.submit()">
            </div>
            
            <div>
                <label for="view-mode"><?php _e('Vue:', 'training-center'); ?></label>
                <select name="view" id="view-mode" onchange="this.form.submit()">
                    <option value="list" <?php selected($view_mode, 'list'); ?>><?php _e('Liste', 'training-center'); ?></option>
                    <option value="calendar" <?php selected($view_mode, 'calendar'); ?>><?php _e('Calendrier', 'training-center'); ?></option>
                    <option value="stats" <?php selected($view_mode, 'stats'); ?>><?php _e('Statistiques', 'training-center'); ?></option>
                </select>
            </div>
            
            <div>
                <a href="<?php echo admin_url('admin.php?page=training-center-absences'); ?>" class="button">
                    <?php _e('Réinitialiser', 'training-center'); ?>
                </a>
            </div>
        </form>
    </div>

    <!-- Formulaire d'ajout/modification -->
    <div id="absence-form" class="absence-form" style="display: <?php echo $edit_absence ? 'block' : 'none'; ?>; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3><?php echo $edit_absence ? __('Modifier l\'Absence', 'training-center') : __('Ajouter une Absence', 'training-center'); ?></h3>
        <form method="post">
            <?php wp_nonce_field('absence_action'); ?>
            <input type="hidden" name="action" value="<?php echo $edit_absence ? 'edit_absence' : 'add_absence'; ?>">
            <?php if ($edit_absence) : ?>
                <input type="hidden" name="absence_id" value="<?php echo $edit_absence['id']; ?>">
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <table class="form-table">
                    <tr>
                        <th><label for="student_id"><?php _e('Étudiant', 'training-center'); ?></label></th>
                        <td>
                            <select name="student_id" id="student_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner un étudiant', 'training-center'); ?></option>
                                <?php foreach ($students as $student) : ?>
                                    <option value="<?php echo $student->ID; ?>" <?php selected($edit_absence ? $edit_absence['student_id'] : '', $student->ID); ?>>
                                        <?php echo $student->post_title; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="formation_id"><?php _e('Formation', 'training-center'); ?></label></th>
                        <td>
                            <select name="formation_id" id="formation_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                                <?php foreach ($formations as $formation) : ?>
                                    <option value="<?php echo $formation->ID; ?>" <?php selected($edit_absence ? $edit_absence['formation_id'] : '', $formation->ID); ?>>
                                        <?php echo $formation->post_title; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="date"><?php _e('Date', 'training-center'); ?></label></th>
                        <td><input type="date" name="date" id="date" value="<?php echo $edit_absence ? $edit_absence['date'] : ''; ?>" required style="width: 100%;"></td>
                    </tr>
                    <tr>
                        <th><label for="session_type"><?php _e('Type de session', 'training-center'); ?></label></th>
                        <td>
                            <select name="session_type" id="session_type" style="width: 100%;">
                                <option value="cours" <?php selected($edit_absence ? $edit_absence['session_type'] : '', 'cours'); ?>><?php _e('Cours', 'training-center'); ?></option>
                                <option value="tp" <?php selected($edit_absence ? $edit_absence['session_type'] : '', 'tp'); ?>><?php _e('Travaux Pratiques', 'training-center'); ?></option>
                                <option value="examen" <?php selected($edit_absence ? $edit_absence['session_type'] : '', 'examen'); ?>><?php _e('Examen', 'training-center'); ?></option>
                                <option value="conference" <?php selected($edit_absence ? $edit_absence['session_type'] : '', 'conference'); ?>><?php _e('Conférence', 'training-center'); ?></option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <table class="form-table">
                    <tr>
                        <th><label for="duration"><?php _e('Durée (heures)', 'training-center'); ?></label></th>
                        <td><input type="number" name="duration" id="duration" step="0.5" min="0.5" value="<?php echo $edit_absence ? $edit_absence['duration'] : '2'; ?>" required style="width: 100%;"></td>
                    </tr>
                    <tr>
                        <th><label for="reason"><?php _e('Motif', 'training-center'); ?></label></th>
                        <td>
                            <select name="reason" id="reason" style="width: 100%;">
                                <option value="maladie" <?php selected($edit_absence ? $edit_absence['reason'] : '', 'maladie'); ?>><?php _e('Maladie', 'training-center'); ?></option>
                                <option value="personnel" <?php selected($edit_absence ? $edit_absence['reason'] : '', 'personnel'); ?>><?php _e('Raison personnelle', 'training-center'); ?></option>
                                <option value="professionnel" <?php selected($edit_absence ? $edit_absence['reason'] : '', 'professionnel'); ?>><?php _e('Obligation professionnelle', 'training-center'); ?></option>
                                <option value="transport" <?php selected($edit_absence ? $edit_absence['reason'] : '', 'transport'); ?>><?php _e('Problème de transport', 'training-center'); ?></option>
                                <option value="non_justifiee" <?php selected($edit_absence ? $edit_absence['reason'] : '', 'non_justifiee'); ?>><?php _e('Non justifiée', 'training-center'); ?></option>
                                <option value="autre" <?php selected($edit_absence ? $edit_absence['reason'] : '', 'autre'); ?>><?php _e('Autre', 'training-center'); ?></option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="justified"><?php _e('Justifiée', 'training-center'); ?></label></th>
                        <td>
                            <input type="checkbox" name="justified" id="justified" value="1" <?php checked($edit_absence ? $edit_absence['justified'] : 0, 1); ?>>
                            <label for="justified"><?php _e('Cette absence est justifiée', 'training-center'); ?></label>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="justification"><?php _e('Justification', 'training-center'); ?></label></th>
                        <td><textarea name="justification" id="justification" rows="3" style="width: 100%;"><?php echo $edit_absence ? $edit_absence['justification'] : ''; ?></textarea></td>
                    </tr>
                </table>
            </div>
            
            <p class="submit">
                <button type="submit" class="button button-primary">
                    <?php echo $edit_absence ? __('Modifier', 'training-center') : __('Ajouter', 'training-center'); ?>
                </button>
                <button type="button" class="button" onclick="cancelEdit()">
                    <?php _e('Annuler', 'training-center'); ?>
                </button>
            </p>
        </form>
    </div>

    <!-- Formulaire de saisie en lot -->
    <div id="bulk-form" class="bulk-form" style="display: none; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3><?php _e('Saisie d\'Absences en Lot', 'training-center'); ?></h3>
        <form method="post">
            <?php wp_nonce_field('absence_action'); ?>
            <input type="hidden" name="action" value="bulk_add_absences">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="bulk_formation_id"><?php _e('Formation', 'training-center'); ?></label>
                    <select name="bulk_formation_id" id="bulk_formation_id" required style="width: 100%;" onchange="loadFormationStudents(this.value)">
                        <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                        <?php foreach ($formations as $formation) : ?>
                            <option value="<?php echo $formation->ID; ?>"><?php echo $formation->post_title; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="bulk_date"><?php _e('Date', 'training-center'); ?></label>
                    <input type="date" name="bulk_date" id="bulk_date" required style="width: 100%;">
                </div>
                
                <div>
                    <label for="bulk_session_type"><?php _e('Type de session', 'training-center'); ?></label>
                    <select name="bulk_session_type" id="bulk_session_type" style="width: 100%;">
                        <option value="cours"><?php _e('Cours', 'training-center'); ?></option>
                        <option value="tp"><?php _e('Travaux Pratiques', 'training-center'); ?></option>
                        <option value="examen"><?php _e('Examen', 'training-center'); ?></option>
                        <option value="conference"><?php _e('Conférence', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div>
                    <label for="bulk_duration"><?php _e('Durée (heures)', 'training-center'); ?></label>
                    <input type="number" name="bulk_duration" id="bulk_duration" step="0.5" min="0.5" value="2" required style="width: 100%;">
                </div>
            </div>
            
            <div id="students-list" style="margin-bottom: 20px;">
                <h4><?php _e('Sélectionner les étudiants absents:', 'training-center'); ?></h4>
                <div id="students-checkboxes" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                    <!-- Les étudiants seront chargés dynamiquement -->
                </div>
            </div>
            
            <p class="submit">
                <button type="submit" class="button button-primary">
                    <?php _e('Enregistrer les Absences', 'training-center'); ?>
                </button>
                <button type="button" class="button" onclick="toggleBulkForm()">
                    <?php _e('Annuler', 'training-center'); ?>
                </button>
            </p>
        </form>
    </div>

    <!-- Affichage selon le mode -->
    <?php if ($view_mode === 'calendar') : ?>
        <!-- Vue calendrier -->
        <div class="absence-calendar" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3><?php _e('Calendrier des Absences', 'training-center'); ?></h3>
            <div id="absence-calendar-view">
                <!-- Calendrier sera généré par JavaScript -->
            </div>
        </div>
        
    <?php elseif ($view_mode === 'stats') : ?>
        <!-- Vue statistiques détaillées -->
        <div class="detailed-stats" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <!-- Top étudiants absents -->
            <div class="stat-widget" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3><?php _e('Étudiants avec le Plus d\'Absences', 'training-center'); ?></h3>
                <?php
                $student_absences = array();
                foreach ($filtered_absences as $absence) {
                    if (!isset($student_absences[$absence['student_id']])) {
                        $student_absences[$absence['student_id']] = array(
                            'count' => 0,
                            'hours' => 0,
                            'justified' => 0
                        );
                    }
                    $student_absences[$absence['student_id']]['count']++;
                    $student_absences[$absence['student_id']]['hours'] += $absence['duration'];
                    if ($absence['justified']) {
                        $student_absences[$absence['student_id']]['justified']++;
                    }
                }
                
                arsort($student_absences);
                $top_students = array_slice($student_absences, 0, 10, true);
                ?>
                
                <table class="wp-list-table widefat">
                    <thead>
                        <tr>
                            <th><?php _e('Étudiant', 'training-center'); ?></th>
                            <th><?php _e('Absences', 'training-center'); ?></th>
                            <th><?php _e('Heures', 'training-center'); ?></th>
                            <th><?php _e('Justifiées', 'training-center'); ?></th>
                            <th><?php _e('Actions', 'training-center'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_students as $student_id => $data) : 
                            $student = get_post($student_id);
                            if (!$student) continue;
                        ?>
                            <tr>
                                <td><strong><?php echo $student->post_title; ?></strong></td>
                                <td><?php echo $data['count']; ?></td>
                                <td><?php echo number_format($data['hours'], 1); ?>h</td>
                                <td><?php echo $data['justified']; ?> (<?php echo $data['count'] > 0 ? round(($data['justified'] / $data['count']) * 100) : 0; ?>%)</td>
                                <td>
                                    <a href="?page=training-center-absences&student=<?php echo $student_id; ?>" class="button button-small">
                                        <?php _e('Voir détails', 'training-center'); ?>
                                    </a>
                                    <button onclick="generateStudentReport(<?php echo $student_id; ?>)" class="button button-small">
                                        <?php _e('Fiche', 'training-center'); ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Absences par formation -->
            <div class="stat-widget" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3><?php _e('Absences par Formation', 'training-center'); ?></h3>
                <?php
                $formation_absences = array();
                foreach ($filtered_absences as $absence) {
                    if (!isset($formation_absences[$absence['formation_id']])) {
                        $formation_absences[$absence['formation_id']] = array(
                            'count' => 0,
                            'hours' => 0,
                            'students' => array()
                        );
                    }
                    $formation_absences[$absence['formation_id']]['count']++;
                    $formation_absences[$absence['formation_id']]['hours'] += $absence['duration'];
                    $formation_absences[$absence['formation_id']]['students'][$absence['student_id']] = true;
                }
                
                arsort($formation_absences);
                ?>
                
                <table class="wp-list-table widefat">
                    <thead>
                        <tr>
                            <th><?php _e('Formation', 'training-center'); ?></th>
                            <th><?php _e('Absences', 'training-center'); ?></th>
                            <th><?php _e('Heures', 'training-center'); ?></th>
                            <th><?php _e('Étudiants', 'training-center'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($formation_absences as $formation_id => $data) : 
                            $formation = get_post($formation_id);
                            if (!$formation) continue;
                        ?>
                            <tr>
                                <td><strong><?php echo $formation->post_title; ?></strong></td>
                                <td><?php echo $data['count']; ?></td>
                                <td><?php echo number_format($data['hours'], 1); ?>h</td>
                                <td><?php echo count($data['students']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    <?php else : ?>
        <!-- Vue liste -->
        <div class="absence-list" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3><?php _e('Liste des Absences', 'training-center'); ?></h3>
            
            <?php if (!empty($filtered_absences)) : ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Date', 'training-center'); ?></th>
                            <th><?php _e('Étudiant', 'training-center'); ?></th>
                            <th><?php _e('Formation', 'training-center'); ?></th>
                            <th><?php _e('Session', 'training-center'); ?></th>
                            <th><?php _e('Durée', 'training-center'); ?></th>
                            <th><?php _e('Motif', 'training-center'); ?></th>
                            <th><?php _e('Statut', 'training-center'); ?></th>
                            <th><?php _e('Actions', 'training-center'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Trier par date décroissante
                        usort($filtered_absences, function($a, $b) {
                            return strcmp($b['date'], $a['date']);
                        });
                        
                        foreach ($filtered_absences as $absence) :
                            $student = get_post($absence['student_id']);
                            $formation = get_post($absence['formation_id']);
                            
                            $reason_labels = array(
                                'maladie' => __('Maladie', 'training-center'),
                                'personnel' => __('Personnel', 'training-center'),
                                'professionnel' => __('Professionnel', 'training-center'),
                                'transport' => __('Transport', 'training-center'),
                                'non_justifiee' => __('Non justifiée', 'training-center'),
                                'autre' => __('Autre', 'training-center')
                            );
                        ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('d/m/Y', strtotime($absence['date'])); ?></strong><br>
                                    <small><?php echo date('l', strtotime($absence['date'])); ?></small>
                                </td>
                                <td>
                                    <?php if ($student) : ?>
                                        <strong><?php echo $student->post_title; ?></strong><br>
                                        <small><?php echo get_post_meta($student->ID, 'email', true); ?></small>
                                    <?php else : ?>
                                        <em><?php _e('Étudiant supprimé', 'training-center'); ?></em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $formation ? $formation->post_title : '<em>' . __('Formation supprimée', 'training-center') . '</em>'; ?>
                                </td>
                                <td>
                                    <span style="background: #e3f2fd; color: #1976d2; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                        <?php echo ucfirst($absence['session_type']); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?php echo $absence['duration']; ?>h</strong>
                                </td>
                                <td>
                                    <?php echo $reason_labels[$absence['reason']] ?? ucfirst($absence['reason']); ?>
                                    <?php if ($absence['justification']) : ?>
                                        <br><small style="color: #666;"><?php echo wp_trim_words($absence['justification'], 5); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($absence['justified']) : ?>
                                        <span style="background: #4caf50; color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                            <?php _e('Justifiée', 'training-center'); ?>
                                        </span>
                                    <?php else : ?>
                                        <span style="background: #f44336; color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                            <?php _e('Non justifiée', 'training-center'); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="?page=training-center-absences&edit=<?php echo $absence['id']; ?>" 
                                           class="button button-small" title="<?php _e('Modifier', 'training-center'); ?>">
                                            ?
                                        </a>
                                        
                                        <form method="post" style="display: inline;" onsubmit="return confirm('<?php _e('Supprimer cette absence ?', 'training-center'); ?>')">
                                            <?php wp_nonce_field('absence_action'); ?>
                                            <input type="hidden" name="action" value="delete_absence">
                                            <input type="hidden" name="absence_id" value="<?php echo $absence['id']; ?>">
                                            <button type="submit" class="button button-small" style="background: #f44336; color: white; border: none;" title="<?php _e('Supprimer', 'training-center'); ?>">
                                                ?
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <h4><?php _e('Aucune absence trouvée', 'training-center'); ?></h4>
                    <p><?php _e('Aucune absence ne correspond aux critères sélectionnés.', 'training-center'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal pour la fiche d'absence -->
<div id="student-report-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 600px; max-height: 80vh; overflow-y: auto;">
        <h3><?php _e('Fiche d\'Absence', 'training-center'); ?></h3>
        <div id="student-report-content"></div>
        <div style="text-align: center; margin-top: 20px;">
            <button onclick="printStudentReport()" class="button button-primary"><?php _e('Imprimer', 'training-center'); ?></button>
            <button onclick="closeStudentReport()" class="button"><?php _e('Fermer', 'training-center'); ?></button>
        </div>
    </div>
</div>

<script>
function toggleAddForm() {
    const form = document.getElementById('absence-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleBulkForm() {
    const form = document.getElementById('bulk-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function cancelEdit() {
    window.location.href = '<?php echo admin_url('admin.php?page=training-center-absences'); ?>';
}

function loadFormationStudents(formationId) {
    if (!formationId) {
        document.getElementById('students-checkboxes').innerHTML = '';
        return;
    }
    
    // Simuler le chargement des étudiants (à remplacer par un appel AJAX)
    const students = <?php echo json_encode($students); ?>;
    const container = document.getElementById('students-checkboxes');
    container.innerHTML = '';
    
    students.forEach(student => {
        const div = document.createElement('div');
        div.innerHTML = `
            <label style="display: flex; align-items: center; gap: 8px; padding: 8px; background: #f9f9f9; border-radius: 4px;">
                <input type="checkbox" name="absent_students[]" value="${student.ID}">
                <span>${student.post_title}</span>
            </label>
        `;
        container.appendChild(div);
    });
}

function generateStudentReport(studentId) {
    // Récupérer les données de l'étudiant et ses absences
    const student = <?php echo json_encode($students); ?>.find(s => s.ID == studentId);
    const absences = <?php echo json_encode($absences); ?>.filter(a => a.student_id == studentId);
    
    if (!student) return;
    
    // Calculer les statistiques
    const totalAbsences = absences.length;
    const totalHours = absences.reduce((sum, a) => sum + parseFloat(a.duration), 0);
    const justifiedCount = absences.filter(a => a.justified == 1).length;
    
    // Grouper par mois
    const monthlyData = {};
    absences.forEach(absence => {
        const month = absence.date.substring(0, 7);
        if (!monthlyData[month]) {
            monthlyData[month] = { count: 0, hours: 0 };
        }
        monthlyData[month].count++;
        monthlyData[month].hours += parseFloat(absence.duration);
    });
    
    // Générer le contenu de la fiche
    let content = `
        <div style="text-align: center; margin-bottom: 30px;">
            <h2>FICHE D'ABSENCE</h2>
            <h3>${student.post_title}</h3>
            <p>Période: ${new Date().getFullYear()}</p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #f44336;">${totalAbsences}</div>
                <div style="font-size: 12px;">Total Absences</div>
            </div>
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #ff9800;">${totalHours.toFixed(1)}h</div>
                <div style="font-size: 12px;">Heures Perdues</div>
            </div>
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #4caf50;">${justifiedCount}</div>
                <div style="font-size: 12px;">Justifiées</div>
            </div>
        </div>
        
        <h4>Détail des Absences</h4>
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr style="background: #f5f5f5;">
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Date</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Durée</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Motif</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Justifiée</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    absences.sort((a, b) => new Date(b.date) - new Date(a.date)).forEach(absence => {
        const reasonLabels = {
            'maladie': 'Maladie',
            'personnel': 'Personnel',
            'professionnel': 'Professionnel',
            'transport': 'Transport',
            'non_justifiee': 'Non justifiée',
            'autre': 'Autre'
        };
        
        content += `
            <tr>
                <td style="border: 1px solid #ddd; padding: 8px;">${new Date(absence.date).toLocaleDateString('fr-FR')}</td>
                <td style="border: 1px solid #ddd; padding: 8px;">${absence.duration}h</td>
                <td style="border: 1px solid #ddd; padding: 8px;">${reasonLabels[absence.reason] || absence.reason}</td>
                <td style="border: 1px solid #ddd; padding: 8px;">${absence.justified == 1 ? 'Oui' : 'Non'}</td>
            </tr>
        `;
    });
    
    content += `
            </tbody>
        </table>
        
        <h4>Évolution Mensuelle</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f5f5f5;">
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Mois</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Nombre</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Heures</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    Object.keys(monthlyData).sort().reverse().forEach(month => {
        const data = monthlyData[month];
        content += `
            <tr>
                <td style="border: 1px solid #ddd; padding: 8px;">${new Date(month + '-01').toLocaleDateString('fr-FR', { year: 'numeric', month: 'long' })}</td>
                <td style="border: 1px solid #ddd; padding: 8px;">${data.count}</td>
                <td style="border: 1px solid #ddd; padding: 8px;">${data.hours.toFixed(1)}h</td>
            </tr>
        `;
    });
    
    content += `
            </tbody>
        </table>
        
        <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #666;">
            Fiche générée le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
        </div>
    `;
    
    document.getElementById('student-report-content').innerHTML = content;
    document.getElementById('student-report-modal').style.display = 'block';
}

function closeStudentReport() {
    document.getElementById('student-report-modal').style.display = 'none';
}

function printStudentReport() {
    const content = document.getElementById('student-report-content').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Fiche d'Absence</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f5f5f5; }
                    @media print { body { margin: 0; } }
                </style>
            </head>
            <body>${content}</body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function exportAbsences() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.href = window.location.pathname + '?' + params.toString();
}
</script>

<style>
@media (max-width: 768px) {
    .absence-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .absence-controls form {
        grid-template-columns: 1fr !important;
    }
    
    .detailed-stats {
        grid-template-columns: 1fr !important;
    }
    
    .absence-form > form > div {
        grid-template-columns: 1fr !important;
    }
    
    #bulk-form > form > div:first-of-type {
        grid-template-columns: 1fr !important;
    }
}
</style>