<?php
/**
 * Page de gestion des paiements mensuels des étudiants
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Inclure le système de gestion des paiements
require_once get_template_directory() . '/includes/payment-management-system.php';
$payment_system = new PaymentManagementSystem();

// Ajouter les hooks AJAX pour les rappels
add_action('wp_ajax_send_payment_reminder', array($payment_system, 'ajax_send_payment_reminder'));
add_action('wp_ajax_send_bulk_reminders', array($payment_system, 'ajax_send_bulk_reminders'));

// Traitement de l'export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    export_payments_csv();
    exit;
}

// Traitement des actions en masse
if (isset($_POST['doaction']) || isset($_POST['doaction2'])) {
    if (wp_verify_nonce($_POST['_wpnonce'], 'bulk_payment_action')) {
        $bulk_action = isset($_POST['doaction']) ? sanitize_text_field($_POST['bulk_action']) : sanitize_text_field($_POST['bulk_action2']);
        $payment_ids = isset($_POST['payment_ids']) ? array_map('intval', $_POST['payment_ids']) : array();
        
        if (!empty($payment_ids) && $bulk_action !== '-1') {
            $success_count = 0;
            $error_count = 0;
            
            switch ($bulk_action) {
                case 'mark_paid':
                    foreach ($payment_ids as $payment_id) {
                        $result = $payment_system->update_payment_status($payment_id, 'paid', current_time('mysql'));
                        if ($result) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    }
                    if ($success_count > 0) {
                        echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements marqués comme payés avec succès.', 'training-center'), $success_count) . '</p></div>';
                    }
                    if ($error_count > 0) {
                        echo '<div class="notice notice-error"><p>' . sprintf(__('%d erreurs lors de la mise à jour.', 'training-center'), $error_count) . '</p></div>';
                    }
                    break;
                    
                case 'mark_pending':
                    foreach ($payment_ids as $payment_id) {
                        $result = $payment_system->update_payment_status($payment_id, 'pending', null);
                        if ($result) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    }
                    if ($success_count > 0) {
                        echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements marqués en attente avec succès.', 'training-center'), $success_count) . '</p></div>';
                    }
                    if ($error_count > 0) {
                        echo '<div class="notice notice-error"><p>' . sprintf(__('%d erreurs lors de la mise à jour.', 'training-center'), $error_count) . '</p></div>';
                    }
                    break;
                    
                case 'mark_overdue':
                    foreach ($payment_ids as $payment_id) {
                        $result = $payment_system->update_payment_status($payment_id, 'overdue', null);
                        if ($result) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    }
                    if ($success_count > 0) {
                        echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements marqués en retard avec succès.', 'training-center'), $success_count) . '</p></div>';
                    }
                    if ($error_count > 0) {
                        echo '<div class="notice notice-error"><p>' . sprintf(__('%d erreurs lors de la mise à jour.', 'training-center'), $error_count) . '</p></div>';
                    }
                    break;
                    
                case 'mark_cancelled':
                    foreach ($payment_ids as $payment_id) {
                        $result = $payment_system->update_payment_status($payment_id, 'cancelled', null);
                        if ($result) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    }
                    if ($success_count > 0) {
                        echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements marqués comme annulés avec succès.', 'training-center'), $success_count) . '</p></div>';
                    }
                    if ($error_count > 0) {
                        echo '<div class="notice notice-error"><p>' . sprintf(__('%d erreurs lors de la mise à jour.', 'training-center'), $error_count) . '</p></div>';
                    }
                    break;
                    
                case 'delete':
                    foreach ($payment_ids as $payment_id) {
                        $result = $payment_system->delete_payment($payment_id);
                        if ($result) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    }
                    if ($success_count > 0) {
                        echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements supprimés avec succès.', 'training-center'), $success_count) . '</p></div>';
                    }
                    if ($error_count > 0) {
                        echo '<div class="notice notice-error"><p>' . sprintf(__('%d erreurs lors de la suppression.', 'training-center'), $error_count) . '</p></div>';
                    }
                    break;
                    
                case 'send_reminders':
                    foreach ($payment_ids as $payment_id) {
                        $result = $payment_system->send_payment_reminder($payment_id);
                        if ($result) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    }
                    if ($success_count > 0) {
                        echo '<div class="notice notice-success"><p>' . sprintf(__('%d rappels envoyés avec succès.', 'training-center'), $success_count) . '</p></div>';
                    }
                    if ($error_count > 0) {
                        echo '<div class="notice notice-error"><p>' . sprintf(__('%d erreurs lors de l\'envoi des rappels.', 'training-center'), $error_count) . '</p></div>';
                    }
                    break;
            }
        } else {
            echo '<div class="notice notice-warning"><p>' . __('Veuillez sélectionner au moins un paiement et une action.', 'training-center') . '</p></div>';
        }
    }
}

// Traitement des actions
if (isset($_POST['action'])) {
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'add_payment':
            if (wp_verify_nonce($_POST['_wpnonce'], 'payment_action')) {
                $student_id = intval($_POST['student_id']);
                $formation_id = intval($_POST['formation_id']);
                $payment_month = sanitize_text_field($_POST['payment_month']);
                $amount = floatval($_POST['amount']);
                $due_date = sanitize_text_field($_POST['due_date']);
                $notes = sanitize_textarea_field($_POST['notes']);
                
                $payment_id = $payment_system->add_payment($student_id, $formation_id, $payment_month, $amount, $due_date, $notes);
                if ($payment_id) {
                    echo '<div class="notice notice-success"><p>' . __('Paiement ajouté avec succès.', 'training-center') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Erreur lors de l\'ajout du paiement.', 'training-center') . '</p></div>';
                }
            }
            break;
            
        case 'update_payment':
            if (wp_verify_nonce($_POST['_wpnonce'], 'payment_action')) {
                $payment_id = intval($_POST['payment_id']);
                $student_id = intval($_POST['student_id']);
                $formation_id = intval($_POST['formation_id']);
                $payment_month = sanitize_text_field($_POST['payment_month']);
                $amount = floatval($_POST['amount']);
                $due_date = sanitize_text_field($_POST['due_date']);
                $status = sanitize_text_field($_POST['status']);
                $payment_date = isset($_POST['payment_date']) ? sanitize_text_field($_POST['payment_date']) : null;
                $notes = sanitize_textarea_field($_POST['notes']);
                
                $result = $payment_system->update_payment($payment_id, $student_id, $formation_id, $payment_month, $amount, $due_date, $status, $payment_date, $notes);
                if ($result) {
                    echo '<div class="notice notice-success"><p>' . __('Paiement mis à jour avec succès.', 'training-center') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Erreur lors de la mise à jour du paiement.', 'training-center') . '</p></div>';
                }
            }
            break;
            
        case 'update_status':
            if (wp_verify_nonce($_POST['_wpnonce'], 'payment_action')) {
                $payment_id = intval($_POST['payment_id']);
                $status = sanitize_text_field($_POST['status']);
                $payment_date = isset($_POST['payment_date']) ? sanitize_text_field($_POST['payment_date']) : null;
                
                $result = $payment_system->update_payment_status($payment_id, $status, $payment_date);
                if ($result) {
                    echo '<div class="notice notice-success"><p>' . __('Statut mis à jour avec succès.', 'training-center') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Erreur lors de la mise à jour du statut.', 'training-center') . '</p></div>';
                }
            }
            break;
            
        case 'delete_payment':
            if (wp_verify_nonce($_POST['_wpnonce'], 'payment_action')) {
                $payment_id = intval($_POST['payment_id']);
                $result = $payment_system->delete_payment($payment_id);
                if ($result) {
                    echo '<div class="notice notice-success"><p>' . __('Paiement supprimé avec succès.', 'training-center') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Erreur lors de la suppression du paiement.', 'training-center') . '</p></div>';
                }
            }
            break;
            
        case 'generate_monthly':
            if (wp_verify_nonce($_POST['_wpnonce'], 'payment_action')) {
                $student_id = intval($_POST['student_id']);
                $formation_id = intval($_POST['formation_id']);
                $start_month = sanitize_text_field($_POST['start_month']);
                $end_month = sanitize_text_field($_POST['end_month']);
                $monthly_amount = floatval($_POST['monthly_amount']);
                
                $payments_created = $payment_system->generate_monthly_payments($student_id, $formation_id, $start_month, $end_month, $monthly_amount);
                echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements générés avec succès.', 'training-center'), $payments_created) . '</p></div>';
            }
            break;
            
        case 'generate_by_formation':
            if (wp_verify_nonce($_POST['_wpnonce'], 'payment_action')) {
                $formation_id = intval($_POST['formation_id']);
                $start_month = sanitize_text_field($_POST['start_month']);
                $end_month = sanitize_text_field($_POST['end_month']);
                $monthly_amount = floatval($_POST['monthly_amount']);
                
                $payments_created = $payment_system->generate_payments_by_formation($formation_id, $start_month, $end_month, $monthly_amount);
                echo '<div class="notice notice-success"><p>' . sprintf(__('%d paiements générés avec succès.', 'training-center'), $payments_created) . '</p></div>';
            }
            break;
    }
}

// Paramètres de filtrage et pagination
$student_filter = isset($_GET['student']) ? intval($_GET['student']) : '';
$formation_filter = isset($_GET['formation']) ? intval($_GET['formation']) : '';
$status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
$year_filter = isset($_GET['year']) ? sanitize_text_field($_GET['year']) : date('Y');
$month_filter = isset($_GET['month']) ? sanitize_text_field($_GET['month']) : '';
$student_number_filter = isset($_GET['student_number']) ? sanitize_text_field($_GET['student_number']) : '';
$student_name_filter = isset($_GET['student_name']) ? sanitize_text_field($_GET['student_name']) : '';

// Paramètres de pagination WordPress standard
$per_page = 20; // Nombre d'éléments par page
$current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$offset = ($current_page - 1) * $per_page;

// Récupérer les données
$students = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => -1));
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));

// Statistiques globales
global $wpdb;
$table_name = $wpdb->prefix . 'student_payments';

$global_stats = $wpdb->get_row("
    SELECT 
        COUNT(*) as total_payments,
        SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_payments,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_payments,
        SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_payments,
        SUM(amount) as total_amount,
        SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount,
        SUM(CASE WHEN status IN ('pending', 'overdue') THEN amount ELSE 0 END) as outstanding_amount
    FROM $table_name
");

// Récupérer les paiements selon les filtres
$where_conditions = array();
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

// Recherche par numéro d'étudiant
if ($student_number_filter) {
    global $wpdb;
    $student_management = new StudentManagementSystem();
    $student_ids = $wpdb->get_col($wpdb->prepare(
        "SELECT student_id FROM {$wpdb->prefix}student_numbers WHERE student_number LIKE %s",
        '%' . $wpdb->esc_like($student_number_filter) . '%'
    ));
    
    if (!empty($student_ids)) {
        $placeholders = implode(',', array_fill(0, count($student_ids), '%d'));
        $where_conditions[] = "student_id IN ($placeholders)";
        $where_values = array_merge($where_values, $student_ids);
    } else {
        // Si aucun étudiant trouvé, retourner un résultat vide
        $where_conditions[] = '1 = 0';
    }
}

// Recherche par nom d'étudiant
if ($student_name_filter) {
    global $wpdb;
    $student_ids = $wpdb->get_col($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'etudiant' AND post_title LIKE %s",
        '%' . $wpdb->esc_like($student_name_filter) . '%'
    ));
    
    if (!empty($student_ids)) {
        $placeholders = implode(',', array_fill(0, count($student_ids), '%d'));
        $where_conditions[] = "student_id IN ($placeholders)";
        $where_values = array_merge($where_values, $student_ids);
    } else {
        // Si aucun étudiant trouvé, retourner un résultat vide
        $where_conditions[] = '1 = 0';
    }
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Compter le nombre total de paiements pour la pagination
$total_payments = $wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM $table_name $where_clause",
    $where_values
));

// Récupérer les paiements avec pagination
$payments = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM $table_name $where_clause ORDER BY payment_month DESC, due_date ASC LIMIT %d OFFSET %d",
    array_merge($where_values, array($per_page, $offset))
));

// Calculer le nombre total de pages
$total_pages = ceil($total_payments / $per_page);
?>

<div class="wrap">
    <h1><span class="dashicons dashicons-money-alt"></span> <?php _e('Gestion des Paiements', 'training-center'); ?></h1>

    <!-- Statistiques globales -->
    <div class="payment-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0;">
        <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #1e88e5;"><?php echo $global_stats->total_payments; ?></div>
            <div style="font-size: 14px; color: #666;"><?php _e('Total Paiements', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #4caf50;"><?php echo $global_stats->paid_payments; ?></div>
            <div style="font-size: 14px; color: #666;"><?php _e('Payés', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #ff9800;"><?php echo $global_stats->pending_payments; ?></div>
            <div style="font-size: 14px; color: #666;"><?php _e('En attente', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #f44336;"><?php echo $global_stats->overdue_payments; ?></div>
            <div style="font-size: 14px; color: #666;"><?php _e('En retard', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #9c27b0;">
                <?php echo number_format($global_stats->total_amount ?? 0, 2); ?>  DH
            </div>
            <div style="font-size: 14px; color: #666;"><?php _e('Montant Total', 'training-center'); ?></div>
        </div>
        <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #e91e63;">
                <?php echo number_format($global_stats->outstanding_amount ?? 0, 2); ?> DH
            </div>
            <div style="font-size: 14px; color: #666;"><?php _e('Montant Restant', 'training-center'); ?></div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="payment-filters" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            <span class="dashicons dashicons-search"></span> <?php _e('Filtres de Recherche', 'training-center'); ?>
        </h3>
        
        <form method="get" style="display: grid; gap: 15px;">
            <input type="hidden" name="page" value="training-center-payments">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <label for="student-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Étudiant:', 'training-center'); ?></label>
                    <select name="student" id="student-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="updateStudentSpecificActions()">
                        <option value=""><?php _e('Tous les étudiants', 'training-center'); ?></option>
                        <?php foreach ($students as $student) : ?>
                            <option value="<?php echo $student->ID; ?>" <?php selected($student_filter, $student->ID); ?>>
                                <?php echo $student->post_title; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="formation-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Formation:', 'training-center'); ?></label>
                    <select name="formation" id="formation-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Toutes les formations', 'training-center'); ?></option>
                        <?php foreach ($formations as $formation) : ?>
                            <option value="<?php echo $formation->ID; ?>" <?php selected($formation_filter, $formation->ID); ?>>
                                <?php echo $formation->post_title; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label for="status-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Statut:', 'training-center'); ?></label>
                    <select name="status" id="status-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Tous les statuts', 'training-center'); ?></option>
                        <option value="pending" <?php selected($status_filter, 'pending'); ?>><?php _e('En attente', 'training-center'); ?></option>
                        <option value="paid" <?php selected($status_filter, 'paid'); ?>><?php _e('Payé', 'training-center'); ?></option>
                        <option value="overdue" <?php selected($status_filter, 'overdue'); ?>><?php _e('En retard', 'training-center'); ?></option>
                        <option value="cancelled" <?php selected($status_filter, 'cancelled'); ?>><?php _e('Annulé', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div>
                    <label for="year-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Année:', 'training-center'); ?></label>
                    <select name="year" id="year-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <?php for ($year = date('Y') + 2; $year >= date('Y') - 2; $year--) : ?>
                            <option value="<?php echo $year; ?>" <?php selected($year_filter, $year); ?>><?php echo $year; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div>
                    <label for="month-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Mois:', 'training-center'); ?></label>
                    <select name="month" id="month-filter" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value=""><?php _e('Tous les mois', 'training-center'); ?></option>
                        <?php for ($month = 1; $month <= 12; $month++) : ?>
                            <option value="<?php echo sprintf('%02d', $month); ?>" <?php selected($month_filter, sprintf('%02d', $month)); ?>>
                                <?php echo date('F', mktime(0, 0, 0, $month, 1)); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div>
                    <label for="student-number-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Numéro d\'étudiant:', 'training-center'); ?></label>
                    <input type="text" name="student_number" id="student-number-filter" value="<?php echo esc_attr($student_number_filter); ?>" placeholder="<?php _e('Rechercher par numéro...', 'training-center'); ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div>
                    <label for="student-name-filter" style="display: block; margin-bottom: 5px; font-weight: 500;"><?php _e('Nom d\'étudiant:', 'training-center'); ?></label>
                    <input type="text" name="student_name" id="student-name-filter" value="<?php echo esc_attr($student_name_filter); ?>" placeholder="<?php _e('Rechercher par nom...', 'training-center'); ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                
                <div style="display: flex; align-items: end;">
                    <button type="submit" class="button button-primary" style="width: 100%; padding: 8px;">
                        <span class="dashicons dashicons-search"></span> <?php _e('Filtrer', 'training-center'); ?>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Actions rapides -->
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            <span class="dashicons dashicons-performance"></span> <?php _e('Actions Rapides', 'training-center'); ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <button type="button" class="button button-primary" onclick="showAddPaymentModal()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-plus-alt"></span> <?php _e('Ajouter un Paiement', 'training-center'); ?>
                <span id="add-payment-student-info" style="display: none; font-size: 12px; opacity: 0.8;"></span>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showGeneratePaymentsModal()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-calendar-alt"></span> <?php _e('Générer Paiements Mensuels', 'training-center'); ?>
                <span id="generate-payment-student-info" style="display: none; font-size: 12px; opacity: 0.8;"></span>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showGeneratePaymentsByFormationModal()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-groups"></span> <?php _e('Générer par Formation', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="sendBulkReminders()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-email-alt"></span> <?php _e('Envoyer Rappels en Lot', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="exportPayments()" style="padding: 12px; font-size: 14px;">
                <span class="dashicons dashicons-download"></span> <?php _e('Exporter CSV', 'training-center'); ?>
                <span id="export-student-info" style="display: none; font-size: 12px; opacity: 0.8;"></span>
            </button>
        </div>
    </div>

    <!-- Liste des paiements -->
    <?php if (!empty($payments)) : ?>
        <div class="payments-table" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden;">
            <form method="post" id="payments-bulk-form">
                <?php wp_nonce_field('bulk_payment_action'); ?>
                <div class="tablenav top">
                    <div class="alignleft actions bulkactions">
                        <select name="bulk_action" id="bulk-action-selector-top">
                            <option value="-1"><?php _e('Actions en masse', 'training-center'); ?></option>
                            <option value="mark_paid"><?php _e('Marquer comme payé', 'training-center'); ?></option>
                            <option value="mark_pending"><?php _e('Marquer en attente', 'training-center'); ?></option>
                            <option value="mark_overdue"><?php _e('Marquer en retard', 'training-center'); ?></option>
                            <option value="mark_cancelled"><?php _e('Marquer comme annulé', 'training-center'); ?></option>
                            <option value="delete"><?php _e('Supprimer', 'training-center'); ?></option>
                            <option value="send_reminders"><?php _e('Envoyer des rappels', 'training-center'); ?></option>
                        </select>
                        <input type="submit" name="doaction" id="doaction" class="button action" value="<?php _e('Appliquer', 'training-center'); ?>">
                    </div>
                    <div class="alignright">
                        <span class="displaying-num">
                            <?php printf(__('%s éléments', 'training-center'), number_format_i18n(count($payments))); ?>
                        </span>
                    </div>
                    <br class="clear">
                </div>
                
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <td class="manage-column column-cb check-column">
                                <input type="checkbox" id="cb-select-all-1">
                            </td>
                            <th><?php _e('ID', 'training-center'); ?></th>
                            <th><?php _e('Étudiant', 'training-center'); ?></th>
                            <th><?php _e('Formation', 'training-center'); ?></th>
                            <th><?php _e('Mois', 'training-center'); ?></th>
                            <th><?php _e('Montant', 'training-center'); ?></th>
                            <th><?php _e('Statut', 'training-center'); ?></th>
                            <th><?php _e('Date d\'échéance', 'training-center'); ?></th>
                            <th><?php _e('Date de paiement', 'training-center'); ?></th>
                            <th style="width: 200px;"><?php _e('Actions', 'training-center'); ?></th>
                        </tr>
                    </thead>
                <tbody>
                    <?php foreach ($payments as $payment) : ?>
                        <?php
                        $student = get_post($payment->student_id);
                        $formation = get_post($payment->formation_id);
                        $status_color = $payment_system->get_payment_status_color($payment->status);
                        $status_label = $payment_system->get_payment_status_label($payment->status);
                        ?>
                        <tr>
                            <td class="check-column">
                                <input type="checkbox" name="payment_ids[]" value="<?php echo $payment->id; ?>">
                            </td>
                            <td><?php echo $payment->id; ?></td>
                            <td>
                                <?php if ($student) : ?>
                                    <a href="<?php echo get_edit_post_link($student->ID); ?>"><?php echo $student->post_title; ?></a>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($formation) : ?>
                                    <a href="<?php echo get_edit_post_link($formation->ID); ?>"><?php echo $formation->post_title; ?></a>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('F Y', strtotime($payment->payment_month . '-01')); ?></td>
                            <td><strong><?php echo number_format($payment->amount, 2); ?> DH</strong></td>
                            <td>
                                <span style="background: <?php echo $status_color; ?>; color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px;">
                                    <?php echo $status_label; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($payment->due_date)); ?></td>
                            <td>
                                <?php if ($payment->payment_date) : ?>
                                    <?php echo date('d/m/Y', strtotime($payment->payment_date)); ?>
                                <?php else : ?>
                                    <span style="color: #999;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="payment-actions" style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <?php if ($payment->status !== 'paid') : ?>
                                        <button type="button" class="button button-small" onclick="markAsPaid(<?php echo $payment->id; ?>)" style="background: #4caf50; color: white; border: none;">
                                            <span class="dashicons dashicons-yes"></span> <?php _e('Payé', 'training-center'); ?>
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="button button-small" onclick='editPayment(<?php echo json_encode($payment); ?>)' style="background: #2196f3; color: white; border: none;">
                                        <span class="dashicons dashicons-edit"></span> <?php _e('Modifier', 'training-center'); ?>
                                    </button>
                                    
                                    <?php if ($payment->status !== 'paid') : ?>
                                        <button type="button" class="button button-small" onclick="sendReminder(<?php echo $payment->id; ?>)" style="background: #ff9800; color: white; border: none;">
                                            <span class="dashicons dashicons-email-alt"></span> <?php _e('Rappel', 'training-center'); ?>
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="button button-small" onclick="deletePayment(<?php echo $payment->id; ?>)" style="background: #f44336; color: white; border: none;">
                                        <span class="dashicons dashicons-trash"></span> <?php _e('Supprimer', 'training-center'); ?>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
                </table>
                
                <div class="tablenav bottom">
                    <div class="alignleft actions bulkactions">
                        <select name="bulk_action2" id="bulk-action-selector-bottom">
                            <option value="-1"><?php _e('Actions en masse', 'training-center'); ?></option>
                            <option value="mark_paid"><?php _e('Marquer comme payé', 'training-center'); ?></option>
                            <option value="mark_pending"><?php _e('Marquer en attente', 'training-center'); ?></option>
                            <option value="mark_overdue"><?php _e('Marquer en retard', 'training-center'); ?></option>
                            <option value="mark_cancelled"><?php _e('Marquer comme annulé', 'training-center'); ?></option>
                            <option value="delete"><?php _e('Supprimer', 'training-center'); ?></option>
                            <option value="send_reminders"><?php _e('Envoyer des rappels', 'training-center'); ?></option>
                        </select>
                        <input type="submit" name="doaction2" id="doaction2" class="button action" value="<?php _e('Appliquer', 'training-center'); ?>">
                    </div>
                    <div class="alignright">
                        <span class="displaying-num">
                            <?php printf(__('%s éléments', 'training-center'), number_format_i18n(count($payments))); ?>
                        </span>
                    </div>
                    <br class="clear">
                </div>
            </form>
        </div>
        
        <!-- Pagination WordPress standard -->
        <?php if ($total_pages > 1) : ?>
            <div class="tablenav-pages" style="margin-top: 20px; text-align: center;">
                <span class="displaying-num">
                    <?php 
                    $start = ($current_page - 1) * $per_page + 1;
                    $end = min($current_page * $per_page, $total_payments);
                    printf(
                        __('Affichage de %1$s à %2$s sur %3$s résultats', 'training-center'),
                        number_format_i18n($start),
                        number_format_i18n($end),
                        number_format_i18n($total_payments)
                    );
                    ?>
                </span>
                
                <span class="pagination-links">
                    <?php
                    // Construire les paramètres d'URL pour la pagination
                    $pagination_args = array(
                        'page' => 'training-center-payments',
                        'student' => $student_filter,
                        'formation' => $formation_filter,
                        'status' => $status_filter,
                        'year' => $year_filter,
                        'month' => $month_filter,
                        'student_number' => $student_number_filter,
                        'student_name' => $student_name_filter
                    );
                    
                    // Lien "Précédent"
                    if ($current_page > 1) {
                        $prev_page = $current_page - 1;
                        $pagination_args['paged'] = $prev_page;
                        $prev_url = add_query_arg($pagination_args, admin_url('admin.php'));
                        echo '<a class="prev-page" href="' . esc_url($prev_url) . '">‹</a>';
                    }
                    
                    // Liens des pages
                    $start_page = max(1, $current_page - 2);
                    $end_page = min($total_pages, $current_page + 2);
                    
                    if ($start_page > 1) {
                        $pagination_args['paged'] = 1;
                        echo '<a class="page-numbers" href="' . esc_url(add_query_arg($pagination_args, admin_url('admin.php'))) . '">1</a>';
                        if ($start_page > 2) {
                            echo '<span class="page-numbers dots">…</span>';
                        }
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++) {
                        if ($i == $current_page) {
                            echo '<span class="page-numbers current">' . $i . '</span>';
                        } else {
                            $pagination_args['paged'] = $i;
                            echo '<a class="page-numbers" href="' . esc_url(add_query_arg($pagination_args, admin_url('admin.php'))) . '">' . $i . '</a>';
                        }
                    }
                    
                    if ($end_page < $total_pages) {
                        if ($end_page < $total_pages - 1) {
                            echo '<span class="page-numbers dots">…</span>';
                        }
                        $pagination_args['paged'] = $total_pages;
                        echo '<a class="page-numbers" href="' . esc_url(add_query_arg($pagination_args, admin_url('admin.php'))) . '">' . $total_pages . '</a>';
                    }
                    
                    // Lien "Suivant"
                    if ($current_page < $total_pages) {
                        $next_page = $current_page + 1;
                        $pagination_args['paged'] = $next_page;
                        $next_url = add_query_arg($pagination_args, admin_url('admin.php'));
                        echo '<a class="next-page" href="' . esc_url($next_url) . '">›</a>';
                    }
                    ?>
                </span>
            </div>
        <?php endif; ?>
    <?php else : ?>
        <div class="no-payments" style="background: #fff; padding: 40px; text-align: center; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3><?php _e('Aucun paiement trouvé', 'training-center'); ?></h3>
            <p><?php _e('Aucun paiement ne correspond à vos critères de recherche.', 'training-center'); ?></p>
            <button type="button" class="button button-primary" onclick="showAddPaymentModal()">
                <span class="dashicons dashicons-plus-alt"></span> <?php _e('Ajouter le Premier Paiement', 'training-center'); ?>
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Modal pour ajouter un paiement -->
<div id="add-payment-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 500px; max-width: 90%; max-height: 90%; overflow-y: auto;">
        <h2><i class="fas fa-plus"></i> <?php _e('Ajouter un Paiement', 'training-center'); ?></h2>
        
        <form method="post" id="add-payment-form">
            <?php wp_nonce_field('payment_action'); ?>
            <input type="hidden" name="action" value="add_payment">
            
            <table class="form-table">
                <tr>
                    <th><label for="student_id"><?php _e('Étudiant *', 'training-center'); ?></label></th>
                    <td>
                        <select name="student_id" id="student_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner un étudiant', 'training-center'); ?></option>
                            <?php foreach ($students as $student) : ?>
                                <option value="<?php echo $student->ID; ?>" <?php selected($student_filter, $student->ID); ?>>
                                    <?php echo $student->post_title; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="formation_id"><?php _e('Formation *', 'training-center'); ?></label></th>
                    <td>
                        <select name="formation_id" id="formation_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                            <?php foreach ($formations as $formation) : ?>
                                <option value="<?php echo $formation->ID; ?>" <?php selected($formation_filter, $formation->ID); ?>>
                                    <?php echo $formation->post_title; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="payment_month"><?php _e('Mois *', 'training-center'); ?></label></th>
                    <td>
                        <input type="month" name="payment_month" id="payment_month" value="<?php echo esc_attr($year_filter . ($month_filter ? '-' . $month_filter : '')); ?>" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="amount"><?php _e('Montant (DH) *', 'training-center'); ?></label></th>
                    <td>
                        <input type="number" name="amount" id="amount" step="0.01" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="due_date"><?php _e('Date d\'échéance *', 'training-center'); ?></label></th>
                    <td>
                        <input type="date" name="due_date" id="due_date" value="<?php echo esc_attr($year_filter . ($month_filter ? '-' . $month_filter : '') . '-15'); ?>" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="notes"><?php _e('Notes', 'training-center'); ?></label></th>
                    <td>
                        <textarea name="notes" id="notes" rows="3" style="width: 100%;"></textarea>
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="button" onclick="closeModal('add-payment-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                <button type="submit" class="button button-primary"><i class="fas fa-plus"></i> <?php _e('Ajouter', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pour générer les paiements mensuels -->
<div id="generate-payments-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 500px; max-width: 90%; max-height: 90%; overflow-y: auto;">
        <h2><i class="fas fa-calendar"></i> <?php _e('Générer les Paiements Mensuels', 'training-center'); ?></h2>
        
        <form method="post" id="generate-payments-form">
            <?php wp_nonce_field('payment_action'); ?>
            <input type="hidden" name="action" value="generate_monthly">
            
            <table class="form-table">
                <tr>
                    <th><label for="gen_student_id"><?php _e('Étudiant *', 'training-center'); ?></label></th>
                    <td>
                        <select name="student_id" id="gen_student_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner un étudiant', 'training-center'); ?></option>
                            <?php foreach ($students as $student) : ?>
                                <option value="<?php echo $student->ID; ?>" <?php selected($student_filter, $student->ID); ?>>
                                    <?php echo $student->post_title; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="gen_formation_id"><?php _e('Formation *', 'training-center'); ?></label></th>
                    <td>
                        <select name="formation_id" id="gen_formation_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                            <?php foreach ($formations as $formation) : ?>
                                <option value="<?php echo $formation->ID; ?>" <?php selected($formation_filter, $formation->ID); ?>>
                                    <?php echo $formation->post_title; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="start_month"><?php _e('Mois de début *', 'training-center'); ?></label></th>
                    <td>
                        <input type="month" name="start_month" id="start_month" value="<?php echo esc_attr($year_filter . ($month_filter ? '-' . $month_filter : '')); ?>" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="end_month"><?php _e('Mois de fin *', 'training-center'); ?></label></th>
                    <td>
                        <input type="month" name="end_month" id="end_month" value="<?php echo esc_attr($year_filter . ($month_filter ? '-' . $month_filter : '')); ?>" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="monthly_amount"><?php _e('Montant mensuel (DH) *', 'training-center'); ?></label></th>
                    <td>
                        <input type="number" name="monthly_amount" id="monthly_amount" step="0.01" required style="width: 100%;">
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="button" onclick="closeModal('generate-payments-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                <button type="submit" class="button button-primary"><i class="fas fa-calendar"></i> <?php _e('Générer', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pour générer les paiements par formation -->
<div id="generate-payments-by-formation-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 500px; max-width: 90%; max-height: 90%; overflow-y: auto;">
        <h2><i class="fas fa-users"></i> <?php _e('Générer les Paiements par Formation', 'training-center'); ?></h2>
        
        <form method="post" id="generate-payments-by-formation-form">
            <?php wp_nonce_field('payment_action'); ?>
            <input type="hidden" name="action" value="generate_by_formation">
            
            <table class="form-table">
                <tr>
                    <th><label for="by_formation_id"><?php _e('Formation *', 'training-center'); ?></label></th>
                    <td>
                        <select name="formation_id" id="by_formation_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                            <?php foreach ($formations as $formation) : ?>
                                <option value="<?php echo $formation->ID; ?>" <?php selected($formation_filter, $formation->ID); ?>>
                                    <?php echo $formation->post_title; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="by_start_month"><?php _e('Mois de début *', 'training-center'); ?></label></th>
                    <td>
                        <input type="month" name="start_month" id="by_start_month" value="<?php echo esc_attr($year_filter . ($month_filter ? '-' . $month_filter : '')); ?>" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="by_end_month"><?php _e('Mois de fin *', 'training-center'); ?></label></th>
                    <td>
                        <input type="month" name="end_month" id="by_end_month" value="<?php echo esc_attr($year_filter . ($month_filter ? '-' . $month_filter : '')); ?>" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="by_monthly_amount"><?php _e('Montant mensuel (DH) *', 'training-center'); ?></label></th>
                    <td>
                        <input type="number" name="monthly_amount" id="by_monthly_amount" step="0.01" required style="width: 100%;">
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="button" onclick="closeModal('generate-payments-by-formation-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                <button type="submit" class="button button-primary"><i class="fas fa-users"></i> <?php _e('Générer', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pour modifier un paiement -->
<div id="edit-payment-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; min-width: 500px; max-width: 90%; max-height: 90%; overflow-y: auto;">
        <h2><i class="fas fa-edit"></i> <?php _e('Modifier un Paiement', 'training-center'); ?></h2>
        
        <form method="post" id="edit-payment-form">
            <?php wp_nonce_field('payment_action'); ?>
            <input type="hidden" name="action" value="update_payment">
            <input type="hidden" name="payment_id" id="edit_payment_id">
            
            <table class="form-table">
                <tr>
                    <th><label for="edit_student_id"><?php _e('Étudiant *', 'training-center'); ?></label></th>
                    <td>
                        <select name="student_id" id="edit_student_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner un étudiant', 'training-center'); ?></option>
                            <?php foreach ($students as $student) : ?>
                                <option value="<?php echo $student->ID; ?>"><?php echo $student->post_title; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_formation_id"><?php _e('Formation *', 'training-center'); ?></label></th>
                    <td>
                        <select name="formation_id" id="edit_formation_id" required style="width: 100%;">
                            <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                            <?php foreach ($formations as $formation) : ?>
                                <option value="<?php echo $formation->ID; ?>"><?php echo $formation->post_title; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_payment_month"><?php _e('Mois *', 'training-center'); ?></label></th>
                    <td>
                        <input type="month" name="payment_month" id="edit_payment_month" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_amount"><?php _e('Montant (DH) *', 'training-center'); ?></label></th>
                    <td>
                        <input type="number" name="amount" id="edit_amount" step="0.01" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_due_date"><?php _e('Date d\'échéance *', 'training-center'); ?></label></th>
                    <td>
                        <input type="date" name="due_date" id="edit_due_date" required style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_status"><?php _e('Statut *', 'training-center'); ?></label></th>
                    <td>
                        <select name="status" id="edit_status" required style="width: 100%;">
                            <option value="pending"><?php _e('En attente', 'training-center'); ?></option>
                            <option value="paid"><?php _e('Payé', 'training-center'); ?></option>
                            <option value="overdue"><?php _e('En retard', 'training-center'); ?></option>
                            <option value="cancelled"><?php _e('Annulé', 'training-center'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_payment_date"><?php _e('Date de paiement', 'training-center'); ?></label></th>
                    <td>
                        <input type="date" name="payment_date" id="edit_payment_date" style="width: 100%;">
                    </td>
                </tr>
                
                <tr>
                    <th><label for="edit_notes"><?php _e('Notes', 'training-center'); ?></label></th>
                    <td>
                        <textarea name="notes" id="edit_notes" rows="3" style="width: 100%;"></textarea>
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="button" onclick="closeModal('edit-payment-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                <button type="submit" class="button button-primary"><i class="fas fa-save"></i> <?php _e('Enregistrer', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<script>
// Fonction pour mettre à jour les labels des boutons en fonction des filtres
function updateQuickActionButtons() {
    const studentFilter = document.getElementById('student-filter').value;
    const formationFilter = document.getElementById('formation-filter').value;
    const yearFilter = document.getElementById('year-filter').value;
    const monthFilter = document.getElementById('month-filter').value;

    // Mettre à jour le bouton "Ajouter un Paiement"
    const addPaymentInfo = document.getElementById('add-payment-student-info');
    if (studentFilter && formationFilter) {
        const studentText = document.querySelector(`#student-filter option[value="${studentFilter}"]`).text;
        const formationText = document.querySelector(`#formation-filter option[value="${formationFilter}"]`).text;
        addPaymentInfo.textContent = `(${studentText} - ${formationText})`;
        addPaymentInfo.style.display = 'block';
    } else if (studentFilter) {
        const studentText = document.querySelector(`#student-filter option[value="${studentFilter}"]`).text;
        addPaymentInfo.textContent = `(${studentText})`;
        addPaymentInfo.style.display = 'block';
    } else if (formationFilter) {
        const formationText = document.querySelector(`#formation-filter option[value="${formationFilter}"]`).text;
        addPaymentInfo.textContent = `(${formationText})`;
        addPaymentInfo.style.display = 'block';
    } else {
        addPaymentInfo.style.display = 'none';
    }

    // Mettre à jour le bouton "Générer Paiements Mensuels"
    const generatePaymentInfo = document.getElementById('generate-payment-student-info');
    if (studentFilter && formationFilter) {
        const studentText = document.querySelector(`#student-filter option[value="${studentFilter}"]`).text;
        const formationText = document.querySelector(`#formation-filter option[value="${formationFilter}"]`).text;
        generatePaymentInfo.textContent = `(${studentText} - ${formationText})`;
        generatePaymentInfo.style.display = 'block';
    } else if (studentFilter) {
        const studentText = document.querySelector(`#student-filter option[value="${studentFilter}"]`).text;
        generatePaymentInfo.textContent = `(${studentText})`;
        generatePaymentInfo.style.display = 'block';
    } else if (formationFilter) {
        const formationText = document.querySelector(`#formation-filter option[value="${formationFilter}"]`).text;
        generatePaymentInfo.textContent = `(${formationText})`;
        generatePaymentInfo.style.display = 'block';
    } else {
        generatePaymentInfo.style.display = 'none';
    }

    // Mettre à jour le bouton "Exporter CSV"
    const exportInfo = document.getElementById('export-student-info');
    if (studentFilter || formationFilter || yearFilter || monthFilter) {
        let infoText = [];
        if (studentFilter) {
            const studentText = document.querySelector(`#student-filter option[value="${studentFilter}"]`).text;
            infoText.push(studentText);
        }
        if (formationFilter) {
            const formationText = document.querySelector(`#formation-filter option[value="${formationFilter}"]`).text;
            infoText.push(formationText);
        }
        if (yearFilter && monthFilter) {
            const monthText = document.querySelector(`#month-filter option[value="${monthFilter}"]`).text;
            infoText.push(`${monthText} ${yearFilter}`);
        } else if (yearFilter) {
            infoText.push(yearFilter);
        }
        exportInfo.textContent = `(${infoText.join(' - ')})`;
        exportInfo.style.display = 'block';
    } else {
        exportInfo.style.display = 'none';
    }
}

// Appeler la fonction au chargement de la page
document.addEventListener('DOMContentLoaded', updateQuickActionButtons);

// Appeler la fonction à chaque changement de filtre
document.getElementById('student-filter').addEventListener('change', updateQuickActionButtons);
document.getElementById('formation-filter').addEventListener('change', updateQuickActionButtons);
document.getElementById('year-filter').addEventListener('change', updateQuickActionButtons);
document.getElementById('month-filter').addEventListener('change', updateQuickActionButtons);
document.getElementById('student-name-filter').addEventListener('input', updateQuickActionButtons);

function showAddPaymentModal() {
    document.getElementById('add-payment-modal').style.display = 'block';
}

function showGeneratePaymentsModal() {
    document.getElementById('generate-payments-modal').style.display = 'block';
}

function showGeneratePaymentsByFormationModal() {
    document.getElementById('generate-payments-by-formation-modal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function markAsPaid(paymentId) {
    if (confirm("<?php _e('Marquer ce paiement comme payé ?', 'training-center'); ?>")) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <?php wp_nonce_field('payment_action'); ?>
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="payment_id" value="${paymentId}">
            <input type="hidden" name="status" value="paid">
            <input type="hidden" name="payment_date" value="${new Date().toISOString().split('T')[0]}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function editPayment(payment) {
    document.getElementById('edit_payment_id').value = payment.id;
    document.getElementById('edit_student_id').value = payment.student_id;
    document.getElementById('edit_formation_id').value = payment.formation_id;
    document.getElementById('edit_payment_month').value = payment.payment_month;
    document.getElementById('edit_amount').value = payment.amount;
    document.getElementById('edit_due_date').value = payment.due_date;
    document.getElementById('edit_status').value = payment.status;
    document.getElementById('edit_payment_date').value = payment.payment_date || '';
    document.getElementById('edit_notes').value = payment.notes || '';
    document.getElementById('edit-payment-modal').style.display = 'block';
}

function sendReminder(paymentId) {
    if (confirm("<?php _e('Envoyer un rappel pour ce paiement ?', 'training-center'); ?>")) {
        jQuery.post(ajaxurl, {
            action: 'send_payment_reminder',
            payment_id: paymentId,
            nonce: '<?php echo wp_create_nonce('payment_nonce'); ?>'
        }, function(response) {
            if (response.success) {
                alert(response.data.message);
            } else {
                alert(response.data.message);
            }
        });
    }
}

function deletePayment(paymentId) {
    if (confirm("<?php _e('Êtes-vous sûr de vouloir supprimer ce paiement ?', 'training-center'); ?>")) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <?php wp_nonce_field('payment_action'); ?>
            <input type="hidden" name="action" value="delete_payment">
            <input type="hidden" name="payment_id" value="${paymentId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function sendBulkReminders() {
    if (confirm("<?php _e('Envoyer des rappels pour tous les paiements en retard ?', 'training-center'); ?>")) {
        // Ajouter les filtres courants à la requête AJAX
        const studentFilter = document.getElementById('student-filter').value;
        const formationFilter = document.getElementById('formation-filter').value;
        const statusFilter = document.getElementById('status-filter').value;
        const yearFilter = document.getElementById('year-filter').value;
        const monthFilter = document.getElementById('month-filter').value;
        const studentNumberFilter = document.getElementById('student-number-filter').value;
        const studentNameFilter = document.getElementById('student-name-filter').value;

        jQuery.post(ajaxurl, {
            action: 'send_bulk_reminders',
            nonce: '<?php echo wp_create_nonce('payment_nonce'); ?>',
            student: studentFilter,
            formation: formationFilter,
            status: statusFilter,
            year: yearFilter,
            month: monthFilter,
            student_number: studentNumberFilter,
            student_name: studentNameFilter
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

function exportPayments() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.href = window.location.pathname + '?' + params.toString();
}

// Gestion des actions en masse
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la case "Tout sélectionner"
    const selectAllCheckbox = document.getElementById('cb-select-all-1');
    const paymentCheckboxes = document.querySelectorAll('input[name="payment_ids[]"]');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            paymentCheckboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }
    
    // Mise à jour de la case "Tout sélectionner" quand les cases individuelles changent
    paymentCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const checkedBoxes = document.querySelectorAll('input[name="payment_ids[]"]:checked');
            const totalBoxes = paymentCheckboxes.length;
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = checkedBoxes.length === totalBoxes;
                selectAllCheckbox.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < totalBoxes;
            }
        });
    });
    
    // Validation des actions en masse
    const bulkForm = document.getElementById('payments-bulk-form');
    if (bulkForm) {
        bulkForm.addEventListener('submit', function(e) {
            const selectedAction = document.querySelector('select[name="bulk_action"]:not([style*="display: none"]) option:checked').value;
            const selectedPayments = document.querySelectorAll('input[name="payment_ids[]"]:checked');
            
            if (selectedAction === '-1') {
                e.preventDefault();
                alert('<?php _e('Veuillez sélectionner une action.', 'training-center'); ?>');
                return false;
            }
            
            if (selectedPayments.length === 0) {
                e.preventDefault();
                alert('<?php _e('Veuillez sélectionner au moins un paiement.', 'training-center'); ?>');
                return false;
            }
            
            // Confirmation pour les actions destructives
            if (selectedAction === 'delete') {
                if (!confirm('<?php _e('Êtes-vous sûr de vouloir supprimer les paiements sélectionnés ? Cette action est irréversible.', 'training-center'); ?>')) {
                    e.preventDefault();
                    return false;
                }
            }
            
            if (selectedAction === 'send_reminders') {
                if (!confirm('<?php _e('Êtes-vous sûr de vouloir envoyer des rappels pour les paiements sélectionnés ?', 'training-center'); ?>')) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    }
});

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
</script>

<?php
/**
 * Fonction d'export CSV
 */
