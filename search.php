<?php
/**
 * Template pour les résultats de recherche - Version complète avec tous types de données
 */

get_header(); 

// Récupérer les paramètres de recherche
$search_query = get_search_query();
$total_results = $wp_query->found_posts;
$current_page = max(1, get_query_var('paged'));
$results_per_page = get_option('posts_per_page');

// Configuration des types de contenu avec icônes et couleurs
/**
function get_content_type_config($post_type) {
    $content_types_config = array(
        'post' => array(
            'icon' => 'fas fa-newspaper',
            'color' => '#3b82f6',
            'label' => 'Article'
        ),
        'page' => array(
            'icon' => 'fas fa-file-alt',
            'color' => '#6366f1',
            'label' => 'Page'
        ),
        'formation' => array(
            'icon' => 'fas fa-graduation-cap',
            'color' => '#8b5cf6',
            'label' => 'Formation'
        ),
        'formateur' => array(
            'icon' => 'fas fa-chalkboard-teacher',
            'color' => '#06b6d4',
            'label' => 'Formateur'
        ),
        'etudiant' => array(
            'icon' => 'fas fa-user-graduate',
            'color' => '#10b981',
            'label' => 'Étudiant'
        ),
        'event' => array(
            'icon' => 'fas fa-calendar-alt',
            'color' => '#f59e0b',
            'label' => 'Événement'
        ),
        'evenement' => array(
            'icon' => 'fas fa-calendar-check',
            'color' => '#f59e0b',
            'label' => 'Événement'
        ),
        'cours' => array(
            'icon' => 'fas fa-book-open',
            'color' => '#7c3aed',
            'label' => 'Cours'
        ),
        'module' => array(
            'icon' => 'fas fa-puzzle-piece',
            'color' => '#059669',
            'label' => 'Module'
        ),
        'certification' => array(
            'icon' => 'fas fa-certificate',
            'color' => '#dc2626',
            'label' => 'Certification'
        ),
        'diplome' => array(
            'icon' => 'fas fa-award',
            'color' => '#b91c1c',
            'label' => 'Diplôme'
        ),
        'etablissement' => array(
            'icon' => 'fas fa-university',
            'color' => '#1f2937',
            'label' => 'Établissement'
        ),
        'partenaire' => array(
            'icon' => 'fas fa-handshake',
            'color' => '#374151',
            'label' => 'Partenaire'
        ),
        'temoignage' => array(
            'icon' => 'fas fa-quote-left',
            'color' => '#6b7280',
            'label' => 'Témoignage'
        ),
        'actualite' => array(
            'icon' => 'fas fa-bullhorn',
            'color' => '#dc2626',
            'label' => 'Actualité'
        ),
        'ressource' => array(
            'icon' => 'fas fa-folder-open',
            'color' => '#7c2d12',
            'label' => 'Ressource'
        ),
        'document' => array(
            'icon' => 'fas fa-file-pdf',
            'color' => '#991b1b',
            'label' => 'Document'
        ),
        'video' => array(
            'icon' => 'fas fa-play-circle',
            'color' => '#dc2626',
            'label' => 'Vidéo'
        ),
        'webinar' => array(
            'icon' => 'fas fa-video',
            'color' => '#2563eb',
            'label' => 'Webinaire'
        ),
        'conference' => array(
            'icon' => 'fas fa-microphone-alt',
            'color' => '#1d4ed8',
            'label' => 'Conférence'
        ),
        'atelier' => array(
            'icon' => 'fas fa-tools',
            'color' => '#059669',
            'label' => 'Atelier'
        ),
        'stage' => array(
            'icon' => 'fas fa-briefcase',
            'color' => '#0891b2',
            'label' => 'Stage'
        ),
        'emploi' => array(
            'icon' => 'fas fa-user-tie',
            'color' => '#1f2937',
            'label' => 'Emploi'
        ),
        'offre' => array(
            'icon' => 'fas fa-tags',
            'color' => '#dc2626',
            'label' => 'Offre'
        ),
        'projet' => array(
            'icon' => 'fas fa-project-diagram',
            'color' => '#7c3aed',
            'label' => 'Projet'
        ),
        'portfolio' => array(
            'icon' => 'fas fa-images',
            'color' => '#059669',
            'label' => 'Portfolio'
        ),
        'galerie' => array(
            'icon' => 'fas fa-camera',
            'color' => '#0891b2',
            'label' => 'Galerie'
        ),
        'faq' => array(
            'icon' => 'fas fa-question-circle',
            'color' => '#6366f1',
            'label' => 'FAQ'
        ),
        'equipe' => array(
            'icon' => 'fas fa-users',
            'color' => '#0891b2',
            'label' => 'Équipe'
        ),
        'staff' => array(
            'icon' => 'fas fa-id-badge',
            'color' => '#0891b2',
            'label' => 'Personnel'
        ),
        'campus' => array(
            'icon' => 'fas fa-building',
            'color' => '#1f2937',
            'label' => 'Campus'
        ),
        'laboratoire' => array(
            'icon' => 'fas fa-flask',
            'color' => '#7c3aed',
            'label' => 'Laboratoire'
        ),
        'bibliotheque' => array(
            'icon' => 'fas fa-book',
            'color' => '#059669',
            'label' => 'Bibliothèque'
        ),
        'service' => array(
            'icon' => 'fas fa-concierge-bell',
            'color' => '#0891b2',
            'label' => 'Service'
        ),
        'inscription' => array(
            'icon' => 'fas fa-user-plus',
            'color' => '#10b981',
            'label' => 'Inscription'
        ),
        'admission' => array(
            'icon' => 'fas fa-door-open',
            'color' => '#059669',
            'label' => 'Admission'
        ),
        'bourse' => array(
            'icon' => 'fas fa-money-bill-wave',
            'color' => '#f59e0b',
            'label' => 'Bourse'
        ),
        'financement' => array(
            'icon' => 'fas fa-credit-card',
            'color' => '#f59e0b',
            'label' => 'Financement'
        ),
        'newsletter' => array(
            'icon' => 'fas fa-mail-bulk',
            'color' => '#6366f1',
            'label' => 'Newsletter'
        ),
        'blog' => array(
            'icon' => 'fas fa-blog',
            'color' => '#3b82f6',
            'label' => 'Blog'
        ),
        'forum' => array(
            'icon' => 'fas fa-comments',
            'color' => '#7c3aed',
            'label' => 'Forum'
        ),
        'annonce' => array(
            'icon' => 'fas fa-bullhorn',
            'color' => '#f59e0b',
            'label' => 'Annonce'
        ),
        'rapport' => array(
            'icon' => 'fas fa-chart-line',
            'color' => '#1f2937',
            'label' => 'Rapport'
        ),
        'evaluation' => array(
            'icon' => 'fas fa-star',
            'color' => '#f59e0b',
            'label' => 'Évaluation'
        ),
        'note' => array(
            'icon' => 'fas fa-clipboard-list',
            'color' => '#6366f1',
            'label' => 'Note'
        ),
        'resultat' => array(
            'icon' => 'fas fa-trophy',
            'color' => '#f59e0b',
            'label' => 'Résultat'
        ),
        'calendrier' => array(
            'icon' => 'fas fa-calendar',
            'color' => '#3b82f6',
            'label' => 'Calendrier'
        ),
        'planning' => array(
            'icon' => 'fas fa-calendar-week',
            'color' => '#6366f1',
            'label' => 'Planning'
        ),
        'salle' => array(
            'icon' => 'fas fa-door-closed',
            'color' => '#374151',
            'label' => 'Salle'
        ),
        'equipement' => array(
            'icon' => 'fas fa-laptop',
            'color' => '#1f2937',
            'label' => 'Équipement'
        ),
        'materiel' => array(
            'icon' => 'fas fa-box',
            'color' => '#6b7280',
            'label' => 'Matériel'
        ),
        'logiciel' => array(
            'icon' => 'fas fa-desktop',
            'color' => '#3b82f6',
            'label' => 'Logiciel'
        ),
        'plateforme' => array(
            'icon' => 'fas fa-cloud',
            'color' => '#0891b2',
            'label' => 'Plateforme'
        ),
        'guide' => array(
            'icon' => 'fas fa-map',
            'color' => '#059669',
            'label' => 'Guide'
        ),
        'tutoriel' => array(
            'icon' => 'fas fa-play',
            'color' => '#dc2626',
            'label' => 'Tutoriel'
        ),
        'manuel' => array(
            'icon' => 'fas fa-book-reader',
            'color' => '#7c3aed',
            'label' => 'Manuel'
        ),
        'procedure' => array(
            'icon' => 'fas fa-list-ol',
            'color' => '#6366f1',
            'label' => 'Procédure'
        ),
        'reglement' => array(
            'icon' => 'fas fa-gavel',
            'color' => '#1f2937',
            'label' => 'Règlement'
        ),
        'politique' => array(
            'icon' => 'fas fa-shield-alt',
            'color' => '#374151',
            'label' => 'Politique'
        ),
        'support' => array(
            'icon' => 'fas fa-life-ring',
            'color' => '#10b981',
            'label' => 'Support'
        ),
        'aide' => array(
            'icon' => 'fas fa-question',
            'color' => '#3b82f6',
            'label' => 'Aide'
        ),
        'assistance' => array(
            'icon' => 'fas fa-hands-helping',
            'color' => '#059669',
            'label' => 'Assistance'
        ),
        'product' => array(
            'icon' => 'fas fa-shopping-bag',
            'color' => '#ef4444',
            'label' => 'Produit'
        )
    );
    
    // Retourner la configuration ou une configuration par défaut
    return isset($content_types_config[$post_type]) ? $content_types_config[$post_type] : array(
        'icon' => 'fas fa-file',
        'color' => '#6b7280',
        'label' => ucfirst($post_type)
    );
}
 */

