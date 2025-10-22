/**
 * Customizer Live Preview
 */

(function($) {
    'use strict';
    
    // Hero slides
    for (let i = 1; i <= 5; i++) {
        // Slide title
        wp.customize(`hero_slide_${i}_title`, function(value) {
            value.bind(function(newval) {
                $(`.hero-slide:nth-child(${i}) .hero-title`).text(newval);
            });
        });
        
        // Slide subtitle
        wp.customize(`hero_slide_${i}_subtitle`, function(value) {
            value.bind(function(newval) {
                $(`.hero-slide:nth-child(${i}) .hero-subtitle`).text(newval);
            });
        });
        
        // Slide CTA text
        wp.customize(`hero_slide_${i}_cta_text`, function(value) {
            value.bind(function(newval) {
                $(`.hero-slide:nth-child(${i}) .btn-primary`).text(newval);
            });
        });
    }
    
    // Hero statistics
    for (let i = 1; i <= 3; i++) {
        wp.customize(`hero_stat_${i}_number`, function(value) {
            value.bind(function(newval) {
                $(`.stat-item:nth-child(${i}) .stat-number`).attr('data-target', newval).text(newval);
            });
        });
        
        wp.customize(`hero_stat_${i}_label`, function(value) {
            value.bind(function(newval) {
                $(`.stat-item:nth-child(${i}) .stat-label`).text(newval);
            });
        });
    }
    
    // About section
    wp.customize('about_title', function(value) {
        value.bind(function(newval) {
            $('.about-section .section-title').text(newval);
        });
    });
    
    wp.customize('about_description', function(value) {
        value.bind(function(newval) {
            $('.about-section .section-description').text(newval);
        });
    });
    
    // CTA section
    wp.customize('cta_title', function(value) {
        value.bind(function(newval) {
            $('.cta-section .cta-title').text(newval);
        });
    });
    
    wp.customize('cta_description', function(value) {
        value.bind(function(newval) {
            $('.cta-section .cta-description').text(newval);
        });
    });
    
    wp.customize('cta_button_text', function(value) {
        value.bind(function(newval) {
            $('.cta-section .btn-white').text(newval);
        });
    });
    
})(jQuery);


/**
 * Customizer JavaScript pour l'ordre des sections
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        // Initialiser le tri pour l'ordre des sections
        initSectionsOrder();
    });

    function initSectionsOrder() {
        var $sortable = $('#sections-order-sortable');
        var $input = $sortable.siblings('input[type="hidden"]');

        if ($sortable.length && $input.length) {
            // Initialiser jQuery UI Sortable
            $sortable.sortable({
                handle: '.section-handle',
                placeholder: 'ui-sortable-placeholder',
                forcePlaceholderSize: true,
                tolerance: 'pointer',
                cursor: 'move',
                opacity: 0.8,
                revert: 200,
                
                start: function(event, ui) {
                    // Ajouter une classe lors du début du tri
                    $sortable.addClass('ui-sortable-sorting');
                    ui.placeholder.height(ui.item.outerHeight());
                },
                
                stop: function(event, ui) {
                    // Retirer la classe à la fin du tri
                    $sortable.removeClass('ui-sortable-sorting');
                    
                    // Animation de retour
                    ui.item.effect('highlight', {
                        color: '#0073aa'
                    }, 500);
                },
                
                update: function(event, ui) {
                    // Mettre à jour l'ordre des sections
                    updateSectionsOrder();
                }
            });

            // Rendre le sortable plus accessible
            $sortable.disableSelection();
        }

        // Fonction pour mettre à jour l'ordre
        function updateSectionsOrder() {
            var order = [];
            $sortable.find('.section-item').each(function() {
                var sectionKey = $(this).data('section');
                if (sectionKey) {
                    order.push(sectionKey);
                }
            });
            
            var orderString = order.join(',');
            $input.val(orderString).trigger('change');
            
            // Déclencher l'événement de changement pour le customizer
            wp.customize.instance($input.attr('data-customize-setting-link')).set(orderString);
        }

        // Mettre à jour les indicateurs de statut quand les sections sont activées/désactivées
        wp.customize.bind('ready', function() {
            // Écouter les changements sur tous les contrôles de section enabled
            var sectionKeys = ['hero', 'stats', 'about', 'formations', 'why_us', 'testimonials', 'team', 'cta'];
            
            sectionKeys.forEach(function(sectionKey) {
                var settingKey = sectionKey + '_section_enabled';
                
                if (wp.customize.has(settingKey)) {
                    wp.customize(settingKey, function(setting) {
                        setting.bind(function(enabled) {
                            updateSectionStatus(sectionKey, enabled);
                        });
                    });
                }
            });
        });

        // Fonction pour mettre à jour le statut visuel d'une section
        function updateSectionStatus(sectionKey, enabled) {
            var $sectionItem = $sortable.find('.section-item[data-section="' + sectionKey + '"]');
            var $indicator = $sectionItem.find('.status-indicator');
            
            if (enabled) {
                $indicator.removeClass('disabled').addClass('enabled').text('●');
            } else {
                $indicator.removeClass('enabled').addClass('disabled').text('○');
            }
        }

        // Ajouter des effets visuels supplémentaires
        $sortable.on('mouseenter', '.section-item', function() {
            $(this).addClass('section-hover');
        }).on('mouseleave', '.section-item', function() {
            $(this).removeClass('section-hover');
        });
    }

    // Animation CSS supplémentaire via JavaScript
    var style = $('<style>').appendTo('head');
    style.text(`
        .section-hover {
            transform: translateX(5px);
            transition: transform 0.2s ease;
        }
        
        .section-item.ui-sortable-helper {
            z-index: 999999;
        }
        
        .sections-order-list .section-item:active {
            transform: scale(0.98);
        }
    `);

})(jQuery);