function export_payments_csv() {
    global $wpdb;
    
    // Vérifier les permissions
    if (!current_user_can('manage_students')) {
        wp_die(__('Vous n\'avez pas les permissions nécessaires.', 'training-center'));
    }
    
    // Récupérer les filtres
    $student_filter = isset($_GET['student']) ? intval($_GET['student']) : '';
    $formation_filter = isset($_GET['formation']) ? intval($_GET['formation']) : '';
    $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
    $year_filter = isset($_GET['year']) ? sanitize_text_field($_GET['year']) : '';
    $month_filter = isset($_GET['month']) ? sanitize_text_field($_GET['month']) : '';
    $student_number_filter = isset($_GET['student_number']) ? sanitize_text_field($_GET['student_number']) : '';
    $student_name_filter = isset($_GET['student_name']) ? sanitize_text_field($_GET['student_name']) : '';
    
    // Construire la requête SQL avec les filtres
    $where_conditions = array();
    $where_values = array();
    
    if ($student_filter) {
        $where_conditions[] = 'p.student_id = %d';
        $where_values[] = $student_filter;
    }
    
    if ($formation_filter) {
        $where_conditions[] = 'p.formation_id = %d';
        $where_values[] = $formation_filter;
    }
    
    if ($status_filter) {
        $where_conditions[] = 'p.status = %s';
        $where_values[] = $status_filter;
    }
    
    if ($year_filter) {
        $where_conditions[] = 'p.payment_month LIKE %s';
        $where_values[] = $year_filter . '-%';
    }
    
    if ($month_filter) {
        $where_conditions[] = 'p.payment_month = %s';
        $where_values[] = $year_filter . '-' . $month_filter;
    }
    
    if ($student_number_filter) {
        $student_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT student_id FROM {$wpdb->prefix}student_numbers WHERE student_number LIKE %s",
            '%' . $wpdb->esc_like($student_number_filter) . '%'
        ));
        
        if (!empty($student_ids)) {
            $placeholders = implode(',', array_fill(0, count($student_ids), '%d'));
            $where_conditions[] = "p.student_id IN ($placeholders)";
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
            $where_conditions[] = "p.student_id IN ($placeholders)";
            $where_values = array_merge($where_values, $student_ids);
        } else {
            $where_conditions[] = '1 = 0';
        }
    }
    
    $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    // Récupérer les paiements avec les filtres
    $table_name = $wpdb->prefix . 'student_payments';
    $payments = $wpdb->get_results($wpdb->prepare("
        SELECT p.*, s.student_number, st.post_title as student_name, f.post_title as formation_name
        FROM $table_name p
        LEFT JOIN {$wpdb->prefix}student_numbers s ON p.student_id = s.student_id
        LEFT JOIN {$wpdb->posts} st ON p.student_id = st.ID
        LEFT JOIN {$wpdb->posts} f ON p.formation_id = f.ID
        $where_clause
        ORDER BY p.payment_month DESC, p.due_date ASC",
        $where_values
    ));
    
    if (empty($payments)) {
        wp_die(__('Aucun paiement trouvé avec les critères sélectionnés.', 'training-center'));
    }
    
    // En-têtes CSV
    $headers = array(
        'ID',
        'Numéro Étudiant',
        'Nom Étudiant',
        'Formation',
        'Mois',
        'Montant (DH)',
        'Statut',
        'Date d\'échéance',
        'Date de paiement',
        'Notes',
        'Créé le'
    );
    
    // Nom du fichier avec filtres
    $filename_parts = array('paiements');
    if ($student_filter) {
        $student = get_post($student_filter);
        $filename_parts[] = 'etudiant-' . sanitize_title($student ? $student->post_title : 'inconnu');
    }
    if ($formation_filter) {
        $formation = get_post($formation_filter);
        $filename_parts[] = 'formation-' . sanitize_title($formation ? $formation->post_title : 'inconnue');
    }
    if ($year_filter) {
        $filename_parts[] = 'annee-' . $year_filter;
    }
    if ($status_filter) {
        $filename_parts[] = 'statut-' . $status_filter;
    }
    $filename = implode('_', $filename_parts) . '_' . date('Y-m-d_H-i-s') . '.csv';
    
    // En-têtes HTTP pour le téléchargement
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    
    // Ouvrir le flux de sortie
    $output = fopen('php://output', 'w');
    
    // Écrire l'en-tête BOM pour Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Écrire les en-têtes
    fputcsv($output, $headers, ';');
    
    // Écrire les données
    foreach ($payments as $payment) {
        $row = array(
            $payment->id,
            $payment->student_number ?: 'N/A',
            $payment->student_name ?: 'N/A',
            $payment->formation_name ?: 'N/A',
            date('F Y', strtotime($payment->payment_month . '-01')),
            number_format($payment->amount, 2, ',', ' '),
            get_payment_status_label($payment->status),
            date('d/m/Y', strtotime($payment->due_date)),
            $payment->payment_date ? date('d/m/Y', strtotime($payment->payment_date)) : 'N/A',
            $payment->notes ?: '',
            date('d/m/Y H:i', strtotime($payment->created_at))
        );
        fputcsv($output, $row, ';');
    }
    
    fclose($output);
    exit;
}

