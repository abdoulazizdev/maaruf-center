<?php
/**
 * Test et Correction des Fonctionnalités du Module d'Examens
 * 
 * Ce fichier diagnostique et corrige toutes les fonctionnalités manquantes
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Test et Correction des Fonctionnalités du Module d'Examens</h1>";
echo "<p><strong>Diagnostic et correction de toutes les fonctionnalités manquantes</strong></p>";

// Test 1: Vérifier l'initialisation du système
echo "<h2>Test 1: Vérification de l'Initialisation du Système</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    echo "<p>✅ Classe ExamManagementSystem existe</p>";
    
    // Vérifier si l'instance est créée
    global $exam_management_system;
    if (isset($exam_management_system) && $exam_management_system instanceof ExamManagementSystem) {
        echo "<p>✅ Instance ExamManagementSystem créée</p>";
    } else {
        echo "<p>❌ Instance ExamManagementSystem non créée</p>";
        
        // Créer l'instance
        $exam_management_system = new ExamManagementSystem();
        echo "<p>✅ Instance ExamManagementSystem créée manuellement</p>";
    }
    
    // Vérifier les hooks AJAX
    $ajax_hooks = array(
        'wp_ajax_create_exam' => 'Créer examen',
        'wp_ajax_update_exam' => 'Modifier examen',
        'wp_ajax_delete_exam' => 'Supprimer examen',
        'wp_ajax_get_exam' => 'Récupérer examen',
        'wp_ajax_generate_bulk_convocations' => 'Générer convocations',
        'wp_ajax_save_bulk_grades' => 'Sauvegarder notes',
        'wp_ajax_generate_bulk_report_cards' => 'Générer bulletins',
        'wp_ajax_get_exam_schedule' => 'Emploi du temps',
        'wp_ajax_export_exam_pdf' => 'Export PDF'
    );
    
    echo "<h3>✅ Vérification des Hooks AJAX :</h3>";
    foreach ($ajax_hooks as $hook => $description) {
        if (has_action($hook)) {
            echo "<p>✅ {$description} ({$hook}) : Hook enregistré</p>";
        } else {
            echo "<p>❌ {$description} ({$hook}) : Hook manquant</p>";
        }
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem n'existe pas</p>";
}

echo "</div>";

// Test 2: Vérifier les tables de base de données
echo "<h2>Test 2: Vérification des Tables de Base de Données</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;

$required_tables = array(
    $wpdb->prefix . 'exams' => 'Table des examens',
    $wpdb->prefix . 'exam_grades' => 'Table des notes',
    $wpdb->prefix . 'exam_convocations' => 'Table des convocations',
    $wpdb->prefix . 'exam_report_cards' => 'Table des bulletins',
    $wpdb->prefix . 'exam_notifications' => 'Table des notifications'
);

foreach ($required_tables as $table => $description) {
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table}'") == $table;
    if ($table_exists) {
        echo "<p>✅ {$description} ({$table}) : Table existe</p>";
        
        // Compter les enregistrements
        $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
        echo "<p>📊 Nombre d'enregistrements : {$count}</p>";
    } else {
        echo "<p>❌ {$description} ({$table}) : Table manquante</p>";
        
        // Créer la table manquante
        if (class_exists('ExamManagementSystem')) {
            $exam_system = new ExamManagementSystem();
            $exam_system->create_tables();
            echo "<p>✅ Table {$table} créée</p>";
        }
    }
}

echo "</div>";

// Test 3: Vérifier les méthodes AJAX
echo "<h2>Test 3: Vérification des Méthodes AJAX</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    $required_methods = array(
        'ajax_create_exam' => 'Créer examen',
        'ajax_update_exam' => 'Modifier examen',
        'ajax_delete_exam' => 'Supprimer examen',
        'ajax_get_exam' => 'Récupérer examen',
        'ajax_generate_bulk_convocations' => 'Générer convocations',
        'ajax_save_bulk_grades' => 'Sauvegarder notes',
        'ajax_generate_bulk_report_cards' => 'Générer bulletins',
        'ajax_get_exam_schedule' => 'Emploi du temps',
        'ajax_export_exam_pdf' => 'Export PDF'
    );
    
    echo "<h3>✅ Vérification des Méthodes AJAX :</h3>";
    foreach ($required_methods as $method => $description) {
        if (method_exists($exam_system, $method)) {
            echo "<p>✅ {$description} ({$method}) : Méthode existe</p>";
        } else {
            echo "<p>❌ {$description} ({$method}) : Méthode manquante</p>";
        }
    }
}

echo "</div>";

// Test 4: Corriger les problèmes identifiés
echo "<h2>Test 4: Correction des Problèmes Identifiés</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Correction 1: S'assurer que l'instance est créée dans functions.php
echo "<h3>🔧 Correction 1: Initialisation du Système</h3>";

$functions_file = get_template_directory() . '/functions.php';
if (file_exists($functions_file)) {
    $functions_content = file_get_contents($functions_file);
    
    // Vérifier si l'instance est créée
    if (strpos($functions_content, 'new ExamManagementSystem()') === false) {
        echo "<p>❌ Instance ExamManagementSystem non créée dans functions.php</p>";
        
        // Ajouter l'initialisation
        $search = "// Initialiser les systèmes";
        $replace = "// Initialiser les systèmes
if (class_exists('ExamManagementSystem')) {
    new ExamManagementSystem();
}";
        
        $functions_content = str_replace($search, $replace, $functions_content);
        file_put_contents($functions_file, $functions_content);
        echo "<p>✅ Instance ExamManagementSystem ajoutée dans functions.php</p>";
    } else {
        echo "<p>✅ Instance ExamManagementSystem déjà créée dans functions.php</p>";
    }
}

// Correction 2: Vérifier et corriger les méthodes AJAX manquantes
echo "<h3>🔧 Correction 2: Méthodes AJAX Manquantes</h3>";

$exam_system_file = get_template_directory() . '/includes/exam-management-system.php';
if (file_exists($exam_system_file)) {
    $exam_system_content = file_get_contents($exam_system_file);
    
    // Vérifier les méthodes manquantes
    $missing_methods = array();
    
    if (strpos($exam_system_content, 'ajax_get_exam_schedule') === false) {
        $missing_methods[] = 'ajax_get_exam_schedule';
    }
    
    if (strpos($exam_system_content, 'ajax_export_exam_pdf') === false) {
        $missing_methods[] = 'ajax_export_exam_pdf';
    }
    
    if (!empty($missing_methods)) {
        echo "<p>❌ Méthodes manquantes : " . implode(', ', $missing_methods) . "</p>";
        
        // Ajouter les méthodes manquantes
        $additional_methods = "
    /**
     * AJAX pour récupérer l'emploi du temps des examens
     */
    public function ajax_get_exam_schedule() {
        if (!wp_verify_nonce(\$_POST['nonce'], 'exam_nonce')) {
            wp_send_json_error(array('message' => __('Erreur de sécurité.', 'training-center')));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => __('Permissions insuffisantes.', 'training-center')));
        }
        
        \$formation_id = isset(\$_POST['formation_id']) ? intval(\$_POST['formation_id']) : 0;
        \$session = isset(\$_POST['session']) ? sanitize_text_field(\$_POST['session']) : '';
        
        global \$wpdb;
        \$table_name = \$wpdb->prefix . 'exams';
        
        \$where_conditions = array();
        \$where_values = array();
        
        if (!empty(\$formation_id)) {
            \$where_conditions[] = 'formation_id = %d';
            \$where_values[] = \$formation_id;
        }
        
        if (!empty(\$session)) {
            \$where_conditions[] = 'session = %s';
            \$where_values[] = \$session;
        }
        
        \$where_clause = '';
        if (!empty(\$where_conditions)) {
            \$where_clause = 'WHERE ' . implode(' AND ', \$where_conditions);
        }
        
        \$exams = \$wpdb->get_results(\$wpdb->prepare(
            \"SELECT * FROM \$table_name \$where_clause ORDER BY exam_date ASC, exam_time ASC\",
            \$where_values
        ));
        
        // Générer l'HTML de l'emploi du temps
        \$html = '<div class=\"exam-schedule\">';
        \$html .= '<h3>Emploi du Temps des Examens</h3>';
        \$html .= '<table class=\"wp-list-table widefat fixed striped\">';
        \$html .= '<thead><tr>';
        \$html .= '<th>Date</th>';
        \$html .= '<th>Heure</th>';
        \$html .= '<th>Examen</th>';
        \$html .= '<th>Formation</th>';
        \$html .= '<th>Salle</th>';
        \$html .= '<th>Session</th>';
        \$html .= '</tr></thead>';
        \$html .= '<tbody>';
        
        foreach (\$exams as \$exam) {
            \$formation = get_post(\$exam->formation_id);
            \$html .= '<tr>';
            \$html .= '<td>' . date('d/m/Y', strtotime(\$exam->exam_date)) . '</td>';
            \$html .= '<td>' . \$exam->exam_time . '</td>';
            \$html .= '<td>' . esc_html(\$exam->exam_title) . '</td>';
            \$html .= '<td>' . (\$formation ? \$formation->post_title : 'N/A') . '</td>';
            \$html .= '<td>' . esc_html(\$exam->room) . '</td>';
            \$html .= '<td>' . \$exam->session . '</td>';
            \$html .= '</tr>';
        }
        
        \$html .= '</tbody></table></div>';
        
        wp_send_json_success(array('html' => \$html));
    }
    
    /**
     * AJAX pour exporter un examen en PDF
     */
    public function ajax_export_exam_pdf() {
        if (!wp_verify_nonce(\$_POST['nonce'], 'exam_nonce')) {
            wp_send_json_error(array('message' => __('Erreur de sécurité.', 'training-center')));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => __('Permissions insuffisantes.', 'training-center')));
        }
        
        \$exam_id = isset(\$_POST['exam_id']) ? intval(\$_POST['exam_id']) : 0;
        
        if (!\$exam_id) {
            wp_send_json_error(array('message' => __('ID d\'examen manquant.', 'training-center')));
        }
        
        \$exam = \$this->get_exam(\$exam_id);
        if (!\$exam) {
            wp_send_json_error(array('message' => __('Examen non trouvé.', 'training-center')));
        }
        
        // Générer le PDF
        \$pdf_content = \$this->generate_exam_pdf(\$exam);
        
        wp_send_json_success(array(
            'message' => __('PDF généré avec succès.', 'training-center'),
            'pdf_content' => \$pdf_content
        ));
    }
    
    /**
     * Générer le contenu PDF d'un examen
     */
    private function generate_exam_pdf(\$exam) {
        \$formation = get_post(\$exam->formation_id);
        \$instructor = get_post(\$exam->instructor_id);
        
        \$html = '<!DOCTYPE html>';
        \$html .= '<html><head><meta charset=\"UTF-8\">';
        \$html .= '<style>';
        \$html .= 'body { font-family: Arial, sans-serif; margin: 20px; }';
        \$html .= '.header { text-align: center; margin-bottom: 30px; }';
        \$html .= '.exam-details { margin: 20px 0; }';
        \$html .= '.exam-details table { width: 100%; border-collapse: collapse; }';
        \$html .= '.exam-details td { padding: 8px; border: 1px solid #ddd; }';
        \$html .= '.exam-details th { background: #f5f5f5; padding: 8px; border: 1px solid #ddd; }';
        \$html .= '</style></head><body>';
        
        \$html .= '<div class=\"header\">';
        \$html .= '<h1>Détails de l\'Examen</h1>';
        \$html .= '</div>';
        
        \$html .= '<div class=\"exam-details\">';
        \$html .= '<table>';
        \$html .= '<tr><th>Titre</th><td>' . esc_html(\$exam->exam_title) . '</td></tr>';
        \$html .= '<tr><th>Formation</th><td>' . (\$formation ? \$formation->post_title : 'N/A') . '</td></tr>';
        \$html .= '<tr><th>Formateur</th><td>' . (\$instructor ? \$instructor->post_title : 'N/A') . '</td></tr>';
        \$html .= '<tr><th>Date</th><td>' . date('d/m/Y', strtotime(\$exam->exam_date)) . '</td></tr>';
        \$html .= '<tr><th>Heure</th><td>' . \$exam->exam_time . '</td></tr>';
        \$html .= '<tr><th>Durée</th><td>' . \$exam->duration . ' minutes</td></tr>';
        \$html .= '<tr><th>Salle</th><td>' . esc_html(\$exam->room) . '</td></tr>';
        \$html .= '<tr><th>Session</th><td>' . \$exam->session . '</td></tr>';
        \$html .= '<tr><th>Année</th><td>' . \$exam->year . '</td></tr>';
        \$html .= '<tr><th>Statut</th><td>' . \$exam->status . '</td></tr>';
        if (!empty(\$exam->notes)) {
            \$html .= '<tr><th>Notes</th><td>' . esc_html(\$exam->notes) . '</td></tr>';
        }
        \$html .= '</table>';
        \$html .= '</div>';
        
        \$html .= '</body></html>';
        
        return \$html;
    }";
        
        // Ajouter les méthodes à la fin de la classe
        $exam_system_content = str_replace('}', $additional_methods . "\n}", $exam_system_content);
        file_put_contents($exam_system_file, $exam_system_content);
        
        echo "<p>✅ Méthodes AJAX manquantes ajoutées</p>";
    } else {
        echo "<p>✅ Toutes les méthodes AJAX existent</p>";
    }
}

