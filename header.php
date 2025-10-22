<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header id="masthead" class="site-header <?php echo esc_attr(get_theme_mod('header_style', 'default')); ?>">
        
        <!-- Header Top -->
        <?php if (get_theme_mod('header_top_enable', true)) : ?>
        <div class="header-top">
            <div class="container">
                <div class="header-top-content">
                    <div class="header-contact">
                        <?php if (get_theme_mod('header_phone', '+33 1 23 45 67 89')) : ?>
                            <span class="contact-item">
                                <i class="fas fa-phone"></i>
                                <?php echo esc_html(get_theme_mod('header_phone', '+33 1 23 45 67 89')); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('header_email', 'contact@centreformation.fr')) : ?>
                            <span class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <?php echo esc_html(get_theme_mod('header_email', 'contact@centreformation.fr')); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('header_hours', 'Lun-Ven: 9h-18h')) : ?>
                            <span class="contact-item">
                                <i class="fas fa-clock"></i>
                                <?php echo esc_html(get_theme_mod('header_hours', 'Lun-Ven: 9h-18h')); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="header-top-right">
                        <!-- Réseaux Sociaux -->
                        <?php if (get_theme_mod('header_social_enable', true)) : ?>
                            <?php $social_networks = get_header_social_networks(); ?>
                            <?php if (!empty($social_networks)) : ?>
                                <div class="header-social">
                                    <?php foreach ($social_networks as $network => $data) : ?>
                                        <a href="<?php echo esc_url($data['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($data['label']); ?>">
                                            <i class="<?php echo esc_attr($data['icon']); ?>"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <!-- Sélecteur de langue -->
                        <div class="language-switcher-wrapper">
                            <?php echo do_shortcode('[language_switcher]'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Header Main -->
        <div class="header-main">
            <div class="container">
                <div class="header-content logo-<?php echo esc_attr(get_theme_mod('logo_position', 'left')); ?>">
                    
                    <!-- Site Branding -->
                    <div class="site-branding">
                        <?php 
                        $custom_logo = get_theme_mod('training_center_logo');
                        $logo_height = get_theme_mod('logo_height', 60);
                        if ($custom_logo) : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="custom-logo-link" rel="home">
                                <img src="<?php echo esc_url($custom_logo); ?>" 
                                     alt="<?php bloginfo('name'); ?>" 
                                     class="custom-logo"
                                     style="height: <?php echo esc_attr($logo_height); ?>px; width: auto;">
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home">
                                <h1 class="site-title">
                                    <?php echo esc_html(get_theme_mod('training_center_name', get_bloginfo('name'))); ?>
                                </h1>
                            </a>
                        <?php endif; ?>
                        
                        <?php if (get_theme_mod('header_tagline_enable', true) && get_bloginfo('description')) : ?>
                            <p class="site-description">
                                <?php echo esc_html(get_theme_mod('training_center_tagline', get_bloginfo('description'))); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Navigation -->
                    <nav id="site-navigation" class="main-navigation">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'nav-menu',
                            'fallback_cb'    => 'training_center_default_menu',
                        ));
                        ?>
                    </nav>

                    <!-- Header Actions -->
                    <div class="header-actions">
                        <!-- Recherche -->
                        <?php if (get_theme_mod('header_search_enable', true)) : ?>
                            <button class="search-toggle" aria-label="<?php esc_attr_e('Rechercher', 'training-center'); ?>">
                                <i class="fas fa-search"></i>
                            </button>
                        <?php endif; ?>
                        
                        <!-- Panier WooCommerce -->
                        <?php if (get_theme_mod('header_cart_enable', true) && class_exists('WooCommerce')) : ?>
                            <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="cart-toggle">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                            </a>
                        <?php endif; ?>
                        
                        <!-- Boutons utilisateur -->
                        <div class="user-actions">
                            <?php if (is_user_logged_in()) : ?>
                                <a href="<?php echo home_url('/dashboard/'); ?>" class="btn btn-secondary">
                                    <i class="fas fa-user"></i>
                                    <span class="btn-text"><?php echo __tc('Mon Espace', get_current_language()); ?></span>
                                </a>
                                <a href="<?php echo wp_logout_url(home_url()); ?>" class="btn btn-outline">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span class="btn-text"><?php echo __tc('Déconnexion', get_current_language()); ?></span>
                                </a>
                            <?php else : ?>
                                <!--  <a href="<?php echo wp_login_url(); ?>" class="btn btn-outline">  -->
                                <a href="/login" class="btn btn-outline">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span class="btn-text"><?php echo esc_html(get_theme_mod('header_login_text', __('Connexion', 'training-center'))); ?></span>
                                </a>
                                <a href="<?php echo esc_url(home_url(get_theme_mod('header_signup_url', '/inscription/'))); ?>" class="btn btn-primary">
                                    <i class="fas fa-user-plus"></i>
                                    <span class="btn-text"><?php echo esc_html(get_theme_mod('header_signup_text', __('S\'inscrire', 'training-center'))); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Mobile Menu Toggle -->
                        <button class="mobile-menu-toggle" aria-label="<?php esc_attr_e('Menu', 'training-center'); ?>" aria-expanded="false">
                            <span class="hamburger">
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Search Form -->
        <?php if (get_theme_mod('header_search_enable', true)) : ?>
        <div class="header-search">
            <div class="container">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" class="search-field" placeholder="<?php esc_attr_e('Rechercher...', 'training-center'); ?>" value="<?php echo get_search_query(); ?>" name="s">
                    <button type="submit" class="search-submit">
                        <i class="fas fa-search"></i>
                    </button>
                    <button type="button" class="search-close">
                        <i class="fas fa-times"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay"></div>
    <div class="mobile-menu">
        <div class="mobile-menu-header">
            <div class="mobile-menu-logo">
                <?php if ($custom_logo) : ?>
                    <img src="<?php echo esc_url($custom_logo); ?>" alt="<?php bloginfo('name'); ?>" style="height: 40px; width: auto;">
                <?php else : ?>
                    <h2><?php echo esc_html(get_theme_mod('training_center_name', get_bloginfo('name'))); ?></h2>
                <?php endif; ?>
            </div>
            <button class="mobile-menu-close" aria-label="Fermer le menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="mobile-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'mobile-menu',
                'menu_class'     => 'mobile-nav-menu',
                'fallback_cb'    => 'training_center_mobile_default_menu',
            ));
            ?>
        </nav>
        
        <div class="mobile-menu-actions">
            <?php if (is_user_logged_in()) : ?>
                <a href="<?php echo home_url('/dashboard/'); ?>" class="mobile-btn btn-secondary">
                    <i class="fas fa-user"></i>
                    <?php echo __tc('Mon Espace', get_current_language()); ?>
                </a>
                <a href="<?php echo wp_logout_url(home_url()); ?>" class="mobile-btn btn-outline">
                    <i class="fas fa-sign-out-alt"></i>
                    <?php echo __tc('Déconnexion', get_current_language()); ?>
                </a>
            <?php else : ?>
                <a href="<?php echo wp_login_url(); ?>" class="mobile-btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i>
                    <?php echo esc_html(get_theme_mod('header_login_text', __('Connexion', 'training-center'))); ?>
                </a>
                <a href="<?php echo esc_url(home_url(get_theme_mod('header_signup_url', '/inscription/'))); ?>" class="mobile-btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    <?php echo esc_html(get_theme_mod('header_signup_text', __('S\'inscrire', 'training-center'))); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

