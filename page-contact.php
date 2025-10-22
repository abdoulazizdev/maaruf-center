<?php
/**
 * Template pour la page de contact - Version Customizer
 */

get_header(); 

// Récupérer les options personnalisées
$page_title = get_contact_option('contact_page_title', 'Contactez-nous');
$page_description = get_contact_option('contact_page_description', 'Notre équipe est à votre disposition pour répondre à toutes vos questions sur nos formations et services. N\'hésitez pas à nous contacter !');
$form_title = get_contact_option('contact_form_title', 'Envoyez-nous un message');
$establishment_name = get_contact_option('contact_establishment_name', 'Centre de Formation Professionnelle');
$metro_info = get_contact_option('contact_metro', 'Métro: Châtelet-Les Halles');

$phone = get_contact_phone();
$email = get_contact_email();
$address = get_contact_address();
$hours = get_contact_hours();
$social = get_contact_social();
$faq = get_contact_faq();

// Gestion des messages d'état
$success_message = '';
$error_message = '';

if (isset($_GET['contact_success'])) {
    $success_message = __tc('Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.', get_current_language());
}

if (isset($_GET['contact_error'])) {
    $error_message = urldecode($_GET['contact_error']);
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
    /* Variables CSS personnalisables via le customizer */
    --contact-primary: <?php echo esc_attr(get_contact_option('contact_primary_color', '#007bff')); ?>;
    --contact-secondary: <?php echo esc_attr(get_contact_option('contact_secondary_color', '#6c757d')); ?>;
    --contact-success: <?php echo esc_attr(get_contact_option('contact_success_color', '#28a745')); ?>;
    --contact-warning: <?php echo esc_attr(get_contact_option('contact_warning_color', '#ffc107')); ?>;
    --contact-danger: <?php echo esc_attr(get_contact_option('contact_danger_color', '#dc3545')); ?>;
    --contact-white: #ffffff;
    --contact-light: #f8f9fa;
    --contact-dark: #2c3e50;
    --contact-text-light: #6c757d;
    --contact-border: #e0e0e0;
    
    /* Breakpoints standards WordPress */
    --bp-mobile: 480px;
    --bp-tablet: 768px;
    --bp-desktop: 1024px;
    --bp-wide: 1200px;
}

/* Reset et base - UNIQUEMENT pour la page de contact */
.contact-page * {
    box-sizing: border-box;
}

.contact-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 0;
    font-family: inherit; /* Hérite de la police du thème */
}

/* Container responsive */
.contact-page .container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

@media (min-width: 576px) {
    .contact-page .container {
        padding: 0 20px;
    }
}

@media (min-width: 768px) {
    .contact-page .container {
        padding: 0 30px;
    }
}

@media (min-width: 1200px) {
    .contact-page .container {
        padding: 0 40px;
    }
}

/* Layout responsive */
.contact-page .main-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
    padding: 20px 0;
}

@media (min-width: 1024px) {
    .contact-page .main-content {
        flex-direction: row;
        gap: 40px;
        padding: 40px 0;
    }
}

.contact-page .content-area {
    flex: 1;
    order: 1;
}

.contact-page .sidebar-area {
    width: 100%;
    order: 2;
}

@media (min-width: 1024px) {
    .contact-page .sidebar-area {
        width: 350px;
        flex-shrink: 0;
        position: sticky;
        top: 20px;
        align-self: flex-start;
    }
}

/* Header de page responsive */
.contact-page .page-header {
    margin-bottom: 30px;
    text-align: center;
}

@media (min-width: 768px) {
    .contact-page .page-header {
        margin-bottom: 40px;
        text-align: left;
    }
}

.contact-page .page-title {
    font-size: 2rem;
    color: var(--contact-dark);
    margin-bottom: 15px;
    font-weight: 700;
    line-height: 1.2;
}

@media (min-width: 768px) {
    .contact-page .page-title {
        font-size: 2.5rem;
    }
}

@media (min-width: 1024px) {
    .contact-page .page-title {
        font-size: 3rem;
    }
}

