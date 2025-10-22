<?php
/**
 * Module de Gestion des Emplois du Temps des Examens
 * 
 * Ce module gère :
 * - Planning des examens
 * - Gestion des conflits horaires
 * - Attribution des salles
 * - Visualisation optimisée
 */

class ExamScheduleSystem {
    
    private $table_schedule;
    private $table_schedule_conflicts;
    
    public function __construct() {
        global $wpdb;
        $this->table_schedule = $wpdb->prefix . 'exam_schedule';
        $this->table_schedule_conflicts = $wpdb->prefix . 'exam_schedule_conflicts';
        
        $this->init_hooks();
        $this->create_tables();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks AJAX pour la gestion des emplois du temps
        add_action('wp_ajax_get_exam_schedule', array($this, 'ajax_get_exam_schedule'));
        add_action('wp_ajax_update_exam_schedule', array($this, 'ajax_update_exam_schedule'));
        add_action('wp_ajax_check_schedule_conflicts', array($this, 'ajax_check_schedule_conflicts'));
        add_action('wp_ajax_resolve_schedule_conflicts', array($this, 'ajax_resolve_schedule_conflicts'));
        add_action('wp_ajax_get_schedule_by_date', array($this, 'ajax_get_schedule_by_date'));
        add_action('wp_ajax_get_schedule_by_room', array($this, 'ajax_get_schedule_by_room'));
        add_action('wp_ajax_get_schedule_by_instructor', array($this, 'ajax_get_schedule_by_instructor'));
        
        // Hook d'activation pour créer les tables
        add_action('after_switch_theme', array($this, 'create_tables'));
    }
    
    /**
     * Créer les tables de base de données
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table des emplois du temps
        $sql_schedule = "CREATE TABLE {$this->table_schedule} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            exam_id mediumint(9) NOT NULL,
            formation_id bigint(20) NOT NULL,
            instructor_id bigint(20) NOT NULL,
            room varchar(100) NOT NULL,
            exam_date date NOT NULL,
            start_time time NOT NULL,
            end_time time NOT NULL,
            duration int(11) NOT NULL,
            status enum('scheduled', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
            notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY exam_id (exam_id),
            KEY formation_id (formation_id),
            KEY instructor_id (instructor_id),
            KEY room (room),
            KEY exam_date (exam_date),
            KEY status (status)
        ) $charset_collate;";
        
        // Table des conflits d'emploi du temps
        $sql_conflicts = "CREATE TABLE {$this->table_schedule_conflicts} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            conflict_type enum('room', 'instructor', 'formation') NOT NULL,
            exam_id_1 mediumint(9) NOT NULL,
            exam_id_2 mediumint(9) NOT NULL,
            conflict_date date NOT NULL,
            conflict_time time NOT NULL,
            conflict_details text,
            status enum('detected', 'resolved', 'ignored') NOT NULL DEFAULT 'detected',
            resolved_by bigint(20) DEFAULT NULL,
            resolved_at datetime DEFAULT NULL,
            resolution_notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY conflict_type (conflict_type),
            KEY exam_id_1 (exam_id_1),
            KEY exam_id_2 (exam_id_2),
            KEY status (status)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_schedule);
        dbDelta($sql_conflicts);
    }
    
    /**
     * Ajouter un examen au planning
     */
    public function add_exam_to_schedule($exam_id, $room, $start_time, $end_time = null) {
        global $wpdb;
        
        // Récupérer les informations de l'examen
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        // Calculer l'heure de fin si non fournie
        if (!$end_time) {
            $start_timestamp = strtotime($start_time);
            $end_timestamp = $start_timestamp + ($exam->duration * 60);
            $end_time = date('H:i:s', $end_timestamp);
        }
        
        // Vérifier les conflits
        $conflicts = $this->check_conflicts($exam_id, $room, $exam->exam_date, $start_time, $end_time);
        
        if (!empty($conflicts)) {
            return array('success' => false, 'conflicts' => $conflicts);
        }
        
        // Ajouter au planning
        $result = $wpdb->insert(
            $this->table_schedule,
            array(
                'exam_id' => intval($exam_id),
                'formation_id' => intval($exam->formation_id),
                'instructor_id' => intval($exam->instructor_id),
                'room' => sanitize_text_field($room),
                'exam_date' => $exam->exam_date,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'duration' => intval($exam->duration),
                'status' => 'scheduled'
            ),
            array('%d', '%d', '%d', '%s', '%s', '%s', '%s', '%d', '%s')
        );
        
        if ($result) {
            return array('success' => true, 'schedule_id' => $wpdb->insert_id);
        }
        
        return array('success' => false, 'error' => 'Erreur lors de l\'ajout au planning');
    }
    
