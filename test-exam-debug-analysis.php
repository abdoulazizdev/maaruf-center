<?php
/**
 * Analyse Complète et Debug du Module d'Examens
 * 
 * Ce fichier analyse tous les problèmes et propose une solution optimale
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔍 Analyse Complète et Debug du Module d'Examens</h1>";

// Test 1: Vérification de l'intégration WordPress
echo "<h2>Test 1: Vérification de l'Intégration WordPress</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier si le fichier est inclus dans functions.php
$functions_file = get_template_directory() . '/functions.php';
if (file_exists($functions_file)) {
    $functions_content = file_get_contents($functions_file);
    
    if (strpos($functions_content, 'exam-management-system.php') !== false) {
        echo "<p>✅ Fichier exam-management-system.php inclus dans functions.php</p>";
    } else {
        echo "<p>❌ Fichier exam-management-system.php NON inclus dans functions.php</p>";
    }
    
    if (strpos($functions_content, 'ExamManagementSystem') !== false) {
        echo "<p>✅ Classe ExamManagementSystem instanciée</p>";
    } else {
        echo "<p>❌ Classe ExamManagementSystem NON instanciée</p>";
    }
    
    if (strpos($functions_content, 'training-center-exams') !== false) {
        echo "<p>✅ Page admin 'training-center-exams' enregistrée</p>";
    } else {
        echo "<p>❌ Page admin 'training-center-exams' NON enregistrée</p>";
    }
    
} else {
    echo "<p>❌ Fichier functions.php non trouvé</p>";
}

echo "</div>";

// Test 2: Vérification des hooks AJAX
echo "<h2>Test 2: Vérification des Hooks AJAX</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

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

echo "</div>";

// Test 3: Vérification des tables de base de données
echo "<h2>Test 3: Vérification des Tables de Base de Données</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;
$required_tables = array(
    'exams' => 'Examens',
    'exam_convocations' => 'Convocations',
    'exam_grades' => 'Notes',
    'report_cards' => 'Bulletins',
    'exam_notifications' => 'Notifications'
);

$existing_tables = 0;
foreach ($required_tables as $table => $description) {
    $table_name = $wpdb->prefix . $table;
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") === $table_name;
    
    if ($table_exists) {
        echo "<p>✅ Table {$description} ({$table_name}) existe</p>";
        
        // Compter les enregistrements
        $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name}");
        echo "<p>📊 {$count} enregistrements dans {$table_name}</p>";
        
        $existing_tables++;
    } else {
        echo "<p>❌ Table {$description} ({$table_name}) MANQUANTE</p>";
    }
}

echo "<p><strong>Total des tables existantes : {$existing_tables}/" . count($required_tables) . "</strong></p>";

echo "</div>";

// Test 4: Vérification des fichiers JavaScript et CSS
echo "<h2>Test 4: Vérification des Fichiers JavaScript et CSS</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$required_files = array(
    'admin/exams.php' => 'Page principale des examens',
    'admin/exam-modals.php' => 'Modals des examens',
    'includes/exam-management-system.php' => 'Système de gestion des examens'
);

foreach ($required_files as $file => $description) {
    $file_path = get_template_directory() . '/' . $file;
    if (file_exists($file_path)) {
        echo "<p>✅ {$description} ({$file}) existe</p>";
        
        // Vérifier la taille du fichier
        $size = filesize($file_path);
        echo "<p>📏 Taille : " . number_format($size) . " octets</p>";
        
    } else {
        echo "<p>❌ {$description} ({$file}) MANQUANT</p>";
    }
}

echo "</div>";

// Test 5: Test des fonctionnalités AJAX
echo "<h2>Test 5: Test des Fonctionnalités AJAX</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Tester la création d'examen
if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Récupérer des données de test
    $formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => 1));
    $instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => 1));
    
    if (!empty($formations) && !empty($instructors)) {
        echo "<p>✅ Données de test disponibles</p>";
        echo "<ul>";
        echo "<li>Formation : {$formations[0]->post_title} (ID: {$formations[0]->ID})</li>";
        echo "<li>Formateur : {$instructors[0]->post_title} (ID: {$instructors[0]->ID})</li>";
        echo "</ul>";
        
        // Tester la méthode create_exam
        $test_data = array(
            'exam_title' => 'Test Debug - ' . date('Y-m-d H:i:s'),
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
            'notes' => 'Test de debug'
        );
        
        $exam_id = $exam_system->create_exam($test_data);
        
        if ($exam_id) {
            echo "<p>✅ Test de création d'examen réussi - ID: {$exam_id}</p>";
            
            // Tester la récupération
            $exam = $exam_system->get_exam($exam_id);
            if ($exam) {
                echo "<p>✅ Test de récupération d'examen réussi</p>";
            } else {
                echo "<p>❌ Test de récupération d'examen échoué</p>";
            }
        } else {
            echo "<p>❌ Test de création d'examen échoué</p>";
            echo "<p>🔍 Erreur SQL : " . $wpdb->last_error . "</p>";
        }
        
    } else {
        echo "<p>❌ Données de test insuffisantes</p>";
        if (empty($formations)) {
            echo "<p>⚠️ Aucune formation trouvée</p>";
        }
        if (empty($instructors)) {
            echo "<p>⚠️ Aucun formateur trouvé</p>";
        }
    }
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

echo "</div>";

// Test 6: Vérification des problèmes JavaScript
echo "<h2>Test 6: Vérification des Problèmes JavaScript</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$modal_file = get_template_directory() . '/admin/exam-modals.php';
if (file_exists($modal_file)) {
    $modal_content = file_get_contents($modal_file);
    
    // Vérifier les problèmes JavaScript courants
    $js_issues = array(
        'ajaxurl' => 'Variable ajaxurl définie',
        'jQuery(document).ready' => 'jQuery ready function',
        'window.showCreateExamModal' => 'Fonction showCreateExamModal',
        'window.showEditExamModal' => 'Fonction showEditExamModal',
        'formData.get(\'action\')' => 'Gestion dynamique de l\'action',
        'closeModal' => 'Fonction closeModal',
        'nonce' => 'Nonce défini'
    );
    
    echo "<h3>📋 Vérifications JavaScript :</h3>";
    foreach ($js_issues as $check => $description) {
        if (strpos($modal_content, $check) !== false) {
            echo "<p>✅ {$description}</p>";
        } else {
            echo "<p>❌ {$description} - MANQUANT</p>";
        }
    }
    
    // Vérifier les erreurs potentielles
    $potential_errors = array(
        'undefined' => 'Variables non définies',
        'null' => 'Valeurs null',
        'error' => 'Gestion d\'erreurs'
    );
    
    echo "<h3>⚠️ Problèmes Potentiels :</h3>";
    foreach ($potential_errors as $error => $description) {
        $count = substr_count($modal_content, $error);
        if ($count > 0) {
            echo "<p>⚠️ {$description} : {$count} occurrences</p>";
        }
    }
    
} else {
    echo "<p>❌ Fichier exam-modals.php non trouvé</p>";
}

echo "</div>";

// Test 7: Analyse des problèmes identifiés
echo "<h2>Test 7: Analyse des Problèmes Identifiés</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🚨 Problèmes Identifiés :</h3>";
echo "<ol>";

echo "<li><strong>Problème d'intégration WordPress :</strong></li>";
echo "<ul>";
echo "<li>❌ Fichier exam-management-system.php peut ne pas être inclus</li>";
echo "<li>❌ Classe ExamManagementSystem peut ne pas être instanciée</li>";
echo "<li>❌ Page admin peut ne pas être enregistrée</li>";
echo "</ul>";

echo "<li><strong>Problème de hooks AJAX :</strong></li>";
echo "<ul>";
echo "<li>❌ Hooks AJAX peuvent ne pas être enregistrés</li>";
echo "<li>❌ Méthodes AJAX peuvent ne pas être appelées</li>";
echo "<li>❌ Nonces peuvent être incorrects</li>";
echo "</ul>";

echo "<li><strong>Problème de tables de base de données :</strong></li>";
echo "<ul>";
echo "<li>❌ Tables peuvent ne pas être créées</li>";
echo "<li>❌ Colonnes peuvent manquer</li>";
echo "<li>❌ Données peuvent être corrompues</li>";
echo "</ul>";

echo "<li><strong>Problème JavaScript :</strong></li>";
echo "<ul>";
echo "<li>❌ Variables peuvent être non définies</li>";
echo "<li>❌ Fonctions peuvent être manquantes</li>";
echo "<li>❌ Gestion d'erreurs peut être insuffisante</li>";
echo "</ul>";

echo "<li><strong>Problème d'interface :</strong></li>";
echo "<ul>";
echo "<li>❌ Modals peuvent ne pas s'ouvrir</li>";
echo "<li>❌ Formulaires peuvent ne pas être soumis</li>";
echo "<li>❌ Données peuvent ne pas être transmises</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 8: Solution optimale proposée
echo "<h2>Test 8: Solution Optimale Proposée</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🎯 Plan de Correction Complet :</h3>";
echo "<ol>";

echo "<li><strong>1. Vérifier et corriger l'intégration WordPress :</strong></li>";
echo "<ul>";
echo "<li>✅ S'assurer que exam-management-system.php est inclus dans functions.php</li>";
echo "<li>✅ S'assurer que la classe est instanciée</li>";
echo "<li>✅ S'assurer que la page admin est enregistrée</li>";
echo "</ul>";

echo "<li><strong>2. Créer les tables manquantes :</strong></li>";
echo "<ul>";
echo "<li>✅ Forcer la création des tables</li>";
echo "<li>✅ Vérifier la structure des tables</li>";
echo "<li>✅ Ajouter les colonnes manquantes</li>";
echo "</ul>";

echo "<li><strong>3. Corriger les hooks AJAX :</strong></li>";
echo "<ul>";
echo "<li>✅ S'assurer que tous les hooks sont enregistrés</li>";
echo "<li>✅ Vérifier les nonces</li>";
echo "<li>✅ Tester chaque méthode AJAX</li>";
echo "</ul>";

echo "<li><strong>4. Améliorer le JavaScript :</strong></li>";
echo "<ul>";
echo "<li>✅ Ajouter la gestion d'erreurs</li>";
echo "<li>✅ Vérifier les variables</li>";
echo "<li>✅ Améliorer les modals</li>";
echo "</ul>";

echo "<li><strong>5. Tester chaque fonctionnalité :</strong></li>";
echo "<ul>";
echo "<li>✅ Test de création d'examen</li>";
echo "<li>✅ Test de modification d'examen</li>";
echo "<li>✅ Test de génération de convocations</li>";
echo "<li>✅ Test de saisie de notes</li>";
echo "<li>✅ Test de génération de bulletins</li>";
echo "<li>✅ Test d'emploi du temps</li>";
echo "<li>✅ Test d'export</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

echo "<h2>🎯 Prochaines Étapes</h2>";
echo "<p><strong>Je vais maintenant implémenter cette solution optimale étape par étape.</strong></p>";
echo "<p>1. Vérifier et corriger l'intégration WordPress</p>";
echo "<p>2. Créer les tables manquantes</p>";
echo "<p>3. Corriger les hooks AJAX</p>";
echo "<p>4. Améliorer le JavaScript</p>";
echo "<p>5. Tester chaque fonctionnalité</p>";
?> 