.contact-page .page-description {
    font-size: 1rem;
    color: var(--contact-text-light);
    line-height: 1.6;
    max-width: 600px;
    margin: 0 auto;
}

@media (min-width: 768px) {
    .contact-page .page-description {
        font-size: 1.1rem;
        margin: 0;
    }
}

@media (min-width: 1024px) {
    .contact-page .page-description {
        font-size: 1.2rem;
    }
}

/* Formulaire de contact responsive */
.contact-page .contact-form-container {
    background: var(--contact-white);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .contact-page .contact-form-container {
        padding: 30px;
        margin-bottom: 40px;
    }
}

@media (min-width: 1024px) {
    .contact-page .contact-form-container {
        padding: 40px;
    }
}

.contact-page .contact-form-container h3 {
    color: var(--contact-dark);
    margin-bottom: 20px;
    border-bottom: 2px solid var(--contact-primary);
    padding-bottom: 10px;
    font-size: 1.3rem;
    font-weight: 700;
}

@media (min-width: 768px) {
    .contact-page .contact-form-container h3 {
        margin-bottom: 25px;
        font-size: 1.4rem;
    }
}

/* Grille de formulaire responsive */
.contact-page .form-row {
    display: grid;
    grid-template-columns: 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

@media (min-width: 768px) {
    .contact-page .form-row {
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
}

.contact-page .form-group {
    display: flex;
    flex-direction: column;
}

.contact-page .form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--contact-dark);
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .contact-page .form-group label {
        font-size: 1rem;
    }
}

.contact-page .form-group input,
.contact-page .form-group select,
.contact-page .form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--contact-border);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    min-height: 48px; /* Touch-friendly */
    font-family: inherit; /* Hérite de la police du thème */
}

@media (min-width: 768px) {
    .contact-page .form-group input,
    .contact-page .form-group select,
    .contact-page .form-group textarea {
        padding: 14px 16px;
        min-height: auto;
    }
}

.contact-page .form-group input:focus,
.contact-page .form-group select:focus,
.contact-page .form-group textarea:focus {
    outline: none;
    border-color: var(--contact-primary);
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.contact-page .form-group select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="%23666" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>');
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 12px;
}

.contact-page .form-group textarea {
    resize: vertical;
    min-height: 120px;
}

@media (min-width: 768px) {
    .contact-page .form-group textarea {
        min-height: 140px;
    }
}

.contact-page .required {
    color: var(--contact-danger);
}

/* Actions du formulaire */
.contact-page .form-actions {
    text-align: center;
    margin-top: 25px;
}

@media (min-width: 768px) {
    .contact-page .form-actions {
        margin-top: 30px;
    }
}

.contact-page .btn {
    padding: 15px 30px;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    min-height: 48px; /* Touch-friendly */
    background: var(--contact-primary);
    color: white;
    font-family: inherit; /* Hérite de la police du thème */
}

@media (min-width: 768px) {
    .contact-page .btn {
        padding: 15px 40px;
        font-size: 1.1rem;
        min-height: auto;
    }
}

.contact-page .btn:hover {
    background: var(--contact-primary);
    filter: brightness(1.1);
    transform: translateY(-2px);
}

.contact-page .btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.contact-page .form-note {
    margin-top: 15px;
    font-size: 0.85rem;
    color: var(--contact-text-light);
    text-align: center;
}

@media (min-width: 768px) {
    .contact-page .form-note {
        font-size: 0.9rem;
    }
}

/* Carte de localisation responsive */
.contact-page .location-map {
    background: var(--contact-white);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .contact-page .location-map {
        padding: 25px;
    }
}

@media (min-width: 1024px) {
    .contact-page .location-map {
        padding: 30px;
    }
}

.contact-page .location-map h3 {
    color: var(--contact-dark);
    margin-bottom: 20px;
    border-bottom: 2px solid var(--contact-success);
    padding-bottom: 10px;
    font-size: 1.2rem;
    font-weight: 700;
}

