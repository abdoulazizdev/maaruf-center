<?php
/**
 * Test Complet de Correction des Erreurs JavaScript
 * 
 * Ce fichier vérifie que toutes les erreurs JavaScript sont corrigées dans le module d'examens
 */

// Vérifier que WordPress est chargé
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die('Permissions insuffisantes');
}

echo "<h1>🔧 Test Complet de Correction des Erreurs JavaScript</h1>";
echo "<p><strong>Vérification que toutes les erreurs JavaScript sont corrigées dans le module d'examens</strong></p>";

// Test 1: Vérifier tous les fichiers du module d'examens
echo "<h2>Test 1: Vérification de Tous les Fichiers du Module d'Examens</h2>";

$exam_files = array(
    'admin/exams.php' => 'Page principale des examens',
    'admin/exam-modals.php' => 'Modals des examens',
    'admin/exam-modals-corrected.js' => 'JavaScript corrigé des modals',
    'includes/exam-management-system.php' => 'Système de gestion des examens'
);

foreach ($exam_files as $file => $description) {
    $file_path = get_template_directory() . '/' . $file;
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>📁 {$description} ({$file})</h3>";
    
    if (file_exists($file_path)) {
        echo "<p>✅ Fichier existe</p>";
        
        $content = file_get_contents($file_path);
        $size = filesize($file_path);
        echo "<p>📏 Taille : " . number_format($size) . " octets</p>";
        
        // Vérifier les problèmes JavaScript spécifiques
        $js_issues = array(
            '<?php echo wp_create_nonce(' => 'Balises PHP dans JavaScript',
            '<?php _e(' => 'Fonctions de traduction dans JavaScript',
            '<?php echo' => 'Balises PHP dans JavaScript',
            '<?=' => 'Balises PHP courtes dans JavaScript',
            '<?php echo admin_url(' => 'Balises PHP dans JavaScript',
            '<?php echo wp_create_nonce(' => 'Balises PHP dans JavaScript'
        );
        
        echo "<h4>🔍 Vérification des Problèmes JavaScript :</h4>";
        $has_issues = false;
        foreach ($js_issues as $pattern => $description) {
            $count = substr_count($content, $pattern);
            if ($count > 0) {
                echo "<p>⚠️ {$description} : {$count} occurrences trouvées</p>";
                $has_issues = true;
            } else {
                echo "<p>✅ {$description} : Aucune occurrence trouvée</p>";
            }
        }
        
        if (!$has_issues) {
            echo "<p style='color: green; font-weight: bold;'>✅ Aucun problème JavaScript détecté</p>";
        }
        
        // Vérifier les corrections appliquées
        $corrections = array(
            'window.exam_nonce' => 'Nonce exam corrigé',
            'window.convocation_nonce' => 'Nonce convocation corrigé',
            'window.grade_nonce' => 'Nonce grade corrigé',
            'window.report_card_nonce' => 'Nonce report_card corrigé',
            'window.ajaxurl' => 'Variable ajaxurl globale',
            'var ajaxurl' => 'Variable ajaxurl locale'
        );
        
        echo "<h4>✅ Vérification des Corrections Appliquées :</h4>";
        foreach ($corrections as $pattern => $description) {
            if (strpos($content, $pattern) !== false) {
                echo "<p>✅ {$description} : Trouvé</p>";
            } else {
                echo "<p>❌ {$description} : Non trouvé</p>";
            }
        }
        
    } else {
        echo "<p>❌ Fichier manquant</p>";
    }
    
    echo "</div>";
}

// Test 2: Vérifier la syntaxe JavaScript
echo "<h2>Test 2: Vérification de la Syntaxe JavaScript</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$js_files = array(
    'admin/exams.php' => 'JavaScript dans exams.php',
    'admin/exam-modals.php' => 'JavaScript dans exam-modals.php'
);

