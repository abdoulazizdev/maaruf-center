<?php
/**
 * Module de Génération des Bulletins
 * 
 * Ce module gère :
 * - Calcul automatique des moyennes
 * - Génération des bulletins
 * - Export PDF des bulletins
 * - Classement des étudiants
 */

class ExamReportCardsSystem {
    
    private $table_report_cards;
    private $table_report_card_details;
    
    public function __construct() {
        global $wpdb;
        $this->table_report_cards = $wpdb->prefix . 'exam_report_cards';
        $this->table_report_card_details = $wpdb->prefix . 'exam_report_card_details';
        
        $this->init_hooks();
        $this->create_tables();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks AJAX pour la gestion des bulletins
        add_action('wp_ajax_generate_report_card', array($this, 'ajax_generate_report_card'));
        add_action('wp_ajax_generate_bulk_report_cards', array($this, 'ajax_generate_bulk_report_cards'));
        add_action('wp_ajax_get_report_card', array($this, 'ajax_get_report_card'));
        add_action('wp_ajax_export_report_card_pdf', array($this, 'ajax_export_report_card_pdf'));
        add_action('wp_ajax_get_student_ranking', array($this, 'ajax_get_student_ranking'));
        add_action('wp_ajax_calculate_averages', array($this, 'ajax_calculate_averages'));
        
        // Hook d'activation pour créer les tables
        add_action('after_switch_theme', array($this, 'create_tables'));
    }
    
    /**
     * Créer les tables de base de données
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table des bulletins
        $sql_report_cards = "CREATE TABLE {$this->table_report_cards} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            report_card_number varchar(50) NOT NULL,
            student_id bigint(20) NOT NULL,
            formation_id bigint(20) NOT NULL,
            session_id mediumint(9) NOT NULL,
            year int(4) NOT NULL,
            general_average decimal(4,2) DEFAULT NULL,
            ranking int(11) DEFAULT NULL,
            total_students int(11) DEFAULT NULL,
            status enum('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
            remarks text,
            generated_by bigint(20) NOT NULL,
            generated_at datetime DEFAULT CURRENT_TIMESTAMP,
            published_at datetime DEFAULT NULL,
            pdf_path varchar(255) DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY report_card_number (report_card_number),
            KEY student_id (student_id),
            KEY formation_id (formation_id),
            KEY session_id (session_id),
            KEY year (year),
            KEY status (status)
        ) $charset_collate;";
        
        // Table des détails des bulletins
        $sql_details = "CREATE TABLE {$this->table_report_card_details} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            report_card_id mediumint(9) NOT NULL,
            exam_id mediumint(9) NOT NULL,
            subject_id bigint(20) NOT NULL,
            subject_name varchar(255) NOT NULL,
            theoretical_grade decimal(4,2) DEFAULT NULL,
            practical_grade decimal(4,2) DEFAULT NULL,
            average_grade decimal(4,2) DEFAULT NULL,
            coefficient decimal(3,2) DEFAULT 1.00,
            weighted_average decimal(4,2) DEFAULT NULL,
            comments text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY report_card_id (report_card_id),
            KEY exam_id (exam_id),
            KEY subject_id (subject_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_report_cards);
        dbDelta($sql_details);
    }
    
    /**
     * Générer un numéro de bulletin unique
     */
    public function generate_report_card_number($student_id, $formation_id, $session_id, $year) {
        $prefix = 'BULL';
        $student_id_padded = str_pad($student_id, 4, '0', STR_PAD_LEFT);
        $formation_id_padded = str_pad($formation_id, 3, '0', STR_PAD_LEFT);
        $session_id_padded = str_pad($session_id, 2, '0', STR_PAD_LEFT);
        
        return "{$prefix}{$year}{$formation_id_padded}{$session_id_padded}{$student_id_padded}";
    }
    
