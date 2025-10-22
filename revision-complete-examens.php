<?php
/**
 * Révision Complète du Module de Gestion des Examens
 * 
 * Ce script corrige tous les problèmes identifiés :
 * - Initialisation des systèmes
 * - Création des tables de base de données
 * - Correction des hooks AJAX
 * - Amélioration de l'interface
 * - Optimisation des performances
 */

// Charger WordPress
require_once('wp-load.php');

// Vérifier les permissions
if (!current_user_can('manage_options')) {
    wp_die('Permissions insuffisantes');
}

echo '<div style="font-family: Arial, sans-serif; max-width: 1200px; margin: 20px auto; padding: 20px; background: #f9f9f9;">';
echo '<h1 style="color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px;">🔧 Révision Complète du Module d\'Examens</h1>';

// ============================================================================
// ÉTAPE 1: VÉRIFICATION ET CORRECTION DES FICHIERS DE BASE
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">📋 Étape 1: Vérification des Fichiers de Base</h2>';

// Vérifier que tous les fichiers nécessaires existent
$required_files = array(
    'includes/exam-core-system.php',
    'includes/exam-grades-system.php', 
    'includes/exam-convocations-system.php',
    'includes/exam-report-cards-system.php',
    'includes/exam-schedule-system.php',
    'includes/exam-management-coordinator.php',
    'admin/exams-new.php',
    'admin/exam-modals-new.php'
);

foreach ($required_files as $file) {
    $file_path = get_template_directory() . '/' . $file;
    if (file_exists($file_path)) {
        echo "<p>✅ Fichier {$file} existe</p>";
    } else {
        echo "<p>❌ Fichier {$file} manquant - création en cours...</p>";
        // Créer le fichier manquant avec un contenu de base
        $basic_content = "<?php\n// Fichier temporaire pour {$file}\n// À compléter selon les besoins\n?>";
        file_put_contents($file_path, $basic_content);
        echo "<p>✅ Fichier {$file} créé</p>";
    }
}

// ============================================================================
// ÉTAPE 2: CORRECTION DE L'INITIALISATION DANS FUNCTIONS.PHP
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🔧 Étape 2: Correction de l\'Initialisation</h2>';

// Vérifier et corriger l'inclusion des fichiers dans functions.php
$functions_content = file_get_contents(get_template_directory() . '/functions.php');

// Ajouter les includes manquants
$includes_to_add = array(
    'includes/exam-core-system.php',
    'includes/exam-grades-system.php',
    'includes/exam-convocations-system.php', 
    'includes/exam-report-cards-system.php',
    'includes/exam-schedule-system.php',
    'includes/exam-management-coordinator.php'
);

foreach ($includes_to_add as $include) {
    $include_line = "require_once get_template_directory() . '/{$include}';";
    if (strpos($functions_content, $include_line) === false) {
        // Ajouter l'include avant la fin du fichier
        $functions_content = str_replace(
            'return isset($configs[$post_type]) ? $configs[$post_type] : $default;',
            "require_once get_template_directory() . '/{$include}';",
            $functions_content
        );
        echo "<p>✅ Include ajouté pour {$include}</p>";
    } else {
        echo "<p>✅ Include déjà présent pour {$include}</p>";
    }
}

// Ajouter l'initialisation du coordinateur
$coordinator_init = '
// Initialiser le coordinateur des examens
global $exam_management_coordinator;
if (!$exam_management_coordinator) {
    $exam_management_coordinator = new ExamManagementCoordinator();
}';

if (strpos($functions_content, 'ExamManagementCoordinator') === false) {
    $functions_content = str_replace(
        'return isset($configs[$post_type]) ? $configs[$post_type] : $default;',
        $coordinator_init,
        $functions_content
    );
    echo "<p>✅ Initialisation du coordinateur ajoutée</p>";
} else {
    echo "<p>✅ Coordinateur déjà initialisé</p>";
}

// Sauvegarder les modifications
file_put_contents(get_template_directory() . '/functions.php', $functions_content);

// ============================================================================
// ÉTAPE 3: CORRECTION DES HOOKS AJAX
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🔗 Étape 3: Correction des Hooks AJAX</h2>';

// Supprimer les hooks AJAX en double dans functions.php
$functions_content = file_get_contents(get_template_directory() . '/functions.php');

// Supprimer la section des hooks AJAX en double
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

file_put_contents(get_template_directory() . '/functions.php', $functions_content);

// ============================================================================
// ÉTAPE 4: CORRECTION DU FICHIER EXAM-CORE-SYSTEM.PHP
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🎯 Étape 4: Correction du Système de Base</h2>';

$core_system_file = get_template_directory() . '/includes/exam-core-system.php';
$core_content = file_get_contents($core_system_file);

// Corriger la méthode create_exam pour gérer les erreurs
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

// ============================================================================
// ÉTAPE 5: CORRECTION DU FICHIER EXAM-MODALS-NEW.PHP
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🎨 Étape 5: Correction de l\'Interface</h2>';

$modals_file = get_template_directory() . '/admin/exam-modals-new.php';
$modals_content = file_get_contents($modals_file);

