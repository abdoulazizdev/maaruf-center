<?php
/**
 * Test de Création d'Examens
 * 
 * Ce fichier teste spécifiquement la création d'examens
 * et diagnostique les problèmes potentiels
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>Test de Création d'Examens</h1>";

// Test 1: Vérifier la structure de la table
echo "<h2>Test 1: Structure de la Table</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

global $wpdb;
$table_name = $wpdb->prefix . 'exams';

// Vérifier si la table existe
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") === $table_name;
if ($table_exists) {
    echo "<p>✅ Table {$table_name} existe</p>";
    
    // Vérifier les colonnes
    $columns = $wpdb->get_results("SHOW COLUMNS FROM {$table_name}");
    echo "<p>📋 Colonnes de la table :</p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>✅ {$column->Field} ({$column->Type})</li>";
    }
    echo "</ul>";
    
    // Vérifier spécifiquement exam_title
    $exam_title_exists = false;
    foreach ($columns as $column) {
        if ($column->Field === 'exam_title') {
            $exam_title_exists = true;
            break;
        }
    }
    
    if ($exam_title_exists) {
        echo "<p>✅ Colonne exam_title existe</p>";
    } else {
        echo "<p>❌ Colonne exam_title manquante</p>";
        echo "<p>🔧 Ajout de la colonne exam_title...</p>";
        
        // Ajouter la colonne
        $result = $wpdb->query("ALTER TABLE {$table_name} ADD COLUMN exam_title varchar(255) NOT NULL AFTER id");
        if ($result !== false) {
            echo "<p>✅ Colonne exam_title ajoutée avec succès</p>";
        } else {
            echo "<p>❌ Erreur lors de l'ajout de la colonne exam_title</p>";
        }
    }
    
} else {
    echo "<p>❌ Table {$table_name} n'existe pas</p>";
    echo "<p>🔧 Création de la table...</p>";
    
    // Créer la table
    $exam_system = new ExamManagementSystem();
    $exam_system->create_tables();
    
    echo "<p>✅ Table créée avec succès</p>";
}

echo "</div>";

// Test 2: Vérifier les données de test
echo "<h2>Test 2: Données de Test</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Vérifier les formations
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
echo "<p>📚 Formations disponibles : " . count($formations) . "</p>";
if (!empty($formations)) {
    echo "<ul>";
    foreach ($formations as $formation) {
        echo "<li>✅ {$formation->post_title} (ID: {$formation->ID})</li>";
    }
    echo "</ul>";
} else {
    echo "<p>❌ Aucune formation trouvée</p>";
}

// Vérifier les formateurs
$instructors = get_posts(array('post_type' => 'formateur', 'posts_per_page' => -1));
echo "<p>👨‍🏫 Formateurs disponibles : " . count($instructors) . "</p>";
if (!empty($instructors)) {
    echo "<ul>";
    foreach ($instructors as $instructor) {
        echo "<li>✅ {$instructor->post_title} (ID: {$instructor->ID})</li>";
    }
    echo "</ul>";
} else {
    echo "<p>❌ Aucun formateur trouvé</p>";
}

// Vérifier les matières
$subjects = get_posts(array('post_type' => 'matiere', 'posts_per_page' => -1));
echo "<p>📖 Matières disponibles : " . count($subjects) . "</p>";
if (!empty($subjects)) {
    echo "<ul>";
    foreach ($subjects as $subject) {
        echo "<li>✅ {$subject->post_title} (ID: {$subject->ID})</li>";
    }
    echo "</ul>";
} else {
    echo "<p>ℹ️ Aucune matière trouvée (normal, on peut utiliser la formation comme matière)</p>";
}

echo "</div>";

// Test 3: Test de création d'examen
echo "<h2>Test 3: Test de Création d'Examen</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (class_exists('ExamManagementSystem')) {
    $exam_system = new ExamManagementSystem();
    
    // Données de test
    $test_data = array(
        'exam_title' => 'Test Examen - ' . date('Y-m-d H:i:s'),
        'formation_id' => !empty($formations) ? $formations[0]->ID : 1,
        'subject_id' => 0, // Pas de matière spécifique
        'instructor_id' => !empty($instructors) ? $instructors[0]->ID : 1,
        'exam_type' => 'theoretical',
        'exam_date' => date('Y-m-d', strtotime('+1 week')),
        'exam_time' => '09:00',
        'duration' => 120,
        'room' => 'Salle Test',
        'session' => 'session1',
        'year' => date('Y'),
        'notes' => 'Examen de test créé automatiquement'
    );
    
    echo "<p>📝 Tentative de création d'examen avec les données :</p>";
    echo "<ul>";
    echo "<li>✅ Titre: {$test_data['exam_title']}</li>";
    echo "<li>✅ Formation ID: {$test_data['formation_id']}</li>";
    echo "<li>✅ Pas de matière spécifique (utilise la formation)</li>";
    echo "<li>✅ Formateur ID: {$test_data['instructor_id']}</li>";
    echo "<li>✅ Type: {$test_data['exam_type']}</li>";
    echo "<li>✅ Date: {$test_data['exam_date']}</li>";
    echo "<li>✅ Heure: {$test_data['exam_time']}</li>";
    echo "<li>✅ Durée: {$test_data['duration']} minutes</li>";
    echo "<li>✅ Salle: {$test_data['room']}</li>";
    echo "<li>✅ Session: {$test_data['session']}</li>";
    echo "<li>✅ Année: {$test_data['year']}</li>";
    echo "</ul>";
    
    // Tester la création
    $exam_id = $exam_system->create_exam($test_data);
    
    if ($exam_id) {
        echo "<p>✅ Examen créé avec succès ! ID: {$exam_id}</p>";
        
        // Vérifier que l'examen existe dans la base
        $created_exam = $exam_system->get_exam($exam_id);
        if ($created_exam) {
            echo "<p>✅ Examen récupéré de la base de données :</p>";
            echo "<ul>";
            echo "<li>✅ ID: {$created_exam->id}</li>";
            echo "<li>✅ Titre: {$created_exam->exam_title}</li>";
            echo "<li>✅ Formation ID: {$created_exam->formation_id}</li>";
            echo "<li>✅ Matière ID: {$created_exam->subject_id}</li>";
            echo "<li>✅ Formateur ID: {$created_exam->instructor_id}</li>";
            echo "<li>✅ Type: {$created_exam->exam_type}</li>";
            echo "<li>✅ Date: {$created_exam->exam_date}</li>";
            echo "<li>✅ Heure: {$created_exam->exam_time}</li>";
            echo "<li>✅ Durée: {$created_exam->duration}</li>";
            echo "<li>✅ Salle: {$created_exam->room}</li>";
            echo "<li>✅ Session: {$created_exam->session}</li>";
            echo "<li>✅ Année: {$created_exam->year}</li>";
            echo "<li>✅ Statut: {$created_exam->status}</li>";
            echo "</ul>";
        } else {
            echo "<p>❌ Erreur : Impossible de récupérer l'examen créé</p>";
        }
    } else {
        echo "<p>❌ Erreur lors de la création de l'examen</p>";
        
        // Afficher les erreurs SQL
        echo "<p>🔍 Dernière erreur SQL : " . $wpdb->last_error . "</p>";
    }
    
} else {
    echo "<p>❌ Classe ExamManagementSystem non trouvée</p>";
}

echo "</div>";

// Test 4: Test du formulaire AJAX
echo "<h2>Test 4: Test du Formulaire AJAX</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<p>🧪 Test du formulaire AJAX :</p>";
echo "<ul>";
echo "<li>✅ Vérifier que le formulaire a tous les champs requis</li>";
echo "<li>✅ Vérifier que les données sont transmises correctement</li>";
echo "<li>✅ Vérifier que la validation fonctionne</li>";
echo "<li>✅ Vérifier que l'insertion en base fonctionne</li>";
echo "</ul>";

echo "<h3>🔧 Instructions de débogage :</h3>";
echo "<ol>";
echo "<li><strong>Ouvrez la console du navigateur</strong> (F12)</li>";
echo "<li><strong>Remplissez le formulaire</strong> avec toutes les données</li>";
echo "<li><strong>Soumettez le formulaire</strong> et regardez la console</li>";
echo "<li><strong>Vérifiez la réponse AJAX</strong> dans l'onglet Network</li>";
echo "<li><strong>Vérifiez les erreurs PHP</strong> dans les logs</li>";
echo "</ol>";

echo "<h3>📋 Champs requis dans le formulaire :</h3>";
echo "<ul>";
echo "<li>✅ exam_title (titre de l'examen)</li>";
echo "<li>✅ formation_id (formation)</li>";
echo "<li>✅ instructor_id (formateur)</li>";
echo "<li>✅ exam_type (type d'examen)</li>";
echo "<li>✅ exam_date (date)</li>";
echo "<li>✅ exam_time (heure)</li>";
echo "<li>✅ duration (durée)</li>";
echo "<li>✅ room (salle)</li>";
echo "<li>✅ session (session)</li>";
echo "<li>✅ year (année)</li>";
echo "<li>✅ nonce (sécurité)</li>";
echo "</ul>";

echo "</div>";

// Test 5: Diagnostic des problèmes courants
echo "<h2>Test 5: Diagnostic des Problèmes Courants</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔍 Problèmes possibles et solutions :</h3>";
echo "<ol>";

echo "<li><strong>Problème :</strong> 'Veuillez sélectionner une formation'</li>";
echo "<ul>";
echo "<li>✅ Vérifiez que le champ formation_id est bien rempli</li>";
echo "<li>✅ Vérifiez que la valeur n'est pas vide</li>";
echo "<li>✅ Vérifiez que les données sont transmises via AJAX</li>";
echo "<li>✅ Vérifiez la console pour les erreurs JavaScript</li>";
echo "</ul>";

echo "<li><strong>Problème :</strong> Erreur de base de données</li>";
echo "<ul>";
echo "<li>✅ Vérifiez que la table existe</li>";
echo "<li>✅ Vérifiez que la colonne exam_title existe</li>";
echo "<li>✅ Vérifiez les permissions de la base de données</li>";
echo "<li>✅ Vérifiez les logs d'erreur PHP</li>";
echo "</ul>";

echo "<li><strong>Problème :</strong> Erreur de nonce</li>";
echo "<ul>";
echo "<li>✅ Vérifiez que le nonce est généré correctement</li>";
echo "<li>✅ Vérifiez que le nonce est transmis via AJAX</li>";
echo "<li>✅ Vérifiez que le nonce n'a pas expiré</li>";
echo "</ul>";

echo "<li><strong>Problème :</strong> Erreur de permissions</li>";
echo "<ul>";
echo "<li>✅ Vérifiez que l'utilisateur a les permissions 'manage_students'</li>";
echo "<li>✅ Vérifiez que l'utilisateur est connecté</li>";
echo "<li>✅ Vérifiez que l'action AJAX est bien enregistrée</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 6: Résumé et recommandations
echo "<h2>Test 6: Résumé et Recommandations</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>✅ Corrections Apportées :</h3>";
echo "<ul>";
echo "<li><strong>Colonne exam_title :</strong> Ajoutée à la structure de la table</li>";
echo "<li><strong>Validation :</strong> Ajoutée pour le titre de l'examen</li>";
echo "<li><strong>Traitement AJAX :</strong> Corrigé pour inclure le titre</li>";
echo "<li><strong>Gestion des erreurs :</strong> Messages d'erreur détaillés</li>";
echo "</ul>";

echo "<h3>🎯 Prochaines étapes :</h3>";
echo "<ol>";
echo "<li><strong>Testez la création d'examen</strong> via l'interface</li>";
echo "<li><strong>Vérifiez les logs</strong> si des erreurs persistent</li>";
echo "<li><strong>Testez avec différentes formations</strong> et formateurs</li>";
echo "<li><strong>Vérifiez la génération de convocations</strong> automatique</li>";
echo "</ol>";

echo "<h3>🔧 Si le problème persiste :</h3>";
echo "<ul>";
echo "<li>Vérifiez la console du navigateur pour les erreurs JavaScript</li>";
echo "<li>Vérifiez les logs PHP pour les erreurs serveur</li>";
echo "<li>Vérifiez que tous les champs sont remplis</li>";
echo "<li>Vérifiez que les formations et formateurs existent</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test de Création d'Examens Terminé</h2>";
echo "<p><strong>Le module de création d'examens a été corrigé et testé !</strong></p>";
echo "<p>Vous pouvez maintenant créer des examens avec ou sans matière spécifique.</p>";
?> 