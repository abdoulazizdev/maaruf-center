<?php
/**
 * Fonctions utilitaires pour la gestion des absences
 */

// Fonction pour calculer le taux d'absentéisme d'un étudiant
function calculate_student_absence_rate($student_id, $formation_id = null, $date_from = null, $date_to = null) {
    $absences = get_option('training_center_absences', array());
    
    // Filtrer les absences de l'étudiant
    $student_absences = array_filter($absences, function($absence) use ($student_id, $formation_id, $date_from, $date_to) {
        if ($absence['student_id'] != $student_id) return false;
        if ($formation_id && $absence['formation_id'] != $formation_id) return false;
        if ($date_from && $absence['date'] < $date_from) return false;
        if ($date_to && $absence['date'] > $date_to) return false;
        return true;
    });
    
    $total_absent_hours = array_sum(array_column($student_absences, 'duration'));
    
    // Calculer le total d'heures de cours (estimation basée sur la formation)
    $formation = $formation_id ? get_post($formation_id) : null;
    $total_course_hours = 100; // Valeur par défaut
    
    if ($formation) {
        $duration = get_post_meta($formation_id, 'duration', true);
        // Estimation basée sur la durée (ex: "6 mois" = 6 * 4 * 20 = 480h)
        if (preg_match('/(\d+)\s*mois/', $duration, $matches)) {
            $total_course_hours = intval($matches[1]) * 4 * 20; // mois * semaines * heures
        }
    }
    
    $absence_rate = $total_course_hours > 0 ? ($total_absent_hours / $total_course_hours) * 100 : 0;
    
    return array(
        'total_absences' => count($student_absences),
        'total_hours_absent' => $total_absent_hours,
        'total_course_hours' => $total_course_hours,
        'absence_rate' => round($absence_rate, 2),
        'justified_absences' => count(array_filter($student_absences, function($a) { return $a['justified']; }))
    );
}

// Fonction pour générer un rapport d'absence pour une formation
function generate_formation_absence_report($formation_id, $date_from = null, $date_to = null) {
    $absences = get_option('training_center_absences', array());
    $formation = get_post($formation_id);
    
    if (!$formation) return false;
    
    // Filtrer les absences de la formation
    $formation_absences = array_filter($absences, function($absence) use ($formation_id, $date_from, $date_to) {
        if ($absence['formation_id'] != $formation_id) return false;
        if ($date_from && $absence['date'] < $date_from) return false;
        if ($date_to && $absence['date'] > $date_to) return false;
        return true;
    });
    
    // Récupérer tous les étudiants de la formation
    $students = get_posts(array(
        'post_type' => 'etudiant',
        'posts_per_page' => -1,
        'meta_key' => 'formation',
        'meta_value' => $formation_id
    ));
    
    $report = array(
        'formation' => $formation,
        'period' => array(
            'from' => $date_from ?: 'Début',
            'to' => $date_to ?: 'Fin'
        ),
        'total_students' => count($students),
        'total_absences' => count($formation_absences),
        'total_hours_lost' => array_sum(array_column($formation_absences, 'duration')),
        'students_with_absences' => array(),
        'absence_by_date' => array(),
        'absence_by_reason' => array()
    );
    
    // Analyser les absences par étudiant
    foreach ($students as $student) {
        $student_absences = array_filter($formation_absences, function($a) use ($student) {
            return $a['student_id'] == $student->ID;
        });
        
        if (!empty($student_absences)) {
            $report['students_with_absences'][$student->ID] = array(
                'student' => $student,
                'absences' => $student_absences,
                'total_count' => count($student_absences),
                'total_hours' => array_sum(array_column($student_absences, 'duration')),
                'justified_count' => count(array_filter($student_absences, function($a) { return $a['justified']; }))
            );
        }
    }
    
    // Analyser les absences par date
    foreach ($formation_absences as $absence) {
        $date = $absence['date'];
        if (!isset($report['absence_by_date'][$date])) {
            $report['absence_by_date'][$date] = array(
                'count' => 0,
                'hours' => 0,
                'students' => array()
            );
        }
        $report['absence_by_date'][$date]['count']++;
        $report['absence_by_date'][$date]['hours'] += $absence['duration'];
        $report['absence_by_date'][$date]['students'][] = $absence['student_id'];
    }
    
    // Analyser les absences par motif
    foreach ($formation_absences as $absence) {
        $reason = $absence['reason'];
        if (!isset($report['absence_by_reason'][$reason])) {
            $report['absence_by_reason'][$reason] = 0;
        }
        $report['absence_by_reason'][$reason]++;
    }
    
    return $report;
}

