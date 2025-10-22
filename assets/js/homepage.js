jQuery(document).ready(function($) {
    
    // === HERO SLIDER ===
    var currentSlide = 0;
    var slides = $('.hero-slide');
    var totalSlides = slides.length;
    var indicators = $('.hero-indicator');
    
    function showSlide(index) {
        slides.removeClass('active');
        indicators.removeClass('active');
        
        slides.eq(index).addClass('active');
        indicators.eq(index).addClass('active');
        
        currentSlide = index;
    }
    
    function nextSlide() {
        var next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }
    
    function prevSlide() {
        var prev = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(prev);
    }
    
    // Navigation boutons
    $('.hero-next').click(function(e) {
        e.preventDefault();
        nextSlide();
    });
    
    $('.hero-prev').click(function(e) {
        e.preventDefault();
        prevSlide();
    });
    
    // Indicateurs
    $('.hero-indicator').click(function(e) {
        e.preventDefault();
        var index = $(this).data('slide');
        showSlide(index);
    });
    
    // Auto-play (optionnel)
    if (totalSlides > 1) {
        setInterval(function() {
            nextSlide();
        }, 8000); // Change toutes les 8 secondes
    }
    
    // === ANIMATIONS DES STATISTIQUES ===
    function animateStats() {
        $('.stat-number').each(function() {
            var $this = $(this);
            var target = parseInt($this.data('target'));
            
            if (target) {
                $({ counter: 0 }).animate({ counter: target }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.ceil(this.counter));
                    },
                    complete: function() {
                        $this.text(target);
                    }
                });
            }
        });
    }
    
    // Intersection Observer pour déclencher les animations
    if ('IntersectionObserver' in window) {
        var statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateStats();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        var statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }
    } else {
        // Fallback pour les navigateurs plus anciens
        animateStats();
    }
    
    // === TESTIMONIALS SLIDER ===
    var currentTestimonial = 0;
    var testimonialCards = $('.testimonial-card');
    var totalTestimonials = testimonialCards.length;
    var testimonialIndicators = $('.testimonial-indicator');
    
    function showTestimonial(index) {
        testimonialCards.removeClass('active');
        testimonialIndicators.removeClass('active');
        
        testimonialCards.eq(index).addClass('active');
        testimonialIndicators.eq(index).addClass('active');
        
        currentTestimonial = index;
    }
    
    function nextTestimonial() {
        var next = (currentTestimonial + 1) % totalTestimonials;
        showTestimonial(next);
    }
    
    function prevTestimonial() {
        var prev = (currentTestimonial - 1 + totalTestimonials) % totalTestimonials;
        showTestimonial(prev);
    }
    
    // Navigation boutons témoignages
    $('.testimonial-next').click(function(e) {
        e.preventDefault();
        nextTestimonial();
    });
    
    $('.testimonial-prev').click(function(e) {
        e.preventDefault();
        prevTestimonial();
    });
    
    // Indicateurs témoignages
    $('.testimonial-indicator').click(function(e) {
        e.preventDefault();
        var index = $(this).data('testimonial');
        showTestimonial(index);
    });
    
    // Auto-rotation témoignages
    if (totalTestimonials > 1) {
        setInterval(function() {
            nextTestimonial();
        }, 6000);
    }
    
    // === MODAL VIDÉO ===
    $('.play-button').click(function(e) {
        e.preventDefault();
        var videoUrl = $(this).data('video');
        
        if (videoUrl) {
            // Convertir l'URL YouTube/Vimeo en URL embed
            var embedUrl = '';
            
            if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
                var videoId = '';
                if (videoUrl.includes('youtu.be/')) {
                    videoId = videoUrl.split('youtu.be/')[1].split('?')[0];
                } else if (videoUrl.includes('watch?v=')) {
                    videoId = videoUrl.split('watch?v=')[1].split('&')[0];
                }
                embedUrl = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
            } else if (videoUrl.includes('vimeo.com')) {
                var videoId = videoUrl.split('vimeo.com/')[1].split('?')[0];
                embedUrl = 'https://player.vimeo.com/video/' + videoId + '?autoplay=1';
            }
            
            if (embedUrl) {
                $('#videoFrame').attr('src', embedUrl);
                $('#videoModal').modal('show');
            }
        }
    });
    
    // Nettoyer l'iframe quand la modal se ferme
    $('#videoModal').on('hidden.bs.modal', function() {
        $('#videoFrame').attr('src', '');
    });
    
    // === SMOOTH SCROLLING ===
    $('a[href^="#"]').click(function(e) {
        var target = $(this.hash);
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });
    
    // === ANIMATIONS AU SCROLL (optionnel) ===
    if ('IntersectionObserver' in window) {
        var elementsToAnimate = document.querySelectorAll('.feature-item, .advantage-item, .formation-card, .team-card, .testimonial-card');
        
        var animationObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        elementsToAnimate.forEach(function(element) {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            animationObserver.observe(element);
        });
    }
});