// Fonction pour obtenir les métadonnées spécifiques selon le type
function get_post_type_metadata($post_id, $post_type) {
    $metadata = array();
    
    switch ($post_type) {
        case 'formation':
            $metadata['duration'] = get_post_meta($post_id, 'formation_duration', true);
            $metadata['level'] = get_post_meta($post_id, 'formation_level', true);
            $metadata['price'] = get_post_meta($post_id, 'formation_price', true);
            $metadata['capacity'] = get_post_meta($post_id, 'formation_capacity', true);
            $metadata['start_date'] = get_post_meta($post_id, 'formation_start_date', true);
            break;
            
        case 'formateur':
            $metadata['speciality'] = get_post_meta($post_id, 'formateur_speciality', true);
            $metadata['experience'] = get_post_meta($post_id, 'formateur_experience', true);
            $metadata['email'] = get_post_meta($post_id, 'formateur_email', true);
            $metadata['phone'] = get_post_meta($post_id, 'formateur_phone', true);
            $metadata['linkedin'] = get_post_meta($post_id, 'formateur_linkedin', true);
            break;
            
        case 'etudiant':
            $metadata['promotion'] = get_post_meta($post_id, 'etudiant_promotion', true);
            $metadata['filiere'] = get_post_meta($post_id, 'etudiant_filiere', true);
            $metadata['niveau'] = get_post_meta($post_id, 'etudiant_niveau', true);
            $metadata['status'] = get_post_meta($post_id, 'etudiant_status', true);
            break;
            
        case 'event':
        case 'evenement':
            $metadata['date'] = get_post_meta($post_id, 'event_date', true);
            $metadata['time'] = get_post_meta($post_id, 'event_time', true);
            $metadata['location'] = get_post_meta($post_id, 'event_location', true);
            $metadata['capacity'] = get_post_meta($post_id, 'event_capacity', true);
            $metadata['price'] = get_post_meta($post_id, 'event_price', true);
            $metadata['organizer'] = get_post_meta($post_id, 'event_organizer', true);
            break;
            
        case 'cours':
            $metadata['credits'] = get_post_meta($post_id, 'cours_credits', true);
            $metadata['hours'] = get_post_meta($post_id, 'cours_hours', true);
            $metadata['professor'] = get_post_meta($post_id, 'cours_professor', true);
            $metadata['semester'] = get_post_meta($post_id, 'cours_semester', true);
            break;
            
        case 'stage':
            $metadata['company'] = get_post_meta($post_id, 'stage_company', true);
            $metadata['duration'] = get_post_meta($post_id, 'stage_duration', true);
            $metadata['location'] = get_post_meta($post_id, 'stage_location', true);
            $metadata['remuneration'] = get_post_meta($post_id, 'stage_remuneration', true);
            break;
            
        case 'emploi':
            $metadata['company'] = get_post_meta($post_id, 'emploi_company', true);
            $metadata['contract_type'] = get_post_meta($post_id, 'emploi_contract_type', true);
            $metadata['salary'] = get_post_meta($post_id, 'emploi_salary', true);
            $metadata['location'] = get_post_meta($post_id, 'emploi_location', true);
            $metadata['experience_required'] = get_post_meta($post_id, 'emploi_experience_required', true);
            break;
            
        case 'projet':
            $metadata['status'] = get_post_meta($post_id, 'projet_status', true);
            $metadata['team'] = get_post_meta($post_id, 'projet_team', true);
            $metadata['deadline'] = get_post_meta($post_id, 'projet_deadline', true);
            $metadata['budget'] = get_post_meta($post_id, 'projet_budget', true);
            break;
            
        case 'certification':
            $metadata['issuer'] = get_post_meta($post_id, 'certification_issuer', true);
            $metadata['validity'] = get_post_meta($post_id, 'certification_validity', true);
            $metadata['level'] = get_post_meta($post_id, 'certification_level', true);
            break;
            
        case 'etablissement':
            $metadata['type'] = get_post_meta($post_id, 'etablissement_type', true);
            $metadata['address'] = get_post_meta($post_id, 'etablissement_address', true);
            $metadata['phone'] = get_post_meta($post_id, 'etablissement_phone', true);
            $metadata['email'] = get_post_meta($post_id, 'etablissement_email', true);
            $metadata['website'] = get_post_meta($post_id, 'etablissement_website', true);
            break;
    }
    
    return array_filter($metadata); // Retourne seulement les métadonnées non vides
}
?>

