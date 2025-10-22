<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-content">
            <!-- Section 1 - À propos -->
            <div class="footer-section">
                <h3><?php echo esc_html(get_theme_mod('footer_section1_title', __('Centre de Formation', 'training-center'))); ?></h3>
                <p><?php echo esc_html(get_theme_mod('footer_section1_description', __('Développez vos compétences avec nos formations professionnelles de qualité.', 'training-center'))); ?></p>
                
                <div class="footer-contact">
                    <?php if (get_theme_mod('footer_address', '123 Rue de la Formation, 75001 Paris')) : ?>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html(get_theme_mod('footer_address', '123 Rue de la Formation, 75001 Paris')); ?></p>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('footer_phone', '+33 1 23 45 67 89')) : ?>
                        <p><i class="fas fa-phone"></i> <?php echo esc_html(get_theme_mod('footer_phone', '+33 1 23 45 67 89')); ?></p>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('footer_email', 'contact@centreformation.fr')) : ?>
                        <p><i class="fas fa-envelope"></i> <?php echo esc_html(get_theme_mod('footer_email', 'contact@centreformation.fr')); ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- Réseaux Sociaux -->
                <?php if (get_theme_mod('footer_social_enable', true)) : ?>
                    <?php $social_networks = get_footer_social_networks(); ?>
                    <?php if (!empty($social_networks)) : ?>
                        <div class="footer-social">
                            <?php foreach ($social_networks as $network => $data) : ?>
                                <a href="<?php echo esc_url($data['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($data['label']); ?>">
                                    <i class="<?php echo esc_attr($data['icon']); ?>"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Section 2 - Formations -->
            <div class="footer-section">
                <h3><?php echo esc_html(get_theme_mod('footer_section2_title', __('Formations', 'training-center'))); ?></h3>
                <?php if (is_active_sidebar('footer-1')) : ?>
                    <?php dynamic_sidebar('footer-1'); ?>
                <?php else : ?>
                    <ul>
                        <?php for ($i = 1; $i <= 4; $i++) : ?>
                            <?php 
                            $link_text = get_theme_mod("footer_section2_link{$i}_text", '');
                            $link_url = get_theme_mod("footer_section2_link{$i}_url", '#');
                            ?>
                            <?php if (!empty($link_text)) : ?>
                                <li><a href="<?php echo esc_url($link_url); ?>"><?php echo esc_html($link_text); ?></a></li>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Section 3 - Liens Utiles -->
            <div class="footer-section">
                <h3><?php echo esc_html(get_theme_mod('footer_section3_title', __('Liens Utiles', 'training-center'))); ?></h3>
                <?php if (is_active_sidebar('footer-2')) : ?>
                    <?php dynamic_sidebar('footer-2'); ?>
                <?php else : ?>
                    <ul>
                        <?php for ($i = 1; $i <= 4; $i++) : ?>
                            <?php 
                            $link_text = get_theme_mod("footer_section3_link{$i}_text", '');
                            $link_url = get_theme_mod("footer_section3_link{$i}_url", '#');
                            ?>
                            <?php if (!empty($link_text)) : ?>
                                <li><a href="<?php echo esc_url($link_url); ?>"><?php echo esc_html($link_text); ?></a></li>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Section 4 - Newsletter -->
            <div class="footer-section">
                <h3><?php echo esc_html(get_theme_mod('footer_section4_title', __('Newsletter', 'training-center'))); ?></h3>
                <?php if (is_active_sidebar('footer-3')) : ?>
                    <?php dynamic_sidebar('footer-3'); ?>
                <?php else : ?>
                    <p><?php echo esc_html(get_theme_mod('footer_newsletter_description', __('Restez informé de nos dernières formations et événements.', 'training-center'))); ?></p>
                    <form class="newsletter-form" method="post" action="#" style="margin-top: 15px;">
                        <div class="newsletter-input-group">
                            <input type="email" 
                                   placeholder="<?php echo esc_attr(get_theme_mod('footer_newsletter_placeholder', __('Votre email', 'training-center'))); ?>" 
                                   style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px; width: 100%; font-size: 14px;" 
                                   required>
                            <button type="submit" class="btn newsletter-btn" style="width: 100%; padding: 12px; background: var(--primary-color, #1e88e5); color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; transition: background-color 0.3s ease;">
                                <i class="fas fa-paper-plane" style="margin-right: 8px;"></i>
                                <?php echo esc_html(get_theme_mod('footer_newsletter_button', __('S\'abonner', 'training-center'))); ?>
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html(get_theme_mod('training_center_name', get_bloginfo('name'))); ?>. 
               <?php echo esc_html(get_theme_mod('footer_copyright_text', __('Tous droits réservés.', 'training-center'))); ?></p>
            
            <div class="footer-links">
                <?php for ($i = 1; $i <= 3; $i++) : ?>
                    <?php 
                    $link_text = get_theme_mod("footer_bottom_link{$i}_text", '');
                    $link_url = get_theme_mod("footer_bottom_link{$i}_url", '#');
                    ?>
                    <?php if (!empty($link_text)) : ?>
                        <a href="<?php echo esc_url($link_url); ?>"><?php echo esc_html($link_text); ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</footer>

