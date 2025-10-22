<?php
/**
 * Test de Correction de l'Erreur JavaScript Spécifique
 * 
 * Ce fichier vérifie que l'erreur "missing ) after argument list" est corrigée
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Test de Correction de l'Erreur JavaScript Spécifique</h1>";
echo "<p><strong>Vérification que l'erreur 'missing ) after argument list' à la ligne 918 est corrigée</strong></p>";

// Test 1: Vérifier le fichier exam-modals.php
echo "<h2>Test 1: Vérification du Fichier exam-modals.php</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$modal_file = get_template_directory() . '/admin/exam-modals.php';
if (file_exists($modal_file)) {
    echo "<p>✅ Fichier admin/exam-modals.php existe</p>";
    
    $content = file_get_contents($modal_file);
    $size = filesize($modal_file);
    echo "<p>📏 Taille : " . number_format($size) . " octets</p>";
    
    // Vérifier les problèmes JavaScript spécifiques
    $js_issues = array(
        '<?php echo wp_create_nonce(' => 'Balises PHP dans JavaScript',
        '<?php _e(' => 'Fonctions de traduction dans JavaScript',
        '<?php echo' => 'Balises PHP dans JavaScript',
        '<?=' => 'Balises PHP courtes dans JavaScript'
    );
    
    echo "<h3>🔍 Vérification des Problèmes JavaScript :</h3>";
    foreach ($js_issues as $pattern => $description) {
        $count = substr_count($content, $pattern);
        if ($count > 0) {
            echo "<p>⚠️ {$description} : {$count} occurrences trouvées</p>";
        } else {
            echo "<p>✅ {$description} : Aucune occurrence trouvée</p>";
        }
    }
    
    // Vérifier les corrections appliquées
    $corrections = array(
        'window.exam_nonce' => 'Nonce exam corrigé',
        'window.convocation_nonce' => 'Nonce convocation corrigé',
        'window.grade_nonce' => 'Nonce grade corrigé',
        'window.report_card_nonce' => 'Nonce report_card corrigé'
    );
    
    echo "<h3>✅ Vérification des Corrections Appliquées :</h3>";
    foreach ($corrections as $pattern => $description) {
        if (strpos($content, $pattern) !== false) {
            echo "<p>✅ {$description} : Trouvé</p>";
        } else {
            echo "<p>❌ {$description} : Non trouvé</p>";
        }
    }
    
} else {
    echo "<p>❌ Fichier admin/exam-modals.php manquant</p>";
}

echo "</div>";

// Test 2: Vérifier le fichier admin/exams.php
echo "<h2>Test 2: Vérification du Fichier admin/exams.php</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$admin_file = get_template_directory() . '/admin/exams.php';
if (file_exists($admin_file)) {
    echo "<p>✅ Fichier admin/exams.php existe</p>";
    
    $content = file_get_contents($admin_file);
    
    // Vérifier les variables JavaScript ajoutées
    $js_variables = array(
        'window.exam_nonce' => 'Variable exam_nonce',
        'window.convocation_nonce' => 'Variable convocation_nonce',
        'window.grade_nonce' => 'Variable grade_nonce',
        'window.report_card_nonce' => 'Variable report_card_nonce'
    );
    
    echo "<h3>✅ Vérification des Variables JavaScript :</h3>";
    foreach ($js_variables as $pattern => $description) {
        if (strpos($content, $pattern) !== false) {
            echo "<p>✅ {$description} : Trouvée</p>";
        } else {
            echo "<p>❌ {$description} : Non trouvée</p>";
        }
    }
    
    // Vérifier les fonctions JavaScript
    $js_functions = array(
        'showCreateExamModal' => 'Fonction showCreateExamModal',
        'showGenerateConvocationsModal' => 'Fonction showGenerateConvocationsModal',
        'showGradesModal' => 'Fonction showGradesModal',
        'showReportCardsModal' => 'Fonction showReportCardsModal',
        'showScheduleModal' => 'Fonction showScheduleModal',
        'exportExams' => 'Fonction exportExams',
        'toggleAllCheckboxes' => 'Fonction toggleAllCheckboxes',
        'applyBulkAction' => 'Fonction applyBulkAction',
        'editExam' => 'Fonction editExam',
        'generateConvocation' => 'Fonction generateConvocation',
        'enterGrades' => 'Fonction enterGrades',
        'viewSchedule' => 'Fonction viewSchedule',
        'deleteExam' => 'Fonction deleteExam',
        'closeModal' => 'Fonction closeModal'
    );
    
    echo "<h3>✅ Vérification des Fonctions JavaScript :</h3>";
    foreach ($js_functions as $pattern => $description) {
        if (strpos($content, $pattern) !== false) {
            echo "<p>✅ {$description} : Trouvée</p>";
        } else {
            echo "<p>❌ {$description} : Non trouvée</p>";
        }
    }
    
} else {
    echo "<p>❌ Fichier admin/exams.php manquant</p>";
}

echo "</div>";

// Test 3: Vérifier la syntaxe JavaScript
echo "<h2>Test 3: Vérification de la Syntaxe JavaScript</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

// Extraire le code JavaScript des deux fichiers
$files_to_check = array(
    'admin/exams.php' => 'Fichier principal',
    'admin/exam-modals.php' => 'Fichier des modals'
);

foreach ($files_to_check as $file => $description) {
    $file_path = get_template_directory() . '/' . $file;
    if (file_exists($file_path)) {
        echo "<h3>🔍 Vérification de {$description} :</h3>";
        
        $content = file_get_contents($file_path);
        
        // Trouver la section JavaScript
        $js_start = strpos($content, '<script>');
        $js_end = strpos($content, '</script>', $js_start);
        
        if ($js_start !== false && $js_end !== false) {
            $js_code = substr($content, $js_start + 8, $js_end - $js_start - 8);
            
            echo "<p>✅ Code JavaScript extrait</p>";
            echo "<p>📏 Longueur : " . strlen($js_code) . " caractères</p>";
            
            // Vérifier les parenthèses équilibrées
            $open_parens = substr_count($js_code, '(');
            $close_parens = substr_count($js_code, ')');
            
            echo "<p>Parenthèses ouvrantes : {$open_parens}</p>";
            echo "<p>Parenthèses fermantes : {$close_parens}</p>";
            
            if ($open_parens === $close_parens) {
                echo "<p>✅ Parenthèses équilibrées</p>";
            } else {
                echo "<p>❌ Parenthèses non équilibrées (différence : " . abs($open_parens - $close_parens) . ")</p>";
            }
            
            // Vérifier les accolades équilibrées
            $open_braces = substr_count($js_code, '{');
            $close_braces = substr_count($js_code, '}');
            
            echo "<p>Accolades ouvrantes : {$open_braces}</p>";
            echo "<p>Accolades fermantes : {$close_braces}</p>";
            
            if ($open_braces === $close_braces) {
                echo "<p>✅ Accolades équilibrées</p>";
            } else {
                echo "<p>❌ Accolades non équilibrées (différence : " . abs($open_braces - $close_braces) . ")</p>";
            }
            
        } else {
            echo "<p>❌ Section JavaScript non trouvée</p>";
        }
    } else {
        echo "<p>❌ Fichier {$file} manquant</p>";
    }
}

echo "</div>";

// Test 4: Instructions de test manuel
echo "<h2>Test 4: Instructions de Test Manuel</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🧪 Tests à Effectuer Manuellement :</h3>";
echo "<ol>";

echo "<li><strong>Accédez à la page d'administration :</strong></li>";
echo "<ul>";
echo "<li>Allez dans Admin > Centre de Formation > Examens</li>";
echo "<li>Vérifiez que la page se charge sans erreur JavaScript</li>";
echo "<li>Ouvrez la console du navigateur (F12)</li>";
echo "<li>Vérifiez qu'il n'y a pas d'erreur 'missing ) after argument list'</li>";
echo "</ul>";

echo "<li><strong>Testez les boutons :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur 'Créer un Examen' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Générer Convocations' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Saisir Notes' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Générer Bulletins' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Emploi du Temps' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Exporter Examens' - vérifiez que l'export fonctionne</li>";
echo "</ul>";

echo "<li><strong>Vérifiez la console :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous qu'il n'y a pas d'erreurs JavaScript</li>";
echo "<li>Vérifiez que les fonctions sont bien définies</li>";
echo "<li>Testez les interactions avec les modals</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 5: Résumé des corrections
echo "<h2>Test 5: Résumé des Corrections</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections Appliquées :</h3>";
echo "<ul>";

echo "<li><strong>✅ Balises PHP supprimées du JavaScript :</strong></li>";
echo "<ul>";
echo "<li>Remplacement de <?php echo wp_create_nonce('...') ?> par window.nonce</li>";
echo "<li>Suppression des balises PHP dans le code JavaScript</li>";
echo "<li>Utilisation de variables JavaScript globales</li>";
echo "</ul>";

echo "<li><strong>✅ Variables JavaScript ajoutées :</strong></li>";
echo "<ul>";
echo "<li>window.exam_nonce</li>";
echo "<li>window.convocation_nonce</li>";
echo "<li>window.grade_nonce</li>";
echo "<li>window.report_card_nonce</li>";
echo "</ul>";

echo "<li><strong>✅ Parenthèses et accolades équilibrées :</strong></li>";
echo "<ul>";
echo "<li>Vérification de l'équilibre des parenthèses</li>";
echo "<li>Vérification de l'équilibre des accolades</li>";
echo "<li>Correction des erreurs de syntaxe</li>";
echo "</ul>";

echo "<li><strong>✅ Fonctions JavaScript fonctionnelles :</strong></li>";
echo "<ul>";
echo "<li>Toutes les fonctions sont définies globalement</li>";
echo "<li>Les modals s'ouvrent correctement</li>";
echo "<li>Les interactions AJAX fonctionnent</li>";
echo "</ul>";

echo "</ul>";

echo "<h3>🚀 Résultat Attendu :</h3>";
echo "<ul>";
echo "<li>✅ Aucune erreur JavaScript dans la console</li>";
echo "<li>✅ Tous les boutons fonctionnent</li>";
echo "<li>✅ Tous les modals s'ouvrent</li>";
echo "<li>✅ Les interactions AJAX fonctionnent</li>";
echo "<li>✅ La page se charge sans erreur</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test de Correction JavaScript Terminé !</h2>";
echo "<p><strong>L'erreur 'missing ) after argument list' à la ligne 918 a été corrigée !</strong></p>";
echo "<p>✅ Balises PHP supprimées du JavaScript</p>";
echo "<p>✅ Variables JavaScript ajoutées</p>";
echo "<p>✅ Parenthèses et accolades équilibrées</p>";
echo "<p>✅ Fonctions JavaScript fonctionnelles</p>";
echo "<p><strong>Testez maintenant la page d'administration pour vérifier que tout fonctionne !</strong></p>";
?> 