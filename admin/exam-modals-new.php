<?php
/**
 * Modals pour l'Interface d'Administration des Examens - Architecture Modulaire
 * 
 * Ce fichier contient tous les modals pour :
 * - Création/Modification d'examens
 * - Génération de convocations
 * - Saisie de notes
 * - Génération de bulletins
 * - Gestion des emplois du temps
 */

// Vérifier les permissions
if (!current_user_can('manage_students')) {
    return;
}

// Initialiser les systèmes
global $exam_core_system, $exam_grades_system, $exam_convocations_system, 
       $exam_report_cards_system, $exam_schedule_system;

if (!$exam_core_system) {
    $exam_core_system = new ExamCoreSystem();
}
if (!$exam_grades_system) {
    $exam_grades_system = new ExamGradesSystem();
}
if (!$exam_convocations_system) {
    $exam_convocations_system = new ExamConvocationsSystem();
}
if (!$exam_report_cards_system) {
    $exam_report_cards_system = new ExamReportCardsSystem();
}
if (!$exam_schedule_system) {
    $exam_schedule_system = new ExamScheduleSystem();
}

// Récupérer les données nécessaires
$formations = get_posts(array(
    'post_type' => 'formation',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'post_status' => 'publish'
));

$instructors = get_users(array(
    'role__in' => array('administrator', 'instructor'),
    'orderby' => 'display_name'
));
?>

