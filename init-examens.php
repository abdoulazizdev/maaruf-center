<?php
/**
 * Script d'Initialisation du Module d'Examens
 * 
 * Ce script doit être exécuté une fois pour initialiser le module
 */

// Charger WordPress
require_once('wp-load.php');

// Vérifier les permissions
if (!current_user_can('manage_options')) {
    wp_die('Permissions insuffisantes');
}

echo '<div style="font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px;">';
echo '<h1>🚀 Initialisation du Module d'Examens</h1>';

// Initialiser les systèmes
global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
       $exam_report_cards_system, $exam_schedule_system;

if (!$exam_core_system) {
    $exam_core_system = new ExamCoreSystem();
    echo '<p>✅ ExamCoreSystem initialisé</p>';
}

if (!$exam_grades_system) {
    $exam_grades_system = new ExamGradesSystem();
    echo '<p>✅ ExamGradesSystem initialisé</p>';
}

if (!$exam_convocations_system) {
    $exam_convocations_system = new ExamConvocationsSystem();
    echo '<p>✅ ExamConvocationsSystem initialisé</p>';
}

if (!$exam_report_cards_system) {
    $exam_report_cards_system = new ExamReportCardsSystem();
    echo '<p>✅ ExamReportCardsSystem initialisé</p>';
}

if (!$exam_schedule_system) {
    $exam_schedule_system = new ExamScheduleSystem();
    echo '<p>✅ ExamScheduleSystem initialisé</p>';
}

// Créer les tables si elles n'existent pas
$exam_core_system->create_tables();
echo '<p>✅ Tables de base de données créées</p>';

// Tester la création d'un examen de test
$test_exam_data = array(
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
    'notes' => 'Examen de test pour vérifier le fonctionnement'
);

$test_exam_id = $exam_core_system->create_exam($test_exam_data);
if ($test_exam_id) {
    echo '<p>✅ Examen de test créé avec succès (ID: ' . $test_exam_id . ')</p>';
} else {
    echo '<p>❌ Erreur lors de la création de l'examen de test</p>';
}

echo '<h2>🎉 Initialisation Terminée</h2>';
echo '<p>Le module d'examens est maintenant prêt à être utilisé.</p>';
echo '<p><a href="' . admin_url('admin.php?page=training-center-exams') . '">📊 Accéder à l'interface d'administration</a></p>';
echo '</div>';
?>