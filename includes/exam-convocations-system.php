<?php
/**
 * Module de Génération des Convocations
 * 
 * Ce module gère :
 * - Génération automatique des convocations
 * - Export PDF des convocations
 * - Envoi par email
 * - Gestion des templates
 */

class ExamConvocationsSystem {
    
    private $table_convocations;
    private $table_convocation_templates;
    
    public function __construct() {
        global $wpdb;
        $this->table_convocations = $wpdb->prefix . 'exam_convocations';
        $this->table_convocation_templates = $wpdb->prefix . 'exam_convocation_templates';
        
        $this->init_hooks();
        $this->create_tables();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks AJAX pour la gestion des convocations
        add_action('wp_ajax_generate_convocation', array($this, 'ajax_generate_convocation'));
        add_action('wp_ajax_generate_bulk_convocations', array($this, 'ajax_generate_bulk_convocations'));
        add_action('wp_ajax_get_convocation', array($this, 'ajax_get_convocation'));
        add_action('wp_ajax_export_convocation_pdf', array($this, 'ajax_export_convocation_pdf'));
        add_action('wp_ajax_send_convocation_email', array($this, 'ajax_send_convocation_email'));
        add_action('wp_ajax_get_convocation_templates', array($this, 'ajax_get_convocation_templates'));
        
        // Hook d'activation pour créer les tables
        add_action('after_switch_theme', array($this, 'create_tables'));
    }
    
    /**
     * Créer les tables de base de données
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table des convocations
        $sql_convocations = "CREATE TABLE {$this->table_convocations} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            convocation_number varchar(50) NOT NULL,
            exam_id mediumint(9) NOT NULL,
            student_id bigint(20) NOT NULL,
            formation_id bigint(20) NOT NULL,
            exam_date date NOT NULL,
            exam_time time NOT NULL,
            room varchar(100) NOT NULL,
            exam_type enum('theoretical', 'practical', 'both') NOT NULL,
            status enum('draft', 'sent', 'confirmed', 'cancelled') NOT NULL DEFAULT 'draft',
            sent_at datetime DEFAULT NULL,
            confirmed_at datetime DEFAULT NULL,
            pdf_path varchar(255) DEFAULT NULL,
            email_sent tinyint(1) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY convocation_number (convocation_number),
            KEY exam_id (exam_id),
            KEY student_id (student_id),
            KEY formation_id (formation_id),
            KEY status (status)
        ) $charset_collate;";
        
        // Table des templates de convocation
        $sql_templates = "CREATE TABLE {$this->table_convocation_templates} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            template_name varchar(100) NOT NULL,
            template_content longtext NOT NULL,
            is_default tinyint(1) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY is_default (is_default)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_convocations);
        dbDelta($sql_templates);
        
        // Créer un template par défaut
        $this->create_default_template();
    }
    
    /**
     * Créer un template de convocation par défaut
     */
    private function create_default_template() {
        global $wpdb;
        
        $existing_template = $wpdb->get_var(
            "SELECT id FROM {$this->table_convocation_templates} WHERE is_default = 1"
        );
        
        if (!$existing_template) {
            $default_template = $this->get_default_template_content();
            
            $wpdb->insert(
                $this->table_convocation_templates,
                array(
                    'template_name' => 'Template par défaut',
                    'template_content' => $default_template,
                    'is_default' => 1
                ),
                array('%s', '%s', '%d')
            );
        }
    }
    
