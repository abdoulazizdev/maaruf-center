<?php
/**
 * Widgets pour le tableau de bord des absences
 */

// Widget d'alerte pour les étudiants à risque
function render_at_risk_students_widget() {
    $at_risk_students = get_at_risk_students(15);
    
    if (empty($at_risk_students)) {
        return '<div style="text-align: center; padding: 20px; color: #4caf50;">
                    <h4>✅ Aucun étudiant à risque</h4>
                    <p>Tous les étudiants ont un taux d\'absentéisme acceptable.</p>
                </div>';
    }
    
    $output = '<div class="at-risk-widget">';
    $output .= '<h4 style="color: #f44336; margin-bottom: 15px;">⚠️ Étudiants à Risque (' . count($at_risk_students) . ')</h4>';
    
    foreach (array_slice($at_risk_students, 0, 5) as $data) {
        $student = $data['student'];
        $stats = $data['stats'];
        $formation = get_post($data['formation_id']);
        
        $output .= '<div style="padding: 10px; margin-bottom: 10px; background: #ffebee; border-left: 4px solid #f44336; border-radius: 4px;">';
        $output .= '<div style="font-weight: bold;">' . $student->post_title . '</div>';
        $output .= '<div style="font-size: 12px; color: #666;">' . ($formation ? $formation->post_title : 'Formation inconnue') . '</div>';
        $output .= '<div style="font-size: 14px; color: #f44336; font-weight: bold;">' . $stats['absence_rate'] . '% d\'absences</div>';
        $output .= '<div style="font-size: 12px; color: #999;">' . $stats['total_absences'] . ' absences • ' . $stats['total_hours_absent'] . 'h perdues</div>';
        $output .= '</div>';
    }
    
    if (count($at_risk_students) > 5) {
        $output .= '<div style="text-align: center; margin-top: 15px;">';
        $output .= '<a href="' . admin_url('admin.php?page=training-center-absences&view=stats') . '" class="button button-secondary">';
        $output .= 'Voir tous (' . count($at_risk_students) . ')';
        $output .= '</a>';
        $output .= '</div>';
    }
    
    $output .= '</div>';
    
    return $output;
}

// Widget de statistiques rapides
function render_absence_quick_stats_widget($period = 'month') {
    $absences = get_option('training_center_absences', array());
    
    // Filtrer par période
    $start_date = '';
    switch ($period) {
        case 'week':
            $start_date = date('Y-m-d', strtotime('-1 week'));
            break;
        case 'month':
            $start_date = date('Y-m-d', strtotime('-1 month'));
            break;
        case 'year':
            $start_date = date('Y-m-d', strtotime('-1 year'));
            break;
    }
    
    $period_absences = array_filter($absences, function($absence) use ($start_date) {
        return $absence['date'] >= $start_date;
    });
    
    $total_absences = count($period_absences);
    $total_hours = array_sum(array_column($period_absences, 'duration'));
    $justified_count = count(array_filter($period_absences, function($a) { return $a['justified']; }));
    $unique_students = count(array_unique(array_column($period_absences, 'student_id')));
    
    $period_labels = array(
        'week' => 'cette semaine',
        'month' => 'ce mois',
        'year' => 'cette année'
    );
    
    $output = '<div class="absence-quick-stats">';
    $output .= '<h4>📊 Absences ' . $period_labels[$period] . '</h4>';
    
    $output .= '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">';
    
    $output .= '<div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">';
    $output .= '<div style="font-size: 24px; font-weight: bold; color: #f44336;">' . $total_absences . '</div>';
    $output .= '<div style="font-size: 12px; color: #666;">Total</div>';
    $output .= '</div>';
    
    $output .= '<div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">';
    $output .= '<div style="font-size: 24px; font-weight: bold; color: #ff9800;">' . number_format($total_hours, 1) . 'h</div>';
    $output .= '<div style="font-size: 12px; color: #666;">Heures perdues</div>';
    $output .= '</div>';
    
    $output .= '<div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">';
    $output .= '<div style="font-size: 24px; font-weight: bold; color: #4caf50;">' . $justified_count . '</div>';
    $output .= '<div style="font-size: 12px; color: #666;">Justifiées</div>';
    $output .= '</div>';
    
    $output .= '<div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">';
    $output .= '<div style="font-size: 24px; font-weight: bold; color: #1e88e5;">' . $unique_students . '</div>';
    $output .= '<div style="font-size: 12px; color: #666;">Étudiants</div>';
    $output .= '</div>';
    
    $output .= '</div>';
    
    $output .= '<div style="text-align: center; margin-top: 15px;">';
    $output .= '<a href="' . admin_url('admin.php?page=training-center-absences') . '" class="button button-primary">Gérer les absences</a>';
    $output .= '</div>';
    
    $output .= '</div>';
    
    return $output;
}

// Widget de tendance des absences
function render_absence_trend_widget() {
    $stats = get_absence_statistics_by_period('month');
    
    // Prendre les 6 derniers mois
    $recent_months = array_slice($stats, -6, 6, true);
    
    if (empty($recent_months)) {
        return '<div style="text-align: center; padding: 20px; color: #666;">
                    <h4>📈 Tendance des Absences</h4>
                    <p>Pas assez de données pour afficher la tendance.</p>
                </div>';
    }
    
    $output = '<div class="absence-trend-widget">';
    $output .= '<h4>📈 Tendance des Absences (6 derniers mois)</h4>';
    
    $max_count = max(array_column($recent_months, 'count'));
    
    $output .= '<div style="margin-top: 15px;">';
    foreach ($recent_months as $month => $data) {
        $month_name = date('M Y', strtotime($month . '-01'));
        $percentage = $max_count > 0 ? ($data['count'] / $max_count) * 100 : 0;
        
        $output .= '<div style="margin-bottom: 10px;">';
        $output .= '<div style="display: flex; justify-content: space-between; margin-bottom: 3px;">';
        $output .= '<span style="font-size: 12px;">' . $month_name . '</span>';
        $output .= '<span style="font-size: 12px; font-weight: bold;">' . $data['count'] . '</span>';
        $output .= '</div>';
        $output .= '<div style="background: #e0e0e0; height: 6px; border-radius: 3px; overflow: hidden;">';
        $output .= '<div style="background: #f44336; height: 100%; width: ' . $percentage . '%; border-radius: 3px;"></div>';
        $output .= '</div>';
        $output .= '</div>';
    }
    $output .= '</div>';
    
    $output .= '</div>';
    
    return $output;
}

// Ajouter les widgets au tableau de bord admin
add_action('wp_dashboard_setup', function() {
    if (current_user_can('manage_students')) {
        wp_add_dashboard_widget(
            'training_center_at_risk_students',
            'Étudiants à Risque - Absentéisme',
            'render_at_risk_students_widget'
        );
        
        wp_add_dashboard_widget(
            'training_center_absence_stats',
            'Statistiques d\'Absence',
            function() { echo render_absence_quick_stats_widget('month'); }
        );
        
        wp_add_dashboard_widget(
            'training_center_absence_trend',
            'Tendance des Absences',
            'render_absence_trend_widget'
        );
    }
});
?>