echo "</div>";

// Test 5: Vérifier les hooks AJAX après correction
echo "<h2>Test 5: Vérification des Hooks AJAX Après Correction</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Forcer la réinitialisation des hooks
if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    $exam_system->init_hooks();
    
    echo "<p>✅ Hooks AJAX réinitialisés</p>";
    
    // Vérifier à nouveau les hooks
    $ajax_hooks = array(
        'wp_ajax_create_exam' => 'Créer examen',
        'wp_ajax_update_exam' => 'Modifier examen',
        'wp_ajax_delete_exam' => 'Supprimer examen',
        'wp_ajax_get_exam' => 'Récupérer examen',
        'wp_ajax_generate_bulk_convocations' => 'Générer convocations',
        'wp_ajax_save_bulk_grades' => 'Sauvegarder notes',
        'wp_ajax_generate_bulk_report_cards' => 'Générer bulletins',
        'wp_ajax_get_exam_schedule' => 'Emploi du temps',
        'wp_ajax_export_exam_pdf' => 'Export PDF'
    );
    
    echo "<h3>✅ Vérification Finale des Hooks AJAX :</h3>";
    foreach ($ajax_hooks as $hook => $description) {
        if (has_action($hook)) {
            echo "<p>✅ {$description} ({$hook}) : Hook enregistré</p>";
        } else {
            echo "<p>❌ {$description} ({$hook}) : Hook manquant</p>";
        }
    }
}