    /**
     * Contenu du template par défaut
     */
    private function get_default_template_content() {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Convocation d\'Examen</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .logo { max-width: 150px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 10px; }
        .subtitle { font-size: 18px; color: #666; }
        .content { margin: 30px 0; }
        .student-info { margin-bottom: 20px; }
        .exam-info { margin-bottom: 20px; }
        .info-row { margin-bottom: 10px; }
        .label { font-weight: bold; display: inline-block; width: 150px; }
        .value { display: inline-block; }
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
        <div class="title">CONVOCATION D\'EXAMEN</div>
        <div class="subtitle">Centre de Formation</div>
    </div>
    
    <div class="content">
        <div class="student-info">
            <div class="info-row">
                <span class="label">Étudiant :</span>
                <span class="value">{{STUDENT_NAME}}</span>
            </div>
            <div class="info-row">
                <span class="label">Numéro d\'étudiant :</span>
                <span class="value">{{STUDENT_NUMBER}}</span>
            </div>
            <div class="info-row">
                <span class="label">Formation :</span>
                <span class="value">{{FORMATION_NAME}}</span>
            </div>
        </div>
        
        <div class="exam-info">
            <div class="info-row">
                <span class="label">Examen :</span>
                <span class="value">{{EXAM_TITLE}}</span>
            </div>
            <div class="info-row">
                <span class="label">Date :</span>
                <span class="value">{{EXAM_DATE}}</span>
            </div>
            <div class="info-row">
                <span class="label">Heure :</span>
                <span class="value">{{EXAM_TIME}}</span>
            </div>
            <div class="info-row">
                <span class="label">Salle :</span>
                <span class="value">{{ROOM}}</span>
            </div>
            <div class="info-row">
                <span class="label">Type :</span>
                <span class="value">{{EXAM_TYPE}}</span>
            </div>
            <div class="info-row">
                <span class="label">Durée :</span>
                <span class="value">{{DURATION}} minutes</span>
            </div>
        </div>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #333;">
            <strong>Instructions importantes :</strong>
            <ul>
                <li>Présentez-vous 15 minutes avant l\'heure de l\'examen</li>
                <li>Apportez votre pièce d\'identité</li>
                <li>Les calculatrices ne sont autorisées que si spécifié</li>
                <li>Les téléphones portables sont interdits</li>
            </ul>
        </div>
    </div>
    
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
    }
    
    /**
     * Générer un numéro de convocation unique
     */
    public function generate_convocation_number($exam_id, $student_id) {
        $prefix = 'CONV';
        $year = date('Y');
        $exam_id_padded = str_pad($exam_id, 4, '0', STR_PAD_LEFT);
        $student_id_padded = str_pad($student_id, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}{$year}{$exam_id_padded}{$student_id_padded}";
    }
    
    /**
     * Créer une convocation pour un étudiant
     */
    public function create_convocation($exam_id, $student_id) {
        global $wpdb;
        
        // Récupérer les informations de l'examen
        $exam = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exams WHERE id = %d",
            intval($exam_id)
        ));
        
        if (!$exam) {
            return false;
        }
        
        // Récupérer les informations de l'étudiant
        $student = get_post($student_id);
        if (!$student || $student->post_type !== 'etudiant') {
            return false;
        }
        
        // Récupérer le numéro d'étudiant
        $student_number = $wpdb->get_var($wpdb->prepare(
            "SELECT student_number FROM {$wpdb->prefix}student_numbers WHERE student_id = %d",
            intval($student_id)
        ));
        
