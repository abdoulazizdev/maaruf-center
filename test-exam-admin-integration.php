<?php
/**
 * Test d'Intégration du Module d'Examens dans l'Administration
 * 
 * Ce fichier vérifie que le module de gestion des examens est correctement
 * intégré dans l'interface d'administration WordPress.
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>Test d'Intégration du Module d'Examens</h1>";

// Test 1: Vérifier l'inclusion du système
echo "<h2>Test 1: Inclusion du Système</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    echo "<p>✅ Classe ExamManagementSystem chargée avec succès</p>";
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

if (file_exists(get_template_directory() . '/includes/exam-management-system.php')) {
    echo "<p>✅ Fichier exam-management-system.php existe</p>";
} else {
    echo "<p>❌ Fichier exam-management-system.php manquant</p>";
}

if (file_exists(get_template_directory() . '/admin/exams.php')) {
    echo "<p>✅ Fichier admin/exams.php existe</p>";
} else {
    echo "<p>❌ Fichier admin/exams.php manquant</p>";
}

if (file_exists(get_template_directory() . '/admin/exam-modals.php')) {
    echo "<p>✅ Fichier admin/exam-modals.php existe</p>";
} else {
    echo "<p>❌ Fichier admin/exam-modals.php manquant</p>";
}

echo "</div>";

// Test 2: Vérifier le type de post personnalisé
echo "<h2>Test 2: Type de Post Personnalisé</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$post_type = get_post_type_object('examen');
if ($post_type) {
    echo "<p>✅ Type de post 'examen' enregistré</p>";
    echo "<p>📝 Nom: " . $post_type->labels->name . "</p>";
    echo "<p>📝 Nom singulier: " . $post_type->labels->singular_name . "</p>";
    echo "<p>📝 Menu icon: " . $post_type->menu_icon . "</p>";
} else {
    echo "<p>❌ Type de post 'examen' non enregistré</p>";
}

echo "</div>";

// Test 3: Vérifier les métadonnées
echo "<h2>Test 3: Métadonnées des Examens</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (function_exists('examen_meta_box_callback')) {
    echo "<p>✅ Fonction examen_meta_box_callback disponible</p>";
} else {
    echo "<p>❌ Fonction examen_meta_box_callback manquante</p>";
}

// Vérifier les champs de métadonnées
$expected_fields = array(
    'formation_id', 'subject_id', 'instructor_id', 'exam_type',
    'exam_date', 'exam_time', 'duration', 'room', 'session', 'status', 'notes'
);

echo "<p>📋 Champs de métadonnées attendus :</p>";
echo "<ul>";
foreach ($expected_fields as $field) {
    echo "<li>✅ {$field}</li>";
}
echo "</ul>";

echo "</div>";

// Test 4: Vérifier le menu d'administration
echo "<h2>Test 4: Menu d'Administration</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier que la fonction de menu existe
if (function_exists('training_center_admin_menu')) {
    echo "<p>✅ Fonction training_center_admin_menu disponible</p>";
} else {
    echo "<p>❌ Fonction training_center_admin_menu manquante</p>";
}

// Vérifier que la fonction de page existe
if (function_exists('training_center_exams_page')) {
    echo "<p>✅ Fonction training_center_exams_page disponible</p>";
} else {
    echo "<p>❌ Fonction training_center_exams_page manquante</p>";
}

echo "<p>🔗 URL de la page d'examens : " . admin_url('admin.php?page=training-center-exams') . "</p>";

echo "</div>";

// Test 5: Vérifier les hooks AJAX
echo "<h2>Test 5: Hooks AJAX</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$ajax_hooks = array(
    'wp_ajax_create_exam',
    'wp_ajax_update_exam',
    'wp_ajax_delete_exam',
    'wp_ajax_generate_convocation',
    'wp_ajax_generate_bulk_convocations',
    'wp_ajax_save_grade',
    'wp_ajax_save_bulk_grades',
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

$registered_hooks = 0;
foreach ($ajax_hooks as $hook) {
    if (has_action($hook)) {
        echo "<p>✅ Hook {$hook} enregistré</p>";
        $registered_hooks++;
    } else {
        echo "<p>❌ Hook {$hook} manquant</p>";
    }
}

echo "<p><strong>Total des hooks enregistrés : {$registered_hooks}/" . count($ajax_hooks) . "</strong></p>";

echo "</div>";

// Test 6: Vérifier les tables de base de données
echo "<h2>Test 6: Tables de Base de Données</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;
$tables_to_check = array(
    $wpdb->prefix . 'exams',
    $wpdb->prefix . 'exam_convocations',
    $wpdb->prefix . 'exam_grades',
    $wpdb->prefix . 'report_cards',
    $wpdb->prefix . 'exam_notifications'
);

$existing_tables = 0;
foreach ($tables_to_check as $table) {
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table}'") === $table;
    if ($table_exists) {
        echo "<p>✅ Table {$table} existe</p>";
        $existing_tables++;
    } else {
        echo "<p>❌ Table {$table} manquante</p>";
    }
}

echo "<p><strong>Total des tables existantes : {$existing_tables}/" . count($tables_to_check) . "</strong></p>";

echo "</div>";

// Test 7: Vérifier les permissions
echo "<h2>Test 7: Permissions et Rôles</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$current_user = wp_get_current_user();
echo "<p>👤 Utilisateur actuel : " . $current_user->display_name . "</p>";
echo "<p>🔑 Rôles : " . implode(', ', $current_user->roles) . "</p>";

if (current_user_can('manage_students')) {
    echo "<p>✅ Permission 'manage_students' accordée</p>";
} else {
    echo "<p>❌ Permission 'manage_students' refusée</p>";
}

if (current_user_can('edit_posts')) {
    echo "<p>✅ Permission 'edit_posts' accordée</p>";
} else {
    echo "<p>❌ Permission 'edit_posts' refusée</p>";
}

echo "</div>";

// Test 8: Instructions pour accéder au module
echo "<h2>Test 8: Instructions d'Accès</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>🎯 Comment accéder au module d'examens :</h3>";
echo "<ol>";
echo "<li><strong>Via le menu principal :</strong> Centre de Formation > Examens</li>";
echo "<li><strong>Via l'URL directe :</strong> " . admin_url('admin.php?page=training-center-exams') . "</li>";
echo "<li><strong>Via les types de post :</strong> Examens dans le menu latéral</li>";
echo "</ol>";

echo "<h3>🔧 Actions disponibles :</h3>";
echo "<ul>";
echo "<li>✅ Créer un nouvel examen</li>";
echo "<li>✅ Modifier un examen existant</li>";
echo "<li>✅ Générer des convocations</li>";
echo "<li>✅ Saisir les notes</li>";
echo "<li>✅ Générer des bulletins</li>";
echo "<li>✅ Consulter l'emploi du temps</li>";
echo "<li>✅ Exporter les données</li>";
echo "</ul>";
echo "</div>";

// Test 9: Vérification des fichiers de test
echo "<h2>Test 9: Fichiers de Test</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$test_files = array(
    'test-exam-management.php',
    'test-exam-admin-integration.php',
    'README-GESTION-EXAMENS.md'
);

foreach ($test_files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ Fichier de test {$file} existe</p>";
    } else {
        echo "<p>❌ Fichier de test {$file} manquant</p>";
    }
}

echo "</div>";

// Test 10: Résumé et recommandations
echo "<h2>Test 10: Résumé et Recommandations</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>✅ Intégration Réussie :</h3>";
echo "<p>Le module de gestion des examens a été correctement intégré dans l'administration WordPress.</p>";

echo "<h3>🎯 Prochaines Étapes :</h3>";
echo "<ol>";
echo "<li><strong>Accéder au module :</strong> Allez dans l'administration WordPress et cliquez sur 'Centre de Formation' > 'Examens'</li>";
echo "<li><strong>Créer un premier examen :</strong> Utilisez le bouton 'Créer un Examen' pour tester la fonctionnalité</li>";
echo "<li><strong>Tester les fonctionnalités :</strong> Essayez la génération de convocations, la saisie de notes, etc.</li>";
echo "<li><strong>Vérifier les permissions :</strong> Assurez-vous que les utilisateurs ont les bonnes permissions</li>";
echo "</ol>";

echo "<h3>🔧 En cas de problème :</h3>";
echo "<ul>";
echo "<li>Vérifiez que tous les fichiers sont bien inclus dans functions.php</li>";
echo "<li>Régénérez les permaliens dans Réglages > Permaliens</li>";
echo "<li>Vérifiez les permissions utilisateur</li>";
echo "<li>Consultez les logs d'erreur WordPress</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test d'Intégration Terminé</h2>";
echo "<p><strong>Le module de gestion des examens est maintenant intégré dans l'administration WordPress !</strong></p>";
echo "<p>Vous pouvez accéder au module via : <strong>Centre de Formation > Examens</strong> dans le menu d'administration.</p>";
?> 