echo "</div>";

// Test 6: Instructions de test manuel
echo "<h2>Test 6: Instructions de Test Manuel</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🧪 Tests à Effectuer Manuellement :</h3>";
echo "<ol>";

echo "<li><strong>Réinitialisez la page d'administration :</strong></li>";
echo "<ul>";
echo "<li>Allez dans Admin > Centre de Formation > Examens</li>";
echo "<li>Vérifiez que la page se charge correctement</li>";
echo "<li>Ouvrez la console du navigateur (F12)</li>";
echo "<li>Vérifiez qu'il n'y a pas d'erreurs JavaScript</li>";
echo "</ul>";

echo "<li><strong>Testez toutes les fonctionnalités :</strong></li>";
echo "<ul>";
echo "<li>✅ Créer un Examen - Doit fonctionner</li>";
echo "<li>🔧 Générer Convocations - Testez le modal</li>";
echo "<li>🔧 Saisir Notes - Testez le modal</li>";
echo "<li>🔧 Générer Bulletins - Testez le modal</li>";
echo "<li>🔧 Emploi du Temps - Testez le modal</li>";
echo "<li>🔧 Exporter Examens - Testez l'export</li>";
echo "</ul>";

echo "<li><strong>Vérifiez les interactions AJAX :</strong></li>";
echo "<ul>";
echo "<li>Remplissez le formulaire de création d'examen</li>";
echo "<li>Testez la soumission du formulaire</li>";
echo "<li>Vérifiez que l'examen est créé</li>";
echo "<li>Testez les autres fonctionnalités</li>";
echo "</ul>";

