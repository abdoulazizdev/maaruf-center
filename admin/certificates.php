<?php
/**
 * Page de gestion des certificats
 */

// Vérifier les permissions
if (!current_user_can('generate_certificates')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Traitement des actions
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'certificate_action')) {
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'generate_certificate':
            $student_id = intval($_POST['student_id']);
            $formation_id = intval($_POST['formation_id']);
            $template = sanitize_text_field($_POST['template']);
            
            $certificate_url = generate_certificate_pdf($student_id, $formation_id, $template);
            
            if ($certificate_url) {
                // Enregistrer le certificat généré
                $certificates = get_option('training_center_certificates', array());
                $certificates[] = array(
                    'id' => uniqid(),
                    'student_id' => $student_id,
                    'formation_id' => $formation_id,
                    'template' => $template,
                    'url' => $certificate_url,
                    'generated_at' => current_time('mysql'),
                    'generated_by' => get_current_user_id()
                );
                update_option('training_center_certificates', $certificates);
                
                echo '<div class="notice notice-success"><p>' . __('Certificat généré avec succès.', 'training-center') . ' <a href="' . $certificate_url . '" target="_blank">' . __('Télécharger', 'training-center') . '</a></p></div>';
            } else {
                echo '<div class="notice notice-error"><p>' . __('Erreur lors de la génération du certificat.', 'training-center') . '</p></div>';
            }
            break;
            
        case 'bulk_generate':
            $formation_id = intval($_POST['bulk_formation_id']);
            $template = sanitize_text_field($_POST['bulk_template']);
            
            // Récupérer tous les étudiants de la formation avec statut "completed"
            $students = get_posts(array(
                'post_type' => 'etudiant',
                'posts_per_page' => -1,
                'meta_query' => array(
                    array(
                        'key' => 'formation',
                        'value' => $formation_id,
                        'compare' => '='
                    ),
                    array(
                        'key' => 'status',
                        'value' => 'completed',
                        'compare' => '='
                    )
                )
            ));
            
            $generated_count = 0;
            $certificates = get_option('training_center_certificates', array());
            
            foreach ($students as $student) {
                $certificate_url = generate_certificate_pdf($student->ID, $formation_id, $template);
                if ($certificate_url) {
                    $certificates[] = array(
                        'id' => uniqid(),
                        'student_id' => $student->ID,
                        'formation_id' => $formation_id,
                        'template' => $template,
                        'url' => $certificate_url,
                        'generated_at' => current_time('mysql'),
                        'generated_by' => get_current_user_id()
                    );
                    $generated_count++;
                }
            }
            
            update_option('training_center_certificates', $certificates);
            echo '<div class="notice notice-success"><p>' . sprintf(__('%d certificats générés avec succès.', 'training-center'), $generated_count) . '</p></div>';
            break;
            
        case 'delete_certificate':
            $certificate_id = sanitize_text_field($_POST['certificate_id']);
            $certificates = get_option('training_center_certificates', array());
            $certificates = array_filter($certificates, function($cert) use ($certificate_id) {
                return $cert['id'] !== $certificate_id;
            });
            update_option('training_center_certificates', array_values($certificates));
            
            echo '<div class="notice notice-success"><p>' . __('Certificat supprimé.', 'training-center') . '</p></div>';
            break;
    }
}

// Récupérer les données
$certificates = get_option('training_center_certificates', array());
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1));
$students = get_posts(array('post_type' => 'etudiant', 'posts_per_page' => -1));

// Templates de certificats disponibles
$certificate_templates = array(
    'standard' => __('Standard', 'training-center'),
    'premium' => __('Premium', 'training-center'),
    'simple' => __('Simple', 'training-center'),
    'elegant' => __('Élégant', 'training-center')
);
?>

