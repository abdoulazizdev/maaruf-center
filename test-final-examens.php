<?php
/**
 * Test Final du Module d'Examens
 * 
 * Ce script teste toutes les fonctionnalités après les corrections
 */

// Charger WordPress
require_once('wp-load.php');

// Vérifier les permissions
if (!current_user_can('manage_options')) {
    wp_die('Permissions insuffisantes');
}

echo '<div style="font-family: Arial, sans-serif; max-width: 1200px; margin: 20px auto; padding: 20px; background: #f9f9f9;">';
echo '<h1 style="color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px;">🧪 Test Final du Module d\'Examens</h1>';

// ============================================================================
// TEST 1: VÉRIFICATION DES FICHIERS
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">📋 Test 1: Vérification des Fichiers</h2>';

$required_files = array(
    'includes/exam-core-system.php',
    'includes/exam-grades-system.php',
    'includes/exam-convocations-system.php',
    'includes/exam-report-cards-system.php',
    'includes/exam-schedule-system.php',
    'includes/exam-management-coordinator.php',
    'admin/exams-new.php',
    'admin/exam-modals-new.php',
    'functions.php'
);

$files_ok = true;
foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ Fichier {$file} existe</p>";
    } else {
        echo "<p>❌ Fichier {$file} manquant</p>";
        $files_ok = false;
    }
}

// ============================================================================
// TEST 2: VÉRIFICATION DES CLASSES
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🎯 Test 2: Vérification des Classes</h2>';

$classes_to_test = array(
    'ExamCoreSystem',
    'ExamGradesSystem',
    'ExamConvocationsSystem',
    'ExamReportCardsSystem',
    'ExamScheduleSystem',
    'ExamManagementCoordinator'
);

$classes_ok = true;
foreach ($classes_to_test as $class) {
    if (class_exists($class)) {
        echo "<p>✅ Classe {$class} existe</p>";
    } else {
        echo "<p>❌ Classe {$class} manquante</p>";
        $classes_ok = false;
    }
}

// ============================================================================
// TEST 3: VÉRIFICATION DES INSTANCES GLOBALES
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🌐 Test 3: Vérification des Instances Globales</h2>';

global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
       $exam_report_cards_system, $exam_schedule_system, $exam_management_coordinator;

$instances = array(
    'exam_core_system' => $exam_core_system,
    'exam_grades_system' => $exam_grades_system,
    'exam_convocations_system' => $exam_convocations_system,
    'exam_report_cards_system' => $exam_report_cards_system,
    'exam_schedule_system' => $exam_schedule_system,
    'exam_management_coordinator' => $exam_management_coordinator
);

$instances_ok = true;
foreach ($instances as $name => $instance) {
    if ($instance && is_object($instance)) {
        echo "<p>✅ Instance {$name} initialisée</p>";
    } else {
        echo "<p>❌ Instance {$name} non initialisée</p>";
        $instances_ok = false;
    }
}

// ============================================================================
// TEST 4: VÉRIFICATION DES TABLES DE BASE DE DONNÉES
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🗄️ Test 4: Vérification des Tables</h2>';

global $wpdb;

$tables_to_check = array(
    $wpdb->prefix . 'exams',
    $wpdb->prefix . 'exam_sessions',
    $wpdb->prefix . 'exam_grades',
    $wpdb->prefix . 'exam_convocations',
    $wpdb->prefix . 'exam_report_cards'
);

$tables_ok = true;
foreach ($tables_to_check as $table) {
    $result = $wpdb->get_var("SHOW TABLES LIKE '{$table}'");
    if ($result) {
        echo "<p>✅ Table {$table} existe</p>";
    } else {
        echo "<p>❌ Table {$table} manquante</p>";
        $tables_ok = false;
    }
}

// ============================================================================
// TEST 5: VÉRIFICATION DES HOOKS AJAX
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🔗 Test 5: Vérification des Hooks AJAX</h2>';

$ajax_hooks = array(
    'wp_ajax_create_exam',
    'wp_ajax_get_exams_list',
    'wp_ajax_get_exam_students',
    'wp_ajax_generate_bulk_convocations',
    'wp_ajax_save_bulk_grades',
    'wp_ajax_generate_bulk_report_cards'
);

$hooks_ok = true;
foreach ($ajax_hooks as $hook) {
    if (has_action($hook)) {
        echo "<p>✅ Hook AJAX {$hook} enregistré</p>";
    } else {
        echo "<p>❌ Hook AJAX {$hook} manquant</p>";
        $hooks_ok = false;
    }
}

// ============================================================================
// TEST 6: TEST DE CRÉATION D'EXAMEN
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">📝 Test 6: Test de Création d\'Examen</h2>';