<!-- Modal de Création d'Examen -->
<div id="createExamModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Créer un Nouvel Examen</h2>
        <form id="createExamForm">
            <div class="form-group">
                <label for="exam_title">Titre de l'examen *</label>
                <input type="text" id="exam_title" name="exam_title" required>
            </div>
            
            <div class="form-group">
                <label for="formation_id">Formation *</label>
                <select id="formation_id" name="formation_id" required>
                    <option value="">Sélectionner une formation</option>
                    <?php
                    if (!empty($formations)) {
                        foreach ($formations as $formation) {
                            echo '<option value="' . $formation->ID . '">' . esc_html($formation->post_title) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="instructor_id">Instructeur *</label>
                <select id="instructor_id" name="instructor_id" required>
                    <option value="">Sélectionner un instructeur</option>
                    <?php
                    if (!empty($instructors)) {
                        foreach ($instructors as $instructor) {
                            echo '<option value="' . $instructor->ID . '">' . esc_html($instructor->display_name) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="exam_type">Type d'examen *</label>
                <select id="exam_type" name="exam_type" required>
                    <option value="theoretical">Théorique</option>
                    <option value="practical">Pratique</option>
                    <option value="both">Théorique et Pratique</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="exam_date">Date de l'examen *</label>
                <input type="date" id="exam_date" name="exam_date" required>
            </div>
            
            <div class="form-group">
                <label for="exam_time">Heure de l'examen *</label>
                <input type="time" id="exam_time" name="exam_time" required>
            </div>
            
            <div class="form-group">
                <label for="duration">Durée (minutes) *</label>
                <input type="number" id="duration" name="duration" value="120" min="30" max="480" required>
            </div>
            
            <div class="form-group">
                <label for="room">Salle *</label>
                <input type="text" id="room" name="room" required>
            </div>
            
            <div class="form-group">
                <label for="session_id">Session *</label>
                <select id="session_id" name="session_id" required>
                    <option value="">Sélectionner une session</option>
                    <option value="1">Session 1</option>
                    <option value="2">Session 2</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="year">Année *</label>
                <input type="number" id="year" name="year" value="<?php echo date('Y'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="3"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary">Créer l'examen</button>
                <button type="button" class="button button-secondary" onclick="closeModal('createExamModal')">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Génération de Convocations -->
<div id="generateConvocationsModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Générer les Convocations</h2>
        <form id="generateConvocationsForm">
            <div class="form-group">
                <label for="convocation_formation_id">Formation</label>
                <select id="convocation_formation_id" name="formation_id">
                    <option value="">Toutes les formations</option>
                    <?php foreach ($formations as $formation) { ?>
                        <option value="<?php echo $formation->ID; ?>"><?php echo esc_html($formation->post_title); ?></option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="convocation_session_id">Session</label>
                <select id="convocation_session_id" name="session_id">
                    <option value="">Toutes les sessions</option>
                    <option value="1">Session 1</option>
                    <option value="2">Session 2</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary">Générer les convocations</button>
                <button type="button" class="button button-secondary" onclick="closeModal('generateConvocationsModal')">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Saisie de Notes -->
<div id="gradesModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Saisir les Notes</h2>
        <form id="gradesForm">
            <div class="form-group">
                <label for="grades_exam_id">Examen</label>
                <select id="grades_exam_id" name="exam_id" required onchange="loadStudentsForGrades()">
                    <option value="">Sélectionner un examen</option>
                </select>
            </div>
            
            <div id="gradesTable" style="display: none;">
                <h3>Notes des Étudiants</h3>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Note Théorique</th>
                            <th>Note Pratique</th>
                            <th>Moyenne</th>
                        </tr>
                    </thead>
                    <tbody id="gradesTableBody">
                    </tbody>
                </table>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary">Sauvegarder les notes</button>
                <button type="button" class="button button-secondary" onclick="closeModal('gradesModal')">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Génération de Bulletins -->
<div id="reportCardsModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Générer les Bulletins</h2>
        <form id="reportCardsForm">
            <div class="form-group">
                <label for="report_cards_formation_id">Formation</label>
                <select id="report_cards_formation_id" name="formation_id" required>
                    <option value="">Sélectionner une formation</option>
                    <?php foreach ($formations as $formation) { ?>
                        <option value="<?php echo $formation->ID; ?>"><?php echo esc_html($formation->post_title); ?></option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="report_cards_session_id">Session</label>
                <select id="report_cards_session_id" name="session_id" required>
                    <option value="">Sélectionner une session</option>
                    <option value="1">Session 1</option>
                    <option value="2">Session 2</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="report_cards_year">Année</label>
                <input type="number" id="report_cards_year" name="year" value="<?php echo date('Y'); ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary">Générer les bulletins</button>
                <button type="button" class="button button-secondary" onclick="closeModal('reportCardsModal')">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Création/Modification d'Examen -->
<div id="exam-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h2 id="exam-modal-title"><?php _e('Créer un Examen', 'training-center'); ?></h2>
            <span class="close" onclick="closeModal('exam-modal')">&times;</span>
        </div>
        
        <form id="exam-form" onsubmit="saveExam(event)">
            <input type="hidden" name="action" value="create_exam">
            <input type="hidden" name="exam_id" id="exam_id">
            <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('exam_nonce'); ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="exam_title"><?php _e('Titre de l\'examen *', 'training-center'); ?></label>
                    <input type="text" id="exam_title" name="exam_title" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="formation_id"><?php _e('Formation *', 'training-center'); ?></label>
                    <select id="formation_id" name="formation_id" required onchange="loadSubjects()">
                        <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                        <?php
                        if (!empty($formations)) {
                            foreach ($formations as $formation) {
                                echo '<option value="' . $formation->ID . '">' . esc_html($formation->post_title) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="subject_id"><?php _e('Matière (optionnel)', 'training-center'); ?></label>
                    <select id="subject_id" name="subject_id">
                        <option value=""><?php _e('Utiliser la formation comme matière', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="instructor_id"><?php _e('Instructeur *', 'training-center'); ?></label>
                    <select id="instructor_id" name="instructor_id" required>
                        <option value=""><?php _e('Sélectionner un instructeur', 'training-center'); ?></option>
                        <?php
                        if (!empty($instructors)) {
                            foreach ($instructors as $instructor) {
                                echo '<option value="' . $instructor->ID . '">' . esc_html($instructor->display_name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="exam_type"><?php _e('Type d\'examen *', 'training-center'); ?></label>
                    <select id="exam_type" name="exam_type" required>
                        <option value="theoretical"><?php _e('Théorique', 'training-center'); ?></option>
                        <option value="practical"><?php _e('Pratique', 'training-center'); ?></option>
                        <option value="both"><?php _e('Théorique et Pratique', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="exam_date"><?php _e('Date *', 'training-center'); ?></label>
                    <input type="date" id="exam_date" name="exam_date" required>
                </div>
                
                <div class="form-group">
                    <label for="exam_time"><?php _e('Heure *', 'training-center'); ?></label>
                    <input type="time" id="exam_time" name="exam_time" required>
                </div>
                
                <div class="form-group">
                    <label for="duration"><?php _e('Durée (minutes) *', 'training-center'); ?></label>
                    <input type="number" id="duration" name="duration" value="120" min="30" max="480" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="room"><?php _e('Salle *', 'training-center'); ?></label>
                    <input type="text" id="room" name="room" required>
                </div>
                
                <div class="form-group">
                    <label for="session_id"><?php _e('Session *', 'training-center'); ?></label>
                    <select id="session_id" name="session_id" required>
                        <option value=""><?php _e('Sélectionner une session', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="year"><?php _e('Année *', 'training-center'); ?></label>
                    <input type="number" id="year" name="year" value="<?php echo date('Y'); ?>" min="2020" max="2030" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="status"><?php _e('Statut', 'training-center'); ?></label>
                    <select id="status" name="status">
                        <option value="draft"><?php _e('Brouillon', 'training-center'); ?></option>
                        <option value="published"><?php _e('Publié', 'training-center'); ?></option>
                        <option value="completed"><?php _e('Terminé', 'training-center'); ?></option>
                        <option value="cancelled"><?php _e('Annulé', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="notes"><?php _e('Notes', 'training-center'); ?></label>
                    <textarea id="notes" name="notes" rows="3"></textarea>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary"><?php _e('Sauvegarder', 'training-center'); ?></button>
                <button type="button" class="button button-secondary" onclick="closeModal('exam-modal')"><?php _e('Annuler', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Génération de Convocations -->
<div id="convocations-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2><?php _e('Générer des Convocations', 'training-center'); ?></h2>
            <span class="close" onclick="closeModal('convocations-modal')">&times;</span>
        </div>
        
        <form id="convocations-form" onsubmit="generateConvocations(event)">
            <input type="hidden" name="action" value="generate_bulk_convocations">
            <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('convocation_nonce'); ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="convocation_formation_id"><?php _e('Formation *', 'training-center'); ?></label>
                    <select id="convocation_formation_id" name="formation_id" required>
                        <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="convocation_session_id"><?php _e('Session *', 'training-center'); ?></label>
                    <select id="convocation_session_id" name="session_id" required>
                        <option value=""><?php _e('Sélectionner une session', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="convocation_format"><?php _e('Format', 'training-center'); ?></label>
                    <select id="convocation_format" name="format">
                        <option value="pdf"><?php _e('PDF uniquement', 'training-center'); ?></option>
                        <option value="email"><?php _e('Email uniquement', 'training-center'); ?></option>
                        <option value="both"><?php _e('PDF et Email', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary"><?php _e('Générer', 'training-center'); ?></button>
                <button type="button" class="button button-secondary" onclick="closeModal('convocations-modal')"><?php _e('Annuler', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Saisie de Notes -->
<div id="grades-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 1000px;">
        <div class="modal-header">
            <h2><?php _e('Saisie de Notes', 'training-center'); ?></h2>
            <span class="close" onclick="closeModal('grades-modal')">&times;</span>
        </div>
        
        <div id="grades-content">
            <div class="grades-info">
                <p><?php _e('Sélectionnez un examen pour saisir les notes :', 'training-center'); ?></p>
                <select id="grades_exam_select" onchange="loadGradesData()">
                    <option value=""><?php _e('Sélectionner un examen', 'training-center'); ?></option>
                </select>
            </div>
            
            <div id="grades-table-container" style="display: none;">
                <table id="grades-table" class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Étudiant', 'training-center'); ?></th>
                            <th><?php _e('Numéro', 'training-center'); ?></th>
                            <th><?php _e('Note Théorique', 'training-center'); ?></th>
                            <th><?php _e('Note Pratique', 'training-center'); ?></th>
                            <th><?php _e('Moyenne', 'training-center'); ?></th>
                            <th><?php _e('Commentaires', 'training-center'); ?></th>
                        </tr>
                    </thead>
                    <tbody id="grades-tbody">
                        <!-- Rempli dynamiquement -->
                    </tbody>
                </table>
                
                <div class="grades-summary">
                    <p><strong><?php _e('Moyenne générale :', 'training-center'); ?></strong> <span id="general-average">-</span></p>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="button button-primary" onclick="saveGrades()"><?php _e('Sauvegarder', 'training-center'); ?></button>
                    <button type="button" class="button button-secondary" onclick="closeModal('grades-modal')"><?php _e('Annuler', 'training-center'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Génération de Bulletins -->
<div id="report-cards-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2><?php _e('Générer des Bulletins', 'training-center'); ?></h2>
            <span class="close" onclick="closeModal('report-cards-modal')">&times;</span>
        </div>
        
        <form id="report-cards-form" onsubmit="generateReportCards(event)">
            <input type="hidden" name="action" value="generate_bulk_report_cards">
            <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('report_card_nonce'); ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="report_card_formation_id"><?php _e('Formation *', 'training-center'); ?></label>
                    <select id="report_card_formation_id" name="formation_id" required>
                        <option value=""><?php _e('Sélectionner une formation', 'training-center'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="report_card_session_id"><?php _e('Session *', 'training-center'); ?></label>
                    <select id="report_card_session_id" name="session_id" required>
                        <option value=""><?php _e('Sélectionner une session', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="report_card_year"><?php _e('Année *', 'training-center'); ?></label>
                    <input type="number" id="report_card_year" name="year" value="<?php echo date('Y'); ?>" min="2020" max="2030" required>
                </div>
                
                <div class="form-group">
                    <label for="report_card_format"><?php _e('Format', 'training-center'); ?></label>
                    <select id="report_card_format" name="format">
                        <option value="pdf"><?php _e('PDF uniquement', 'training-center'); ?></option>
                        <option value="email"><?php _e('Email uniquement', 'training-center'); ?></option>
                        <option value="both"><?php _e('PDF et Email', 'training-center'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>
                        <input type="checkbox" id="include_ranking" name="include_ranking" value="1">
                        <?php _e('Inclure le classement', 'training-center'); ?>
                    </label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button button-primary"><?php _e('Générer', 'training-center'); ?></button>
                <button type="button" class="button button-secondary" onclick="closeModal('report-cards-modal')"><?php _e('Annuler', 'training-center'); ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Modal d'Emploi du Temps -->
<div id="schedule-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 1200px;">
        <div class="modal-header">
            <h2><?php _e('Emploi du Temps des Examens', 'training-center'); ?></h2>
            <span class="close" onclick="closeModal('schedule-modal')">&times;</span>
        </div>
        
        <div id="schedule-content">
            <div class="schedule-filters">
                <div class="form-row">
                    <div class="form-group">
                        <label for="schedule_formation_id"><?php _e('Formation:', 'training-center'); ?></label>
                        <select id="schedule_formation_id" onchange="loadScheduleData()">
                            <option value=""><?php _e('Toutes les formations', 'training-center'); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="schedule_session_id"><?php _e('Session:', 'training-center'); ?></label>
                        <select id="schedule_session_id" onchange="loadScheduleData()">
                            <option value=""><?php _e('Toutes les sessions', 'training-center'); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="schedule_date_from"><?php _e('Date de début:', 'training-center'); ?></label>
                        <input type="date" id="schedule_date_from" onchange="loadScheduleData()">
                    </div>
                    
                    <div class="form-group">
                        <label for="schedule_date_to"><?php _e('Date de fin:', 'training-center'); ?></label>
                        <input type="date" id="schedule_date_to" onchange="loadScheduleData()">
                    </div>
                </div>
            </div>
            
            <div id="schedule-table-container">
                <table id="schedule-table" class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Date', 'training-center'); ?></th>
                            <th><?php _e('Heure', 'training-center'); ?></th>
                            <th><?php _e('Examen', 'training-center'); ?></th>
                            <th><?php _e('Formation', 'training-center'); ?></th>
                            <th><?php _e('Instructeur', 'training-center'); ?></th>
                            <th><?php _e('Salle', 'training-center'); ?></th>
                            <th><?php _e('Type', 'training-center'); ?></th>
                            <th><?php _e('Statut', 'training-center'); ?></th>
                            <th><?php _e('Actions', 'training-center'); ?></th>
                        </tr>
                    </thead>
                    <tbody id="schedule-tbody">
                        <!-- Rempli dynamiquement -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Styles CSS pour les modals -->
<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 0;
    border-radius: 5px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    background: #f1f1f1;
    padding: 15px 20px;
    border-bottom: 1px solid #ddd;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 18px;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #000;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 3px;
    font-size: 14px;
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

.form-actions {
    padding: 15px 20px;
    border-top: 1px solid #ddd;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.grades-info,
.schedule-filters {
    padding: 15px 20px;
    background: #f9f9f9;
    border-bottom: 1px solid #ddd;
}

.grades-summary {
    padding: 15px 20px;
    background: #e8f5e8;
    border-top: 1px solid #ddd;
}

#grades-table-container,
#schedule-table-container {
    padding: 20px;
}

.exam-status {
    padding: 4px 8px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.exam-status-scheduled { background: #e3f2fd; color: #1976d2; }
.exam-status-in_progress { background: #fff3e0; color: #f57c00; }
.exam-status-completed { background: #e8f5e8; color: #388e3c; }
.exam-status-cancelled { background: #ffebee; color: #d32f2f; }

.grade-input {
    width: 60px;
    text-align: center;
}

.grade-average {
    font-weight: bold;
    color: #1976d2;
}

.loading {
    text-align: center;
    padding: 20px;
    color: #666;
}

.error {
    color: #d32f2f;
    padding: 10px;
    background: #ffebee;
    border-radius: 3px;
    margin: 10px 0;
}

.success {
    color: #388e3c;
    padding: 10px;
    background: #e8f5e8;
    border-radius: 3px;
    margin: 10px 0;
}
</style>

<!-- JavaScript pour les modals -->
<script>
// Fonctions de base pour les modals
function showModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Initialisation des données
document.addEventListener('DOMContentLoaded', function() {
    // Remplir les select avec les données globales
    populateFormations();
    populateInstructors();
    populateSessions();
    populateExams();
});

function populateFormations() {
    const selects = ['formation_id', 'convocation_formation_id', 'report_card_formation_id', 'schedule_formation_id'];
    selects.forEach(selectId => {
        const select = document.getElementById(selectId);
        if (select && window.formations) {
            window.formations.forEach(formation => {
                const option = document.createElement('option');
                option.value = formation.id;
                option.textContent = formation.title;
                select.appendChild(option);
            });
        }
    });
}

function populateInstructors() {
    const select = document.getElementById('instructor_id');
    if (select && window.instructors) {
        window.instructors.forEach(instructor => {
            const option = document.createElement('option');
            option.value = instructor.id;
            option.textContent = instructor.name;
            select.appendChild(option);
        });
    }
}

function populateSessions() {
    const selects = ['session_id', 'convocation_session_id', 'report_card_session_id', 'schedule_session_id'];
    selects.forEach(selectId => {
        const select = document.getElementById(selectId);
        if (select && window.sessions) {
            window.sessions.forEach(session => {
                const option = document.createElement('option');
                option.value = session.id;
                option.textContent = session.session_name;
                select.appendChild(option);
            });
        }
    });
}

function populateExams() {
    const select = document.getElementById('grades_exam_select');
    if (select) {
        // Cette fonction sera appelée après le chargement des examens
    }
}

// Fonctions pour les examens
function showCreateExamModal() {
    document.getElementById('exam-modal-title').textContent = 'Créer un Examen';
    document.getElementById('exam-form').reset();
    document.getElementById('exam_id').value = '';
    document.getElementById('exam-form').action.value = 'create_exam';
    showModal('exam-modal');
}

function showEditExamModal(examId) {
    // Charger les données de l'examen
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'get_exam',
            exam_id: examId,
            nonce: window.exam_nonce
        },
        success: function(response) {
            if (response.success) {
                const exam = response.data.data;
                document.getElementById('exam-modal-title').textContent = 'Modifier l\'Examen';
                document.getElementById('exam_id').value = exam.id;
                document.getElementById('exam_title').value = exam.exam_title;
                document.getElementById('formation_id').value = exam.formation_id;
                document.getElementById('instructor_id').value = exam.instructor_id;
                document.getElementById('exam_type').value = exam.exam_type;
                document.getElementById('exam_date').value = exam.exam_date;
                document.getElementById('exam_time').value = exam.exam_time;
                document.getElementById('duration').value = exam.duration;
                document.getElementById('room').value = exam.room;
                document.getElementById('session_id').value = exam.session_id;
                document.getElementById('year').value = exam.year;
                document.getElementById('status').value = exam.status;
                document.getElementById('notes').value = exam.notes || '';
                document.getElementById('exam-form').action.value = 'update_exam';
                showModal('exam-modal');
            } else {
                alert('Erreur lors du chargement de l\'examen: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

function saveExam(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const action = formData.get('action');
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: Object.fromEntries(formData),
        success: function(response) {
            if (response.success) {
                alert(response.data.message);
                closeModal('exam-modal');
                location.reload();
            } else {
                alert('Erreur: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

function deleteExam(examId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet examen ?')) {
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'delete_exam',
                exam_id: examId,
                nonce: window.exam_nonce
            },
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                    location.reload();
                } else {
                    alert('Erreur: ' + (response.data ? response.data.message : 'Erreur inconnue'));
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    }
}

// Fonctions pour les convocations
function showGenerateConvocationsModal() {
    showModal('convocations-modal');
}

function generateConvocations(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: Object.fromEntries(formData),
        success: function(response) {
            if (response.success) {
                alert(response.data.message);
                closeModal('convocations-modal');
            } else {
                alert('Erreur: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

// Fonctions pour les notes
function showGradesModal() {
    showModal('grades-modal');
}

function loadGradesData() {
    const examId = document.getElementById('grades_exam_select').value;
    if (!examId) {
        document.getElementById('grades-table-container').style.display = 'none';
        return;
    }
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'get_exam_grades',
            exam_id: examId,
            nonce: window.grade_nonce
        },
        success: function(response) {
            if (response.success) {
                populateGradesTable(response.data.grades);
                document.getElementById('grades-table-container').style.display = 'block';
            } else {
                alert('Erreur lors du chargement des notes: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

function populateGradesTable(grades) {
    const tbody = document.getElementById('grades-tbody');
    tbody.innerHTML = '';
    
    grades.forEach(grade => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${grade.student_name}</td>
            <td>${grade.student_number || '-'}</td>
            <td><input type="number" class="grade-input" name="theoretical_${grade.student_id}" value="${grade.theoretical_grade || ''}" min="0" max="20" step="0.5" onchange="calculateAverage(this)"></td>
            <td><input type="number" class="grade-input" name="practical_${grade.student_id}" value="${grade.practical_grade || ''}" min="0" max="20" step="0.5" onchange="calculateAverage(this)"></td>
            <td class="grade-average" id="average_${grade.student_id}">${grade.average_grade || '-'}</td>
            <td><input type="text" name="comments_${grade.student_id}" value="${grade.comments || ''}"></td>
        `;
        tbody.appendChild(row);
    });
    
    calculateGeneralAverage();
}

function calculateAverage(input) {
    const studentId = input.name.split('_')[1];
    const theoreticalInput = document.querySelector(`input[name="theoretical_${studentId}"]`);
    const practicalInput = document.querySelector(`input[name="practical_${studentId}"]`);
    const averageCell = document.getElementById(`average_${studentId}`);
    
    const theoretical = parseFloat(theoreticalInput.value) || 0;
    const practical = parseFloat(practicalInput.value) || 0;
    
    let average = 0;
    let count = 0;
    
    if (theoretical > 0) {
        average += theoretical;
        count++;
    }
    
    if (practical > 0) {
        average += practical;
        count++;
    }
    
    if (count > 0) {
        average = average / count;
        averageCell.textContent = average.toFixed(2);
    } else {
        averageCell.textContent = '-';
    }
    
    calculateGeneralAverage();
}

function calculateGeneralAverage() {
    const averages = Array.from(document.querySelectorAll('.grade-average')).map(cell => {
        const value = parseFloat(cell.textContent);
        return isNaN(value) ? 0 : value;
    }).filter(value => value > 0);
    
    if (averages.length > 0) {
        const generalAverage = averages.reduce((sum, avg) => sum + avg, 0) / averages.length;
        document.getElementById('general-average').textContent = generalAverage.toFixed(2);
    } else {
        document.getElementById('general-average').textContent = '-';
    }
}

function saveGrades() {
    const examId = document.getElementById('grades_exam_select').value;
    if (!examId) {
        alert('Veuillez sélectionner un examen.');
        return;
    }
    
    const grades = [];
    const rows = document.querySelectorAll('#grades-tbody tr');
    
    rows.forEach(row => {
        const studentId = row.querySelector('input').name.split('_')[1];
        const theoretical = row.querySelector(`input[name="theoretical_${studentId}"]`).value;
        const practical = row.querySelector(`input[name="practical_${studentId}"]`).value;
        const comments = row.querySelector(`input[name="comments_${studentId}"]`).value;
        
        if (theoretical || practical) {
            grades.push({
                student_id: studentId,
                theoretical_grade: theoretical || null,
                practical_grade: practical || null,
                comments: comments
            });
        }
    });
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'save_bulk_grades',
            exam_id: examId,
            grades: grades,
            nonce: window.grade_nonce
        },
        success: function(response) {
            if (response.success) {
                alert(response.data.message);
                closeModal('grades-modal');
            } else {
                alert('Erreur: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

// Fonctions pour les bulletins
function showReportCardsModal() {
    showModal('report-cards-modal');
}

function generateReportCards(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: Object.fromEntries(formData),
        success: function(response) {
            if (response.success) {
                alert(response.data.message);
                closeModal('report-cards-modal');
            } else {
                alert('Erreur: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

// Fonctions pour l'emploi du temps
function showScheduleModal() {
    showModal('schedule-modal');
    loadScheduleData();
}

function loadScheduleData() {
    const formationId = document.getElementById('schedule_formation_id').value;
    const sessionId = document.getElementById('schedule_session_id').value;
    const dateFrom = document.getElementById('schedule_date_from').value;
    const dateTo = document.getElementById('schedule_date_to').value;
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'get_exam_schedule',
            formation_id: formationId,
            session_id: sessionId,
            date_from: dateFrom,
            date_to: dateTo,
            nonce: window.schedule_nonce
        },
        success: function(response) {
            if (response.success) {
                populateScheduleTable(response.data.schedule);
            } else {
                alert('Erreur lors du chargement de l\'emploi du temps: ' + (response.data ? response.data.message : 'Erreur inconnue'));
            }
        },
        error: function() {
            alert('Erreur lors de la communication avec le serveur.');
        }
    });
}

function populateScheduleTable(schedule) {
    const tbody = document.getElementById('schedule-tbody');
    tbody.innerHTML = '';
    
    if (schedule.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" style="text-align: center;">Aucun examen programmé pour les critères sélectionnés.</td></tr>';
        return;
    }
    
    schedule.forEach(exam => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${formatDate(exam.exam_date)}</td>
            <td>${formatTime(exam.start_time)} - ${formatTime(exam.end_time)}</td>
            <td>${exam.exam_title}</td>
            <td>${exam.formation_title}</td>
            <td>${exam.instructor_display_name}</td>
            <td>${exam.room}</td>
            <td>${getExamTypeLabel(exam.exam_type)}</td>
            <td><span class="exam-status exam-status-${exam.status}">${getStatusLabel(exam.status)}</span></td>
            <td>
                <button type="button" class="button button-small" onclick="editSchedule(${exam.id})" title="Modifier">
                    <span class="dashicons dashicons-edit"></span>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
}

function formatTime(timeString) {
    return timeString.substring(0, 5);
}

function getExamTypeLabel(type) {
    const labels = {
        'theoretical': 'Théorique',
        'practical': 'Pratique',
        'both': 'Théorique et Pratique'
    };
    return labels[type] || type;
}

function getStatusLabel(status) {
    const labels = {
        'scheduled': 'Programmé',
        'in_progress': 'En cours',
        'completed': 'Terminé',
        'cancelled': 'Annulé'
    };
    return labels[status] || status;
}

// Fonctions utilitaires
function loadSubjects() {
    const formationId = document.getElementById('formation_id').value;
    const subjectSelect = document.getElementById('subject_id');
    
    // Pour l'instant, on utilise la formation comme matière
    // Cette fonction peut être étendue pour charger des matières spécifiques
    subjectSelect.innerHTML = '<option value="">Utiliser la formation comme matière</option>';
}

function exportExamData() {
    // Fonction pour exporter les données d'examen
    alert('Fonction d\'export à implémenter');
}

// Fonctions pour les actions rapides
function generateConvocation(examId) {
    if (confirm('Générer une convocation pour cet examen ?')) {
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'generate_bulk_convocations',
                exam_id: examId,
                nonce: window.convocation_nonce
            },
            success: function(response) {
                if (response.success) {
                    alert('Convocation générée avec succès');
                } else {
                    alert('Erreur: ' + (response.data ? response.data : 'Erreur inconnue'));
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    }
}

function enterGrades(examId) {
    document.getElementById('grades_exam_id').value = examId;
    showGradesModal();
    loadStudentsForGrades();
}

function viewSchedule(examId) {
    showScheduleModal();
}


// Fonctions pour les modales
function showCreateExamModal() {
    document.getElementById('exam-modal').style.display = 'block';
}

function showGenerateConvocationsModal() {
    document.getElementById('convocations-modal').style.display = 'block';
}

function showGradesModal() {
    document.getElementById('grades-modal').style.display = 'block';
    loadExamsForGrades();
}

function showReportCardsModal() {
    document.getElementById('report-cards-modal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Fonctions AJAX
function createExam() {
    const formData = new FormData(document.getElementById('exam-form'));
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'create_exam',
            nonce: window.exam_nonce,
            ...Object.fromEntries(formData)
        },
        success: function(response) {
            if (response.success) {
                alert('Examen créé avec succès !');
                closeModal('exam-modal');
                location.reload();
            } else {
                alert('Erreur : ' + response.data);
            }
        },
        error: function() {
            alert('Erreur lors de la création de l'examen');
        }
    });
}

function generateConvocations() {
    const formData = new FormData(document.getElementById('convocations-form'));
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'generate_bulk_convocations',
            nonce: window.convocation_nonce,
            ...Object.fromEntries(formData)
        },
        success: function(response) {
            if (response.success) {
                alert('Convocations générées avec succès !');
                closeModal('convocations-modal');
            } else {
                alert('Erreur : ' + response.data);
            }
        },
        error: function() {
            alert('Erreur lors de la génération des convocations');
        }
    });
}

function loadExamsForGrades() {
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'get_exams_list'
        },
        success: function(response) {
            if (response.success) {
                const select = document.getElementById('grades_exam_select');
                select.innerHTML = '<option value="">Sélectionner un examen</option>';
                
                response.data.forEach(function(exam) {
                    const option = document.createElement('option');
                    option.value = exam.id;
                    option.textContent = exam.exam_title;
                    select.appendChild(option);
                });
            }
        }
    });
}

function loadStudentsForGrades() {
    const examId = document.getElementById('grades_exam_select').value;
    if (!examId) return;
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'get_exam_students',
            exam_id: examId
        },
        success: function(response) {
            if (response.success) {
                displayGradesTable(response.data);
            }
        }
    });
}

function displayGradesTable(students) {
    const tableBody = document.getElementById('grades-tbody');
    tableBody.innerHTML = '';
    
    students.forEach(function(student) {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${student.name}</td>
            <td>${student.id}</td>
            <td><input type="number" step="0.01" min="0" max="20" name="theoretical_${student.id}" value="${student.theoretical_grade || ''}"></td>
            <td><input type="number" step="0.01" min="0" max="20" name="practical_${student.id}" value="${student.practical_grade || ''}"></td>
            <td><span class="average-display">${student.average_grade || '-'}</span></td>
            <td><input type="text" name="comments_${student.id}" value="${student.comments || ''}"></td>
        `;
        tableBody.appendChild(row);
    });
    
    document.getElementById('grades-table-container').style.display = 'block';
}

function saveGrades() {
    const formData = new FormData();
    formData.append('action', 'save_bulk_grades');
    formData.append('nonce', window.grade_nonce);
    
    // Récupérer toutes les notes saisies
    const theoreticalInputs = document.querySelectorAll('input[name^="theoretical_"]');
    const practicalInputs = document.querySelectorAll('input[name^="practical_"]');
    
    theoreticalInputs.forEach(function(input) {
        if (input.value) {
            formData.append(input.name, input.value);
        }
    });
    
    practicalInputs.forEach(function(input) {
        if (input.value) {
            formData.append(input.name, input.value);
        }
    });
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                alert('Notes sauvegardées avec succès !');
                closeModal('grades-modal');
            } else {
                alert('Erreur : ' + response.data);
            }
        },
        error: function() {
            alert('Erreur lors de la sauvegarde des notes');
        }
    });
}

function generateReportCards() {
    const formData = new FormData(document.getElementById('report-cards-form'));
    
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'generate_bulk_report_cards',
            nonce: window.report_card_nonce,
            ...Object.fromEntries(formData)
        },
        success: function(response) {
            if (response.success) {
                alert('Bulletins générés avec succès !');
                closeModal('report-cards-modal');
            } else {
                alert('Erreur : ' + response.data);
            }
        },
        error: function() {
            alert('Erreur lors de la génération des bulletins');
        }
    });
}

// Gestion des formulaires
document.addEventListener('DOMContentLoaded', function() {
    const examForm = document.getElementById('exam-form');
    const convocationsForm = document.getElementById('convocations-form');
    const reportCardsForm = document.getElementById('report-cards-form');
    
    if (examForm) {
        examForm.addEventListener('submit', function(e) {
            e.preventDefault();
            createExam();
        });
    }
    
    if (convocationsForm) {
        convocationsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            generateConvocations();
        });
    }
    
    if (reportCardsForm) {
        reportCardsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            generateReportCards();
        });
    }
});

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
}
    });
}
</script> 