        // Vérifier si la convocation existe déjà
        $existing_convocation = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$this->table_convocations} WHERE exam_id = %d AND student_id = %d",
            intval($exam_id), intval($student_id)
        ));
        
        if ($existing_convocation) {
            return $existing_convocation; // Retourner l'ID de la convocation existante
        }
        
        // Générer le numéro de convocation
        $convocation_number = $this->generate_convocation_number($exam_id, $student_id);
        
        // Créer la convocation
        $result = $wpdb->insert(
            $this->table_convocations,
            array(
                'convocation_number' => $convocation_number,
                'exam_id' => intval($exam_id),
                'student_id' => intval($student_id),
                'formation_id' => intval($exam->formation_id),
                'exam_date' => $exam->exam_date,
                'exam_time' => $exam->exam_time,
                'room' => $exam->room,
                'exam_type' => $exam->exam_type,
                'status' => 'draft'
            ),
            array('%s', '%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s')
        );
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    /**
     * Générer des convocations pour tous les étudiants d'une formation
     */
    public function generate_convocations_for_formation($formation_id, $session_id = null) {
        global $wpdb;
        
        // Récupérer les étudiants de la formation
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
        
        // Récupérer les examens de la formation et session
        $where_conditions = array("formation_id = %d");
        $where_values = array(intval($formation_id));
        
        if ($session_id) {
            $where_conditions[] = "session_id = %d";
            $where_values[] = intval($session_id);
        }
        
        $where_clause = "WHERE " . implode(" AND ", $where_conditions);
        
        $exams = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}exams {$where_clause}",
            $where_values
        ));
        
        if (empty($exams)) {
            return 0;
        }
        
        $convocation_count = 0;
        
        foreach ($exams as $exam) {
            foreach ($students as $student) {
                $convocation_id = $this->create_convocation($exam->id, $student->ID);
                if ($convocation_id) {
                    $convocation_count++;
                }
            }
        }
        
        return $convocation_count;
    }
    
    /**
     * Générer le PDF d'une convocation
     */
    public function generate_convocation_pdf($convocation_id) {
        global $wpdb;
        
        $convocation = $wpdb->get_row($wpdb->prepare(
            "SELECT c.*, 
                    e.exam_title,
                    e.duration,
                    f.post_title as formation_title,
                    s.post_title as student_name,
                    sn.student_number
             FROM {$this->table_convocations} c
             LEFT JOIN {$wpdb->prefix}exams e ON c.exam_id = e.id
             LEFT JOIN {$wpdb->posts} f ON c.formation_id = f.ID
             LEFT JOIN {$wpdb->posts} s ON c.student_id = s.ID
             LEFT JOIN {$wpdb->prefix}student_numbers sn ON c.student_id = sn.student_id
             WHERE c.id = %d",
            intval($convocation_id)
        ));
        
        if (!$convocation) {
            return false;
        }
        
        // Récupérer le template
        $template = $wpdb->get_var(
            "SELECT template_content FROM {$this->table_convocation_templates} WHERE is_default = 1"
        );
        
        if (!$template) {
            $template = $this->get_default_template_content();
        }
        
        // Remplacer les variables du template
        $html = $this->replace_template_variables($template, $convocation);
        
        return $html;
    }
    
    /**
     * Remplacer les variables du template
     */
    private function replace_template_variables($template, $convocation) {
        $replacements = array(
            '{{STUDENT_NAME}}' => $convocation->student_name,
            '{{STUDENT_NUMBER}}' => $convocation->student_number,
            '{{FORMATION_NAME}}' => $convocation->formation_title,
            '{{EXAM_TITLE}}' => $convocation->exam_title,
            '{{EXAM_DATE}}' => date('d/m/Y', strtotime($convocation->exam_date)),
            '{{EXAM_TIME}}' => date('H:i', strtotime($convocation->exam_time)),
            '{{ROOM}}' => $convocation->room,
            '{{EXAM_TYPE}}' => $this->get_exam_type_label($convocation->exam_type),
            '{{DURATION}}' => $convocation->duration
        );
        
        return str_replace(array_keys($replacements), array_values($replacements), $template);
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
    
    /**
     * Envoyer une convocation par email
     */
    public function send_convocation_email($convocation_id) {
        global $wpdb;
        
        $convocation = $wpdb->get_row($wpdb->prepare(
            "SELECT c.*, s.post_title as student_name
             FROM {$this->table_convocations} c
             LEFT JOIN {$wpdb->posts} s ON c.student_id = s.ID
             WHERE c.id = %d",
            intval($convocation_id)
        ));
        
        if (!$convocation) {
            return false;
        }
        
        // Récupérer l'email de l'étudiant
        $student_email = get_post_meta($convocation->student_id, 'email', true);
        
        if (!$student_email) {
            return false;
        }
        
        // Générer le contenu de l'email
        $subject = 'Convocation d\'examen - ' . $convocation->exam_title;
        $message = $this->generate_email_content($convocation);
        
        // Envoyer l'email
        $headers = array('Content-Type: text/html; charset=UTF-8');
        $sent = wp_mail($student_email, $subject, $message, $headers);
        
        if ($sent) {
            // Mettre à jour le statut
            $wpdb->update(
                $this->table_convocations,
                array(
                    'email_sent' => 1,
                    'sent_at' => current_time('mysql'),
                    'status' => 'sent'
                ),
                array('id' => $convocation_id),
                array('%d', '%s', '%s'),
                array('%d')
            );
        }
        
        return $sent;
    }
    
    /**
     * Générer le contenu de l'email
     */
    private function generate_email_content($convocation) {
        return "
        <html>
        <body>
            <h2>Convocation d'examen</h2>
            <p>Bonjour {$convocation->student_name},</p>
            <p>Vous êtes convoqué(e) à l'examen suivant :</p>
            <ul>
                <li><strong>Examen :</strong> {$convocation->exam_title}</li>
                <li><strong>Date :</strong> " . date('d/m/Y', strtotime($convocation->exam_date)) . "</li>
                <li><strong>Heure :</strong> " . date('H:i', strtotime($convocation->exam_time)) . "</li>
                <li><strong>Salle :</strong> {$convocation->room}</li>
                <li><strong>Type :</strong> " . $this->get_exam_type_label($convocation->exam_type) . "</li>
            </ul>
            <p><strong>Instructions importantes :</strong></p>
            <ul>
                <li>Présentez-vous 15 minutes avant l'heure de l'examen</li>
                <li>Apportez votre pièce d'identité</li>
                <li>Les calculatrices ne sont autorisées que si spécifié</li>
                <li>Les téléphones portables sont interdits</li>
            </ul>
            <p>Cordialement,<br>L'équipe du Centre de Formation</p>
        </body>
        </html>";
    }
    
    // ============================================================================
    // MÉTHODES AJAX
    // ============================================================================
    
    /**
     * AJAX: Générer une convocation
     */
    public function ajax_generate_convocation() {
        if (!wp_verify_nonce($_POST['nonce'], 'convocation_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
        $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
        
        if (!$exam_id || !$student_id) {
            wp_send_json_error(array('message' => 'Données invalides'));
        }
        
        $convocation_id = $this->create_convocation($exam_id, $student_id);
        
        if ($convocation_id) {
            wp_send_json_success(array(
                'message' => 'Convocation générée avec succès',
                'convocation_id' => $convocation_id
            ));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la génération de la convocation'));
        }
    }
    
    /**
     * AJAX: Générer des convocations en masse
     */
    public function ajax_generate_bulk_convocations() {
        if (!wp_verify_nonce($_POST['nonce'], 'convocation_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : 0;
        $session_id = isset($_POST['session_id']) ? intval($_POST['session_id']) : null;
        
        if (!$formation_id) {
            wp_send_json_error(array('message' => 'Formation requise'));
        }
        
        $convocation_count = $this->generate_convocations_for_formation($formation_id, $session_id);
        
        if ($convocation_count > 0) {
            wp_send_json_success(array(
                'message' => "{$convocation_count} convocations générées avec succès",
                'count' => $convocation_count
            ));
        } else {
            wp_send_json_error(array('message' => 'Aucune convocation générée. Vérifiez qu\'il y a des étudiants et des examens.'));
        }
    }
    
    /**
     * AJAX: Récupérer une convocation
     */
    public function ajax_get_convocation() {
        if (!wp_verify_nonce($_POST['nonce'], 'convocation_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $convocation_id = isset($_POST['convocation_id']) ? intval($_POST['convocation_id']) : 0;
        
        if (!$convocation_id) {
            wp_send_json_error(array('message' => 'ID de convocation invalide'));
        }
        
        global $wpdb;
        $convocation = $wpdb->get_row($wpdb->prepare(
            "SELECT c.*, 
                    e.exam_title,
                    f.post_title as formation_title,
                    s.post_title as student_name,
                    sn.student_number
             FROM {$this->table_convocations} c
             LEFT JOIN {$wpdb->prefix}exams e ON c.exam_id = e.id
             LEFT JOIN {$wpdb->posts} f ON c.formation_id = f.ID
             LEFT JOIN {$wpdb->posts} s ON c.student_id = s.ID
             LEFT JOIN {$wpdb->prefix}student_numbers sn ON c.student_id = sn.student_id
             WHERE c.id = %d",
            $convocation_id
        ));
        
        if ($convocation) {
            wp_send_json_success(array('convocation' => $convocation));
        } else {
            wp_send_json_error(array('message' => 'Convocation non trouvée'));
        }
    }
    
    /**
     * AJAX: Exporter une convocation en PDF
     */
    public function ajax_export_convocation_pdf() {
        if (!wp_verify_nonce($_POST['nonce'], 'convocation_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        $convocation_id = isset($_POST['convocation_id']) ? intval($_POST['convocation_id']) : 0;
        
        if (!$convocation_id) {
            wp_send_json_error(array('message' => 'ID de convocation invalide'));
        }
        
        $html = $this->generate_convocation_pdf($convocation_id);
        
        if ($html) {
            wp_send_json_success(array('html' => $html));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de la génération du PDF'));
        }
    }
    
    /**
     * AJAX: Envoyer une convocation par email
     */
    public function ajax_send_convocation_email() {
        if (!wp_verify_nonce($_POST['nonce'], 'convocation_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => 'Permissions insuffisantes'));
        }
        
        $convocation_id = isset($_POST['convocation_id']) ? intval($_POST['convocation_id']) : 0;
        
        if (!$convocation_id) {
            wp_send_json_error(array('message' => 'ID de convocation invalide'));
        }
        
        $sent = $this->send_convocation_email($convocation_id);
        
        if ($sent) {
            wp_send_json_success(array('message' => 'Convocation envoyée par email avec succès'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de l\'envoi de l\'email'));
        }
    }
    
    /**
     * AJAX: Récupérer les templates de convocation
     */
    public function ajax_get_convocation_templates() {
        if (!wp_verify_nonce($_POST['nonce'], 'convocation_nonce')) {
            wp_send_json_error(array('message' => 'Sécurité invalide'));
        }
        
        global $wpdb;
        $templates = $wpdb->get_results(
            "SELECT * FROM {$this->table_convocation_templates} ORDER BY is_default DESC, template_name ASC"
        );
        
        wp_send_json_success(array('templates' => $templates));
    }
}

// Initialiser le système de gestion des convocations
global $exam_convocations_system;
$exam_convocations_system = new ExamConvocationsSystem();
?> 