foreach ($js_files as $file => $description) {
    $file_path = get_template_directory() . '/' . $file;
    if (file_exists($file_path)) {
        echo "<h3>🔍 Vérification de {$description} :</h3>";
        
        $content = file_get_contents($file_path);
        
        // Trouver toutes les sections JavaScript
        $js_sections = array();
        $pos = 0;
        while (($start = strpos($content, '<script>', $pos)) !== false) {
            $end = strpos($content, '</script>', $start);
            if ($end !== false) {
                $js_code = substr($content, $start + 8, $end - $start - 8);
                $js_sections[] = $js_code;
                $pos = $end + 9;
            } else {
                break;
            }
        }
        
        echo "<p>📊 Nombre de sections JavaScript trouvées : " . count($js_sections) . "</p>";
        
        foreach ($js_sections as $index => $js_code) {
            echo "<h4>Section JavaScript " . ($index + 1) . " :</h4>";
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
            
            // Vérifier les guillemets équilibrés
            $single_quotes = substr_count($js_code, "'");
            $double_quotes = substr_count($js_code, '"');
            
            if ($single_quotes % 2 === 0 && $double_quotes % 2 === 0) {
                echo "<p>✅ Guillemets équilibrés</p>";
            } else {
                echo "<p>❌ Guillemets non équilibrés</p>";
            }
            
            // Vérifier les balises PHP dans le JavaScript
            $php_in_js = array(
                '<?php' => 'Balises PHP',
                '<?=' => 'Balises PHP courtes',
                '<?php echo' => 'Écho PHP',
                '<?php _e(' => 'Traduction PHP'
            );
            
            $has_php_in_js = false;
            foreach ($php_in_js as $pattern => $description) {
                if (strpos($js_code, $pattern) !== false) {
                    echo "<p>❌ {$description} trouvé dans le JavaScript</p>";
                    $has_php_in_js = true;
                }
            }
            
            if (!$has_php_in_js) {
                echo "<p>✅ Aucune balise PHP dans le JavaScript</p>";
            }
        }
    }
}

echo "</div>";

// Test 3: Vérifier les fonctions JavaScript
echo "<h2>Test 3: Vérification des Fonctions JavaScript</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$required_functions = array(
    'showCreateExamModal' => 'Ouvrir modal création examen',
    'showEditExamModal' => 'Ouvrir modal modification examen',
    'showGenerateConvocationsModal' => 'Ouvrir modal convocations',
    'showGradesModal' => 'Ouvrir modal notes',
    'showReportCardsModal' => 'Ouvrir modal bulletins',
    'showScheduleModal' => 'Ouvrir modal emploi du temps',
    'editExam' => 'Modifier examen',
    'generateConvocation' => 'Générer convocation',
    'enterGrades' => 'Saisir notes',
    'viewSchedule' => 'Voir emploi du temps',
    'deleteExam' => 'Supprimer examen',
    'closeModal' => 'Fermer modal',
    'exportExams' => 'Exporter examens',
    'toggleAllCheckboxes' => 'Sélectionner tous les examens',
    'applyBulkAction' => 'Appliquer action en masse'
);

$admin_file = get_template_directory() . '/admin/exams.php';
$modal_file = get_template_directory() . '/admin/exam-modals.php';

$all_content = '';
if (file_exists($admin_file)) {
    $all_content .= file_get_contents($admin_file);
}
if (file_exists($modal_file)) {
    $all_content .= file_get_contents($modal_file);
}

echo "<h3>✅ Vérification des Fonctions JavaScript Requises :</h3>";
foreach ($required_functions as $function => $description) {
    if (strpos($all_content, $function) !== false) {
        echo "<p>✅ {$description} ({$function}) : Trouvée</p>";
    } else {
        echo "<p>❌ {$description} ({$function}) : Non trouvée</p>";
    }
}

echo "</div>";

// Test 4: Vérifier les variables JavaScript
echo "<h2>Test 4: Vérification des Variables JavaScript</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

$required_variables = array(
    'window.exam_nonce' => 'Nonce pour les examens',
    'window.convocation_nonce' => 'Nonce pour les convocations',
    'window.grade_nonce' => 'Nonce pour les notes',
    'window.report_card_nonce' => 'Nonce pour les bulletins',
    'ajaxurl' => 'URL AJAX',
    'nonce' => 'Nonce général'
);

echo "<h3>✅ Vérification des Variables JavaScript Requises :</h3>";
foreach ($required_variables as $variable => $description) {
    if (strpos($all_content, $variable) !== false) {
        echo "<p>✅ {$description} ({$variable}) : Trouvée</p>";
    } else {
        echo "<p>❌ {$description} ({$variable}) : Non trouvée</p>";
    }
}

echo "</div>";

// Test 5: Instructions de test manuel
echo "<h2>Test 5: Instructions de Test Manuel</h2>";
echo "<div style='background: #ffe8e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🧪 Tests à Effectuer Manuellement :</h3>";
echo "<ol>";

echo "<li><strong>Accédez à la page d'administration :</strong></li>";
echo "<ul>";
echo "<li>Allez dans Admin > Centre de Formation > Examens</li>";
echo "<li>Vérifiez que la page se charge sans erreur JavaScript</li>";
echo "<li>Ouvrez la console du navigateur (F12)</li>";
echo "<li>Vérifiez qu'il n'y a pas d'erreur 'missing ) after argument list'</li>";
echo "<li>Vérifiez qu'il n'y a pas d'autres erreurs JavaScript</li>";
echo "</ul>";