    /**
     * Vérifier les conflits d'emploi du temps
     */
    public function check_conflicts($exam_id, $room, $date, $start_time, $end_time) {
        global $wpdb;
        
        $conflicts = array();
        
        // Conflit de salle
        $room_conflict = $wpdb->get_row($wpdb->prepare(
            "SELECT s.*, e.exam_title, f.post_title as formation_title
             FROM {$this->table_schedule} s
             LEFT JOIN {$wpdb->prefix}exams e ON s.exam_id = e.id
             LEFT JOIN {$wpdb->posts} f ON s.formation_id = f.ID
             WHERE s.room = %s AND s.exam_date = %s 
             AND s.exam_id != %d
             AND (
                 (s.start_time <= %s AND s.end_time > %s) OR
                 (s.start_time < %s AND s.end_time >= %s) OR
                 (s.start_time >= %s AND s.end_time <= %s)
             )",
            $room, $date, intval($exam_id), $start_time, $start_time, $end_time, $end_time, $start_time, $end_time
        ));
        
        if ($room_conflict) {
            $conflicts[] = array(
                'type' => 'room',
                'message' => "Conflit de salle avec l'examen '{$room_conflict->exam_title}' ({$room_conflict->formation_title})",
                'conflicting_exam' => $room_conflict
            );
        }
        
        // Récupérer l'instructeur de l'examen
        $exam_instructor = $wpdb->get_var($wpdb->prepare(
            "SELECT instructor_id FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        // Conflit d'instructeur
        $instructor_conflict = $wpdb->get_row($wpdb->prepare(
            "SELECT s.*, e.exam_title, f.post_title as formation_title
             FROM {$this->table_schedule} s
             LEFT JOIN {$wpdb->prefix}exams e ON s.exam_id = e.id
             LEFT JOIN {$wpdb->posts} f ON s.formation_id = f.ID
             WHERE s.instructor_id = %d AND s.exam_date = %s 
             AND s.exam_id != %d
             AND (
                 (s.start_time <= %s AND s.end_time > %s) OR
                 (s.start_time < %s AND s.end_time >= %s) OR
                 (s.start_time >= %s AND s.end_time <= %s)
             )",
            $exam_instructor, $date, intval($exam_id), $start_time, $start_time, $end_time, $end_time, $start_time, $end_time
        ));
        
        if ($instructor_conflict) {
            $conflicts[] = array(
                'type' => 'instructor',
                'message' => "Conflit d'instructeur avec l'examen '{$instructor_conflict->exam_title}' ({$instructor_conflict->formation_title})",
                'conflicting_exam' => $instructor_conflict
            );
        }
        
        return $conflicts;
    }
    
    /**
     * Récupérer l'emploi du temps avec filtres
     */
    public function get_schedule($filters = array()) {
        global $wpdb;
        
        $where_conditions = array();
        $where_values = array();
        
        if (!empty($filters['formation_id'])) {
            $where_conditions[] = "s.formation_id = %d";
            $where_values[] = intval($filters['formation_id']);
        }
        
        if (!empty($filters['instructor_id'])) {
            $where_conditions[] = "s.instructor_id = %d";
            $where_values[] = intval($filters['instructor_id']);
        }
        
        if (!empty($filters['room'])) {
            $where_conditions[] = "s.room = %s";
            $where_values[] = sanitize_text_field($filters['room']);
        }
        
        if (!empty($filters['date'])) {
            $where_conditions[] = "s.exam_date = %s";
            $where_values[] = sanitize_text_field($filters['date']);
        }
        
        if (!empty($filters['date_from'])) {
            $where_conditions[] = "s.exam_date >= %s";
            $where_values[] = sanitize_text_field($filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $where_conditions[] = "s.exam_date <= %s";
            $where_values[] = sanitize_text_field($filters['date_to']);
        }
        
        if (!empty($filters['status'])) {
            $where_conditions[] = "s.status = %s";
            $where_values[] = sanitize_text_field($filters['status']);
        }
        
        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = "WHERE " . implode(" AND ", $where_conditions);
        }
        
        $query = "SELECT s.*, 
                         e.exam_title,
                         e.exam_type,
                         e.duration as exam_duration,
                         f.post_title as formation_title,
                         i.display_name as instructor_name,
                         u.display_name as instructor_display_name
                  FROM {$this->table_schedule} s
                  LEFT JOIN {$wpdb->prefix}exams e ON s.exam_id = e.id
                  LEFT JOIN {$wpdb->posts} f ON s.formation_id = f.ID
                  LEFT JOIN {$wpdb->users} i ON s.instructor_id = i.ID
                  LEFT JOIN {$wpdb->users} u ON e.instructor_id = u.ID
                  {$where_clause}
                  ORDER BY s.exam_date ASC, s.start_time ASC";
        
        if (!empty($where_values)) {
            return $wpdb->get_results($wpdb->prepare($query, $where_values));
        } else {
            return $wpdb->get_results($query);
        }
    }
    
    /**
     * Récupérer l'emploi du temps par date
     */
    public function get_schedule_by_date($date) {
        return $this->get_schedule(array('date' => $date));
    }
    
    /**
     * Récupérer l'emploi du temps par salle
     */
    public function get_schedule_by_room($room) {
        return $this->get_schedule(array('room' => $room));
    }
    
    /**
     * Récupérer l'emploi du temps par instructeur
     */
    public function get_schedule_by_instructor($instructor_id) {
        return $this->get_schedule(array('instructor_id' => $instructor_id));
    }
    
    /**
     * Mettre à jour l'emploi du temps
     */
    public function update_schedule($schedule_id, $data) {
        global $wpdb;
        
        // Vérifier les conflits si les horaires changent
        if (isset($data['start_time']) || isset($data['end_time']) || isset($data['room'])) {
            $current_schedule = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$this->table_schedule} WHERE id = %d",
                intval($schedule_id)
            ));
            
            if ($current_schedule) {
                $start_time = isset($data['start_time']) ? $data['start_time'] : $current_schedule->start_time;
                $end_time = isset($data['end_time']) ? $data['end_time'] : $current_schedule->end_time;
                $room = isset($data['room']) ? $data['room'] : $current_schedule->room;
                
                $conflicts = $this->check_conflicts($current_schedule->exam_id, $room, $current_schedule->exam_date, $start_time, $end_time);
                
                if (!empty($conflicts)) {
                    return array('success' => false, 'conflicts' => $conflicts);
                }
            }
        }
        