@media (min-width: 768px) {
    .contact-page .location-map h3 {
        font-size: 1.3rem;
    }
}

.contact-page .map-placeholder {
    background: #f0f0f0;
    height: 250px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    margin-bottom: 20px;
    text-align: center;
    padding: 20px;
}

@media (min-width: 768px) {
    .contact-page .map-placeholder {
        height: 300px;
    }
}

.contact-page .map-placeholder-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

@media (min-width: 768px) {
    .contact-page .map-placeholder-icon {
        font-size: 3rem;
    }
}

.contact-page .map-placeholder-title {
    font-size: 1rem;
    font-weight: 500;
    margin-bottom: 5px;
}

@media (min-width: 768px) {
    .contact-page .map-placeholder-title {
        font-size: 1.1rem;
    }
}

.contact-page .map-placeholder-subtitle {
    font-size: 0.8rem;
}

@media (min-width: 768px) {
    .contact-page .map-placeholder-subtitle {
        font-size: 0.9rem;
    }
}

.contact-page .location-info {
    text-align: center;
}

.contact-page .location-info h4 {
    color: var(--contact-dark);
    margin-bottom: 10px;
    font-size: 1.1rem;
}

@media (min-width: 768px) {
    .contact-page .location-info h4 {
        font-size: 1.2rem;
    }
}

.contact-page .location-info p {
    color: var(--contact-text-light);
    margin: 0;
    line-height: 1.5;
}

/* Sidebar responsive */
.contact-page .contact-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

@media (min-width: 768px) {
    .contact-page .contact-sidebar {
        gap: 25px;
    }
}

@media (min-width: 1024px) {
    .contact-page .contact-sidebar {
        gap: 30px;
    }
}

/* Cartes de la sidebar */
.contact-page .sidebar-card {
    background: var(--contact-white);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .contact-page .sidebar-card {
        padding: 25px;
    }
}

@media (min-width: 1024px) {
    .contact-page .sidebar-card {
        padding: 30px;
    }
}

.contact-page .sidebar-card h3 {
    margin-top: 0;
    color: var(--contact-dark);
    border-bottom: 2px solid var(--contact-primary);
    padding-bottom: 10px;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 20px;
}

@media (min-width: 768px) {
    .contact-page .sidebar-card h3 {
        font-size: 1.2rem;
    }
}

@media (min-width: 1024px) {
    .contact-page .sidebar-card h3 {
        font-size: 1.3rem;
    }
}

/* Items de contact */
.contact-page .contact-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

@media (min-width: 768px) {
    .contact-page .contact-item {
        gap: 15px;
        margin-bottom: 25px;
    }
}

.contact-page .contact-item:hover {
    transform: translateY(-2px);
}

.contact-page .contact-item:last-child {
    margin-bottom: 0;
}

.contact-page .contact-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
    color: white;
}

