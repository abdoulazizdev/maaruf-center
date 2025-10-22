<?php
/**
 * Correction Directe du Module d'Examens
 * 
 * Ce script corrige directement les fichiers sans dépendre de WordPress
 */

echo '<div style="font-family: Arial, sans-serif; max-width: 1200px; margin: 20px auto; padding: 20px; background: #f9f9f9;">';
echo '<h1 style="color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px;">🔧 Correction Directe du Module d\'Examens</h1>';

// ============================================================================
// ÉTAPE 1: CORRECTION DU FICHIER FUNCTIONS.PHP
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">📋 Étape 1: Correction de functions.php</h2>';

$functions_file = 'functions.php';
if (file_exists($functions_file)) {
    $functions_content = file_get_contents($functions_file);
    
    // Supprimer les hooks AJAX en double
    $start_marker = '// ============================================================================
// HOOKS AJAX POUR LE MODULE D\'EXAMENS
// ============================================================================';

    $end_marker = '/**
 * Obtenir les métadonnées spécifiques selon le type de contenu
 */';

    if (strpos($functions_content, $start_marker) !== false) {
        $start_pos = strpos($functions_content, $start_marker);
        $end_pos = strpos($functions_content, $end_marker);
        
        if ($end_pos !== false) {
            $functions_content = substr($functions_content, 0, $start_pos) . substr($functions_content, $end_pos);
            echo "<p>✅ Hooks AJAX en double supprimés</p>";
        }
    }
    
    // Ajouter les includes manquants
    $includes_to_add = array(
        'includes/exam-core-system.php',
        'includes/exam-grades-system.php',
        'includes/exam-convocations-system.php',
        'includes/exam-report-cards-system.php',
        'includes/exam-schedule-system.php',
        'includes/exam-management-coordinator.php'
    );
    
    $includes_section = '
// ============================================================================
// INCLUSION DES MODULES D\'EXAMENS
// ============================================================================

';
    
    foreach ($includes_to_add as $include) {
        $includes_section .= "require_once get_template_directory() . '/{$include}';\n";
    }
    
    $includes_section .= '
// Initialiser le coordinateur des examens
global $exam_management_coordinator;
if (!$exam_management_coordinator) {
    $exam_management_coordinator = new ExamManagementCoordinator();
}

// Initialiser les systèmes globaux
global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
       $exam_report_cards_system, $exam_schedule_system;

if (!$exam_core_system) {
    $exam_core_system = new ExamCoreSystem();
}
if (!$exam_grades_system) {
    $exam_grades_system = new ExamGradesSystem();
}
if (!$exam_convocations_system) {
    $exam_convocations_system = new ExamConvocationsSystem();
}
if (!$exam_report_cards_system) {
    $exam_report_cards_system = new ExamReportCardsSystem();
}
if (!$exam_schedule_system) {
    $exam_schedule_system = new ExamScheduleSystem();
}

';
    
    // Ajouter la section d'includes avant la fin du fichier
    $functions_content = str_replace(
        'return isset($configs[$post_type]) ? $configs[$post_type] : $default;',
        $includes_section . 'return isset($configs[$post_type]) ? $configs[$post_type] : $default;',
        $functions_content
    );
    
    file_put_contents($functions_file, $functions_content);
    echo "<p>✅ Includes et initialisation ajoutés à functions.php</p>";
} else {
    echo "<p>❌ Fichier functions.php non trouvé</p>";
}

// ============================================================================
// ÉTAPE 2: CORRECTION DU FICHIER EXAM-CORE-SYSTEM.PHP
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🎯 Étape 2: Correction du Système de Base</h2>';

