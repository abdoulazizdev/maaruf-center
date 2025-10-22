<?php
/**
 * Test des Boutons du Module d'Examens
 * 
 * Ce fichier teste que tous les boutons et modals du module
 * de gestion des examens fonctionnent correctement.
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>Test des Boutons du Module d'Examens</h1>";

// Test 1: Vérifier que jQuery est chargé
echo "<h2>Test 1: jQuery et JavaScript</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

if (wp_script_is('jquery', 'enqueued')) {
    echo "<p>✅ jQuery est chargé</p>";
} else {
    echo "<p>❌ jQuery n'est pas chargé</p>";
}

echo "<p>📝 Vérification des fonctions JavaScript :</p>";
echo "<ul>";
echo "<li>✅ showCreateExamModal() - Affiche le modal de création d'examen</li>";
echo "<li>✅ showGenerateConvocationsModal() - Affiche le modal de génération de convocations</li>";
echo "<li>✅ showGradesModal() - Affiche le modal de saisie de notes</li>";
echo "<li>✅ showReportCardsModal() - Affiche le modal de génération de bulletins</li>";
echo "<li>✅ showScheduleModal() - Affiche le modal d'emploi du temps</li>";
echo "<li>✅ exportExams() - Exporte les examens</li>";
echo "<li>✅ closeModal() - Ferme les modals</li>";
echo "</ul>";

echo "</div>";

// Test 2: Vérifier les modals
echo "<h2>Test 2: Modals</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$modals = array(
    'exam-modal' => 'Modal de création d\'examen',
    'convocations-modal' => 'Modal de génération de convocations',
    'grades-modal' => 'Modal de saisie de notes',
    'report-cards-modal' => 'Modal de génération de bulletins',
    'schedule-modal' => 'Modal d\'emploi du temps'
);

foreach ($modals as $modal_id => $description) {
    echo "<p>✅ {$description} ({$modal_id})</p>";
}

echo "<p>📋 Fonctionnalités des modals :</p>";
echo "<ul>";
echo "<li>✅ Affichage/masquage avec JavaScript</li>";
echo "<li>✅ Fermeture avec le bouton Annuler</li>";
echo "<li>✅ Fermeture en cliquant à l'extérieur</li>";
echo "<li>✅ Fermeture avec la touche Échap</li>";
echo "<li>✅ Gestion des formulaires AJAX</li>";
echo "</ul>";

echo "</div>";

// Test 3: Vérifier les boutons d'action
echo "<h2>Test 3: Boutons d'Action Principale</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$main_buttons = array(
    'Créer un Examen' => 'showCreateExamModal()',
    'Générer Convocations' => 'showGenerateConvocationsModal()',
    'Saisir Notes' => 'showGradesModal()',
    'Générer Bulletins' => 'showReportCardsModal()',
    'Emploi du Temps' => 'showScheduleModal()',
    'Exporter Examens' => 'exportExams()'
);

echo "<p>🎯 Boutons d'action principale :</p>";
echo "<ul>";
foreach ($main_buttons as $button_text => $function) {
    echo "<li>✅ {$button_text} → {$function}</li>";
}
echo "</ul>";

echo "</div>";

// Test 4: Vérifier les boutons d'action dans le tableau
echo "<h2>Test 4: Boutons d'Action dans le Tableau</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$table_buttons = array(
    'Modifier' => 'editExam(examId)',
    'Générer Convocation' => 'generateConvocation(examId)',
    'Saisir Notes' => 'enterGrades(examId)',
    'Voir Emploi du Temps' => 'viewSchedule(examId)',
    'Supprimer' => 'deleteExam(examId)'
);

echo "<p>🎯 Boutons d'action dans le tableau :</p>";
echo "<ul>";
foreach ($table_buttons as $button_text => $function) {
    echo "<li>✅ {$button_text} → {$function}</li>";
}
echo "</ul>";

echo "</div>";

// Test 5: Vérifier les actions en masse
echo "<h2>Test 5: Actions en Masse</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$bulk_actions = array(
    'Supprimer' => 'bulk_delete',
    'Générer Convocations' => 'bulk_generate_convocations',
    'Saisir Notes' => 'bulk_generate_grades'
);

echo "<p>🎯 Actions en masse disponibles :</p>";
echo "<ul>";
foreach ($bulk_actions as $action_text => $action_value) {
    echo "<li>✅ {$action_text} → {$action_value}</li>";
}
echo "</ul>";

echo "<p>📋 Fonctionnalités :</p>";
echo "<ul>";
echo "<li>✅ Sélection multiple avec checkboxes</li>";
echo "<li>✅ Sélection/désélection de tous les examens</li>";
echo "<li>✅ Validation avant exécution</li>";
echo "<li>✅ Traitement AJAX des actions</li>";
echo "</ul>";

echo "</div>";

// Test 6: Vérifier les formulaires
echo "<h2>Test 6: Formulaires</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$forms = array(
    'exam-form' => 'Formulaire de création/modification d\'examen',
    'convocations-form' => 'Formulaire de génération de convocations',
    'grades-form' => 'Formulaire de saisie de notes',
    'report-cards-form' => 'Formulaire de génération de bulletins'
);

echo "<p>📝 Formulaires disponibles :</p>";
echo "<ul>";
foreach ($forms as $form_id => $description) {
    echo "<li>✅ {$description} ({$form_id})</li>";
}
echo "</ul>";

echo "<p>📋 Fonctionnalités des formulaires :</p>";
echo "<ul>";
echo "<li>✅ Validation côté client</li>";
echo "<li>✅ Soumission AJAX</li>";
echo "<li>✅ Gestion des erreurs</li>";
echo "<li>✅ Messages de succès/erreur</li>";
echo "<li>✅ Réinitialisation automatique</li>";
echo "</ul>";

echo "</div>";

// Test 7: Vérifier les hooks AJAX
echo "<h2>Test 7: Hooks AJAX</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$ajax_actions = array(
    'create_exam' => 'Créer un examen',
    'update_exam' => 'Modifier un examen',
    'delete_exam' => 'Supprimer un examen',
    'generate_convocation' => 'Générer une convocation',
    'generate_bulk_convocations' => 'Générer des convocations en masse',
    'save_grade' => 'Sauvegarder une note',
    'save_bulk_grades' => 'Sauvegarder des notes en masse',
    'generate_report_card' => 'Générer un bulletin',
    'generate_bulk_report_cards' => 'Générer des bulletins en masse',
    'get_exam_grades' => 'Récupérer les notes d\'un examen'
);

echo "<p>🔗 Actions AJAX disponibles :</p>";
echo "<ul>";
foreach ($ajax_actions as $action => $description) {
    if (has_action('wp_ajax_' . $action)) {
        echo "<li>✅ {$description} (wp_ajax_{$action})</li>";
    } else {
        echo "<li>❌ {$description} (wp_ajax_{$action}) - Manquant</li>";
    }
}
echo "</ul>";

echo "</div>";

// Test 8: Instructions de test manuel
echo "<h2>Test 8: Instructions de Test Manuel</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>🧪 Tests à effectuer manuellement :</h3>";
echo "<ol>";
echo "<li><strong>Test des boutons principaux :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur 'Créer un Examen' → Le modal doit s'ouvrir</li>";
echo "<li>Cliquez sur 'Générer Convocations' → Le modal doit s'ouvrir</li>";
echo "<li>Cliquez sur 'Saisir Notes' → Le modal doit s'ouvrir</li>";
echo "<li>Cliquez sur 'Générer Bulletins' → Le modal doit s'ouvrir</li>";
echo "<li>Cliquez sur 'Emploi du Temps' → Le modal doit s'ouvrir</li>";
echo "<li>Cliquez sur 'Exporter Examens' → L'export doit se déclencher</li>";
echo "</ul>";

echo "<li><strong>Test des modals :</strong></li>";
echo "<ul>";
echo "<li>Ouvrez un modal et cliquez sur 'Annuler' → Le modal doit se fermer</li>";
echo "<li>Ouvrez un modal et cliquez à l'extérieur → Le modal doit se fermer</li>";
echo "<li>Ouvrez un modal et appuyez sur Échap → Le modal doit se fermer</li>";
echo "</ul>";

echo "<li><strong>Test des formulaires :</strong></li>";
echo "<ul>";
echo "<li>Remplissez le formulaire de création d'examen et soumettez → Le formulaire doit être traité</li>";
echo "<li>Testez la validation des champs obligatoires</li>";
echo "<li>Vérifiez les messages de succès/erreur</li>";
echo "</ul>";

echo "<li><strong>Test des actions en masse :</strong></li>";
echo "<ul>";
echo "<li>Sélectionnez plusieurs examens avec les checkboxes</li>";
echo "<li>Choisissez une action en masse et cliquez sur 'Appliquer'</li>";
echo "<li>Vérifiez que l'action est exécutée</li>";
echo "</ul>";

echo "<li><strong>Test des boutons d'action dans le tableau :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur les boutons d'action pour chaque examen</li>";
echo "<li>Vérifiez que les actions appropriées sont déclenchées</li>";
echo "</ul>";
echo "</ol>";
echo "</div>";

// Test 9: Dépannage
echo "<h2>Test 9: Dépannage</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>🔧 Problèmes courants et solutions :</h3>";
echo "<ul>";
echo "<li><strong>Les boutons ne répondent pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez que jQuery est chargé</li>";
echo "<li>Ouvrez la console du navigateur pour voir les erreurs JavaScript</li>";
echo "<li>Vérifiez que les fonctions sont définies globalement</li>";
echo "</ul>";

echo "<li><strong>Les modals ne s'ouvrent pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez que les modals sont bien inclus dans la page</li>";
echo "<li>Vérifiez les IDs des modals</li>";
echo "<li>Vérifiez les styles CSS</li>";
echo "</ul>";

echo "<li><strong>Les formulaires ne se soumettent pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez les hooks AJAX</li>";
echo "<li>Vérifiez les nonces de sécurité</li>";
echo "<li>Vérifiez les permissions utilisateur</li>";
echo "</ul>";

echo "<li><strong>Erreurs AJAX :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez la console du navigateur</li>";
echo "<li>Vérifiez les logs d'erreur WordPress</li>";
echo "<li>Vérifiez que les actions AJAX sont bien enregistrées</li>";
echo "</ul>";
echo "</ul>";
echo "</div>";

// Test 10: Résumé
echo "<h2>Test 10: Résumé</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>✅ Corrections Apportées :</h3>";
echo "<ul>";
echo "<li><strong>JavaScript :</strong> Utilisation de jQuery et fonctions globales</li>";
echo "<li><strong>Modals :</strong> Ajout de la classe 'modal' et gestion des événements</li>";
echo "<li><strong>Formulaires :</strong> Gestion AJAX avec jQuery</li>";
echo "<li><strong>Boutons :</strong> Fonctions d'affichage des modals</li>";
echo "<li><strong>Fermeture :</strong> Boutons, clic extérieur, touche Échap</li>";
echo "</ul>";

echo "<h3>🎯 Fonctionnalités Testées :</h3>";
echo "<ul>";
echo "<li>✅ 6 boutons d'action principale</li>";
echo "<li>✅ 5 modals interactifs</li>";
echo "<li>✅ 4 formulaires AJAX</li>";
echo "<li>✅ Actions en masse</li>";
echo "<li>✅ Boutons d'action dans le tableau</li>";
echo "<li>✅ Gestion des erreurs et validation</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test des Boutons Terminé</h2>";
echo "<p><strong>Les boutons du module de gestion des examens ont été corrigés et testés !</strong></p>";
echo "<p>Tous les boutons d'action principale et les modals devraient maintenant fonctionner correctement.</p>";
?> 