<?php
/**
 * Guide des Fonctionnalités d'Examens
 * 
 * Ce guide explique comment utiliser chaque fonctionnalité :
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

echo "<h1>📚 Guide des Fonctionnalités d'Examens</h1>";
echo "<p><strong>Comment utiliser chaque fonctionnalité du module d'examens</strong></p>";

// Guide 1: Génération de Convocations
echo "<h2>1. 📋 Génération de Convocations</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Comment faire :</h3>";
echo "<ol>";
echo "<li>Allez dans <strong>Admin > Centre de Formation > Examens</strong></li>";
echo "<li>Cliquez sur le bouton <strong>'Générer Convocations'</strong> (icône PDF)</li>";
echo "<li>Dans le modal qui s'ouvre :</li>";
echo "<ul>";
echo "<li>Sélectionnez une <strong>Formation</strong></li>";
echo "<li>Sélectionnez une <strong>Session</strong> (Session 1 ou Session 2)</li>";
echo "<li>Choisissez le <strong>Format</strong> (PDF, Email, ou les deux)</li>";
echo "<li>Cliquez sur <strong>'Générer'</strong></li>";
echo "</ul>";
echo "<li>Vous devriez voir un message : <strong>'X convocations générées avec succès'</strong></li>";
echo "</ol>";

echo "<h3>⚠️ Si ça ne marche pas :</h3>";
echo "<ul>";
echo "<li>Vérifiez qu'il y a des étudiants dans la formation sélectionnée</li>";
echo "<li>Vérifiez que les étudiants ont des numéros d'étudiant</li>";
echo "<li>Vérifiez qu'il y a des examens pour cette formation et session</li>";
echo "<li>Exécutez le fichier <code>fix-exam-functionalities.php</code> pour corriger les problèmes</li>";
echo "</ul>";

echo "</div>";

// Guide 2: Saisie de Notes
echo "<h2>2. 📊 Saisie de Notes</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Comment faire :</h3>";
echo "<ol>";
echo "<li>Dans la liste des examens, cliquez sur le bouton <strong>'Saisir Notes'</strong> (icône graphique)</li>";
echo "<li>Le modal s'ouvre avec la liste des étudiants de la formation</li>";
echo "<li>Pour chaque étudiant :</li>";
echo "<ul>";
echo "<li>Entrez la <strong>note théorique</strong> (sur 20)</li>";
echo "<li>Entrez la <strong>note pratique</strong> (sur 20)</li>";
echo "<li>Ajoutez des <strong>commentaires</strong> si nécessaire</li>";
echo "<li>La <strong>moyenne</strong> se calcule automatiquement</li>";
echo "</ul>";
echo "<li>Cliquez sur <strong>'Sauvegarder'</strong></li>";
echo "<li>Vous devriez voir : <strong>'X notes sauvegardées avec succès'</strong></li>";
echo "</ol>";

echo "<h3>⚠️ Si ça ne marche pas :</h3>";
echo "<ul>";
echo "<li>Vérifiez que l'examen a des étudiants inscrits</li>";
echo "<li>Vérifiez que les notes sont entre 0 et 20</li>";
echo "<li>Vérifiez que vous avez les permissions d'administrateur</li>";
echo "<li>Exécutez le fichier <code>fix-exam-functionalities.php</code></li>";
echo "</ul>";

echo "</div>";

// Guide 3: Emploi du Temps
echo "<h2>3. 📅 Emploi du Temps</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Comment faire :</h3>";
echo "<ol>";
echo "<li>Cliquez sur le bouton <strong>'Emploi du Temps'</strong> (icône calendrier)</li>";
echo "<li>Le modal s'ouvre avec la liste des examens</li>";
echo "<li>Vous pouvez filtrer par :</li>";
echo "<ul>";
echo "<li><strong>Formation</strong> : Sélectionnez une formation spécifique</li>";
echo "<li><strong>Session</strong> : Sélectionnez une session</li>";
echo "</ul>";
echo "<li>Le tableau affiche :</li>";
echo "<ul>";
echo "<li>Date et heure de l'examen</li>";
echo "<li>Titre de l'examen</li>";
echo "<li>Formation</li>";
echo "<li>Formateur</li>";
echo "<li>Salle</li>";
echo "<li>Type d'examen</li>";
echo "</ul>";
echo "</ol>";

echo "<h3>⚠️ Si ça ne marche pas :</h3>";
echo "<ul>";
echo "<li>Vérifiez qu'il y a des examens créés</li>";
echo "<li>Vérifiez que les examens ont des dates et heures</li>";
echo "<li>Vérifiez que les formations et formateurs existent</li>";
echo "<li>Exécutez le fichier <code>fix-exam-functionalities.php</code></li>";
echo "</ul>";

echo "</div>";

// Guide 4: Génération de Bulletins
echo "<h2>4. 📄 Génération de Bulletins</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Comment faire :</h3>";
echo "<ol>";
echo "<li>Cliquez sur le bouton <strong>'Générer Bulletins'</strong> (icône document)</li>";
echo "<li>Dans le modal qui s'ouvre :</li>";
echo "<ul>";
echo "<li>Sélectionnez une <strong>Formation</strong></li>";
echo "<li>Sélectionnez une <strong>Session</strong></li>";
echo "<li>Entrez l'<strong>Année</strong></li>";
echo "<li>Choisissez le <strong>Format</strong> (PDF, Email, ou les deux)</li>";
echo "<li>Cochez <strong>'Inclure classement'</strong> si vous voulez le classement</li>";
echo "</ul>";
echo "<li>Cliquez sur <strong>'Générer'</strong></li>";
echo "<li>Les bulletins seront générés pour tous les étudiants de la formation</li>";
echo "</ol>";

echo "<h3>⚠️ Si ça ne marche pas :</h3>";
echo "<ul>";
echo "<li>Vérifiez qu'il y a des notes saisies pour les examens</li>";
echo "<li>Vérifiez qu'il y a des étudiants dans la formation</li>";
echo "<li>Vérifiez que la session et l'année correspondent aux examens</li>";
echo "<li>Exécutez le fichier <code>fix-exam-functionalities.php</code></li>";
echo "</ul>";

echo "</div>";

// Guide 5: Modification d'Examen
echo "<h2>5. ✏️ Modification d'Examen</h2>";
echo "<div style='background: #f3e5f5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Comment faire :</h3>";
echo "<ol>";
echo "<li>Dans la liste des examens, cliquez sur le bouton <strong>'Modifier'</strong> (icône crayon)</li>";
echo "<li>Le modal s'ouvre avec les données de l'examen pré-remplies</li>";
echo "<li>Modifiez les champs souhaités :</li>";
echo "<ul>";
echo "<li>Titre de l'examen</li>";
echo "<li>Formation</li>";
echo "<li>Matière (optionnel)</li>";
echo "<li>Formateur</li>";
echo "<li>Type d'examen</li>";
echo "<li>Date et heure</li>";
echo "<li>Durée</li>";
echo "<li>Salle</li>";
echo "<li>Session</li>";
echo "<li>Année</li>";
echo "<li>Notes</li>";
echo "</ul>";
echo "<li>Cliquez sur <strong>'Sauvegarder'</strong></li>";
echo "<li>L'examen sera mis à jour</li>";
echo "</ol>";

echo "<h3>⚠️ Si ça ne marche pas :</h3>";
echo "<ul>";
echo "<li>Vérifiez que tous les champs obligatoires sont remplis</li>";
echo "<li>Vérifiez que la date est au bon format (YYYY-MM-DD)</li>";
echo "<li>Vérifiez que l'heure est au bon format (HH:MM)</li>";
echo "<li>Exécutez le fichier <code>fix-exam-functionalities.php</code></li>";
echo "</ul>";

echo "</div>";

// Guide 6: Export des Examens
echo "<h2>6. 📤 Export des Examens</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Comment faire :</h3>";
echo "<ol>";
echo "<li>Cliquez sur le bouton <strong>'Exporter Examens'</strong> (icône téléchargement)</li>";
echo "<li>Un fichier CSV sera téléchargé automatiquement</li>";
echo "<li>Le fichier contient toutes les informations des examens</li>";
echo "</ol>";

echo "<h3>⚠️ Si ça ne marche pas :</h3>";
echo "<ul>";
echo "<li>Vérifiez qu'il y a des examens dans la base de données</li>";
echo "<li>Vérifiez que votre navigateur autorise les téléchargements</li>";
echo "<li>Exécutez le fichier <code>fix-exam-functionalities.php</code></li>";
echo "</ul>";

echo "</div>";

// Guide 7: Dépannage
echo "<h2>7. 🔧 Dépannage</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>Problèmes courants et solutions :</h3>";
echo "<ul>";

echo "<li><strong>Erreur 'undefined' dans la console :</strong></li>";
echo "<ul>";
echo "<li>Exécutez <code>test-exam-complete-fix.php</code></li>";
echo "<li>Vérifiez que les nonces sont correctement générés</li>";
echo "<li>Vérifiez que les scripts JavaScript sont chargés</li>";
echo "</ul>";

echo "<li><strong>Modal ne s'ouvre pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez que jQuery est chargé</li>";
echo "<li>Vérifiez qu'il n'y a pas d'erreurs JavaScript</li>";
echo "<li>Vérifiez que les IDs des modals sont corrects</li>";
echo "</ul>";

echo "<li><strong>Données ne se sauvegardent pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez les permissions d'administrateur</li>";
echo "<li>Vérifiez que les tables existent</li>";
echo "<li>Vérifiez que les hooks AJAX sont enregistrés</li>";
echo "</ul>";

echo "<li><strong>Convocations ne se génèrent pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez qu'il y a des étudiants dans la formation</li>";
echo "<li>Vérifiez que les étudiants ont des numéros</li>";
echo "<li>Vérifiez que la table exam_convocations existe</li>";
echo "</ul>";

echo "<li><strong>Notes ne s'affichent pas :</strong></li>";
echo "<ul>";
echo "<li>Vérifiez qu'il y a des étudiants dans la formation de l'examen</li>";
echo "<li>Vérifiez que la table exam_grades existe</li>";
echo "<li>Vérifiez que les données sont envoyées correctement</li>";
echo "</ul>";

echo "</ul>";

echo "<h3>Fichiers de diagnostic :</h3>";
echo "<ul>";
echo "<li><code>test-exam-complete-fix.php</code> - Diagnostic complet</li>";
echo "<li><code>fix-exam-functionalities.php</code> - Correction automatique</li>";
echo "<li><code>test-exam-functionalities-debug.php</code> - Diagnostic détaillé</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎯 Guide Terminé !</h2>";
echo "<p><strong>Vous avez maintenant toutes les informations pour utiliser le module d'examens !</strong></p>";
echo "<p>✅ Guide des convocations</p>";
echo "<p>✅ Guide des notes</p>";
echo "<p>✅ Guide de l'emploi du temps</p>";
echo "<p>✅ Guide des bulletins</p>";
echo "<p>✅ Guide de modification</p>";
echo "<p>✅ Guide d'export</p>";
echo "<p>✅ Guide de dépannage</p>";
echo "<p><strong>Testez chaque fonctionnalité et contactez-nous si vous avez des problèmes !</strong></p>";
?> 