<style>
/* Styles pour le footer personnalisable */
.site-footer {
    background: #2c3e50;
    color: #ecf0f1;
    padding: 40px 0 20px;
    margin-top: 50px;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-bottom: 30px;
}

.footer-section h3 {
    color: #fff;
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 600;
    border-bottom: 2px solid var(--primary-color, #1e88e5);
    padding-bottom: 10px;
    display: inline-block;
}

.footer-section p {
    line-height: 1.6;
    margin-bottom: 15px;
    color: #bdc3c7;
}

.footer-contact p {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    color: #ecf0f1;
}

.footer-contact i {
    margin-right: 10px;
    color: var(--primary-color, #1e88e5);
    width: 16px;
    text-align: center;
}

.footer-social {
    margin-top: 20px;
}

.footer-social a {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: var(--primary-color, #1e88e5);
    color: white;
    text-align: center;
    line-height: 40px;
    border-radius: 50%;
    margin-right: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.footer-social a:hover {
    background: var(--secondary-color, #0d47a1);
    transform: translateY(-2px);
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 8px;
}

.footer-section ul li a {
    color: #bdc3c7;
    text-decoration: none;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
}

.footer-section ul li a:hover {
    color: var(--primary-color, #1e88e5);
    padding-left: 5px;
}

.footer-section ul li a:before {
    content: '\f105';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    margin-right: 8px;
    color: var(--primary-color, #1e88e5);
}

.newsletter-form {
    margin-top: 15px;
}

.newsletter-input-group input {
    padding: 12px;
    border: 1px solid #34495e;
    border-radius: 4px;
    margin-bottom: 10px;
    width: 100%;
    font-size: 14px;
    background: #34495e;
    color: #ecf0f1;
    transition: border-color 0.3s ease;
}

.newsletter-input-group input:focus {
    outline: none;
    border-color: var(--primary-color, #1e88e5);
}

.newsletter-input-group input::placeholder {
    color: #95a5a6;
}

.newsletter-btn {
    width: 100%;
    padding: 12px;
    background: var(--primary-color, #1e88e5);
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    background: var(--secondary-color, #0d47a1);
    transform: translateY(-1px);
}

.footer-bottom {
    border-top: 1px solid #34495e;
    padding-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.footer-bottom p {
    margin: 0;
    color: #95a5a6;
}

.footer-links {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.footer-links a {
    color: #95a5a6;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: var(--primary-color, #1e88e5);
}

/* Responsive */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .footer-links {
        justify-content: center;
    }
    
    .footer-social a {
        margin: 0 5px;
    }
}

@media (max-width: 480px) {
    .site-footer {
        padding: 30px 0 15px;
    }
    
    .footer-section h3 {
        font-size: 16px;
    }
    
    .footer-links {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

</div><!-- #page -->

<?php wp_footer(); ?>

<script>
// JavaScript pour améliorer l'UX du footer
document.addEventListener('DOMContentLoaded', function() {
    // Animation au scroll pour le footer
    const footer = document.querySelector('.site-footer');
    if (footer) {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const footerObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('footer-visible');
                }
            });
        }, observerOptions);
        
        footerObserver.observe(footer);
    }
    
    // Gestion du formulaire newsletter
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[type="email"]').value;
            const button = this.querySelector('.newsletter-btn');
            const originalText = button.innerHTML;
            
            // Animation du bouton
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Inscription...';
            button.disabled = true;
            
            // Simulation d'envoi (remplacer par votre logique AJAX)
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i> Inscrit !';
                button.style.background = '#27ae60';
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.style.background = '';
                    button.disabled = false;
                    this.reset();
                }, 2000);
            }, 1500);
        });
    }
    
    // Animation des icônes sociales
    const socialLinks = document.querySelectorAll('.footer-social a');
    socialLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) scale(1.1)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Animation des liens du footer
    const footerLinks = document.querySelectorAll('.footer-section ul li a');
    footerLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.paddingLeft = '10px';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.paddingLeft = '0px';
        });
    });
});
</script>

<style>
/* Animation d'apparition du footer */
.site-footer {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.site-footer.footer-visible {
    opacity: 1;
    transform: translateY(0);
}

/* Styles pour les animations */
.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive pour les cartes */
@media (max-width: 480px) {
    .formation-grid,
    .events-grid,
    .team-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .formation-card,
    .event-card,
    .team-member {
        margin: 0 10px;
    }
    
    .hero-text h1 {
        font-size: 28px;
    }
    
    .hero-text p {
        font-size: 16px;
    }
    
    .section-title {
        font-size: 24px;
    }
}
</style>

</body>
</html>