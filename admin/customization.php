<?php
/**
 * Page de personnalisation du thème
 */

// Vérifier les permissions
if (!current_user_can('manage_options')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Traitement des actions
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'customization_action')) {
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'save_translations':
            $translations = array();
            $languages = array('fr', 'ar');
            
            foreach ($languages as $lang) {
                if (isset($_POST['translations'][$lang])) {
                    foreach ($_POST['translations'][$lang] as $key => $value) {
                        $translations[$lang][sanitize_text_field($key)] = sanitize_text_field($value);
                    }
                }
            }
            
            update_option('tc_translations', $translations);
            echo '<div class="notice notice-success"><p>' . __('Traductions sauvegardées avec succès.', 'training-center') . '</p></div>';
            break;
            
        case 'save_email_templates':
            $email_templates = array();
            $template_types = array('welcome', 'approval', 'rejection', 'completion', 'reminder');
            
            foreach ($template_types as $type) {
                if (isset($_POST['email_templates'][$type])) {
                    $email_templates[$type] = array(
                        'subject' => sanitize_text_field($_POST['email_templates'][$type]['subject']),
                        'body' => wp_kses_post($_POST['email_templates'][$type]['body'])
                    );
                }
            }
            
            update_option('tc_email_templates', $email_templates);
            echo '<div class="notice notice-success"><p>' . __('Templates d\'email sauvegardés avec succès.', 'training-center') . '</p></div>';
            break;
            
        case 'save_general_settings':
            $settings = array(
                'center_name' => sanitize_text_field($_POST['center_name']),
                'center_address' => sanitize_textarea_field($_POST['center_address']),
                'center_phone' => sanitize_text_field($_POST['center_phone']),
                'center_email' => sanitize_email($_POST['center_email']),
                'auto_approval' => isset($_POST['auto_approval']) ? '1' : '0',
                'email_notifications' => isset($_POST['email_notifications']) ? '1' : '0',
                'certificate_auto_generate' => isset($_POST['certificate_auto_generate']) ? '1' : '0',
                'default_session_duration' => sanitize_text_field($_POST['default_session_duration']),
                'max_students_per_formation' => intval($_POST['max_students_per_formation']),
                'registration_deadline_days' => intval($_POST['registration_deadline_days'])
            );
            
            update_option('tc_general_settings', $settings);
            echo '<div class="notice notice-success"><p>' . __('Paramètres généraux sauvegardés avec succès.', 'training-center') . '</p></div>';
            break;
    }
}

// Récupérer les données existantes
$translations = get_option('tc_translations', array());
$email_templates = get_option('tc_email_templates', array());
$general_settings = get_option('tc_general_settings', array());

// Valeurs par défaut
$default_translations = array(
    'fr' => array(
        'Centre de Formation' => 'Centre de Formation',
        'Développez vos compétences avec nos formations' => 'Développez vos compétences avec nos formations',
        'Voir les Formations' => 'Voir les Formations',
        'Nos Formations' => 'Nos Formations',
        'Événements à la Une' => 'Événements à la Une',
        'Notre Équipe Pédagogique' => 'Notre Équipe Pédagogique'
    ),
    'ar' => array(
        'Centre de Formation' => 'مركز التدريب',
        'Développez vos compétences avec nos formations' => 'طور مهاراتك مع دوراتنا التدريبية',
        'Voir les Formations' => 'عرض الدورات',
        'Nos Formations' => 'دوراتنا التدريبية',
        'Événements à la Une' => 'الأحداث المميزة',
        'Notre Équipe Pédagogique' => 'فريقنا التعليمي'
    )
);

$default_email_templates = array(
    'welcome' => array(
        'subject' => 'Bienvenue au Centre de Formation',
        'body' => 'Bonjour {student_name},\n\nNous vous remercions pour votre inscription à notre centre de formation.\n\nCordialement,\nL\'équipe pédagogique'
    ),
    'approval' => array(
        'subject' => 'Inscription approuvée',
        'body' => 'Bonjour {student_name},\n\nVotre inscription à la formation "{formation_name}" a été approuvée.\n\nCordialement,\nL\'équipe pédagogique'
    ),
    'rejection' => array(
        'subject' => 'Inscription non retenue',
        'body' => 'Bonjour {student_name},\n\nNous regrettons de vous informer que votre inscription n\'a pas été retenue.\n\nCordialement,\nL\'équipe pédagogique'
    ),
    'completion' => array(
        'subject' => 'Félicitations pour votre diplôme',
        'body' => 'Bonjour {student_name},\n\nFélicitations ! Vous avez terminé avec succès la formation "{formation_name}".\n\nCordialement,\nL\'équipe pédagogique'
    ),
    'reminder' => array(
        'subject' => 'Rappel de cours',
        'body' => 'Bonjour {student_name},\n\nNous vous rappelons que vous avez cours demain à {time}.\n\nCordialement,\nL\'équipe pédagogique'
    )
);

