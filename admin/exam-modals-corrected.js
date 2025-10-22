jQuery(document).ready(function($) {
    // Variables globales
    var ajaxurl = ajaxurl || window.ajaxurl || '/wp-admin/admin-ajax.php';
    var nonce = window.exam_nonce || '';
    
    // Fonction pour ouvrir le modal de création d'examen
    window.showCreateExamModal = function() {
        $('#exam-modal').show();
        $('#exam-modal-title').text('Créer un Examen');
        $('#exam-form')[0].reset();
        $('#exam-form input[name="action"]').val('create_exam');
        $('#exam_id').val('');
        
        // Définir la date par défaut à aujourd'hui
        var today = new Date().toISOString().split('T')[0];
        $('#exam_date').val(today);
        
        // Définir l'année par défaut
        $('#year').val(new Date().getFullYear());
        
        // Définir l'heure par défaut
        $('#exam_time').val('09:00');
        
        // Définir la durée par défaut
        $('#duration').val('120');
    };
    
    // Fonction pour ouvrir le modal de modification d'examen
    window.showEditExamModal = function(examId) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'get_exam',
                exam_id: examId,
                nonce: nonce
            },
            success: function(response) {
                if (response.success) {
                    var exam = response.data;
                    $('#exam-modal').show();
                    $('#exam-modal-title').text('Modifier l\'Examen');
                    $('#exam-form input[name="action"]').val('update_exam');
                    $('#exam_id').val(exam.id);
                    $('#exam_title').val(exam.exam_title);
                    $('#formation_id').val(exam.formation_id);
                    $('#subject_id').val(exam.subject_id);
                    $('#instructor_id').val(exam.instructor_id);
                    $('#exam_type').val(exam.exam_type);
                    $('#exam_date').val(exam.exam_date);
                    $('#exam_time').val(exam.exam_time);
                    $('#duration').val(exam.duration);
                    $('#room').val(exam.room);
                    $('#session').val(exam.session);
                    $('#year').val(exam.year);
                    $('#notes').val(exam.notes);
                } else {
                    alert('Erreur lors du chargement de l\'examen: ' + response.data.message);
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    };
    
    // Gestion de la soumission du formulaire d'examen
    $('#exam-form').on('submit', function(e) {
        e.preventDefault();
        
        // Validation des champs obligatoires
        var requiredFields = ['exam_title', 'formation_id', 'instructor_id', 'exam_date', 'exam_time', 'room', 'session'];
        var isValid = true;
        
        requiredFields.forEach(function(field) {
            var value = $('#' + field).val();
            if (!value || value.trim() === '') {
                $('#' + field).addClass('error');
                isValid = false;
            } else {
                $('#' + field).removeClass('error');
            }
        });
        
        if (!isValid) {
            alert('Veuillez remplir tous les champs obligatoires.');
            return;
        }
        
        var formData = new FormData(this);
        formData.append('action', $(this).find('input[name="action"]').val());
        formData.append('nonce', nonce);
        
        // Afficher un indicateur de chargement
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.text('Enregistrement...').prop('disabled', true);
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                submitBtn.text(originalText).prop('disabled', false);
                
                if (response.success) {
                    alert(response.data.message);
                    $('#exam-modal').hide();
                    location.reload();
                } else {
                    alert('Erreur: ' + response.data.message);
                }
            },
            error: function() {
                submitBtn.text(originalText).prop('disabled', false);
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    });
    
    // Fonction pour ouvrir le modal de génération de convocations
    window.showConvocationsModal = function() {
        $('#convocations-modal').show();
    };
    
    // Fonction pour ouvrir le modal de saisie de notes
    window.showGradesModal = function(examId) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'get_exam_grades',
                exam_id: examId,
                nonce: nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#grades-modal').show();
                    // Remplir les données des notes
                    if (response.data.students) {
                        var html = '';
                        response.data.students.forEach(function(student) {
                            html += '<tr>';
                            html += '<td>' + student.name + '</td>';
                            html += '<td><input type="number" name="theoretical_' + student.id + '" value="' + (student.theoretical_grade || '') + '" min="0" max="20" step="0.5"></td>';
                            html += '<td><input type="number" name="practical_' + student.id + '" value="' + (student.practical_grade || '') + '" min="0" max="20" step="0.5"></td>';
                            html += '<td><input type="text" name="comments_' + student.id + '" value="' + (student.comments || '') + '"></td>';
                            html += '</tr>';
                        });
                        $('#grades-table tbody').html(html);
                    }
                } else {
                    alert('Erreur lors du chargement des notes: ' + response.data.message);
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    };
    
    // Fonction pour ouvrir le modal de génération de bulletins
    window.showReportCardsModal = function() {
        $('#report-cards-modal').show();
    };
    
    // Fonction pour ouvrir le modal d'emploi du temps
    window.showScheduleModal = function() {
        $('#schedule-modal').show();
    };
    
    // Gestion de la soumission du formulaire de convocations
    $('#convocations-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        formData.append('action', 'generate_bulk_convocations');
        formData.append('nonce', window.convocation_nonce || '');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                    $('#convocations-modal').hide();
                } else {
                    alert('Erreur: ' + response.data.message);
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    });
    
    // Gestion de la soumission du formulaire de notes
    $('#grades-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        formData.append('action', 'save_bulk_grades');
        formData.append('nonce', window.grade_nonce || '');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                    $('#grades-modal').hide();
                } else {
                    alert('Erreur: ' + response.data.message);
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    });
    
    // Gestion de la soumission du formulaire de bulletins
    $('#report-cards-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        formData.append('action', 'generate_bulk_report_cards');
        formData.append('nonce', window.report_card_nonce || '');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                    $('#report-cards-modal').hide();
                } else {
                    alert('Erreur: ' + response.data.message);
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    });
    
    // Gestion de la soumission du formulaire d'emploi du temps
    $('#schedule-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        formData.append('action', 'update_exam_schedule');
        formData.append('nonce', window.schedule_nonce || '');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                    $('#schedule-modal').hide();
                } else {
                    alert('Erreur: ' + response.data.message);
                }
            },
            error: function() {
                alert('Erreur lors de la communication avec le serveur.');
            }
        });
    });
    
    // Fermer le modal
    window.closeModal = function() {
        $('.modal').hide();
    };
    
    // Fermer le modal en cliquant à l'extérieur
    $('.modal').on('click', function(e) {
        if (e.target === this) {
            $(this).hide();
        }
    });
    
    // Fermer le modal avec la touche Escape
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('.modal').hide();
        }
    });
    
    // Fermer les modals en cliquant sur les boutons de fermeture
    $('.modal .button, .modal .close').on('click', function() {
        var modalId = $(this).closest('.modal').attr('id');
        $('#' + modalId).hide();
    });
    
    // Calcul automatique des moyennes
    $('input[name^="theoretical_"], input[name^="practical_"]').on('input', function() {
        var row = $(this).closest('tr');
        var theoretical = parseFloat(row.find('input[name^="theoretical_"]').val()) || 0;
        var practical = parseFloat(row.find('input[name^="practical_"]').val()) || 0;
        
        if (theoretical > 0 && practical > 0) {
            var average = ((theoretical + practical) / 2).toFixed(2);
            row.find('.average').text(average);
        } else if (theoretical > 0) {
            row.find('.average').text(theoretical.toFixed(2));
        } else if (practical > 0) {
            row.find('.average').text(practical.toFixed(2));
        } else {
            row.find('.average').text('-');
        }
    });
}); 