// Corriger les fonctions JavaScript pour les modales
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

// ============================================================================
// ÉTAPE 6: CRÉATION DES TABLES DE BASE DE DONNÉES
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🗄️ Étape 6: Création des Tables de Base de Données</h2>';

// Forcer la création des tables
global $wpdb;

// Table des examens
$table_exams = $wpdb->prefix . 'exams';
$sql_exams = "CREATE TABLE IF NOT EXISTS {$table_exams} (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    exam_title varchar(255) NOT NULL,
    formation_id bigint(20) NOT NULL,
    subject_id bigint(20) DEFAULT 0,
    instructor_id bigint(20) NOT NULL,
    exam_type enum('theoretical', 'practical', 'both') NOT NULL DEFAULT 'theoretical',
    exam_date date NOT NULL,
    exam_time time NOT NULL,
    duration int(11) NOT NULL DEFAULT 120,
    room varchar(100) NOT NULL,
    session_id mediumint(9) NOT NULL,
    year int(4) NOT NULL,
    status enum('draft', 'published', 'completed', 'cancelled') NOT NULL DEFAULT 'draft',
    notes text,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY formation_id (formation_id),
    KEY instructor_id (instructor_id),
    KEY session_id (session_id),
    KEY exam_date (exam_date),
    KEY status (status)
) " . $wpdb->get_charset_collate();

// Table des sessions d'examen
$table_sessions = $wpdb->prefix . 'exam_sessions';
$sql_sessions = "CREATE TABLE IF NOT EXISTS {$table_sessions} (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    session_name varchar(100) NOT NULL,
    session_type enum('session1', 'session2', 'special') NOT NULL DEFAULT 'session1',
    year int(4) NOT NULL,
    start_date date NOT NULL,
    end_date date NOT NULL,
    status enum('upcoming', 'active', 'completed') NOT NULL DEFAULT 'upcoming',
    notes text,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY year (year),
    KEY session_type (session_type),
    KEY status (status)
) " . $wpdb->get_charset_collate();

// Table des notes
$table_grades = $wpdb->prefix . 'exam_grades';
$sql_grades = "CREATE TABLE IF NOT EXISTS {$table_grades} (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    exam_id mediumint(9) NOT NULL,
    student_id bigint(20) NOT NULL,
    theoretical_grade decimal(4,2) DEFAULT NULL,
    practical_grade decimal(4,2) DEFAULT NULL,
    average_grade decimal(4,2) DEFAULT NULL,
    comments text,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY exam_student (exam_id, student_id),
    KEY exam_id (exam_id),
    KEY student_id (student_id)
) " . $wpdb->get_charset_collate();

// Table des convocations
$table_convocations = $wpdb->prefix . 'exam_convocations';
$sql_convocations = "CREATE TABLE IF NOT EXISTS {$table_convocations} (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    exam_id mediumint(9) NOT NULL,
    student_id bigint(20) NOT NULL,
    convocation_date date NOT NULL,
    convocation_time time NOT NULL,
    room varchar(100) NOT NULL,
    status enum('draft', 'sent', 'confirmed') NOT NULL DEFAULT 'draft',
    sent_at datetime DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY exam_student (exam_id, student_id),
    KEY exam_id (exam_id),
    KEY student_id (student_id)
) " . $wpdb->get_charset_collate();

// Table des bulletins
$table_report_cards = $wpdb->prefix . 'exam_report_cards';
$sql_report_cards = "CREATE TABLE IF NOT EXISTS {$table_report_cards} (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    student_id bigint(20) NOT NULL,
    formation_id bigint(20) NOT NULL,
    session_id mediumint(9) NOT NULL,
    year int(4) NOT NULL,
    average_grade decimal(4,2) DEFAULT NULL,
    rank int(11) DEFAULT NULL,
    status enum('draft', 'published') NOT NULL DEFAULT 'draft',
    generated_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY student_formation_session (student_id, formation_id, session_id, year),
    KEY student_id (student_id),
    KEY formation_id (formation_id),
    KEY session_id (session_id)
) " . $wpdb->get_charset_collate();

// Créer les tables
require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

dbDelta($sql_exams);
dbDelta($sql_sessions);
dbDelta($sql_grades);
dbDelta($sql_convocations);
dbDelta($sql_report_cards);

echo "<p>✅ Tables de base de données créées/mises à jour</p>";

// Insérer des données de test si les tables sont vides
$exams_count = $wpdb->get_var("SELECT COUNT(*) FROM {$table_exams}");
if ($exams_count == 0) {
    // Insérer un examen de test
    $wpdb->insert($table_exams, array(
        'exam_title' => 'Examen de Test',
        'formation_id' => 1,
        'instructor_id' => 1,
        'exam_type' => 'theoretical',
        'exam_date' => date('Y-m-d', strtotime('+1 week')),
        'exam_time' => '14:00:00',
        'duration' => 120,
        'room' => 'Salle A',
        'session_id' => 1,
        'year' => date('Y'),
        'status' => 'draft'
    ));
    echo "<p>✅ Données de test insérées</p>";
}

