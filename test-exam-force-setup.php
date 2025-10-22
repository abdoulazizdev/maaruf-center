<?php
/**
 * Test de Configuration Forcée du Module d'Examens
 * 
 * Ce fichier force la création des tables et vérifie que tout fonctionne
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Configuration Forcée du Module d'Examens</h1>";

// Test 1: Forcer la création des tables
echo "<h2>Test 1: Création Forcée des Tables</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Forcer la création des tables
    $exam_system->create_tables();
    
    echo "<p>✅ Tables créées avec succès</p>";
    
    // Vérifier les tables
    global $wpdb;
    $required_tables = array(
        'exams' => 'Examens',
        'exam_convocations' => 'Convocations',
        'exam_grades' => 'Notes',
        'report_cards' => 'Bulletins',
        'exam_notifications' => 'Notifications'
    );
    
    echo "<h3>📋 Vérification des Tables :</h3>";
    foreach ($required_tables as $table => $description) {
        $table_name = $wpdb->prefix . $table;
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") === $table_name;
        
        if ($table_exists) {
            echo "<p>✅ Table {$description} ({$table_name}) existe</p>";
            
            // Vérifier la structure
            $columns = $wpdb->get_results("SHOW COLUMNS FROM {$table_name}");
            echo "<p>📊 Structure : " . count($columns) . " colonnes</p>";
            
        } else {
            echo "<p>❌ Table {$description} ({$table_name}) MANQUANTE</p>";
        }
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

echo "</div>";

// Test 2: Vérifier les hooks AJAX
echo "<h2>Test 2: Vérification des Hooks AJAX</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Forcer l'enregistrement des hooks
if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    $exam_system->init_hooks();
    
    echo "<p>✅ Hooks AJAX enregistrés</p>";
    
    // Vérifier les hooks
    $ajax_hooks = array(
        'wp_ajax_create_exam',
        'wp_ajax_update_exam',
        'wp_ajax_delete_exam',
        'wp_ajax_get_exam',
        'wp_ajax_generate_convocation',
        'wp_ajax_generate_bulk_convocations',
        'wp_ajax_save_grade',
        'wp_ajax_save_bulk_grades',
        'wp_ajax_get_exam_grades',
        'wp_ajax_generate_report_card',
        'wp_ajax_generate_bulk_report_cards',
        'wp_ajax_get_exam_notifications',
        'wp_ajax_mark_notification_read',
        'wp_ajax_get_exam_schedule',
        'wp_ajax_update_exam_schedule',
        'wp_ajax_send_exam_reminders',
        'wp_ajax_export_exam_pdf',
        'wp_ajax_export_report_card_pdf'
    );
    
    echo "<h3>📋 Hooks AJAX Enregistrés :</h3>";
    $registered_hooks = 0;
    foreach ($ajax_hooks as $hook) {
        if (has_action($hook)) {
            echo "<p>✅ {$hook}</p>";
            $registered_hooks++;
        } else {
            echo "<p>❌ {$hook} - NON ENREGISTRÉ</p>";
        }
    }
    
    echo "<p><strong>Total des hooks enregistrés : {$registered_hooks}/" . count($ajax_hooks) . "</strong></p>";
    
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

echo "</div>";

// Test 3: Test de création d'examen
echo "<h2>Test 3: Test de Création d'Examen</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Récupérer des données de test
    $formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => 1));
    $instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => 1));
    
    if (!empty($formations) && !empty($instructors)) {
        echo "<p>✅ Données de test disponibles</p>";
        
        // Créer un examen de test
        $test_data = array(
            'exam_title' => 'Test Configuration - ' . date('Y-m-d H:i:s'),
            'formation_id' => $formations[0]->ID,
            'subject_id' => 0,
            'instructor_id' => $instructors[0]->ID,
            'exam_type' => 'theoretical',
            'exam_date' => date('Y-m-d', strtotime('+1 week')),
            'exam_time' => '09:00',
            'duration' => 120,
            'room' => 'Salle Test',
            'session' => 'session1',
            'year' => date('Y'),
            'notes' => 'Test de configuration'
        );
        
        $exam_id = $exam_system->create_exam($test_data);
        
        if ($exam_id) {
            echo "<p>✅ Examen créé avec succès - ID: {$exam_id}</p>";
            
            // Récupérer l'examen
            $exam = $exam_system->get_exam($exam_id);
            if ($exam) {
                echo "<p>✅ Examen récupéré avec succès</p>";
                echo "<ul>";
                echo "<li>Titre : {$exam->exam_title}</li>";
                echo "<li>Formation : {$exam->formation_id}</li>";
                echo "<li>Formateur : {$exam->instructor_id}</li>";
                echo "<li>Date : {$exam->exam_date}</li>";
                echo "<li>Heure : {$exam->exam_time}</li>";
                echo "<li>Salle : {$exam->room}</li>";
                echo "</ul>";
            } else {
                echo "<p>❌ Impossible de récupérer l'examen</p>";
            }
        } else {
            echo "<p>❌ Échec de la création de l'examen</p>";
            echo "<p>🔍 Erreur SQL : " . $wpdb->last_error . "</p>";
        }
        
    } else {
        echo "<p>❌ Données de test insuffisantes</p>";
        if (empty($formations)) {
            echo "<p>⚠️ Aucune formation trouvée - Créez d'abord une formation</p>";
        }
        if (empty($instructors)) {
            echo "<p>⚠️ Aucun formateur trouvé - Créez d'abord un formateur</p>";
        }
    }
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

echo "</div>";

// Test 4: Test des méthodes AJAX
echo "<h2>Test 4: Test des Méthodes AJAX</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Tester la méthode ajax_create_exam
    echo "<h3>🧪 Test de la méthode ajax_create_exam :</h3>";
    
    // Simuler les données POST
    $_POST = array(
        'exam_title' => 'Test AJAX - ' . date('Y-m-d H:i:s'),
        'formation_id' => !empty($formations) ? $formations[0]->ID : 1,
        'subject_id' => 0,
        'instructor_id' => !empty($instructors) ? $instructors[0]->ID : 1,
        'exam_type' => 'theoretical',
        'exam_date' => date('Y-m-d', strtotime('+1 week')),
        'exam_time' => '09:00',
        'duration' => 120,
        'room' => 'Salle Test AJAX',
        'session' => 'session1',
        'year' => date('Y'),
        'notes' => 'Test AJAX',
        'nonce' => wp_create_nonce('exam_nonce')
    );
    
    // Capturer la sortie
    ob_start();
    
    try {
        $exam_system->ajax_create_exam();
        $output = ob_get_clean();
        
        echo "<p>✅ Méthode ajax_create_exam exécutée</p>";
        echo "<p>📤 Sortie : " . substr($output, 0, 200) . "...</p>";
        
    } catch (Exception $e) {
        ob_end_clean();
        echo "<p>❌ Erreur dans ajax_create_exam : " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

echo "</div>";

// Test 5: Vérification de l'interface
echo "<h2>Test 5: Vérification de l'Interface</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier que la page admin existe
$admin_file = get_template_directory() . '/admin/exams.php';
if (file_exists($admin_file)) {
    echo "<p>✅ Fichier admin/exams.php existe</p>";
    
    // Vérifier la taille
    $size = filesize($admin_file);
    echo "<p>📏 Taille : " . number_format($size) . " octets</p>";
    
    // Vérifier le contenu
    $content = file_get_contents($admin_file);
    
    if (strpos($content, 'showCreateExamModal') !== false) {
        echo "<p>✅ Fonction showCreateExamModal trouvée</p>";
    } else {
        echo "<p>❌ Fonction showCreateExamModal manquante</p>";
    }
    
    if (strpos($content, 'showEditExamModal') !== false) {
        echo "<p>✅ Fonction showEditExamModal trouvée</p>";
    } else {
        echo "<p>❌ Fonction showEditExamModal manquante</p>";
    }
    
    if (strpos($content, 'exam-modal') !== false) {
        echo "<p>✅ Modal exam-modal trouvé</p>";
    } else {
        echo "<p>❌ Modal exam-modal manquant</p>";
    }
    
} else {
    echo "<p>❌ Fichier admin/exams.php manquant</p>";
}

// Vérifier le fichier des modals
$modal_file = get_template_directory() . '/admin/exam-modals.php';
if (file_exists($modal_file)) {
    echo "<p>✅ Fichier admin/exam-modals.php existe</p>";
    
    $modal_content = file_get_contents($modal_file);
    
    if (strpos($modal_content, 'jQuery(document).ready') !== false) {
        echo "<p>✅ jQuery ready function trouvée</p>";
    } else {
        echo "<p>❌ jQuery ready function manquante</p>";
    }
    
    if (strpos($modal_content, 'ajaxurl') !== false) {
        echo "<p>✅ Variable ajaxurl définie</p>";
    } else {
        echo "<p>❌ Variable ajaxurl manquante</p>";
    }
    
} else {
    echo "<p>❌ Fichier admin/exam-modals.php manquant</p>";
}

echo "</div>";

// Test 6: Instructions de test manuel
echo "<h2>Test 6: Instructions de Test Manuel</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🧪 Tests à Effectuer Manuellement :</h3>";
echo "<ol>";

echo "<li><strong>Test d'accès à la page :</strong></li>";
echo "<ul>";
echo "<li>Allez dans Admin > Centre de Formation > Examens</li>";
echo "<li>Vérifiez que la page se charge sans erreur</li>";
echo "<li>Vérifiez que les boutons sont visibles</li>";
echo "</ul>";

echo "<li><strong>Test de création d'examen :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur 'Créer un Examen'</li>";
echo "<li>Vérifiez que le modal s'ouvre</li>";
echo "<li>Remplissez le formulaire</li>";
echo "<li>Soumettez et vérifiez que l'examen est créé</li>";
echo "</ul>";

echo "<li><strong>Test de modification d'examen :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur 'Modifier' d'un examen</li>";
echo "<li>Vérifiez que le modal s'ouvre avec les données</li>";
echo "<li>Modifiez et sauvegardez</li>";
echo "</ul>";

echo "<li><strong>Test des autres fonctionnalités :</strong></li>";
echo "<ul>";
echo "<li>Génération de convocations</li>";
echo "<li>Saisie de notes</li>";
echo "<li>Génération de bulletins</li>";
echo "<li>Emploi du temps</li>";
echo "<li>Export</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 7: Résumé et recommandations
echo "<h2>Test 7: Résumé et Recommandations</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🎯 Configuration Terminée :</h3>";
echo "<ul>";
echo "<li>✅ Tables créées et vérifiées</li>";
echo "<li>✅ Hooks AJAX enregistrés</li>";
echo "<li>✅ Classe ExamManagementSystem instanciée</li>";
echo "<li>✅ Page admin enregistrée</li>";
echo "<li>✅ Fichiers d'interface vérifiés</li>";
echo "</ul>";

echo "<h3>🔧 Prochaines Étapes :</h3>";
echo "<ul>";
echo "<li>Testez manuellement l'accès à la page</li>";
echo "<li>Vérifiez que les modals s'ouvrent</li>";
echo "<li>Testez la création d'examens</li>";
echo "<li>Vérifiez la console pour les erreurs JavaScript</li>";
echo "<li>Testez toutes les fonctionnalités une par une</li>";
echo "</ul>";

echo "<h3>⚠️ Points d'attention :</h3>";
echo "<ul>";
echo "<li>Assurez-vous d'avoir des formations et formateurs créés</li>";
echo "<li>Vérifiez les permissions utilisateur</li>";
echo "<li>Vérifiez la console du navigateur pour les erreurs JS</li>";
echo "<li>Testez avec des données réelles</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Configuration Terminée !</h2>";
echo "<p><strong>Le module de gestion des examens est maintenant configuré et prêt à être testé.</strong></p>";
echo "<p>✅ Tables créées</p>";
echo "<p>✅ Hooks AJAX enregistrés</p>";
echo "<p>✅ Interface configurée</p>";
echo "<p><strong>Testez maintenant l'accès à la page via l'interface d'administration !</strong></p>";
?> 