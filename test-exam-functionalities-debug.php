<?php
/**
 * Diagnostic des Fonctionnalités d'Examen
 * 
 * Ce fichier diagnostique les problèmes avec :
 * - Génération de convocations
 * - Saisie de notes
 * - Emploi du temps
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔍 Diagnostic des Fonctionnalités d'Examen</h1>";
echo "<p><strong>Identification des problèmes avec les générations, saisie de notes et emploi du temps</strong></p>";

// Test 1: Vérifier les tables de base de données
echo "<h2>Test 1: Vérification des Tables de Base de Données</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;

$tables_to_check = array(
    'exams' => 'Examens',
    'exam_convocations' => 'Convocations',
    'exam_grades' => 'Notes',
    'exam_notifications' => 'Notifications',
    'student_numbers' => 'Numéros d\'étudiants'
);

foreach ($tables_to_check as $table_suffix => $table_name) {
    $table_name_full = $wpdb->prefix . $table_suffix;
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name_full}'") == $table_name_full;
    
    if ($table_exists) {
        $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name_full}");
        echo "<p>✅ Table {$table_name} existe - {$count} enregistrements</p>";
    } else {
        echo "<p>❌ Table {$table_name} manquante</p>";
    }
}

echo "</div>";

// Test 2: Vérifier les examens et étudiants
echo "<h2>Test 2: Vérification des Données</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier les examens
$exams_table = $wpdb->prefix . 'exams';
$exams_count = $wpdb->get_var("SELECT COUNT(*) FROM {$exams_table}");
echo "<p>📊 Nombre d'examens : {$exams_count}</p>";

if ($exams_count > 0) {
    $exams = $wpdb->get_results("SELECT * FROM {$exams_table} LIMIT 5");
    echo "<p>📋 Exemples d'examens :</p>";
    foreach ($exams as $exam) {
        echo "<p>- ID: {$exam->id}, Titre: {$exam->exam_title}, Formation: {$exam->formation_id}, Session: {$exam->session}</p>";
    }
}

// Vérifier les étudiants
$students = get_posts(array(
    'post_type' => 'etudiant',
    'posts_per_page' => 5
));

echo "<p>📊 Nombre d'étudiants : " . count($students) . "</p>";
if (!empty($students)) {
    echo "<p>📋 Exemples d'étudiants :</p>";
    foreach ($students as $student) {
        $formation = get_post_meta($student->ID, 'formation', true);
        echo "<p>- ID: {$student->ID}, Nom: {$student->post_title}, Formation: {$formation}</p>";
    }
}

echo "</div>";

// Test 3: Vérifier les méthodes de génération de convocations
echo "<h2>Test 3: Diagnostic des Convocations</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Vérifier la méthode create_convocations_for_exam
    if (method_exists($exam_system, 'create_convocations_for_exam')) {
        echo "<p>✅ Méthode create_convocations_for_exam existe</p>";
        
        // Tester avec un examen existant
        if ($exams_count > 0) {
            $test_exam = $wpdb->get_row("SELECT * FROM {$exams_table} LIMIT 1");
            if ($test_exam) {
                echo "<p>🧪 Test de génération de convocations pour l'examen ID: {$test_exam->id}</p>";
                
                // Vérifier les étudiants de cette formation
                $formation_students = get_posts(array(
                    'post_type' => 'etudiant',
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key' => 'formation',
                            'value' => $test_exam->formation_id,
                            'compare' => '='
                        )
                    )
                ));
                
                echo "<p>📊 Étudiants dans la formation {$test_exam->formation_id} : " . count($formation_students) . "</p>";
                
                if (!empty($formation_students)) {
                    // Tester la génération
                    $convocation_count = $exam_system->create_convocations_for_exam($test_exam->id);
                    echo "<p>✅ Convocations générées : {$convocation_count}</p>";
                } else {
                    echo "<p>❌ Aucun étudiant trouvé pour cette formation</p>";
                }
            }
        }
    } else {
        echo "<p>❌ Méthode create_convocations_for_exam manquante</p>";
    }
    
    // Vérifier la méthode generate_convocation_number
    if (method_exists($exam_system, 'generate_convocation_number')) {
        echo "<p>✅ Méthode generate_convocation_number existe</p>";
    } else {
        echo "<p>❌ Méthode generate_convocation_number manquante</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem n'existe pas</p>";
}

echo "</div>";

// Test 4: Vérifier les méthodes de saisie de notes
echo "<h2>Test 4: Diagnostic de la Saisie de Notes</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Vérifier la méthode save_grade
    if (method_exists($exam_system, 'save_grade')) {
        echo "<p>✅ Méthode save_grade existe</p>";
        
        // Vérifier la table des notes
        $grades_table = $wpdb->prefix . 'exam_grades';
        $grades_count = $wpdb->get_var("SELECT COUNT(*) FROM {$grades_table}");
        echo "<p>📊 Notes existantes : {$grades_count}</p>";
        
        // Tester l'ajout d'une note
        if ($exams_count > 0 && !empty($students)) {
            $test_exam = $wpdb->get_row("SELECT * FROM {$exams_table} LIMIT 1");
            $test_student = $students[0];
            
            echo "<p>🧪 Test d'ajout de note pour l'examen {$test_exam->id} et l'étudiant {$test_student->ID}</p>";
            
            $result = $exam_system->save_grade($test_exam->id, $test_student->ID, 15.5, 18.0, 'Test de note');
            if ($result) {
                echo "<p>✅ Note ajoutée avec succès</p>";
            } else {
                echo "<p>❌ Échec de l'ajout de note</p>";
            }
        }
    } else {
        echo "<p>❌ Méthode save_grade manquante</p>";
    }
    
    // Vérifier la méthode ajax_get_exam_grades
    if (method_exists($exam_system, 'ajax_get_exam_grades')) {
        echo "<p>✅ Méthode ajax_get_exam_grades existe</p>";
    } else {
        echo "<p>❌ Méthode ajax_get_exam_grades manquante</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem n'existe pas</p>";
}

echo "</div>";

// Test 5: Vérifier l'emploi du temps
echo "<h2>Test 5: Diagnostic de l'Emploi du Temps</h2>";
echo "<div style='background: #f3e5f5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Vérifier la méthode ajax_get_exam_schedule
    if (method_exists($exam_system, 'ajax_get_exam_schedule')) {
        echo "<p>✅ Méthode ajax_get_exam_schedule existe</p>";
        
        // Simuler une requête AJAX
        $_POST['nonce'] = wp_create_nonce('exam_nonce');
        $_POST['formation_id'] = 0;
        $_POST['session'] = '';
        
        // Capturer la sortie
        ob_start();
        $exam_system->ajax_get_exam_schedule();
        $output = ob_get_clean();
        
        echo "<p>🧪 Test de récupération de l'emploi du temps</p>";
        echo "<p>📊 Sortie : " . substr($output, 0, 200) . "...</p>";
        
    } else {
        echo "<p>❌ Méthode ajax_get_exam_schedule manquante</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem n'existe pas</p>";
}

echo "</div>";

// Test 6: Vérifier les hooks AJAX
echo "<h2>Test 6: Vérification des Hooks AJAX</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$ajax_hooks = array(
    'wp_ajax_generate_bulk_convocations' => 'Génération de convocations',
    'wp_ajax_save_bulk_grades' => 'Sauvegarde de notes',
    'wp_ajax_get_exam_grades' => 'Récupération de notes',
    'wp_ajax_get_exam_schedule' => 'Emploi du temps',
    'wp_ajax_update_exam_schedule' => 'Mise à jour emploi du temps'
);

foreach ($ajax_hooks as $hook => $description) {
    if (has_action($hook)) {
        echo "<p>✅ Hook {$description} enregistré</p>";
    } else {
        echo "<p>❌ Hook {$description} non enregistré</p>";
    }
}

echo "</div>";

// Test 7: Instructions de correction
echo "<h2>Test 7: Instructions de Correction</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections Nécessaires :</h3>";
echo "<ol>";

echo "<li><strong>Problème des Convocations (0 générées) :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez que les étudiants ont des numéros d'étudiant</li>";
echo "<li>Vérifiez que la table exam_convocations existe</li>";
echo "<li>Vérifiez que les étudiants sont bien liés aux formations</li>";
echo "<li>Ajoutez des logs de débogage dans create_convocations_for_exam</li>";
echo "</ul>";

echo "<li><strong>Problème de Saisie de Notes :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez que la table exam_grades existe</li>";
echo "<li>Vérifiez que les formulaires de notes sont correctement générés</li>";
echo "<li>Vérifiez que les données sont envoyées correctement</li>";
echo "<li>Ajoutez des logs de débogage dans ajax_save_bulk_grades</li>";
echo "</ul>";

echo "<li><strong>Problème d'Emploi du Temps (blocage) :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez que la méthode ajax_get_exam_schedule fonctionne</li>";
echo "<li>Vérifiez que les données sont correctement formatées</li>";
echo "<li>Vérifiez que le JavaScript gère correctement la réponse</li>";
echo "<li>Ajoutez des logs de débogage dans la fonction JavaScript</li>";
echo "</ul>";

echo "</ol>";

echo "<h3>🧪 Tests à Effectuer :</h3>";
echo "<ol>";
echo "<li>Créez des étudiants avec des numéros d'étudiant</li>";
echo "<li>Créez des examens avec des formations valides</li>";
echo "<li>Testez la génération de convocations</li>";
echo "<li>Testez la saisie de notes</li>";
echo "<li>Testez l'affichage de l'emploi du temps</li>";
echo "</ol>";

echo "</div>";

echo "<h2>🎯 Diagnostic Terminé !</h2>";
echo "<p><strong>Les problèmes ont été identifiés et les corrections nécessaires sont listées ci-dessus.</strong></p>";
echo "<p>✅ Tables vérifiées</p>";
echo "<p>✅ Méthodes diagnostiquées</p>";
echo "<p>✅ Hooks AJAX vérifiés</p>";
echo "<p>✅ Instructions de correction fournies</p>";
echo "<p><strong>Appliquez les corrections et testez à nouveau !</strong></p>";
?> 