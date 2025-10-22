<aside id="secondary" class="sidebar">
    <?php if (is_active_sidebar('sidebar-main')) : ?>
        <?php dynamic_sidebar('sidebar-main'); ?>
    <?php else : ?>
        <!-- Widget d'inscription par défaut -->
        <?php if (get_theme_mod('sidebar_show_registration', true)) : ?>
        <div class="sidebar-widget registration-widget">
            <div class="widget-header">
                <h3 class="widget-title">
                    <i class="fas <?php echo get_theme_mod('sidebar_registration_icon', 'fa-graduation-cap'); ?> title-icon"></i>
                    <?php echo get_theme_mod('sidebar_registration_title', __tc('Inscription', get_current_language())); ?>
                </h3>
            </div>
            <form id="registration-form" class="registration-form" method="post">
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas <?php echo get_theme_mod('sidebar_form_name_icon', 'fa-user'); ?> input-icon"></i>
                        <input type="text" name="name" placeholder="<?php echo get_theme_mod('sidebar_form_name_placeholder', __tc('Nom complet', get_current_language())); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas <?php echo get_theme_mod('sidebar_form_email_icon', 'fa-envelope'); ?> input-icon"></i>
                        <input type="email" name="email" placeholder="<?php echo get_theme_mod('sidebar_form_email_placeholder', __tc('Email', get_current_language())); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas <?php echo get_theme_mod('sidebar_form_phone_icon', 'fa-phone'); ?> input-icon"></i>
                        <input type="tel" name="phone" placeholder="<?php echo get_theme_mod('sidebar_form_phone_placeholder', __tc('Téléphone', get_current_language())); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <div class="select-wrapper">
                        <i class="fas <?php echo get_theme_mod('sidebar_form_formation_icon', 'fa-bullseye'); ?> input-icon"></i>
                        <select name="formation" required>
                            <option value=""><?php echo get_theme_mod('sidebar_form_formation_placeholder', __tc('Choisir une formation', get_current_language())); ?></option>
                            <?php
                            $formations = get_theme_mod('sidebar_formations', array(
                                array('value' => 'marketing-numerique', 'label' => 'Marketing Numérique'),
                                array('value' => 'analyse-donnees', 'label' => 'Analyse de Données'),
                                array('value' => 'gestion-projet', 'label' => 'Gestion de Projet'),
                                array('value' => 'developpement-web', 'label' => 'Développement Web')
                            ));
                            foreach ($formations as $formation) :
                            ?>
                                <option value="<?php echo esc_attr($formation['value']); ?>"><?php echo esc_html($formation['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-primary">
                    <span class="btn-text"><?php echo get_theme_mod('sidebar_form_button_text', __tc('S\'inscrire Maintenant', get_current_language())); ?></span>
                    <i class="fas <?php echo get_theme_mod('sidebar_form_button_icon', 'fa-arrow-right'); ?> btn-icon"></i>
                </button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Widget des cours proposés -->
        <?php if (get_theme_mod('sidebar_show_courses', true)) : ?>
        <div class="sidebar-widget courses-widget">
            <div class="widget-header">
                <h3 class="widget-title">
                    <i class="fas <?php echo get_theme_mod('sidebar_courses_icon', 'fa-book'); ?> title-icon"></i>
                    <?php echo get_theme_mod('sidebar_courses_title', __tc('Cours Proposés', get_current_language())); ?>
                </h3>
            </div>
            <ul class="courses-list">
                <?php
                $courses = get_theme_mod('sidebar_courses_list', array(
                    array('icon' => 'fa-bullseye', 'title' => 'Introduction au Marketing Digital', 'badge' => 'Débutant', 'link' => '#'),
                    array('icon' => 'fa-chart-bar', 'title' => 'Stratégies de Mesure Qualité', 'badge' => 'Intermédiaire', 'link' => '#'),
                    array('icon' => 'fa-chart-line', 'title' => 'Analyse de Données Avancée', 'badge' => 'Avancé', 'link' => '#'),
                    array('icon' => 'fa-trophy', 'title' => 'Gestion des Marques', 'badge' => 'Expert', 'link' => '#')
                ));
                foreach ($courses as $course) :
                ?>
                <li class="course-item">
                    <div class="course-icon">
                        <i class="fas <?php echo esc_attr($course['icon']); ?>"></i>
                    </div>
                    <div class="course-content">
                        <a href="<?php echo esc_url($course['link']); ?>" class="course-title"><?php echo esc_html($course['title']); ?></a>
                        <span class="course-badge"><?php echo esc_html($course['badge']); ?></span>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Widget certificat -->
        <?php if (get_theme_mod('sidebar_show_certificate', true)) : ?>
        <div class="sidebar-widget certificate-widget">
            <div class="certificate-container">
                <div class="certificate-icon">
                    <i class="fas <?php echo get_theme_mod('sidebar_certificate_icon', 'fa-medal'); ?>"></i>
                </div>
                <div class="certificate-content">
                    <h4 class="certificate-title"><?php echo get_theme_mod('sidebar_certificate_title', __tc('CERTIFICAT', get_current_language())); ?></h4>
                    <p class="certificate-subtitle"><?php echo get_theme_mod('sidebar_certificate_subtitle', __tc('DE FORMATION', get_current_language())); ?></p>
                    <small class="certificate-description"><?php echo get_theme_mod('sidebar_certificate_description', __tc('Certification reconnue par l\'industrie', get_current_language())); ?></small>
                </div>
                <div class="certificate-badge">
                    <i class="fas <?php echo get_theme_mod('sidebar_certificate_badge_icon', 'fa-check'); ?>"></i>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Widget événements récents -->
        <?php if (get_theme_mod('sidebar_show_events', true)) : ?>
        <div class="sidebar-widget events-widget">
            <div class="widget-header">
                <h3 class="widget-title">
                    <i class="fas <?php echo get_theme_mod('sidebar_events_icon', 'fa-calendar-alt'); ?> title-icon"></i>
                    <?php echo get_theme_mod('sidebar_events_title', __tc('Prochains Événements', get_current_language())); ?>
                </h3>
            </div>
            <?php
            $events_count = get_theme_mod('sidebar_events_count', 3);
            $events = new WP_Query(array(
                'post_type' => 'evenement',
                'posts_per_page' => $events_count,
                'meta_key' => 'event_date',
                'orderby' => 'meta_value',
                'order' => 'ASC',
                'meta_query' => array(
                    array(
                        'key' => 'event_date',
                        'value' => date('Y-m-d'),
                        'compare' => '>='
                    )
                )
            ));
            
            if ($events->have_posts()) :
                echo '<ul class="upcoming-events">';
                while ($events->have_posts()) : $events->the_post();
                    $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                    $event_time = get_post_meta(get_the_ID(), 'event_time', true);
                    ?>
                    <li class="event-item">
                        <div class="event-date">
                            <span class="event-day"><?php echo $event_date ? date('d', strtotime($event_date)) : ''; ?></span>
                            <span class="event-month"><?php echo $event_date ? date('M', strtotime($event_date)) : ''; ?></span>
                        </div>
                        <div class="event-content">
                            <h5 class="event-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h5>
                            <small class="event-time">
                                <i class="fas <?php echo get_theme_mod('sidebar_event_time_icon', 'fa-clock'); ?>"></i>
                                <?php if ($event_time) echo $event_time; ?>
                            </small>
                        </div>
                    </li>
                <?php endwhile;
                echo '</ul>';
                wp_reset_postdata();
            else :
                echo '<div class="no-events">
                    <i class="fas ' . get_theme_mod('sidebar_no_events_icon', 'fa-calendar-times') . ' no-events-icon"></i>
                    <p>' . get_theme_mod('sidebar_no_events_text', __tc('Aucun événement programmé pour le moment.', get_current_language())) . '</p>
                </div>';
            endif;
            ?>
        </div>
        <?php endif; ?>

        <!-- Widget de contact rapide -->
        <?php if (get_theme_mod('sidebar_show_contact', true)) : ?>
        <div class="sidebar-widget contact-widget">
            <div class="widget-header">
                <h3 class="widget-title">
                    <i class="fas <?php echo get_theme_mod('sidebar_contact_icon', 'fa-phone'); ?> title-icon"></i>
                    <?php echo get_theme_mod('sidebar_contact_title', __tc('Contact Rapide', get_current_language())); ?>
                </h3>
            </div>
            <div class="quick-contact">
                <?php if (get_theme_mod('sidebar_contact_show_phone', true)) : ?>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas <?php echo get_theme_mod('sidebar_contact_phone_icon', 'fa-phone'); ?>"></i>
                    </div>
                    <div class="contact-content">
                        <strong class="contact-label"><?php echo get_theme_mod('sidebar_contact_phone_label', __tc('Téléphone', get_current_language())); ?></strong>
                        <a href="tel:<?php echo get_theme_mod('sidebar_contact_phone_number', '+33123456789'); ?>" class="contact-value">
                            <?php echo get_theme_mod('sidebar_contact_phone_display', '+33 1 23 45 67 89'); ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (get_theme_mod('sidebar_contact_show_email', true)) : ?>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas <?php echo get_theme_mod('sidebar_contact_email_icon', 'fa-envelope'); ?>"></i>
                    </div>
                    <div class="contact-content">
                        <strong class="contact-label"><?php echo get_theme_mod('sidebar_contact_email_label', __tc('Email', get_current_language())); ?></strong>
                        <a href="mailto:<?php echo get_theme_mod('sidebar_contact_email', 'contact@centreformation.fr'); ?>" class="contact-value">
                            <?php echo get_theme_mod('sidebar_contact_email', 'contact@centreformation.fr'); ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (get_theme_mod('sidebar_contact_show_address', true)) : ?>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas <?php echo get_theme_mod('sidebar_contact_address_icon', 'fa-map-marker-alt'); ?>"></i>
                    </div>
                    <div class="contact-content">
                        <strong class="contact-label"><?php echo get_theme_mod('sidebar_contact_address_label', __tc('Adresse', get_current_language())); ?></strong>
                        <span class="contact-value">
                            <?php echo nl2br(get_theme_mod('sidebar_contact_address', "123 Rue de la Formation\n75001 Paris, France")); ?>
                        </span>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</aside>