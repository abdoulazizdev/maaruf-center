<?php
/**
 * Coordinateur Principal du Système de Gestion des Examens
 * 
 * Ce module coordonne tous les sous-modules :
 * - ExamCoreSystem (gestion de base des examens)
 * - ExamGradesSystem (gestion des notes)
 * - ExamConvocationsSystem (génération des convocations)
 * - ExamReportCardsSystem (génération des bulletins)
 * - ExamScheduleSystem (emplois du temps)
 */

class ExamManagementCoordinator {
    
    private $core_system;
    private $grades_system;
    private $convocations_system;
    private $report_cards_system;
    private $schedule_system;
    
    public function __construct() {
        // Initialiser tous les sous-systèmes
        $this->init_subsystems();
        $this->init_hooks();
    }
    
    /**
     * Initialiser tous les sous-systèmes
     */
    private function init_subsystems() {
        // Charger tous les modules
        require_once get_template_directory() . '/includes/exam-core-system.php';
        require_once get_template_directory() . '/includes/exam-grades-system.php';
        require_once get_template_directory() . '/includes/exam-convocations-system.php';
        require_once get_template_directory() . '/includes/exam-report-cards-system.php';
        require_once get_template_directory() . '/includes/exam-schedule-system.php';
        
        // Initialiser les instances globales
        global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
               $exam_report_cards_system, $exam_schedule_system;
        
        $this->core_system = $exam_core_system;
        $this->grades_system = $exam_grades_system;
        $this->convocations_system = $exam_convocations_system;
        $this->report_cards_system = $exam_report_cards_system;
        $this->schedule_system = $exam_schedule_system;
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks pour la synchronisation entre modules
        add_action('exam_created', array($this, 'on_exam_created'), 10, 1);
        add_action('exam_updated', array($this, 'on_exam_updated'), 10, 2);
        add_action('exam_deleted', array($this, 'on_exam_deleted'), 10, 1);
        
        add_action('grade_saved', array($this, 'on_grade_saved'), 10, 3);
        add_action('grade_validated', array($this, 'on_grade_validated'), 10, 2);
        
        add_action('convocation_generated', array($this, 'on_convocation_generated'), 10, 2);
        add_action('convocation_sent', array($this, 'on_convocation_sent'), 10, 2);
        
        add_action('report_card_generated', array($this, 'on_report_card_generated'), 10, 2);
        
        add_action('schedule_updated', array($this, 'on_schedule_updated'), 10, 2);
        add_action('schedule_conflict_detected', array($this, 'on_schedule_conflict_detected'), 10, 3);
        
        // Hooks AJAX pour les fonctionnalités intégrées
        add_action('wp_ajax_get_exam_dashboard_data', array($this, 'ajax_get_exam_dashboard_data'));
        add_action('wp_ajax_get_exam_statistics', array($this, 'ajax_get_exam_statistics'));
        add_action('wp_ajax_export_exam_data', array($this, 'ajax_export_exam_data'));
        add_action('wp_ajax_send_exam_notifications', array($this, 'ajax_send_exam_notifications'));
    }
    
    /**
     * Gestionnaire d'événement : Examen créé
     */
    public function on_exam_created($exam_id) {
        // Ajouter automatiquement au planning si pas de conflit
        $this->auto_schedule_exam($exam_id);
        
        // Générer automatiquement les convocations si configuré
        if (get_option('exam_auto_generate_convocations', false)) {
            $this->auto_generate_convocations($exam_id);
        }
        
        // Envoyer des notifications
        $this->send_exam_notifications($exam_id, 'created');
    }
    
    /**
     * Gestionnaire d'événement : Examen mis à jour
     */
    public function on_exam_updated($exam_id, $old_data) {
        // Vérifier si les horaires ont changé
        if ($this->schedule_changed($exam_id, $old_data)) {
            $this->update_exam_schedule($exam_id);
        }
        
        // Mettre à jour les convocations si nécessaire
        $this->update_exam_convocations($exam_id);
        
        // Envoyer des notifications
        $this->send_exam_notifications($exam_id, 'updated');
    }
    
