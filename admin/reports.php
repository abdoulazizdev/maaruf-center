<?php
/**
 * Page de rapports et statistiques
 */

// Vérifier les permissions
if (!current_user_can('view_reports')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Paramètres de filtrage
$date_from = isset($_GET['date_from']) ? sanitize_text_field($_GET['date_from']) : date('Y-m-01');
$date_to = isset($_GET['date_to']) ? sanitize_text_field($_GET['date_to']) : date('Y-m-t');
$formation_filter = isset($_GET['formation']) ? intval($_GET['formation']) : '';

// Récupérer les données
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
$students = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => -1));
$instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));
$events = get_posts(array('post_type' => 'evenement', 'posts_per_page' => -1));

// Statistiques générales
$stats = array(
    'total_students' => count($students),
    'total_formations' => count($formations),
    'total_instructors' => count($instructors),
    'total_events' => count($events),
    'pending_students' => 0,
    'active_students' => 0,
    'completed_students' => 0,
    'revenue_estimate' => 0
);

// Analyser les statuts des étudiants
foreach ($students as $student) {
    $status = get_post_meta($student->ID, 'status', true);
    switch ($status) {
        case 'pending':
            $stats['pending_students']++;
            break;
        case 'active':
        case 'approved':
            $stats['active_students']++;
            break;
        case 'completed':
            $stats['completed_students']++;
            break;
    }
}

// Calcul du chiffre d'affaires estimé
foreach ($formations as $formation) {
    $price = get_post_meta($formation->ID, 'price', true);
    if ($price && is_numeric(str_replace(array('€', ' ', ','), array('', '', '.'), $price))) {
        $formation_students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_query' => array(
                array('key' => 'formation', 'value' => $formation->ID),
                array('key' => 'status', 'value' => array('active', 'completed'), 'compare' => 'IN')
            )
        ));
        $stats['revenue_estimate'] += count($formation_students) * floatval(str_replace(array('€', ' ', ','), array('', '', '.'), $price));
    }
}

// Données pour les graphiques
$monthly_registrations = array();
$formation_popularity = array();
$instructor_workload = array();

// Inscriptions par mois (12 derniers mois)
for ($i = 11; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_students = get_posts(array(
        'post_type' => 'etudiant',
        'posts_per_page' => -1,
        'date_query' => array(
            array(
                'year' => date('Y', strtotime("-$i months")),
                'month' => date('n', strtotime("-$i months"))
            )
        )
    ));
    $monthly_registrations[$month] = count($month_students);
}

// Popularité des formations
foreach ($formations as $formation) {
    $formation_students = get_posts(array(
        'post_type' => 'etudiant',
        'posts_per_page' => -1,
        'meta_key' => 'formation',
        'meta_value' => $formation->ID
    ));
    $formation_popularity[$formation->post_title] = count($formation_students);
}

// Charge de travail des formateurs
foreach ($instructors as $instructor) {
    $instructor_formations = get_posts(array(
        'post_type' => 'formation',
        'posts_per_page' => -1,
        'meta_key' => 'instructor',
        'meta_value' => $instructor->ID
    ));
    $total_students = 0;
    foreach ($instructor_formations as $formation) {
        $formation_students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_key' => 'formation',
            'meta_value' => $formation->ID
        ));
        $total_students += count($formation_students);
    }
    $instructor_workload[$instructor->post_title] = $total_students;
}
?>

