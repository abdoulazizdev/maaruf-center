// Script pour amï¿½liorer l'interface du Customizer
(function($) {
    'use strict';
    
    // Ajouter des descriptions d'aide pour les icï¿½nes Font Awesome
    wp.customize.bind('ready', function() {
        
        // Crï¿½er un panneau d'aide pour les icï¿½nes
        var iconHelp = $('<div class="customize-control-description" style="background: #f7f7f7; padding: 10px; margin: 10px 0; border-left: 4px solid #0073aa;">' +
            '<strong>Icï¿½nes Font Awesome populaires :</strong><br>' +
            'o ï¿½ducation : fa-graduation-cap, fa-book, fa-chalkboard-teacher<br>' +
            'o Contact : fa-phone, fa-envelope, fa-map-marker-alt<br>' +
            'o Interface : fa-user, fa-users, fa-cog, fa-star<br>' +
            'o Mï¿½dias : fa-play, fa-pause, fa-download<br>' +
            'o Navigation : fa-arrow-right, fa-chevron-right, fa-angle-right<br>' +
            '<a href="https://fontawesome.com/icons" target="_blank">Voir toutes les icï¿½nes -></a>' +
            '</div>');
        
        // Ajouter l'aide aprï¿½s le premier contrï¿½le d'icï¿½ne
        $('#customize-control-sidebar_registration_icon').after(iconHelp);
        
        // Prï¿½visualisation en temps rï¿½el des icï¿½nes
        $('input[id*="_icon"]').on('input', function() {
            var iconClass = $(this).val();
            var preview = $(this).siblings('.icon-preview');
            
            if (preview.length === 0) {
                preview = $('<span class="icon-preview" style="margin-left: 10px; font-size: 16px;"></span>');
                $(this).after(preview);
            }
            
            preview.html('<i class="fas ' + iconClass + '"></i>');
        });
        
        // Initialiser les prï¿½visualisations
        $('input[id*="_icon"]').trigger('input');
    });
    
})(jQuery);