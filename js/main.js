/**
 * JavaScript principal pour le thème Centre de Formation
 */

(function($) {
    'use strict';

    // Variables globales
    var currentLanguage = training_center_ajax.current_lang || 'fr';
    
    // Initialisation au chargement du DOM
    $(document).ready(function() {
        initializeTheme();
        initializeFormHandlers();
        initializeAnimations();
        initializeMobileMenu();
        initializeLanguageSwitcher();
        initializeSlider();
    });

    /**
     * Initialisation générale du thème
     */
    function initializeTheme() {
        // Smooth scrolling pour les liens ancres
        $('a[href*="#"]:not([href="#"])').click(function() {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                    return false;
                }
            }
        });

        // Effet sticky pour le header
        $(window).scroll(function() {
            var scroll = $(window).scrollTop();
            if (scroll >= 50) {
                $('.site-header').addClass('scrolled');
            } else {
                $('.site-header').removeClass('scrolled');
            }
        });

        // Lazy loading pour les images
        if ('IntersectionObserver' in window) {
            var imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            $('.lazy').each(function() {
                imageObserver.observe(this);
            });
        }
    }

    /**
     * Initialisation du slider
     */
    function initializeSlider() {
        const slider = $('.slides-wrapper');
        const slides = $('.slide');
        const dots = $('.nav-dot');
        const prevBtn = $('.slider-prev');
        const nextBtn = $('.slider-next');
        
        if (slider.length === 0 || slides.length === 0) return;
        
        let currentSlide = 0;
        const totalSlides = slides.length;
        
        function updateSlider() {
            slider.css('transform', `translateX(-${currentSlide * 100}%)`);
            
            dots.each(function(index) {
                $(this).toggleClass('active', index === currentSlide);
                $(this).css('background', index === currentSlide ? 'white' : 'rgba(255,255,255,0.5)');
            });
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }
        
        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        }
        
        // Navigation par points
        dots.on('click', function() {
            currentSlide = $(this).index();
            updateSlider();
        });
        
        // Navigation par flèches
        nextBtn.on('click', nextSlide);
        prevBtn.on('click', prevSlide);
        
        // Auto-play
        setInterval(nextSlide, 5000);
        
        // Hover effects
        $('.slider-container').hover(
            function() {
                $('.slider-prev, .slider-next').css('background', 'rgba(255,255,255,0.8)');
            },
            function() {
                $('.slider-prev, .slider-next').css('background', 'rgba(255,255,255,0.2)');
            }
        );
        
        // Initialiser
        updateSlider();
    }

    /**
     * Gestion des formulaires
     */
    function initializeFormHandlers() {
        // Formulaire d'inscription
        $(document).on('submit', '#enrollment-form', function(e) {
            e.preventDefault();
            handleRegistrationForm($(this));
        });

        // Formulaire de newsletter
        $(document).on('submit', '.newsletter-form', function(e) {
            e.preventDefault();
            handleNewsletterForm($(this));
        });

        // Validation en temps réel
        $('input[type="email"]').on('blur', function() {
            validateEmail($(this));
        });

        $('input[type="tel"]').on('blur', function() {
            validatePhone($(this));
        });
    }

    /**
     * Gestion du formulaire d'inscription
     */
    function handleRegistrationForm($form) {
        var $submitBtn = $form.find('button[type="submit"]');
        var originalText = $submitBtn.text();
        
        // Validation côté client
        if (!validateRegistrationForm($form)) {
            return;
        }

        // État de chargement
        $submitBtn.prop('disabled', true).text(getTranslation('loading', 'Chargement...'));

        // Envoi AJAX
        var formData = new FormData($form[0]);
        formData.append('action', 'student_registration');

        $.ajax({
            url: training_center_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                    $form[0].reset();
                    // Redirection optionnelle
                    setTimeout(function() {
                        window.location.href = getPageUrl('dashboard');
                    }, 2000);
                } else {
                    showNotification(response.data.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                showNotification(getTranslation('ajax_error', 'Une erreur s\'est produite. Veuillez réessayer.'), 'error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).text(originalText);
            }
        });
    }

    /**
     * Gestion du formulaire de newsletter
     */
    function handleNewsletterForm($form) {
        var email = $form.find('input[type="email"]').val();
        
        if (!validateEmailAddress(email)) {
            showNotification(getTranslation('invalid_email', 'Adresse email invalide.'), 'error');
            return;
        }

        // Simulation d'envoi (remplacer par vraie logique)
        showNotification(getTranslation('newsletter_success', 'Inscription à la newsletter réussie!'), 'success');
        $form[0].reset();
    }

    /**
     * Validation du formulaire d'inscription
     */
    function validateRegistrationForm($form) {
        var isValid = true;
        var $fields = $form.find('input[required], select[required]');

        $fields.each(function() {
            var $field = $(this);
            var value = $field.val().trim();

            // Supprimer les erreurs précédentes
            $field.removeClass('error');
            $field.next('.error-message').remove();

            if (!value) {
                showFieldError($field, getTranslation('field_required', 'Ce champ est requis.'));
                isValid = false;
            } else if ($field.attr('type') === 'email' && !validateEmailAddress(value)) {
                showFieldError($field, getTranslation('invalid_email', 'Adresse email invalide.'));
                isValid = false;
            } else if ($field.attr('type') === 'tel' && !validatePhoneNumber(value)) {
                showFieldError($field, getTranslation('invalid_phone', 'Numéro de téléphone invalide.'));
                isValid = false;
            }
        });

        return isValid;
    }

    /**
     * Affichage d'erreur sur un champ
     */
    function showFieldError($field, message) {
        $field.addClass('error');
        $field.after('<div class="error-message" style="color: var(--error-color); font-size: 12px; margin-top: 5px;">' + message + '</div>');
    }

    /**
     * Validation d'email
     */
    function validateEmail($field) {
        var email = $field.val().trim();
        if (email && !validateEmailAddress(email)) {
            showFieldError($field, getTranslation('invalid_email', 'Adresse email invalide.'));
            return false;
        }
        return true;
    }

    /**
     * Validation de téléphone
     */
    function validatePhone($field) {
        var phone = $field.val().trim();
        if (phone && !validatePhoneNumber(phone)) {
            showFieldError($field, getTranslation('invalid_phone', 'Numéro de téléphone invalide.'));
            return false;
        }
        return true;
    }

    /**
     * Validation d'adresse email
     */
    function validateEmailAddress(email) {
        var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    /**
     * Validation de numéro de téléphone
     */
    function validatePhoneNumber(phone) {
        var re = /^[\+]?[0-9\s\-\(\)]{10,}$/;
        return re.test(phone);
    }

    /**
     * Animations au scroll
     */
    function initializeAnimations() {
        if ('IntersectionObserver' in window) {
            var animationObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                        animationObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            // Observer les éléments à animer
            $('.formation-card, .event-card, .team-member, .section-title, .advantage-card').each(function() {
                animationObserver.observe(this);
            });
        }

        // Animation des compteurs (si présents)
        $('.stat-number').each(function() {
            var $this = $(this);
            var target = $this.data('target');
            
            if (target) {
                animateCounter($this, target);
            }
        });
    }

    /**
     * Animation des compteurs
     */
    function animateCounter($element, target) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var current = 0;
                    var targetNum = parseInt(target.toString().replace(/\D/g, '')) || 0;
                    var increment = targetNum / 100;
                    var timer = setInterval(function() {
                        current += increment;
                        if (current >= targetNum) {
                            current = targetNum;
                            clearInterval(timer);
                        }
                        $element.text(Math.floor(current) + target.toString().replace(/\d/g, ''));
                    }, 20);
                    observer.unobserve(entry.target);
                }
            });
        });
        
        observer.observe($element[0]);
    }

    /**
     * Menu mobile
     */
    function initializeMobileMenu() {
        // Créer le bouton menu mobile s'il n'existe pas
        if (!$('.mobile-menu-toggle').length) {
            var $toggle = $('<button class="mobile-menu-toggle" aria-label="Menu">☰</button>');
            $('.header-content').prepend($toggle);
        }

        $(document).on('click', '.mobile-menu-toggle', function() {
            $('.main-navigation').toggleClass('mobile-menu-open');
            $(this).toggleClass('active');
        });

        // Fermer le menu en cliquant sur un lien
        $(document).on('click', '.main-navigation a', function() {
            if ($(window).width() <= 768) {
                $('.main-navigation').removeClass('mobile-menu-open');
                $('.mobile-menu-toggle').removeClass('active');
            }
        });

        // Fermer le menu au redimensionnement
        $(window).resize(function() {
            if ($(window).width() > 768) {
                $('.main-navigation').removeClass('mobile-menu-open');
                $('.mobile-menu-toggle').removeClass('active');
            }
        });
    }

    /**
     * Sélecteur de langue
     */
    function initializeLanguageSwitcher() {
        $(document).on('click', '.language-switcher a', function(e) {
            e.preventDefault();
            
            var href = $(this).attr('href');
            if (href && href !== '#') {
                // Sauvegarder la position de scroll
                sessionStorage.setItem('scrollPosition', $(window).scrollTop());
                
                // Rediriger vers la nouvelle langue
                window.location.href = href;
            }
        });

        // Restaurer la position de scroll après changement de langue
        if (sessionStorage.getItem('scrollPosition')) {
            $(window).scrollTop(sessionStorage.getItem('scrollPosition'));
            sessionStorage.removeItem('scrollPosition');
        }
    }

    /**
     * Système de notifications
     */
    function showNotification(message, type) {
        type = type || 'info';
        
        var $notification = $('<div class="notification notification-' + type + '">' + message + '</div>');
        
        // Styles
        $notification.css({
            position: 'fixed',
            top: '20px',
            right: '20px',
            background: type === 'success' ? 'var(--success-color)' : 
                       type === 'error' ? 'var(--error-color)' : 
                       type === 'warning' ? 'var(--warning-color)' : 'var(--primary-color)',
            color: 'white',
            padding: '15px 20px',
            borderRadius: '6px',
            boxShadow: '0 5px 20px rgba(0,0,0,0.2)',
            zIndex: 9999,
            maxWidth: '300px',
            fontSize: '14px',
            transform: 'translateX(400px)',
            transition: 'transform 0.3s ease'
        });

        $('body').append($notification);

        // Animation d'entrée
        setTimeout(function() {
            $notification.css('transform', 'translateX(0)');
        }, 100);

        // Suppression automatique
        setTimeout(function() {
            $notification.css('transform', 'translateX(400px)');
            setTimeout(function() {
                $notification.remove();
            }, 300);
        }, 5000);

        // Fermeture au clic
        $notification.click(function() {
            $(this).css('transform', 'translateX(400px)');
            setTimeout(function() {
                $notification.remove();
            }, 300);
        });
    }

    /**
     * Utilitaires
     */
    function getTranslation(key, fallback) {
        var translations = {
            fr: {
                loading: 'Chargement...',
                ajax_error: 'Une erreur s\'est produite. Veuillez réessayer.',
                field_required: 'Ce champ est requis.',
                invalid_email: 'Adresse email invalide.',
                invalid_phone: 'Numéro de téléphone invalide.',
                newsletter_success: 'Inscription à la newsletter réussie!'
            },
            ar: {
                loading: 'جاري التحميل...',
                ajax_error: 'حدث خطأ. يرجى المحاولة مرة أخرى.',
                field_required: 'هذا الحقل مطلوب.',
                invalid_email: 'عنوان بريد إلكتروني غير صحيح.',
                invalid_phone: 'رقم هاتف غير صحيح.',
                newsletter_success: 'تم الاشتراك في النشرة الإخبارية بنجاح!'
            }
        };

        return (translations[currentLanguage] && translations[currentLanguage][key]) || fallback;
    }

    function getPageUrl(page) {
        var baseUrl = window.location.origin;
        var langParam = currentLanguage !== 'fr' ? '?lang=' + currentLanguage : '';
        return baseUrl + '/' + page + '/' + langParam;
    }

})(jQuery);

/**
 * Fonctions globales (sans jQuery)
 */

// Fonction pour basculer le thème sombre
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
}

// Restaurer le thème sombre au chargement
if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
}

// Fonction pour imprimer une page
function printPage() {
    window.print();
}

// Fonction pour partager sur les réseaux sociaux
function shareOnSocial(platform, url, title) {
    url = url || window.location.href;
    title = title || document.title;
    
    var shareUrls = {
        facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url),
        twitter: 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(url) + '&text=' + encodeURIComponent(title),
        linkedin: 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(url),
        whatsapp: 'https://wa.me/?text=' + encodeURIComponent(title + ' ' + url)
    };
    
    if (shareUrls[platform]) {
        window.open(shareUrls[platform], '_blank', 'width=600,height=400');
    }
}

// Fonction pour copier un lien
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            console.log('Lien copié dans le presse-papiers');
        });
    } else {
        // Fallback pour les navigateurs plus anciens
        var textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
    }
}