    /**
     * Calculer les moyennes d'un étudiant
     */
    public function calculate_student_averages($student_id, $formation_id, $session_id, $year) {
        global $wpdb;
        
        // Récupérer toutes les notes de l'étudiant pour la formation et session
        $grades = $wpdb->get_results($wpdb->prepare(
            "SELECT g.*, 
                    e.exam_title,
                    e.exam_type,
                    e.subject_id,
                    s.post_title as subject_name
             FROM {$wpdb->prefix}exam_grades g
             LEFT JOIN {$wpdb->prefix}exams e ON g.exam_id = e.id
             LEFT JOIN {$wpdb->posts} s ON e.subject_id = s.ID
             WHERE g.student_id = %d 
             AND e.formation_id = %d 
             AND e.session_id = %d 
             AND e.year = %d
             AND g.status = 'validated'
             ORDER BY s.post_title ASC",
            intval($student_id), intval($formation_id), intval($session_id), intval($year)
        ));
        
        if (empty($grades)) {
            return array();
        }
        
        $subjects = array();
        $total_weighted_average = 0;
        $total_coefficient = 0;
        
        // Grouper par matière
        foreach ($grades as $grade) {
            $subject_id = $grade->subject_id;
            
            if (!isset($subjects[$subject_id])) {
                $subjects[$subject_id] = array(
                    'subject_id' => $subject_id,
                    'subject_name' => $grade->subject_name,
                    'theoretical_grades' => array(),
                    'practical_grades' => array(),
                    'averages' => array(),
                    'coefficient' => 1.00
                );
            }
            
            // Ajouter les notes
            if ($grade->theoretical_grade !== null) {
                $subjects[$subject_id]['theoretical_grades'][] = floatval($grade->theoretical_grade);
            }
            
            if ($grade->practical_grade !== null) {
                $subjects[$subject_id]['practical_grades'][] = floatval($grade->practical_grade);
            }
            
            if ($grade->average_grade !== null) {
                $subjects[$subject_id]['averages'][] = floatval($grade->average_grade);
            }
        }
        
        // Calculer les moyennes par matière
        $subject_averages = array();
        foreach ($subjects as $subject_id => $subject) {
            $theoretical_average = !empty($subject['theoretical_grades']) ? 
                round(array_sum($subject['theoretical_grades']) / count($subject['theoretical_grades']), 2) : null;
            
            $practical_average = !empty($subject['practical_grades']) ? 
                round(array_sum($subject['practical_grades']) / count($subject['practical_grades']), 2) : null;
            
            $subject_average = !empty($subject['averages']) ? 
                round(array_sum($subject['averages']) / count($subject['averages']), 2) : null;
            
            // Si pas de moyenne calculée, la calculer
            if ($subject_average === null) {
                $grades_for_average = array();
                if ($theoretical_average !== null) $grades_for_average[] = $theoretical_average;
                if ($practical_average !== null) $grades_for_average[] = $practical_average;
                
                $subject_average = !empty($grades_for_average) ? 
                    round(array_sum($grades_for_average) / count($grades_for_average), 2) : null;
            }
            
            $weighted_average = $subject_average * $subject['coefficient'];
            
            $subject_averages[] = array(
                'subject_id' => $subject_id,
                'subject_name' => $subject['subject_name'],
                'theoretical_average' => $theoretical_average,
                'practical_average' => $practical_average,
                'average' => $subject_average,
                'coefficient' => $subject['coefficient'],
                'weighted_average' => $weighted_average
            );
            
            if ($weighted_average !== null) {
                $total_weighted_average += $weighted_average;
                $total_coefficient += $subject['coefficient'];
            }
        }
        
        // Calculer la moyenne générale
        $general_average = ($total_coefficient > 0) ? 
            round($total_weighted_average / $total_coefficient, 2) : null;
        
        return array(
            'subjects' => $subject_averages,
            'general_average' => $general_average,
            'total_coefficient' => $total_coefficient
        );
    }
    