        $result = $wpdb->update(
            $this->table_schedule,
            array(
                'room' => isset($data['room']) ? sanitize_text_field($data['room']) : null,
                'start_time' => isset($data['start_time']) ? $data['start_time'] : null,
                'end_time' => isset($data['end_time']) ? $data['end_time'] : null,
                'status' => isset($data['status']) ? sanitize_text_field($data['status']) : null,
                'notes' => isset($data['notes']) ? sanitize_textarea_field($data['notes']) : null
            ),
            array('id' => intval($schedule_id)),
            array('%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        return array('success' => $result !== false);
    }
    
    /**
     * Supprimer un examen du planning
     */
    public function remove_exam_from_schedule($exam_id) {
        global $wpdb;
        
        return $wpdb->delete(
            $this->table_schedule,
            array('exam_id' => intval($exam_id)),
            array('%d')
        );
    }
    
    /**
     * Récupérer les salles disponibles
     */
    public function get_available_rooms() {
        global $wpdb;
        
        return $wpdb->get_col(
            "SELECT DISTINCT room FROM {$this->table_schedule} ORDER BY room ASC"
        );
    }
    
    /**
     * Récupérer les instructeurs
     */
    public function get_instructors() {
        return get_users(array(
            'role__in' => array('administrator', 'instructor'),
            'orderby' => 'display_name'
        ));
    }
    
    /**
     * Générer un emploi du temps au format HTML
     */
    public function generate_schedule_html($schedule_data, $filters = array()) {
        if (empty($schedule_data)) {
            return '<p>Aucun examen programmé pour les critères sélectionnés.</p>';
        }
        
        $html = '<table class="schedule-table" style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <thead>
                <tr style="background-color: #f5f5f5;">
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Date</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Heure</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Examen</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Formation</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Instructeur</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Salle</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Type</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Statut</th>
                </tr>
            </thead>
            <tbody>';
        
        foreach ($schedule_data as $exam) {
            $status_class = $this->get_status_class($exam->status);
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . date('d/m/Y', strtotime($exam->exam_date)) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . date('H:i', strtotime($exam->start_time)) . ' - ' . date('H:i', strtotime($exam->end_time)) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . esc_html($exam->exam_title) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . esc_html($exam->formation_title) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . esc_html($exam->instructor_display_name) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . esc_html($exam->room) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . $this->get_exam_type_label($exam->exam_type) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center; ' . $status_class . '">' . $this->get_status_label($exam->status) . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table>';
        
        return $html;
    }
    
    /**
     * Obtenir la classe CSS pour le statut
     */
    private function get_status_class($status) {
        $classes = array(
            'scheduled' => 'background-color: #e3f2fd; color: #1976d2;',
            'in_progress' => 'background-color: #fff3e0; color: #f57c00;',
            'completed' => 'background-color: #e8f5e8; color: #388e3c;',
            'cancelled' => 'background-color: #ffebee; color: #d32f2f;'
        );
        
        return isset($classes[$status]) ? $classes[$status] : '';
    }
    
    /**
     * Obtenir le libellé du statut
     */
    private function get_status_label($status) {
        $labels = array(
            'scheduled' => 'Programmé',
            'in_progress' => 'En cours',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé'
        );
        
        return isset($labels[$status]) ? $labels[$status] : $status;
    }
    
    /**
     * Obtenir le libellé du type d'examen
     */
    private function get_exam_type_label($exam_type) {
        $labels = array(
            'theoretical' => 'Théorique',
            'practical' => 'Pratique',
            'both' => 'Théorique et Pratique'
        );
        
        return isset($labels[$exam_type]) ? $labels[$exam_type] : $exam_type;
    }
    
    // ============================================================================
    // MÉTHODES AJAX
    // ============================================================================
    
    /**
     * AJAX: Récupérer l'emploi du temps
     */
    public function ajax_get_exam_schedule() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $filters = array();
        
        if (isset($_POST['formation_id']) && $_POST['formation_id'] != '') {
            $filters['formation_id'] = intval($_POST['formation_id']);
        }
        
        if (isset($_POST['instructor_id']) && $_POST['instructor_id'] != '') {
            $filters['instructor_id'] = intval($_POST['instructor_id']);
        }
        
        if (isset($_POST['room']) && $_POST['room'] != '') {
            $filters['room'] = sanitize_text_field($_POST['room']);
        }
        
        if (isset($_POST['date']) && $_POST['date'] != '') {
            $filters['date'] = sanitize_text_field($_POST['date']);
        }
        
        if (isset($_POST['date_from']) && $_POST['date_from'] != '') {
            $filters['date_from'] = sanitize_text_field($_POST['date_from']);
        }
        
        if (isset($_POST['date_to']) && $_POST['date_to'] != '') {
            $filters['date_to'] = sanitize_text_field($_POST['date_to']);
        }
        
        $schedule = $this->get_schedule($filters);
        
        wp_send_json_success(array('schedule' => $schedule));
    }
    
    /**
     * AJAX: Mettre à jour l'emploi du temps
     */
    public function ajax_update_exam_schedule() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $schedule_id = isset($_POST['schedule_id']) ? intval($_POST['schedule_id']) : 0;
        $data = array();
        
        if (isset($_POST['room'])) {
            $data['room'] = sanitize_text_field($_POST['room']);
        }
        
        if (isset($_POST['start_time'])) {
            $data['start_time'] = sanitize_text_field($_POST['start_time']);
        }
        
        if (isset($_POST['end_time'])) {
            $data['end_time'] = sanitize_text_field($_POST['end_time']);
        }
        
        if (isset($_POST['status'])) {
            $data['status'] = sanitize_text_field($_POST['status']);
        }
        
        if (isset($_POST['notes'])) {
            $data['notes'] = sanitize_textarea_field($_POST['notes']);
        }
        
        if (!$schedule_id || empty($data)) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $result = $this->update_schedule($schedule_id, $data);
        
        if ($result['success']) {
            wp_send_json_success(array('message' => 'Emploi du temps mis à jour avec succès'));
        } else {
            wp_send_json_error(array(
                'message' => 'Erreur lors de la mise à jour',
                'conflicts' => isset($result['conflicts']) ? $result['conflicts'] : array()
            ));
        }
    }
    