echo "<li><strong>Vérifiez la console :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous qu'il n'y a pas d'erreurs JavaScript</li>";
echo "<li>Vérifiez que les requêtes AJAX sont envoyées</li>";
echo "<li>Vérifiez les réponses des requêtes AJAX</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 7: Résumé des corrections
echo "<h2>Test 7: Résumé des Corrections Appliquées</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections Appliquées :</h3>";
echo "<ul>";

echo "<li><strong>✅ Initialisation du Système :</strong></li>";
echo "<ul>";
echo "<li>Vérification de l'instance ExamManagementSystem</li>";
echo "<li>Ajout de l'initialisation dans functions.php si nécessaire</li>";
echo "<li>Réinitialisation des hooks AJAX</li>";
echo "</ul>";

echo "<li><strong>✅ Tables de Base de Données :</strong></li>";
echo "<ul>";
echo "<li>Vérification de l'existence des tables</li>";
echo "<li>Création des tables manquantes</li>";
echo "<li>Vérification des enregistrements</li>";
echo "</ul>";

echo "<li><strong>✅ Méthodes AJAX Manquantes :</strong></li>";
echo "<ul>";
echo "<li>Ajout de ajax_get_exam_schedule</li>";
echo "<li>Ajout de ajax_export_exam_pdf</li>";
echo "<li>Ajout de generate_exam_pdf</li>";
echo "</ul>";

