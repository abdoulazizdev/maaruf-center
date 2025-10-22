<?php
/**
 * Module de Gestion des Notes des Étudiants
 * 
 * Ce module gère :
 * - Saisie des notes (théoriques et pratiques)
 * - Calcul automatique des moyennes
 * - Historique des notes
 * - Validation des notes
 */

class ExamGradesSystem {
    
    private $table_grades;
    private $table_grade_history;
    
    public function __construct() {
        global $wpdb;
        $this->table_grades = $wpdb->prefix . 'exam_grades';
        $this->table_grade_history = $wpdb->prefix . 'exam_grade_history';
        
        $this->init_hooks();
        $this->create_tables();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks AJAX pour la gestion des notes
        add_action('wp_ajax_save_grade', array($this, 'ajax_save_grade'));
        add_action('wp_ajax_save_bulk_grades', array($this, 'ajax_save_bulk_grades'));
        add_action('wp_ajax_get_exam_grades', array($this, 'ajax_get_exam_grades'));
        add_action('wp_ajax_get_student_grades', array($this, 'ajax_get_student_grades'));
        add_action('wp_ajax_get_grade_history', array($this, 'ajax_get_grade_history'));
        add_action('wp_ajax_validate_grade', array($this, 'ajax_validate_grade'));
        
        // Hook d'activation pour créer les tables
        add_action('after_switch_theme', array($this, 'create_tables'));
    }
    
