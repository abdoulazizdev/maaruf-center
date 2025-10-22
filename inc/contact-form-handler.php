<?php
/**
 * Gestionnaire pour le formulaire de contact
 */

// Sécurité : empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

class Contact_Form_Handler {
    
    public function __construct() {
        // Hooks AJAX pour utilisateurs connectés et non connectés
        add_action('wp_ajax_contact_form_submit', array($this, 'handle_form_submission'));
        add_action('wp_ajax_nopriv_contact_form_submit', array($this, 'handle_form_submission'));
        
        // Fallback pour soumission sans AJAX
        add_action('init', array($this, 'handle_form_submission_fallback'));
    }
    
    /**
     * Traitement des soumissions de formulaire via AJAX
     */
    public function handle_form_submission() {
        // Debug
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('handle_form_submission called');
            error_log('POST data: ' . print_r($_POST, true));
        }
        
        // Vérification du nonce pour la sécurité
        if (!isset($_POST['contact_nonce']) || !wp_verify_nonce($_POST['contact_nonce'], 'contact_form_nonce')) {
            if (wp_doing_ajax()) {
                wp_send_json_error(array('message' => __('Erreur de sécurité. Veuillez réessayer.', 'textdomain')));
            } else {
                wp_die(__('Erreur de sécurité. Veuillez réessayer.', 'textdomain'));
            }
            return;
        }
        
        // Nettoyer et valider les données
        $name = sanitize_text_field($_POST['contact_name'] ?? '');
        $email = sanitize_email($_POST['contact_email'] ?? '');
        $phone = sanitize_text_field($_POST['contact_phone'] ?? '');
        $subject = sanitize_text_field($_POST['contact_subject'] ?? '');
        $message = sanitize_textarea_field($_POST['contact_message'] ?? '');
        
        // Validation des champs obligatoires
        $errors = array();
        
        if (empty($name)) {
            $errors[] = __('Le nom est obligatoire.', 'textdomain');
        }
        
        if (empty($email) || !is_email($email)) {
            $errors[] = __('Un email valide est obligatoire.', 'textdomain');
        }
        
        if (empty($subject)) {
            $errors[] = __('Le sujet est obligatoire.', 'textdomain');
        }
        
        if (empty($message)) {
            $errors[] = __('Le message est obligatoire.', 'textdomain');
        }
        
        // Vérifier si le téléphone est obligatoire
        if (get_contact_option('contact_form_phone_required', false) && empty($phone)) {
            $errors[] = __('Le numéro de téléphone est obligatoire.', 'textdomain');
        }
        
        // Si des erreurs existent, retourner l'erreur
        if (!empty($errors)) {
            if (wp_doing_ajax()) {
                wp_send_json_error(array('messages' => $errors));
            } else {
                wp_redirect(add_query_arg('contact_error', urlencode(implode(' ', $errors)), wp_get_referer()));
                exit;
            }
            return;
        }
        
        // Préparer l'email
        $to = get_contact_option('contact_form_recipient', get_option('admin_email'));
        $email_subject = sprintf(__('[%s] Nouveau message de contact: %s', 'textdomain'), get_bloginfo('name'), $subject);
        
        // Corps du message
        $email_body = sprintf(
            __("Nouveau message de contact reçu:\n\n" .
               "Nom: %s\n" .
               "Email: %s\n" .
               "Téléphone: %s\n" .
               "Sujet: %s\n\n" .
               "Message:\n%s\n\n" .
               "---\n" .
               "Envoyé depuis: %s\n" .
               "Date: %s", 'textdomain'),
            $name,
            $email,
            $phone ?: __('Non fourni', 'textdomain'),
            $subject,
            $message,
            home_url(),
            current_time('mysql')
        );
        
        // En-têtes de l'email
        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            sprintf('From: %s <%s>', $name, $email),
            sprintf('Reply-To: %s <%s>', $name, $email)
        );
        
        // Debug avant envoi
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Attempting to send email to: ' . $to);
            error_log('Email subject: ' . $email_subject);
        }
        
        // Envoyer l'email
        $mail_sent = wp_mail($to, $email_subject, $email_body, $headers);
        
        // Debug résultat envoi
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Mail sent result: ' . ($mail_sent ? 'SUCCESS' : 'FAILED'));
        }
        
        if ($mail_sent) {
            // Enregistrer dans la base de données (optionnel)
            $this->save_contact_submission($name, $email, $phone, $subject, $message);
            
            if (wp_doing_ajax()) {
                wp_send_json_success(array('message' => __('Message envoyé avec succès !', 'textdomain')));
            } else {
                wp_redirect(add_query_arg('contact_success', '1', wp_get_referer()));
                exit;
            }
        } else {
            if (wp_doing_ajax()) {
                wp_send_json_error(array('message' => __('Erreur lors de l\'envoi. Veuillez réessayer.', 'textdomain')));
            } else {
                wp_redirect(add_query_arg('contact_error', urlencode(__('Erreur lors de l\'envoi.', 'textdomain')), wp_get_referer()));
                exit;
            }
        }
    }
    
    /**
     * Traitement des soumissions sans AJAX (fallback)
     */
    public function handle_form_submission_fallback() {
        if (isset($_POST['contact_nonce']) && isset($_POST['action']) && $_POST['action'] === 'contact_form_submit') {
            $this->handle_form_submission();
        }
    }
    
    /**
     * Sauvegarder la soumission en base de données
     */
    private function save_contact_submission($name, $email, $phone, $subject, $message) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'contact_submissions';
        
        // Créer la table si elle n'existe pas
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name tinytext NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(20),
            subject varchar(200) NOT NULL,
            message text NOT NULL,
            submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
            ip_address varchar(45),
            user_agent text,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Insérer les données
        $result = $wpdb->insert(
            $table_name,
            array(
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'subject' => $subject,
                'message' => $message,
                'ip_address' => $this->get_user_ip(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Database insert result: ' . ($result ? 'SUCCESS' : 'FAILED'));
            if (!$result) {
                error_log('Database error: ' . $wpdb->last_error);
            }
        }
    }
    
    /**
     * Obtenir l'IP de l'utilisateur
     */
    private function get_user_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? '';
        }
    }
}

// Initialiser le gestionnaire de formulaire
new Contact_Form_Handler();