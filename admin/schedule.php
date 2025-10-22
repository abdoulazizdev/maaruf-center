<?php
/**
 * Page de gestion des emplois du temps améliorée
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Traitement des actions
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'schedule_action')) {
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'add_schedule':
            $schedule_data = array(
                'formation_id' => intval($_POST['formation_id']),
                'instructor_id' => intval($_POST['instructor_id']),
                'date' => sanitize_text_field($_POST['date']),
                'start_time' => sanitize_text_field($_POST['start_time']),
                'end_time' => sanitize_text_field($_POST['end_time']),
                'room' => sanitize_text_field($_POST['room']),
                'type' => sanitize_text_field($_POST['type']),
                'notes' => sanitize_textarea_field($_POST['notes'])
            );
            
            $schedules = get_option('training_center_schedules', array());
            $schedules[] = array_merge($schedule_data, array('id' => uniqid(), 'created_at' => current_time('mysql')));
            update_option('training_center_schedules', $schedules);
            
            echo '<div class="notice notice-success"><p>' . __('Emploi du temps ajouté avec succès.', 'training-center') . '</p></div>';
            break;
            
        case 'edit_schedule':
            $schedule_id = sanitize_text_field($_POST['schedule_id']);
            $schedules = get_option('training_center_schedules', array());
            
            foreach ($schedules as &$schedule) {
                if ($schedule['id'] === $schedule_id) {
                    $schedule['formation_id'] = intval($_POST['formation_id']);
                    $schedule['instructor_id'] = intval($_POST['instructor_id']);
                    $schedule['date'] = sanitize_text_field($_POST['date']);
                    $schedule['start_time'] = sanitize_text_field($_POST['start_time']);
                    $schedule['end_time'] = sanitize_text_field($_POST['end_time']);
                    $schedule['room'] = sanitize_text_field($_POST['room']);
                    $schedule['type'] = sanitize_text_field($_POST['type']);
                    $schedule['notes'] = sanitize_textarea_field($_POST['notes']);
                    break;
                }
            }
            
            update_option('training_center_schedules', $schedules);
            echo '<div class="notice notice-success"><p>' . __('Emploi du temps modifié avec succès.', 'training-center') . '</p></div>';
            break;
            
        case 'delete_schedule':
            $schedule_id = sanitize_text_field($_POST['schedule_id']);
            $schedules = get_option('training_center_schedules', array());
            $schedules = array_filter($schedules, function($schedule) use ($schedule_id) {
                return $schedule['id'] !== $schedule_id;
            });
            update_option('training_center_schedules', array_values($schedules));
            
            echo '<div class="notice notice-success"><p>' . __('Emploi du temps supprimé.', 'training-center') . '</p></div>';
            break;
            
        case 'duplicate_schedule':
            $schedule_id = sanitize_text_field($_POST['schedule_id']);
            $schedules = get_option('training_center_schedules', array());
            
            foreach ($schedules as $schedule) {
                if ($schedule['id'] === $schedule_id) {
                    $new_schedule = $schedule;
                    $new_schedule['id'] = uniqid();
                    $new_schedule['date'] = sanitize_text_field($_POST['new_date']);
                    $schedules[] = $new_schedule;
                    break;
                }
            }
            
            update_option('training_center_schedules', $schedules);
            echo '<div class="notice notice-success"><p>' . __('Créneau dupliqué avec succès.', 'training-center') . '</p></div>';
            break;
    }
}

// Récupérer les données
$schedules = get_option('training_center_schedules', array());
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
$instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));

// Filtres
$selected_month = isset($_GET['month']) ? sanitize_text_field($_GET['month']) : date('Y-m');
$selected_formation = isset($_GET['formation']) ? intval($_GET['formation']) : '';
$selected_instructor = isset($_GET['instructor']) ? intval($_GET['instructor']) : '';
$view_mode = isset($_GET['view']) ? sanitize_text_field($_GET['view']) : 'month';

// Filtrer les emplois du temps
$filtered_schedules = $schedules;

if ($selected_formation) {
    $filtered_schedules = array_filter($filtered_schedules, function($schedule) use ($selected_formation) {
        return $schedule['formation_id'] == $selected_formation;
    });
}

if ($selected_instructor) {
    $filtered_schedules = array_filter($filtered_schedules, function($schedule) use ($selected_instructor) {
        return $schedule['instructor_id'] == $selected_instructor;
    });
}

// Filtrer par mois
if ($view_mode === 'month') {
    $filtered_schedules = array_filter($filtered_schedules, function($schedule) use ($selected_month) {
        return date('Y-m', strtotime($schedule['date'])) === $selected_month;
    });
}

// Récupérer le créneau à modifier
$edit_schedule = null;
if (isset($_GET['edit']) && $_GET['edit']) {
    $edit_id = sanitize_text_field($_GET['edit']);
    foreach ($schedules as $schedule) {
        if ($schedule['id'] === $edit_id) {
            $edit_schedule = $schedule;
            break;
        }
    }
}
?>

<div class="wrap">
    <h1><?php _e('Gestion des Emplois du Temps', 'training-center'); ?></h1>

    <!-- Filtres et navigation -->
    <div class="schedule-controls" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0;"><?php _e('Planification', 'training-center'); ?></h2>
            <div style="display: flex; gap: 10px;">
                <button type="button" class="button button-primary" onclick="toggleAddForm()">
                    <?php _e('Ajouter un Créneau', 'training-center'); ?>
                </button>
                <button type="button" class="button button-secondary" onclick="exportSchedule()">
                    <?php _e('Exporter Planning', 'training-center'); ?>
                </button>
            </div>
        </div>

        <!-- Navigation et filtres -->
        <form method="get" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; align-items: center;">
            <input type="hidden" name="page" value="training-center-schedule">
            
            <div>
                <label for="view-mode"><?php _e('Vue:', 'training-center'); ?></label>
                <select name="view" id="view-mode" onchange="this.form.submit()">
                    <option value="month" <?php selected($view_mode, 'month'); ?>><?php _e('Mensuelle', 'training-center'); ?></option>
                    <option value="week" <?php selected($view_mode, 'week'); ?>><?php _e('Hebdomadaire', 'training-center'); ?></option>
                    <option value="list" <?php selected($view_mode, 'list'); ?>><?php _e('Liste', 'training-center'); ?></option>
                </select>
            </div>
            
            <div>
                <label for="month-filter"><?php _e('Mois:', 'training-center'); ?></label>
                <input type="month" id="month-filter" name="month" value="<?php echo esc_attr($selected_month); ?>" onchange="this.form.submit()">
            </div>
            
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
                <label for="instructor-filter"><?php _e('Formateur:', 'training-center'); ?></label>
                <select name="instructor" id="instructor-filter" onchange="this.form.submit()">
                    <option value=""><?php _e('Tous', 'training-center'); ?></option>
                    <?php foreach ($instructors as $instructor) : ?>
                        <option value="<?php echo $instructor->ID; ?>" <?php selected($selected_instructor, $instructor->ID); ?>>
                            <?php echo $instructor->post_title; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <a href="<?php echo admin_url('admin.php?page=training-center-schedule'); ?>" class="button">
                    <?php _e('Réinitialiser', 'training-center'); ?>
                </a>
            </div>
        </form>

        <!-- Navigation mois précédent/suivant -->
        <div style="display: flex; justify-content: center; gap: 20px; margin-top: 15px;">
            <?php
            $prev_month = date('Y-m', strtotime($selected_month . '-01 -1 month'));
            $next_month = date('Y-m', strtotime($selected_month . '-01 +1 month'));
            ?>
            <a href="?page=training-center-schedule&month=<?php echo $prev_month; ?>&formation=<?php echo $selected_formation; ?>&instructor=<?php echo $selected_instructor; ?>&view=<?php echo $view_mode; ?>" class="button">
                ← <?php echo date('F Y', strtotime($prev_month . '-01')); ?>
            </a>
            <strong style="padding: 8px 16px; background: #f0f0f0; border-radius: 4px;">
                <?php echo date('F Y', strtotime($selected_month . '-01')); ?>
            </strong>
            <a href="?page=training-center-schedule&month=<?php echo $next_month; ?>&formation=<?php echo $selected_formation; ?>&instructor=<?php echo $selected_instructor; ?>&view=<?php echo $view_mode; ?>" class="button">
                <?php echo date('F Y', strtotime($next_month . '-01')); ?> →
            </a>
        </div>
    </div>

    <!-- Formulaire d'ajout/modification -->
    <div id="schedule-form" class="schedule-form" style="display: <?php echo $edit_schedule ? 'block' : 'none'; ?>; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3><?php echo $edit_schedule ? __('Modifier le Créneau', 'training-center') : __('Ajouter un Créneau', 'training-center'); ?></h3>
        <form method="post">
            <?php wp_nonce_field('schedule_action'); ?>
            <input type="hidden" name="action" value="<?php echo $edit_schedule ? 'edit_schedule' : 'add_schedule'; ?>">
            <?php if ($edit_schedule) : ?>
                <input type="hidden" name="schedule_id" value="<?php echo $edit_schedule['id']; ?>">
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <table class="form-table">
                    <tr>
                        <th><label for="formation_id"><?php _e('Formation', 'training-center'); ?></label></th>
                        <td>
                            <select name="formation_id" id="formation_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                                <?php foreach ($formations as $formation) : ?>
                                    <option value="<?php echo $formation->ID; ?>" <?php selected($edit_schedule ? $edit_schedule['formation_id'] : '', $formation->ID); ?>>
                                        <?php echo $formation->post_title; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="instructor_id"><?php _e('Formateur', 'training-center'); ?></label></th>
                        <td>
                            <select name="instructor_id" id="instructor_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner un formateur', 'training-center'); ?></option>
                                <?php foreach ($instructors as $instructor) : ?>
                                    <option value="<?php echo $instructor->ID; ?>" <?php selected($edit_schedule ? $edit_schedule['instructor_id'] : '', $instructor->ID); ?>>
                                        <?php echo $instructor->post_title; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="date"><?php _e('Date', 'training-center'); ?></label></th>
                        <td><input type="date" name="date" id="date" value="<?php echo $edit_schedule ? $edit_schedule['date'] : ''; ?>" required style="width: 100%;"></td>
                    </tr>
                    <tr>
                        <th><label for="start_time"><?php _e('Heure de début', 'training-center'); ?></label></th>
                        <td><input type="time" name="start_time" id="start_time" value="<?php echo $edit_schedule ? $edit_schedule['start_time'] : ''; ?>" required style="width: 100%;"></td>
                    </tr>
                </table>
                
                <table class="form-table">
                    <tr>
                        <th><label for="end_time"><?php _e('Heure de fin', 'training-center'); ?></label></th>
                        <td><input type="time" name="end_time" id="end_time" value="<?php echo $edit_schedule ? $edit_schedule['end_time'] : ''; ?>" required style="width: 100%;"></td>
                    </tr>
                    <tr>
                        <th><label for="room"><?php _e('Salle', 'training-center'); ?></label></th>
                        <td><input type="text" name="room" id="room" value="<?php echo $edit_schedule ? $edit_schedule['room'] : ''; ?>" class="regular-text" style="width: 100%;"></td>
                    </tr>
                    <tr>
                        <th><label for="type"><?php _e('Type de cours', 'training-center'); ?></label></th>
                        <td>
                            <select name="type" id="type" style="width: 100%;">
                                <option value="cours" <?php selected($edit_schedule ? $edit_schedule['type'] : '', 'cours'); ?>><?php _e('Cours', 'training-center'); ?></option>
                                <option value="tp" <?php selected($edit_schedule ? $edit_schedule['type'] : '', 'tp'); ?>><?php _e('Travaux Pratiques', 'training-center'); ?></option>
                                <option value="examen" <?php selected($edit_schedule ? $edit_schedule['type'] : '', 'examen'); ?>><?php _e('Examen', 'training-center'); ?></option>
                                <option value="conference" <?php selected($edit_schedule ? $edit_schedule['type'] : '', 'conference'); ?>><?php _e('Conférence', 'training-center'); ?></option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="notes"><?php _e('Notes', 'training-center'); ?></label></th>
                        <td><textarea name="notes" id="notes" rows="3" style="width: 100%;"><?php echo $edit_schedule ? $edit_schedule['notes'] : ''; ?></textarea></td>
                    </tr>
                </table>
            </div>
            
            <p class="submit">
                <button type="submit" class="button button-primary">
                    <?php echo $edit_schedule ? __('Modifier', 'training-center') : __('Ajouter', 'training-center'); ?>
                </button>
                <button type="button" class="button" onclick="cancelEdit()">
                    <?php _e('Annuler', 'training-center'); ?>
                </button>
                <?php if ($edit_schedule) : ?>
                    <button type="button" class="button button-secondary" onclick="duplicateSchedule('<?php echo $edit_schedule['id']; ?>')">
                        <?php _e('Dupliquer', 'training-center'); ?>
                    </button>
                <?php endif; ?>
            </p>
        </form>
    </div>

    <!-- Vue calendrier -->
    <?php if ($view_mode === 'month') : ?>
        <div class="schedule-calendar" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
            <h3><?php _e('Vue Calendrier', 'training-center'); ?> - <?php echo date('F Y', strtotime($selected_month . '-01')); ?></h3>
            
            <?php
            // Générer le calendrier du mois
            $first_day = new DateTime($selected_month . '-01');
            $last_day = new DateTime($selected_month . '-' . $first_day->format('t'));
            $start_week = clone $first_day;
            $start_week->modify('monday this week');
            
            $current_date = clone $start_week;
            ?>
            
            <div class="calendar-grid" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 1px; background: #ddd; border: 1px solid #ddd;">
                <!-- En-tête des jours -->
                <?php 
                $days = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
                foreach ($days as $day) : ?>
                    <div style="background: #f5f5f5; padding: 10px; font-weight: bold; text-align: center;">
                        <?php echo $day; ?>
                    </div>
                <?php endforeach; ?>
                
                <!-- Jours du calendrier -->
                <?php for ($week = 0; $week < 6; $week++) : ?>
                    <?php for ($day = 0; $day < 7; $day++) : ?>
                        <?php
                        $is_current_month = $current_date->format('Y-m') === $selected_month;
                        $is_today = $current_date->format('Y-m-d') === date('Y-m-d');
                        $date_str = $current_date->format('Y-m-d');
                        
                        // Récupérer les créneaux pour ce jour
                        $day_schedules = array_filter($filtered_schedules, function($schedule) use ($date_str) {
                            return $schedule['date'] === $date_str;
                        });
                        ?>
                        <div style="background: <?php echo $is_current_month ? '#fff' : '#f9f9f9'; ?>; padding: 5px; min-height: 100px; position: relative; border: <?php echo $is_today ? '2px solid #1e88e5' : '1px solid #eee'; ?>;">
                            <div style="font-weight: <?php echo $is_today ? 'bold' : 'normal'; ?>; color: <?php echo $is_current_month ? '#333' : '#999'; ?>; margin-bottom: 5px;">
                                <?php echo $current_date->format('j'); ?>
                            </div>
                            
                            <?php foreach ($day_schedules as $schedule) : 
                                $formation = get_post($schedule['formation_id']);
                                $type_colors = array(
                                    'cours' => '#1e88e5',
                                    'tp' => '#4caf50',
                                    'examen' => '#f44336',
                                    'conference' => '#ff9800'
                                );
                                $color = $type_colors[$schedule['type']] ?? '#666';
                            ?>
                                <div class="schedule-item" style="background: <?php echo $color; ?>; color: white; padding: 2px 4px; border-radius: 3px; font-size: 10px; margin-bottom: 2px; cursor: pointer;" 
                                     onclick="editSchedule('<?php echo $schedule['id']; ?>')" title="<?php echo $formation ? $formation->post_title : 'Formation supprimée'; ?> - <?php echo $schedule['start_time'] . '-' . $schedule['end_time']; ?>">
                                    <div style="font-weight: bold;"><?php echo substr($formation ? $formation->post_title : 'N/A', 0, 15); ?></div>
                                    <div><?php echo $schedule['start_time']; ?></div>
                                </div>
                            <?php endforeach; ?>
                            
                            <!-- Bouton d'ajout rapide -->
                            <button onclick="quickAdd('<?php echo $date_str; ?>')" style="position: absolute; bottom: 2px; right: 2px; background: #ddd; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 12px; cursor: pointer; opacity: 0.7;" title="<?php _e('Ajouter un créneau', 'training-center'); ?>">+</button>
                        </div>
                        <?php $current_date->add(new DateInterval('P1D')); ?>
                    <?php endfor; ?>
                    <?php if ($current_date > $last_day && $week < 5) break; ?>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Vue liste -->
    <div class="schedule-list" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3><?php _e('Liste des Créneaux', 'training-center'); ?></h3>
        
        <?php if (!empty($filtered_schedules)) : ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Date', 'training-center'); ?></th>
                        <th><?php _e('Heure', 'training-center'); ?></th>
                        <th><?php _e('Formation', 'training-center'); ?></th>
                        <th><?php _e('Formateur', 'training-center'); ?></th>
                        <th><?php _e('Salle', 'training-center'); ?></th>
                        <th><?php _e('Type', 'training-center'); ?></th>
                        <th><?php _e('Étudiants', 'training-center'); ?></th>
                        <th><?php _e('Actions', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Trier par date et heure
                    usort($filtered_schedules, function($a, $b) {
                        $date_cmp = strcmp($a['date'], $b['date']);
                        if ($date_cmp === 0) {
                            return strcmp($a['start_time'], $b['start_time']);
                        }
                        return $date_cmp;
                    });
                    
                    $type_colors = array(
                        'cours' => '#1e88e5',
                        'tp' => '#4caf50',
                        'examen' => '#f44336',
                        'conference' => '#ff9800'
                    );
                    
                    foreach ($filtered_schedules as $schedule) :
                        $formation = get_post($schedule['formation_id']);
                        $instructor = get_post($schedule['instructor_id']);
                        
                        // Compter les étudiants de cette formation
                        $students_count = 0;
                        if ($formation) {
                            $students = get_posts(array(
                                'post_type' => 'etudiant',
                                'posts_per_page' => -1,
                                'meta_key' => 'formation',
                                'meta_value' => $formation->ID
                            ));
                            $students_count = count($students);
                        }
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo date('d/m/Y', strtotime($schedule['date'])); ?></strong><br>
                                <small><?php echo date('l', strtotime($schedule['date'])); ?></small>
                            </td>
                            <td>
                                <?php echo $schedule['start_time'] . ' - ' . $schedule['end_time']; ?><br>
                                <small><?php 
                                $duration = (strtotime($schedule['end_time']) - strtotime($schedule['start_time'])) / 3600;
                                echo $duration . 'h';
                                ?></small>
                            </td>
                            <td>
                                <?php if ($formation) : ?>
                                    <strong><?php echo $formation->post_title; ?></strong><br>
                                    <small><?php echo get_post_meta($formation->ID, 'level', true) ?: 'Tous niveaux'; ?></small>
                                <?php else : ?>
                                    <em><?php _e('Formation supprimée', 'training-center'); ?></em>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($instructor) : ?>
                                    <strong><?php echo $instructor->post_title; ?></strong><br>
                                    <small><?php echo get_post_meta($instructor->ID, 'specialty', true) ?: 'Formateur'; ?></small>
                                <?php else : ?>
                                    <em><?php _e('Non assigné', 'training-center'); ?></em>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($schedule['room']) : ?>
                                    <strong><?php echo $schedule['room']; ?></strong>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="background: <?php echo $type_colors[$schedule['type']] ?? '#666'; ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                    <?php echo ucfirst($schedule['type']); ?>
                                </span>
                            </td>
                            <td>
                                <strong><?php echo $students_count; ?></strong> <?php _e('étudiants', 'training-center'); ?>
                                <?php if ($students_count > 0) : ?>
                                    <br><a href="<?php echo admin_url('admin.php?page=training-center-students&formation=' . $schedule['formation_id']); ?>" style="font-size: 11px;"><?php _e('Voir liste', 'training-center'); ?></a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <a href="?page=training-center-schedule&edit=<?php echo $schedule['id']; ?>&month=<?php echo $selected_month; ?>&formation=<?php echo $selected_formation; ?>&instructor=<?php echo $selected_instructor; ?>" 
                                       class="button button-small" title="<?php _e('Modifier', 'training-center'); ?>">
                                        ✏️
                                    </a>
                                    
                                    <button onclick="duplicateSchedule('<?php echo $schedule['id']; ?>')" 
                                            class="button button-small" title="<?php _e('Dupliquer', 'training-center'); ?>">
                                        📋
                                    </button>
                                    
                                    <a href="<?php echo admin_url('admin.php?page=training-center-absences&schedule=' . $schedule['id']); ?>" 
                                       class="button button-small" title="<?php _e('Absences', 'training-center'); ?>">
                                        📊
                                    </a>
                                    
                                    <form method="post" style="display: inline;" onsubmit="return confirm('<?php _e('Supprimer ce créneau ?', 'training-center'); ?>')">
                                        <?php wp_nonce_field('schedule_action'); ?>
                                        <input type="hidden" name="action" value="delete_schedule">
                                        <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                        <button type="submit" class="button button-small" style="background: #f44336; color: white; border: none;" title="<?php _e('Supprimer', 'training-center'); ?>">
                                            🗑️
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
                <h4><?php _e('Aucun créneau trouvé', 'training-center'); ?></h4>
                <p><?php _e('Aucun créneau ne correspond aux critères sélectionnés.', 'training-center'); ?></p>
                <button onclick="toggleAddForm()" class="button button-primary">
                    <?php _e('Ajouter le premier créneau', 'training-center'); ?>
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Statistiques -->
    <div class="schedule-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 24px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
                <?php echo count($schedules); ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Total Créneaux', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 24px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
                <?php echo count($filtered_schedules); ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Créneaux Filtrés', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 24px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
                <?php echo count($formations); ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Formations Actives', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 24px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
                <?php echo count($instructors); ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Formateurs', 'training-center'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de duplication -->
<div id="duplicate-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 400px;">
        <h3><?php _e('Dupliquer le créneau', 'training-center'); ?></h3>
        <form method="post" id="duplicate-form">
            <?php wp_nonce_field('schedule_action'); ?>
            <input type="hidden" name="action" value="duplicate_schedule">
            <input type="hidden" name="schedule_id" id="duplicate-schedule-id">
            
            <p>
                <label for="new-date"><?php _e('Nouvelle date:', 'training-center'); ?></label><br>
                <input type="date" name="new_date" id="new-date" required style="width: 100%; padding: 8px;">
            </p>
            
            <p>
                <button type="submit" class="button button-primary"><?php _e('Dupliquer', 'training-center'); ?></button>
                <button type="button" class="button" onclick="closeDuplicateModal()"><?php _e('Annuler', 'training-center'); ?></button>
            </p>
        </form>
    </div>
</div>

<script>
function toggleAddForm() {
    const form = document.getElementById('schedule-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function cancelEdit() {
    window.location.href = '<?php echo admin_url('admin.php?page=training-center-schedule&month=' . $selected_month . '&formation=' . $selected_formation . '&instructor=' . $selected_instructor); ?>';
}

function editSchedule(scheduleId) {
    window.location.href = `?page=training-center-schedule&edit=${scheduleId}&month=<?php echo $selected_month; ?>&formation=<?php echo $selected_formation; ?>&instructor=<?php echo $selected_instructor; ?>`;
}

function quickAdd(date) {
    document.getElementById('date').value = date;
    toggleAddForm();
}

function duplicateSchedule(scheduleId) {
    document.getElementById('duplicate-schedule-id').value = scheduleId;
    document.getElementById('duplicate-modal').style.display = 'block';
}

function closeDuplicateModal() {
    document.getElementById('duplicate-modal').style.display = 'none';
}

function exportSchedule() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.href = window.location.pathname + '?' + params.toString();
}

// Auto-refresh toutes les 5 minutes
setInterval(function() {
    if (document.visibilityState === 'visible') {
        location.reload();
    }
}, 300000);

// Validation des heures
document.getElementById('start_time').addEventListener('change', function() {
    const endTime = document.getElementById('end_time');
    if (this.value && endTime.value && this.value >= endTime.value) {
        alert('<?php _e("L\'heure de début doit être antérieure à l\'heure de fin.", "training-center"); ?>');
        this.focus();
    }
});

document.getElementById('end_time').addEventListener('change', function() {
    const startTime = document.getElementById('start_time');
    if (this.value && startTime.value && this.value <= startTime.value) {
        alert('<?php _e("L\'heure de fin doit être postérieure à l\'heure de début.", "training-center"); ?>');
        this.focus();
    }
});
</script>

<style>
.schedule-item:hover {
    opacity: 0.8;
    cursor: pointer;
}

.calendar-grid > div {
    border: 1px solid #ddd;
}

.calendar-grid > div:hover {
    background-color: #f8f9fa !important;
}

@media (max-width: 768px) {
    .schedule-controls form {
        grid-template-columns: 1fr !important;
    }
    
    .calendar-grid {
        font-size: 10px;
    }
    
    .schedule-stats {
        grid-template-columns: 1fr 1fr;
    }
    
    .schedule-form > form > div {
        grid-template-columns: 1fr !important;
    }
}
</style>