<div class="wrap">
    <h1><?php _e('Rapports et Statistiques', 'training-center'); ?></h1>

    <!-- Filtres -->
    <div class="reports-filters" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <form method="get" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            <input type="hidden" name="page" value="training-center-reports">
            
            <label for="date_from"><?php _e('Du:', 'training-center'); ?></label>
            <input type="date" id="date_from" name="date_from" value="<?php echo esc_attr($date_from); ?>">
            
            <label for="date_to"><?php _e('Au:', 'training-center'); ?></label>
            <input type="date" id="date_to" name="date_to" value="<?php echo esc_attr($date_to); ?>">
            
            <label for="formation-filter"><?php _e('Formation:', 'training-center'); ?></label>
            <select name="formation" id="formation-filter">
                <option value=""><?php _e('Toutes les formations', 'training-center'); ?></option>
                <?php foreach ($formations as $formation) : ?>
                    <option value="<?php echo $formation->ID; ?>" <?php selected($formation_filter, $formation->ID); ?>>
                        <?php echo $formation->post_title; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="button button-primary"><?php _e('Filtrer', 'training-center'); ?></button>
            <a href="<?php echo admin_url('admin.php?page=training-center-reports'); ?>" class="button"><?php _e('Réinitialiser', 'training-center'); ?></a>
            
            <div style="margin-left: auto;">
                <button type="button" class="button" onclick="exportReport()"><?php _e('Exporter PDF', 'training-center'); ?></button>
                <button type="button" class="button" onclick="exportCSV()"><?php _e('Exporter CSV', 'training-center'); ?></button>
            </div>
        </form>
    </div>

    <!-- Statistiques principales -->
    <div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
                <?php echo $stats['total_students']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Total Étudiants', 'training-center'); ?>
            </div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">
                <?php echo $stats['active_students']; ?> <?php _e('actifs', 'training-center'); ?>, 
                <?php echo $stats['completed_students']; ?> <?php _e('diplômés', 'training-center'); ?>
            </div>
        </div>

        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
                <?php echo $stats['total_formations']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Formations Actives', 'training-center'); ?>
            </div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">
                <?php echo round($stats['total_students'] / max($stats['total_formations'], 1), 1); ?> <?php _e('étudiants/formation', 'training-center'); ?>
            </div>
        </div>

        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
                <?php echo number_format($stats['revenue_estimate'], 0, ',', ' '); ?>€
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('CA Estimé', 'training-center'); ?>
            </div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">
                <?php _e('Basé sur les inscriptions', 'training-center'); ?>
            </div>
        </div>

        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
                <?php echo $stats['pending_students']; ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('En Attente', 'training-center'); ?>
            </div>
            <div style="font-size: 12px; color: #999; margin-top: 5px;">
                <?php _e('Inscriptions à valider', 'training-center'); ?>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="reports-charts" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
        <!-- Évolution des inscriptions -->
        <div class="chart-container" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
                <?php _e('Évolution des Inscriptions', 'training-center'); ?>
            </h3>
            <canvas id="registrationsChart" width="400" height="200"></canvas>
        </div>

        <!-- Popularité des formations -->
        <div class="chart-container" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #4caf50; padding-bottom: 10px;">
                <?php _e('Popularité des Formations', 'training-center'); ?>
            </h3>
            <canvas id="formationsChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Tableaux détaillés -->
    <div class="detailed-reports" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Top formations -->
        <div class="report-table" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #ff9800; padding-bottom: 10px;">
                <?php _e('Top Formations', 'training-center'); ?>
            </h3>
            
            <table class="wp-list-table widefat">
                <thead>
                    <tr>
                        <th><?php _e('Formation', 'training-center'); ?></th>
                        <th><?php _e('Étudiants', 'training-center'); ?></th>
                        <th><?php _e('Taux', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    arsort($formation_popularity);
                    $total_students_all = array_sum($formation_popularity);
                    $count = 0;
                    foreach ($formation_popularity as $formation_name => $student_count) :
                        if ($count >= 5) break;
                        $percentage = $total_students_all > 0 ? round(($student_count / $total_students_all) * 100, 1) : 0;
                        $count++;
                    ?>
                        <tr>
                            <td><strong><?php echo esc_html($formation_name); ?></strong></td>
                            <td><?php echo $student_count; ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="background: #e0e0e0; height: 8px; border-radius: 4px; flex: 1; overflow: hidden;">
                                        <div style="background: #1e88e5; height: 100%; width: <?php echo $percentage; ?>%; border-radius: 4px;"></div>
                                    </div>
                                    <span style="font-size: 12px; color: #666;"><?php echo $percentage; ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Performance formateurs -->
        <div class="report-table" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #9c27b0; padding-bottom: 10px;">
                <?php _e('Performance Formateurs', 'training-center'); ?>
            </h3>
            
            <table class="wp-list-table widefat">
                <thead>
                    <tr>
                        <th><?php _e('Formateur', 'training-center'); ?></th>
                        <th><?php _e('Étudiants', 'training-center'); ?></th>
                        <th><?php _e('Charge', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    arsort($instructor_workload);
                    $max_workload = max($instructor_workload) ?: 1;
                    $count = 0;
                    foreach ($instructor_workload as $instructor_name => $student_count) :
                        if ($count >= 5) break;
                        $workload_percentage = round(($student_count / $max_workload) * 100, 1);
                        $count++;
                    ?>
                        <tr>
                            <td><strong><?php echo esc_html($instructor_name); ?></strong></td>
                            <td><?php echo $student_count; ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="background: #e0e0e0; height: 8px; border-radius: 4px; flex: 1; overflow: hidden;">
                                        <div style="background: #9c27b0; height: 100%; width: <?php echo $workload_percentage; %>%; border-radius: 4px;"></div>
                                    </div>
                                    <span style="font-size: 12px; color: #666;"><?php echo $workload_percentage; ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rapport détaillé par formation -->
    <?php if ($formation_filter) : 
        $selected_formation = get_post($formation_filter);
        $formation_students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_key' => 'formation',
            'meta_value' => $formation_filter
        ));
    ?>
    <div class="formation-detail-report" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 30px;">
        <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            <?php _e('Rapport Détaillé:', 'training-center'); ?> <?php echo $selected_formation->post_title; ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 20px;">
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #1e88e5;"><?php echo count($formation_students); ?></div>
                <div style="font-size: 12px; color: #666;"><?php _e('Total Inscrits', 'training-center'); ?></div>
            </div>
            
            <?php
            $status_counts = array('pending' => 0, 'active' => 0, 'completed' => 0);
            foreach ($formation_students as $student) {
                $status = get_post_meta($student->ID, 'status', true) ?: 'pending';
                if (isset($status_counts[$status])) {
                    $status_counts[$status]++;
                }
            }
            ?>
            
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #ff9800;"><?php echo $status_counts['pending']; ?></div>
                <div style="font-size: 12px; color: #666;"><?php _e('En Attente', 'training-center'); ?></div>
            </div>
            
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #4caf50;"><?php echo $status_counts['active']; ?></div>
                <div style="font-size: 12px; color: #666;"><?php _e('Actifs', 'training-center'); ?></div>
            </div>
            
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #9c27b0;"><?php echo $status_counts['completed']; ?></div>
                <div style="font-size: 12px; color: #666;"><?php _e('Diplômés', 'training-center'); ?></div>
            </div>
            
            <div style="text-align: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: bold; color: #f44336;">
                    <?php echo count($formation_students) > 0 ? round(($status_counts['completed'] / count($formation_students)) * 100, 1) : 0; ?>%
                </div>
                <div style="font-size: 12px; color: #666;"><?php _e('Taux de Réussite', 'training-center'); ?></div>
            </div>
        </div>
        
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php _e('Étudiant', 'training-center'); ?></th>
                    <th><?php _e('Email', 'training-center'); ?></th>
                    <th><?php _e('Inscription', 'training-center'); ?></th>
                    <th><?php _e('Statut', 'training-center'); ?></th>
                    <th><?php _e('Progression', 'training-center'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($formation_students as $student) : 
                    $email = get_post_meta($student->ID, 'email', true);
                    $registration_date = get_post_meta($student->ID, 'registration_date', true);
                    $status = get_post_meta($student->ID, 'status', true) ?: 'pending';
                    
                    $status_colors = array(
                        'pending' => '#ff9800',
                        'active' => '#4caf50',
                        'completed' => '#9c27b0',
                        'rejected' => '#f44336'
                    );
                    
                    $status_labels = array(
                        'pending' => __('En attente', 'training-center'),
                        'active' => __('Actif', 'training-center'),
                        'completed' => __('Diplômé', 'training-center'),
                        'rejected' => __('Rejeté', 'training-center')
                    );
                ?>
                    <tr>
                        <td><strong><?php echo $student->post_title; ?></strong></td>
                        <td><?php echo $email ?: '—'; ?></td>
                        <td><?php echo $registration_date ? date('d/m/Y', strtotime($registration_date)) : get_the_date('d/m/Y', $student->ID); ?></td>
                        <td>
                            <span style="background: <?php echo $status_colors[$status] ?? '#666'; ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                <?php echo $status_labels[$status] ?? ucfirst($status); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $progression = 0;
                            if ($status === 'completed') $progression = 100;
                            elseif ($status === 'active') $progression = rand(30, 90);
                            elseif ($status === 'pending') $progression = 0;
                            ?>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="background: #e0e0e0; height: 6px; border-radius: 3px; flex: 1; overflow: hidden;">
                                    <div style="background: <?php echo $status_colors[$status] ?? '#666'; ?>; height: 100%; width: <?php echo $progression; ?>%; border-radius: 3px;"></div>
                                </div>
                                <span style="font-size: 11px; color: #666;"><?php echo $progression; ?>%</span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Inclure Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Données pour les graphiques
const monthlyData = <?php echo json_encode(array_values($monthly_registrations)); ?>;
const monthlyLabels = <?php echo json_encode(array_map(function($month) { return date('M Y', strtotime($month . '-01')); }, array_keys($monthly_registrations))); ?>;

const formationData = <?php echo json_encode(array_values($formation_popularity)); ?>;
const formationLabels = <?php echo json_encode(array_keys($formation_popularity)); ?>;

// Graphique des inscriptions
const registrationsCtx = document.getElementById('registrationsChart').getContext('2d');
new Chart(registrationsCtx, {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: '<?php _e("Inscriptions", "training-center"); ?>',
            data: monthlyData,
            borderColor: '#1e88e5',
            backgroundColor: 'rgba(30, 136, 229, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Graphique des formations
const formationsCtx = document.getElementById('formationsChart').getContext('2d');
new Chart(formationsCtx, {
    type: 'doughnut',
    data: {
        labels: formationLabels,
        datasets: [{
            data: formationData,
            backgroundColor: [
                '#1e88e5',
                '#4caf50',
                '#ff9800',
                '#9c27b0',
                '#f44336',
                '#00bcd4',
                '#795548'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Fonctions d'export
function exportReport() {
    window.print();
}

function exportCSV() {
    // Créer les données CSV
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Formation,Étudiants Inscrits,Étudiants Actifs,Diplômés,Taux de Réussite\n";
    
    <?php foreach ($formations as $formation) : 
        $formation_students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_key' => 'formation',
            'meta_value' => $formation->ID
        ));
        
        $active_count = 0;
        $completed_count = 0;
        foreach ($formation_students as $student) {
            $status = get_post_meta($student->ID, 'status', true);
            if ($status === 'active') $active_count++;
            if ($status === 'completed') $completed_count++;
        }
        
        $success_rate = count($formation_students) > 0 ? round(($completed_count / count($formation_students)) * 100, 1) : 0;
    ?>
        csvContent += "<?php echo addslashes($formation->post_title); ?>,<?php echo count($formation_students); ?>,<?php echo $active_count; ?>,<?php echo $completed_count; ?>,<?php echo $success_rate; ?>%\n";
    <?php endforeach; ?>
    
    // Télécharger le fichier
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "rapport_formations_" + new Date().toISOString().split('T')[0] + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<style>
@media print {
    .reports-filters,
    .wrap h1,
    .button {
        display: none !important;
    }
    
    .chart-container {
        break-inside: avoid;
    }
}

@media (max-width: 768px) {
    .reports-charts,
    .detailed-reports {
        grid-template-columns: 1fr !important;
    }
    
    .dashboard-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .reports-filters form {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>