@media (min-width: 768px) {
    .contact-page .contact-icon {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
}

.contact-page .contact-icon.phone {
    background: var(--contact-primary);
}

.contact-page .contact-icon.email {
    background: var(--contact-success);
}

.contact-page .contact-icon.address {
    background: var(--contact-warning);
}

.contact-page .contact-icon.hours {
    background: var(--contact-danger);
}

.contact-page .contact-details h4 {
    margin: 0 0 5px 0;
    color: var(--contact-dark);
    font-size: 1rem;
    font-weight: 600;
}

@media (min-width: 768px) {
    .contact-page .contact-details h4 {
        font-size: 1.1rem;
    }
}

.contact-page .contact-details p {
    margin: 0;
    color: var(--contact-text-light);
    line-height: 1.4;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .contact-page .contact-details p {
        font-size: 1rem;
    }
}

.contact-page .contact-details a {
    color: var(--contact-primary);
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-page .contact-details a:hover {
    color: var(--contact-success);
}

.contact-page .contact-details small {
    color: var(--contact-text-light);
    font-size: 0.8rem;
    display: block;
    margin-top: 3px;
}

@media (min-width: 768px) {
    .contact-page .contact-details small {
        font-size: 0.85rem;
    }
}

/* FAQ Card */
.contact-page .faq-card {
    background: var(--contact-light);
}

.contact-page .faq-item {
    margin-bottom: 15px;
    transition: all 0.3s ease;
    padding: 10px;
    border-radius: 8px;
}

@media (min-width: 768px) {
    .contact-page .faq-item {
        margin-bottom: 20px;
        padding: 12px;
    }
}

.contact-page .faq-item:hover {
    background: rgba(0, 123, 255, 0.05);
}

.contact-page .faq-item:last-child {
    margin-bottom: 0;
}

.contact-page .faq-item h4 {
    color: var(--contact-dark);
    font-size: 0.9rem;
    margin-bottom: 8px;
    font-weight: 600;
    transition: color 0.3s ease;
}

@media (min-width: 768px) {
    .contact-page .faq-item h4 {
        font-size: 1rem;
    }
}

.contact-page .faq-item:hover h4 {
    color: var(--contact-primary);
}

.contact-page .faq-item p {
    color: var(--contact-text-light);
    font-size: 0.8rem;
    margin: 0;
    line-height: 1.5;
}

@media (min-width: 768px) {
    .contact-page .faq-item p {
        font-size: 0.9rem;
    }
}

/* Réseaux sociaux */
.contact-page .social-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

@media (min-width: 480px) {
    .contact-page .social-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (min-width: 768px) and (max-width: 1023px) {
    .contact-page .social-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (min-width: 1024px) {
    .contact-page .social-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.contact-page .social-link {
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    text-align: center;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 44px; /* Touch-friendly */
    font-family: inherit; /* Hérite de la police du thème */
}

@media (min-width: 768px) {
    .contact-page .social-link {
        font-size: 0.9rem;
        min-height: auto;
    }
}

.contact-page .social-link:hover {
    opacity: 0.8;
    transform: translateY(-2px);
}

.contact-page .social-link.facebook {
    background: #1877f2;
}

.contact-page .social-link.twitter {
    background: #1da1f2;
}

.contact-page .social-link.linkedin {
    background: #0077b5;
}

.contact-page .social-link.instagram {
    background: #e4405f;
}

.contact-page .social-card p {
    color: var(--contact-text-light);
    margin-bottom: 20px;
    font-size: 0.85rem;
    line-height: 1.5;
}

@media (min-width: 768px) {
    .contact-page .social-card p {
        font-size: 0.9rem;
    }
}

/* Messages d'état */
.contact-page .form-message {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
    display: none;
}

.contact-page .form-message.success {
    background: rgba(40, 167, 69, 0.1);
    color: var(--contact-success);
    border: 1px solid rgba(40, 167, 69, 0.2);
}

.contact-page .form-message.error {
    background: rgba(220, 53, 69, 0.1);
    color: var(--contact-danger);
    border: 1px solid rgba(220, 53, 69, 0.2);
}

.contact-page .form-message.show {
    display: block;
}

/* Accessibilité */
@media (prefers-reduced-motion: reduce) {
    .contact-page * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Focus visible pour l'accessibilité */
.contact-page .btn:focus-visible,
.contact-page .form-group input:focus-visible,
.contact-page .form-group select:focus-visible,
.contact-page .form-group textarea:focus-visible,
.contact-page .social-link:focus-visible {
    outline: 2px solid var(--contact-primary);
    outline-offset: 2px;
}

/* Print styles */
@media print {
    .contact-page .social-card,
    .contact-page .form-actions {
        display: none;
    }
    
    .contact-page .main-content {
        flex-direction: column;
    }
    
    .contact-page .sidebar-area {
        width: 100%;
    }
    
    .contact-page .contact-form-container,
    .contact-page .sidebar-card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<main class="site-main contact-page">
    <div class="container">
        <div class="main-content">
            <!-- Zone de contenu principal -->
            <div class="content-area">
                <!-- En-tête de page -->
                <header class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-envelope"></i>
                        <?php echo __tc(esc_html($page_title), get_current_language()); ?>
                    </h1>
                    <p class="page-description">
                        <?php echo __tc(esc_html($page_description), get_current_language()); ?>
                    </p>
                </header>

                <!-- Messages d'état -->
                <div id="form-success" class="form-message success <?php echo $success_message ? 'show' : ''; ?>">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success_message ?: __tc('Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.', get_current_language()); ?>
                </div>
                
                <div id="form-error" class="form-message error <?php echo $error_message ? 'show' : ''; ?>">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error_message ?: __tc('Une erreur est survenue. Veuillez réessayer.', get_current_language()); ?>
                </div>

                <!-- Formulaire de contact -->
                <div class="contact-form-container">
                    <h3>
                        <i class="fas fa-paper-plane"></i>
                        <?php echo __tc(esc_html($form_title), get_current_language()); ?>
                    </h3>
                    
                    <form id="contact-form" class="contact-form" method="post">
                        <?php wp_nonce_field('contact_form_nonce', 'contact_nonce'); ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_name">
                                    <i class="fas fa-user"></i>
                                    <?php echo __tc('Nom complet', get_current_language()); ?> 
                                    <span class="required">*</span>
                                </label>
                                <input type="text" id="contact_name" name="contact_name" required 
                                       placeholder="<?php echo esc_attr(__tc('Votre nom complet', get_current_language())); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_email">
                                    <i class="fas fa-envelope"></i>
                                    <?php echo __tc('Email', get_current_language()); ?> 
                                    <span class="required">*</span>
                                </label>
                                <input type="email" id="contact_email" name="contact_email" required 
                                       placeholder="<?php echo esc_attr(__tc('votre@email.com', get_current_language())); ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_phone">
                                    <i class="fas fa-phone"></i>
                                    <?php echo __tc('Téléphone', get_current_language()); ?>
                                    <?php if (get_contact_option('contact_form_phone_required', false)): ?>
                                        <span class="required">*</span>
                                    <?php endif; ?>
                                </label>
                                <input type="tel" id="contact_phone" name="contact_phone" 
                                       <?php echo get_contact_option('contact_form_phone_required', false) ? 'required' : ''; ?>
                                       placeholder="<?php echo esc_attr(__tc('Votre numéro de téléphone', get_current_language())); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_subject">
                                    <i class="fas fa-tag"></i>
                                    <?php echo __tc('Sujet', get_current_language()); ?> 
                                    <span class="required">*</span>
                                </label>
                                <select id="contact_subject" name="contact_subject" required>
                                    <option value=""><?php echo __tc('Sélectionner un sujet', get_current_language()); ?></option>
                                    <option value="information"><?php echo __tc('Demande d\'information', get_current_language()); ?></option>
                                    <option value="inscription"><?php echo __tc('Question sur l\'inscription', get_current_language()); ?></option>
                                    <option value="formation"><?php echo __tc('Contenu des formations', get_current_language()); ?></option>
                                    <option value="tarifs"><?php echo __tc('Tarifs et financement', get_current_language()); ?></option>
                                    <option value="planning"><?php echo __tc('Planning et horaires', get_current_language()); ?></option>
                                    <option value="certificat"><?php echo __tc('Certificats et diplômes', get_current_language()); ?></option>
                                    <option value="autre"><?php echo __tc('Autre', get_current_language()); ?></option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_message">
                                <i class="fas fa-comment"></i>
                                <?php echo __tc('Message', get_current_language()); ?> 
                                <span class="required">*</span>
                            </label>
                            <textarea id="contact_message" name="contact_message" required 
                                      placeholder="<?php echo esc_attr(__tc('Décrivez votre demande en détail...', get_current_language())); ?>"></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn">
                                <i class="fas fa-paper-plane"></i>
                                <?php echo __tc('Envoyer le Message', get_current_language()); ?>
                            </button>
                            <p class="form-note">
                                <i class="fas fa-clock"></i>
                                <?php echo __tc('Nous vous répondrons dans les plus brefs délais.', get_current_language()); ?>
                            </p>
                        </div>
                    </form>
                </div>

                <!-- Carte avec localisation -->
                <div class="location-map">
                    <h3>
                        <i class="fas fa-map-marker-alt"></i>
                        <?php echo __tc('Notre Localisation', get_current_language()); ?>
                    </h3>
                    
                   <div class="map-placeholder">
                        <div>
                            <i class="fas fa-map-marked-alt map-placeholder-icon"></i>
                            <div class="map-placeholder-title"><?php echo __tc('Carte Interactive', get_current_language()); ?></div>
                            <div class="map-placeholder-subtitle"><?php echo __tc('(Intégration Google Maps à configurer)', get_current_language()); ?></div>
                        </div>
                    </div>
                    
                    <div class="location-info">
                        <h4><?php echo esc_html($establishment_name); ?></h4>
                        <p><?php echo nl2br(esc_html($address)); ?></p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="sidebar-area">
                <div class="contact-sidebar">
                    <!-- Informations de contact -->
                    <div class="sidebar-card contact-info-card">
                        <h3>
                            <i class="fas fa-info-circle"></i>
                            <?php echo __tc('Informations de Contact', get_current_language()); ?>
                        </h3>
                        
                        <div class="contact-item">
                            <div class="contact-icon phone">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php echo __tc('Téléphone', get_current_language()); ?></h4>
                                <p>
                                    <a href="tel:<?php echo esc_attr(str_replace([' ', '-', '(', ')'], '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                                </p>
                                <small><?php echo __tc('Lun-Ven: 9h-18h', get_current_language()); ?></small>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon email">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php echo __tc('Email', get_current_language()); ?></h4>
                                <p>
                                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                </p>
                                <small><?php echo __tc('Réponse sous 24h', get_current_language()); ?></small>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon address">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php echo __tc('Adresse', get_current_language()); ?></h4>
                                <p><?php echo nl2br(esc_html($address)); ?></p>
                                <small><?php echo esc_html($metro_info); ?></small>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon hours">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-details">
                                <h4><?php echo __tc('Horaires d\'ouverture', get_current_language()); ?></h4>
                                <p>
                                    <?php echo esc_html($hours['weekdays']); ?><br>
                                    <?php echo esc_html($hours['saturday']); ?><br>
                                    <?php echo esc_html($hours['sunday']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ rapide -->
                    <div class="sidebar-card faq-card">
                        <h3>
                            <i class="fas fa-question-circle"></i>
                            <?php echo __tc('Questions Fréquentes', get_current_language()); ?>
                        </h3>
                        
                        <?php foreach ($faq as $faq_item): ?>
                        <div class="faq-item">
                            <h4>
                                <i class="<?php echo esc_attr($faq_item['icon']); ?>"></i>
                                <?php echo __tc(esc_html($faq_item['question']), get_current_language()); ?>
                            </h4>
                            <p>
                                <?php echo __tc(esc_html($faq_item['answer']), get_current_language()); ?>
                            </p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Réseaux sociaux -->
                    <div class="sidebar-card social-card">
                        <h3>
                            <i class="fas fa-share-alt"></i>
                            <?php echo __tc('Suivez-nous', get_current_language()); ?>
                        </h3>
                        <p>
                            <?php echo __tc('Restez connecté pour nos dernières actualités, formations et conseils professionnels.', get_current_language()); ?>
                        </p>
                        
                        <div class="social-grid">
                            <a href="<?php echo esc_url($social['facebook']); ?>" class="social-link facebook">
                                <i class="fab fa-facebook-f"></i>
                                <span>Facebook</span>
                            </a>
                            <a href="<?php echo esc_url($social['twitter']); ?>" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                                <span>Twitter</span>
                            </a>
                            <a href="<?php echo esc_url($social['linkedin']); ?>" class="social-link linkedin">
                                <i class="fab fa-linkedin-in"></i>
                                <span>LinkedIn</span>
                            </a>
                            <a href="<?php echo esc_url($social['instagram']); ?>" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                                <span>Instagram</span>
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php get_footer(); ?>