// Fonction pour détecter les étudiants à risque (taux d'absentéisme élevé)
function get_at_risk_students($threshold = 20) {
    $students = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => -1));
    $at_risk_students = array();
    
    foreach ($students as $student) {
        $formation_id = get_post_meta($student->ID, 'formation', true);
        $stats = calculate_student_absence_rate($student->ID, $formation_id);
        
        if ($stats['absence_rate'] >= $threshold) {
            $at_risk_students[] = array(
                'student' => $student,
                'formation_id' => $formation_id,
                'stats' => $stats
            );
        }
    }
    
    // Trier par taux d'absentéisme décroissant
    usort($at_risk_students, function($a, $b) {
        return $b['stats']['absence_rate'] <=> $a['stats']['absence_rate'];
    });
    
    return $at_risk_students;
}

// Fonction pour envoyer des alertes d'absentéisme
function send_absence_alerts() {
    $at_risk_students = get_at_risk_students(15); // Seuil à 15%
    $settings = get_option('tc_general_settings', array());
    
    if (empty($at_risk_students) || !$settings['email_notifications']) {
        return false;
    }
    
    $admin_email = get_option('admin_email');
    $center_name = $settings['center_name'] ?? get_bloginfo('name');
    
    $subject = sprintf(__('Alerte Absentéisme - %s', 'training-center'), $center_name);
    
    $message = sprintf(__('Bonjour,\n\nVoici la liste des étudiants avec un taux d\'absentéisme préoccupant :\n\n', 'training-center'));
    
    foreach ($at_risk_students as $data) {
        $student = $data['student'];
        $stats = $data['stats'];
        $formation = get_post($data['formation_id']);
        
        $message .= sprintf(
            "- %s (%s) : %.1f%% d'absences (%d absences, %.1fh perdues)\n",
            $student->post_title,
            $formation ? $formation->post_title : 'Formation inconnue',
            $stats['absence_rate'],
            $stats['total_absences'],
            $stats['total_hours_absent']
        );
    }
    
    $message .= sprintf(__('\n\nConsultez le tableau de bord pour plus de détails.\n\nCordialement,\nSystème de gestion %s', 'training-center'), $center_name);
    
    return wp_mail($admin_email, $subject, $message);
}

// Fonction pour exporter les absences en CSV
function export_absences_csv($absences, $filename = 'absences.csv') {
    if (empty($absences)) return false;
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    header('Pragma: no-cache');
    header('Expires: 0');
    
    $output = fopen('php://output', 'w');
    
    // En-têtes CSV
    fputcsv($output, array(
        'Date',
        'Étudiant',
        'Email',
        'Formation',
        'Type de session',
        'Durée (heures)',
        'Motif',
        'Justifiée',
        'Justification',
        'Enregistré par',
        'Date d\'enregistrement'
    ));
    
    // Données
    foreach ($absences as $absence) {
        $student = get_post($absence['student_id']);
        $formation = get_post($absence['formation_id']);
        $recorded_by = get_user_by('ID', $absence['recorded_by']);
        
        fputcsv($output, array(
            $absence['date'],
            $student ? $student->post_title : 'Étudiant supprimé',
            $student ? get_post_meta($student->ID, 'email', true) : '',
            $formation ? $formation->post_title : 'Formation supprimée',
            $absence['session_type'],
            $absence['duration'],
            $absence['reason'],
            $absence['justified'] ? 'Oui' : 'Non',
            $absence['justification'],
            $recorded_by ? $recorded_by->display_name : 'Utilisateur supprimé',
            $absence['recorded_at']
        ));
    }
    
    fclose($output);
    exit;
}