<main class="site-main search-results-page">
    <div class="container">
        <!-- En-tête des résultats -->
        <header class="search-header" style="
            background: linear-gradient(135deg, <?php echo get_theme_mod('search_header_bg_start', '#f8fafc'); ?>, <?php echo get_theme_mod('search_header_bg_end', '#e2e8f0'); ?>);
            padding: 60px 40px;
            border-radius: 16px;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        ">
            <div style="position: relative; z-index: 2;">
                <h1 style="
                    font-size: 36px;
                    color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;
                    margin-bottom: 15px;
                    font-weight: 700;
                ">
                    <?php if ($search_query): ?>
                        <?php echo get_inscription_customizer_text('search_results_title', 'Résultats de recherche'); ?>
                    <?php else: ?>
                        <?php echo get_inscription_customizer_text('search_empty_title', 'Rechercher du contenu'); ?>
                    <?php endif; ?>
                </h1>
                
                <?php if ($search_query): ?>
                    <p style="
                        font-size: 18px;
                        color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                        margin-bottom: 25px;
                    ">
                        <span style="font-weight: 600; color: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>;">
                            <?php echo number_format($total_results); ?>
                        </span>
                        <?php echo $total_results > 1 ? 'résultats trouvés' : 'résultat trouvé'; ?>
                        pour "<strong style="color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;"><?php echo esc_html($search_query); ?></strong>"
                    </p>
                <?php else: ?>
                    <p style="
                        font-size: 18px;
                        color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                        margin-bottom: 25px;
                    ">
                        <?php echo get_inscription_customizer_text('search_empty_subtitle', 'Utilisez le formulaire ci-dessous pour rechercher du contenu'); ?>
                    </p>
                <?php endif; ?>

                <!-- Formulaire de recherche amélioré -->
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="
                    max-width: 600px;
                    margin: 0 auto;
                    position: relative;
                ">
                    <div style="
                        display: flex;
                        background: white;
                        border-radius: 50px;
                        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                        overflow: hidden;
                        border: 2px solid transparent;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.borderColor='<?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>'" 
                       onmouseout="this.style.borderColor='transparent'">
                        <input type="search" 
                               name="s" 
                               value="<?php echo esc_attr($search_query); ?>"
                               placeholder="<?php echo get_inscription_customizer_text('search_placeholder', 'Rechercher des formations, formateurs, étudiants, événements...'); ?>"
                               style="
                                   flex: 1;
                                   padding: 18px 25px;
                                   border: none;
                                   outline: none;
                                   font-size: 16px;
                                   background: transparent;
                               ">
                        <button type="submit" style="
                            background: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>;
                            color: white;
                            border: none;
                            padding: 18px 30px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                            font-weight: 600;
                        " onmouseover="this.style.background='<?php echo get_theme_mod('search_primary_hover_color', '#1d4ed8'); ?>'"
                           onmouseout="this.style.background='<?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>'">
                            <i class="<?php echo get_theme_mod('search_button_icon', 'fas fa-search'); ?>"></i>
                            <?php echo get_inscription_customizer_text('search_button_text', 'Rechercher'); ?>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Motif décoratif -->
            <div style="
                position: absolute;
                top: -50%;
                right: -20%;
                width: 300px;
                height: 300px;
                background: radial-gradient(circle, <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>20, transparent);
                border-radius: 50%;
                z-index: 1;
            "></div>
        </header>

        <?php if ($search_query && have_posts()): ?>
            <!-- Filtres et tri -->
            <div class="search-filters" style="
                background: white;
                padding: 25px;
                border-radius: 12px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                margin-bottom: 30px;
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                align-items: center;
                justify-content: space-between;
            ">
                <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                    <span style="font-weight: 600; color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;">
                        <i class="<?php echo get_theme_mod('search_filter_icon', 'fas fa-filter'); ?>" style="margin-right: 8px; color: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>;"></i>
                        <?php echo get_inscription_customizer_text('search_filter_title', 'Filtrer par type :'); ?>
                    </span>
                    
                    <?php
                    // Compter les types de contenu dans les résultats
                    $post_types_count = array();
                    $temp_query = new WP_Query(array(
                        's' => $search_query,
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                        'post_type' => 'any'
                    ));
                    
                    while ($temp_query->have_posts()) {
                        $temp_query->the_post();
                        $post_type = get_post_type();
                        $post_types_count[$post_type] = isset($post_types_count[$post_type]) ? $post_types_count[$post_type] + 1 : 1;
                    }
                    wp_reset_postdata();
                    
                    $current_post_type = isset($_GET['post_type']) ? $_GET['post_type'] : '';
                    ?>
                    
                    <a href="<?php echo esc_url(add_query_arg('s', $search_query, home_url('/'))); ?>" 
                       class="filter-btn <?php echo empty($current_post_type) ? 'active' : ''; ?>"
                       style="
                           padding: 8px 16px;
                           border-radius: 20px;
                           text-decoration: none;
                           font-size: 14px;
                           font-weight: 500;
                           transition: all 0.3s ease;
                           <?php echo empty($current_post_type) ? 
                               'background: ' . get_theme_mod('search_primary_color', '#2563eb') . '; color: white;' : 
                               'background: #f1f5f9; color: #64748b;'; ?>
                       ">
                        <?php echo get_inscription_customizer_text('search_filter_all', 'Tout'); ?> (<?php echo $total_results; ?>)
                    </a>
                    
                    <?php foreach ($post_types_count as $type => $count): 
                        $type_config = get_content_type_config($type);
                    ?>
                        <a href="<?php echo esc_url(add_query_arg(array('s' => $search_query, 'post_type' => $type), home_url('/'))); ?>" 
                           class="filter-btn <?php echo $current_post_type === $type ? 'active' : ''; ?>"
                           style="
                               padding: 8px 16px;
                               border-radius: 20px;
                               text-decoration: none;
                               font-size: 14px;
                               font-weight: 500;
                               transition: all 0.3s ease;
                               display: flex;
                               align-items: center;
                               gap: 6px;
                               <?php echo $current_post_type === $type ? 
                                   'background: ' . get_theme_mod('search_primary_color', '#2563eb') . '; color: white;' : 
                                   'background: #f1f5f9; color: #64748b;'; ?>
                           ">
                            <i class="<?php echo $type_config['icon']; ?>" style="font-size: 12px;"></i>
                            <?php echo esc_html($type_config['label']); ?> (<?php echo $count; ?>)
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 14px; color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;">
                        <i class="<?php echo get_theme_mod('search_sort_icon', 'fas fa-sort'); ?>" style="margin-right: 5px;"></i>
                        <?php echo get_inscription_customizer_text('search_sort_title', 'Trier par :'); ?>
                    </span>
                    <select onchange="window.location.href=this.value" style="
                        padding: 6px 12px;
                        border: 1px solid #e2e8f0;
                        border-radius: 6px;
                        font-size: 14px;
                        background: white;
                    ">
                        <?php
                        $current_orderby = isset($_GET['orderby']) ? $_GET['orderby'] : 'relevance';
                        $sort_options = array(
                            'relevance' => get_inscription_customizer_text('search_sort_relevance', 'Pertinence'),
                            'date' => get_inscription_customizer_text('search_sort_date', 'Plus récent'),
                            'title' => get_inscription_customizer_text('search_sort_title_az', 'Titre A-Z'),
                            'modified' => get_inscription_customizer_text('search_sort_modified', 'Dernière modification')
                        );
                        
                        foreach ($sort_options as $value => $label):
                            $url_params = array('s' => $search_query, 'orderby' => $value);
                            if ($current_post_type) $url_params['post_type'] = $current_post_type;
                            $option_url = add_query_arg($url_params, home_url('/'));
                        ?>
                            <option value="<?php echo esc_url($option_url); ?>" <?php selected($current_orderby, $value); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Résultats -->
            <div class="search-results-grid" style="
                display: grid;
                gap: 25px;
                margin-bottom: 40px;
            ">
                <?php while (have_posts()): the_post(); 
                    $post_type = get_post_type();
                    $type_config = get_content_type_config($post_type);
                    $excerpt = get_the_excerpt();
                    $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                    $date = get_the_date();
                    $author = get_the_author();
                    $metadata = get_post_type_metadata(get_the_ID(), $post_type);
                ?>
                    <article class="search-result-item" style="
                        background: white;
                        border-radius: 12px;
                        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                        overflow: hidden;
                        transition: all 0.3s ease;
                        display: flex;
                        gap: 20px;
                        padding: 25px;
                        border-left: 4px solid <?php echo $type_config['color']; ?>;
                    " onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)'">
                        
                        <?php if ($thumbnail): ?>
                            <div style="
                                flex-shrink: 0;
                                width: 120px;
                                height: 120px;
                                border-radius: 8px;
                                overflow: hidden;
                                background: #f1f5f9;
                            ">
                                <img src="<?php echo esc_url($thumbnail); ?>" 
                                     alt="<?php the_title(); ?>"
                                     style="
                                         width: 100%;
                                         height: 100%;
                                         object-fit: cover;
                                         transition: transform 0.3s ease;
                                     "
                                     onmouseover="this.style.transform='scale(1.1)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </div>
                        <?php endif; ?>
                        
                        <div style="flex: 1; display: flex; flex-direction: column;">
                            <!-- En-tête avec type et date -->
                            <div style="
                                display: flex;
                                align-items: center;
                                gap: 15px;
                                margin-bottom: 12px;
                                flex-wrap: wrap;
                            ">
                                <span style="
                                    background: <?php echo $type_config['color']; ?>15;
                                    color: <?php echo $type_config['color']; ?>;
                                    padding: 4px 12px;
                                    border-radius: 20px;
                                    font-size: 12px;
                                    font-weight: 600;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    display: flex;
                                    align-items: center;
                                    gap: 6px;
                                ">
                                    <i class="<?php echo $type_config['icon']; ?>" style="font-size: 10px;"></i>
                                    <?php echo esc_html($type_config['label']); ?>
                                </span>
                                
                                <span style="
                                    color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                                    font-size: 14px;
                                    display: flex;
                                    align-items: center;
                                    gap: 5px;
                                ">
                                    <i class="fas fa-clock" style="font-size: 12px;"></i>
                                    <?php echo esc_html($date); ?>
                                </span>
                                
                                <?php if ($author && in_array($post_type, ['post', 'blog'])): ?>
                                    <span style="
                                        color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                                        font-size: 14px;
                                        display: flex;
                                        align-items: center;
                                        gap: 5px;
                                    ">
                                        <i class="fas fa-user" style="font-size: 12px;"></i>
                                        <?php echo esc_html($author); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Titre -->
                            <h2 style="
                                margin: 0 0 12px 0;
                                font-size: 20px;
                                font-weight: 600;
                                line-height: 1.3;
                            ">
                                <a href="<?php the_permalink(); ?>" style="
                                    color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;
                                    text-decoration: none;
                                    transition: color 0.3s ease;
                                " onmouseover="this.style.color='<?php echo $type_config['color']; ?>'"
                                   onmouseout="this.style.color='<?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>'">
                                    <?php echo highlight_search_terms(get_the_title(), $search_query); ?>
                                </a>
                            </h2>
                            
                            <!-- Extrait -->
                            <?php if ($excerpt): ?>
                                <p style="
                                    color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                                    line-height: 1.6;
                                    margin: 0 0 15px 0;
                                    flex: 1;
                                ">
                                    <?php echo highlight_search_terms(wp_trim_words($excerpt, 25, '...'), $search_query); ?>
                                </p>
                            <?php endif; ?>
                            
                            <!-- Métadonnées spécifiques au type de contenu -->
                            <?php if (!empty($metadata)): ?>
                                <div style="
                                    display: flex;
                                    gap: 20px;
                                    margin-bottom: 15px;
                                    flex-wrap: wrap;
                                ">
                                    <?php foreach ($metadata as $key => $value): 
                                        if (empty($value)) continue;
                                        
                                        // Configuration des icônes pour les métadonnées
                                        $meta_icons = array(
                                            'duration' => 'fas fa-clock',
                                            'level' => 'fas fa-signal',
                                            'price' => 'fas fa-euro-sign',
                                            'capacity' => 'fas fa-users',
                                            'start_date' => 'fas fa-calendar-alt',
                                            'speciality' => 'fas fa-star',
                                            'experience' => 'fas fa-briefcase',
                                            'email' => 'fas fa-envelope',
                                            'phone' => 'fas fa-phone',
                                            'promotion' => 'fas fa-graduation-cap',
                                            'filiere' => 'fas fa-sitemap',
                                            'date' => 'fas fa-calendar',
                                            'time' => 'fas fa-clock',
                                            'location' => 'fas fa-map-marker-alt',
                                            'organizer' => 'fas fa-user-tie',
                                            'company' => 'fas fa-building',
                                            'salary' => 'fas fa-money-bill-wave',
                                            'contract_type' => 'fas fa-file-contract',
                                            'status' => 'fas fa-info-circle',
                                            'team' => 'fas fa-users',
                                            'deadline' => 'fas fa-calendar-times',
                                            'budget' => 'fas fa-calculator',
                                            'issuer' => 'fas fa-certificate',
                                            'validity' => 'fas fa-calendar-check',
                                            'type' => 'fas fa-tag',
                                            'address' => 'fas fa-map-pin',
                                            'website' => 'fas fa-globe'
                                        );
                                        
                                        $icon = isset($meta_icons[$key]) ? $meta_icons[$key] : 'fas fa-info';
                                        $color = ($key === 'price' || $key === 'salary' || $key === 'budget') ? get_theme_mod('search_success_color', '#22c55e') : $type_config['color'];
                                    ?>
                                        <span style="
                                            display: flex;
                                            align-items: center;
                                            gap: 5px;
                                            font-size: 14px;
                                            color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                                            background: <?php echo $color; ?>10;
                                            padding: 4px 8px;
                                            border-radius: 12px;
                                        ">
                                            <i class="<?php echo $icon; ?>" style="color: <?php echo $color; ?>; font-size: 12px;"></i>
                                            <?php echo esc_html($value); ?>
                                            <?php if ($key === 'price' || $key === 'salary'): ?>€<?php endif; ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Actions -->
                            <div style="
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                margin-top: auto;
                            ">
                                <a href="<?php the_permalink(); ?>" style="
                                    background: <?php echo $type_config['color']; ?>;
                                    color: white;
                                    padding: 10px 20px;
                                    border-radius: 6px;
                                    text-decoration: none;
                                    font-weight: 500;
                                    font-size: 14px;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    transition: all 0.3s ease;
                                " onmouseover="this.style.transform='translateX(5px)'; this.style.opacity='0.9'"
                                   onmouseout="this.style.transform='translateX(0)'; this.style.opacity='1'">
                                    <?php echo get_inscription_customizer_text('search_read_more', 'Voir plus'); ?>
                                    <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                                </a>
                                
                                <!-- Catégories/Tags -->
                                <?php 
                                $terms = array();
                                if ($post_type === 'post') {
                                    $categories = get_the_category();
                                    if ($categories) {
                                        foreach ($categories as $cat) {
                                            $terms[] = $cat->name;
                                        }
                                    }
                                } else {
                                    // Essayer de récupérer les termes de taxonomie pour ce type de post
                                    $taxonomies = get_object_taxonomies($post_type, 'objects');
                                    foreach ($taxonomies as $taxonomy) {
                                        if ($taxonomy->public) {
                                            $post_terms = get_the_terms(get_the_ID(), $taxonomy->name);
                                            if ($post_terms && !is_wp_error($post_terms)) {
                                                foreach ($post_terms as $term) {
                                                    $terms[] = $term->name;
                                                }
                                                break; // Prendre seulement la première taxonomie
                                            }
                                        }
                                    }
                                }
                                
                                if (!empty($terms)): ?>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <?php foreach (array_slice($terms, 0, 2) as $term): ?>
                                            <span style="
                                                background: #f1f5f9;
                                                color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                                                padding: 4px 8px;
                                                border-radius: 12px;
                                                font-size: 12px;
                                                font-weight: 500;
                                            ">
                                                <?php echo esc_html($term); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($wp_query->max_num_pages > 1): ?>
                <nav class="search-pagination" style="
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 10px;
                    margin: 40px 0;
                ">
                    <?php
                    $pagination_args = array(
                        'total' => $wp_query->max_num_pages,
                        'current' => $current_page,
                        'format' => '?paged=%#%',
                        'show_all' => false,
                        'end_size' => 1,
                        'mid_size' => 2,
                        'prev_next' => true,
                        'prev_text' => '<i class="fas fa-chevron-left"></i> ' . get_inscription_customizer_text('search_prev', 'Précédent'),
                        'next_text' => get_inscription_customizer_text('search_next', 'Suivant') . ' <i class="fas fa-chevron-right"></i>',
                        'type' => 'array'
                    );
                    
                    $pagination_links = paginate_links($pagination_args);
                    
                    if ($pagination_links) {
                        foreach ($pagination_links as $link) {
                            $link = str_replace('page-numbers', 'page-numbers pagination-link', $link);
                            echo $link;
                        }
                    }
                    ?>
                </nav>
            <?php endif; ?>

        <?php elseif ($search_query): ?>
            <!-- Aucun résultat -->
            <div class="no-results" style="
                text-align: center;
                padding: 60px 40px;
                background: white;
                border-radius: 16px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            ">
                <div style="
                    width: 120px;
                    height: 120px;
                    background: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>15;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 30px;
                ">
                    <i class="<?php echo get_theme_mod('search_no_results_icon', 'fas fa-search'); ?>" style="
                        font-size: 48px;
                        color: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>;
                    "></i>
                </div>
                
                <h2 style="
                    font-size: 28px;
                    color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;
                    margin-bottom: 15px;
                ">
                    <?php echo get_inscription_customizer_text('search_no_results_title', 'Aucun résultat trouvé'); ?>
                </h2>
                
                <p style="
                    font-size: 18px;
                    color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                    margin-bottom: 30px;
                    max-width: 500px;
                    margin-left: auto;
                    margin-right: auto;
                ">
                    <?php echo get_inscription_customizer_text('search_no_results_text', 'Désolé, aucun contenu ne correspond à votre recherche. Essayez avec des mots-clés différents.'); ?>
                </p>
                
                <!-- Suggestions -->
                <div style="
                    background: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>08;
                    padding: 25px;
                    border-radius: 12px;
                    margin-bottom: 30px;
                ">
                    <h3 style="
                        color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;
                        margin-bottom: 15px;
                        font-size: 18px;
                    ">
                        <i class="fas fa-lightbulb" style="color: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?>; margin-right: 8px;"></i>
                        <?php echo get_inscription_customizer_text('search_suggestions_title', 'Suggestions :'); ?>
                    </h3>
                    <ul style="
                        list-style: none;
                        padding: 0;
                        margin: 0;
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 10px;
                    ">
                        <li style="color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;">
                            <i class="fas fa-check" style="color: <?php echo get_theme_mod('search_success_color', '#22c55e'); ?>; margin-right: 8px;"></i>
                            <?php echo get_inscription_customizer_text('search_suggestion_1', 'Vérifiez l\'orthographe'); ?>
                        </li>
                        <li style="color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;">
                            <i class="fas fa-check" style="color: <?php echo get_theme_mod('search_success_color', '#22c55e'); ?>; margin-right: 8px;"></i>
                            <?php echo get_inscription_customizer_text('search_suggestion_2', 'Utilisez des mots-clés plus généraux'); ?>
                        </li>
                        <li style="color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;">
                            <i class="fas fa-check" style="color: <?php echo get_theme_mod('search_success_color', '#22c55e'); ?>; margin-right: 8px;"></i>
                            <?php echo get_inscription_customizer_text('search_suggestion_3', 'Essayez des synonymes'); ?>
                        </li>
                        <li style="color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;">
                            <i class="fas fa-check" style="color: <?php echo get_theme_mod('search_success_color', '#22c55e'); ?>; margin-right: 8px;"></i>
                            <?php echo get_inscription_customizer_text('search_suggestion_4', 'Réduisez le nombre de mots'); ?>
                        </li>
                    </ul>
                </div>
                
                <!-- Contenu populaire -->
                <?php
                $popular_posts = get_posts(array(
                    'posts_per_page' => 6,
                    'meta_key' => 'post_views_count',
                    'orderby' => 'meta_value_num',
                    'order' => 'DESC',
                    'post_status' => 'publish',
                    'post_type' => 'any'
                ));
                
                if (empty($popular_posts)) {
                    $popular_posts = get_posts(array(
                        'posts_per_page' => 6,
                        'orderby' => 'date',
                        'order' => 'DESC',
                        'post_status' => 'publish',
                        'post_type' => 'any'
                    ));
                }
                
                if ($popular_posts): ?>
                    <h3 style="
                        color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;
                        margin-bottom: 20px;
                        font-size: 20px;
                    ">
                        <?php echo get_inscription_customizer_text('search_popular_title', 'Contenu populaire :'); ?>
                    </h3>
                    
                    <div style="
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                        gap: 20px;
                    ">
                        <?php foreach ($popular_posts as $post): setup_postdata($post); 
                            $post_type = get_post_type();
                            $type_config = get_content_type_config($post_type);
                        ?>
                            <a href="<?php the_permalink(); ?>" style="
                                display: block;
                                background: white;
                                padding: 20px;
                                border-radius: 8px;
                                text-decoration: none;
                                transition: all 0.3s ease;
                                border: 1px solid #e2e8f0;
                                border-left: 4px solid <?php echo $type_config['color']; ?>;
                            " onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.1)'"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                
                                <div style="
                                    display: flex;
                                    align-items: center;
                                    gap: 8px;
                                    margin-bottom: 10px;
                                ">
                                    <span style="
                                        background: <?php echo $type_config['color']; ?>15;
                                        color: <?php echo $type_config['color']; ?>;
                                        padding: 2px 8px;
                                        border-radius: 12px;
                                        font-size: 10px;
                                        font-weight: 600;
                                        text-transform: uppercase;
                                        display: flex;
                                        align-items: center;
                                        gap: 4px;
                                    ">
                                        <i class="<?php echo $type_config['icon']; ?>" style="font-size: 8px;"></i>
                                        <?php echo esc_html($type_config['label']); ?>
                                    </span>
                                </div>
                                
                                <h4 style="
                                    color: <?php echo get_theme_mod('search_header_title_color', '#1e293b'); ?>;
                                    margin: 0 0 8px 0;
                                    font-size: 16px;
                                    line-height: 1.4;
                                ">
                                    <?php the_title(); ?>
                                </h4>
                                <p style="
                                    color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?>;
                                    margin: 0;
                                    font-size: 14px;
                                    line-height: 1.5;
                                ">
                                    <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                                </p>
                            </a>
                        <?php endforeach; wp_reset_postdata(); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
