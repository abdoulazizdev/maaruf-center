<?php
/**
 * Système de gestion des étudiants avec identifiants uniques et synchronisation WordPress
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

class StudentManagementSystem {
    
    private $student_number_prefix = 'ETU';
    private $current_year;
    private $student_number_format = '{PREFIX}{YEAR}{SEQUENCE}'; // Format par défaut
    
    public function __construct() {
        $this->current_year = date('Y');
        $this->init_hooks();
    }
    
    /**
     * Initialiser les hooks WordPress
     */
    public function init_hooks() {
        // Créer les tables nécessaires
        add_action('init', array($this, 'create_tables'));
        
        // Hooks pour la création/modification d'étudiants
        add_action('save_post', array($this, 'handle_student_save'), 10, 2);
        add_action('wp_insert_post', array($this, 'handle_student_insert'), 10, 2);
        
        // Hooks pour la synchronisation des comptes utilisateur
        add_action('wp_ajax_create_student_account', array($this, 'ajax_create_student_account'));
        add_action('wp_ajax_nopriv_create_student_account', array($this, 'ajax_create_student_account'));
        
        // Hooks pour la gestion des rôles
        add_action('init', array($this, 'add_student_role'));
        
        // Hooks pour les métadonnées personnalisées
        add_action('add_meta_boxes', array($this, 'add_student_meta_boxes'));
        add_action('save_post', array($this, 'save_student_meta_boxes'));
        
        // Hook pour la génération automatique du numéro d'étudiant
        add_action('wp_insert_post', array($this, 'generate_student_number'), 10, 2);
        
        // Hooks pour la synchronisation
        add_action('wp_ajax_sync_student_accounts', array($this, 'ajax_sync_student_accounts'));
        add_action('wp_ajax_regenerate_student_numbers', array($this, 'ajax_regenerate_student_numbers'));
        add_action('wp_ajax_update_student_number_format', array($this, 'ajax_update_student_number_format'));
    }
    
    /**
     * Créer les tables nécessaires
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table pour les numéros d'étudiants
        $table_student_numbers = $wpdb->prefix . 'student_numbers';
        $sql_student_numbers = "CREATE TABLE $table_student_numbers (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id bigint(20) NOT NULL,
            student_number varchar(20) NOT NULL,
            year int(4) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY student_number (student_number),
            UNIQUE KEY student_id (student_id)
        ) $charset_collate;";
        
        // Table pour les paiements
        $table_payments = $wpdb->prefix . 'student_payments';
        $sql_payments = "CREATE TABLE $table_payments (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id bigint(20) NOT NULL,
            formation_id bigint(20) NOT NULL,
            payment_month varchar(7) NOT NULL,
            amount decimal(10,2) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            payment_date datetime NULL,
            due_date date NOT NULL,
            notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY student_id (student_id),
            KEY formation_id (formation_id),
            KEY payment_month (payment_month),
            KEY status (status)
        ) $charset_collate;";
        
        // Table pour les comptes utilisateur liés
        $table_user_links = $wpdb->prefix . 'student_user_links';
        $sql_user_links = "CREATE TABLE $table_user_links (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            student_id bigint(20) NOT NULL,
            user_id bigint(20) NOT NULL,
            link_type varchar(20) NOT NULL DEFAULT 'student',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY student_id (student_id),
            UNIQUE KEY user_id (user_id),
            KEY link_type (link_type)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_student_numbers);
        dbDelta($sql_payments);
        dbDelta($sql_user_links);
    }
    
    /**
     * Ajouter le rôle étudiant
     */
    public function add_student_role() {
        if (!get_role('student')) {
            add_role('student', __('Étudiant', 'training-center'), array(
                'read' => true,
                'edit_posts' => false,
                'delete_posts' => false,
                'upload_files' => true,
                'view_student_dashboard' => true,
                'view_own_payments' => true,
                'view_own_absences' => true,
            ));
        }
    }
    
    /**
     * Générer un numéro d'étudiant unique
     */
    public function generate_student_number($post_id, $post) {
        if ($post->post_type !== 'etudiant' || $post->post_status === 'auto-draft') {
            return;
        }
        
        // Éviter la récursion infinie
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Vérifier si un numéro existe déjà
        $existing_number = $this->get_student_number($post_id);
        if ($existing_number) {
            return $existing_number;
        }
        
        // Obtenir l'ID de la formation
        $formation_id = get_post_meta($post_id, 'formation', true);
        
        // Générer le numéro d'étudiant avec le format personnalisé
        $student_number = $this->generate_custom_student_number($post_id, $formation_id);
        
        // Insérer dans la base de données
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_numbers';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'student_id' => $post_id,
                'student_number' => $student_number,
                'year' => $this->current_year
            ),
            array('%d', '%s', '%d')
        );
        
        if ($result) {
            // Mettre à jour les métadonnées du post
            update_post_meta($post_id, 'student_number', $student_number);
        }
        
        return $student_number;
    }
    
    /**
     * Obtenir le numéro d'étudiant
     */
    public function get_student_number($student_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_numbers';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT student_number FROM $table_name WHERE student_id = %d",
            $student_id
        ));
    }
    
    /**
     * Créer ou synchroniser un compte utilisateur WordPress
     */
    public function create_or_sync_user_account($student_id, $force_create = false) {
        $email = get_post_meta($student_id, 'email', true);
        if (!$email) {
            return false;
        }
        
        // Vérifier si un utilisateur existe déjà avec cet email
        $existing_user = get_user_by('email', $email);
        
        if ($existing_user && !$force_create) {
            // Lier l'utilisateur existant à l'étudiant
            $this->link_user_to_student($existing_user->ID, $student_id);
            return $existing_user->ID;
        }
        
        // Créer un nouvel utilisateur
        $first_name = get_post_meta($student_id, 'first_name', true);
        $last_name = get_post_meta($student_id, 'last_name', true);
        
        // Si les champs nom/prénom ne sont pas définis, utiliser le titre du post
        if (!$first_name || !$last_name) {
            $student_name = get_the_title($student_id);
            $name_parts = explode(' ', $student_name, 2);
            $first_name = $name_parts[0];
            $last_name = isset($name_parts[1]) ? $name_parts[1] : '';
        }
        
        // Générer un nom d'utilisateur unique
        $username = $this->generate_unique_username($first_name, $last_name, $email);
        
        // Générer un mot de passe temporaire
        $password = wp_generate_password(12, false);
        
        // Créer l'utilisateur
        $user_id = wp_create_user($username, $password, $email);
        
        if (is_wp_error($user_id)) {
            return false;
        }
        
        // Mettre à jour les informations utilisateur
        wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'display_name' => $first_name . ' ' . $last_name,
            'role' => 'student'
        ));
        
        // Lier l'utilisateur à l'étudiant
        $this->link_user_to_student($user_id, $student_id);
        
        // Envoyer un email de bienvenue avec les identifiants
        $this->send_welcome_email($user_id, $username, $password, $email);
        
        return $user_id;
    }
    
    /**
     * Générer un nom d'utilisateur unique
     */
    private function generate_unique_username($first_name, $last_name, $email) {
        $base_username = sanitize_user($first_name . '.' . $last_name);
        $username = $base_username;
        $counter = 1;
        
        while (username_exists($username)) {
            $username = $base_username . $counter;
            $counter++;
        }
        
        return $username;
    }
    
    /**
     * Lier un utilisateur à un étudiant
     */
    private function link_user_to_student($user_id, $student_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_user_links';
        
        $wpdb->replace(
            $table_name,
            array(
                'student_id' => $student_id,
                'user_id' => $user_id,
                'link_type' => 'student'
            ),
            array('%d', '%d', '%s')
        );
    }
    
    /**
     * Envoyer un email de bienvenue
     */
    private function send_welcome_email($user_id, $username, $password, $email) {
        $subject = sprintf(__('Bienvenue sur %s - Vos identifiants de connexion', 'training-center'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Bonjour,

Votre compte étudiant a été créé avec succès sur %s.

Vos identifiants de connexion :
- Nom d\'utilisateur : %s
- Mot de passe : %s

Vous pouvez vous connecter à l\'adresse : %s

Pour des raisons de sécurité, nous vous recommandons de changer votre mot de passe après votre première connexion.

Cordialement,
L\'équipe %s', 'training-center'),
            get_bloginfo('name'),
            $username,
            $password,
            wp_login_url(),
            get_bloginfo('name')
        );
        
        wp_mail($email, $subject, $message);
    }
    
    /**
     * Gérer la sauvegarde d'un étudiant
     */
    public function handle_student_save($post_id, $post) {
        if ($post->post_type !== 'etudiant' || wp_is_post_revision($post_id)) {
            return;
        }
        
        // Éviter la récursion infinie
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Vérifier si c'est une mise à jour automatique du titre
        if (isset($_POST['post_title']) && !isset($_POST['student_first_name']) && !isset($_POST['student_last_name'])) {
            return;
        }
        
        // Générer le numéro d'étudiant si nécessaire
        $this->generate_student_number($post_id, $post);
        
        // Créer ou synchroniser le compte utilisateur
        $email = get_post_meta($post_id, 'email', true);
        if ($email) {
            // Vérifier si un compte existe déjà
            $linked_user = $this->get_linked_user($post_id);
            if (!$linked_user) {
                $this->create_or_sync_user_account($post_id);
            }
        }
    }
    
    /**
     * Gérer l'insertion d'un étudiant
     */
    public function handle_student_insert($post_id, $post) {
        if ($post->post_type !== 'etudiant') {
            return;
        }
        
        // Générer le numéro d'étudiant
        $this->generate_student_number($post_id, $post);
    }
    
    /**
     * AJAX pour créer un compte étudiant
     */
    public function ajax_create_student_account() {
        if (!wp_verify_nonce($_POST['nonce'], 'student_account_nonce')) {
            wp_die('Erreur de sécurité');
        }
        
        $student_id = intval($_POST['student_id']);
        $force_create = isset($_POST['force_create']) ? boolval($_POST['force_create']) : false;
        
        $user_id = $this->create_or_sync_user_account($student_id, $force_create);
        
        if ($user_id) {
            wp_send_json_success(array(
                'user_id' => $user_id,
                'message' => __('Compte utilisateur créé avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de la création du compte utilisateur.', 'training-center')
            ));
        }
    }
    
    /**
     * Ajouter les métadonnées personnalisées pour les étudiants
     */
    public function add_student_meta_boxes() {
        add_meta_box(
            'student_account_info',
            __('Informations du Compte Utilisateur', 'training-center'),
            array($this, 'student_account_meta_box_callback'),
            'etudiant',
            'side',
            'high'
        );
        
        add_meta_box(
            'student_payment_info',
            __('Informations de Paiement', 'training-center'),
            array($this, 'student_payment_meta_box_callback'),
            'etudiant',
            'side',
            'default'
        );
    }
    
    /**
     * Callback pour la métadonnée du compte utilisateur
     */
    public function student_account_meta_box_callback($post) {
        $student_number = $this->get_student_number($post->ID);
        $email = get_post_meta($post->ID, 'email', true);
        $first_name = get_post_meta($post->ID, 'first_name', true);
        $last_name = get_post_meta($post->ID, 'last_name', true);
        
        echo '<table class="form-table">';
        
        // Prénom
        echo '<tr>';
        echo '<th><label for="student_first_name">' . __('Prénom *', 'training-center') . '</label></th>';
        echo '<td>';
        echo '<input type="text" id="student_first_name" name="student_first_name" value="' . esc_attr($first_name) . '" style="width: 100%;" required>';
        echo '</td>';
        echo '</tr>';
        
        // Nom
        echo '<tr>';
        echo '<th><label for="student_last_name">' . __('Nom *', 'training-center') . '</label></th>';
        echo '<td>';
        echo '<input type="text" id="student_last_name" name="student_last_name" value="' . esc_attr($last_name) . '" style="width: 100%;" required>';
        echo '</td>';
        echo '</tr>';
        
        // Numéro d'étudiant
        echo '<tr>';
        echo '<th><label for="student_number">' . __('Numéro d\'étudiant', 'training-center') . '</label></th>';
        echo '<td>';
        if ($student_number) {
            echo '<input type="text" id="student_number" name="student_number" value="' . esc_attr($student_number) . '" style="width: 100%; font-weight: bold; color: #1e88e5;">';
            echo '<br><small style="color: #666;">' . __('Format personnalisable', 'training-center') . '</small>';
        } else {
            echo '<input type="text" id="student_number" name="student_number" placeholder="' . __('Généré automatiquement', 'training-center') . '" style="width: 100%;">';
            echo '<br><small style="color: #666;">' . __('Format personnalisable', 'training-center') . '</small>';
        }
        echo '</td>';
        echo '</tr>';
        
        // Compte utilisateur lié
        $linked_user = $this->get_linked_user($post->ID);
        echo '<tr>';
        echo '<th><label>' . __('Compte utilisateur', 'training-center') . '</label></th>';
        echo '<td>';
        if ($linked_user) {
            echo '<a href="' . admin_url('user-edit.php?user_id=' . $linked_user->ID) . '">';
            echo esc_html($linked_user->user_login) . '</a>';
            echo '<br><small style="color: #666;">' . __('Compte actif', 'training-center') . '</small>';
        } else {
            echo '<em style="color: #999;">' . __('Aucun compte lié', 'training-center') . '</em>';
            if ($email) {
                echo '<br><button type="button" class="button button-small" onclick="createStudentAccount(' . $post->ID . ')">';
                echo __('Créer un compte', 'training-center') . '</button>';
            }
        }
        echo '</td>';
        echo '</tr>';
        
        echo '</table>';
        
        // JavaScript pour la création de compte
        if ($email && !$linked_user) {
            ?>
            <script>
            function createStudentAccount(studentId) {
                if (confirm('<?php _e('Créer un compte utilisateur pour cet étudiant ?', 'training-center'); ?>')) {
                    jQuery.post(ajaxurl, {
                        action: 'create_student_account',
                        student_id: studentId,
                        nonce: '<?php echo wp_create_nonce('student_account_nonce'); ?>'
                    }, function(response) {
                        if (response.success) {
                            alert(response.data.message);
                            location.reload();
                        } else {
                            alert(response.data.message);
                        }
                    });
                }
            }
            </script>
            <?php
        }
    }
    
    /**
     * Callback pour la métadonnée de paiement
     */
    public function student_payment_meta_box_callback($post) {
        $formation_id = get_post_meta($post->ID, 'formation', true);
        $formation = $formation_id ? get_post($formation_id) : null;
        
        echo '<table class="form-table">';
        
        if ($formation) {
            $price = get_post_meta($formation->ID, 'price', true);
            echo '<tr>';
            echo '<th><label>' . __('Formation', 'training-center') . '</label></th>';
            echo '<td><a href="' . get_edit_post_link($formation->ID) . '">' . $formation->post_title . '</a></td>';
            echo '</tr>';
            
            if ($price) {
                echo '<tr>';
                echo '<th><label>' . __('Prix', 'training-center') . '</label></th>';
                echo '<td><strong>' . esc_html($price) . ' €</strong></td>';
                echo '</tr>';
            }
            
            echo '<tr>';
            echo '<th><label>' . __('Gestion des paiements', 'training-center') . '</label></th>';
            echo '<td>';
            echo '<a href="' . admin_url('admin.php?page=training-center-payments&student=' . $post->ID) . '" class="button button-small">';
            echo __('Voir les paiements', 'training-center') . '</a>';
            echo '</td>';
            echo '</tr>';
        } else {
            echo '<tr><td colspan="2"><em style="color: #999;">' . __('Aucune formation assignée', 'training-center') . '</em></td></tr>';
        }
        
        echo '</table>';
    }
    
    /**
     * Sauvegarder les métadonnées personnalisées
     */
    public function save_student_meta_boxes($post_id) {
        if (get_post_type($post_id) !== 'etudiant') {
            return;
        }
        
        // Éviter la récursion infinie
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Vérifier si c'est une révision
        if (wp_is_post_revision($post_id)) {
            return;
        }
        
        // Sauvegarder les champs nom et prénom
        if (isset($_POST['student_first_name'])) {
            update_post_meta($post_id, 'first_name', sanitize_text_field($_POST['student_first_name']));
        }
        
        if (isset($_POST['student_last_name'])) {
            update_post_meta($post_id, 'last_name', sanitize_text_field($_POST['student_last_name']));
        }
        
        // Sauvegarder le numéro d'étudiant personnalisé
        if (isset($_POST['student_number']) && !empty($_POST['student_number'])) {
            $custom_number = sanitize_text_field($_POST['student_number']);
            $this->update_student_number($post_id, $custom_number);
        }
        
        // Mettre à jour le titre du post avec nom et prénom (sans déclencher les hooks)
        $first_name = get_post_meta($post_id, 'first_name', true);
        $last_name = get_post_meta($post_id, 'last_name', true);
        
        if ($first_name && $last_name) {
            $new_title = $first_name . ' ' . $last_name;
            $current_title = get_the_title($post_id);
            
            // Ne mettre à jour que si le titre a changé
            if ($new_title !== $current_title) {
                // Utiliser une requête directe pour éviter la récursion
                global $wpdb;
                $wpdb->update(
                    $wpdb->posts,
                    array(
                        'post_title' => $new_title,
                        'post_name' => sanitize_title($new_title)
                    ),
                    array('ID' => $post_id),
                    array('%s', '%s'),
                    array('%d')
                );
                
                // Nettoyer le cache
                clean_post_cache($post_id);
            }
        }
    }
    
    /**
     * Mettre à jour le numéro d'étudiant
     */
    public function update_student_number($student_id, $new_number) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_numbers';
        
        // Vérifier si le numéro existe déjà pour un autre étudiant
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT student_id FROM $table_name WHERE student_number = %s AND student_id != %d",
            $new_number, $student_id
        ));
        
        if ($existing) {
            return false; // Numéro déjà utilisé
        }
        
        // Mettre à jour ou insérer le numéro
        $result = $wpdb->replace(
            $table_name,
            array(
                'student_id' => $student_id,
                'student_number' => $new_number,
                'year' => $this->current_year
            ),
            array('%d', '%s', '%d')
        );
        
        if ($result) {
            update_post_meta($student_id, 'student_number', $new_number);
            return true;
        }
        
        return false;
    }
    
    /**
     * Obtenir l'utilisateur lié à un étudiant
     */
    public function get_linked_user($student_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_user_links';
        
        $user_id = $wpdb->get_var($wpdb->prepare(
            "SELECT user_id FROM $table_name WHERE student_id = %d",
            $student_id
        ));
        
        return $user_id ? get_user_by('ID', $user_id) : null;
    }
    
    /**
     * Obtenir l'étudiant lié à un utilisateur
     */
    public function get_linked_student($user_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_user_links';
        
        $student_id = $wpdb->get_var($wpdb->prepare(
            "SELECT student_id FROM $table_name WHERE user_id = %d",
            $user_id
        ));
        
        return $student_id ? get_post($student_id) : null;
    }
    
    /**
     * Obtenir le format des numéros d'étudiant
     */
    public function get_student_number_format() {
        return get_option('student_number_format', $this->student_number_format);
    }
    
    /**
     * Mettre à jour le format des numéros d'étudiant
     */
    public function update_student_number_format($format) {
        $valid_placeholders = array('{PREFIX}', '{YEAR}', '{SEQUENCE}', '{FORMATION}', '{RANDOM}');
        $format_upper = strtoupper($format);
        
        // Vérifier que le format contient au moins {PREFIX} et {SEQUENCE}
        if (strpos($format_upper, '{PREFIX}') === false || strpos($format_upper, '{SEQUENCE}') === false) {
            return false;
        }
        
        // Vérifier que tous les placeholders sont valides
        foreach ($valid_placeholders as $placeholder) {
            if (strpos($format_upper, $placeholder) !== false && !in_array($placeholder, $valid_placeholders)) {
                return false;
            }
        }
        
        update_option('student_number_format', $format);
        $this->student_number_format = $format;
        return true;
    }
    
    /**
     * Générer un numéro d'étudiant selon le format personnalisé
     */
    public function generate_custom_student_number($student_id, $formation_id = null) {
        global $wpdb;
        
        $format = $this->get_student_number_format();
        $number = $format;
        
        // Remplacer les placeholders
        $number = str_replace('{PREFIX}', $this->student_number_prefix, $number);
        $number = str_replace('{YEAR}', $this->current_year, $number);
        
        if (strpos($number, '{FORMATION}') !== false && $formation_id) {
            $formation = get_post($formation_id);
            $formation_code = get_post_meta($formation_id, 'formation_code', true);
            $formation_short = $formation_code ?: substr($formation->post_title, 0, 3);
            $number = str_replace('{FORMATION}', strtoupper($formation_short), $number);
        }
        
        if (strpos($number, '{RANDOM}') !== false) {
            $random = strtoupper(substr(md5(uniqid()), 0, 4));
            $number = str_replace('{RANDOM}', $random, $number);
        }
        
        // Générer le numéro de séquence
        $sequence = $this->get_next_sequence_number();
        $number = str_replace('{SEQUENCE}', sprintf('%04d', $sequence), $number);
        
        // Vérifier l'unicité
        $counter = 0;
        $original_number = $number;
        while ($this->student_number_exists($number)) {
            $counter++;
            $number = $original_number . '-' . $counter;
        }
        
        return $number;
    }
    
    /**
     * Vérifier si un numéro d'étudiant existe déjà
     */
    private function student_number_exists($number) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_numbers';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table_name WHERE student_number = %s",
            $number
        )) !== null;
    }
    
    /**
     * Obtenir le prochain numéro de séquence
     */
    private function get_next_sequence_number() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'student_numbers';
        
        $max_sequence = $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(CAST(SUBSTRING_INDEX(student_number, '-', -1) AS UNSIGNED)) 
             FROM $table_name 
             WHERE student_number LIKE %s",
            $this->student_number_prefix . $this->current_year . '%'
        ));
        
        return $max_sequence ? $max_sequence + 1 : 1;
    }
    
    /**
     * Régénérer les numéros d'étudiant
     */
    public function regenerate_student_numbers($formation_id = null, $force = false) {
        global $wpdb;
        
        $args = array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        );
        
        if ($formation_id) {
            $args['meta_query'] = array(
                array(
                    'key' => 'formation',
                    'value' => $formation_id,
                    'compare' => '='
                )
            );
        }
        
        $students = get_posts($args);
        $regenerated_count = 0;
        $error_count = 0;
        
        foreach ($students as $student) {
            $current_number = $this->get_student_number($student->ID);
            $formation_id = get_post_meta($student->ID, 'formation', true);
            
            if ($force || !$current_number) {
                $new_number = $this->generate_custom_student_number($student->ID, $formation_id);
                if ($this->update_student_number($student->ID, $new_number)) {
                    $regenerated_count++;
                } else {
                    $error_count++;
                }
            }
        }
        
        return array(
            'regenerated' => $regenerated_count,
            'errors' => $error_count
        );
    }
    
    /**
     * Synchroniser tous les étudiants existants (version améliorée)
     */
    public function sync_all_existing_students() {
        $students = get_posts(array(
            'post_type' => 'etudiant',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));
        
        $synced_count = 0;
        $error_count = 0;
        $skipped_count = 0;
        
        foreach ($students as $student) {
            $email = get_post_meta($student->ID, 'email', true);
            $first_name = get_post_meta($student->ID, 'first_name', true);
            $last_name = get_post_meta($student->ID, 'last_name', true);
            
            if (!$email) {
                $skipped_count++;
                continue;
            }
            
            $linked_user = $this->get_linked_user($student->ID);
            if (!$linked_user) {
                $user_id = $this->create_or_sync_user_account($student->ID);
                if ($user_id) {
                    $synced_count++;
                } else {
                    $error_count++;
                }
            } else {
                // Mettre à jour les informations de l'utilisateur existant
                $user_data = array(
                    'ID' => $linked_user->ID,
                    'first_name' => $first_name ?: '',
                    'last_name' => $last_name ?: '',
                    'display_name' => $student->post_title
                );
                
                if (wp_update_user($user_data)) {
                    $synced_count++;
                } else {
                    $error_count++;
                }
            }
        }
        
        return array(
            'synced' => $synced_count,
            'errors' => $error_count,
            'skipped' => $skipped_count
        );
    }
    
    /**
     * AJAX pour synchroniser les comptes étudiants
     */
    public function ajax_sync_student_accounts() {
        if (!wp_verify_nonce($_POST['nonce'], 'student_sync_nonce')) {
            wp_send_json_error(array('message' => __('Erreur de sécurité.', 'training-center')));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => __('Permissions insuffisantes.', 'training-center')));
        }
        
        $result = $this->sync_all_existing_students();
        
        wp_send_json_success(array(
            'message' => sprintf(
                __('Synchronisation terminée : %d comptes synchronisés, %d erreurs, %d ignorés.', 'training-center'),
                $result['synced'],
                $result['errors'],
                $result['skipped']
            ),
            'data' => $result
        ));
    }
    
    /**
     * AJAX pour régénérer les numéros d'étudiant
     */
    public function ajax_regenerate_student_numbers() {
        if (!wp_verify_nonce($_POST['nonce'], 'student_regenerate_nonce')) {
            wp_send_json_error(array('message' => __('Erreur de sécurité.', 'training-center')));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => __('Permissions insuffisantes.', 'training-center')));
        }
        
        $formation_id = isset($_POST['formation_id']) ? intval($_POST['formation_id']) : null;
        $force = isset($_POST['force']) ? (bool)$_POST['force'] : false;
        
        $result = $this->regenerate_student_numbers($formation_id, $force);
        
        $formation_name = $formation_id ? get_the_title($formation_id) : __('Toutes les formations', 'training-center');
        
        wp_send_json_success(array(
            'message' => sprintf(
                __('Régénération terminée pour %s : %d numéros régénérés, %d erreurs.', 'training-center'),
                $formation_name,
                $result['regenerated'],
                $result['errors']
            ),
            'data' => $result
        ));
    }
    
    /**
     * AJAX pour mettre à jour le format des numéros d'étudiant
     */
    public function ajax_update_student_number_format() {
        if (!wp_verify_nonce($_POST['nonce'], 'student_format_nonce')) {
            wp_send_json_error(array('message' => __('Erreur de sécurité.', 'training-center')));
        }
        
        if (!current_user_can('manage_students')) {
            wp_send_json_error(array('message' => __('Permissions insuffisantes.', 'training-center')));
        }
        
        $format = sanitize_text_field($_POST['format']);
        
        if ($this->update_student_number_format($format)) {
            wp_send_json_success(array(
                'message' => __('Format des numéros d\'étudiant mis à jour avec succès.', 'training-center')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Format invalide. Le format doit contenir au moins {PREFIX} et {SEQUENCE}.', 'training-center')
            ));
        }
    }
}

// Initialiser le système
new StudentManagementSystem(); 