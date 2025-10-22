<?php
/**
 * Interface d'Administration des Examens - Architecture Modulaire
 * 
 * Cette interface utilise le nouveau système modulaire :
 * - ExamCoreSystem (gestion de base)
 * - ExamGradesSystem (notes)
 * - ExamConvocationsSystem (convocations)
 * - ExamReportCardsSystem (bulletins)
 * - ExamScheduleSystem (emplois du temps)
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'training-center'));
}

// Récupérer les données
$formations = get_posts(array('post_type' => 'formation', 'posts_per_page' => -1, 'orderby' => 'title'));
$instructors = get_users(array('role__in' => array('administrator', 'instructor'), 'orderby' => 'display_name'));

// Initialiser le système de base des examens
global $exam_core_system;
if (!$exam_core_system) {
    $exam_core_system = new ExamCoreSystem();
}

$sessions = $exam_core_system->get_exam_sessions();

// Récupérer les examens avec filtres
$filters = array();
if (isset($_GET['formation_id']) && $_GET['formation_id'] != '') {
    $filters['formation_id'] = intval($_GET['formation_id']);
}
if (isset($_GET['session_id']) && $_GET['session_id'] != '') {
    $filters['session_id'] = intval($_GET['session_id']);
}
if (isset($_GET['status']) && $_GET['status'] != '') {
    $filters['status'] = sanitize_text_field($_GET['status']);
}

$exams = $exam_core_system->get_exams($filters);

// Pagination
$per_page = 20;
$current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$total_exams = count($exams);
$total_pages = ceil($total_exams / $per_page);
$offset = ($current_page - 1) * $per_page;
$exams = array_slice($exams, $offset, $per_page);
?>

<div class="wrap">
    <h1 class="wp-heading-inline"><?php _e('Gestion des Examens', 'training-center'); ?></h1>
    
    <!-- Statistiques rapides -->
    <div class="exam-stats-overview" style="margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 5px;">
        <h3><?php _e('Vue d\'ensemble', 'training-center'); ?></h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div style="text-align: center; padding: 10px; background: white; border-radius: 3px;">
                <strong><?php echo count($exams); ?></strong><br>
                <?php _e('Examens', 'training-center'); ?>
            </div>
            <div style="text-align: center; padding: 10px; background: white; border-radius: 3px;">
                <strong><?php echo count($formations); ?></strong><br>
                <?php _e('Formations', 'training-center'); ?>
            </div>
            <div style="text-align: center; padding: 10px; background: white; border-radius: 3px;">
                <strong><?php echo count($instructors); ?></strong><br>
                <?php _e('Instructeurs', 'training-center'); ?>
            </div>
            <div style="text-align: center; padding: 10px; background: white; border-radius: 3px;">
                <strong><?php echo count($sessions); ?></strong><br>
                <?php _e('Sessions', 'training-center'); ?>
            </div>
        </div>
    </div>

    <!-- Actions principales -->
    <div class="exam-main-actions" style="margin: 20px 0; padding: 15px; background: #e8f5e8; border-radius: 5px;">
        <h3><?php _e('Actions Principales', 'training-center'); ?></h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <button type="button" class="button button-primary" onclick="showCreateExamModal()">
                <span class="dashicons dashicons-plus-alt"></span>
                <?php _e('Créer un Examen', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showGenerateConvocationsModal()">
                <span class="dashicons dashicons-pdf"></span>
                <?php _e('Générer Convocations', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showGradesModal()">
                <span class="dashicons dashicons-chart-bar"></span>
                <?php _e('Saisir Notes', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showReportCardsModal()">
                <span class="dashicons dashicons-media-document"></span>
                <?php _e('Générer Bulletins', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="showScheduleModal()">
                <span class="dashicons dashicons-calendar-alt"></span>
                <?php _e('Emploi du Temps', 'training-center'); ?>
            </button>
            
            <button type="button" class="button button-secondary" onclick="exportExamData()">
                <span class="dashicons dashicons-download"></span>
                <?php _e('Exporter Données', 'training-center'); ?>
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="exam-filters" style="margin: 20px 0; padding: 15px; background: #fff3cd; border-radius: 5px;">
        <h3><?php _e('Filtres', 'training-center'); ?></h3>
        <form method="get" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="training-center-exams">
            
            <div>
                <label for="formation_id"><?php _e('Formation:', 'training-center'); ?></label>
                <select name="formation_id" id="formation_id" style="width: 100%;">
                    <option value=""><?php _e('Toutes les formations', 'training-center'); ?></option>
                    <?php foreach ($formations as $formation): ?>
                        <option value="<?php echo $formation->ID; ?>" <?php selected(isset($_GET['formation_id']) ? $_GET['formation_id'] : '', $formation->ID); ?>>
                            <?php echo esc_html($formation->post_title); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="session_id"><?php _e('Session:', 'training-center'); ?></label>
                <select name="session_id" id="session_id" style="width: 100%;">
                    <option value=""><?php _e('Toutes les sessions', 'training-center'); ?></option>
                    <?php foreach ($sessions as $session): ?>
                        <option value="<?php echo $session->id; ?>" <?php selected(isset($_GET['session_id']) ? $_GET['session_id'] : '', $session->id); ?>>
                            <?php echo esc_html($session->session_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="status"><?php _e('Statut:', 'training-center'); ?></label>
                <select name="status" id="status" style="width: 100%;">
                    <option value=""><?php _e('Tous les statuts', 'training-center'); ?></option>
                    <option value="draft" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'draft'); ?>><?php _e('Brouillon', 'training-center'); ?></option>
                    <option value="published" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'published'); ?>><?php _e('Publié', 'training-center'); ?></option>
                    <option value="completed" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'completed'); ?>><?php _e('Terminé', 'training-center'); ?></option>
                    <option value="cancelled" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'cancelled'); ?>><?php _e('Annulé', 'training-center'); ?></option>
                </select>
            </div>
            
            <div>
                <button type="submit" class="button button-primary"><?php _e('Filtrer', 'training-center'); ?></button>
                <a href="?page=training-center-exams" class="button button-secondary"><?php _e('Réinitialiser', 'training-center'); ?></a>
            </div>
        </form>
    </div>

    <!-- Liste des examens -->
    <div class="exam-list" style="margin: 20px 0;">
        <h3><?php _e('Liste des Examens', 'training-center'); ?></h3>
        
        <?php if (empty($exams)): ?>
            <div style="padding: 20px; text-align: center; background: #f9f9f9; border-radius: 5px;">
                <p><?php _e('Aucun examen trouvé pour les critères sélectionnés.', 'training-center'); ?></p>
            </div>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Titre', 'training-center'); ?></th>
                        <th><?php _e('Formation', 'training-center'); ?></th>
                        <th><?php _e('Date', 'training-center'); ?></th>
                        <th><?php _e('Heure', 'training-center'); ?></th>
                        <th><?php _e('Salle', 'training-center'); ?></th>
                        <th><?php _e('Instructeur', 'training-center'); ?></th>
                        <th><?php _e('Type', 'training-center'); ?></th>
                        <th><?php _e('Statut', 'training-center'); ?></th>
                        <th><?php _e('Actions', 'training-center'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exams as $exam): ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html($exam->exam_title); ?></strong>
                                <div class="row-actions">
                                    <span class="edit">
                                        <a href="#" onclick="showEditExamModal(<?php echo $exam->id; ?>)"><?php _e('Modifier', 'training-center'); ?></a> |
                                    </span>
                                    <span class="delete">
                                        <a href="#" onclick="deleteExam(<?php echo $exam->id; ?>)" style="color: #a00;"><?php _e('Supprimer', 'training-center'); ?></a>
                                    </span>
                                </div>
                            </td>
                            <td><?php echo esc_html($exam->formation_title); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($exam->exam_date)); ?></td>
                            <td><?php echo date('H:i', strtotime($exam->exam_time)); ?></td>
                            <td><?php echo esc_html($exam->room); ?></td>
                            <td><?php echo esc_html($exam->instructor_name); ?></td>
                            <td><?php echo get_exam_type_label($exam->exam_type); ?></td>
                            <td>
                                <span class="exam-status exam-status-<?php echo $exam->status; ?>">
                                    <?php echo get_status_label($exam->status); ?>
                                </span>
                            </td>
                            <td>
                                <div class="exam-actions">
                                    <button type="button" class="button button-small" onclick="showEditExamModal(<?php echo $exam->id; ?>)" title="<?php _e('Modifier', 'training-center'); ?>">
                                        <span class="dashicons dashicons-edit"></span>
                                    </button>
                                    
                                    <button type="button" class="button button-small" onclick="generateConvocation(<?php echo $exam->id; ?>)" title="<?php _e('Générer Convocation', 'training-center'); ?>">
                                        <span class="dashicons dashicons-pdf"></span>
                                    </button>
                                    
                                    <button type="button" class="button button-small" onclick="enterGrades(<?php echo $exam->id; ?>)" title="<?php _e('Saisir Notes', 'training-center'); ?>">
                                        <span class="dashicons dashicons-chart-bar"></span>
                                    </button>
                                    
                                    <button type="button" class="button button-small" onclick="viewSchedule(<?php echo $exam->id; ?>)" title="<?php _e('Voir Planning', 'training-center'); ?>">
                                        <span class="dashicons dashicons-calendar-alt"></span>
                                    </button>
                                    
                                    <button type="button" class="button button-small button-link-delete" onclick="deleteExam(<?php echo $exam->id; ?>)" title="<?php _e('Supprimer', 'training-center'); ?>">
                                        <span class="dashicons dashicons-trash"></span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="tablenav-pages">
                    <span class="pagination-links">
                        <?php
                        $pagination_args = array(
                            'base' => add_query_arg('paged', '%#%'),
                            'format' => '',
                            'prev_text' => __('&laquo;'),
                            'next_text' => __('&raquo;'),
                            'total' => $total_pages,
                            'current' => $current_page
                        );
                        echo paginate_links($pagination_args);
                        ?>
                    </span>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Variables JavaScript globales -->
<script>
window.ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
window.exam_nonce = '<?php echo wp_create_nonce('exam_nonce'); ?>';
window.grade_nonce = '<?php echo wp_create_nonce('grade_nonce'); ?>';
window.convocation_nonce = '<?php echo wp_create_nonce('convocation_nonce'); ?>';
window.report_card_nonce = '<?php echo wp_create_nonce('report_card_nonce'); ?>';
window.schedule_nonce = '<?php echo wp_create_nonce('schedule_nonce'); ?>';

// Données pour les modals
window.formations = <?php echo json_encode(array_map(function($f) { return array('id' => $f->ID, 'title' => $f->post_title); }, $formations)); ?>;
window.instructors = <?php echo json_encode(array_map(function($i) { return array('id' => $i->ID, 'name' => $i->display_name); }, $instructors)); ?>;
window.sessions = <?php echo json_encode($sessions); ?>;
</script>

<!-- Inclure les modals -->
<?php include get_template_directory() . '/admin/exam-modals-new.php'; ?>

<!-- Styles CSS -->
<style>
.exam-status {
    padding: 4px 8px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.exam-status-draft { background: #f0f0f0; color: #666; }
.exam-status-published { background: #e8f5e8; color: #2d5a2d; }
.exam-status-completed { background: #e3f2fd; color: #1976d2; }
.exam-status-cancelled { background: #ffebee; color: #d32f2f; }

.exam-actions {
    display: flex;
    gap: 5px;
}

.exam-actions .button {
    padding: 2px 6px;
    height: auto;
}

.exam-actions .dashicons {
    font-size: 16px;
    width: 16px;
    height: 16px;
}

.exam-stats-overview,
.exam-main-actions,
.exam-filters {
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.exam-main-actions .button {
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: center;
    padding: 12px 20px;
    height: auto;
}

.exam-main-actions .dashicons {
    font-size: 18px;
    width: 18px;
    height: 18px;
}
</style>

<?php
/**
 * Obtenir le libellé du type d'examen
 */
function get_exam_type_label($exam_type) {
    $labels = array(
        'theoretical' => __('Théorique', 'training-center'),
        'practical' => __('Pratique', 'training-center'),
        'both' => __('Théorique et Pratique', 'training-center')
    );
    
    return isset($labels[$exam_type]) ? $labels[$exam_type] : $exam_type;
}

/**
 * Obtenir le libellé du statut
 */
function get_status_label($status) {
    $labels = array(
        'draft' => __('Brouillon', 'training-center'),
        'published' => __('Publié', 'training-center'),
        'completed' => __('Terminé', 'training-center'),
        'cancelled' => __('Annulé', 'training-center')
    );
    
    return isset($labels[$status]) ? $labels[$status] : $status;
}
?> 