<div class="wrap">
    <h1><?php _e('Gestion des Certificats', 'training-center'); ?></h1>

    <!-- Statistiques -->
    <div class="certificate-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #1e88e5; margin-bottom: 10px;">
                <?php echo count($certificates); ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Certificats Générés', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #4caf50; margin-bottom: 10px;">
                <?php 
                $this_month_certificates = array_filter($certificates, function($cert) {
                    return date('Y-m', strtotime($cert['generated_at'])) === date('Y-m');
                });
                echo count($this_month_certificates);
                ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Ce Mois-ci', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #ff9800; margin-bottom: 10px;">
                <?php 
                $completed_students = get_posts(array(
                    'post_type' => 'etudiant',
                    'posts_per_page' => -1,
                    'meta_key' => 'status',
                    'meta_value' => 'completed'
                ));
                echo count($completed_students);
                ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Étudiants Diplômés', 'training-center'); ?>
            </div>
        </div>
        
        <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #9c27b0; margin-bottom: 10px;">
                <?php echo count($certificate_templates); ?>
            </div>
            <div style="color: #666; font-size: 14px;">
                <?php _e('Templates Disponibles', 'training-center'); ?>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="certificate-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
        <!-- Génération individuelle -->
        <div class="action-card" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
                <?php _e('Génération Individuelle', 'training-center'); ?>
            </h3>
            
            <form method="post">
                <?php wp_nonce_field('certificate_action'); ?>
                <input type="hidden" name="action" value="generate_certificate">
                
                <table class="form-table">
                    <tr>
                        <th><label for="student_id"><?php _e('Étudiant', 'training-center'); ?></label></th>
                        <td>
                            <select name="student_id" id="student_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner un étudiant', 'training-center'); ?></option>
                                <?php foreach ($students as $student) : 
                                    $status = get_post_meta($student->ID, 'status', true);
                                    $formation_id = get_post_meta($student->ID, 'formation', true);
                                    $formation = $formation_id ? get_post($formation_id) : null;
                                ?>
                                    <option value="<?php echo $student->ID; ?>" data-formation="<?php echo $formation_id; ?>" data-status="<?php echo $status; ?>">
                                        <?php echo $student->post_title; ?> 
                                        (<?php echo $formation ? $formation->post_title : 'Aucune formation'; ?>) 
                                        - <?php echo ucfirst($status); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="formation_id"><?php _e('Formation', 'training-center'); ?></label></th>
                        <td>
                            <select name="formation_id" id="formation_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                                <?php foreach ($formations as $formation) : ?>
                                    <option value="<?php echo $formation->ID; ?>"><?php echo $formation->post_title; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="template"><?php _e('Template', 'training-center'); ?></label></th>
                        <td>
                            <select name="template" id="template" required style="width: 100%;">
                                <?php foreach ($certificate_templates as $key => $label) : ?>
                                    <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <button type="submit" class="button button-primary">
                        <?php _e('Générer le Certificat', 'training-center'); ?>
                    </button>
                </p>
            </form>
        </div>

        <!-- Génération en lot -->
        <div class="action-card" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #4caf50; padding-bottom: 10px;">
                <?php _e('Génération en Lot', 'training-center'); ?>
            </h3>
            
            <form method="post">
                <?php wp_nonce_field('certificate_action'); ?>
                <input type="hidden" name="action" value="bulk_generate">
                
                <table class="form-table">
                    <tr>
                        <th><label for="bulk_formation_id"><?php _e('Formation', 'training-center'); ?></label></th>
                        <td>
                            <select name="bulk_formation_id" id="bulk_formation_id" required style="width: 100%;">
                                <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                                <?php foreach ($formations as $formation) : 
                                    $completed_count = count(get_posts(array(
                                        'post_type' => 'etudiant',
                                        'posts_per_page' => -1,
                                        'meta_query' => array(
                                            array('key' => 'formation', 'value' => $formation->ID),
                                            array('key' => 'status', 'value' => 'completed')
                                        )
                                    )));
                                ?>
                                    <option value="<?php echo $formation->ID; ?>">
                                        <?php echo $formation->post_title; ?> (<?php echo $completed_count; ?> diplômés)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="bulk_template"><?php _e('Template', 'training-center'); ?></label></th>
                        <td>
                            <select name="bulk_template" id="bulk_template" required style="width: 100%;">
                                <?php foreach ($certificate_templates as $key => $label) : ?>
                                    <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <p style="background: #fff3cd; padding: 10px; border-radius: 4px; border-left: 4px solid #ffc107; font-size: 14px;">
                    <strong><?php _e('Note:', 'training-center'); ?></strong> 
                    <?php _e('Seuls les étudiants avec le statut "Terminé" recevront un certificat.', 'training-center'); ?>
                </p>
                
                <p class="submit">
                    <button type="submit" class="button button-primary" onclick="return confirm('<?php _e('Générer les certificats pour tous les étudiants diplômés de cette formation ?', 'training-center'); ?>')">
                        <?php _e('Générer les Certificats', 'training-center'); ?>
                    </button>
                </p>
            </form>
        </div>
    </div>

    <!-- Liste des certificats générés -->
    <div class="certificates-list" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #ff9800; padding-bottom: 10px;">
            <?php _e('Certificats Générés', 'training-center'); ?>
        </h3>
        
        <?php if (!empty($certificates)) : ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width: 50px;"><?php _e('ID', 'training-center'); ?></th>
                        <th><?php _e('Étudiant', 'training-center'); ?></th>
                        <th><?php _e('Formation', 'training-center'); ?></th>
                        <th><?php _e('Template', 'training-center'); ?></th>
                        <th><?php _e('Date de génération', 'training-center'); ?></th>
                        <th><?php _e('Généré par', 'training-center'); ?></th>
                        <th style="width: 150px;"><?php _e('Actions', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Trier par date de génération (plus récent en premier)
                    usort($certificates, function($a, $b) {
                        return strtotime($b['generated_at']) - strtotime($a['generated_at']);
                    });
                    
                    foreach ($certificates as $certificate) :
                        $student = get_post($certificate['student_id']);
                        $formation = get_post($certificate['formation_id']);
                        $generated_by = get_user_by('ID', $certificate['generated_by']);
                    ?>
                        <tr>
                            <td><?php echo substr($certificate['id'], -6); ?></td>
                            <td>
                                <?php if ($student) : ?>
                                    <strong><?php echo $student->post_title; ?></strong><br>
                                    <small><?php echo get_post_meta($student->ID, 'email', true); ?></small>
                                <?php else : ?>
                                    <em><?php _e('Étudiant supprimé', 'training-center'); ?></em>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo $formation ? $formation->post_title : '<em>' . __('Formation supprimée', 'training-center') . '</em>'; ?>
                            </td>
                            <td>
                                <span style="background: #e3f2fd; color: #1976d2; padding: 3px 8px; border-radius: 12px; font-size: 11px;">
                                    <?php echo $certificate_templates[$certificate['template']] ?? $certificate['template']; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo date('d/m/Y H:i', strtotime($certificate['generated_at'])); ?>
                            </td>
                            <td>
                                <?php echo $generated_by ? $generated_by->display_name : __('Utilisateur supprimé', 'training-center'); ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 5px;">
                                    <a href="<?php echo esc_url($certificate['url']); ?>" target="_blank" class="button button-small" title="<?php _e('Télécharger', 'training-center'); ?>">
                                        📥
                                    </a>
                                    
                                    <a href="<?php echo esc_url($certificate['url']); ?>" target="_blank" class="button button-small" title="<?php _e('Prévisualiser', 'training-center'); ?>">
                                        👁️
                                    </a>
                                    
                                    <form method="post" style="display: inline;" onsubmit="return confirm('<?php _e('Supprimer ce certificat ?', 'training-center'); ?>')">
                                        <?php wp_nonce_field('certificate_action'); ?>
                                        <input type="hidden" name="action" value="delete_certificate">
                                        <input type="hidden" name="certificate_id" value="<?php echo $certificate['id']; ?>">
                                        <button type="submit" class="button button-small" style="background: #f44336; color: white; border: none;" title="<?php _e('Supprimer', 'training-center'); ?>">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <div style="text-align: center; padding: 40px; color: #666;">
                <h4><?php _e('Aucun certificat généré', 'training-center'); ?></h4>
                <p><?php _e('Commencez par générer votre premier certificat ci-dessus.', 'training-center'); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Aperçu des templates -->
    <div class="template-preview" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
        <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #9c27b0; padding-bottom: 10px;">
            <?php _e('Aperçu des Templates', 'training-center'); ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <?php foreach ($certificate_templates as $key => $label) : ?>
                <div class="template-card" style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 15px; text-align: center; transition: all 0.3s ease;">
                    <div style="background: linear-gradient(135deg, #1e88e5, #42a5f5); color: white; padding: 20px; border-radius: 6px; margin-bottom: 10px;">
                        <h4 style="margin: 0; font-size: 16px;"><?php _e('CERTIFICAT DE FORMATION', 'training-center'); ?></h4>
                        <p style="margin: 10px 0; font-size: 12px;"><?php _e('Template', 'training-center'); ?> <?php echo $label; ?></p>
                        <div style="font-size: 14px; font-weight: bold;">[<?php _e('Nom de l\'étudiant', 'training-center'); ?>]</div>
                    </div>
                    <h5 style="margin: 10px 0; color: #333;"><?php echo $label; ?></h5>
                    <p style="font-size: 12px; color: #666; margin: 0;"><?php _e('Template', 'training-center'); ?> <?php echo $key; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
// Auto-complétion formation basée sur l'étudiant sélectionné
document.getElementById('student_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const formationId = selectedOption.getAttribute('data-formation');
    const formationSelect = document.getElementById('formation_id');
    
    if (formationId) {
        formationSelect.value = formationId;
    }
});

