<?php
/**
 * Système de Base pour la Gestion des Examens
 * 
 * Ce module gère les fonctionnalités de base des examens :
 * - Création, modification, suppression d'examens
 * - Gestion des sessions d'examen
 * - Relations avec les formations et formateurs
 * - Interface d'administration de base
 */

class ExamCoreSystem {
    
    private $table_exams;
    private $table_exam_sessions;
    
    public function __construct() {
        global $wpdb;
        $this->table_exams = $wpdb->prefix . 'exams';
        $this->table_exam_sessions = $wpdb->prefix . 'exam_sessions';
        
        $this->init_hooks();
        $this->create_tables();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks AJAX pour la gestion des examens
        add_action('wp_ajax_create_exam', array($this, 'ajax_create_exam'));
        add_action('wp_ajax_update_exam', array($this, 'ajax_update_exam'));
        add_action('wp_ajax_delete_exam', array($this, 'ajax_delete_exam'));
        add_action('wp_ajax_get_exam', array($this, 'ajax_get_exam'));
        add_action('wp_ajax_get_exams_list', array($this, 'ajax_get_exams_list'));
        
        // Hooks pour les sessions d'examen
        add_action('wp_ajax_create_exam_session', array($this, 'ajax_create_exam_session'));
        add_action('wp_ajax_update_exam_session', array($this, 'ajax_update_exam_session'));
        add_action('wp_ajax_delete_exam_session', array($this, 'ajax_delete_exam_session'));
        add_action('wp_ajax_get_exam_sessions', array($this, 'ajax_get_exam_sessions'));
        
        // Hook d'activation pour créer les tables
        add_action('after_switch_theme', array($this, 'create_tables'));
    }
    