// Fonction pour calculer les statistiques d'absentéisme par période
function get_absence_statistics_by_period($period = 'month', $formation_id = null) {
    $absences = get_option('training_center_absences', array());
    
    if ($formation_id) {
        $absences = array_filter($absences, function($absence) use ($formation_id) {
            return $absence['formation_id'] == $formation_id;
        });
    }
    
    $stats = array();
    
    foreach ($absences as $absence) {
        $date = new DateTime($absence['date']);
        
        switch ($period) {
            case 'week':
                $key = $date->format('Y-W');
                break;
            case 'month':
                $key = $date->format('Y-m');
                break;
            case 'year':
                $key = $date->format('Y');
                break;
            default:
                $key = $absence['date'];
        }
        
        if (!isset($stats[$key])) {
            $stats[$key] = array(
                'count' => 0,
                'hours' => 0,
                'justified' => 0,
                'students' => array()
            );
        }
        
        $stats[$key]['count']++;
        $stats[$key]['hours'] += $absence['duration'];
        if ($absence['justified']) {
            $stats[$key]['justified']++;
        }
        $stats[$key]['students'][$absence['student_id']] = true;
    }
    
    // Ajouter le nombre d'étudiants uniques par période
    foreach ($stats as &$stat) {
        $stat['unique_students'] = count($stat['students']);
        unset($stat['students']); // Nettoyer pour économiser la mémoire
    }
    
    ksort($stats);
    return $stats;
}

// Hook pour l'export CSV
add_action('admin_init', function() {
    if (isset($_GET['page']) && $_GET['page'] === 'training-center-absences' && isset($_GET['export']) && $_GET['export'] === 'csv') {
        if (!current_user_can('manage_students')) {
            wp_die(__('Permissions insuffisantes', 'training-center'));
        }
        
        $absences = get_option('training_center_absences', array());
        
        // Appliquer les mêmes filtres que dans l'interface
        $selected_formation = isset($_GET['formation']) ? intval($_GET['formation']) : '';
        $selected_student = isset($_GET['student']) ? intval($_GET['student']) : '';
        $date_from = isset($_GET['date_from']) ? sanitize_text_field($_GET['date_from']) : '';
        $date_to = isset($_GET['date_to']) ? sanitize_text_field($_GET['date_to']) : '';
        
        if ($selected_formation) {
            $absences = array_filter($absences, function($absence) use ($selected_formation) {
                return $absence['formation_id'] == $selected_formation;
            });
        }
        
        if ($selected_student) {
            $absences = array_filter($absences, function($absence) use ($selected_student) {
                return $absence['student_id'] == $selected_student;
            });
        }
        
        if ($date_from || $date_to) {
            $absences = array_filter($absences, function($absence) use ($date_from, $date_to) {
                $absence_date = $absence['date'];
                return (!$date_from || $absence_date >= $date_from) && (!$date_to || $absence_date <= $date_to);
            });
        }
        
        $filename = 'absences_' . date('Y-m-d') . '.csv';
        export_absences_csv($absences, $filename);
    }
});

// Tâche cron pour les alertes d'absentéisme (hebdomadaire)
add_action('wp', function() {
    if (!wp_next_scheduled('training_center_absence_alerts')) {
        wp_schedule_event(time(), 'weekly', 'training_center_absence_alerts');
    }
});

add_action('training_center_absence_alerts', 'send_absence_alerts');
?>