/**
 * Fonction pour obtenir le libellé du statut
 */
function get_payment_status_label($status) {
    $labels = array(
        'pending' => 'En attente',
        'paid' => 'Payé',
        'overdue' => 'En retard',
        'cancelled' => 'Annulé'
    );
    
    return isset($labels[$status]) ? $labels[$status] : $status;
}
?>

<style>
.payment-stats .stat-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.payment-actions button:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease;
}

.payments-table tr:hover {
    background-color: #f8f9fa;
}

/* Styles pour la pagination WordPress standard */
.tablenav-pages {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.tablenav-pages .displaying-num {
    display: block;
    margin-bottom: 10px;
    color: #666;
    font-size: 14px;
}

.tablenav-pages .pagination-links {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    flex-wrap: wrap;
}

.tablenav-pages .pagination-links a,
.tablenav-pages .pagination-links span {
    display: inline-block;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #0073aa;
    font-size: 14px;
    min-width: 35px;
    text-align: center;
    transition: all 0.2s ease;
}

.tablenav-pages .pagination-links a:hover {
    background: #0073aa;
    color: white;
    border-color: #0073aa;
}

.tablenav-pages .pagination-links .current {
    background: #0073aa;
    color: white;
    border-color: #0073aa;
}

.tablenav-pages .pagination-links .dots {
    border: none;
    color: #666;
    min-width: auto;
    padding: 8px 5px;
}

.tablenav-pages .pagination-links .prev-page,
.tablenav-pages .pagination-links .next-page {
    font-weight: bold;
    font-size: 16px;
}

/* Styles pour les actions en masse */
.tablenav {
    background: #f9f9f9;
    padding: 10px 15px;
    border-bottom: 1px solid #ddd;
}

.tablenav .alignleft {
    float: left;
}

.tablenav .alignright {
    float: right;
}

.tablenav .bulkactions select {
    margin-right: 10px;
    padding: 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.tablenav .bulkactions .button {
    margin-right: 10px;
}

.tablenav .displaying-num {
    color: #666;
    font-size: 14px;
}

.check-column {
    width: 30px;
    text-align: center;
}

.check-column input[type="checkbox"] {
    margin: 0;
}

/* Style pour les cases à cocher */
.wp-list-table .check-column input[type="checkbox"] {
    transform: scale(1.2);
    cursor: pointer;
}

/* Indicateur visuel pour les actions en masse */
.bulkactions .button {
    background: #0073aa;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.bulkactions .button:hover {
    background: #005a87;
}

/* Animation pour les actions en masse */
.payment-actions button {
    transition: all 0.2s ease;
}

.payment-actions button:hover {
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .payment-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .payment-filters form > div {
        grid-template-columns: 1fr !important;
    }
    
    .payments-table {
        overflow-x: auto;
    }
    
    .payments-table table {
        min-width: 1000px;
    }
    
    .tablenav-pages .pagination-links {
        gap: 3px;
    }
    
    .tablenav-pages .pagination-links a,
    .tablenav-pages .pagination-links span {
        padding: 6px 8px;
        font-size: 12px;
        min-width: 30px;
    }
}
</style>