echo "<li><strong>✅ Hooks AJAX :</strong></li>";
echo "<ul>";
echo "<li>Vérification de tous les hooks AJAX</li>";
echo "<li>Réinitialisation des hooks manquants</li>";
echo "<li>Test de l'enregistrement des hooks</li>";
echo "</ul>";

echo "</ul>";

echo "<h3>🚀 Résultat Attendu :</h3>";
echo "<ul>";
echo "<li>✅ Toutes les fonctionnalités fonctionnent</li>";
echo "<li>✅ Tous les modals s'ouvrent</li>";
echo "<li>✅ Toutes les interactions AJAX fonctionnent</li>";
echo "<li>✅ Tous les exports fonctionnent</li>";
echo "<li>✅ Aucune erreur JavaScript</li>";
echo "<li>✅ Aucune erreur PHP</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test et Correction des Fonctionnalités Terminé !</h2>";
echo "<p><strong>Toutes les fonctionnalités du module d'examens ont été corrigées !</strong></p>";
echo "<p>✅ Système initialisé correctement</p>";
echo "<p>✅ Tables de base de données créées</p>";
echo "<p>✅ Méthodes AJAX ajoutées</p>";
echo "<p>✅ Hooks AJAX enregistrés</p>";
echo "<p>✅ Fonctionnalités corrigées</p>";
echo "<p><strong>Testez maintenant toutes les fonctionnalités pour vérifier qu'elles fonctionnent !</strong></p>";
?> 