    /**
     * Générer un bulletin pour un étudiant
     */
    public function generate_report_card($student_id, $formation_id, $session_id, $year) {
        global $wpdb;
        
        // Vérifier si le bulletin existe déjà
        $existing_report = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$this->table_report_cards} 
             WHERE student_id = %d AND formation_id = %d AND session_id = %d AND year = %d",
            intval($student_id), intval($formation_id), intval($session_id), intval($year)
        ));
        
        if ($existing_report) {
            return $existing_report; // Retourner l'ID du bulletin existant
        }
        
        // Calculer les moyennes
        $averages = $this->calculate_student_averages($student_id, $formation_id, $session_id, $year);
        
        if (empty($averages['subjects'])) {
            return false; // Pas de notes disponibles
        }
        
        // Générer le numéro de bulletin
        $report_card_number = $this->generate_report_card_number($student_id, $formation_id, $session_id, $year);
        
        // Créer le bulletin
        $result = $wpdb->insert(
            $this->table_report_cards,
            array(
                'report_card_number' => $report_card_number,
                'student_id' => intval($student_id),
                'formation_id' => intval($formation_id),
                'session_id' => intval($session_id),
                'year' => intval($year),
                'general_average' => $averages['general_average'],
                'status' => 'draft',
                'generated_by' => get_current_user_id()
            ),
            array('%s', '%d', '%d', '%d', '%d', '%f', '%s', '%d')
        );
        
        if (!$result) {
            return false;
        }
        
        $report_card_id = $wpdb->insert_id;
        
        // Ajouter les détails du bulletin
        foreach ($averages['subjects'] as $subject) {
            $wpdb->insert(
                $this->table_report_card_details,
                array(
                    'report_card_id' => $report_card_id,
                    'exam_id' => 0, // Pas d'examen spécifique pour les moyennes
                    'subject_id' => intval($subject['subject_id']),
                    'subject_name' => $subject['subject_name'],
                    'theoretical_grade' => $subject['theoretical_average'],
                    'practical_grade' => $subject['practical_average'],
                    'average_grade' => $subject['average'],
                    'coefficient' => $subject['coefficient'],
                    'weighted_average' => $subject['weighted_average']
                ),
                array('%d', '%d', '%d', '%s', '%f', '%f', '%f', '%f', '%f')
            );
        }
        
        return $report_card_id;
    }
    
    /**
     * Calculer le classement d'un étudiant
     */
    public function calculate_student_ranking($student_id, $formation_id, $session_id, $year) {
        global $wpdb;
        
        // Récupérer tous les étudiants de la formation avec leurs moyennes générales
        $students = $wpdb->get_results($wpdb->prepare(
            "SELECT rc.student_id, rc.general_average, s.post_title as student_name
             FROM {$this->table_report_cards} rc
             LEFT JOIN {$wpdb->posts} s ON rc.student_id = s.ID
             WHERE rc.formation_id = %d AND rc.session_id = %d AND rc.year = %d
             AND rc.general_average IS NOT NULL
             ORDER BY rc.general_average DESC",
            intval($formation_id), intval($session_id), intval($year)
        ));
        
        if (empty($students)) {
            return null;
        }
        
        // Trouver le rang de l'étudiant
        $ranking = 1;
        foreach ($students as $student) {
            if ($student->student_id == $student_id) {
                return array(
                    'ranking' => $ranking,
                    'total_students' => count($students),
                    'general_average' => $student->general_average
                );
            }
            $ranking++;
        }
        
        return null;
    }
    
    /**
     * Générer des bulletins pour tous les étudiants d'une formation
     */
    public function generate_bulk_report_cards($formation_id, $session_id, $year) {
        global $wpdb;
        
        // Récupérer tous les étudiants de la formation
        $students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => 'formation',
                    'value' => $formation_id
                )
            )
        ));
        
        if (empty($students)) {
            return 0;
        }
        
        $generated_count = 0;
        
        foreach ($students as $student) {
            $report_card_id = $this->generate_report_card($student->ID, $formation_id, $session_id, $year);
            
            if ($report_card_id) {
                // Calculer et mettre à jour le classement
                $ranking_data = $this->calculate_student_ranking($student->ID, $formation_id, $session_id, $year);
                
                if ($ranking_data) {
                    $wpdb->update(
                        $this->table_report_cards,
                        array(
                            'ranking' => $ranking_data['ranking'],
                            'total_students' => $ranking_data['total_students']
                        ),
                        array('id' => $report_card_id),
                        array('%d', '%d'),
                        array('%d')
                    );
                }
                
                $generated_count++;
            }
        }
        
        return $generated_count;
    }
    
    /**
     * Générer le PDF d'un bulletin
     */
    public function generate_report_card_pdf($report_card_id) {
        global $wpdb;
        
        $report_card = $wpdb->get_row($wpdb->prepare(
            "SELECT rc.*, 
                    s.post_title as student_name,
                    sn.student_number,
                    f.post_title as formation_title,
                    es.session_name
             FROM {$this->table_report_cards} rc
             LEFT JOIN {$wpdb->posts} s ON rc.student_id = s.ID
             LEFT JOIN {$wpdb->prefix}student_numbers sn ON rc.student_id = sn.student_id
             LEFT JOIN {$wpdb->posts} f ON rc.formation_id = f.ID
             LEFT JOIN {$wpdb->prefix}exam_sessions es ON rc.session_id = es.id
             WHERE rc.id = %d",
            intval($report_card_id)
        ));
        
        if (!$report_card) {
            return false;
        }
        
        // Récupérer les détails du bulletin
        $details = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->table_report_card_details} WHERE report_card_id = %d ORDER BY subject_name",
            intval($report_card_id)
        ));
        
        return $this->generate_report_card_html($report_card, $details);
    }
    
    /**
     * Générer le HTML du bulletin
     */
    private function generate_report_card_html($report_card, $details) {
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bulletin de Notes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .logo { max-width: 150px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 10px; }
        .subtitle { font-size: 18px; color: #666; }
        .student-info { margin-bottom: 20px; }
        .info-row { margin-bottom: 10px; }
        .label { font-weight: bold; display: inline-block; width: 150px; }
        .value { display: inline-block; }
        .grades-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .grades-table th, .grades-table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        .grades-table th { background-color: #f5f5f5; font-weight: bold; }
        .summary { margin-top: 20px; padding: 15px; background-color: #f9f9f9; }
        .footer { margin-top: 50px; text-align: center; }
        .signature { margin-top: 30px; }
        .stamp { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <!-- Logo du centre -->
        </div>
        <div class="title">BULLETIN DE NOTES</div>
        <div class="subtitle">Centre de Formation</div>
    </div>
    
    <div class="student-info">
        <div class="info-row">
            <span class="label">Étudiant :</span>
            <span class="value">' . esc_html($report_card->student_name) . '</span>
        </div>
        <div class="info-row">
            <span class="label">Numéro d\'étudiant :</span>
            <span class="value">' . esc_html($report_card->student_number) . '</span>
        </div>
        <div class="info-row">
            <span class="label">Formation :</span>
            <span class="value">' . esc_html($report_card->formation_title) . '</span>
        </div>
        <div class="info-row">
            <span class="label">Session :</span>
            <span class="value">' . esc_html($report_card->session_name) . '</span>
        </div>
        <div class="info-row">
            <span class="label">Année :</span>
            <span class="value">' . esc_html($report_card->year) . '</span>
        </div>
    </div>
    
    <table class="grades-table">
        <thead>
            <tr>
                <th>Matière</th>
                <th>Note Théorique</th>
                <th>Note Pratique</th>
                <th>Moyenne</th>
                <th>Coefficient</th>
                <th>Moyenne Pondérée</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($details as $detail) {
            $html .= '<tr>
                <td>' . esc_html($detail->subject_name) . '</td>
                <td>' . ($detail->theoretical_grade !== null ? number_format($detail->theoretical_grade, 2) : '-') . '</td>
                <td>' . ($detail->practical_grade !== null ? number_format($detail->practical_grade, 2) : '-') . '</td>
                <td>' . ($detail->average_grade !== null ? number_format($detail->average_grade, 2) : '-') . '</td>
                <td>' . number_format($detail->coefficient, 2) . '</td>
                <td>' . ($detail->weighted_average !== null ? number_format($detail->weighted_average, 2) : '-') . '</td>
            </tr>';
        }
        
        $html .= '</tbody>
    </table>
    
    <div class="summary">
        <div class="info-row">
            <span class="label">Moyenne Générale :</span>
            <span class="value"><strong>' . ($report_card->general_average !== null ? number_format($report_card->general_average, 2) : '-') . '/20</strong></span>
        </div>';
        
        if ($report_card->ranking !== null) {
            $html .= '<div class="info-row">
                <span class="label">Classement :</span>
                <span class="value"><strong>' . $report_card->ranking . 'e/' . $report_card->total_students . '</strong></span>
            </div>';
        }
        
        $html .= '</div>
    
    <div class="footer">
        <div class="signature">
            <p>Signature du responsable :</p>
            <div style="border-top: 1px solid #333; width: 200px; margin: 20px auto;"></div>
        </div>
        <div class="stamp">
            <p>Cachet officiel</p>
        </div>
    </div>
</body>
</html>';
        
        return $html;
    }
    
    // ============================================================================
    // MÉTHODES AJAX
    // ============================================================================
    
    /**
     * AJAX: Générer un bulletin
     */
    public function ajax_generate_report_card() {
        if (!wp_verify_nonce($_POST['nonce'], 'report_card_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $session_id = isset($_POST['session_id']) ? intval($_POST['session_id']) : 0;
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        
        if (!$student_id || !$formation_id || !$session_id) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $report_card_id = $this->generate_report_card($student_id, $formation_id, $session_id, $year);
        
        if ($report_card_id) {
            wp_send_json_success(array(
                'message' => 'Bulletin généré avec succès',
                'report_card_id' => $report_card_id
            ));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la génération du bulletin'));
        }
    }
    
    /**
     * AJAX: Générer des bulletins en masse
     */
    public function ajax_generate_bulk_report_cards() {
        if (!wp_verify_nonce($_POST['nonce'], 'report_card_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $session_id = isset($_POST['session_id']) ? intval($_POST['session_id']) : 0;
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        
        if (!$formation_id || !$session_id) {
            wp_send_json_error(array('message' => 'Formation et session requises'));
        }
        
        $generated_count = $this->generate_bulk_report_cards($formation_id, $session_id, $year);
        
        if ($generated_count > 0) {
            wp_send_json_success(array(
                'message' => "{$generated_count} bulletins générés avec succès",
                'count' => $generated_count
            ));
        } else {
            wp_send_json_error(array('message' => 'Aucun bulletin généré. Vérifiez qu\'il y a des étudiants et des notes.'));
        }
    }
    
    /**
     * AJAX: Récupérer un bulletin
     */
    public function ajax_get_report_card() {
        if (!wp_verify_nonce($_POST['nonce'], 'report_card_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $report_card_id = isset($_POST['report_card_id']) ? intval($_POST['report_card_id']) : 0;
        
        if (!$report_card_id) {
            wp_send_json_error(array('message' => 'ID de bulletin invalide'));
        }
        
        global $wpdb;
        $report_card = $wpdb->get_row($wpdb->prepare(
            "SELECT rc.*, 
                    s.post_title as student_name,
                    f.post_title as formation_title,
                    es.session_name
             FROM {$this->table_report_cards} rc
             LEFT JOIN {$wpdb->posts} s ON rc.student_id = s.ID
             LEFT JOIN {$wpdb->posts} f ON rc.formation_id = f.ID
             LEFT JOIN {$wpdb->prefix}exam_sessions es ON rc.session_id = es.id
             WHERE rc.id = %d",
            $report_card_id
        ));
        
        if ($report_card) {
            wp_send_json_success(array('report_card' => $report_card));
        } else {
            wp_send_json_error(array('message' => 'Bulletin non trouvé'));
        }
    }
    
    /**
     * AJAX: Exporter un bulletin en PDF
     */
    public function ajax_export_report_card_pdf() {
        if (!wp_verify_nonce($_POST['nonce'], 'report_card_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $report_card_id = isset($_POST['report_card_id']) ? intval($_POST['report_card_id']) : 0;
        
        if (!$report_card_id) {
            wp_send_json_error(array('message' => 'ID de bulletin invalide'));
        }
        
        $html = $this->generate_report_card_pdf($report_card_id);
        
        if ($html) {
            wp_send_json_success(array('html' => $html));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la génération du PDF'));
        }
    }
    
    /**
     * AJAX: Récupérer le classement d'un étudiant
     */
    public function ajax_get_student_ranking() {
        if (!wp_verify_nonce($_POST['nonce'], 'report_card_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $session_id = isset($_POST['session_id']) ? intval($_POST['session_id']) : 0;
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        
        if (!$student_id || !$formation_id || !$session_id) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $ranking = $this->calculate_student_ranking($student_id, $formation_id, $session_id, $year);
        
        if ($ranking) {
            wp_send_json_success(array('ranking' => $ranking));
        } else {
            wp_send_json_error(array('message' => 'Classement non disponible'));
        }
    }
    
    /**
     * AJAX: Calculer les moyennes
     */
    public function ajax_calculate_averages() {
        if (!wp_verify_nonce($_POST['nonce'], 'report_card_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $session_id = isset($_POST['session_id']) ? intval($_POST['session_id']) : 0;
        $year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
        
        if (!$student_id || !$formation_id || !$session_id) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $averages = $this->calculate_student_averages($student_id, $formation_id, $session_id, $year);
        
        wp_send_json_success(array('averages' => $averages));
    }
}

// Initialiser le système de gestion des bulletins
global $exam_report_cards_system;
$exam_report_cards_system = new ExamReportCardsSystem();
?> 