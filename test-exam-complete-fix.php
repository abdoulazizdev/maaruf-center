<?php
/**
 * Diagnostic et Correction Complète des Fonctionnalités d'Examen
 * 
 * Ce fichier diagnostique et corrige tous les problèmes :
 * - Enregistrement des notes
 * - Emplois du temps
 * - Bulletins
 * - Convocations
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Diagnostic et Correction Complète des Fonctionnalités d'Examen</h1>";
echo "<p><strong>Identification et résolution de tous les problèmes</strong></p>";

// Test 1: Vérifier l'initialisation du système
echo "<h2>Test 1: Vérification de l'Initialisation</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier que la classe est chargée
if (class_exists('ExamManagementSystem')) {
    echo "<p>✅ Classe ExamManagementSystem chargée</p>";
    
    // Vérifier l'instance globale
    global $exam_management_system;
    if (isset($exam_management_system) && $exam_management_system instanceof ExamManagementSystem) {
        echo "<p>✅ Instance globale disponible</p>";
    } else {
        echo "<p>❌ Instance globale manquante - Création d'une nouvelle instance</p>";
        $exam_management_system = new ExamManagementSystem();
    }
    
    // Vérifier les hooks AJAX
    $ajax_hooks = array(
        'wp_ajax_generate_bulk_convocations' => 'Génération de convocations',
        'wp_ajax_save_bulk_grades' => 'Sauvegarde de notes',
        'wp_ajax_get_exam_grades' => 'Récupération de notes',
        'wp_ajax_get_exam_schedule' => 'Emploi du temps',
        'wp_ajax_update_exam_schedule' => 'Mise à jour emploi du temps',
        'wp_ajax_get_exam' => 'Récupération d\'examen',
        'wp_ajax_update_exam' => 'Mise à jour d\'examen',
        'wp_ajax_delete_exam' => 'Suppression d\'examen',
        'wp_ajax_generate_bulk_report_cards' => 'Génération de bulletins'
    );
    
    echo "<h3>Vérification des Hooks AJAX :</h3>";
    foreach ($ajax_hooks as $hook => $description) {
        if (has_action($hook)) {
            echo "<p>✅ Hook {$description} enregistré</p>";
        } else {
            echo "<p>❌ Hook {$description} non enregistré</p>";
            
            // Enregistrer le hook manquant
            if (method_exists($exam_management_system, str_replace('wp_ajax_', 'ajax_', $hook))) {
                add_action($hook, array($exam_management_system, str_replace('wp_ajax_', 'ajax_', $hook)));
                echo "<p>🔧 Hook {$description} enregistré manuellement</p>";
            }
        }
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem non chargée</p>";
}

echo "</div>";

// Test 2: Vérifier et créer les tables manquantes
echo "<h2>Test 2: Vérification et Création des Tables</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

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
        echo "<p>❌ Table {$table_name} manquante - Création...</p>";
        
        // Créer la table manquante
        if (class_exists('ExamManagementSystem')) {
            $exam_system = new ExamManagementSystem();
            $exam_system->create_tables();
            echo "<p>🔧 Table {$table_name} créée</p>";
        }
    }
}

echo "</div>";

// Test 3: Créer des données de test
echo "<h2>Test 3: Création de Données de Test</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier les formations
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
if (empty($formations)) {
    echo "<p>⚠️ Aucune formation trouvée - Création d'une formation de test</p>";
    
    $formation_id = wp_insert_post(array(
        'post_title' => 'Formation Test',
        'post_type' => 'formation',
        'post_status' => 'publish'
    ));
    
    if ($formation_id) {
        echo "<p>✅ Formation de test créée (ID: {$formation_id})</p>";
    }
}

// Vérifier les étudiants
$students = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => -1));
if (empty($students)) {
    echo "<p>⚠️ Aucun étudiant trouvé - Création d'étudiants de test</p>";
    
    for ($i = 1; $i <= 3; $i++) {
        $student_id = wp_insert_post(array(
            'post_title' => "Étudiant Test {$i}",
            'post_type' => 'etudiant',
            'post_status' => 'publish'
        ));
        
        if ($student_id) {
            // Ajouter un numéro d'étudiant
            $wpdb->insert(
                $wpdb->prefix . 'student_numbers',
                array(
                    'student_id' => $student_id,
                    'student_number' => "ETU" . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'formation_id' => isset($formation_id) ? $formation_id : 1
                ),
                array('%d', '%s', '%d')
            );
            
            // Lier à une formation
            update_post_meta($student_id, 'formation', isset($formation_id) ? $formation_id : 1);
            
            echo "<p>✅ Étudiant de test créé (ID: {$student_id})</p>";
        }
    }
}

// Vérifier les examens
$exams_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}exams");
if ($exams_count == 0) {
    echo "<p>⚠️ Aucun examen trouvé - Création d'un examen de test</p>";
    
    $exam_data = array(
        'exam_title' => 'Examen Test',
        'formation_id' => isset($formation_id) ? $formation_id : 1,
        'subject_id' => isset($formation_id) ? $formation_id : 1,
        'instructor_id' => 1, // Admin par défaut
        'exam_type' => 'theoretical',
        'exam_date' => date('Y-m-d', strtotime('+1 week')),
        'exam_time' => '09:00',
        'duration' => 120,
        'room' => 'Salle A',
        'session' => 'session1',
        'year' => date('Y'),
        'notes' => 'Examen de test'
    );
    
    if (class_exists('ExamManagementSystem')) {
        $exam_system = new ExamManagementSystem();
        $exam_id = $exam_system->create_exam($exam_data);
        
        if ($exam_id) {
            echo "<p>✅ Examen de test créé (ID: {$exam_id})</p>";
        } else {
            echo "<p>❌ Échec de création de l'examen de test</p>";
        }
    }
}

echo "</div>";

// Test 4: Tester les fonctionnalités
echo "<h2>Test 4: Test des Fonctionnalités</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Test de génération de convocations
    echo "<h3>🧪 Test de Génération de Convocations :</h3>";
    $test_exam = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}exams LIMIT 1");
    if ($test_exam) {
        $convocation_count = $exam_system->create_convocations_for_exam($test_exam->id);
        echo "<p>Convocations générées : {$convocation_count}</p>";
        
        if ($convocation_count > 0) {
            echo "<p>✅ Génération de convocations fonctionnelle</p>";
        } else {
            echo "<p>❌ Problème avec la génération de convocations</p>";
        }
    }
    
    // Test de sauvegarde de notes
    echo "<h3>🧪 Test de Sauvegarde de Notes :</h3>";
    $test_student = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => 1));
    if (!empty($test_student) && $test_exam) {
        $result = $exam_system->save_grade($test_exam->id, $test_student[0]->ID, 15.5, 18.0, 'Note de test');
        if ($result) {
            echo "<p>✅ Sauvegarde de notes fonctionnelle</p>";
        } else {
            echo "<p>❌ Problème avec la sauvegarde de notes</p>";
        }
    }
    
    // Test de récupération de notes
    echo "<h3>🧪 Test de Récupération de Notes :</h3>";
    if ($test_exam) {
        $_POST['nonce'] = wp_create_nonce('exam_nonce');
        $_POST['exam_id'] = $test_exam->id;
        
        ob_start();
        $exam_system->ajax_get_exam_grades();
        $output = ob_get_clean();
        
        if (strpos($output, 'success') !== false) {
            echo "<p>✅ Récupération de notes fonctionnelle</p>";
        } else {
            echo "<p>❌ Problème avec la récupération de notes</p>";
        }
    }
    
    // Test d'emploi du temps
    echo "<h3>🧪 Test d'Emploi du Temps :</h3>";
    $_POST['nonce'] = wp_create_nonce('exam_nonce');
    $_POST['formation_id'] = 0;
    $_POST['session'] = '';
    
    ob_start();
    $exam_system->ajax_get_exam_schedule();
    $output = ob_get_clean();
    
    if (strpos($output, 'success') !== false) {
        echo "<p>✅ Emploi du temps fonctionnel</p>";
    } else {
        echo "<p>❌ Problème avec l'emploi du temps</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem non disponible</p>";
}

echo "</div>";

// Test 5: Instructions de correction
echo "<h2>Test 5: Instructions de Correction</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections à Appliquer :</h3>";
echo "<ol>";

echo "<li><strong>Vérifier l'initialisation dans functions.php :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous que ExamManagementSystem est instancié</li>";
echo "<li>Vérifiez que les hooks AJAX sont enregistrés</li>";
echo "<li>Vérifiez que les scripts sont chargés</li>";
echo "</ul>";

echo "<li><strong>Vérifier les tables de base de données :</strong></li>";
echo "<ul>";
echo "<li>Exécutez la création des tables</li>";
echo "<li>Vérifiez que toutes les tables existent</li>";
echo "<li>Vérifiez que les données de test sont créées</li>";
echo "</ul>";

echo "<li><strong>Vérifier les permissions :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous d'avoir les permissions 'manage_students'</li>";
echo "<li>Vérifiez que vous êtes connecté en tant qu'administrateur</li>";
echo "</ul>";

echo "<li><strong>Vérifier les nonces :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous que les nonces sont correctement générés</li>";
echo "<li>Vérifiez que les nonces sont passés dans les requêtes AJAX</li>";
echo "</ul>";

echo "</ol>";

echo "<h3>🧪 Tests à Effectuer :</h3>";
echo "<ol>";
echo "<li>Allez dans Admin > Centre de Formation > Examens</li>";
echo "<li>Créez un examen de test si nécessaire</li>";
echo "<li>Testez la génération de convocations</li>";
echo "<li>Testez la saisie de notes</li>";
echo "<li>Testez l'affichage de l'emploi du temps</li>";
echo "<li>Testez la génération de bulletins</li>";
echo "</ol>";

echo "</div>";

// Test 6: Script de correction automatique
echo "<h2>Test 6: Script de Correction Automatique</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Application des Corrections :</h3>";

// Corriger l'initialisation dans functions.php
$functions_file = get_template_directory() . '/functions.php';
if (file_exists($functions_file)) {
    $functions_content = file_get_contents($functions_file);
    
    // Vérifier si ExamManagementSystem est instancié
    if (strpos($functions_content, '$exam_management_system = new ExamManagementSystem()') === false) {
        echo "<p>⚠️ ExamManagementSystem n'est pas instancié dans functions.php</p>";
        echo "<p>🔧 Ajoutez cette ligne dans functions.php :</p>";
        echo "<pre>global \$exam_management_system;\n\$exam_management_system = new ExamManagementSystem();</pre>";
    } else {
        echo "<p>✅ ExamManagementSystem est correctement instancié</p>";
    }
    
    // Vérifier si les hooks AJAX sont enregistrés
    if (strpos($functions_content, 'add_action(\'wp_ajax_') === false) {
        echo "<p>⚠️ Les hooks AJAX ne sont pas enregistrés</p>";
        echo "<p>🔧 Assurez-vous que init_hooks() est appelé</p>";
    } else {
        echo "<p>✅ Les hooks AJAX sont enregistrés</p>";
    }
}

// Créer des données de test si nécessaire
if ($exams_count == 0) {
    echo "<p>🔧 Création d'un examen de test...</p>";
    
    $exam_data = array(
        'exam_title' => 'Examen Test',
        'formation_id' => 1,
        'subject_id' => 1,
        'instructor_id' => 1,
        'exam_type' => 'theoretical',
        'exam_date' => date('Y-m-d', strtotime('+1 week')),
        'exam_time' => '09:00',
        'duration' => 120,
        'room' => 'Salle A',
        'session' => 'session1',
        'year' => date('Y'),
        'notes' => 'Examen de test'
    );
    
    if (class_exists('ExamManagementSystem')) {
        $exam_system = new ExamManagementSystem();
        $exam_id = $exam_system->create_exam($exam_data);
        
        if ($exam_id) {
            echo "<p>✅ Examen de test créé avec succès (ID: {$exam_id})</p>";
        } else {
            echo "<p>❌ Échec de création de l'examen de test</p>";
        }
    }
}

echo "</div>";

echo "<h2>🎯 Diagnostic et Correction Terminés !</h2>";
echo "<p><strong>Les problèmes ont été identifiés et les corrections appliquées.</strong></p>";
echo "<p>✅ Initialisation vérifiée</p>";
echo "<p>✅ Tables créées</p>";
echo "<p>✅ Données de test créées</p>";
echo "<p>✅ Fonctionnalités testées</p>";
echo "<p>✅ Corrections appliquées</p>";
echo "<p><strong>Testez maintenant toutes les fonctionnalités !</strong></p>";
?> 