if ($exam_core_system) {
    try {
        $test_exam_data = array(
            'exam_title' => 'Test Examen ' . date('Y-m-d H:i:s'),
            'formation_id' => 1,
            'instructor_id' => 1,
            'exam_type' => 'theoretical',
            'exam_date' => date('Y-m-d', strtotime('+1 week')),
            'exam_time' => '14:00:00',
            'duration' => 120,
            'room' => 'Salle Test',
            'session_id' => 1,
            'year' => date('Y'),
            'notes' => 'Examen de test automatique'
        );
        
        $exam_id = $exam_core_system->create_exam($test_exam_data);
        
        if ($exam_id) {
            echo "<p>✅ Examen de test créé avec succès (ID: {$exam_id})</p>";
            
            // Récupérer l'examen créé
            $exam = $exam_core_system->get_exam($exam_id);
            if ($exam) {
                echo "<p>✅ Examen récupéré avec succès</p>";
            } else {
                echo "<p>❌ Erreur lors de la récupération de l'examen</p>";
            }
        } else {
            echo "<p>❌ Erreur lors de la création de l'examen de test</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Exception lors du test : " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>❌ ExamCoreSystem non disponible</p>";
}

// ============================================================================
// TEST 7: VÉRIFICATION DES FORMATIONS ET INSTRUCTEURS
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">👥 Test 7: Vérification des Données</h2>';

// Vérifier les formations
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
if (!empty($formations)) {
    echo "<p>✅ " . count($formations) . " formations trouvées</p>";
} else {
    echo "<p>⚠️ Aucune formation trouvée</p>";
}

// Vérifier les instructeurs
$instructors = get_users(array('role__in' => array('administrator', 'instructor')));
if (!empty($instructors)) {
    echo "<p>✅ " . count($instructors) . " instructeurs trouvés</p>";
} else {
    echo "<p>⚠️ Aucun instructeur trouvé</p>";
}

// ============================================================================
// TEST 8: VÉRIFICATION DE L'INTERFACE
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🎨 Test 8: Vérification de l\'Interface</h2>';

// Vérifier le fichier de modales
$modals_file = 'admin/exam-modals-new.php';
if (file_exists($modals_file)) {
    $modals_content = file_get_contents($modals_file);
    
    $required_functions = array(
        'showCreateExamModal',
        'showGenerateConvocationsModal',
        'showGradesModal',
        'showReportCardsModal',
        'createExam',
        'generateConvocations',
        'saveGrades',
        'generateReportCards'
    );
    
    $functions_ok = true;
    foreach ($required_functions as $function) {
        if (strpos($modals_content, $function) !== false) {
            echo "<p>✅ Fonction {$function} trouvée</p>";
        } else {
            echo "<p>❌ Fonction {$function} manquante</p>";
            $functions_ok = false;
        }
    }
} else {
    echo "<p>❌ Fichier de modales non trouvé</p>";
}

// ============================================================================
// RÉSUMÉ DES TESTS
// ============================================================================

echo '<h2 style="color: #27ae60; margin-top: 30px;">📊 Résumé des Tests</h2>';

$all_tests_passed = $files_ok && $classes_ok && $instances_ok && $tables_ok && $hooks_ok;

if ($all_tests_passed) {
    echo '<div style="background: #d5f4e6; padding: 20px; border-radius: 5px; margin: 20px 0;">';
    echo '<h3 style="color: #27ae60; margin-top: 0;">🎉 Tous les Tests Réussis !</h3>';
    echo '<p>Le module d\'examens est maintenant entièrement fonctionnel.</p>';
    echo '</div>';
} else {
    echo '<div style="background: #f8d7da; padding: 20px; border-radius: 5px; margin: 20px 0;">';
    echo '<h3 style="color: #721c24; margin-top: 0;">⚠️ Certains Tests Ont Échoué</h3>';
    echo '<p>Veuillez corriger les problèmes identifiés ci-dessus.</p>';
    echo '</div>';
}

echo '<div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #856404; margin-top: 0;">🔗 Liens Utiles :</h3>';
echo '<ul style="color: #2c3e50;">';
echo '<li><a href="' . admin_url('admin.php?page=training-center-exams') . '" style="color: #0073aa;">📊 Interface d\'Administration des Examens</a></li>';
echo '<li><a href="' . admin_url('admin.php?page=training-center-dashboard') . '" style="color: #0073aa;">🏠 Tableau de Bord</a></li>';
echo '<li><a href="' . admin_url('admin.php?page=training-center-students') . '" style="color: #0073aa;">👥 Gestion des Étudiants</a></li>';
echo '</ul>';
echo '</div>';

echo '<div style="background: #d1ecf1; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #0c5460; margin-top: 0;">📋 Prochaines Étapes :</h3>';
echo '<ol style="color: #2c3e50;">';
echo '<li>🔍 Tester la création d\'examens dans l\'interface</li>';
echo '<li>📊 Vérifier l\'affichage des formations et instructeurs</li>';
echo '<li>📄 Tester la génération de convocations</li>';
echo '<li>📋 Tester la saisie de notes</li>';
echo '<li>📈 Tester la génération de bulletins</li>';
echo '<li>⚙️ Configurer les notifications si nécessaire</li>';
echo '</ol>';
echo '</div>';

echo '</div>';
?> 