/* Styles pour la pagination */
.pagination-link {
    padding: 12px 16px !important;
    margin: 0 5px !important;
    border-radius: 8px !important;
    text-decoration: none !important;
    font-weight: 500 !important;
    transition: all 0.3s ease !important;
    border: 1px solid #e2e8f0 !important;
    background: white !important;
    color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?> !important;
}

.pagination-link:hover {
    background: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?> !important;
    color: white !important;
    border-color: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?> !important;
    transform: translateY(-2px) !important;
}

.pagination-link.current {
    background: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?> !important;
    color: white !important;
    border-color: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?> !important;
}

.pagination-link.dots {
    border: none !important;
    background: transparent !important;
    cursor: default !important;
}

.pagination-link.dots:hover {
    background: transparent !important;
    color: <?php echo get_theme_mod('search_header_subtitle_color', '#64748b'); ?> !important;
    transform: none !important;
}

/* Styles pour les filtres */
.filter-btn:hover {
    background: <?php echo get_theme_mod('search_primary_color', '#2563eb'); ?> !important;
    color: white !important;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .search-result-item {
        flex-direction: column !important;
        text-align: center;
    }
    
    .search-result-item img {
        width: 100% !important;
        height: 200px !important;
        margin-bottom: 20px;
    }
    
    .search-filters {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 15px !important;
    }
    
    .search-filters > div {
        justify-content: center !important;
    }
    
    .search-header form > div {
        flex-direction: row !important;
    }
    
    .search-header form button {
        border-radius: 0 0 50px 50px !important;
    }
    
    .search-header form input {
        border-radius: 50px 50px 0 0 !important;
    }
}

/* Animation pour les résultats */
.search-result-item {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(30px);
}

.search-result-item:nth-child(1) { animation-delay: 0.1s; }
.search-result-item:nth-child(2) { animation-delay: 0.2s; }
.search-result-item:nth-child(3) { animation-delay: 0.3s; }
.search-result-item:nth-child(4) { animation-delay: 0.4s; }
.search-result-item:nth-child(5) { animation-delay: 0.5s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Effet de focus pour le formulaire de recherche */
.search-header form input:focus + button {
    background: <?php echo get_theme_mod('search_primary_hover_color', '#1d4ed8'); ?> !important;
}

/* Styles pour la mise en évidence des termes de recherche */
mark {
    background: #fef08a !important;
    padding: 2px 4px !important;
    border-radius: 3px !important;
    font-weight: 600 !important;
}
</style>

<?php get_footer(); ?>