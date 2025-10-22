<?php
/**
 * Fonctions AJAX pour la gestion des absences
 */

// AJAX pour charger les étudiants d'une formation
add_action('wp_ajax_load_formation_students', 'ajax_load_formation_students');
function ajax_load_formation_students() {
    check_ajax_referer('training_center_nonce', 'nonce');
    
    if (!current_user_can('manage_students')) {
        wp_die('Permissions insuffisantes');
    }
    
    $formation_id = intval($_POST['formation_id']);
    
    $students = get_posts(array(
        'post_type' => 'etudiant',
        'posts_per_page' => -1,
        'meta_key' => 'formation',
        'meta_value' => $formation_id
    ));
    
    $response = array();
    foreach ($students as $student) {
        $response[] = array(
            'id' => $student->ID,
            'name' => $student->post_title,
            'email' => get_post_meta($student->ID, 'email', true)
        );
    }
    
    wp_send_json_success($response);
}

// AJAX pour générer un rapport d'étudiant
add_action('wp_ajax_generate_student_absence_report', 'ajax_generate_student_absence_report');
function ajax_generate_student_absence_report() {
    check_ajax_referer('training_center_nonce', 'nonce');
    
    if (!current_user_can('manage_students')) {
        wp_die('Permissions insuffisantes');
    }
    
    $student_id = intval($_POST['student_id']);
    $date_from = sanitize_text_field($_POST['date_from'] ?? '');
    $date_to = sanitize_text_field($_POST['date_to'] ?? '');
    
    $student = get_post($student_id);
    if (!$student) {
        wp_send_json_error('Étudiant non trouvé');
    }
    
    $formation_id = get_post_meta($student_id, 'formation', true);
    $formation = $formation_id ? get_post($formation_id) : null;
    
    // Récupérer les absences de l'étudiant
    $absences = get_option('training_center_absences', array());
    $student_absences = array_filter($absences, function($absence) use ($student_id, $date_from, $date_to) {
        if ($absence['student_id'] != $student_id) return false;
        if ($date_from && $absence['date'] < $date_from) return false;
        if ($date_to && $absence['date'] > $date_to) return false;
        return true;
    });
    
    // Calculer les statistiques
    $stats = calculate_student_absence_rate($student_id, $formation_id, $date_from, $date_to);
    
    // Grouper par mois
    $monthly_data = array();
    foreach ($student_absences as $absence) {
        $month = substr($absence['date'], 0, 7);
        if (!isset($monthly_data[$month])) {
            $monthly_data[$month] = array('count' => 0, 'hours' => 0);
        }
        $monthly_data[$month]['count']++;
        $monthly_data[$month]['hours'] += floatval($absence['duration']);
    }
    
    $response = array(
        'student' => array(
            'id' => $student->ID,
            'name' => $student->post_title,
            'email' => get_post_meta($student_id, 'email', true)
        ),
        'formation' => $formation ? array(
            'id' => $formation->ID,
            'name' => $formation->post_title
        ) : null,
        'period' => array(
            'from' => $date_from ?: 'Début',
            'to' => $date_to ?: 'Aujourd\'hui'
        ),
        'stats' => $stats,
        'absences' => array_values($student_absences),
        'monthly_data' => $monthly_data
    );
    
    wp_send_json_success($response);
}

// AJAX pour obtenir les statistiques d'absence en temps réel
add_action('wp_ajax_get_absence_dashboard_stats', 'ajax_get_absence_dashboard_stats');
function ajax_get_absence_dashboard_stats() {
    check_ajax_referer('training_center_nonce', 'nonce');
    
    if (!current_user_can('manage_students')) {
        wp_die('Permissions insuffisantes');
    }
    
    $period = sanitize_text_field($_POST['period'] ?? 'month');
    $formation_id = intval($_POST['formation_id'] ?? 0);
    
    $stats = get_absence_statistics_by_period($period, $formation_id ?: null);
    $at_risk_students = get_at_risk_students(15);
    
    $response = array(
        'period_stats' => $stats,
        'at_risk_students' => array_slice($at_risk_students, 0, 10), // Top 10
        'total_at_risk' => count($at_risk_students)
    );
    
    wp_send_json_success($response);
}

// AJAX pour marquer une absence comme justifiée/non justifiée
add_action('wp_ajax_toggle_absence_justification', 'ajax_toggle_absence_justification');
function ajax_toggle_absence_justification() {
    check_ajax_referer('training_center_nonce', 'nonce');
    
    if (!current_user_can('manage_students')) {
        wp_die('Permissions insuffisantes');
    }
    
    $absence_id = sanitize_text_field($_POST['absence_id']);
    $justified = intval($_POST['justified']);
    $justification = sanitize_textarea_field($_POST['justification'] ?? '');
    
    $absences = get_option('training_center_absences', array());
    
    foreach ($absences as &$absence) {
        if ($absence['id'] === $absence_id) {
            $absence['justified'] = $justified;
            $absence['justification'] = $justification;
            break;
        }
    }
    
    update_option('training_center_absences', $absences);
    
    wp_send_json_success(array(
        'message' => $justified ? 'Absence marquée comme justifiée' : 'Absence marquée comme non justifiée'
    ));
}

// AJAX pour obtenir le calendrier des absences
add_action('wp_ajax_get_absence_calendar', 'ajax_get_absence_calendar');
function ajax_get_absence_calendar() {
    check_ajax_referer('training_center_nonce', 'nonce');
    
    if (!current_user_can('manage_students')) {
        wp_die('Permissions insuffisantes');
    }
    
    $year = intval($_POST['year'] ?? date('Y'));
    $month = intval($_POST['month'] ?? date('n'));
    $formation_id = intval($_POST['formation_id'] ?? 0);
    
    $absences = get_option('training_center_absences', array());
    
    // Filtrer par formation si spécifié
    if ($formation_id) {
        $absences = array_filter($absences, function($absence) use ($formation_id) {
            return $absence['formation_id'] == $formation_id;
        });
    }
    
    // Filtrer par mois/année
    $month_str = sprintf('%04d-%02d', $year, $month);
    $month_absences = array_filter($absences, function($absence) use ($month_str) {
        return strpos($absence['date'], $month_str) === 0;
    });
    
    // Grouper par date
    $calendar_data = array();
    foreach ($month_absences as $absence) {
        $date = $absence['date'];
        if (!isset($calendar_data[$date])) {
            $calendar_data[$date] = array(
                'count' => 0,
                'hours' => 0,
                'students' => array(),
                'absences' => array()
            );
        }
        
        $calendar_data[$date]['count']++;
        $calendar_data[$date]['hours'] += floatval($absence['duration']);
        $calendar_data[$date]['students'][$absence['student_id']] = true;
        $calendar_data[$date]['absences'][] = $absence;
    }
    
    // Nettoyer les données
    foreach ($calendar_data as &$data) {
        $data['unique_students'] = count($data['students']);
        unset($data['students']);
    }
    
    wp_send_json_success(array(
        'year' => $year,
        'month' => $month,
        'calendar_data' => $calendar_data
    ));
}
?>