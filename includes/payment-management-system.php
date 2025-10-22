<?php
/**
 * Système de gestion des paiements mensuels pour les étudiants
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

class PaymentManagementSystem {
    
    public function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Hooks pour la gestion des paiements
        add_action('wp_ajax_add_payment', array($this, 'ajax_add_payment'));
        add_action('wp_ajax_update_payment', array($this, 'ajax_update_payment'));
        add_action('wp_ajax_update_payment_status', array($this, 'ajax_update_payment_status'));
        add_action('wp_ajax_delete_payment', array($this, 'ajax_delete_payment'));
        add_action('wp_ajax_generate_monthly_payments', array($this, 'ajax_generate_monthly_payments'));
        add_action('wp_ajax_generate_payments_by_formation', array($this, 'ajax_generate_payments_by_formation'));
        add_action('wp_ajax_send_payment_reminder', array($this, 'ajax_send_payment_reminder'));
        add_action('wp_ajax_send_bulk_reminders', array($this, 'ajax_send_bulk_reminders'));
        
        // Hooks pour les rappels automatiques
        add_action('wp_loaded', array($this, 'schedule_payment_reminders'));
        add_action('payment_reminder_cron', array($this, 'send_automatic_reminders'));
        
        // Hooks pour les métadonnées de formation
        add_action('add_meta_boxes', array($this, 'add_formation_payment_meta_boxes'));
        add_action('save_post', array($this, 'save_formation_payment_meta_boxes'));
    }
    
    /**
     * Ajouter un paiement
     */
    public function add_payment($student_id, $formation_id, $payment_month, $amount, $due_date, $notes = '') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        // Vérifier si un paiement existe déjà pour ce mois
        $existing_payment = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE student_id = %d AND formation_id = %d AND payment_month = %s",
            $student_id, $formation_id, $payment_month
        ));
        
        if ($existing_payment) {
            error_log("Payment already exists for student_id: $student_id, formation_id: $formation_id, month: $payment_month");
            return false; // Paiement déjà existant
        }
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'student_id' => $student_id,
                'formation_id' => $formation_id,
                'payment_month' => $payment_month,
                'amount' => $amount,
                'status' => 'pending',
                'due_date' => $due_date,
                'notes' => $notes,
                'created_at' => current_time('mysql')
            ),
            array('%d', '%d', '%s', '%f', '%s', '%s', '%s', '%s')
        );
        
        if ($result === false) {
            error_log("Failed to insert payment for student_id: $student_id, formation_id: $formation_id, month: $payment_month");
        }
        
        return $result ? $wpdb->insert_id : false;
    }
    
    /**
     * Mettre à jour un paiement
     */
    public function update_payment($payment_id, $student_id, $formation_id, $payment_month, $amount, $due_date, $status, $notes = '') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        // Vérifier si le paiement existe
        $existing_payment = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $payment_id
        ));
        
        if (!$existing_payment) {
            error_log("Payment not found for payment_id: $payment_id");
            return false;
        }
        
        // Vérifier si un autre paiement existe pour le même étudiant, formation et mois
        $duplicate_payment = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE student_id = %d AND formation_id = %d AND payment_month = %s AND id != %d",
            $student_id, $formation_id, $payment_month, $payment_id
        ));
        
        if ($duplicate_payment) {
            error_log("Duplicate payment exists for student_id: $student_id, formation_id: $formation_id, month: $payment_month");
            return false;
        }
        
        $result = $wpdb->update(
            $table_name,
            array(
                'student_id' => $student_id,
                'formation_id' => $formation_id,
                'payment_month' => $payment_month,
                'amount' => $amount,
                'due_date' => $due_date,
                'status' => $status,
                'notes' => $notes,
                'updated_at' => current_time('mysql')
            ),
            array('id' => $payment_id),
            array('%d', '%d', '%s', '%f', '%s', '%s', '%s'),
            array('%d')
        );
        
        if ($result === false) {
            error_log("Failed to update payment for payment_id: $payment_id");
        }
        
        return $result !== false;
    }
    
    /**
     * Mettre à jour le statut d'un paiement
     */
    public function update_payment_status($payment_id, $status, $payment_date = null) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        $data = array('status' => $status);
        if ($payment_date) {
            $data['payment_date'] = $payment_date;
        }
        
        $result = $wpdb->update(
            $table_name,
            $data,
            array('id' => $payment_id),
            array('%s'),
            array('%d')
        );
        
        if ($result === false) {
            error_log("Failed to update payment status for payment_id: $payment_id");
        }
        
        return $result;
    }
    
    /**
     * Supprimer un paiement
     */
    public function delete_payment($payment_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        $result = $wpdb->delete(
            $table_name,
            array('id' => $payment_id),
            array('%d')
        );
        
        if ($result === false) {
            error_log("Failed to delete payment for payment_id: $payment_id");
        }
        
        return $result;
    }
    
    /**
     * Obtenir les paiements d'un étudiant
     */
    public function get_student_payments($student_id, $formation_id = null, $year = null) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        $where_conditions = array('student_id = %d');
        $where_values = array($student_id);
        
        if ($formation_id) {
            $where_conditions[] = 'formation_id = %d';
            $where_values[] = $formation_id;
        }
        
        if ($year) {
            $where_conditions[] = 'payment_month LIKE %s';
            $where_values[] = $year . '-%';
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE $where_clause ORDER BY payment_month DESC, due_date ASC",
            $where_values
        ));
    }
    
    /**
     * Obtenir les statistiques de paiement d'un étudiant
     */
    public function get_student_payment_stats($student_id, $formation_id = null, $year = null) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        $where_conditions = array('student_id = %d');
        $where_values = array($student_id);
        
        if ($formation_id) {
            $where_conditions[] = 'formation_id = %d';
            $where_values[] = $formation_id;
        }
        
        if ($year) {
            $where_conditions[] = 'payment_month LIKE %s';
            $where_values[] = $year . '-%';
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $stats = $wpdb->get_row($wpdb->prepare(
            "SELECT 
                COUNT(*) as total_payments,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_payments,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_payments,
                SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_payments,
                SUM(amount) as total_amount,
                SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount,
                SUM(CASE WHEN status IN ('pending', 'overdue') THEN amount ELSE 0 END) as outstanding_amount
            FROM $table_name 
            WHERE $where_clause",
            $where_values
        ));
        
        return $stats;
    }
    
    /**
     * Générer les paiements mensuels pour un étudiant
     */
    public function generate_monthly_payments($student_id, $formation_id, $start_month, $end_month, $monthly_amount) {
        $current_month = $start_month;
        $payments_created = 0;
        
        // Valider le format des dates
        if (!strtotime($start_month) || !strtotime($end_month)) {
            error_log("Invalid date format: start_month=$start_month, end_month=$end_month");
            return $payments_created;
        }
        
        while ($current_month <= $end_month) {
            // Calculer la date d'échéance (15 du mois)
            $due_date = date('Y-m-d', strtotime($current_month . '-15'));
            
            // Ajouter le paiement
            $payment_id = $this->add_payment(
                $student_id,
                $formation_id,
                $current_month,
                $monthly_amount,
                $due_date
            );
            
            if ($payment_id) {
                $payments_created++;
                error_log("Payment created for student_id: $student_id, formation_id: $formation_id, month: $current_month");
            }
            
            // Passer au mois suivant
            $current_month = date('Y-m', strtotime($current_month . ' +1 month'));
        }
        
        return $payments_created;
    }
    
    /**
     * Générer les paiements pour tous les étudiants d'une formation
     */
    public function generate_payments_by_formation($formation_id, $start_month, $end_month, $monthly_amount) {
        global $wpdb;
        
        // Vérifier les permissions
        if (!current_user_can('manage_students')) {
            error_log("User does not have permission to generate payments for formation_id: $formation_id");
            return 0;
        }
        
        // Valider les entrées
        if (!$formation_id || !strtotime($start_month) || !strtotime($end_month) || $monthly_amount <= 0) {
            error_log("Invalid input parameters: formation_id=$formation_id, start_month=$start_month, end_month=$end_month, monthly_amount=$monthly_amount");
            return 0;
        }
        
        // Récupérer tous les étudiants inscrits à la formation
        $students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'meta_key' => 'formation',
            'meta_value' => $formation_id
        ));
        
        // Journaliser le nombre d'étudiants trouvés
        error_log("Found " . count($students) . " students for formation_id: $formation_id");
        
        if (empty($students)) {
            error_log("No students found for formation_id: $formation_id");
            return 0;
        }
        
        $payments_created = 0;
        
        // Générer les paiements pour chaque étudiant
        foreach ($students as $student) {
            $student_payments = $this->generate_monthly_payments(
                $student->ID,
                $formation_id,
                $start_month,
                $end_month,
                $monthly_amount
            );
            $payments_created += $student_payments;
            error_log("Created $student_payments payments for student_id: {$student->ID}");
        }
        
        error_log("Total payments created for formation_id: $formation_id: $payments_created");
        return $payments_created;
    }
    
    /**
     * Envoyer un rappel de paiement
     */
    public function send_payment_reminder($payment_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        $payment = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $payment_id
        ));
        
        if (!$payment) {
            error_log("Payment not found for payment_id: $payment_id");
            return false;
        }
        
        $student = get_post($payment->student_id);
        $formation = get_post($payment->formation_id);
        $email = get_post_meta($payment->student_id, 'email', true);
        
        if (!$email || !$student || !$formation) {
            error_log("Missing student, formation, or email for payment_id: $payment_id");
            return false;
        }
        
        $subject = sprintf(__('Rappel de paiement - %s', 'training-center'), $formation->post_title);
        
        $message = sprintf(
            __('Bonjour %s,

Ceci est un rappel concernant votre paiement pour la formation "%s".

Détails du paiement :
- Mois : %s
- Montant : %s €
- Date d\'échéance : %s
- Statut : %s

Veuillez effectuer votre paiement dans les plus brefs délais pour éviter tout retard dans votre formation.

Pour toute question, n\'hésitez pas à nous contacter.

Cordialement,
L\'équipe %s', 'training-center'),
            $student->post_title,
            $formation->post_title,
            date('F Y', strtotime($payment->payment_month . '-01')),
            number_format($payment->amount, 2),
            date('d/m/Y', strtotime($payment->due_date)),
            $this->get_payment_status_label($payment->status),
            get_bloginfo('name')
        );
        
        $result = wp_mail($email, $subject, $message);
        if (!$result) {
            error_log("Failed to send payment reminder for payment_id: $payment_id");
        }
        
        return $result;
    }
    
    /**
     * Obtenir le libellé d'un statut de paiement
     */
    public function get_payment_status_label($status) {
        $labels = array(
            'pending' => __('En attente', 'training-center'),
            'paid' => __('Payé', 'training-center'),
            'overdue' => __('En retard', 'training-center'),
            'cancelled' => __('Annulé', 'training-center')
        );
        
        return isset($labels[$status]) ? $labels[$status] : $status;
    }
    
    /**
     * Obtenir la couleur d'un statut de paiement
     */
    public function get_payment_status_color($status) {
        $colors = array(
            'pending' => '#ff9800',
            'paid' => '#4caf50',
            'overdue' => '#f44336',
            'cancelled' => '#9e9e9e'
        );
        
        return isset($colors[$status]) ? $colors[$status] : '#666';
    }
    
    /**
     * AJAX pour ajouter un paiement
     */
    public function ajax_add_payment() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_die('Erreur de sécurité');
        }
        
        $student_id = intval($_POST['student_id']);
        $formation_id = intval($_POST['formation_id']);
        $payment_month = sanitize_text_field($_POST['payment_month']);
        $amount = floatval($_POST['amount']);
        $due_date = sanitize_text_field($_POST['due_date']);
        $notes = sanitize_textarea_field($_POST['notes']);
        
        $payment_id = $this->add_payment($student_id, $formation_id, $payment_month, $amount, $due_date, $notes);
        
        if ($payment_id) {
            wp_send_json_success(array(
                'payment_id' => $payment_id,
                'message' => __('Paiement ajouté avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de l\'ajout du paiement.', 'training-center')
            ));
        }
    }
    
    /**
     * AJAX pour mettre à jour un paiement
     */
    public function ajax_update_payment() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_send_json_error(array(
                'message' => __('Erreur de sécurité : nonce invalide.', 'training-center')
            ));
            wp_die();
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array(
                'message' => __('Vous n\'avez pas les permissions nécessaires.', 'training-center')
            ));
            wp_die();
        }
        
        $payment_id = intval($_POST['payment_id']);
        $student_id = intval($_POST['student_id']);
        $formation_id = intval($_POST['formation_id']);
        $payment_month = sanitize_text_field($_POST['payment_month']);
        $amount = floatval($_POST['amount']);
        $due_date = sanitize_text_field($_POST['due_date']);
        $notes = sanitize_textarea_field($_POST['notes']);
        
        // Valider les entrées
        if (!$payment_id || !$student_id || !$formation_id || !strtotime($payment_month) || !strtotime($due_date) || $amount <= 0) {
            wp_send_json_error(array(
                'message' => __('Paramètres d\'entrée invalides.', 'training-center')
            ));
            wp_die();
        }
        
        $result = $this->update_payment($payment_id, $student_id, $formation_id, $payment_month, $amount, $due_date, $notes);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Paiement mis à jour avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de la mise à jour du paiement.', 'training-center')
            ));
        }
    }
    
    /**
     * AJAX pour mettre à jour le statut d'un paiement
     */
    public function ajax_update_payment_status() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_die('Erreur de sécurité');
        }
        
        $payment_id = intval($_POST['payment_id']);
        $status = sanitize_text_field($_POST['status']);
        $payment_date = isset($_POST['payment_date']) ? sanitize_text_field($_POST['payment_date']) : null;
        
        $result = $this->update_payment_status($payment_id, $status, $payment_date);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Statut mis à jour avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de la mise à jour du statut.', 'training-center')
            ));
        }
    }
    
    /**
     * AJAX pour supprimer un paiement
     */
    public function ajax_delete_payment() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_die('Erreur de sécurité');
        }
        
        $payment_id = intval($_POST['payment_id']);
        
        $result = $this->delete_payment($payment_id);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Paiement supprimé avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de la suppression du paiement.', 'training-center')
            ));
        }
    }
    
    /**
     * AJAX pour générer les paiements mensuels
     */
    public function ajax_generate_monthly_payments() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_die('Erreur de sécurité');
        }
        
        $student_id = intval($_POST['student_id']);
        $formation_id = intval($_POST['formation_id']);
        $start_month = sanitize_text_field($_POST['start_month']);
        $end_month = sanitize_text_field($_POST['end_month']);
        $monthly_amount = floatval($_POST['monthly_amount']);
        
        $payments_created = $this->generate_monthly_payments($student_id, $formation_id, $start_month, $end_month, $monthly_amount);
        
        wp_send_json_success(array(
            'payments_created' => $payments_created,
            'message' => sprintf(__('%d paiements générés avec succès.', 'training-center'), $payments_created)
        ));
    }
    
    /**
     * AJAX pour générer les paiements par formation
     */
    public function ajax_generate_payments_by_formation() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_send_json_error(array(
                'message' => __('Erreur de sécurité : nonce invalide.', 'training-center')
            ));
            wp_die();
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array(
                'message' => __('Vous n\'avez pas les permissions nécessaires.', 'training-center')
            ));
            wp_die();
        }
        
        $formation_id = intval($_POST['formation_id']);
        $start_month = sanitize_text_field($_POST['start_month']);
        $end_month = sanitize_text_field($_POST['end_month']);
        $monthly_amount = floatval($_POST['monthly_amount']);
        
        // Valider les entrées
        if (!$formation_id || !strtotime($start_month) || !strtotime($end_month) || $monthly_amount <= 0) {
            wp_send_json_error(array(
                'message' => __('Paramètres d\'entrée invalides.', 'training-center')
            ));
            wp_die();
        }
        
        $payments_created = $this->generate_payments_by_formation($formation_id, $start_month, $end_month, $monthly_amount);
        
        if ($payments_created > 0) {
            wp_send_json_success(array(
                'payments_created' => $payments_created,
                'message' => sprintf(__('%d paiements générés avec succès.', 'training-center'), $payments_created)
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Aucun paiement généré. Vérifiez si des étudiants sont inscrits à la formation.', 'training-center')
            ));
        }
    }
    
    /**
     * AJAX pour envoyer un rappel de paiement
     */
    public function ajax_send_payment_reminder() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_die('Erreur de sécurité');
        }
        
        $payment_id = intval($_POST['payment_id']);
        
        $result = $this->send_payment_reminder($payment_id);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Rappel envoyé avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de l\'envoi du rappel.', 'training-center')
            ));
        }
    }
    
   /**
     * AJAX pour envoyer des rappels en lot
     */
    public function ajax_send_bulk_reminders() {
        if (!wp_verify_nonce($_POST['nonce'], 'payment_nonce')) {
            wp_send_json_error(array(
                'message' => __('Erreur de sécurité : nonce invalide.', 'training-center')
            ));
            wp_die();
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        // Récupérer les filtres depuis la requête AJAX
        $student_filter = isset($_POST['student']) ? intval($_POST['student']) : '';
        $formation_filter = isset($_POST['formation']) ? intval($_POST['formation']) : '';
        $status_filter = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : '';
        $year_filter = isset($_POST['year']) ? sanitize_text_field($_POST['year']) : '';
        $month_filter = isset($_POST['month']) ? sanitize_text_field($_POST['month']) : '';
        $student_number_filter = isset($_POST['student_number']) ? sanitize_text_field($_POST['student_number']) : '';
        $student_name_filter = isset($_POST['student_name']) ? sanitize_text_field($_POST['student_name']) : '';
        
        // Construire la requête SQL avec les filtres
        $where_conditions = array("status IN ('pending', 'overdue')", 'due_date < CURDATE()');
        $where_values = array();
        
        if ($student_filter) {
            $where_conditions[] = 'student_id = %d';
            $where_values[] = $student_filter;
        }
        
        if ($formation_filter) {
            $where_conditions[] = 'formation_id = %d';
            $where_values[] = $formation_filter;
        }
        
        if ($status_filter) {
            $where_conditions[] = 'status = %s';
            $where_values[] = $status_filter;
        }
        
        if ($year_filter) {
            $where_conditions[] = 'payment_month LIKE %s';
            $where_values[] = $year_filter . '-%';
        }
        
        if ($month_filter) {
            $where_conditions[] = 'payment_month = %s';
            $where_values[] = $year_filter . '-' . $month_filter;
        }
        
        if ($student_number_filter) {
            $student_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT student_id FROM {$wpdb->prefix}student_numbers WHERE student_number LIKE %s",
                '%' . $wpdb->esc_like($student_number_filter) . '%'
            ));
            
            if (!empty($student_ids)) {
                $placeholders = implode(',', array_fill(0, count($student_ids), '%d'));
                $where_conditions[] = "student_id IN ($placeholders)";
                $where_values = array_merge($where_values, $student_ids);
            } else {
                $where_conditions[] = '1 = 0';
            }
        }
        
        if ($student_name_filter) {
            $student_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'etudiant' AND post_title LIKE %s",
                '%' . $wpdb->esc_like($student_name_filter) . '%'
            ));
            
            if (!empty($student_ids)) {
                $placeholders = implode(',', array_fill(0, count($student_ids), '%d'));
                $where_conditions[] = "student_id IN ($placeholders)";
                $where_values = array_merge($where_values, $student_ids);
            } else {
                $where_conditions[] = '1 = 0';
            }
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        // Obtenir les paiements correspondant aux filtres
        $overdue_payments = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name $where_clause",
            $where_values
        ));
        
        $sent_count = 0;
        $error_count = 0;
        
        foreach ($overdue_payments as $payment) {
            $result = $this->send_payment_reminder($payment->id);
            if ($result) {
                $sent_count++;
            } else {
                $error_count++;
            }
        }
        
        wp_send_json_success(array(
            'message' => sprintf(__('%d rappels envoyés avec succès. %d erreurs.', 'training-center'), $sent_count, $error_count)
        ));
    }
    
    /**
     * Programmer les rappels automatiques
     */
    public function schedule_payment_reminders() {
        if (!wp_next_scheduled('payment_reminder_cron')) {
            wp_schedule_event(time(), 'daily', 'payment_reminder_cron');
        }
    }
    
    /**
     * Envoyer les rappels automatiques
     */
    public function send_automatic_reminders() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_payments';
        
        // Obtenir les paiements en retard
        $overdue_payments = $wpdb->get_results(
            "SELECT * FROM $table_name 
            WHERE status = 'pending' 
            AND due_date < CURDATE() 
            AND due_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)"
        );
        
        foreach ($overdue_payments as $payment) {
            // Mettre à jour le statut en retard
            $this->update_payment_status($payment->id, 'overdue');
            
            // Envoyer le rappel
            $this->send_payment_reminder($payment->id);
        }
    }
    
    /**
     * Ajouter les métadonnées de paiement pour les formations
     */
    public function add_formation_payment_meta_boxes() {
        add_meta_box(
            'formation_payment_settings',
            __('Paramètres de Paiement', 'training-center'),
            array($this, 'formation_payment_meta_box_callback'),
            'formation',
            'side',
            'default'
        );
    }
    
    /**
     * Callback pour les métadonnées de paiement des formations
     */
    public function formation_payment_meta_box_callback($post) {
        $monthly_payment = get_post_meta($post->ID, 'monthly_payment', true);
        $payment_frequency = get_post_meta($post->ID, 'payment_frequency', true) ?: 'monthly';
        $payment_methods = get_post_meta($post->ID, 'payment_methods', true) ?: array();
        
        echo '<table class="form-table">';
        
        // Paiement mensuel
        echo '<tr>';
        echo '<th><label for="monthly_payment">' . __('Paiement mensuel (€)', 'training-center') . '</label></th>';
        echo '<td>';
        echo '<input type="number" id="monthly_payment" name="monthly_payment" value="' . esc_attr($monthly_payment) . '" step="0.01" style="width: 100%;">';
        echo '</td>';
        echo '</tr>';
        
        // Fréquence de paiement
        echo '<tr>';
        echo '<th><label for="payment_frequency">' . __('Fréquence de paiement', 'training-center') . '</label></th>';
        echo '<td>';
        echo '<select id="payment_frequency" name="payment_frequency" style="width: 100%;">';
        echo '<option value="monthly" ' . selected($payment_frequency, 'monthly', false) . '>' . __('Mensuel', 'training-center') . '</option>';
        echo '<option value="quarterly" ' . selected($payment_frequency, 'quarterly', false) . '>' . __('Trimestriel', 'training-center') . '</option>';
        echo '<option value="semester" ' . selected($payment_frequency, 'semester', false) . '>' . __('Semestriel', 'training-center') . '</option>';
        echo '<option value="yearly" ' . selected($payment_frequency, 'yearly', false) . '>' . __('Annuel', 'training-center') . '</option>';
        echo '</select>';
        echo '</td>';
        echo '</tr>';
        
        // Méthodes de paiement acceptées
        echo '<tr>';
        echo '<th><label>' . __('Méthodes de paiement', 'training-center') . '</label></th>';
        echo '<td>';
        $methods = array(
            'cash' => __('Espèces', 'training-center'),
            'check' => __('Chèque', 'training-center'),
            'bank_transfer' => __('Virement bancaire', 'training-center'),
            'card' => __('Carte bancaire', 'training-center'),
            'online' => __('Paiement en ligne', 'training-center')
        );
        
        foreach ($methods as $method => $label) {
            $checked = in_array($method, $payment_methods) ? 'checked' : '';
            echo '<label style="display: block; margin-bottom: 5px;">';
            echo '<input type="checkbox" name="payment_methods[]" value="' . esc_attr($method) . '" ' . $checked . '> ';
            echo esc_html($label);
            echo '</label>';
        }
        echo '</td>';
        echo '</tr>';
        
        echo '</table>';
    }
    
    /**
     * Sauvegarder les métadonnées de paiement des formations
     */
    public function save_formation_payment_meta_boxes($post_id) {
        if (get_post_type($post_id) !== 'formation') {
            return;
        }
        
        if (isset($_POST['monthly_payment'])) {
            update_post_meta($post_id, 'monthly_payment', floatval($_POST['monthly_payment']));
        }
        
        if (isset($_POST['payment_frequency'])) {
            update_post_meta($post_id, 'payment_frequency', sanitize_text_field($_POST['payment_frequency']));
        }
        
        if (isset($_POST['payment_methods']) && is_array($_POST['payment_methods'])) {
            update_post_meta($post_id, 'payment_methods', array_map('sanitize_text_field', $_POST['payment_methods']));
        }
    }
}

// Initialiser le système
new PaymentManagementSystem();