    /**
     * AJAX: Vérifier les conflits d'emploi du temps
     */
    public function ajax_check_schedule_conflicts() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        $room = isset($_POST['room']) ? sanitize_text_field($_POST['room']) : '';
        $date = isset($_POST['date']) ? sanitize_text_field($_POST['date']) : '';
        $start_time = isset($_POST['start_time']) ? sanitize_text_field($_POST['start_time']) : '';
        $end_time = isset($_POST['end_time']) ? sanitize_text_field($_POST['end_time']) : '';
        
        if (!$exam_id || !$room || !$date || !$start_time) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $conflicts = $this->check_conflicts($exam_id, $room, $date, $start_time, $end_time);
        
        wp_send_json_success(array('conflicts' => $conflicts));
    }
    
    /**
     * AJAX: Résoudre les conflits d'emploi du temps
     */
    public function ajax_resolve_schedule_conflicts() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $conflict_id = isset($_POST['conflict_id']) ? intval($_POST['conflict_id']) : 0;
        $resolution = isset($_POST['resolution']) ? sanitize_text_field($_POST['resolution']) : '';
        $notes = isset($_POST['notes']) ? sanitize_textarea_field($_POST['notes']) : '';
        
        if (!$conflict_id) {
            wp_send_json_error(array('message' => 'ID de conflit invalide'));
        }
        
        global $wpdb;
        $result = $wpdb->update(
            $this->table_schedule_conflicts,
            array(
                'status' => 'resolved',
                'resolved_by' => get_current_user_id(),
                'resolved_at' => current_time('mysql'),
                'resolution_notes' => $notes
            ),
            array('id' => $conflict_id),
            array('%s', '%d', '%s', '%s'),
            array('%d')
        );
        
        if ($result) {
            wp_send_json_success(array('message' => 'Conflit résolu avec succès'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la résolution du conflit'));
        }
    }
    
    /**
     * AJAX: Récupérer l'emploi du temps par date
     */
    public function ajax_get_schedule_by_date() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $date = isset($_POST['date']) ? sanitize_text_field($_POST['date']) : '';
        
        if (!$date) {
            wp_send_json_error(array('message' => 'Date invalide'));
        }
        
        $schedule = $this->get_schedule_by_date($date);
        
        wp_send_json_success(array('schedule' => $schedule));
    }
    
    /**
     * AJAX: Récupérer l'emploi du temps par salle
     */
    public function ajax_get_schedule_by_room() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $room = isset($_POST['room']) ? sanitize_text_field($_POST['room']) : '';
        
        if (!$room) {
            wp_send_json_error(array('message' => 'Salle invalide'));
        }
        
        $schedule = $this->get_schedule_by_room($room);
        
        wp_send_json_success(array('schedule' => $schedule));
    }
    
    /**
     * AJAX: Récupérer l'emploi du temps par instructeur
     */
    public function ajax_get_schedule_by_instructor() {
        if (!wp_verify_nonce($_POST['nonce'], 'schedule_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $instructor_id = isset($_POST['instructor_id']) ? intval($_POST['instructor_id']) : 0;
        
        if (!$instructor_id) {
            wp_send_json_error(array('message' => 'ID d\'instructeur invalide'));
        }
        
        $schedule = $this->get_schedule_by_instructor($instructor_id);
        
        wp_send_json_success(array('schedule' => $schedule));
    }
}

// Initialiser le système de gestion des emplois du temps
global $exam_schedule_system;
$exam_schedule_system = new ExamScheduleSystem();
?> 