<?php
// Menu par défaut si aucun menu n'est assigné
function training_center_default_menu() {
    $current_lang = function_exists('get_current_language') ? get_current_language() : 'fr';
    $lang_param = $current_lang !== 'fr' ? '?lang=' . $current_lang : '';
    
    $menu_items = array(
        home_url('/') . $lang_param => array(
            'title' => function_exists('__tc') ? __tc('Accueil', $current_lang) : 'Accueil',
            'icon' => 'fas fa-home'
        ),
        get_post_type_archive_link('formation') . ($current_lang !== 'fr' ? '?lang=' . $current_lang : '') => array(
            'title' => function_exists('__tc') ? __tc('Formations', $current_lang) : 'Formations',
            'icon' => 'fas fa-graduation-cap'
        ),
        get_post_type_archive_link('formateur') . ($current_lang !== 'fr' ? '?lang=' . $current_lang : '') => array(
            'title' => function_exists('__tc') ? __tc('Formateurs', $current_lang) : 'Formateurs',
            'icon' => 'fas fa-chalkboard-teacher'
        ),
        get_post_type_archive_link('evenement') . ($current_lang !== 'fr' ? '?lang=' . $current_lang : '') => array(
            'title' => function_exists('__tc') ? __tc('Événements', $current_lang) : 'Événements',
            'icon' => 'fas fa-calendar-alt'
        ),
        home_url('/contact/') . $lang_param => array(
            'title' => function_exists('__tc') ? __tc('Contact', $current_lang) : 'Contact',
            'icon' => 'fas fa-envelope'
        ),
    );
    
    echo '<ul class="nav-menu">';
    foreach ($menu_items as $url => $item) {
        $current_url = home_url($_SERVER['REQUEST_URI']);
        $current = (strpos($current_url, $url) !== false) ? 'current-menu-item' : '';
        echo '<li class="menu-item ' . $current . '">';
        echo '<a href="' . esc_url($url) . '">';
        echo '<i class="' . esc_attr($item['icon']) . '"></i>';
        echo '<span>' . esc_html($item['title']) . '</span>';
        echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
}

// Menu mobile par défaut
function training_center_mobile_default_menu() {
    $current_lang = function_exists('get_current_language') ? get_current_language() : 'fr';
    $lang_param = $current_lang !== 'fr' ? '?lang=' . $current_lang : '';
    
    $menu_items = array(
        home_url('/') . $lang_param => array(
            'title' => function_exists('__tc') ? __tc('Accueil', $current_lang) : 'Accueil',
            'icon' => 'fas fa-home'
        ),
        get_post_type_archive_link('formation') . ($current_lang !== 'fr' ? '?lang=' . $current_lang : '') => array(
            'title' => function_exists('__tc') ? __tc('Formations', $current_lang) : 'Formations',
            'icon' => 'fas fa-graduation-cap'
        ),
        get_post_type_archive_link('formateur') . ($current_lang !== 'fr' ? '?lang=' . $current_lang : '') => array(
            'title' => function_exists('__tc') ? __tc('Formateurs', $current_lang) : 'Formateurs',
            'icon' => 'fas fa-chalkboard-teacher'
        ),
        get_post_type_archive_link('evenement') . ($current_lang !== 'fr' ? '?lang=' . $current_lang : '') => array(
            'title' => function_exists('__tc') ? __tc('Événements', $current_lang) : 'Événements',
            'icon' => 'fas fa-calendar-alt'
        ),
        home_url('/contact/') . $lang_param => array(
            'title' => function_exists('__tc') ? __tc('Contact', $current_lang) : 'Contact',
            'icon' => 'fas fa-envelope'
        ),
    );
    
    echo '<ul class="mobile-nav-menu">';
    foreach ($menu_items as $url => $item) {
        $current_url = home_url($_SERVER['REQUEST_URI']);
        $current = (strpos($current_url, $url) !== false) ? 'current-menu-item' : '';
        echo '<li class="menu-item ' . $current . '">';
        echo '<a href="' . esc_url($url) . '">';
        echo '<i class="' . esc_attr($item['icon']) . '"></i>';
        echo '<span>' . esc_html($item['title']) . '</span>';
        echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
}

// Fonction pour récupérer les réseaux sociaux
if (!function_exists('get_header_social_networks')) {
    function get_header_social_networks() {
        return array(
            'facebook' => array(
                'url' => get_theme_mod('social_facebook', '#'),
                'icon' => 'fab fa-facebook-f',
                'label' => 'Facebook'
            ),
            'twitter' => array(
                'url' => get_theme_mod('social_twitter', '#'),
                'icon' => 'fab fa-twitter',
                'label' => 'Twitter'
            ),
            'instagram' => array(
                'url' => get_theme_mod('social_instagram', '#'),
                'icon' => 'fab fa-instagram',
                'label' => 'Instagram'
            ),
            'linkedin' => array(
                'url' => get_theme_mod('social_linkedin', '#'),
                'icon' => 'fab fa-linkedin-in',
                'label' => 'LinkedIn'
            ),
            'youtube' => array(
                'url' => get_theme_mod('social_youtube', '#'),
                'icon' => 'fab fa-youtube',
                'label' => 'YouTube'
            ),
        );
    }
}
?>

<style>
/* === VARIABLES CSS === */
:root {
    --primary-color: #1e88e5;
    --secondary-color: #0d47a1;
    --accent-color: #42a5f5;
    --text-color: #333;
    --text-light: #666;
    --border-color: #eee;
    --bg-light: #f8f9fa;
    --shadow: 0 2px 10px rgba(0,0,0,0.1);
    --shadow-lg: 0 5px 20px rgba(0,0,0,0.15);
    --transition: all 0.3s ease;
    --border-radius: 8px;
    --border-radius-lg: 15px;
}

/* === RESET ET BASE === */
* {
    box-sizing: border-box;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* === HEADER STYLES === */
.site-header {
    position: relative;
    z-index: 1000;
    background: #fff;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.site-header.transparent {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
}

.site-header.minimal {
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Header Top */
.header-top {
    background: var(--primary-color);
    color: white;
    padding: 10px 0;
    font-size: 14px;
}

.header-top-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.header-contact {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
}

.contact-item:hover {
    opacity: 0.8;
}

.contact-item i {
    font-size: 12px;
    opacity: 0.9;
}

.header-top-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-social {
    display: flex;
    gap: 8px;
}

.header-social a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: rgba(255,255,255,0.2);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: var(--transition);
    font-size: 14px;
}

.header-social a:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}

.language-switcher-wrapper a {
    padding: 4px 8px;
    background: rgba(255,255,255,0.2);
    color: white;
    text-decoration: none;
    border-radius: var(--border-radius);
    font-size: 12px;
    margin: 0 2px;
    transition: var(--transition);
}

.language-switcher-wrapper a:hover,
.language-switcher-wrapper a.active {
    background: rgba(255,255,255,0.3);
}

/* Header Main */
.header-main {
    padding: 20px 0;
    transition: var(--transition);
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}

.header-content.logo-center {
    flex-direction: column;
    text-align: center;
}

.header-content.logo-center .main-navigation {
    order: 2;
}

.header-content.logo-right {
    flex-direction: row-reverse;
}

/* Site Branding */
.site-branding {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.header-content.logo-center .site-branding {
    align-items: center;
}

.header-content.logo-right .site-branding {
    align-items: flex-end;
}

.custom-logo-link,
.site-logo {
    text-decoration: none;
    display: block;
    transition: var(--transition);
}

.custom-logo-link:hover,
.site-logo:hover {
    transform: scale(1.02);
}

.site-title {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
    color: var(--primary-color);
    line-height: 1.2;
    transition: var(--transition);
}

.site-description {
    margin: 8px 0 0;
    font-size: 14px;
    color: var(--text-light);
    font-style: italic;
}

/* Navigation */
.main-navigation {
    flex: 1;
    display: flex;
    justify-content: center;
}

.nav-menu {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 35px;
}

.menu-item a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 15px 0;
    text-decoration: none;
    color: var(--text-color);
    font-weight: 500;
    transition: var(--transition);
    position: relative;
    font-size: 15px;
}

.menu-item a:hover,
.menu-item.current-menu-item a {
    color: var(--primary-color);
    transform: translateY(-1px);
}

.menu-item a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 3px;
    background: var(--primary-color);
    transition: width 0.3s ease;
    border-radius: 2px;
}

.menu-item a:hover::after,
.menu-item.current-menu-item a::after {
    width: 100%;
}

.menu-item i {
    font-size: 16px;
    opacity: 0.8;
}

/* Header Actions */
.header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    transition: var(--transition);
    border: 2px solid transparent;
    white-space: nowrap;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background: var(--secondary-color);
    border-color: var(--secondary-color);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(30,136,229,0.3);
}

