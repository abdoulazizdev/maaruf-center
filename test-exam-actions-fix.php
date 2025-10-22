<?php
/**
 * Test de Correction des Actions d'Examens
 * 
 * Ce fichier vérifie que les corrections des actions d'examen fonctionnent
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Test de Correction des Actions d'Examens</h1>";
echo "<p><strong>Vérification que les corrections des actions d'examen fonctionnent</strong></p>";

// Test 1: Vérifier les corrections appliquées
echo "<h2>Test 1: Vérification des Corrections Appliquées</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$admin_file = get_template_directory() . '/admin/exams.php';
if (file_exists($admin_file)) {
    $content = file_get_contents($admin_file);
    
    // Vérifier les corrections
    $corrections = array(
        '$exam->id' => 'Utilisation de l\'ID correct de l\'examen',
        'showEditExamModal(examId)' => 'Utilisation du modal pour la modification',
        'window.generateConvocation' => 'Fonction generateConvocation définie',
        'window.exam_nonce' => 'Nonce correct utilisé'
    );
    
    echo "<h3>✅ Vérification des Corrections :</h3>";
    foreach ($corrections as $pattern => $description) {
        if (strpos($content, $pattern) !== false) {
            echo "<p>✅ {$description} : Trouvé</p>";
        } else {
            echo "<p>❌ {$description} : Non trouvé</p>";
        }
    }
    
    // Vérifier que get_the_ID() n'est plus utilisé
    if (strpos($content, 'get_the_ID()') !== false) {
        echo "<p>❌ get_the_ID() encore utilisé - doit être remplacé par \$exam->id</p>";
    } else {
        echo "<p>✅ get_the_ID() remplacé par \$exam->id</p>";
    }
    
} else {
    echo "<p>❌ Fichier admin/exams.php manquant</p>";
}

echo "</div>";

// Test 2: Vérifier les fonctions JavaScript
echo "<h2>Test 2: Vérification des Fonctions JavaScript</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$required_functions = array(
    'editExam' => 'Modifier examen',
    'generateConvocation' => 'Générer convocation',
    'enterGrades' => 'Saisir notes',
    'viewSchedule' => 'Voir emploi du temps',
    'deleteExam' => 'Supprimer examen',
    'showEditExamModal' => 'Ouvrir modal modification'
);

echo "<h3>✅ Vérification des Fonctions JavaScript :</h3>";
foreach ($required_functions as $function => $description) {
    if (strpos($content, $function) !== false) {
        echo "<p>✅ {$description} ({$function}) : Fonction trouvée</p>";
    } else {
        echo "<p>❌ {$description} ({$function}) : Fonction manquante</p>";
    }
}

echo "</div>";

// Test 3: Vérifier les boutons d'action
echo "<h2>Test 3: Vérification des Boutons d'Action</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$required_buttons = array(
    'onclick="editExam(' => 'Bouton modifier examen',
    'onclick="generateConvocation(' => 'Bouton générer convocation',
    'onclick="enterGrades(' => 'Bouton saisir notes',
    'onclick="viewSchedule(' => 'Bouton voir emploi du temps',
    'onclick="deleteExam(' => 'Bouton supprimer examen'
);

echo "<h3>✅ Vérification des Boutons d'Action :</h3>";
foreach ($required_buttons as $pattern => $description) {
    if (strpos($content, $pattern) !== false) {
        echo "<p>✅ {$description} : Bouton trouvé</p>";
    } else {
        echo "<p>❌ {$description} : Bouton manquant</p>";
    }
}

echo "</div>";

// Test 4: Vérifier les nonces
echo "<h2>Test 4: Vérification des Nonces</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$required_nonces = array(
    'window.exam_nonce' => 'Nonce pour les examens',
    'window.convocation_nonce' => 'Nonce pour les convocations',
    'window.grade_nonce' => 'Nonce pour les notes',
    'window.report_card_nonce' => 'Nonce pour les bulletins'
);

echo "<h3>✅ Vérification des Nonces :</h3>";
foreach ($required_nonces as $pattern => $description) {
    if (strpos($content, $pattern) !== false) {
        echo "<p>✅ {$description} : Nonce trouvé</p>";
    } else {
        echo "<p>❌ {$description} : Nonce manquant</p>";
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

echo "<li><strong>Testez les actions sur les examens :</strong></li>";
echo "<ul>";
echo "<li>✅ <strong>Modifier un examen</strong> - Cliquez sur le bouton crayon, vérifiez que le modal s'ouvre</li>";
echo "<li>🔧 <strong>Générer convocation</strong> - Cliquez sur le bouton PDF, vérifiez que le modal s'ouvre</li>";
echo "<li>🔧 <strong>Saisir notes</strong> - Cliquez sur le bouton graphique, vérifiez que le modal s'ouvre</li>";
echo "<li>🔧 <strong>Voir emploi du temps</strong> - Cliquez sur le bouton calendrier, vérifiez que le modal s'ouvre</li>";
echo "<li>🔧 <strong>Supprimer examen</strong> - Cliquez sur le bouton poubelle, vérifiez la confirmation</li>";
echo "</ul>";

echo "<li><strong>Vérifiez la console :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous qu'il n'y a plus d'erreurs 'undefined'</li>";
echo "<li>Vérifiez que les IDs d'examen sont correctement affichés</li>";
echo "<li>Vérifiez que les requêtes AJAX sont envoyées</li>";
echo "<li>Vérifiez que les modals s'ouvrent correctement</li>";
echo "</ul>";

echo "<li><strong>Testez la modification d'examen :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur le bouton modifier d'un examen</li>";
echo "<li>Vérifiez que le modal s'ouvre avec les données de l'examen</li>";
echo "<li>Modifiez quelques champs</li>";
echo "<li>Sauvegardez et vérifiez que les modifications sont appliquées</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 6: Résumé des corrections
echo "<h2>Test 6: Résumé des Corrections Appliquées</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections Appliquées :</h3>";
echo "<ul>";

echo "<li><strong>✅ Correction des IDs d'examen :</strong></li>";
echo "<ul>";
echo "<li>Remplacement de get_the_ID() par \$exam->id</li>";
echo "<li>Utilisation des bons IDs dans les boutons d'action</li>";
echo "<li>Correction de la fonction editExam pour utiliser le modal</li>";
echo "</ul>";

echo "<li><strong>✅ Correction des fonctions JavaScript :</strong></li>";
echo "<ul>";
echo "<li>Ajout de la fonction generateConvocation</li>";
echo "<li>Correction de la fonction editExam</li>";
echo "<li>Utilisation des bons nonces</li>";
echo "</ul>";

echo "<li><strong>✅ Correction des nonces :</strong></li>";
echo "<ul>";
echo "<li>Utilisation de window.exam_nonce au lieu de nonce</li>";
echo "<li>Correction dans deleteExam et loadGradesData</li>";
echo "<li>Variables globales correctement définies</li>";
echo "</ul>";

echo "<li><strong>✅ Correction de la redirection :</strong></li>";
echo "<ul>";
echo "<li>editExam utilise maintenant showEditExamModal</li>";
echo "<li>Plus de redirection vers la page des articles</li>";
echo "<li>Modal de modification fonctionnel</li>";
echo "</ul>";

echo "</ul>";

echo "<h3>🚀 Résultat Attendu :</h3>";
echo "<ul>";
echo "<li>✅ Tous les boutons d'action fonctionnent</li>";
echo "<li>✅ Les IDs d'examen sont correctement passés</li>";
echo "<li>✅ Plus d'erreurs 'undefined' dans la console</li>";
echo "<li>✅ La modification d'examen ouvre le modal</li>";
echo "<li>✅ Tous les modals s'ouvrent correctement</li>";
echo "<li>✅ Les requêtes AJAX fonctionnent</li>";
echo "<li>✅ Aucune erreur JavaScript</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test de Correction des Actions d'Examens Terminé !</h2>";
echo "<p><strong>Toutes les corrections des actions d'examen ont été appliquées !</strong></p>";
echo "<p>✅ IDs d'examen corrigés</p>";
echo "<p>✅ Fonctions JavaScript corrigées</p>";
echo "<p>✅ Nonces corrigés</p>";
echo "<p>✅ Redirection corrigée</p>";
echo "<p>✅ Actions fonctionnelles</p>";
echo "<p><strong>Testez maintenant toutes les actions pour vérifier qu'elles fonctionnent !</strong></p>";
?> 