    /**
     * Gestionnaire d'événement : Examen supprimé
     */
    public function on_exam_deleted($exam_id) {
        // Supprimer du planning
        $this->schedule_system->remove_exam_from_schedule($exam_id);
        
        // Supprimer les convocations
        $this->delete_exam_convocations($exam_id);
        
        // Supprimer les notes
        $this->delete_exam_grades($exam_id);
        
        // Envoyer des notifications
        $this->send_exam_notifications($exam_id, 'deleted');
    }
    
    /**
     * Gestionnaire d'événement : Note sauvegardée
     */
    public function on_grade_saved($exam_id, $student_id, $grade_data) {
        // Vérifier si toutes les notes de l'examen sont saisies
        if ($this->all_grades_completed($exam_id)) {
            do_action('exam_grades_completed', $exam_id);
        }
        
        // Mettre à jour les moyennes du bulletin si nécessaire
        $this->update_report_card_averages($exam_id, $student_id);
    }
    
    /**
     * Gestionnaire d'événement : Note validée
     */
    public function on_grade_validated($grade_id, $status) {
        // Mettre à jour les statistiques
        $this->update_exam_statistics($grade_id);
        
        // Générer automatiquement le bulletin si toutes les notes sont validées
        if ($status === 'validated') {
            $this->check_and_generate_report_card($grade_id);
        }
    }
    
    /**
     * Gestionnaire d'événement : Convocation générée
     */
    public function on_convocation_generated($convocation_id, $exam_id) {
        // Envoyer automatiquement par email si configuré
        if (get_option('exam_auto_send_convocations', false)) {
            $this->convocations_system->send_convocation_email($convocation_id);
        }
        
        // Mettre à jour les statistiques
        $this->update_convocation_statistics($exam_id);
    }
    
    /**
     * Gestionnaire d'événement : Convocation envoyée
     */
    public function on_convocation_sent($convocation_id, $exam_id) {
        // Envoyer une notification de confirmation
        $this->send_convocation_confirmation($convocation_id);
    }
    
    /**
     * Gestionnaire d'événement : Bulletin généré
     */
    public function on_report_card_generated($report_card_id, $student_id) {
        // Calculer le classement
        $this->calculate_and_update_ranking($report_card_id);
        
        // Envoyer automatiquement par email si configuré
        if (get_option('exam_auto_send_report_cards', false)) {
            $this->send_report_card_email($report_card_id);
        }
    }
    
    /**
     * Gestionnaire d'événement : Planning mis à jour
     */
    public function on_schedule_updated($schedule_id, $exam_id) {
        // Vérifier les conflits
        $conflicts = $this->schedule_system->check_conflicts($exam_id, '', '', '', '');
        
        if (!empty($conflicts)) {
            do_action('schedule_conflict_detected', $exam_id, $conflicts);
        }
        
        // Mettre à jour les convocations si les horaires ont changé
        $this->update_convocations_schedule($exam_id);
    }
    
    /**
     * Gestionnaire d'événement : Conflit de planning détecté
     */
    public function on_schedule_conflict_detected($exam_id, $conflicts) {
        // Envoyer une notification aux administrateurs
        $this->notify_schedule_conflict($exam_id, $conflicts);
        
        // Enregistrer le conflit dans la base de données
        $this->log_schedule_conflict($exam_id, $conflicts);
    }
    
    /**
     * Planifier automatiquement un examen
     */
    private function auto_schedule_exam($exam_id) {
        global $wpdb;
        
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        // Trouver une salle disponible
        $available_rooms = $this->schedule_system->get_available_rooms();
        $room = !empty($available_rooms) ? $available_rooms[0] : 'Salle A';
        
        // Calculer l'heure de fin
        $start_timestamp = strtotime($exam->exam_time);
        $end_timestamp = $start_timestamp + ($exam->duration * 60);
        $end_time = date('H:i:s', $end_timestamp);
        
        // Vérifier les conflits
        $conflicts = $this->schedule_system->check_conflicts($exam_id, $room, $exam->exam_date, $exam->exam_time, $end_time);
        
        if (empty($conflicts)) {
            $this->schedule_system->add_exam_to_schedule($exam_id, $room, $exam->exam_time, $end_time);
        }
        
        return true;
    }
    