.btn-secondary {
    background: var(--bg-light);
    color: var(--text-color);
    border-color: var(--border-color);
}

.btn-secondary:hover {
    background: #e9ecef;
    color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-outline {
    background: transparent;
    color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-outline:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
}

.search-toggle,
.cart-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: var(--bg-light);
    border: none;
    border-radius: 50%;
    color: var(--text-color);
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    text-decoration: none;
}

.search-toggle:hover,
.cart-toggle:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Mobile Menu Toggle */
.mobile-menu-toggle {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    padding: 10px;
    z-index: 1001;
    position: relative;
}

.hamburger {
    display: flex;
    flex-direction: column;
    width: 28px;
    height: 22px;
    justify-content: space-between;
}

.hamburger-line {
    display: block;
    height: 3px;
    background: var(--text-color);
    border-radius: 2px;
    transition: var(--transition);
    transform-origin: center;
}

.mobile-menu-toggle.active .hamburger-line:nth-child(1) {
    transform: rotate(45deg) translate(6px, 6px);
}

.mobile-menu-toggle.active .hamburger-line:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
}

.mobile-menu-toggle.active .hamburger-line:nth-child(3) {
    transform: rotate(-45deg) translate(6px, -6px);
}

/* Header Search */
.header-search {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border-top: 1px solid var(--border-color);
    padding: 25px 0;
    transform: translateY(-100%);
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
    z-index: 999;
    box-shadow: var(--shadow);
}