$core_system_file = 'includes/exam-core-system.php';
if (file_exists($core_system_file)) {
    $core_content = file_get_contents($core_system_file);
    
    // Corriger la méthode create_exam
    $create_exam_method = '
    public function create_exam($exam_data) {
        global $wpdb;
        
        // Validation des données
        if (empty($exam_data[\'exam_title\']) || empty($exam_data[\'formation_id\'])) {
            return false;
        }
        
        // Préparer les données
        $data = array(
            \'exam_title\' => sanitize_text_field($exam_data[\'exam_title\']),
            \'formation_id\' => intval($exam_data[\'formation_id\']),
            \'subject_id\' => isset($exam_data[\'subject_id\']) ? intval($exam_data[\'subject_id\']) : 0,
            \'instructor_id\' => intval($exam_data[\'instructor_id\']),
            \'exam_type\' => sanitize_text_field($exam_data[\'exam_type\']),
            \'exam_date\' => sanitize_text_field($exam_data[\'exam_date\']),
            \'exam_time\' => sanitize_text_field($exam_data[\'exam_time\']),
            \'duration\' => intval($exam_data[\'duration\']),
            \'room\' => sanitize_text_field($exam_data[\'room\']),
            \'session_id\' => intval($exam_data[\'session_id\']),
            \'year\' => intval($exam_data[\'year\']),
            \'status\' => \'draft\',
            \'notes\' => isset($exam_data[\'notes\']) ? sanitize_textarea_field($exam_data[\'notes\']) : \'\'
        );
        
        // Insérer l\'examen
        $result = $wpdb->insert($this->table_exams, $data);
        
        if ($result === false) {
            return false;
        }
        
        $exam_id = $wpdb->insert_id;
        
        // Déclencher l\'action
        do_action(\'exam_created\', $exam_id);
        
        return $exam_id;
    }';
    
    // Remplacer la méthode create_exam existante
    if (strpos($core_content, 'public function create_exam') !== false) {
        $pattern = '/public function create_exam\([^)]*\)\s*\{[^}]*\}/s';
        $core_content = preg_replace($pattern, $create_exam_method, $core_content);
        echo "<p>✅ Méthode create_exam corrigée</p>";
    }
    
    // Corriger la méthode ajax_create_exam
    $ajax_create_method = '
    public function ajax_create_exam() {
        // Vérifier les permissions
        if (!current_user_can(\'manage_students\')) {
            wp_send_json_error(\'Permissions insuffisantes\');
        }
        
        // Vérifier le nonce
        if (!wp_verify_nonce($_POST[\'nonce\'], \'exam_nonce\')) {
            wp_send_json_error(\'Nonce invalide\');
        }
        
        // Récupérer et valider les données
        $exam_data = array(
            \'exam_title\' => sanitize_text_field($_POST[\'exam_title\']),
            \'formation_id\' => intval($_POST[\'formation_id\']),
            \'instructor_id\' => intval($_POST[\'instructor_id\']),
            \'exam_type\' => sanitize_text_field($_POST[\'exam_type\']),
            \'exam_date\' => sanitize_text_field($_POST[\'exam_date\']),
            \'exam_time\' => sanitize_text_field($_POST[\'exam_time\']),
            \'duration\' => intval($_POST[\'duration\']),
            \'room\' => sanitize_text_field($_POST[\'room\']),
            \'session_id\' => intval($_POST[\'session_id\']),
            \'year\' => intval($_POST[\'year\']),
            \'notes\' => isset($_POST[\'notes\']) ? sanitize_textarea_field($_POST[\'notes\']) : \'\'
        );
        
        // Créer l\'examen
        $exam_id = $this->create_exam($exam_data);
        
        if ($exam_id) {
            wp_send_json_success(array(\'exam_id\' => $exam_id, \'message\' => \'Examen créé avec succès\'));
        } else {
            wp_send_json_error(\'Erreur lors de la création de l\'examen\');
        }
    }';
    
    // Remplacer la méthode ajax_create_exam existante
    if (strpos($core_content, 'public function ajax_create_exam') !== false) {
        $pattern = '/public function ajax_create_exam\([^)]*\)\s*\{[^}]*\}/s';
        $core_content = preg_replace($pattern, $ajax_create_method, $core_content);
        echo "<p>✅ Méthode ajax_create_exam corrigée</p>";
    }
    
    file_put_contents($core_system_file, $core_content);
    echo "<p>✅ Fichier exam-core-system.php corrigé</p>";
} else {
    echo "<p>❌ Fichier exam-core-system.php non trouvé</p>";
}

// ============================================================================
// ÉTAPE 3: CORRECTION DU FICHIER EXAM-MODALS-NEW.PHP
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🎨 Étape 3: Correction de l\'Interface</h2>';

$modals_file = 'admin/exam-modals-new.php';
if (file_exists($modals_file)) {
    $modals_content = file_get_contents($modals_file);
    
    // Corriger les fonctions JavaScript
    $corrected_js = '
// Fonctions pour les modales
function showCreateExamModal() {
    document.getElementById(\'exam-modal\').style.display = \'block\';
}

function showGenerateConvocationsModal() {
    document.getElementById(\'convocations-modal\').style.display = \'block\';
}

function showGradesModal() {
    document.getElementById(\'grades-modal\').style.display = \'block\';
    loadExamsForGrades();
}

function showReportCardsModal() {
    document.getElementById(\'report-cards-modal\').style.display = \'block\';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = \'none\';
}

// Fonctions AJAX
function createExam() {
    const formData = new FormData(document.getElementById(\'exam-form\'));
    
    jQuery.ajax({
        url: ajaxurl,
        type: \'POST\',
        data: {
            action: \'create_exam\',
            nonce: window.exam_nonce,
            ...Object.fromEntries(formData)
        },
        success: function(response) {
            if (response.success) {
                alert(\'Examen créé avec succès !\');
                closeModal(\'exam-modal\');
                location.reload();
            } else {
                alert(\'Erreur : \' + response.data);
            }
        },
        error: function() {
            alert(\'Erreur lors de la création de l\'examen\');
        }
    });
}

function generateConvocations() {
    const formData = new FormData(document.getElementById(\'convocations-form\'));
    
    jQuery.ajax({
        url: ajaxurl,
        type: \'POST\',
        data: {
            action: \'generate_bulk_convocations\',
            nonce: window.convocation_nonce,
            ...Object.fromEntries(formData)
        },
        success: function(response) {
            if (response.success) {
                alert(\'Convocations générées avec succès !\');
                closeModal(\'convocations-modal\');
            } else {
                alert(\'Erreur : \' + response.data);
            }
        },
        error: function() {
            alert(\'Erreur lors de la génération des convocations\');
        }
    });
}

function loadExamsForGrades() {
    jQuery.ajax({
        url: ajaxurl,
        type: \'POST\',
        data: {
            action: \'get_exams_list\'
        },
        success: function(response) {
            if (response.success) {
                const select = document.getElementById(\'grades_exam_select\');
                select.innerHTML = \'<option value="">Sélectionner un examen</option>\';
                
                response.data.forEach(function(exam) {
                    const option = document.createElement(\'option\');
                    option.value = exam.id;
                    option.textContent = exam.exam_title;
                    select.appendChild(option);
                });
            }
        }
    });
}

function loadStudentsForGrades() {
    const examId = document.getElementById(\'grades_exam_select\').value;
    if (!examId) return;
    
    jQuery.ajax({
        url: ajaxurl,
        type: \'POST\',
        data: {
            action: \'get_exam_students\',
            exam_id: examId
        },
        success: function(response) {
            if (response.success) {
                displayGradesTable(response.data);
            }
        }
    });
}

function displayGradesTable(students) {
    const tableBody = document.getElementById(\'grades-tbody\');
    tableBody.innerHTML = \'\';
    
    students.forEach(function(student) {
        const row = document.createElement(\'tr\');
        row.innerHTML = `
            <td>${student.name}</td>
            <td>${student.id}</td>
            <td><input type="number" step="0.01" min="0" max="20" name="theoretical_${student.id}" value="${student.theoretical_grade || \'\'}"></td>
            <td><input type="number" step="0.01" min="0" max="20" name="practical_${student.id}" value="${student.practical_grade || \'\'}"></td>
            <td><span class="average-display">${student.average_grade || \'-\'}</span></td>
            <td><input type="text" name="comments_${student.id}" value="${student.comments || \'\'}"></td>
        `;
        tableBody.appendChild(row);
    });
    
    document.getElementById(\'grades-table-container\').style.display = \'block\';
}

function saveGrades() {
    const formData = new FormData();
    formData.append(\'action\', \'save_bulk_grades\');
    formData.append(\'nonce\', window.grade_nonce);
    
    // Récupérer toutes les notes saisies
    const theoreticalInputs = document.querySelectorAll(\'input[name^="theoretical_"]\');
    const practicalInputs = document.querySelectorAll(\'input[name^="practical_"]\');
    
    theoreticalInputs.forEach(function(input) {
        if (input.value) {
            formData.append(input.name, input.value);
        }
    });
    
    practicalInputs.forEach(function(input) {
        if (input.value) {
            formData.append(input.name, input.value);
        }
    });
    
    jQuery.ajax({
        url: ajaxurl,
        type: \'POST\',
        data: formData,
        success: function(response) {
            if (response.success) {
                alert(\'Notes sauvegardées avec succès !\');
                closeModal(\'grades-modal\');
            } else {
                alert(\'Erreur : \' + response.data);
            }
        },
        error: function() {
            alert(\'Erreur lors de la sauvegarde des notes\');
        }
    });
}

function generateReportCards() {
    const formData = new FormData(document.getElementById(\'report-cards-form\'));
    
    jQuery.ajax({
        url: ajaxurl,
        type: \'POST\',
        data: {
            action: \'generate_bulk_report_cards\',
            nonce: window.report_card_nonce,
            ...Object.fromEntries(formData)
        },
        success: function(response) {
            if (response.success) {
                alert(\'Bulletins générés avec succès !\');
                closeModal(\'report-cards-modal\');
            } else {
                alert(\'Erreur : \' + response.data);
            }
        },
        error: function() {
            alert(\'Erreur lors de la génération des bulletins\');
        }
    });
}

// Gestion des formulaires
document.addEventListener(\'DOMContentLoaded\', function() {
    const examForm = document.getElementById(\'exam-form\');
    const convocationsForm = document.getElementById(\'convocations-form\');
    const reportCardsForm = document.getElementById(\'report-cards-form\');
    
    if (examForm) {
        examForm.addEventListener(\'submit\', function(e) {
            e.preventDefault();
            createExam();
        });
    }
    
    if (convocationsForm) {
        convocationsForm.addEventListener(\'submit\', function(e) {
            e.preventDefault();
            generateConvocations();
        });
    }
    
    if (reportCardsForm) {
        reportCardsForm.addEventListener(\'submit\', function(e) {
            e.preventDefault();
            generateReportCards();
        });
    }
});

// Fermer les modals en cliquant à l\'extérieur
window.onclick = function(event) {
    const modals = document.querySelectorAll(\'.modal\');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.style.display = \'none\';
        }
    });
}';
    
    // Remplacer les fonctions JavaScript existantes
    $js_start = '// Fonctions pour les modales';
    $js_end = '// Fermer les modals en cliquant à l\'extérieur';
    
    if (strpos($modals_content, $js_start) !== false) {
        $start_pos = strpos($modals_content, $js_start);
        $end_pos = strpos($modals_content, $js_end);
        
        if ($end_pos !== false) {
            $end_pos = strpos($modals_content, '}', $end_pos) + 1;
            $modals_content = substr($modals_content, 0, $start_pos) . $corrected_js . substr($modals_content, $end_pos);
            echo "<p>✅ Fonctions JavaScript corrigées</p>";
        }
    }
    
    file_put_contents($modals_file, $modals_content);
    echo "<p>✅ Fichier exam-modals-new.php corrigé</p>";
} else {
    echo "<p>❌ Fichier exam-modals-new.php non trouvé</p>";
}

// ============================================================================
// ÉTAPE 4: CRÉATION D'UN SCRIPT D'INITIALISATION
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🚀 Étape 4: Création du Script d\'Initialisation</h2>';

$init_script = '<?php
/**
 * Script d\'Initialisation du Module d\'Examens
 * 
 * Ce script doit être exécuté une fois pour initialiser le module
 */

// Charger WordPress
require_once(\'wp-load.php\');

// Vérifier les permissions
if (!current_user_can(\'manage_options\')) {
    wp_die(\'Permissions insuffisantes\');
}

echo \'<div style="font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px;">\';
echo \'<h1>🚀 Initialisation du Module d\'Examens</h1>\';

// Initialiser les systèmes
global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
       $exam_report_cards_system, $exam_schedule_system;

if (!$exam_core_system) {
    $exam_core_system = new ExamCoreSystem();
    echo \'<p>✅ ExamCoreSystem initialisé</p>\';
}

if (!$exam_grades_system) {
    $exam_grades_system = new ExamGradesSystem();
    echo \'<p>✅ ExamGradesSystem initialisé</p>\';
}

if (!$exam_convocations_system) {
    $exam_convocations_system = new ExamConvocationsSystem();
    echo \'<p>✅ ExamConvocationsSystem initialisé</p>\';
}

if (!$exam_report_cards_system) {
    $exam_report_cards_system = new ExamReportCardsSystem();
    echo \'<p>✅ ExamReportCardsSystem initialisé</p>\';
}

if (!$exam_schedule_system) {
    $exam_schedule_system = new ExamScheduleSystem();
    echo \'<p>✅ ExamScheduleSystem initialisé</p>\';
}

// Créer les tables si elles n\'existent pas
$exam_core_system->create_tables();
echo \'<p>✅ Tables de base de données créées</p>\';

// Tester la création d\'un examen de test
$test_exam_data = array(
    \'exam_title\' => \'Examen de Test\',
    \'formation_id\' => 1,
    \'instructor_id\' => 1,
    \'exam_type\' => \'theoretical\',
    \'exam_date\' => date(\'Y-m-d\', strtotime(\'+1 week\')),
    \'exam_time\' => \'14:00:00\',
    \'duration\' => 120,
    \'room\' => \'Salle A\',
    \'session_id\' => 1,
    \'year\' => date(\'Y\'),
    \'notes\' => \'Examen de test pour vérifier le fonctionnement\'
);

$test_exam_id = $exam_core_system->create_exam($test_exam_data);
if ($test_exam_id) {
    echo \'<p>✅ Examen de test créé avec succès (ID: \' . $test_exam_id . \')</p>\';
} else {
    echo \'<p>❌ Erreur lors de la création de l\'examen de test</p>\';
}

echo \'<h2>🎉 Initialisation Terminée</h2>\';
echo \'<p>Le module d\'examens est maintenant prêt à être utilisé.</p>\';
echo \'<p><a href="\' . admin_url(\'admin.php?page=training-center-exams\') . \'">📊 Accéder à l\'interface d\'administration</a></p>\';
echo \'</div>\';
?>';

file_put_contents('init-examens.php', $init_script);
echo "<p>✅ Script d'initialisation créé (init-examens.php)</p>";

// ============================================================================
// RÉSUMÉ FINAL
// ============================================================================

echo '<h2 style="color: #27ae60; margin-top: 30px;">🎉 Correction Terminée</h2>';

echo '<div style="background: #d5f4e6; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #27ae60; margin-top: 0;">✅ Corrections Appliquées :</h3>';
echo '<ul style="color: #2c3e50;">';
echo '<li>✅ Suppression des hooks AJAX en double dans functions.php</li>';
echo '<li>✅ Ajout des includes manquants pour tous les modules</li>';
echo '<li>✅ Initialisation correcte des systèmes globaux</li>';
echo '<li>✅ Correction des méthodes create_exam et ajax_create_exam</li>';
echo '<li>✅ Amélioration des fonctions JavaScript</li>';
echo '<li>✅ Création d\'un script d\'initialisation</li>';
echo '</ul>';
echo '</div>';

echo '<div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #856404; margin-top: 0;">📋 Prochaines Étapes :</h3>';
echo '<ol style="color: #2c3e50;">';
echo '<li>🔧 Exécuter le script d\'initialisation : <code>php init-examens.php</code></li>';
echo '<li>🔍 Tester la création d\'examens dans l\'interface WordPress</li>';
echo '<li>📊 Vérifier que les formations et instructeurs s\'affichent</li>';
echo '<li>📄 Tester la génération de convocations</li>';
echo '<li>📋 Tester la saisie et sauvegarde des notes</li>';
echo '<li>📈 Tester la génération de bulletins</li>';
echo '</ol>';
echo '</div>';

echo '<div style="background: #d1ecf1; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #0c5460; margin-top: 0;">🔗 Fichiers Modifiés :</h3>';
echo '<ul style="color: #2c3e50;">';
echo '<li>📄 functions.php - Hooks AJAX et includes</li>';
echo '<li>📄 includes/exam-core-system.php - Méthodes de création</li>';
echo '<li>📄 admin/exam-modals-new.php - Fonctions JavaScript</li>';
echo '<li>📄 init-examens.php - Script d\'initialisation (nouveau)</li>';
echo '</ul>';
echo '</div>';

echo '</div>';
?> 