/**
 * JavaScript pour l'interface d'administration des traductions - Version 2.0
 */

(function($) {
    'use strict';

    // Variables globales
    let currentEditId = null;
    let selectedTranslations = [];
    let isScanning = false;
    let currentTranslationIndex = 0;
    let translationsForEditing = [];

    // Initialisation
    $(document).ready(function() {
        initializeEventListeners();
        initializeBulkActions();
        initializeModals();
        initializeKeyboardShortcuts();
        initializeTooltips();
        initializeAutoSave();
        loadTranslationHistory();
    });

    /**
     * Initialiser les écouteurs d'événements
     */
    function initializeEventListeners() {
        // Édition de traduction
        $(document).on('click', '.tc-edit-translation', handleEditTranslation);
        
        // Suppression de traduction
        $(document).on('click', '.tc-delete-translation', handleDeleteTranslation);
        
        // Approbation rapide
        $(document).on('click', '.tc-quick-approve', handleQuickApprove);
        
        // Historique
        $(document).on('click', '.tc-view-history', handleViewHistory);
        
        // Édition inline
        $(document).on('dblclick', '.tc-translation-field', handleInlineEdit);
        
        // Expansion de texte
        $(document).on('click', '.tc-expand-text, .tc-expand-translation', handleExpandText);
        
        // Sauvegarde de traduction
        $('#tc-save-translation').on('click', handleSaveTranslation);
        $('#tc-save-and-next').on('click', handleSaveAndNext);
        
        // Ajout de nouvelle traduction
        $('#tc-add-translation').on('click', handleAddTranslation);
        
        // Scanner le code
        $('#tc-start-scan').on('click', handleStartScan);
        
        // Export
        $('#tc-export-btn').on('click', handleExport);
        
        // Import
        $('#tc-import-file').on('change', handleFileSelect);
        $('#tc-import-btn').on('click', handleImport);
        
        // Fermeture des modales
        $('.tc-modal-close, .tc-modal-overlay').on('click', closeModals);
        
        // Sélection/désélection globale
        $('#tc-select-all').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.tc-translation-checkbox').prop('checked', isChecked);
            updateSelectedTranslations();
        });

        // Sélection individuelle
        $(document).on('change', '.tc-translation-checkbox', updateSelectedTranslations);

        // Actions en lot
        $('#tc-apply-bulk-action').on('click', handleBulkAction);

        // Filtres en temps réel
        $('#tc-filters-form input, #tc-filters-form select').on('change', debounce(function() {
            if ($(this).attr('id') !== 'search') {
                $('#tc-filters-form').submit();
            }
        }, 300));

        // Recherche en temps réel
        $('#search').on('input', debounce(function() {
            $('#tc-filters-form').submit();
        }, 500));

        // Drag & drop pour l'import
        initializeDragDrop();
    }

    /**
     * Gestion de l'édition de traduction améliorée
     */
    function handleEditTranslation(e) {
        e.preventDefault();
        
        const translationId = $(this).data('id');
        const row = $(`tr[data-id="${translationId}"]`);
        
        // Charger les données via AJAX pour être sûr d'avoir les dernières données
        showLoading($(this));
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_get_translation',
                id: translationId,
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    const translation = response.data;
                    populateEditModal(translation);
                    showModal('#tc-edit-modal');
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    /**
     * Remplir le modal d'édition avec les données
     */
    function populateEditModal(translation) {
        $('#tc-edit-id').val(translation.id);
        $('#tc-edit-hash').val(translation.hash);
        $('#tc-edit-original').val(translation.original_text);
        $('#tc-edit-translation').val(translation.translated_text || '');
        $('#tc-edit-language').val(translation.language);
        $('#tc-edit-context').val(translation.context || '');
        $('#tc-edit-notes').val(translation.notes || '');
        $('#tc-edit-status').val(translation.status);
        
        currentEditId = translation.id;
        
        // Mettre à jour le titre du modal
        const isNew = !translation.id;
        $('#tc-modal-title').text(isNew ? 
            tcTranslations.messages.add_translation || 'Ajouter une Traduction' : 
            tcTranslations.messages.edit_translation || 'Éditer la Traduction'
        );
        
        // Focus sur le champ de traduction
        setTimeout(() => {
            $('#tc-edit-translation').focus();
        }, 100);
    }

    /**
     * Gestion de l'édition inline améliorée
     */
    function handleInlineEdit(e) {
        e.preventDefault();
        
        const $field = $(this);
        const translationId = $field.data('id');
        const currentText = $field.data('translation') || '';
        const language = $field.data('language');
        
        // Éviter l'édition multiple
        if ($field.hasClass('editing')) {
            return;
        }
        
        $field.addClass('editing');
        
        // Sauvegarder le contenu HTML original
        const originalHtml = $field.html();
        
        // Créer le champ d'édition
        const $textarea = $('<textarea>')
            .val(currentText)
            .addClass('tc-inline-edit')
            .attr('dir', language === 'ar' ? 'rtl' : 'ltr')
            .css({
                width: '100%',
                minHeight: '60px',
                padding: '8px',
                border: '2px solid var(--tc-primary)',
                borderRadius: '4px',
                fontFamily: 'inherit',
                fontSize: 'inherit',
                resize: 'vertical',
                direction: language === 'ar' ? 'rtl' : 'ltr'
            });
        
        $field.html($textarea);
        $textarea.focus().select();
        
        // Fonction de sauvegarde
        function saveInlineEdit() {
            const newText = $textarea.val().trim();
            
            if (newText === currentText) {
                cancelEdit();
                return;
            }
            
            $field.html('<div class="tc-loading"><div class="tc-spinner"></div> ' + tcTranslations.messages.saving + '</div>');
            
            $.ajax({
                url: tcTranslations.ajax_url,
                type: 'POST',
                data: {
                    action: 'tc_save_translation',
                    id: translationId,
                    original_text: $field.closest('tr').find('.tc-original-text').data('original'),
                    translated_text: newText,
                    language: language,
                    nonce: tcTranslations.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Mettre à jour l'affichage et les données
                        $field.data('translation', newText);
                        
                        if (newText) {
                            $field.html('<div class="tc-translation-text">' + escapeHtml(newText) + '</div>');
                        } else {
                            $field.html('<span class="tc-no-translation"><i class="material-icons">translate</i> Non traduit</span>');
                        }
                        
                        // Mettre à jour le statut
                        const $statusCell = $field.closest('tr').find('.tc-status');
                        if (newText && !$statusCell.hasClass('tc-status-approved')) {
                            $statusCell.removeClass().addClass('tc-status tc-status-translated');
                            $statusCell.html('<i class="material-icons">check</i> Traduit');
                        }
                        
                        // Animation de succès
                        $field.addClass('tc-save-success');
                        setTimeout(() => $field.removeClass('tc-save-success'), 2000);
                        
                        showToast('success', tcTranslations.messages.saved);
                    } else {
                        cancelEdit();
                        showToast('error', response.data || tcTranslations.messages.error);
                    }
                },
                error: function() {
                    cancelEdit();
                    showToast('error', tcTranslations.messages.error);
                },
                complete: function() {
                    $field.removeClass('editing');
                }
            });
        }
        
        // Fonction d'annulation
        function cancelEdit() {
            $field.html(originalHtml).removeClass('editing');
        }
        
        // Événements
        $textarea.on('blur', saveInlineEdit);
        $textarea.on('keydown', function(e) {
            if (e.keyCode === 13 && e.ctrlKey) {
                e.preventDefault();
                saveInlineEdit();
            } else if (e.keyCode === 27) {
                e.preventDefault();
                cancelEdit();
            }
        });
    }

    /**
     * Gestion de l'approbation rapide
     */
    function handleQuickApprove(e) {
        e.preventDefault();
        
        const translationId = $(this).data('id');
        const $button = $(this);
        
        if ($button.prop('disabled')) {
            return;
        }
        
        showLoading($button);
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_bulk_action',
                action_type: 'mark_approved',
                ids: [translationId],
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    const $row = $button.closest('tr');
                    const $status = $row.find('.tc-status');
                    
                    $status.removeClass().addClass('tc-status tc-status-approved');
                    $status.html('<i class="material-icons">verified</i> Approuvé');
                    
                    $button.prop('disabled', true).addClass('tc-approved');
                    
                    showToast('success', 'Traduction approuvée !');
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    /**
     * Gestion de l'affichage de l'historique
     */
    function handleViewHistory(e) {
        e.preventDefault();
        
        const translationId = $(this).data('id');
        
        showLoading($(this));
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_get_translation_history',
                id: translationId,
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    displayHistory(response.data);
                    showModal('#tc-history-modal');
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    /**
     * Afficher l'historique dans le modal
     */
    function displayHistory(history) {
        let html = '<div class="tc-history-timeline">';
        
        if (history.length === 0) {
            html += '<p class="tc-no-history">Aucun historique disponible.</p>';
        } else {
            history.forEach(function(entry) {
                const actionIcons = {
                    'create': 'add_circle',
                    'update': 'edit',
                    'delete': 'delete',
                    'import_create': 'file_upload',
                    'import_update': 'sync',
                    'bulk_mark_approved': 'verified',
                    'bulk_mark_translated': 'check'
                };
                
                const icon = actionIcons[entry.action] || 'history';
                
                html += `
                    <div class="tc-history-entry">
                        <div class="tc-history-icon">
                            <i class="material-icons">${icon}</i>
                        </div>
                        <div class="tc-history-content">
                            <div class="tc-history-header">
                                <strong>${entry.user_name || 'Système'}</strong>
                                <span class="tc-history-action">${entry.action}</span>
                                <time>${formatDate(entry.timestamp)}</time>
                            </div>
                            ${entry.old_value !== entry.new_value ? `
                                <div class="tc-history-changes">
                                    ${entry.old_value ? `<div class="tc-old-value">- ${escapeHtml(entry.old_value)}</div>` : ''}
                                    ${entry.new_value ? `<div class="tc-new-value">+ ${escapeHtml(entry.new_value)}</div>` : ''}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            });
        }
        
        html += '</div>';
        $('#tc-history-content').html(html);
    }

    /**
     * Gestion de l'expansion de texte
     */
    function handleExpandText(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const $button = $(this);
        const $row = $button.closest('tr');
        const isOriginal = $button.hasClass('tc-expand-text');
        
        let title, content;
        
        if (isOriginal) {
            title = 'Texte Original Complet';
            content = $row.find('.tc-original-text').data('original');
        } else {
            title = 'Traduction Complète';
            content = $row.find('.tc-translation-field').data('translation');
        }
        
        $('#tc-text-modal-title').text(title);
        $('#tc-text-modal-content').html('<div class="tc-full-text">' + escapeHtml(content) + '</div>');
        
        showModal('#tc-text-modal');
    }

    /**
     * Gestion de la sauvegarde de traduction
     */
    function handleSaveTranslation(e) {
        e.preventDefault();
        
        const formData = getFormData();
        
        if (!validateFormData(formData)) {
            return;
        }
        
        showLoading($('#tc-save-translation'));
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_save_translation',
                ...formData,
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    closeModals();
                    
                    // Recharger la ligne ou ajouter une nouvelle ligne
                    if (formData.id) {
                        updateTableRow(formData.id, response.data.translation);
                    } else {
                        // Recharger la page pour voir la nouvelle traduction
                        location.reload();
                    }
                    
                    showToast('success', tcTranslations.messages.saved);
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    /**
     * Gestion de sauvegarder et suivant
     */
    function handleSaveAndNext(e) {
        e.preventDefault();
        
        const formData = getFormData();
        
        if (!validateFormData(formData)) {
            return;
        }
        
        showLoading($('#tc-save-and-next'));
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_save_translation',
                ...formData,
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Passer à la traduction suivante
                    loadNextTranslation();
                    showToast('success', tcTranslations.messages.saved);
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    /**
     * Récupérer les données du formulaire
     */
    function getFormData() {
        return {
            id: $('#tc-edit-id').val(),
            hash: $('#tc-edit-hash').val(),
            original_text: $('#tc-edit-original').val().trim(),
            translated_text: $('#tc-edit-translation').val().trim(),
            language: $('#tc-edit-language').val(),
            context: $('#tc-edit-context').val().trim(),
            notes: $('#tc-edit-notes').val().trim(),
            status: $('#tc-edit-status').val()
        };
    }

    /**
     * Valider les données du formulaire
     */
    function validateFormData(data) {
        if (!data.original_text) {
            showToast('error', 'Le texte original est requis');
            $('#tc-edit-original').focus();
            return false;
        }
        
        if (!data.language) {
            showToast('error', 'La langue est requise');
            $('#tc-edit-language').focus();
            return false;
        }
        
        return true;
    }

    /**
     * Mettre à jour une ligne du tableau
     */
    function updateTableRow(id, translation) {
        const $row = $(`tr[data-id="${id}"]`);
        
        if ($row.length) {
            // Mettre à jour les données
            $row.find('.tc-translation-field').data('translation', translation.translated_text);
            
            // Mettre à jour l'affichage
            if (translation.translated_text) {
                $row.find('.tc-translation-field').html('<div class="tc-translation-text">' + escapeHtml(translation.translated_text) + '</div>');
            } else {
                $row.find('.tc-translation-field').html('<span class="tc-no-translation"><i class="material-icons">translate</i> Non traduit</span>');
            }
            
            // Mettre à jour le statut
            const $status = $row.find('.tc-status');
            $status.removeClass().addClass('tc-status tc-status-' + translation.status);
            
            const statusIcons = {
                'new': 'fiber_new',
                'translated': 'check',
                'approved': 'verified',
                'outdated': 'warning',
                'fuzzy': 'help'
            };
            
            const statusLabels = {
                'new': 'Nouveau',
                'translated': 'Traduit',
                'approved': 'Approuvé',
                'outdated': 'Obsolète',
                'fuzzy': 'Incertain'
            };
            
            $status.html(`<i class="material-icons">${statusIcons[translation.status]}</i> ${statusLabels[translation.status]}`);
            
            // Animation de mise à jour
            $row.addClass('tc-row-updated');
            setTimeout(() => $row.removeClass('tc-row-updated'), 2000);
        }
    }

    /**
     * Charger la traduction suivante
     */
    function loadNextTranslation() {
        // Logique pour charger la traduction suivante
        // Pour l'instant, on ferme juste le modal
        closeModals();
    }

    /**
     * Gestion de l'ajout de nouvelle traduction
     */
    function handleAddTranslation(e) {
        e.preventDefault();
        
        // Réinitialiser le formulaire
        populateEditModal({
            id: '',
            hash: '',
            original_text: '',
            translated_text: '',
            language: 'fr',
            context: '',
            notes: '',
            status: 'new'
        });
        
        showModal('#tc-edit-modal');
    }

    /**
     * Initialiser les raccourcis clavier
     */
    function initializeKeyboardShortcuts() {
        $(document).on('keydown', function(e) {
            // Échap pour fermer les modales
            if (e.keyCode === 27) {
                closeModals();
            }
            
            // Ctrl+S pour sauvegarder dans le modal
            if (e.ctrlKey && e.keyCode === 83 && $('#tc-edit-modal').is(':visible')) {
                e.preventDefault();
                $('#tc-save-translation').click();
            }
            
            // Ctrl+Entrée pour sauvegarder et suivant
            if (e.ctrlKey && e.keyCode === 13 && $('#tc-edit-modal').is(':visible')) {
                e.preventDefault();
                $('#tc-save-and-next').click();
            }
        });
        
        // Raccourcis dans le textarea de traduction
        $('#tc-edit-translation').on('keydown', function(e) {
            if (e.ctrlKey && e.keyCode === 13) {
                e.preventDefault();
                $('#tc-save-translation').click();
            }
        });
    }

    /**
     * Initialiser la sauvegarde automatique
     */
    function initializeAutoSave() {
        let autoSaveTimer;
        
        $('#tc-edit-translation').on('input', function() {
            clearTimeout(autoSaveTimer);
            
            autoSaveTimer = setTimeout(function() {
                const formData = getFormData();
                
                if (formData.id && formData.translated_text && validateFormData(formData)) {
                    // Sauvegarde automatique silencieuse
                    $.ajax({
                        url: tcTranslations.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'tc_save_translation',
                            ...formData,
                            nonce: tcTranslations.nonce
                        },
                        success: function(response) {
                            if (response.success) {
                                // Indication visuelle discrète
                                $('#tc-edit-translation').addClass('tc-auto-saved');
                                setTimeout(() => $('#tc-edit-translation').removeClass('tc-auto-saved'), 1000);
                            }
                        }
                    });
                }
            }, 3000); // Sauvegarde après 3 secondes d'inactivité
        });
    }

    /**
     * Fonction utilitaire pour débouncer
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Formater une date
     */
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString();
    }

    /**
     * Échapper le HTML
     */
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // Réutiliser les fonctions existantes pour la compatibilité
    function initializeBulkActions() {
        $('#tc-bulk-action-select').on('change', function() {
            const hasSelection = selectedTranslations.length > 0;
            const hasAction = $(this).val() !== '';
            $('#tc-apply-bulk-action').prop('disabled', !(hasSelection && hasAction));
        });
    }

    function updateSelectedTranslations() {
        selectedTranslations = [];
        $('.tc-translation-checkbox:checked').each(function() {
            selectedTranslations.push($(this).val());
        });
        
        const hasSelection = selectedTranslations.length > 0;
        const hasAction = $('#tc-bulk-action-select').val() !== '';
        $('#tc-apply-bulk-action').prop('disabled', !(hasSelection && hasAction));
        
        // Mettre à jour le compteur
        $('#tc-selected-count').text(selectedTranslations.length);
        
        // Mettre à jour le checkbox "select all"
        const totalCheckboxes = $('.tc-translation-checkbox').length;
        const checkedCheckboxes = $('.tc-translation-checkbox:checked').length;
        
        $('#tc-select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
        $('#tc-select-all').prop('checked', checkedCheckboxes === totalCheckboxes && totalCheckboxes > 0);
    }

    function handleBulkAction(e) {
        e.preventDefault();
        
        const action = $('#tc-bulk-action-select').val();
        
        if (!action || selectedTranslations.length === 0) {
            return;
        }
        
        if (!confirm(tcTranslations.messages.bulk_confirm)) {
            return;
        }
        
        showLoading($(this));
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_bulk_action',
                action_type: action,
                ids: selectedTranslations,
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.data);
                    location.reload();
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    function handleDeleteTranslation(e) {
        e.preventDefault();
        
        if (!confirm(tcTranslations.messages.confirm_delete)) {
            return;
        }
        
        const translationId = $(this).data('id');
        
        showLoading($(this));
        
        $.ajax({
            url: tcTranslations.ajax_url,
            type: 'POST',
            data: {
                action: 'tc_delete_translation',
                id: translationId,
                nonce: tcTranslations.nonce
            },
            success: function(response) {
                if (response.success) {
                    $(`tr[data-id="${translationId}"]`).fadeOut(300, function() {
                        $(this).remove();
                        updateSelectedTranslations();
                    });
                    showToast('success', response.data);
                } else {
                    showToast('error', response.data || tcTranslations.messages.error);
                }
            },
            error: function() {
                showToast('error', tcTranslations.messages.error);
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    function initializeModals() {
        // Les événements sont déjà définis dans initializeEventListeners
    }

    function initializeTooltips() {
        // Ajouter des tooltips si nécessaire
        $('[title]').each(function() {
            $(this).tooltip();
        });
    }

    function initializeDragDrop() {
        const $uploadArea = $('#tc-upload-area');
        
        if ($uploadArea.length === 0) return;
        
        $uploadArea.on('click', function() {
            $('#tc-import-file').click();
        });
        
        $uploadArea.on('dragover dragenter', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('dragover');
        });
        
        $uploadArea.on('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('dragover');
        });
        
        $uploadArea.on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('dragover');
            
            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                const fileInput = document.getElementById('tc-import-file');
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                fileInput.files = dataTransfer.files;
                
                previewImportFile(file);
            }
        });
    }

    function loadTranslationHistory() {
        // Fonction pour charger l'historique si nécessaire
    }

    function showModal(selector) {
        $('body').addClass('tc-modal-open');
        $('#tc-modal-overlay').show();
        $(selector).show();
    }

    function closeModals() {
        $('body').removeClass('tc-modal-open');
        $('.tc-modal').hide();
        $('#tc-modal-overlay').hide();
        currentEditId = null;
    }

    function showLoading($element) {
        const originalHtml = $element.html();
        $element.data('original-html', originalHtml);
        $element.html('<div class="tc-loading"><div class="tc-spinner"></div></div>').prop('disabled', true);
    }

    function hideLoading() {
        $('[data-original-html]').each(function() {
            const $this = $(this);
            $this.html($this.data('original-html')).prop('disabled', false);
            $this.removeData('original-html');
        });
    }

    function showToast(type, message) {
        const iconMap = {
            success: 'check_circle',
            error: 'error',
            warning: 'warning',
            info: 'info'
        };
        
        const toast = $(`
            <div class="tc-toast ${type}">
                <i class="material-icons">${iconMap[type] || 'info'}</i>
                <span>${message}</span>
                <button class="tc-toast-close">
                    <i class="material-icons">close</i>
                </button>
            </div>
        `);
        
        $('body').append(toast);
        
        setTimeout(() => toast.addClass('show'), 100);
        
        toast.find('.tc-toast-close').on('click', function() {
            toast.removeClass('show');
            setTimeout(() => toast.remove(), 300);
        });
        
        setTimeout(() => {
            toast.removeClass('show');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    // Fonctions pour la compatibilité avec les autres parties du système
    function handleStartScan(e) {
        // Implémentation du scan
    }

    function handleExport(e) {
        // Implémentation de l'export
    }

    function handleFileSelect(e) {
        // Implémentation de la sélection de fichier
    }

    function handleImport(e) {
        // Implémentation de l'import
    }

    function previewImportFile(file) {
        // Implémentation de l'aperçu de fichier
    }

})(jQuery);