.header-search.active {
    transform: translateY(0);
    opacity: 1;
    visibility: visible;
}

.search-form {
    display: flex;
    align-items: center;
    max-width: 600px;
    margin: 0 auto;
    position: relative;
}

.search-field {
    flex: 1;
    padding: 18px 25px;
    border: 2px solid var(--border-color);
    border-radius: 30px;
    font-size: 16px;
    outline: none;
    transition: var(--transition);
    background: white;
}

.search-field:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(30,136,229,0.1);
}

.search-submit,
.search-close {
    position: absolute;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 50%;
    width: 44px;
    height: 44px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-submit {
    right: 5px;
}

.search-close {
    right: 55px;
    background: #dc3545;
}

.search-submit:hover,
.search-close:hover {
    transform: scale(1.1);
}

/* Mobile Menu */
.mobile-menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
    z-index: 1001;
}

.mobile-menu-overlay.active {
    opacity: 1;
    visibility: visible;
}

.mobile-menu {
    position: fixed;
    top: 0;
    right: -100%;
    width: 320px;
    max-width: 90vw;
    height: 100vh;
    background: white;
    box-shadow: var(--shadow-lg);
    transition: right 0.3s ease;
    z-index: 1002;
    overflow-y: auto;
}

.mobile-menu.active {
    right: 0;
}