    /**
     * Créer les tables de base de données
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table des notes
        $sql_grades = "CREATE TABLE {$this->table_grades} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            exam_id mediumint(9) NOT NULL,
            student_id bigint(20) NOT NULL,
            theoretical_grade decimal(4,2) DEFAULT NULL,
            practical_grade decimal(4,2) DEFAULT NULL,
            average_grade decimal(4,2) DEFAULT NULL,
            comments text,
            status enum('draft', 'submitted', 'validated', 'rejected') NOT NULL DEFAULT 'draft',
            submitted_by bigint(20) NOT NULL,
            submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
            validated_by bigint(20) DEFAULT NULL,
            validated_at datetime DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY exam_student (exam_id, student_id),
            KEY exam_id (exam_id),
            KEY student_id (student_id),
            KEY status (status),
            KEY submitted_by (submitted_by)
        ) $charset_collate;";
        
        // Table de l'historique des notes
        $sql_history = "CREATE TABLE {$this->table_grade_history} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            grade_id mediumint(9) NOT NULL,
            action enum('created', 'updated', 'validated', 'rejected') NOT NULL,
            old_theoretical_grade decimal(4,2) DEFAULT NULL,
            old_practical_grade decimal(4,2) DEFAULT NULL,
            new_theoretical_grade decimal(4,2) DEFAULT NULL,
            new_practical_grade decimal(4,2) DEFAULT NULL,
            comments text,
            performed_by bigint(20) NOT NULL,
            performed_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY grade_id (grade_id),
            KEY action (action),
            KEY performed_by (performed_by)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_grades);
        dbDelta($sql_history);
    }
    
    /**
     * Sauvegarder une note
     */
    public function save_grade($exam_id, $student_id, $theoretical_grade = null, $practical_grade = null, $comments = '') {
        global $wpdb;
        
        // Validation des données
        if (!$exam_id || !$student_id) {
            return false;
        }
        
        // Calculer la moyenne
        $average_grade = $this->calculate_average($theoretical_grade, $practical_grade);
        
        // Vérifier si la note existe déjà
        $existing_grade = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->table_grades} WHERE exam_id = %d AND student_id = %d",
            intval($exam_id), intval($student_id)
        ));
        
        $current_user_id = get_current_user_id();
        
        if ($existing_grade) {
            // Mettre à jour la note existante
            $result = $wpdb->update(
                $this->table_grades,
                array(
                    'theoretical_grade' => $theoretical_grade,
                    'practical_grade' => $practical_grade,
                    'average_grade' => $average_grade,
                    'comments' => sanitize_textarea_field($comments),
                    'status' => 'submitted',
                    'submitted_by' => $current_user_id,
                    'submitted_at' => current_time('mysql')
                ),
                array('id' => $existing_grade->id),
                array('%f', '%f', '%f', '%s', '%s', '%d', '%s'),
                array('%d')
            );
            
            // Enregistrer dans l'historique
            $this->log_grade_history($existing_grade->id, 'updated', 
                $existing_grade->theoretical_grade, $existing_grade->practical_grade,
                $theoretical_grade, $practical_grade, $comments);
                
            return $result !== false;
        } else {
            // Créer une nouvelle note
            $result = $wpdb->insert(
                $this->table_grades,
                array(
                    'exam_id' => intval($exam_id),
                    'student_id' => intval($student_id),
                    'theoretical_grade' => $theoretical_grade,
                    'practical_grade' => $practical_grade,
                    'average_grade' => $average_grade,
                    'comments' => sanitize_textarea_field($comments),
                    'status' => 'submitted',
                    'submitted_by' => $current_user_id
                ),
                array('%d', '%d', '%f', '%f', '%f', '%s', '%s', '%d')
            );
            
            if ($result) {
                $grade_id = $wpdb->insert_id;
                $this->log_grade_history($grade_id, 'created', null, null, $theoretical_grade, $practical_grade, $comments);
                return $grade_id;
            }
        }
        
        return false;
    }
    
    /**
     * Calculer la moyenne des notes
     */
    private function calculate_average($theoretical_grade, $practical_grade) {
        $grades = array();
        
        if ($theoretical_grade !== null && $theoretical_grade !== '') {
            $grades[] = floatval($theoretical_grade);
        }
        
        if ($practical_grade !== null && $practical_grade !== '') {
            $grades[] = floatval($practical_grade);
        }
        
        if (empty($grades)) {
            return null;
        }
        
        return round(array_sum($grades) / count($grades), 2);
    }
    
    /**
     * Valider une note
     */
    public function validate_grade($grade_id, $status = 'validated', $comments = '') {
        global $wpdb;
        
        $current_user_id = get_current_user_id();
        
        $result = $wpdb->update(
            $this->table_grades,
            array(
                'status' => sanitize_text_field($status),
                'validated_by' => $current_user_id,
                'validated_at' => current_time('mysql')
            ),
            array('id' => intval($grade_id)),
            array('%s', '%d', '%s'),
            array('%d')
        );
        
        if ($result) {
            $this->log_grade_history($grade_id, $status, null, null, null, null, $comments);
            return true;
        }
        
        return false;
    }
    
    /**
     * Récupérer les notes d'un examen
     */
    public function get_exam_grades($exam_id) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT g.*, 
                    s.post_title as student_name,
                    sn.student_number,
                    u.display_name as submitted_by_name,
                    v.display_name as validated_by_name
             FROM {$this->table_grades} g
             LEFT JOIN {$wpdb->posts} s ON g.student_id = s.ID
             LEFT JOIN {$wpdb->prefix}student_numbers sn ON g.student_id = sn.student_id
             LEFT JOIN {$wpdb->users} u ON g.submitted_by = u.ID
             LEFT JOIN {$wpdb->users} v ON g.validated_by = v.ID
             WHERE g.exam_id = %d
             ORDER BY s.post_title ASC",
            intval($exam_id)
        ));
    }
    
    /**
     * Récupérer les notes d'un étudiant
     */
    public function get_student_grades($student_id, $formation_id = null, $year = null) {
        global $wpdb;
        
        $where_conditions = array("g.student_id = %d");
        $where_values = array(intval($student_id));
        
        if ($formation_id) {
            $where_conditions[] = "e.formation_id = %d";
            $where_values[] = intval($formation_id);
        }
        
        if ($year) {
            $where_conditions[] = "e.year = %d";
            $where_values[] = intval($year);
        }
        
        $where_clause = "WHERE " . implode(" AND ", $where_conditions);
        
        $query = "SELECT g.*, 
                         e.exam_title,
                         e.exam_date,
                         e.exam_type,
                         f.post_title as formation_title,
                         s.post_title as subject_title
                  FROM {$this->table_grades} g
                  LEFT JOIN {$wpdb->prefix}exams e ON g.exam_id = e.id
                  LEFT JOIN {$wpdb->posts} f ON e.formation_id = f.ID
                  LEFT JOIN {$wpdb->posts} s ON e.subject_id = s.ID
                  {$where_clause}
                  ORDER BY e.exam_date DESC";
        
        return $wpdb->get_results($wpdb->prepare($query, $where_values));
    }
    
    /**
     * Récupérer l'historique des notes
     */
    public function get_grade_history($grade_id) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT h.*, u.display_name as performed_by_name
             FROM {$this->table_grade_history} h
             LEFT JOIN {$wpdb->users} u ON h.performed_by = u.ID
             WHERE h.grade_id = %d
             ORDER BY h.performed_at DESC",
            intval($grade_id)
        ));
    }
    
    /**
     * Enregistrer dans l'historique
     */
    private function log_grade_history($grade_id, $action, $old_theoretical, $old_practical, $new_theoretical, $new_practical, $comments = '') {
        global $wpdb;
        
        $current_user_id = get_current_user_id();
        
        return $wpdb->insert(
            $this->table_grade_history,
            array(
                'grade_id' => intval($grade_id),
                'action' => sanitize_text_field($action),
                'old_theoretical_grade' => $old_theoretical,
                'old_practical_grade' => $old_practical,
                'new_theoretical_grade' => $new_theoretical,
                'new_practical_grade' => $new_practical,
                'comments' => sanitize_textarea_field($comments),
                'performed_by' => $current_user_id
            ),
            array('%d', '%s', '%f', '%f', '%f', '%f', '%s', '%d')
        );
    }
    
    /**
     * Valider une note (vérification des règles métier)
     */
    public function validate_grade_rules($theoretical_grade, $practical_grade) {
        $errors = array();
        
        // Vérifier que au moins une note est fournie
        if (($theoretical_grade === null || $theoretical_grade === '') && 
            ($practical_grade === null || $practical_grade === '')) {
            $errors[] = 'Au moins une note (théorique ou pratique) doit être fournie';
        }
        
        // Vérifier que les notes sont entre 0 et 20
        if ($theoretical_grade !== null && $theoretical_grade !== '') {
            $theoretical_grade = floatval($theoretical_grade);
            if ($theoretical_grade < 0 || $theoretical_grade > 20) {
                $errors[] = 'La note théorique doit être entre 0 et 20';
            }
        }
        
        if ($practical_grade !== null && $practical_grade !== '') {
            $practical_grade = floatval($practical_grade);
            if ($practical_grade < 0 || $practical_grade > 20) {
                $errors[] = 'La note pratique doit être entre 0 et 20';
            }
        }
        
        return $errors;
    }
    
    // ============================================================================
    // MÉTHODES AJAX
    // ============================================================================
    
    /**
     * AJAX: Sauvegarder une note
     */
    public function ajax_save_grade() {
        if (!wp_verify_nonce($_POST['nonce'], 'grade_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $theoretical_grade = isset($_POST['theoretical_grade']) ? $_POST['theoretical_grade'] : null;
        $practical_grade = isset($_POST['practical_grade']) ? $_POST['practical_grade'] : null;
        $comments = isset($_POST['comments']) ? sanitize_textarea_field($_POST['comments']) : '';
        
        // Validation des règles métier
        $validation_errors = $this->validate_grade_rules($theoretical_grade, $practical_grade);
        
        if (!empty($validation_errors)) {
            wp_send_json_error(array('message' => implode(', ', $validation_errors)));
        }
        
        $result = $this->save_grade($exam_id, $student_id, $theoretical_grade, $practical_grade, $comments);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Note sauvegardée avec succès'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la sauvegarde de la note'));
        }
    }
    
    /**
     * AJAX: Sauvegarder des notes en masse
     */
    public function ajax_save_bulk_grades() {
        if (!wp_verify_nonce($_POST['nonce'], 'grade_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        $grades_data = isset($_POST['grades']) ? $_POST['grades'] : array();
        
        if (!$exam_id || empty($grades_data)) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $saved_count = 0;
        $errors = array();
        
        foreach ($grades_data as $grade_data) {
            $student_id = isset($grade_data['student_id']) ? intval($grade_data['student_id']) : 0;
            $theoretical_grade = isset($grade_data['theoretical_grade']) ? $grade_data['theoretical_grade'] : null;
            $practical_grade = isset($grade_data['practical_grade']) ? $grade_data['practical_grade'] : null;
            $comments = isset($grade_data['comments']) ? sanitize_textarea_field($grade_data['comments']) : '';
            
            // Validation des règles métier
            $validation_errors = $this->validate_grade_rules($theoretical_grade, $practical_grade);
            
            if (!empty($validation_errors)) {
                $errors[] = "Étudiant ID {$student_id}: " . implode(', ', $validation_errors);
                continue;
            }
            
            $result = $this->save_grade($exam_id, $student_id, $theoretical_grade, $practical_grade, $comments);
            
            if ($result) {
                $saved_count++;
            } else {
                $errors[] = "Étudiant ID {$student_id}: Erreur lors de la sauvegarde";
            }
        }
        
        $message = "{$saved_count} notes sauvegardées avec succès";
        if (!empty($errors)) {
            $message .= ". Erreurs: " . implode('; ', $errors);
        }
        
        wp_send_json_success(array('message' => $message, 'saved_count' => $saved_count));
    }
    
    /**
     * AJAX: Récupérer les notes d'un examen
     */
    public function ajax_get_exam_grades() {
        if (!wp_verify_nonce($_POST['nonce'], 'grade_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        
        if (!$exam_id) {
            wp_send_json_error(array('message' => 'ID d\'examen invalide'));
        }
        
        $grades = $this->get_exam_grades($exam_id);
        
        wp_send_json_success(array('grades' => $grades));
    }
    
    /**
     * AJAX: Récupérer les notes d'un étudiant
     */
    public function ajax_get_student_grades() {
        if (!wp_verify_nonce($_POST['nonce'], 'grade_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : null;
        $year = isset($_POST['year']) ? intval($_POST['year']) : null;
        
        if (!$student_id) {
            wp_send_json_error(array('message' => 'ID d\'étudiant invalide'));
        }
        
        $grades = $this->get_student_grades($student_id, $formation_id, $year);
        
        wp_send_json_success(array('grades' => $grades));
    }
    
    /**
     * AJAX: Récupérer l'historique des notes
     */
    public function ajax_get_grade_history() {
        if (!wp_verify_nonce($_POST['nonce'], 'grade_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $grade_id = isset($_POST['grade_id']) ? intval($_POST['grade_id']) : 0;
        
        if (!$grade_id) {
            wp_send_json_error(array('message' => 'ID de note invalide'));
        }
        
        $history = $this->get_grade_history($grade_id);
        
        wp_send_json_success(array('history' => $history));
    }
    
    /**
     * AJAX: Valider une note
     */
    public function ajax_validate_grade() {
        if (!wp_verify_nonce($_POST['nonce'], 'grade_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $grade_id = isset($_POST['grade_id']) ? intval($_POST['grade_id']) : 0;
        $status = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : 'validated';
        $comments = isset($_POST['comments']) ? sanitize_textarea_field($_POST['comments']) : '';
        
        if (!$grade_id) {
            wp_send_json_error(array('message' => 'ID de note invalide'));
        }
        
        $result = $this->validate_grade($grade_id, $status, $comments);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Note validée avec succès'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la validation de la note'));
        }
    }
}

// Initialiser le système de gestion des notes
global $exam_grades_system;
$exam_grades_system = new ExamGradesSystem();
?> 