// Hover effect pour les templates
document.querySelectorAll('.template-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.borderColor = '#1e88e5';
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 4px 15px rgba(30, 136, 229, 0.2)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.borderColor = '#e0e0e0';
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = 'none';
    });
});
</script>

<style>
@media (max-width: 768px) {
    .certificate-actions {
        grid-template-columns: 1fr !important;
    }
    
    .certificate-stats {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .certificates-list table {
        font-size: 12px;
    }
    
    .certificates-list th,
    .certificates-list td {
        padding: 8px 4px;
    }
}
</style>

<?php
// Fonction améliorée de génération de certificats
function generate_certificate_pdf($student_id, $formation_id, $template = 'standard') {
    $student = get_post($student_id);
    $formation = get_post($formation_id);
    
    if (!$student || !$formation) {
        return false;
    }
    
    $student_name = $student->post_title;
    $formation_name = $formation->post_title;
    $date = date('d/m/Y');
    $formation_duration = get_post_meta($formation_id, 'duration', true) ?: '6 mois';
    
    // Templates différents
    $templates = array(
        'standard' => array(
            'border_color' => '#1e88e5',
            'title_color' => '#1e88e5',
            'accent_color' => '#0d47a1'
        ),
        'premium' => array(
            'border_color' => '#d4af37',
            'title_color' => '#d4af37',
            'accent_color' => '#b8860b'
        ),
        'simple' => array(
            'border_color' => '#666',
            'title_color' => '#333',
            'accent_color' => '#999'
        ),
        'elegant' => array(
            'border_color' => '#9c27b0',
            'title_color' => '#9c27b0',
            'accent_color' => '#7b1fa2'
        )
    );
    
    $template_config = $templates[$template] ?? $templates['standard'];
    
    $certificate_html = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Certificat de Formation - {$student_name}</title>
        <style>
            body { 
                font-family: 'Georgia', serif; 
                text-align: center; 
                padding: 50px; 
                background: #f9f9f9;
                margin: 0;
            }
            .certificate { 
                border: 8px solid {$template_config['border_color']}; 
                padding: 60px; 
                margin: 20px auto; 
                background: white;
                max-width: 800px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
            .header {
                border-bottom: 3px solid {$template_config['border_color']};
                padding-bottom: 20px;
                margin-bottom: 40px;
            }
            .title { 
                font-size: 42px; 
                color: {$template_config['title_color']}; 
                margin-bottom: 10px;
                font-weight: bold;
                letter-spacing: 2px;
            }
            .subtitle {
                font-size: 18px;
                color: {$template_config['accent_color']};
                margin-bottom: 30px;
            }
            .content { 
                font-size: 20px;
                line-height: 1.8;
                color: #333;
            }
            .student-name { 
                font-size: 36px; 
                font-weight: bold; 
                color: {$template_config['accent_color']};
                margin: 20px 0;
                text-decoration: underline;
            }
            .formation-name { 
                font-size: 24px; 
                font-weight: bold;
                color: {$template_config['title_color']};
                font-style: italic;
                margin: 20px 0;
            }
            .footer {
                margin-top: 50px;
                border-top: 2px solid {$template_config['border_color']};
                padding-top: 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .signature {
                text-align: center;
            }
            .signature-line {
                border-top: 2px solid #333;
                width: 200px;
                margin: 20px auto 5px;
            }
            .logo {
                width: 80px;
                height: 80px;
                background: {$template_config['border_color']};
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 24px;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <div class='certificate'>
            <div class='header'>
                <div class='logo'>CF</div>
                <h1 class='title'>CERTIFICAT DE FORMATION</h1>
                <p class='subtitle'>Centre de Formation Professionnelle</p>
            </div>
            
            <div class='content'>
                <p>Nous certifions par les présentes que</p>
                <div class='student-name'>{$student_name}</div>
                <p>a suivi avec succès et terminé la formation</p>
                <div class='formation-name'>\"{$formation_name}\"</div>
                <p>d'une durée de <strong>{$formation_duration}</strong></p>
                <p>et a satisfait à toutes les exigences du programme.</p>
            </div>
            
            <div class='footer'>
                <div class='signature'>
                    <div class='signature-line'></div>
                    <p><strong>Directeur Pédagogique</strong></p>
                </div>
                <div style='text-align: center;'>
                    <p><strong>Délivré le {$date}</strong></p>
                    <p style='font-size: 14px; color: #666;'>Certificat N° " . strtoupper(substr(md5($student_id . $formation_id . time()), 0, 8)) . "</p>
                </div>
                <div class='signature'>
                    <div class='signature-line'></div>
                    <p><strong>Responsable Formation</strong></p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Sauvegarder le certificat
    $upload_dir = wp_upload_dir();
    $certificate_dir = $upload_dir['basedir'] . '/certificates/';
    
    if (!file_exists($certificate_dir)) {
        wp_mkdir_p($certificate_dir);
    }
    
    $filename = "certificate_{$template}_{$student_id}_{$formation_id}_" . time() . '.html';
    $file_path = $certificate_dir . $filename;
    
    file_put_contents($file_path, $certificate_html);
    
    return $upload_dir['baseurl'] . '/certificates/' . $filename;
}
?>