.mobile-menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 25px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-light);
}

.mobile-menu-logo h2 {
    margin: 0;
    font-size: 20px;
    color: var(--primary-color);
}

.mobile-menu-close {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: var(--text-color);
    padding: 5px;
    transition: var(--transition);
}

.mobile-menu-close:hover {
    color: var(--primary-color);
    transform: rotate(90deg);
}

.mobile-navigation {
    padding: 20px 0;
}

.mobile-nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.mobile-nav-menu .menu-item {
    border-bottom: 1px solid var(--border-color);
}

.mobile-nav-menu .menu-item:last-child {
    border-bottom: none;
}

.mobile-nav-menu .menu-item a {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 18px 25px;
    text-decoration: none;
    color: var(--text-color);
    font-weight: 500;
    transition: var(--transition);
    font-size: 16px;
}

.mobile-nav-menu .menu-item a:hover,
.mobile-nav-menu .menu-item.current-menu-item a {
    background: var(--bg-light);
    color: var(--primary-color);
    padding-left: 35px;
}

.mobile-nav-menu .menu-item i {
    font-size: 18px;
    width: 20px;
    text-align: center;
}

.mobile-menu-actions {
    padding: 25px;
    border-top: 1px solid var(--border-color);
    background: var(--bg-light);
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.mobile-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 20px;
    border-radius: var(--border-radius-lg);
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: var(--transition);
    border: 2px solid transparent;
}

