<?php
/**
 * Tableau de bord pour les étudiants
 */

// Vérifier que l'utilisateur est connecté et est un étudiant
if (!is_user_logged_in() || !current_user_can('student')) {
    wp_redirect(wp_login_url());
    exit;
}

$current_user = wp_get_current_user();
$student_management = new StudentManagementSystem();
$payment_system = new PaymentManagementSystem();

// Récupérer l'étudiant lié à l'utilisateur
$student = $student_management->get_linked_student($current_user->ID);

if (!$student) {
    echo '<div class="notice notice-error"><p>' . __('Aucun profil étudiant trouvé pour votre compte.', 'training-center') . '</p></div>';
    return;
}

$student_id = $student->ID;
$student_number = $student_management->get_student_number($student_id);
$formation_id = get_post_meta($student_id, 'formation', true);
$formation = $formation_id ? get_post($formation_id) : null;

// Récupérer les statistiques de paiement
$payment_stats = $payment_system->get_student_payment_stats($student_id, $formation_id, date('Y'));
$payments = $payment_system->get_student_payments($student_id, $formation_id, date('Y'));

// Récupérer les informations personnelles
$email = get_post_meta($student_id, 'email', true);
$phone = get_post_meta($student_id, 'phone', true);
$status = get_post_meta($student_id, 'status', true);
$registration_date = get_post_meta($student_id, 'registration_date', true);
?>