    /**
     * Créer les tables de base de données
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table des examens
        $sql_exams = "CREATE TABLE IF NOT EXISTS {$this->table_exams} (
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
        ) $charset_collate;";
        
        // Table des sessions d'examen
        $sql_sessions = "CREATE TABLE IF NOT EXISTS {$this->table_exam_sessions} (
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
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_exams);
        dbDelta($sql_sessions);
        
        // Créer une session par défaut si aucune n'existe
        $this->create_default_session();
    }
    
    /**
     * Créer une session par défaut
     */
    private function create_default_session() {
        global $wpdb;
        
        $current_year = date('Y');
        $existing_session = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$this->table_exam_sessions} WHERE year = %d LIMIT 1",
            $current_year
        ));
        
        if (!$existing_session) {
            $wpdb->insert($this->table_exam_sessions, array(
                'session_name' => 'Session 1 - ' . $current_year,
                'session_type' => 'session1',
                'year' => $current_year,
                'start_date' => $current_year . '-01-01',
                'end_date' => $current_year . '-12-31',
                'status' => 'active'
            ));
        }
    }
    
    /**
     * Créer un examen
     */
    public function create_exam($exam_data) {
        global $wpdb;
        
        // Validation des données
        if (empty($exam_data['exam_title']) || empty($exam_data['formation_id'])) {
            return false;
        }
        
        // Préparer les données
        $data = array(
            'exam_title' => sanitize_text_field($exam_data['exam_title']),
            'formation_id' => intval($exam_data['formation_id']),
            'subject_id' => isset($exam_data['subject_id']) ? intval($exam_data['subject_id']) : 0,
            'instructor_id' => intval($exam_data['instructor_id']),
            'exam_type' => sanitize_text_field($exam_data['exam_type']),
            'exam_date' => sanitize_text_field($exam_data['exam_date']),
            'exam_time' => sanitize_text_field($exam_data['exam_time']),
            'duration' => intval($exam_data['duration']),
            'room' => sanitize_text_field($exam_data['room']),
            'session_id' => intval($exam_data['session_id']),
            'year' => intval($exam_data['year']),
            'status' => 'draft',
            'notes' => isset($exam_data['notes']) ? sanitize_textarea_field($exam_data['notes']) : ''
        );
        
        // Insérer l'examen
        $result = $wpdb->insert($this->table_exams, $data);
        
        if ($result === false) {
            return false;
        }
        
        $exam_id = $wpdb->insert_id;
        
        // Déclencher l'action
        do_action('exam_created', $exam_id);
        
        return $exam_id;
    }
    
    /**
     * Mettre à jour un examen
     */
    public function update_exam($exam_id, $exam_data) {
        global $wpdb;
        
        $result = $wpdb->update(
            $this->table_exams,
            array(
                'exam_title' => sanitize_text_field($exam_data['exam_title']),
                'formation_id' => intval($exam_data['formation_id']),
                'subject_id' => intval($exam_data['subject_id']),
                'instructor_id' => intval($exam_data['instructor_id']),
                'exam_type' => sanitize_text_field($exam_data['exam_type']),
                'exam_date' => sanitize_text_field($exam_data['exam_date']),
                'exam_time' => sanitize_text_field($exam_data['exam_time']),
                'duration' => intval($exam_data['duration']),
                'room' => sanitize_text_field($exam_data['room']),
                'session_id' => intval($exam_data['session_id']),
                'year' => intval($exam_data['year']),
                'status' => sanitize_text_field($exam_data['status']),
                'notes' => sanitize_textarea_field($exam_data['notes'])
            ),
            array('id' => intval($exam_id)),
            array('%s', '%d', '%d', '%d', '%s', '%s', '%s', '%d', '%s', '%d', '%d', '%s', '%s'),
            array('%d')
        );
        
        return $result !== false;
    }
    
    /**
     * Supprimer un examen
     */
    public function delete_exam($exam_id) {
        global $wpdb;
        
        return $wpdb->delete(
            $this->table_exams,
            array('id' => intval($exam_id)),
            array('%d')
        );
    }
    
    /**
     * Récupérer un examen par ID
     */
    public function get_exam($exam_id) {
        global $wpdb;
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->table_exams} WHERE id = %d",
            intval($exam_id)
        ));
    }
    
    /**
     * Récupérer la liste des examens avec filtres
     */
    public function get_exams($filters = array()) {
        global $wpdb;
        
        $where_conditions = array();
        $where_values = array();
        
        if (!empty($filters['formation_id'])) {
            $where_conditions[] = 'formation_id = %d';
            $where_values[] = intval($filters['formation_id']);
        }
        
        if (!empty($filters['session_id'])) {
            $where_conditions[] = 'session_id = %d';
            $where_values[] = intval($filters['session_id']);
        }
        
        if (!empty($filters['status'])) {
            $where_conditions[] = 'status = %s';
            $where_values[] = sanitize_text_field($filters['status']);
        }
        
        if (!empty($filters['year'])) {
            $where_conditions[] = 'year = %d';
            $where_values[] = intval($filters['year']);
        }
        
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
        }
        
        $sql = "SELECT * FROM {$this->table_exams} {$where_clause} ORDER BY exam_date DESC, exam_time ASC";
        
        if (!empty($where_values)) {
            $sql = $wpdb->prepare($sql, $where_values);
        }
        
        return $wpdb->get_results($sql);
    }
    
    /**
     * Récupérer l'ID de la session active
     */
    public function get_active_session_id() {
        global $wpdb;
        
        $session_id = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$this->table_exam_sessions} WHERE status = 'active' AND year = %d LIMIT 1",
            date('Y')
        ));
        
        return $session_id ? intval($session_id) : 1;
    }
    
    /**
     * Récupérer les sessions d'examen
     */
    public function get_exam_sessions($year = null) {
        global $wpdb;
        
        if (!$year) {
            $year = date('Y');
        }
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->table_exam_sessions} WHERE year = %d ORDER BY session_type ASC",
            intval($year)
        ));
    }
    
    /**
     * AJAX: Créer un examen
     */
    public function ajax_create_exam() {
        // Vérifier les permissions
        if (!current_user_can('manage_students')) {
            wp_send_json_error('Permissions insuffisantes');
        }
        
        // Vérifier le nonce
        if (!wp_verify_nonce($_POST['nonce'], 'exam_nonce')) {
            wp_send_json_error('Nonce invalide');
        }
        
        // Récupérer et valider les données
        $exam_data = array(
            'exam_title' => sanitize_text_field($_POST['exam_title']),
            'formation_id' => intval($_POST['formation_id']),
            'instructor_id' => intval($_POST['instructor_id']),
            'exam_type' => sanitize_text_field($_POST['exam_type']),
            'exam_date' => sanitize_text_field($_POST['exam_date']),
            'exam_time' => sanitize_text_field($_POST['exam_time']),
            'duration' => intval($_POST['duration']),
            'room' => sanitize_text_field($_POST['room']),
            'session_id' => intval($_POST['session_id']),
            'year' => intval($_POST['year']),
            'notes' => isset($_POST['notes']) ? sanitize_textarea_field($_POST['notes']) : ''
        );
        
        // Créer l'examen
        $exam_id = $this->create_exam($exam_data);
        
        if ($exam_id) {
            wp_send_json_success(array('exam_id' => $exam_id, 'message' => 'Examen créé avec succès'));
        } else {
            wp_send_json_error('Erreur lors de la création de l\'examen');
        }
    }
    
    /**
     * AJAX: Mettre à jour un examen
     */
    public function ajax_update_exam() {
        if (!wp_verify_nonce($_POST['nonce'], 'exam_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        
        if (!$exam_id) {
            wp_send_json_error(array('message' => 'ID d\'examen invalide'));
        }
        
        $exam_data = array(
            'exam_title' => isset($_POST['exam_title']) ? sanitize_text_field($_POST['exam_title']) : '',
            'formation_id' => isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0,
            'subject_id' => isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0,
            'instructor_id' => isset($_POST['instructor_id']) ? intval($_POST['instructor_id']) : 0,
            'exam_type' => isset($_POST['exam_type']) ? sanitize_text_field($_POST['exam_type']) : 'theoretical',
            'exam_date' => isset($_POST['exam_date']) ? sanitize_text_field($_POST['exam_date']) : '',
            'exam_time' => isset($_POST['exam_time']) ? sanitize_text_field($_POST['exam_time']) : '',
            'duration' => isset($_POST['duration']) ? intval($_POST['duration']) : 120,
            'room' => isset($_POST['room']) ? sanitize_text_field($_POST['room']) : '',
            'session_id' => isset($_POST['session_id']) ? intval($_POST['session_id']) : 0,
            'year' => isset($_POST['year']) ? intval($_POST['year']) : date('Y'),
            'status' => isset($_POST['status']) ? sanitize_text_field($_POST['status']) : 'draft',
            'notes' => isset($_POST['notes']) ? sanitize_textarea_field($_POST['notes']) : ''
        );
        
        $result = $this->update_exam($exam_id, $exam_data);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Examen mis à jour avec succès'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la mise à jour de l\'examen'));
        }
    }
    
    /**
     * AJAX: Supprimer un examen
     */
    public function ajax_delete_exam() {
        if (!wp_verify_nonce($_POST['nonce'], 'exam_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        
        if (!$exam_id) {
            wp_send_json_error(array('message' => 'ID d\'examen invalide'));
        }
        
        $result = $this->delete_exam($exam_id);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Examen supprimé avec succès'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la suppression de l\'examen'));
        }
    }
    
    /**
     * AJAX: Récupérer un examen
     */
    public function ajax_get_exam() {
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        
        if (!$exam_id) {
            wp_send_json_error(array('message' => 'ID d\'examen invalide'));
        }
        
        $exam = $this->get_exam($exam_id);
        
        if ($exam) {
            wp_send_json_success($exam);
        } else {
            wp_send_json_error(array('message' => 'Examen non trouvé'));
        }
    }
    
    /**
     * AJAX: Récupérer la liste des examens
     */
    public function ajax_get_exams_list() {
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $filters = array();
        
        if (isset($_POST['formation_id']) && $_POST['formation_id'] != '') {
            $filters['formation_id'] = intval($_POST['formation_id']);
        }
        
        if (isset($_POST['session_id']) && $_POST['session_id'] != '') {
            $filters['session_id'] = intval($_POST['session_id']);
        }
        
        if (isset($_POST['status']) && $_POST['status'] != '') {
            $filters['status'] = sanitize_text_field($_POST['status']);
        }
        
        $exams = $this->get_exams($filters);
        
        wp_send_json_success($exams);
    }
    
    /**
     * AJAX: Récupérer les sessions d'examen
     */
    public function ajax_get_exam_sessions() {
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        $sessions = $this->get_exam_sessions($year);
        
        wp_send_json_success($sessions);
    }
} 