.mobile-btn.btn-primary {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.mobile-btn.btn-primary:hover {
    background: var(--secondary-color);
    border-color: var(--secondary-color);
}

.mobile-btn.btn-secondary {
    background: white;
    color: var(--text-color);
    border-color: var(--border-color);
}

.mobile-btn.btn-secondary:hover {
    background: var(--bg-light);
    color: var(--primary-color);
    border-color: var(--primary-color);
}

.mobile-btn.btn-outline {
    background: transparent;
    color: var(--primary-color);
    border-color: var(--primary-color);
}

.mobile-btn.btn-outline:hover {
    background: var(--primary-color);
    color: white;
}

/* Sticky Header */
.site-header.sticky {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow-lg);
    animation: slideDown 0.3s ease;
}

.site-header.sticky .header-top {
    display: none;
}

.site-header.sticky .header-main {
    padding: 15px 0;
}

@keyframes slideDown {
    from {
        transform: translateY(-100%);
    }
    to {
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .container {
        padding: 0 15px;
    }
    
    .header-contact {
        gap: 20px;
    }
    
    .nav-menu {
        gap: 25px;
    }
    
    .header-actions {
        gap: 12px;
    }
    
    .btn {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .site-title {
        font-size: 28px;
    }
}

@media (max-width: 768px) {
    .mobile-menu-toggle {
        display: block;
    }
    
    .header-top-content {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .header-contact {
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .contact-item {
        font-size: 13px;
    }
    
    .header-content {
        position: relative;
    }
    
    .main-navigation {
        display: none;
    }
    
    .header-actions {
        gap: 10px;
    }
    
    .btn .btn-text {
        display: none;
    }
    
    .btn {
        padding: 10px 12px;
        min-width: 44px;
        justify-content: center;
    }
    
    .site-title {
        font-size: 24px;
    }
    
    .site-description {
        font-size: 12px;
    }
    
    .search-toggle,
    .cart-toggle {
        width: 40px;
        height: 40px;
    }
}

@media (max-width: 480px) {
    .header-main {
        padding: 15px 0;
    }
    
    .header-content {
        gap: 15px;
    }
    
    .site-title {
        font-size: 20px;
    }
    
    .header-actions {
        gap: 8px;
    }
    
    .btn {
        padding: 8px 10px;
        min-width: 40px;
    }
    
    .search-toggle,
    .cart-toggle {
        width: 36px;
        height: 36px;
    }
    
    .mobile-menu {
        width: 280px;
    }
}

/* Animation pour les éléments du header */
.header-animate {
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

/* Amélioration de l'accessibilité */
.btn:focus,
.search-toggle:focus,
.cart-toggle:focus,
.mobile-menu-toggle:focus {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Prevent body scroll when mobile menu is open */
body.menu-open {
    overflow: hidden;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const header = document.querySelector('.site-header');
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileOverlay = document.querySelector('.mobile-menu-overlay');
    const mobileClose = document.querySelector('.mobile-menu-close');
    const searchToggle = document.querySelector('.search-toggle');
    const searchForm = document.querySelector('.header-search');
    const searchClose = document.querySelector('.search-close');
    const stickyOffset = <?php echo get_theme_mod('header_sticky_offset', 100); ?>;
    const stickyEnabled = <?php echo get_theme_mod('header_sticky_enable', true) ? 'true' : 'false'; ?>;
    
    // Sticky Header
    if (stickyEnabled && header) {
        let lastScrollTop = 0;
        
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > stickyOffset) {
                header.classList.add('sticky');
            } else {
                header.classList.remove('sticky');
            }
            
            lastScrollTop = scrollTop;
        });
    }
    
    // Mobile Menu Functions
    function openMobileMenu() {
        if (mobileToggle && mobileMenu && mobileOverlay) {
            mobileToggle.classList.add('active');
            mobileToggle.setAttribute('aria-expanded', 'true');
            mobileMenu.classList.add('active');
            mobileOverlay.classList.add('active');
            document.body.classList.add('menu-open');
        }
    }
    
    function closeMobileMenu() {
        if (mobileToggle && mobileMenu && mobileOverlay) {
            mobileToggle.classList.remove('active');
            mobileToggle.setAttribute('aria-expanded', 'false');
            mobileMenu.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.classList.remove('menu-open');
        }
    }
    
    // Mobile Menu Toggle
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            if (this.classList.contains('active')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
    }
    
    // Mobile Menu Close Button
    if (mobileClose) {
        mobileClose.addEventListener('click', closeMobileMenu);
    }
    
    // Mobile Menu Overlay
    if (mobileOverlay) {
        mobileOverlay.addEventListener('click', closeMobileMenu);
    }
    
    // Close mobile menu when clicking on menu links
    const mobileMenuLinks = document.querySelectorAll('.mobile-nav-menu a');
    mobileMenuLinks.forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });
    
    // Close mobile menu on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > <?php echo get_theme_mod('mobile_breakpoint', 768); ?>) {
            closeMobileMenu();
        }
    });
    
    // Search Toggle
    if (searchToggle && searchForm) {
        searchToggle.addEventListener('click', function() {
            searchForm.classList.add('active');
            const searchField = searchForm.querySelector('.search-field');
            if (searchField) {
                setTimeout(() => searchField.focus(), 100);
            }
        });
        
        if (searchClose) {
            searchClose.addEventListener('click', function() {
                searchForm.classList.remove('active');
            });
        }
        
        // Close search with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (searchForm && searchForm.classList.contains('active')) {
                    searchForm.classList.remove('active');
                }
                if (mobileMenu && mobileMenu.classList.contains('active')) {
                    closeMobileMenu();
                }
            }
        });
    }
    
    // Animation des éléments au chargement
    const headerElements = document.querySelectorAll('.site-branding, .main-navigation, .header-actions');
    headerElements.forEach((element, index) => {
        setTimeout(() => {
            element.classList.add('header-animate');
        }, index * 100);
    });
    
    // Smooth scroll pour les liens d'ancrage
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const headerHeight = header ? header.offsetHeight : 0;
                const targetPosition = target.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                closeMobileMenu();
            }
        });
    });
    
    // Amélioration de l'accessibilité - Navigation au clavier
    document.addEventListener('keydown', function(e) {
        // Tab navigation improvements
        if (e.key === 'Tab') {
            // Add focus styles dynamically if needed
        }
        
        // Enter key for buttons
        if (e.key === 'Enter') {
            if (e.target === mobileToggle) {
                e.preventDefault();
                mobileToggle.click();
            }
            if (e.target === searchToggle) {
                e.preventDefault();
                searchToggle.click();
            }
        }
    });
    
    // Prevent focus trap in mobile menu
    if (mobileMenu) {
        const focusableElements = mobileMenu.querySelectorAll(
            'a, button, input, textarea, select, details, [tabindex]:not([tabindex="-1"])'
        );
        
        if (focusableElements.length > 0) {
            const firstFocusable = focusableElements[0];
            const lastFocusable = focusableElements[focusableElements.length - 1];
            
            mobileMenu.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstFocusable) {
                            e.preventDefault();
                            lastFocusable.focus();
                        }
                    } else {
                        if (document.activeElement === lastFocusable) {
                            e.preventDefault();
                            firstFocusable.focus();
                        }
                    }
                }
            });
        }
    }
});
</script>