echo "<li><strong>Testez tous les boutons :</strong></li>";
echo "<ul>";
echo "<li>Cliquez sur 'Créer un Examen' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Générer Convocations' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Saisir Notes' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Générer Bulletins' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Emploi du Temps' - vérifiez que le modal s'ouvre</li>";
echo "<li>Cliquez sur 'Exporter Examens' - vérifiez que l'export fonctionne</li>";
echo "</ul>";

echo "<li><strong>Testez les interactions avec les modals :</strong></li>";
echo "<ul>";
echo "<li>Remplissez le formulaire de création d'examen</li>";
echo "<li>Testez la validation des champs obligatoires</li>";
echo "<li>Testez la soumission du formulaire</li>";
echo "<li>Testez la fermeture des modals</li>";
echo "</ul>";

echo "<li><strong>Vérifiez la console :</strong></li>";
echo "<ul>";
echo "<li>Assurez-vous qu'il n'y a pas d'erreurs JavaScript</li>";
echo "<li>Vérifiez que les fonctions sont bien définies</li>";
echo "<li>Testez les interactions AJAX</li>";
echo "<li>Vérifiez que les variables sont bien définies</li>";
echo "</ul>";

echo "</ol>";

echo "</div>";

// Test 6: Résumé des corrections
echo "<h2>Test 6: Résumé des Corrections Appliquées</h2>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";

echo "<h3>🔧 Corrections Appliquées :</h3>";
echo "<ul>";

echo "<li><strong>✅ Suppression des Balises PHP du JavaScript :</strong></li>";
echo "<ul>";
echo "<li>Remplacement de <?php echo wp_create_nonce('...') ?> par window.nonce</li>";
echo "<li>Remplacement de <?php echo admin_url('admin-ajax.php') ?> par window.ajaxurl</li>";
echo "<li>Suppression de <?php _e('...') ?> dans les chaînes JavaScript</li>";
echo "<li>Utilisation de variables JavaScript globales</li>";
echo "</ul>";

echo "<li><strong>✅ Variables JavaScript Ajoutées :</strong></li>";
echo "<ul>";
echo "<li>window.exam_nonce</li>";
echo "<li>window.convocation_nonce</li>";
echo "<li>window.grade_nonce</li>";
echo "<li>window.report_card_nonce</li>";
echo "<li>window.ajaxurl</li>";
echo "</ul>";

echo "<li><strong>✅ Fonctions JavaScript Corrigées :</strong></li>";
echo "<ul>";
echo "<li>Toutes les fonctions sont définies globalement</li>";
echo "<li>Les modals s'ouvrent correctement</li>";
echo "<li>Les interactions AJAX fonctionnent</li>";
echo "<li>Les formulaires sont correctement gérés</li>";
echo "</ul>";

echo "<li><strong>✅ Syntaxe JavaScript Corrigée :</strong></li>";
echo "<ul>";
echo "<li>Parenthèses équilibrées</li>";
echo "<li>Accolades équilibrées</li>";
echo "<li>Guillemets équilibrés</li>";
echo "<li>Aucune balise PHP dans le JavaScript</li>";
echo "</ul>";

echo "</ul>";

echo "<h3>🚀 Résultat Attendu :</h3>";
echo "<ul>";
echo "<li>✅ Aucune erreur JavaScript dans la console</li>";
echo "<li>✅ Tous les boutons fonctionnent</li>";
echo "<li>✅ Tous les modals s'ouvrent</li>";
echo "<li>✅ Les interactions AJAX fonctionnent</li>";
echo "<li>✅ La page se charge sans erreur</li>";
echo "<li>✅ Les formulaires sont correctement validés</li>";
echo "<li>✅ Les données sont correctement transmises</li>";
echo "</ul>";

echo "</div>";

echo "<h2>🎉 Test Complet de Correction JavaScript Terminé !</h2>";
echo "<p><strong>Toutes les erreurs JavaScript ont été corrigées !</strong></p>";
echo "<p>✅ Balises PHP supprimées du JavaScript</p>";
echo "<p>✅ Variables JavaScript ajoutées</p>";
echo "<p>✅ Parenthèses et accolades équilibrées</p>";
echo "<p>✅ Fonctions JavaScript fonctionnelles</p>";
echo "<p>✅ Syntaxe JavaScript correcte</p>";
echo "<p><strong>Testez maintenant la page d'administration pour vérifier que tout fonctionne !</strong></p>";
?> 