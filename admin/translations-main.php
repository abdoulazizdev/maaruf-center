<?php
/**
 * Page principale de gestion des traductions - Version Améliorée
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

// Récupérer l'instance du système de traduction
$translation_system = new TrainingCenterTranslationSystem();

// Paramètres de pagination et filtres
$current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$per_page = isset($_GET['per_page']) ? max(10, min(100, intval($_GET['per_page']))) : 25;
$filters = array(
    'language' => isset($_GET['language']) ? sanitize_text_field($_GET['language']) : '',
    'status' => isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '',
    'domain' => isset($_GET['domain']) ? sanitize_text_field($_GET['domain']) : '',
    'search' => isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '',
    'orderby' => isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'last_modified',
    'order' => isset($_GET['order']) ? sanitize_text_field($_GET['order']) : 'DESC'
);

// Récupérer les données
$data = $translation_system->get_translations($current_page, $per_page, $filters);
$statistics = $translation_system->get_statistics();
$domains = $translation_system->get_domains();
?>

<div class="wrap tc-translations-admin">
    <div class="tc-header">
        <h1 class="wp-heading-inline">
            <i class="material-icons">translate</i>
            <?php _e('Gestion des Traductions', 'training-center'); ?>
            <span class="tc-version">v2.0</span>
        </h1>
        
        <!-- Boutons d'action -->
        <div class="tc-admin-actions">
            <button id="tc-add-translation" class="button button-primary">
                <i class="material-icons">add</i>
                <?php _e('Ajouter une Traduction', 'training-center'); ?>
            </button>
            <a href="<?php echo admin_url('admin.php?page=tc-translations-scan'); ?>" class="button button-secondary">
                <i class="material-icons">search</i>
                <?php _e('Scanner le Code', 'training-center'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=tc-translations-import-export'); ?>" class="button button-secondary">
                <i class="material-icons">import_export</i>
                <?php _e('Import/Export', 'training-center'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=tc-translations-validation'); ?>" class="button button-secondary">
                <i class="material-icons">check_circle</i>
                <?php _e('Validation', 'training-center'); ?>
            </a>
        </div>
    </div>

    <!-- Statistiques améliorées -->
    <div class="tc-stats-grid">
        <?php foreach ($statistics as $lang => $stats): ?>
        <div class="tc-stat-card" data-language="<?php echo $lang; ?>">
            <div class="tc-stat-header">
                <div class="tc-language-info">
                    <h3><?php echo strtoupper($lang); ?></h3>
                    <span class="tc-language-native">
                        <?php 
                        $lang_config = array('fr' => 'Français', 'ar' => 'العربية');
                        echo $lang_config[$lang] ?? $lang;
                        ?>
                    </span>
                </div>
                <div class="tc-stat-percentage <?php echo $stats['percentage'] >= 80 ? 'high' : ($stats['percentage'] >= 50 ? 'medium' : 'low'); ?>">
                    <?php echo $stats['percentage']; ?>%
                </div>
            </div>
            
            <div class="tc-stat-details">
                <div class="tc-stat-row">
                    <span class="tc-stat-label"><?php _e('Traduites', 'training-center'); ?></span>
                    <span class="tc-stat-value"><?php echo $stats['translated']; ?> / <?php echo $stats['total']; ?></span>
                </div>
                <div class="tc-stat-row">
                    <span class="tc-stat-label"><?php _e('Approuvées', 'training-center'); ?></span>
                    <span class="tc-stat-value"><?php echo $stats['approved']; ?> (<?php echo $stats['approval_rate']; ?>%)</span>
                </div>
                <div class="tc-stat-row">
                    <span class="tc-stat-label"><?php _e('Nouvelles', 'training-center'); ?></span>
                    <span class="tc-stat-value tc-stat-new"><?php echo $stats['new']; ?></span>
                </div>
                <?php if ($stats['outdated'] > 0): ?>
                <div class="tc-stat-row">
                    <span class="tc-stat-label"><?php _e('Obsolètes', 'training-center'); ?></span>
                    <span class="tc-stat-value tc-stat-outdated"><?php echo $stats['outdated']; ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="tc-progress-bar">
                <div class="tc-progress-fill" style="width: <?php echo $stats['percentage']; ?>%"></div>
                <div class="tc-progress-approved" style="width: <?php echo $stats['approval_rate']; ?>%"></div>
            </div>
            
            <div class="tc-stat-actions">
                <a href="<?php echo add_query_arg('language', $lang); ?>" class="tc-stat-link">
                    <?php _e('Voir tout', 'training-center'); ?>
                </a>
                <a href="<?php echo add_query_arg(array('language' => $lang, 'status' => 'new')); ?>" class="tc-stat-link">
                    <?php _e('À traduire', 'training-center'); ?>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Filtres améliorés -->
    <div class="tc-filters-section">
        <form method="get" class="tc-filters-form" id="tc-filters-form">
            <input type="hidden" name="page" value="tc-translations">
            
            <div class="tc-filters-row">
                <div class="tc-filter-group">
                    <label for="search"><?php _e('Rechercher', 'training-center'); ?></label>
                    <div class="tc-search-wrapper">
                        <input type="text" id="search" name="search" value="<?php echo esc_attr($filters['search']); ?>" 
                               placeholder="<?php _e('Rechercher dans les traductions...', 'training-center'); ?>">
                        <i class="material-icons tc-search-icon">search</i>
                    </div>
                </div>
                
                <div class="tc-filter-group">
                    <label for="language"><?php _e('Langue', 'training-center'); ?></label>
                    <select id="language" name="language" class="tc-select">
                        <option value=""><?php _e('Toutes les langues', 'training-center'); ?></option>
                        <option value="fr" <?php selected($filters['language'], 'fr'); ?>>🇫🇷 Français</option>
                        <option value="ar" <?php selected($filters['language'], 'ar'); ?>>🇸🇦 العربية</option>
                    </select>
                </div>
                
                <div class="tc-filter-group">
                    <label for="status"><?php _e('Statut', 'training-center'); ?></label>
                    <select id="status" name="status" class="tc-select">
                        <option value=""><?php _e('Tous les statuts', 'training-center'); ?></option>
                        <option value="new" <?php selected($filters['status'], 'new'); ?>><?php _e('Nouveau', 'training-center'); ?></option>
                        <option value="translated" <?php selected($filters['status'], 'translated'); ?>><?php _e('Traduit', 'training-center'); ?></option>
                        <option value="approved" <?php selected($filters['status'], 'approved'); ?>><?php _e('Approuvé', 'training-center'); ?></option>
                        <option value="outdated" <?php selected($filters['status'], 'outdated'); ?>><?php _e('Obsolète', 'training-center'); ?></option>
                        <option value="fuzzy" <?php selected($filters['status'], 'fuzzy'); ?>><?php _e('Incertain', 'training-center'); ?></option>
                    </select>
                </div>
                
                <?php if (!empty($domains)): ?>
                <div class="tc-filter-group">
                    <label for="domain"><?php _e('Domaine', 'training-center'); ?></label>
                    <select id="domain" name="domain" class="tc-select">
                        <option value=""><?php _e('Tous les domaines', 'training-center'); ?></option>
                        <?php foreach ($domains as $domain): ?>
                        <option value="<?php echo esc_attr($domain); ?>" <?php selected($filters['domain'], $domain); ?>>
                            <?php echo esc_html($domain); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="tc-filters-row">
                <div class="tc-filter-group">
                    <label for="orderby"><?php _e('Trier par', 'training-center'); ?></label>
                    <select id="orderby" name="orderby" class="tc-select">
                        <option value="last_modified" <?php selected($filters['orderby'], 'last_modified'); ?>><?php _e('Dernière modification', 'training-center'); ?></option>
                        <option value="original_text" <?php selected($filters['orderby'], 'original_text'); ?>><?php _e('Texte original', 'training-center'); ?></option>
                        <option value="status" <?php selected($filters['orderby'], 'status'); ?>><?php _e('Statut', 'training-center'); ?></option>
                        <option value="created_at" <?php selected($filters['orderby'], 'created_at'); ?>><?php _e('Date de création', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="tc-filter-group">
                    <label for="order"><?php _e('Ordre', 'training-center'); ?></label>
                    <select id="order" name="order" class="tc-select">
                        <option value="DESC" <?php selected($filters['order'], 'DESC'); ?>><?php _e('Décroissant', 'training-center'); ?></option>
                        <option value="ASC" <?php selected($filters['order'], 'ASC'); ?>><?php _e('Croissant', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="tc-filter-group">
                    <label for="per_page"><?php _e('Par page', 'training-center'); ?></label>
                    <select id="per_page" name="per_page" class="tc-select">
                        <option value="10" <?php selected($per_page, 10); ?>>10</option>
                        <option value="25" <?php selected($per_page, 25); ?>>25</option>
                        <option value="50" <?php selected($per_page, 50); ?>>50</option>
                        <option value="100" <?php selected($per_page, 100); ?>>100</option>
                    </select>
                </div>
                
                <div class="tc-filter-actions">
                    <button type="submit" class="button button-primary">
                        <i class="material-icons">filter_list</i>
                        <?php _e('Filtrer', 'training-center'); ?>
                    </button>
                    
                    <a href="<?php echo admin_url('admin.php?page=tc-translations'); ?>" class="button">
                        <i class="material-icons">clear</i>
                        <?php _e('Réinitialiser', 'training-center'); ?>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Actions en lot améliorées -->
    <div class="tc-bulk-actions">
        <div class="tc-bulk-selection">
            <select id="tc-bulk-action-select" class="tc-select">
                <option value=""><?php _e('Actions en lot', 'training-center'); ?></option>
                <option value="delete"><?php _e('Supprimer', 'training-center'); ?></option>
                <option value="mark_translated"><?php _e('Marquer comme traduit', 'training-center'); ?></option>
                <option value="mark_approved"><?php _e('Marquer comme approuvé', 'training-center'); ?></option>
                <option value="mark_new"><?php _e('Marquer comme nouveau', 'training-center'); ?></option>
                <option value="mark_outdated"><?php _e('Marquer comme obsolète', 'training-center'); ?></option>
            </select>
            <button id="tc-apply-bulk-action" class="button" disabled>
                <i class="material-icons">play_arrow</i>
                <?php _e('Appliquer', 'training-center'); ?>
            </button>
        </div>
        
        <div class="tc-bulk-info">
            <span id="tc-selected-count">0</span> <?php _e('élément(s) sélectionné(s)', 'training-center'); ?>
        </div>
        
        <div class="tc-results-info">
            <?php printf(__('Affichage de %d à %d sur %d traductions', 'training-center'), 
                ($current_page - 1) * $per_page + 1,
                min($current_page * $per_page, $data['total']),
                $data['total']
            ); ?>
        </div>
    </div>

    <!-- Tableau des traductions amélioré -->
    <div class="tc-translations-table-container">
        <table class="wp-list-table widefat fixed striped tc-translations-table">
            <thead>
                <tr>
                    <td class="manage-column column-cb check-column">
                        <input type="checkbox" id="tc-select-all">
                    </td>
                    <th class="manage-column column-original sortable">
                        <a href="<?php echo add_query_arg(array('orderby' => 'original_text', 'order' => $filters['order'] === 'ASC' ? 'DESC' : 'ASC')); ?>">
                            <?php _e('Texte Original', 'training-center'); ?>
                            <?php if ($filters['orderby'] === 'original_text'): ?>
                                <i class="material-icons"><?php echo $filters['order'] === 'ASC' ? 'arrow_upward' : 'arrow_downward'; ?></i>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th class="manage-column column-translation"><?php _e('Traduction', 'training-center'); ?></th>
                    <th class="manage-column column-language"><?php _e('Langue', 'training-center'); ?></th>
                    <th class="manage-column column-status sortable">
                        <a href="<?php echo add_query_arg(array('orderby' => 'status', 'order' => $filters['order'] === 'ASC' ? 'DESC' : 'ASC')); ?>">
                            <?php _e('Statut', 'training-center'); ?>
                            <?php if ($filters['orderby'] === 'status'): ?>
                                <i class="material-icons"><?php echo $filters['order'] === 'ASC' ? 'arrow_upward' : 'arrow_downward'; ?></i>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th class="manage-column column-context"><?php _e('Contexte', 'training-center'); ?></th>
                    <th class="manage-column column-modified sortable">
                        <a href="<?php echo add_query_arg(array('orderby' => 'last_modified', 'order' => $filters['order'] === 'ASC' ? 'DESC' : 'ASC')); ?>">
                            <?php _e('Modifié', 'training-center'); ?>
                            <?php if ($filters['orderby'] === 'last_modified'): ?>
                                <i class="material-icons"><?php echo $filters['order'] === 'ASC' ? 'arrow_upward' : 'arrow_downward'; ?></i>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th class="manage-column column-actions"><?php _e('Actions', 'training-center'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['translations'])): ?>
                <tr>
                    <td colspan="8" class="tc-no-translations">
                        <div class="tc-empty-state">
                            <i class="material-icons">translate</i>
                            <h3><?php _e('Aucune traduction trouvée', 'training-center'); ?></h3>
                            <p><?php _e('Commencez par scanner votre code pour détecter les chaînes traduisibles.', 'training-center'); ?></p>
                            <a href="<?php echo admin_url('admin.php?page=tc-translations-scan'); ?>" class="button button-primary">
                                <i class="material-icons">search</i>
                                <?php _e('Scanner le Code', 'training-center'); ?>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($data['translations'] as $translation): ?>
                    <tr data-id="<?php echo $translation->id; ?>" data-hash="<?php echo esc_attr($translation->hash); ?>">
                        <th scope="row" class="check-column">
                            <input type="checkbox" class="tc-translation-checkbox" value="<?php echo $translation->id; ?>">
                        </th>
                        <td class="column-original">
                            <div class="tc-original-wrapper">
                                <strong class="tc-original-text" 
                                        data-original="<?php echo esc_attr($translation->original_text); ?>"
                                        data-id="<?php echo $translation->id; ?>">
                                    <?php echo esc_html(wp_trim_words($translation->original_text, 10)); ?>
                                </strong>
                                <?php if (strlen($translation->original_text) > 100): ?>
                                    <button class="tc-expand-text" title="<?php _e('Voir le texte complet', 'training-center'); ?>">
                                        <i class="material-icons">expand_more</i>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <?php if ($translation->file_path): ?>
                                <div class="tc-file-info">
                                    <i class="material-icons">description</i>
                                    <code><?php echo esc_html($translation->file_path); ?>:<?php echo $translation->line_number; ?></code>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="column-translation">
                            <div class="tc-translation-field" 
                                 data-id="<?php echo $translation->id; ?>" 
                                 data-translation="<?php echo esc_attr($translation->translated_text); ?>"
                                 data-language="<?php echo esc_attr($translation->language); ?>">
                                <?php if (empty($translation->translated_text)): ?>
                                    <span class="tc-no-translation">
                                        <i class="material-icons">translate</i>
                                        <?php _e('Non traduit', 'training-center'); ?>
                                    </span>
                                <?php else: ?>
                                    <div class="tc-translation-text">
                                        <?php echo esc_html(wp_trim_words($translation->translated_text, 10)); ?>
                                    </div>
                                    <?php if (strlen($translation->translated_text) > 100): ?>
                                        <button class="tc-expand-translation" title="<?php _e('Voir la traduction complète', 'training-center'); ?>">
                                            <i class="material-icons">expand_more</i>
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="column-language">
                            <span class="tc-language-badge tc-language-<?php echo $translation->language; ?>">
                                <?php 
                                $flags = array('fr' => '🇫🇷', 'ar' => '🇸🇦');
                                echo $flags[$translation->language] ?? '';
                                ?>
                                <?php echo strtoupper($translation->language); ?>
                            </span>
                        </td>
                        <td class="column-status">
                            <span class="tc-status tc-status-<?php echo $translation->status; ?>" data-status="<?php echo $translation->status; ?>">
                                <?php
                                $status_icons = array(
                                    'new' => 'fiber_new',
                                    'translated' => 'check',
                                    'approved' => 'verified',
                                    'outdated' => 'warning',
                                    'fuzzy' => 'help'
                                );
                                $status_labels = array(
                                    'new' => __('Nouveau', 'training-center'),
                                    'translated' => __('Traduit', 'training-center'),
                                    'approved' => __('Approuvé', 'training-center'),
                                    'outdated' => __('Obsolète', 'training-center'),
                                    'fuzzy' => __('Incertain', 'training-center')
                                );
                                ?>
                                <i class="material-icons"><?php echo $status_icons[$translation->status] ?? 'help'; ?></i>
                                <?php echo $status_labels[$translation->status] ?? $translation->status; ?>
                            </span>
                        </td>
                        <td class="column-context">
                            <?php if ($translation->context): ?>
                                <div class="tc-context" data-context="<?php echo esc_attr($translation->context); ?>">
                                    <i class="material-icons">info</i>
                                    <?php echo esc_html(wp_trim_words($translation->context, 5)); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="column-modified">
                            <div class="tc-modified-info">
                                <time datetime="<?php echo $translation->last_modified; ?>" title="<?php echo $translation->last_modified; ?>">
                                    <?php echo human_time_diff(strtotime($translation->last_modified)); ?> ago
                                </time>
                                <?php if ($translation->translator): ?>
                                    <div class="tc-translator">
                                        <i class="material-icons">person</i>
                                        <?php echo esc_html($translation->translator); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="column-actions">
                            <div class="tc-action-buttons">
                                <button class="button button-small tc-edit-translation" 
                                        data-id="<?php echo $translation->id; ?>"
                                        title="<?php _e('Éditer', 'training-center'); ?>">
                                    <i class="material-icons">edit</i>
                                </button>
                                <button class="button button-small tc-quick-approve" 
                                        data-id="<?php echo $translation->id; ?>"
                                        title="<?php _e('Approuver', 'training-center'); ?>"
                                        <?php echo $translation->status === 'approved' ? 'disabled' : ''; ?>>
                                    <i class="material-icons">verified</i>
                                </button>
                                <button class="button button-small tc-view-history" 
                                        data-id="<?php echo $translation->id; ?>"
                                        title="<?php _e('Historique', 'training-center'); ?>">
                                    <i class="material-icons">history</i>
                                </button>
                                <button class="button button-small tc-delete-translation" 
                                        data-id="<?php echo $translation->id; ?>"
                                        title="<?php _e('Supprimer', 'training-center'); ?>">
                                    <i class="material-icons">delete</i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination améliorée -->
    <?php if ($data['pages'] > 1): ?>
    <div class="tc-pagination">
        <div class="tc-pagination-info">
            <?php printf(__('Page %d sur %d', 'training-center'), $current_page, $data['pages']); ?>
        </div>
        
        <div class="tc-pagination-links">
            <?php
            $pagination_args = array(
                'base' => add_query_arg('paged', '%#%'),
                'format' => '',
                'total' => $data['pages'],
                'current' => $current_page,
                'prev_text' => '<i class="material-icons">chevron_left</i> ' . __('Précédent', 'training-center'),
                'next_text' => __('Suivant', 'training-center') . ' <i class="material-icons">chevron_right</i>',
                'show_all' => false,
                'end_size' => 1,
                'mid_size' => 2
            );
            echo paginate_links($pagination_args);
            ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal d'édition amélioré -->
<div id="tc-edit-modal" class="tc-modal" style="display: none;">
    <div class="tc-modal-content">
        <div class="tc-modal-header">
            <h2 id="tc-modal-title"><?php _e('Éditer la Traduction', 'training-center'); ?></h2>
            <button class="tc-modal-close">
                <i class="material-icons">close</i>
            </button>
        </div>
        <div class="tc-modal-body">
            <form id="tc-edit-form">
                <input type="hidden" id="tc-edit-id">
                <input type="hidden" id="tc-edit-hash">
                
                <div class="tc-form-row">
                    <div class="tc-form-group tc-form-group-full">
                        <label for="tc-edit-original"><?php _e('Texte Original', 'training-center'); ?></label>
                        <textarea id="tc-edit-original" rows="3" readonly></textarea>
                    </div>
                </div>
                
                <div class="tc-form-row">
                    <div class="tc-form-group">
                        <label for="tc-edit-language"><?php _e('Langue', 'training-center'); ?></label>
                        <select id="tc-edit-language">
                            <option value="fr">🇫🇷 Français</option>
                            <option value="ar">🇸🇦 العربية</option>
                        </select>
                    </div>
                    
                    <div class="tc-form-group">
                        <label for="tc-edit-status"><?php _e('Statut', 'training-center'); ?></label>
                        <select id="tc-edit-status">
                            <option value="new"><?php _e('Nouveau', 'training-center'); ?></option>
                            <option value="translated"><?php _e('Traduit', 'training-center'); ?></option>
                            <option value="approved"><?php _e('Approuvé', 'training-center'); ?></option>
                            <option value="fuzzy"><?php _e('Incertain', 'training-center'); ?></option>
                            <option value="outdated"><?php _e('Obsolète', 'training-center'); ?></option>
                        </select>
                    </div>
                </div>
                
                <div class="tc-form-row">
                    <div class="tc-form-group tc-form-group-full">
                        <label for="tc-edit-context"><?php _e('Contexte (optionnel)', 'training-center'); ?></label>
                        <input type="text" id="tc-edit-context" placeholder="<?php _e('Contexte d\'utilisation', 'training-center'); ?>">
                    </div>
                </div>
                
                <div class="tc-form-row">
                    <div class="tc-form-group tc-form-group-full">
                        <label for="tc-edit-translation"><?php _e('Traduction', 'training-center'); ?></label>
                        <textarea id="tc-edit-translation" rows="4" placeholder="<?php _e('Saisir la traduction...', 'training-center'); ?>"></textarea>
                        <div class="tc-translation-help">
                            <small><?php _e('Utilisez Ctrl+Entrée pour sauvegarder rapidement', 'training-center'); ?></small>
                        </div>
                    </div>
                </div>
                
                <div class="tc-form-row">
                    <div class="tc-form-group tc-form-group-full">
                        <label for="tc-edit-notes"><?php _e('Notes (optionnel)', 'training-center'); ?></label>
                        <textarea id="tc-edit-notes" rows="2" placeholder="<?php _e('Notes pour les traducteurs...', 'training-center'); ?>"></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="tc-modal-footer">
            <button type="button" class="button tc-modal-close"><?php _e('Annuler', 'training-center'); ?></button>
            <button type="button" id="tc-save-and-next" class="button button-secondary">
                <i class="material-icons">skip_next</i>
                <?php _e('Sauvegarder et Suivant', 'training-center'); ?>
            </button>
            <button type="button" id="tc-save-translation" class="button button-primary">
                <i class="material-icons">save</i>
                <?php _e('Sauvegarder', 'training-center'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Modal d'historique -->
<div id="tc-history-modal" class="tc-modal" style="display: none;">
    <div class="tc-modal-content">
        <div class="tc-modal-header">
            <h2><?php _e('Historique de la Traduction', 'training-center'); ?></h2>
            <button class="tc-modal-close">
                <i class="material-icons">close</i>
            </button>
        </div>
        <div class="tc-modal-body">
            <div id="tc-history-content">
                <!-- Contenu chargé via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Modal de texte complet -->
<div id="tc-text-modal" class="tc-modal" style="display: none;">
    <div class="tc-modal-content">
        <div class="tc-modal-header">
            <h2 id="tc-text-modal-title"><?php _e('Texte Complet', 'training-center'); ?></h2>
            <button class="tc-modal-close">
                <i class="material-icons">close</i>
            </button>
        </div>
        <div class="tc-modal-body">
            <div id="tc-text-modal-content"></div>
        </div>
    </div>
</div>

<!-- Overlay -->
<div id="tc-modal-overlay" class="tc-modal-overlay" style="display: none;"></div>