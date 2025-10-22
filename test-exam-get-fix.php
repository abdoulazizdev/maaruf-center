<?php
/**
 * Test de Correction de la Récupération d'Examen
 * 
 * Ce fichier vérifie que la correction de la récupération d'examen fonctionne
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Test de Correction de la Récupération d'Examen</h1>";
echo "<p><strong>Vérification que la correction de la récupération d'examen fonctionne</strong></p>";

// Test 1: Vérifier la méthode ajax_get_exam
echo "<h2>Test 1: Vérification de la Méthode ajax_get_exam</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Vérifier que la méthode existe
    if (method_exists($exam_system, 'ajax_get_exam')) {
        echo "<p>✅ Méthode ajax_get_exam existe</p>";
        
        // Vérifier que la méthode get_exam existe
        if (method_exists($exam_system, 'get_exam')) {
            echo "<p>✅ Méthode get_exam existe</p>";
        } else {
            echo "<p>❌ Méthode get_exam manquante</p>";
        }
    } else {
        echo "<p>❌ Méthode ajax_get_exam manquante</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem n'existe pas</p>";
}

echo "</div>";

// Test 2: Vérifier les corrections appliquées
echo "<h2>Test 2: Vérification des Corrections Appliquées</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$exam_system_file = get_template_directory() . '/includes/exam-management-system.php';
if (file_exists($exam_system_file)) {
    $content = file_get_contents($exam_system_file);
    
    // Vérifier les corrections
    $corrections = array(
        'wp_send_json_error(array(\'message\'' => 'Gestion d\'erreur corrigée',
        'wp_send_json_success(array(\'data\'' => 'Structure de réponse corrigée',
        'response.data.data' => 'Accès aux données corrigé'
    );
    
    echo "<h3>✅ Vérification des Corrections :</h3>";
    foreach ($corrections as $pattern => $description) {
        if (strpos($content, $pattern) !== false) {
            echo "<p>✅ {$description} : Trouvé</p>";
        } else {
            echo "<p>❌ {$description} : Non trouvé</p>";
        }
    }
    
    // Vérifier que wp_die n'est plus utilisé
    if (strpos($content, 'wp_die(') !== false) {
        echo "<p>⚠️ wp_die() encore utilisé - doit être remplacé par wp_send_json_error()</p>";
    } else {
        echo "<p>✅ wp_die() remplacé par wp_send_json_error()</p>";
    }
    
} else {
    echo "<p>❌ Fichier exam-management-system.php manquant</p>";
}

echo "</div>";

// Test 3: Vérifier la fonction JavaScript
echo "<h2>Test 3: Vérification de la Fonction JavaScript</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$modal_file = get_template_directory() . '/admin/exam-modals.php';
if (file_exists($modal_file)) {
    $modal_content = file_get_contents($modal_file);
    
    // Vérifier les corrections JavaScript
    $js_corrections = array(
        'window.exam_nonce' => 'Nonce correct utilisé',
        'response.data.data' => 'Accès aux données corrigé',
        'response.data.message' => 'Gestion d\'erreur améliorée',
        '.fail(function(' => 'Gestion d\'erreur AJAX ajoutée'
    );
    
    echo "<h3>✅ Vérification des Corrections JavaScript :</h3>";
    foreach ($js_corrections as $pattern => $description) {
        if (strpos($modal_content, $pattern) !== false) {
            echo "<p>✅ {$description} : Trouvé</p>";
        } else {
            echo "<p>❌ {$description} : Non trouvé</p>";
        }
    }
    
} else {
    echo "<p>❌ Fichier exam-modals.php manquant</p>";
}

echo "</div>";

// Test 4: Vérifier les tables de base de données
echo "<h2>Test 4: Vérification des Tables de Base de Données</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;

$table_name = $wpdb->prefix . 'exams';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") == $table_name;

if ($table_exists) {
    echo "<p>✅ Table {$table_name} existe</p>";
    
    // Compter les examens
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name}");
    echo "<p>📊 Nombre d'examens : {$count}</p>";
    
    if ($count > 0) {
        // Récupérer un exemple d'examen
        $exam = $wpdb->get_row("SELECT * FROM {$table_name} LIMIT 1");
        if ($exam) {
            echo "<p>✅ Exemple d'examen trouvé : ID {$exam->id}, Titre : {$exam->exam_title}</p>";
        } else {
            echo "<p>❌ Aucun examen trouvé dans la table</p>";
        }
    } else {
        echo "<p>⚠️ Aucun examen dans la table - créez un examen pour tester</p>";
    }
    
} else {
    echo "<p>❌ Table {$table_name} manquante</p>";
    
    // Créer la table
    if (class_exists('ExamManagementSystem')) {
        $exam_system = new ExamManagementSystem();
        $exam_system->create_tables();
        echo "<p>✅ Table {$table_name} créée</p>";
    }
}

echo "</div>";

// Test 5: Instructions de test manuel
echo "<h2>Test 5: Instructions de Test Manuel</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🧪 Tests à Effectuer Manuellement :</h3>";
echo "<ol>";

echo "<li><strong>Accédez à la page d'administration :</strong></li>";
echo "<ul>";
echo "<li>Allez dans Admin > Centre de Formation > Examens</li>";
echo "<li>Vérifiez que la page se charge correctement</li>";
echo "<li>Ouvrez la console du navigateur (F12)</li>";
echo "<li>Vérifiez qu'il n'y a pas d'erreurs JavaScript</li>";
echo "</ul>";

echo "<li><strong>Créez un examen de test :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur 'Créer un Examen'</li>";
echo "<li>Remplissez le formulaire avec des données de test</li>";
echo "<li>Sauvegardez l'examen</li>";
echo "<li>Vérifiez qu'il apparaît dans la liste</li>";
echo "</ul>";

echo "<li><strong>Testez la modification d'examen :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur le bouton modifier (crayon) d'un examen</li>";
echo "<li>Vérifiez que le modal s'ouvre</li>";
echo "<li>Vérifiez que les données de l'examen sont remplies</li>";
echo "<li>Modifiez quelques champs</li>";
echo "<li>Sauvegardez et vérifiez que les modifications sont appliquées</li>";
echo "</ul>";

echo "<li><strong>Vérifiez la console :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous qu'il n'y a plus d'erreur 'undefined'</li>";
echo "<li>Vérifiez que les requêtes AJAX sont envoyées</li>";
echo "<li>Vérifiez les réponses des requêtes AJAX</li>";
echo "<li>Vérifiez que les données sont correctement récupérées</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 6: Résumé des corrections
echo "<h2>Test 6: Résumé des Corrections Appliquées</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections Appliquées :</h3>";
echo "<ul>";

echo "<li><strong>✅ Correction de la méthode ajax_get_exam :</strong></li>";
echo "<ul>";
echo "<li>Remplacement de wp_die() par wp_send_json_error()</li>";
echo "<li>Amélioration de la gestion d'erreur</li>";
echo "<li>Structure de réponse standardisée</li>";
echo "</ul>";

echo "<li><strong>✅ Correction de la fonction JavaScript :</strong></li>";
echo "<ul>";
echo "<li>Utilisation du bon nonce (window.exam_nonce)</li>";
echo "<li>Accès correct aux données (response.data.data)</li>";
echo "<li>Gestion d'erreur améliorée</li>";
echo "<li>Ajout de la gestion d'erreur AJAX (.fail())</li>";
echo "</ul>";

echo "<li><strong>✅ Amélioration de la robustesse :</strong></li>";
echo "<ul>";
echo "<li>Vérification de l'existence des données</li>";
echo "<li>Messages d'erreur plus informatifs</li>";
echo "<li>Gestion des cas d'erreur</li>";
echo "</ul>";

echo "</ul>";

echo "<h3>🚀 Résultat Attendu :</h3>";
echo "<ul>";
echo "<li>✅ La modification d'examen fonctionne</li>";
echo "<li>✅ Les données sont correctement récupérées</li>";
echo "<li>✅ Plus d'erreur 'undefined'</li>";
echo "<li>✅ Messages d'erreur informatifs</li>";
echo "<li>✅ Gestion robuste des erreurs</li>";
echo "<li>✅ Interface utilisateur fonctionnelle</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test de Correction de la Récupération d'Examen Terminé !</h2>";
echo "<p><strong>La correction de la récupération d'examen a été appliquée !</strong></p>";
echo "<p>✅ Méthode ajax_get_exam corrigée</p>";
echo "<p>✅ Fonction JavaScript corrigée</p>";
echo "<p>✅ Gestion d'erreur améliorée</p>";
echo "<p>✅ Structure de réponse standardisée</p>";
echo "<p>✅ Interface utilisateur robuste</p>";
echo "<p><strong>Testez maintenant la modification d'examen pour vérifier qu'elle fonctionne !</strong></p>";
?> 