<div class="student-dashboard">
    <div class="dashboard-header" style="background: linear-gradient(135deg, #1e88e5 0%, #0d47a1 100%); color: white; padding: 30px; border-radius: 10px; margin-bottom: 30px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div style="font-size: 48px;">ð¨‍ð</div>
            <div>
                <h1 style="margin: 0; font-size: 28px;"><?php echo esc_html($student->post_title); ?></h1>
                <?php if ($student_number) : ?>
                    <p style="margin: 5px 0 0 0; font-size: 16px; opacity: 0.9;"><?php echo __('Numéro d\'étudiant:', 'training-center') . ' ' . esc_html($student_number); ?></p>
                <?php endif; ?>
                <?php if ($formation) : ?>
                    <p style="margin: 5px 0 0 0; font-size: 16px; opacity: 0.9;"><?php echo __('Formation:', 'training-center') . ' ' . esc_html($formation->post_title); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Statistiques de paiement -->
    <div class="payment-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">ð°</div>
            <div style="font-size: 24px; font-weight: bold; color: #1e88e5;"><?php echo number_format($payment_stats->total_amount, 2); ?> €</div>
            <div style="font-size: 14px; color: #666;"><?php _e('Total des paiements', 'training-center'); ?></div>
        </div>
        
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">â</div>
            <div style="font-size: 24px; font-weight: bold; color: #4caf50;"><?php echo number_format($payment_stats->paid_amount, 2); ?> €</div>
            <div style="font-size: 14px; color: #666;"><?php _e('Montant payé', 'training-center'); ?></div>
        </div>
        
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">â³</div>
            <div style="font-size: 24px; font-weight: bold; color: #ff9800;"><?php echo number_format($payment_stats->outstanding_amount, 2); ?> €</div>
            <div style="font-size: 14px; color: #666;"><?php _e('Montant restant', 'training-center'); ?></div>
        </div>
        
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">ð</div>
            <div style="font-size: 24px; font-weight: bold; color: #9c27b0;"><?php echo $payment_stats->total_payments; ?></div>
            <div style="font-size: 14px; color: #666;"><?php _e('Paiements total', 'training-center'); ?></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Informations personnelles -->
        <div class="info-card" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
                ð¤ <?php _e('Informations Personnelles', 'training-center'); ?>
            </h3>
            
            <div style="display: grid; gap: 15px;">
                <div class="info-item">
                    <strong><?php _e('Nom complet:', 'training-center'); ?></strong>
                    <span><?php echo esc_html($student->post_title); ?></span>
                </div>
                
                <?php if ($email) : ?>
                <div class="info-item">
                    <strong><?php _e('Email:', 'training-center'); ?></strong>
                    <span><?php echo esc_html($email); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($phone) : ?>
                <div class="info-item">
                    <strong><?php _e('Téléphone:', 'training-center'); ?></strong>
                    <span><?php echo esc_html($phone); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($student_number) : ?>
                <div class="info-item">
                    <strong><?php _e('Numéro d\'étudiant:', 'training-center'); ?></strong>
                    <span style="color: #1e88e5; font-weight: bold;"><?php echo esc_html($student_number); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($formation) : ?>
                <div class="info-item">
                    <strong><?php _e('Formation:', 'training-center'); ?></strong>
                    <span><?php echo esc_html($formation->post_title); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($status) : ?>
                <div class="info-item">
                    <strong><?php _e('Statut:', 'training-center'); ?></strong>
                    <span style="color: <?php echo $status === 'active' ? '#4caf50' : '#ff9800'; ?>; font-weight: bold;">
                        <?php echo ucfirst($status); ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <?php if ($registration_date) : ?>
                <div class="info-item">
                    <strong><?php _e('Date d\'inscription:', 'training-center'); ?></strong>
                    <span><?php echo date('d/m/Y', strtotime($registration_date)); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Paiements récents -->
        <div class="payments-card" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
                ð° <?php _e('Paiements Récents', 'training-center'); ?>
            </h3>
            
            <?php if (!empty($payments)) : ?>
                <div style="max-height: 300px; overflow-y: auto;">
                    <?php foreach (array_slice($payments, 0, 5) as $payment) : ?>
                        <div class="payment-item" style="display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee; margin-bottom: 10px;">
                            <div>
                                <div style="font-weight: bold;"><?php echo date('F Y', strtotime($payment->payment_month . '-01')); ?></div>
                                <div style="font-size: 12px; color: #666;"><?php echo __('Échéance:', 'training-center') . ' ' . date('d/m/Y', strtotime($payment->due_date)); ?></div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: bold; color: #1e88e5;"><?php echo number_format($payment->amount, 2); ?> €</div>
                                <span style="background: <?php echo $payment_system->get_payment_status_color($payment->status); ?>; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px;">
                                    <?php echo $payment_system->get_payment_status_label($payment->status); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($payments) > 5) : ?>
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="<?php echo admin_url('admin.php?page=training-center-payments&student=' . $student_id); ?>" class="button button-primary">
                            <?php _e('Voir tous les paiements', 'training-center'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <p style="text-align: center; color: #666; font-style: italic;">
                    <?php _e('Aucun paiement trouvé pour cette année.', 'training-center'); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="quick-actions" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 30px;">
        <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            â¡ <?php _e('Actions Rapides', 'training-center'); ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <a href="<?php echo admin_url('admin.php?page=training-center-payments&student=' . $student_id); ?>" class="action-button" style="display: block; padding: 15px; background: #1e88e5; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s ease;">
                <div style="font-size: 24px; margin-bottom: 5px;">ð°</div>
                <div style="font-weight: bold;"><?php _e('Gérer les Paiements', 'training-center'); ?></div>
            </a>
            
            <a href="<?php echo admin_url('admin.php?page=training-center-absences&student=' . $student_id); ?>" class="action-button" style="display: block; padding: 15px; background: #4caf50; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s ease;">
                <div style="font-size: 24px; margin-bottom: 5px;">ð</div>
                <div style="font-weight: bold;"><?php _e('Voir les Absences', 'training-center'); ?></div>
            </a>
            
            <a href="<?php echo admin_url('admin.php?page=training-center-schedule'); ?>" class="action-button" style="display: block; padding: 15px; background: #ff9800; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s ease;">
                <div style="font-size: 24px; margin-bottom: 5px;">ð</div>
                <div style="font-weight: bold;"><?php _e('Emploi du Temps', 'training-center'); ?></div>
            </a>
            
            <a href="<?php echo admin_url('admin.php?page=training-center-certificates'); ?>" class="action-button" style="display: block; padding: 15px; background: #9c27b0; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s ease;">
                <div style="font-size: 24px; margin-bottom: 5px;">ð</div>
                <div style="font-weight: bold;"><?php _e('Certificats', 'training-center'); ?></div>
            </a>
        </div>
    </div>
</div>

<style>
.student-dashboard {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    border-bottom: none;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.action-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    text-decoration: none;
    color: white;
}

.payment-item:hover {
    background-color: #f8f9fa;
    border-radius: 5px;
}

@media (max-width: 768px) {
    .student-dashboard {
        padding: 10px;
    }
    
    .dashboard-header {
        text-align: center;
    }
    
    .dashboard-header > div {
        flex-direction: column;
        text-align: center;
    }
    
    .payment-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .student-dashboard > div:last-child {
        grid-template-columns: 1fr !important;
    }
    
    .quick-actions > div {
        grid-template-columns: 1fr !important;
    }
}
</style>