$default_general_settings = array(
    'center_name' => 'Centre de Formation',
    'center_address' => '123 Rue de la Formation, 75001 Paris',
    'center_phone' => '+33 1 23 45 67 89',
    'center_email' => 'contact@centreformation.fr',
    'auto_approval' => '0',
    'email_notifications' => '1',
    'certificate_auto_generate' => '0',
    'default_session_duration' => '2 heures',
    'max_students_per_formation' => 20,
    'registration_deadline_days' => 7
);

// Fusionner avec les valeurs par défaut
$translations = array_merge_recursive($default_translations, $translations);
$email_templates = array_merge($default_email_templates, $email_templates);
$general_settings = array_merge($default_general_settings, $general_settings);
?>

<div class="wrap">
    <h1><?php _e('Personnalisation du Thème', 'training-center'); ?></h1>

    <!-- Onglets -->
    <div class="nav-tab-wrapper" style="margin-bottom: 20px;">
        <a href="#general" class="nav-tab nav-tab-active" onclick="switchTab(event, 'general')"><?php _e('Général', 'training-center'); ?></a>
        <a href="#translations" class="nav-tab" onclick="switchTab(event, 'translations')"><?php _e('Traductions', 'training-center'); ?></a>
        <a href="#emails" class="nav-tab" onclick="switchTab(event, 'emails')"><?php _e('Templates Email', 'training-center'); ?></a>
        <a href="#appearance" class="nav-tab" onclick="switchTab(event, 'appearance')"><?php _e('Apparence', 'training-center'); ?></a>
    </div>

    <!-- Onglet Général -->
    <div id="general" class="tab-content" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h2><?php _e('Paramètres Généraux', 'training-center'); ?></h2>
        
        <form method="post">
            <?php wp_nonce_field('customization_action'); ?>
            <input type="hidden" name="action" value="save_general_settings">
            
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="center_name"><?php _e('Nom du Centre', 'training-center'); ?></label></th>
                    <td><input type="text" id="center_name" name="center_name" value="<?php echo esc_attr($general_settings['center_name']); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="center_address"><?php _e('Adresse', 'training-center'); ?></label></th>
                    <td><textarea id="center_address" name="center_address" rows="3" class="large-text"><?php echo esc_textarea($general_settings['center_address']); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="center_phone"><?php _e('Téléphone', 'training-center'); ?></label></th>
                    <td><input type="tel" id="center_phone" name="center_phone" value="<?php echo esc_attr($general_settings['center_phone']); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="center_email"><?php _e('Email', 'training-center'); ?></label></th>
                    <td><input type="email" id="center_email" name="center_email" value="<?php echo esc_attr($general_settings['center_email']); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Options d\'inscription', 'training-center'); ?></th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="auto_approval" value="1" <?php checked($general_settings['auto_approval'], '1'); ?> />
                                <?php _e('Approbation automatique des inscriptions', 'training-center'); ?>
                            </label><br>
                            <label>
                                <input type="checkbox" name="email_notifications" value="1" <?php checked($general_settings['email_notifications'], '1'); ?> />
                                <?php _e('Notifications email automatiques', 'training-center'); ?>
                            </label><br>
                            <label>
                                <input type="checkbox" name="certificate_auto_generate" value="1" <?php checked($general_settings['certificate_auto_generate'], '1'); ?> />
                                <?php _e('Génération automatique des certificats', 'training-center'); ?>
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="default_session_duration"><?php _e('Durée par défaut des sessions', 'training-center'); ?></label></th>
                    <td><input type="text" id="default_session_duration" name="default_session_duration" value="<?php echo esc_attr($general_settings['default_session_duration']); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="max_students_per_formation"><?php _e('Nombre max d\'étudiants par formation', 'training-center'); ?></label></th>
                    <td><input type="number" id="max_students_per_formation" name="max_students_per_formation" value="<?php echo esc_attr($general_settings['max_students_per_formation']); ?>" class="small-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="registration_deadline_days"><?php _e('Délai limite d\'inscription (jours)', 'training-center'); ?></label></th>
                    <td><input type="number" id="registration_deadline_days" name="registration_deadline_days" value="<?php echo esc_attr($general_settings['registration_deadline_days']); ?>" class="small-text" /></td>
                </tr>
            </table>
            
            <?php submit_button(__('Sauvegarder les Paramètres', 'training-center')); ?>
        </form>
    </div>

    <!-- Onglet Traductions -->
    <div id="translations" class="tab-content" style="display: none; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h2><?php _e('Gestion des Traductions', 'training-center'); ?></h2>
        <p><?php _e('Personnalisez les traductions pour chaque langue supportée.', 'training-center'); ?></p>
        
        <form method="post">
            <?php wp_nonce_field('customization_action'); ?>
            <input type="hidden" name="action" value="save_translations">
            
            <div class="translation-tabs">
                <div class="language-tabs" style="margin-bottom: 20px;">
                    <button type="button" class="button lang-tab active" onclick="switchLang('fr')"><?php _e('Français', 'training-center'); ?></button>
                    <button type="button" class="button lang-tab" onclick="switchLang('ar')"><?php _e('العربية', 'training-center'); ?></button>
                </div>
                
                <!-- Français -->
                <div id="lang-fr" class="lang-content">
                    <h3><?php _e('Traductions Françaises', 'training-center'); ?></h3>
                    <table class="form-table">
                        <?php foreach ($translations['fr'] as $key => $value) : ?>
                            <tr>
                                <th scope="row"><label for="fr_<?php echo esc_attr(sanitize_title($key)); ?>"><?php echo esc_html($key); ?></label></th>
                                <td><input type="text" id="fr_<?php echo esc_attr(sanitize_title($key)); ?>" name="translations[fr][<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" class="large-text" /></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                
                <!-- Arabe -->
                <div id="lang-ar" class="lang-content" style="display: none;">
                    <h3><?php _e('Traductions Arabes', 'training-center'); ?></h3>
                    <table class="form-table">
                        <?php foreach ($translations['ar'] as $key => $value) : ?>
                            <tr>
                                <th scope="row"><label for="ar_<?php echo esc_attr(sanitize_title($key)); ?>"><?php echo esc_html($key); ?></label></th>
                                <td><input type="text" id="ar_<?php echo esc_attr(sanitize_title($key)); ?>" name="translations[ar][<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" class="large-text" dir="rtl" /></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
            
            <?php submit_button(__('Sauvegarder les Traductions', 'training-center')); ?>
        </form>
    </div>

    <!-- Onglet Templates Email -->
    <div id="emails" class="tab-content" style="display: none; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h2><?php _e('Templates d\'Email', 'training-center'); ?></h2>
        <p><?php _e('Personnalisez les emails automatiques envoyés aux étudiants.', 'training-center'); ?></p>
        
        <form method="post">
            <?php wp_nonce_field('customization_action'); ?>
            <input type="hidden" name="action" value="save_email_templates">
            
            <?php 
            $template_labels = array(
                'welcome' => __('Email de Bienvenue', 'training-center'),
                'approval' => __('Inscription Approuvée', 'training-center'),
                'rejection' => __('Inscription Rejetée', 'training-center'),
                'completion' => __('Formation Terminée', 'training-center'),
                'reminder' => __('Rappel de Cours', 'training-center')
            );
            
            foreach ($email_templates as $type => $template) : ?>
                <div class="email-template" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                    <h3><?php echo $template_labels[$type] ?? ucfirst($type); ?></h3>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row"><label for="<?php echo $type; ?>_subject"><?php _e('Sujet', 'training-center'); ?></label></th>
                            <td><input type="text" id="<?php echo $type; ?>_subject" name="email_templates[<?php echo $type; ?>][subject]" value="<?php echo esc_attr($template['subject']); ?>" class="large-text" /></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="<?php echo $type; ?>_body"><?php _e('Corps du message', 'training-center'); ?></label></th>
                            <td>
                                <textarea id="<?php echo $type; ?>_body" name="email_templates[<?php echo $type; ?>][body]" rows="8" class="large-text"><?php echo esc_textarea($template['body']); ?></textarea>
                                <p class="description">
                                    <?php _e('Variables disponibles:', 'training-center'); ?> 
                                    <code>{student_name}</code>, <code>{formation_name}</code>, <code>{center_name}</code>, <code>{date}</code>, <code>{time}</code>
                                </p>
                            </td>
                        </tr>
                    </table>
                </div>
            <?php endforeach; ?>
            
            <?php submit_button(__('Sauvegarder les Templates', 'training-center')); ?>
        </form>
    </div>

    <!-- Onglet Apparence -->
    <div id="appearance" class="tab-content" style="display: none; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h2><?php _e('Personnalisation de l\'Apparence', 'training-center'); ?></h2>
        <p><?php _e('Pour personnaliser l\'apparence du thème, utilisez le', 'training-center'); ?> 
           <a href="<?php echo admin_url('customize.php'); ?>" class="button button-secondary"><?php _e('Customizer WordPress', 'training-center'); ?></a>
        </p>
        
        <div class="appearance-options" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            <div class="option-card" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
                <h3><?php _e('Couleurs', 'training-center'); ?></h3>
                <p><?php _e('Personnalisez les couleurs principales du thème.', 'training-center'); ?></p>
                <a href="<?php echo admin_url('customize.php?autofocus[section]=training_center_colors'); ?>" class="button button-primary">
                    <?php _e('Modifier les Couleurs', 'training-center'); ?>
                </a>
            </div>
            
            <div class="option-card" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
                <h3><?php _e('Logo & Identité', 'training-center'); ?></h3>
                <p><?php _e('Modifiez le logo et les informations du centre.', 'training-center'); ?></p>
                <a href="<?php echo admin_url('customize.php?autofocus[section]=training_center_identity'); ?>" class="button button-primary">
                    <?php _e('Modifier l\'Identité', 'training-center'); ?>
                </a>
            </div>
            
            <div class="option-card" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
                <h3><?php _e('Section Hero', 'training-center'); ?></h3>
                <p><?php _e('Personnalisez la section d\'accueil principale.', 'training-center'); ?></p>
                <a href="<?php echo admin_url('customize.php?autofocus[section]=training_center_hero'); ?>" class="button button-primary">
                    <?php _e('Modifier le Hero', 'training-center'); ?>
                </a>
            </div>
            
            <div class="option-card" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
                <h3><?php _e('Menus', 'training-center'); ?></h3>
                <p><?php _e('Gérez les menus de navigation du site.', 'training-center'); ?></p>
                <a href="<?php echo admin_url('nav-menus.php'); ?>" class="button button-primary">
                    <?php _e('Gérer les Menus', 'training-center'); ?>
                </a>
            </div>
        </div>
        
        <!-- Aperçu des couleurs actuelles -->
        <div class="color-preview" style="margin-top: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
            <h3><?php _e('Aperçu des Couleurs Actuelles', 'training-center'); ?></h3>
            <div style="display: flex; gap: 20px; margin-top: 15px;">
                <div style="text-align: center;">
                    <div style="width: 50px; height: 50px; background: <?php echo get_theme_mod('training_center_primary_color', '#1e88e5'); ?>; border-radius: 50%; margin: 0 auto 10px;"></div>
                    <small><?php _e('Couleur Principale', 'training-center'); ?></small>
                </div>
                <div style="text-align: center;">
                    <div style="width: 50px; height: 50px; background: <?php echo get_theme_mod('training_center_secondary_color', '#0d47a1'); ?>; border-radius: 50%; margin: 0 auto 10px;"></div>
                    <small><?php _e('Couleur Secondaire', 'training-center'); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(evt, tabName) {
    var i, tabcontent, tablinks;
    
    // Cacher tous les contenus d'onglets
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    
    // Supprimer la classe active de tous les onglets
    tablinks = document.getElementsByClassName("nav-tab");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].classList.remove("nav-tab-active");
    }
    
    // Afficher l'onglet sélectionné et marquer le bouton comme actif
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.classList.add("nav-tab-active");
}

function switchLang(lang) {
    var i, langcontent, langlinks;
    
    // Cacher tous les contenus de langue
    langcontent = document.getElementsByClassName("lang-content");
    for (i = 0; i < langcontent.length; i++) {
        langcontent[i].style.display = "none";
    }
    
    // Supprimer la classe active de tous les boutons de langue
    langlinks = document.getElementsByClassName("lang-tab");
    for (i = 0; i < langlinks.length; i++) {
        langlinks[i].classList.remove("active");
    }
    
    // Afficher la langue sélectionnée et marquer le bouton comme actif
    document.getElementById('lang-' + lang).style.display = "block";
    event.target.classList.add("active");
}
</script>

<style>
.lang-tab.active {
    background: #0073aa;
    color: white;
}

.option-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.email-template {
    transition: all 0.3s ease;
}

.email-template:hover {
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .appearance-options {
        grid-template-columns: 1fr !important;
    }
    
    .color-preview > div {
        flex-direction: column !important;
        gap: 10px !important;
    }
}
</style>