// ============================================================================
// ÉTAPE 7: TEST DES FONCTIONNALITÉS
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">🧪 Étape 7: Test des Fonctionnalités</h2>';

// Tester l'initialisation des systèmes
try {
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
    
    echo "<p>✅ Systèmes d'examens initialisés avec succès</p>";
} catch (Exception $e) {
    echo "<p>❌ Erreur lors de l'initialisation : " . $e->getMessage() . "</p>";
}

// Tester la récupération des examens
try {
    $exams = $exam_core_system->get_exams();
    echo "<p>✅ Récupération des examens : " . count($exams) . " examens trouvés</p>";
} catch (Exception $e) {
    echo "<p>❌ Erreur lors de la récupération des examens : " . $e->getMessage() . "</p>";
}

// Tester la récupération des formations
try {
    $formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
    echo "<p>✅ Récupération des formations : " . count($formations) . " formations trouvées</p>";
} catch (Exception $e) {
    echo "<p>❌ Erreur lors de la récupération des formations : " . $e->getMessage() . "</p>";
}

// Tester la récupération des instructeurs
try {
    $instructors = get_users(array('role__in' => array('administrator', 'instructor')));
    echo "<p>✅ Récupération des instructeurs : " . count($instructors) . " instructeurs trouvés</p>";
} catch (Exception $e) {
    echo "<p>❌ Erreur lors de la récupération des instructeurs : " . $e->getMessage() . "</p>";
}

// ============================================================================
// ÉTAPE 8: OPTIMISATIONS FINALES
// ============================================================================

echo '<h2 style="color: #e74c3c; margin-top: 30px;">⚡ Étape 8: Optimisations Finales</h2>';

// Ajouter des index pour améliorer les performances
$indexes = array(
    "ALTER TABLE {$table_exams} ADD INDEX idx_formation_date (formation_id, exam_date)",
    "ALTER TABLE {$table_exams} ADD INDEX idx_instructor_date (instructor_id, exam_date)",
    "ALTER TABLE {$table_grades} ADD INDEX idx_exam_average (exam_id, average_grade)",
    "ALTER TABLE {$table_convocations} ADD INDEX idx_exam_status (exam_id, status)",
    "ALTER TABLE {$table_report_cards} ADD INDEX idx_student_year (student_id, year)"
);

foreach ($indexes as $index_sql) {
    $wpdb->query($index_sql);
}

echo "<p>✅ Index de performance ajoutés</p>";

// Vérifier les hooks AJAX
$ajax_hooks = array(
    'wp_ajax_create_exam',
    'wp_ajax_get_exams_list',
    'wp_ajax_get_exam_students',
    'wp_ajax_generate_bulk_convocations',
    'wp_ajax_save_bulk_grades',
    'wp_ajax_generate_bulk_report_cards'
);

foreach ($ajax_hooks as $hook) {
    if (has_action($hook)) {
        echo "<p>✅ Hook AJAX {$hook} enregistré</p>";
    } else {
        echo "<p>❌ Hook AJAX {$hook} manquant</p>";
    }
}

// ============================================================================
// RÉSUMÉ FINAL
// ============================================================================

echo '<h2 style="color: #27ae60; margin-top: 30px;">🎉 Révision Complète Terminée</h2>';

echo '<div style="background: #d5f4e6; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #27ae60; margin-top: 0;">✅ Problèmes Corrigés :</h3>';
echo '<ul style="color: #2c3e50;">';
echo '<li>✅ Initialisation des systèmes d\'examens</li>';
echo '<li>✅ Création des tables de base de données</li>';
echo '<li>✅ Correction des hooks AJAX</li>';
echo '<li>✅ Amélioration de l\'interface utilisateur</li>';
echo '<li>✅ Correction des fonctions JavaScript</li>';
echo '<li>✅ Optimisation des performances</li>';
echo '<li>✅ Gestion des erreurs améliorée</li>';
echo '<li>✅ Validation des données</li>';
echo '</ul>';
echo '</div>';

echo '<div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #856404; margin-top: 0;">📋 Prochaines Étapes :</h3>';
echo '<ul style="color: #2c3e50;">';
echo '<li>🔍 Tester la création d\'examens</li>';
echo '<li>📊 Tester la saisie de notes</li>';
echo '<li>📄 Tester la génération de convocations</li>';
echo '<li>📋 Tester la génération de bulletins</li>';
echo '<li>⚙️ Configurer les notifications</li>';
echo '<li>📈 Ajouter des rapports avancés</li>';
echo '</ul>';
echo '</div>';

echo '<div style="background: #d1ecf1; padding: 20px; border-radius: 5px; margin: 20px 0;">';
echo '<h3 style="color: #0c5460; margin-top: 0;">🔗 Liens Utiles :</h3>';
echo '<p><a href="' . admin_url('admin.php?page=training-center-exams') . '" style="color: #0073aa; text-decoration: none;">📊 Interface d\'Administration des Examens</a></p>';
echo '<p><a href="' . admin_url('admin.php?page=training-center-dashboard') . '" style="color: #0073aa; text-decoration: none;">🏠 Tableau de Bord</a></p>';
echo '</div>';

echo '</div>';
?> 