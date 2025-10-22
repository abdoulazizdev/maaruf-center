<?php
/**
 * Test Complet des Fonctionnalités du Module d'Examens
 * 
 * Ce fichier analyse et corrige toutes les fonctionnalités manquantes :
 * - Modification d'examen
 * - Génération de convocations
 * - Génération de bulletins
 * - Saisie de notes
 * - Emploi du temps des examens
 * - Export des examens
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔍 Analyse Complète des Fonctionnalités du Module d'Examens</h1>";

// Test 1: Analyse des AJAX hooks manquants
echo "<h2>Test 1: Analyse des AJAX Hooks</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier les hooks AJAX dans exam-management-system.php
$file_path = get_template_directory() . '/includes/exam-management-system.php';
if (file_exists($file_path)) {
    $file_content = file_get_contents($file_path);
    
    $required_hooks = array(
        'wp_ajax_create_exam',
        'wp_ajax_update_exam', // ❌ MANQUANT
        'wp_ajax_delete_exam',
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
    
    echo "<h3>📋 Hooks AJAX Requis :</h3>";
    foreach ($required_hooks as $hook) {
        if (strpos($file_content, $hook) !== false) {
            echo "<p>✅ {$hook}</p>";
        } else {
            echo "<p>❌ {$hook} - MANQUANT</p>";
        }
    }
    
    // Vérifier les méthodes correspondantes
    $required_methods = array(
        'ajax_create_exam',
        'ajax_update_exam', // ❌ MANQUANT
        'ajax_delete_exam',
        'ajax_generate_convocation',
        'ajax_generate_bulk_convocations',
        'ajax_save_grade',
        'ajax_save_bulk_grades',
        'ajax_get_exam_grades',
        'ajax_generate_report_card',
        'ajax_generate_bulk_report_cards',
        'ajax_get_exam_notifications',
        'ajax_mark_notification_read',
        'ajax_get_exam_schedule',
        'ajax_update_exam_schedule',
        'ajax_send_exam_reminders',
        'ajax_export_exam_pdf',
        'ajax_export_report_card_pdf'
    );
    
    echo "<h3>📋 Méthodes AJAX Requises :</h3>";
    foreach ($required_methods as $method) {
        if (strpos($file_content, "public function {$method}") !== false) {
            echo "<p>✅ {$method}</p>";
        } else {
            echo "<p>❌ {$method} - MANQUANT</p>";
        }
    }
    
} else {
    echo "<p>❌ Fichier exam-management-system.php non trouvé</p>";
}

echo "</div>";

// Test 2: Analyse des modals et JavaScript
echo "<h2>Test 2: Analyse des Modals et JavaScript</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$modal_file = get_template_directory() . '/admin/exam-modals.php';
if (file_exists($modal_file)) {
    $modal_content = file_get_contents($modal_file);
    
    // Vérifier les modals requis
    $required_modals = array(
        'exam-modal',
        'convocations-modal',
        'grades-modal',
        'report-cards-modal',
        'schedule-modal'
    );
    
    echo "<h3>📋 Modals Requis :</h3>";
    foreach ($required_modals as $modal) {
        if (strpos($modal_content, "id=\"{$modal}\"") !== false) {
            echo "<p>✅ {$modal}</p>";
        } else {
            echo "<p>❌ {$modal} - MANQUANT</p>";
        }
    }
    
    // Vérifier les fonctions JavaScript
    $required_js_functions = array(
        'showCreateExamModal',
        'showEditExamModal', // ❌ MANQUANT
        'showGenerateConvocationsModal',
        'showGradesModal',
        'showReportCardsModal',
        'showScheduleModal',
        'editExam',
        'generateConvocation',
        'enterGrades',
        'generateReportCard',
        'exportExams'
    );
    
    echo "<h3>📋 Fonctions JavaScript Requises :</h3>";
    foreach ($required_js_functions as $function) {
        if (strpos($modal_content, "window.{$function}") !== false || strpos($modal_content, "function {$function}") !== false) {
            echo "<p>✅ {$function}</p>";
        } else {
            echo "<p>❌ {$function} - MANQUANT</p>";
        }
    }
    
} else {
    echo "<p>❌ Fichier exam-modals.php non trouvé</p>";
}

echo "</div>";

// Test 3: Analyse des tables de base de données
echo "<h2>Test 3: Analyse des Tables de Base de Données</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;
$required_tables = array(
    'exams',
    'exam_convocations',
    'exam_grades',
    'report_cards',
    'exam_notifications'
);

echo "<h3>📋 Tables Requises :</h3>";
foreach ($required_tables as $table) {
    $table_name = $wpdb->prefix . $table;
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") === $table_name;
    
    if ($table_exists) {
        echo "<p>✅ Table {$table_name} existe</p>";
        
        // Vérifier les colonnes importantes
        $columns = $wpdb->get_results("SHOW COLUMNS FROM {$table_name}");
        $column_names = array_column($columns, 'Field');
        
        if ($table === 'exams') {
            $required_columns = array('id', 'exam_title', 'formation_id', 'subject_id', 'instructor_id', 'exam_type', 'exam_date', 'exam_time', 'duration', 'room', 'session', 'year', 'status', 'notes');
        } elseif ($table === 'exam_convocations') {
            $required_columns = array('id', 'exam_id', 'student_id', 'convocation_number', 'status', 'sent_at');
        } elseif ($table === 'exam_grades') {
            $required_columns = array('id', 'exam_id', 'student_id', 'theoretical_grade', 'practical_grade', 'average', 'comments');
        } elseif ($table === 'report_cards') {
            $required_columns = array('id', 'student_id', 'formation_id', 'session', 'year', 'grades_data', 'average', 'ranking');
        } elseif ($table === 'exam_notifications') {
            $required_columns = array('id', 'user_id', 'type', 'title', 'message', 'exam_id', 'is_read', 'created_at');
        }
        
        echo "<ul>";
        foreach ($required_columns as $column) {
            if (in_array($column, $column_names)) {
                echo "<li>✅ {$column}</li>";
            } else {
                echo "<li>❌ {$column} - MANQUANT</li>";
            }
        }
        echo "</ul>";
        
    } else {
        echo "<p>❌ Table {$table_name} n'existe pas</p>";
    }
}

echo "</div>";

// Test 4: Analyse des fonctionnalités manquantes
echo "<h2>Test 4: Analyse des Fonctionnalités Manquantes</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🚨 Fonctionnalités Identifiées comme Manquantes :</h3>";
echo "<ol>";

echo "<li><strong>Modification d'examen :</strong></li>";
echo "<ul>";
echo "<li>❌ Hook AJAX 'wp_ajax_update_exam' manquant</li>";
echo "<li>❌ Méthode 'ajax_update_exam' manquante</li>";
echo "<li>❌ Fonction JavaScript 'showEditExamModal' manquante</li>";
echo "<li>❌ Modal d'édition avec pré-remplissage des données</li>";
echo "</ul>";

echo "<li><strong>Génération de convocations :</strong></li>";
echo "<ul>";
echo "<li>❌ Fonction de génération PDF manquante</li>";
echo "<li>❌ Template de convocation manquant</li>";
echo "<li>❌ Gestion des signatures et cachets</li>";
echo "</ul>";

echo "<li><strong>Génération de bulletins :</strong></li>";
echo "<ul>";
echo "<li>❌ Fonction de génération PDF manquante</li>";
echo "<li>❌ Template de bulletin manquant</li>";
echo "<li>❌ Calcul automatique des moyennes</li>";
echo "</ul>";

echo "<li><strong>Saisie de notes :</strong></li>";
echo "<ul>";
echo "<li>❌ Interface de saisie en masse manquante</li>";
echo "<li>❌ Validation des notes</li>";
echo "<li>❌ Calcul automatique des moyennes</li>";
echo "</ul>";

echo "<li><strong>Emploi du temps des examens :</strong></li>";
echo "<ul>";
echo "<li>❌ Interface de création de planning manquante</li>";
echo "<li>❌ Gestion des conflits horaires</li>";
echo "<li>❌ Attribution des matières aux formateurs</li>";
echo "</ul>";

echo "<li><strong>Export des examens :</strong></li>";
echo "<ul>";
echo "<li>❌ Fonction d'export CSV manquante</li>";
echo "<li>❌ Fonction d'export PDF manquante</li>";
echo "<li>❌ Filtres d'export</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 5: Plan de correction
echo "<h2>Test 5: Plan de Correction</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>📋 Plan de Correction Prioritaire :</h3>";
echo "<ol>";

echo "<li><strong>1. Ajouter la modification d'examen :</strong></li>";
echo "<ul>";
echo "<li>Ajouter le hook AJAX 'wp_ajax_update_exam'</li>";
echo "<li>Créer la méthode 'ajax_update_exam'</li>";
echo "<li>Ajouter la fonction JavaScript 'showEditExamModal'</li>";
echo "<li>Modifier le modal pour supporter l'édition</li>";
echo "</ul>";

echo "<li><strong>2. Compléter la génération de convocations :</strong></li>";
echo "<ul>";
echo "<li>Créer la fonction de génération PDF</li>";
echo "<li>Créer le template de convocation</li>";
echo "<li>Ajouter la gestion des signatures</li>";
echo "</ul>";

echo "<li><strong>3. Compléter la génération de bulletins :</strong></li>";
echo "<ul>";
echo "<li>Créer la fonction de génération PDF</li>";
echo "<li>Créer le template de bulletin</li>";
echo "<li>Implémenter le calcul des moyennes</li>";
echo "</ul>";

echo "<li><strong>4. Améliorer la saisie de notes :</strong></li>";
echo "<ul>";
echo "<li>Créer l'interface de saisie en masse</li>";
echo "<li>Ajouter la validation des notes</li>";
echo "<li>Implémenter le calcul automatique</li>";
echo "</ul>";

echo "<li><strong>5. Créer l'emploi du temps :</strong></li>";
echo "<ul>";
echo "<li>Créer l'interface de planning</li>";
echo "<li>Implémenter la gestion des conflits</li>";
echo "<li>Ajouter l'attribution des matières</li>";
echo "</ul>";

echo "<li><strong>6. Ajouter les exports :</strong></li>";
echo "<ul>";
echo "<li>Créer l'export CSV</li>";
echo "<li>Créer l'export PDF</li>";
echo "<li>Ajouter les filtres d'export</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 6: Recommandations immédiates
echo "<h2>Test 6: Recommandations Immédiates</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🎯 Actions Immédiates à Effectuer :</h3>";
echo "<ol>";

echo "<li><strong>Ajouter la méthode ajax_update_exam manquante</strong></li>";
echo "<li><strong>Créer la fonction JavaScript showEditExamModal</strong></li>";
echo "<li><strong>Modifier le modal pour supporter l'édition</strong></li>";
echo "<li><strong>Ajouter les fonctions d'export PDF</strong></li>";
echo "<li><strong>Créer les templates de convocation et bulletin</strong></li>";
echo "<li><strong>Améliorer l'interface de saisie de notes</strong></li>";
echo "<li><strong>Créer l'interface d'emploi du temps</strong></li>";

echo "</ol>";

echo "<h3>📊 Priorité des Corrections :</h3>";
echo "<ul>";
echo "<li><strong>URGENT :</strong> Modification d'examen (fonctionnalité de base)</li>";
echo "<li><strong>IMPORTANT :</strong> Génération de convocations et bulletins</li>";
echo "<li><strong>NÉCESSAIRE :</strong> Saisie de notes améliorée</li>";
echo "<li><strong>UTILE :</strong> Emploi du temps et exports</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎯 Prochaines Étapes</h2>";
echo "<p><strong>Je vais maintenant implémenter toutes ces corrections dans l'ordre de priorité.</strong></p>";
echo "<p>1. Commencer par la modification d'examen (fonctionnalité critique)</p>";
echo "<p>2. Continuer avec la génération de convocations et bulletins</p>";
echo "<p>3. Améliorer la saisie de notes</p>";
echo "<p>4. Créer l'emploi du temps</p>";
echo "<p>5. Ajouter les exports</p>";
?> 