    /**
     * Générer automatiquement les convocations
     */
    private function auto_generate_convocations($exam_id) {
        global $wpdb;
        
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        // Récupérer tous les étudiants de la formation
        $students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => 'formation',
                    'value' => $exam->formation_id
                )
            )
        ));
        
        foreach ($students as $student) {
            $this->convocations_system->create_convocation($exam_id, $student->ID);
        }
        
        return true;
    }
    
    /**
     * Vérifier si les horaires ont changé
     */
    private function schedule_changed($exam_id, $old_data) {
        global $wpdb;
        
        $current_exam = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$current_exam) {
            return false;
        }
        
        return ($current_exam->exam_date !== $old_data['exam_date'] ||
                $current_exam->exam_time !== $old_data['exam_time'] ||
                $current_exam->duration !== $old_data['duration']);
    }
    
    /**
     * Mettre à jour le planning d'un examen
     */
    private function update_exam_schedule($exam_id) {
        global $wpdb;
        
        $schedule = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->schedule_system->table_schedule} WHERE exam_id = %d",
            intval($exam_id)
        ));
        
        if ($schedule) {
            $exam = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}exams WHERE id = %d",
                intval($exam_id)
            ));
            
            if ($exam) {
                $end_timestamp = strtotime($exam->exam_time) + ($exam->duration * 60);
                $end_time = date('H:i:s', $end_timestamp);
                
                $this->schedule_system->update_schedule($schedule->id, array(
                    'start_time' => $exam->exam_time,
                    'end_time' => $end_time
                ));
            }
        }
    }
    
    /**
     * Vérifier si toutes les notes d'un examen sont saisies
     */
    private function all_grades_completed($exam_id) {
        global $wpdb;
        
        // Récupérer tous les étudiants de la formation
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT formation_id FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        $students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => 'formation',
                    'value' => $exam->formation_id
                )
            )
        ));
        
        $total_students = count($students);
        
        // Compter les notes saisies
        $grades_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}exam_grades WHERE exam_id = %d",
            intval($exam_id)
        ));
        
        return $grades_count >= $total_students;
    }
    
    /**
     * Mettre à jour les moyennes du bulletin
     */
    private function update_report_card_averages($exam_id, $student_id) {
        global $wpdb;
        
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT formation_id, session_id, year FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        // Recalculer les moyennes pour l'étudiant
        $averages = $this->report_cards_system->calculate_student_averages(
            $student_id, $exam->formation_id, $exam->session_id, $exam->year
        );
        
        // Mettre à jour le bulletin existant ou en créer un nouveau
        $report_card = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}exam_report_cards 
             WHERE student_id = %d AND formation_id = %d AND session_id = %d AND year = %d",
            intval($student_id), intval($exam->formation_id), intval($exam->session_id), intval($exam->year)
        ));
        
        if ($report_card) {
            $wpdb->update(
                $wpdb->prefix . 'exam_report_cards',
                array('general_average' => $averages['general_average']),
                array('id' => $report_card->id),
                array('%f'),
                array('%d')
            );
        }
        
        return true;
    }
    
    /**
     * Vérifier et générer le bulletin si nécessaire
     */
    private function check_and_generate_report_card($grade_id) {
        global $wpdb;
        
        $grade = $wpdb->get_row($wpdb->prepare(
            "SELECT g.*, e.formation_id, e.session_id, e.year
             FROM {$wpdb->prefix}exam_grades g
             LEFT JOIN {$wpdb->prefix}exams e ON g.exam_id = e.id
             WHERE g.id = %d",
            intval($grade_id)
        ));
        
        if (!$grade) {
            return false;
        }
        
        // Vérifier si toutes les notes de l'étudiant sont validées
        $pending_grades = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}exam_grades 
             WHERE student_id = %d AND status != 'validated'",
            intval($grade->student_id)
        ));
        
        if ($pending_grades == 0) {
            // Générer le bulletin
            $this->report_cards_system->generate_report_card(
                $grade->student_id, $grade->formation_id, $grade->session_id, $grade->year
            );
        }
        
        return true;
    }
    
    /**
     * Envoyer des notifications d'examen
     */
    private function send_exam_notifications($exam_id, $action) {
        global $wpdb;
        
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT e.*, f.post_title as formation_title
             FROM {$wpdb->prefix}exams e
             LEFT JOIN {$wpdb->posts} f ON e.formation_id = f.ID
             WHERE e.id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        $subject = '';
        $message = '';
        
        switch ($action) {
            case 'created':
                $subject = 'Nouvel examen programmé';
                $message = "Un nouvel examen '{$exam->exam_title}' a été programmé pour la formation '{$exam->formation_title}'.";
                break;
                
            case 'updated':
                $subject = 'Examen mis à jour';
                $message = "L'examen '{$exam->exam_title}' a été mis à jour.";
                break;
                
            case 'deleted':
                $subject = 'Examen supprimé';
                $message = "L'examen '{$exam->exam_title}' a été supprimé.";
                break;
        }
        
        // Envoyer aux administrateurs
        $admins = get_users(array('role' => 'administrator'));
        foreach ($admins as $admin) {
            wp_mail($admin->user_email, $subject, $message);
        }
        
        return true;
    }
    
    // ============================================================================
    // MÉTHODES AJAX
    // ============================================================================
    
    /**
     * AJAX: Récupérer les données du tableau de bord
     */
    public function ajax_get_exam_dashboard_data() {
        if (!wp_verify_nonce($_POST['nonce'], 'exam_dashboard_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        global $wpdb;
        
        // Statistiques générales
        $total_exams = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}exams");
        $total_students = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'etudiant'");
        $total_grades = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}exam_grades");
        $total_convocations = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}exam_convocations");
        $total_report_cards = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}exam_report_cards");
        
        // Examens récents
        $recent_exams = $wpdb->get_results(
            "SELECT e.*, f.post_title as formation_title
             FROM {$wpdb->prefix}exams e
             LEFT JOIN {$wpdb->posts} f ON e.formation_id = f.ID
             ORDER BY e.created_at DESC LIMIT 5"
        );
        
        // Convocations en attente
        $pending_convocations = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->prefix}exam_convocations WHERE status = 'draft'"
        );
        
        // Notes en attente de validation
        $pending_grades = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->prefix}exam_grades WHERE status = 'submitted'"
        );
        
        wp_send_json_success(array(
            'statistics' => array(
                'total_exams' => $total_exams,
                'total_students' => $total_students,
                'total_grades' => $total_grades,
                'total_convocations' => $total_convocations,
                'total_report_cards' => $total_report_cards,
                'pending_convocations' => $pending_convocations,
                'pending_grades' => $pending_grades
            ),
            'recent_exams' => $recent_exams
        ));
    }
    
    /**
     * AJAX: Récupérer les statistiques d'examen
     */
    public function ajax_get_exam_statistics() {
        if (!wp_verify_nonce($_POST['nonce'], 'exam_statistics_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        
        global $wpdb;
        
        $where_conditions = array();
        $where_values = array();
        
        if ($formation_id) {
            $where_conditions[] = "formation_id = %d";
            $where_values[] = $formation_id;
        }
        
        if ($year) {
            $where_conditions[] = "year = %d";
            $where_values[] = $year;
        }
        
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = "WHERE " . implode(" AND ", $where_conditions);
        }
        
        // Statistiques par mois
        $monthly_stats = $wpdb->get_results($wpdb->prepare(
            "SELECT MONTH(exam_date) as month, COUNT(*) as count
             FROM {$wpdb->prefix}exams {$where_clause}
             GROUP BY MONTH(exam_date)
             ORDER BY month",
            $where_values
        ));
        
        // Statistiques par type d'examen
        $type_stats = $wpdb->get_results($wpdb->prepare(
            "SELECT exam_type, COUNT(*) as count
             FROM {$wpdb->prefix}exams {$where_clause}
             GROUP BY exam_type",
            $where_values
        ));
        
        // Statistiques par formation
        $formation_stats = $wpdb->get_results($wpdb->prepare(
            "SELECT e.formation_id, f.post_title as formation_name, COUNT(*) as count
             FROM {$wpdb->prefix}exams e
             LEFT JOIN {$wpdb->posts} f ON e.formation_id = f.ID
             {$where_clause}
             GROUP BY e.formation_id
             ORDER BY count DESC",
            $where_values
        ));
        
        wp_send_json_success(array(
            'monthly_stats' => $monthly_stats,
            'type_stats' => $type_stats,
            'formation_stats' => $formation_stats
        ));
    }
    
    /**
     * AJAX: Exporter les données d'examen
     */
    public function ajax_export_exam_data() {
        if (!wp_verify_nonce($_POST['nonce'], 'exam_export_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $export_type = isset($_POST['export_type']) ? sanitize_text_field($_POST['export_type']) : 'exams';
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        
        switch ($export_type) {
            case 'exams':
                $data = $this->export_exams_data($formation_id, $year);
                break;
            case 'grades':
                $data = $this->export_grades_data($formation_id, $year);
                break;
            case 'convocations':
                $data = $this->export_convocations_data($formation_id, $year);
                break;
            case 'report_cards':
                $data = $this->export_report_cards_data($formation_id, $year);
                break;
            default:
                wp_send_json_error(array('message' => 'Type d\'export invalide'));
        }
        
        wp_send_json_success(array('data' => $data));
    }
    
    /**
     * AJAX: Envoyer des notifications d'examen
     */
    public function ajax_send_exam_notifications() {
        if (!wp_verify_nonce($_POST['nonce'], 'exam_notifications_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        $notification_type = isset($_POST['notification_type']) ? sanitize_text_field($_POST['notification_type']) : 'convocation';
        
        if (!$exam_id) {
            wp_send_json_error(array('message' => 'ID d\'examen invalide'));
        }
        
        $sent_count = 0;
        
        switch ($notification_type) {
            case 'convocation':
                $sent_count = $this->send_bulk_convocations($exam_id);
                break;
            case 'reminder':
                $sent_count = $this->send_exam_reminders($exam_id);
                break;
            case 'result':
                $sent_count = $this->send_exam_results($exam_id);
                break;
        }
        
        wp_send_json_success(array(
            'message' => "{$sent_count} notifications envoyées avec succès",
            'sent_count' => $sent_count
        ));
    }
    
    /**
     * Exporter les données d'examens
     */
    private function export_exams_data($formation_id, $year) {
        global $wpdb;
        
        $where_conditions = array();
        $where_values = array();
        
        if ($formation_id) {
            $where_conditions[] = "e.formation_id = %d";
            $where_values[] = $formation_id;
        }
        
        if ($year) {
            $where_conditions[] = "e.year = %d";
            $where_values[] = $year;
        }
        
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = "WHERE " . implode(" AND ", $where_conditions);
        }
        
        $exams = $wpdb->get_results($wpdb->prepare(
            "SELECT e.*, f.post_title as formation_title, u.display_name as instructor_name
             FROM {$wpdb->prefix}exams e
             LEFT JOIN {$wpdb->posts} f ON e.formation_id = f.ID
             LEFT JOIN {$wpdb->users} u ON e.instructor_id = u.ID
             {$where_clause}
             ORDER BY e.exam_date DESC",
            $where_values
        ));
        
        return $exams;
    }
    
    /**
     * Envoyer des convocations en masse
     */
    private function send_bulk_convocations($exam_id) {
        global $wpdb;
        
        $convocations = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exam_convocations WHERE exam_id = %d AND status = 'draft'",
            intval($exam_id)
        ));
        
        $sent_count = 0;
        
        foreach ($convocations as $convocation) {
            if ($this->convocations_system->send_convocation_email($convocation->id)) {
                $sent_count++;
            }
        }
        
        return $sent_count;
    }
}

// Initialiser le coordinateur principal
global $exam_management_coordinator;
$exam_management_coordinator = new ExamManagementCoordinator();
?> 