<?php
/**
 * Template Name: Page d'inscription
 * Template pour la page d'inscription aux formations
 */

get_header(); ?>

<style>
/* Variables CSS pour la cohérence */
:root {
    --inscription-primary: #2563eb;
    --inscription-primary-dark: #1d4ed8;
    --inscription-success: #10b981;
    --inscription-error: #ef4444;
    --inscription-warning: #f59e0b;
    --inscription-text-dark: #1f2937;
    --inscription-text-light: #6b7280;
    --inscription-bg-light: #f8fafc;
    --inscription-border: #e5e7eb;
    --inscription-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --inscription-shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    --inscription-radius: 16px;
    --inscription-radius-sm: 8px;
    --inscription-spacing: 24px;
}

/* Reset et base */
* {
    box-sizing: border-box;
}

/* Layout principal */
.inscription-main-container {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0f9ff 100%);
    min-height: 100vh;
    padding: var(--inscription-spacing) 0;
    position: relative;
    overflow: hidden;
}

.inscription-main-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(37, 99, 235, 0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
    pointer-events: none;
}

.inscription-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 1;
}

.inscription-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
    align-items: start;
}

/* En-tête de la page */
.inscription-header {
    text-align: center;
    margin-bottom: 40px;
    padding: 40px 0;
    background: linear-gradient(135deg, var(--inscription-primary), var(--inscription-primary-dark));
    color: white;
    border-radius: var(--inscription-radius);
    position: relative;
    overflow: hidden;
}

.inscription-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.inscription-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
}

.inscription-description {
    font-size: 1.25rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Bannière de présélection */
.preselected-banner {
    background: linear-gradient(135deg, var(--inscription-success), #059669);
    color: white;
    padding: 24px;
    border-radius: var(--inscription-radius);
    margin-bottom: 32px;
    box-shadow: var(--inscription-shadow-lg);
    position: relative;
    overflow: hidden;
    animation: slideInDown 0.6s ease-out;
}

.preselected-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: shimmer 2s infinite;
}

.preselected-banner-content {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    z-index: 1;
}

.preselected-banner-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
}

.preselected-banner-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.preselected-banner-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
}

/* Formulaire principal */
.enrollment-form-container {
    background: white;
    border-radius: var(--inscription-radius);
    padding: 40px;
    box-shadow: var(--inscription-shadow-lg);
    position: relative;
    overflow: hidden;
}

.enrollment-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--inscription-primary), var(--inscription-success));
}

/* Sections du formulaire */
.form-section {
    margin-bottom: 40px;
    position: relative;
}

.form-section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--inscription-bg-light);
    position: relative;
}

.form-section-header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 60px;
    height: 2px;
    background: var(--inscription-primary);
}

.form-section-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--inscription-primary), var(--inscription-primary-dark));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.form-section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--inscription-text-dark);
    margin: 0;
}

/* Grille de champs */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

.form-group {
    position: relative;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--inscription-text-dark);
    font-size: 14px;
}

.form-label-icon {
    color: var(--inscription-primary);
    font-size: 16px;
}

.form-required {
    color: var(--inscription-error);
    font-weight: 700;
}

/* Styles des champs */
.form-input,
.form-select,
.form-textarea {
    width: 100%;
    padding: 16px 20px;
    border: 2px solid var(--inscription-border);
    border-radius: var(--inscription-radius-sm);
    font-size: 16px;
    font-family: inherit;
    transition: all 0.3s ease;
    background: var(--inscription-bg-light);
    position: relative;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: var(--inscription-primary);
    background: white;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    transform: translateY(-2px);
}

.form-input:hover:not(:focus),
.form-select:hover:not(:focus),
.form-textarea:hover:not(:focus) {
    border-color: #d1d5db;
    background: white;
}

.form-input.error,
.form-select.error,
.form-textarea.error {
    border-color: var(--inscription-error);
    background: #fef2f2;
}

.form-textarea {
    resize: vertical;
    min-height: 120px;
}

/* Détails de formation */
.formation-details {
    background: linear-gradient(135deg, var(--inscription-bg-light), #e0f2fe);
    padding: 24px;
    border-radius: var(--inscription-radius-sm);
    margin: 20px 0;
    border-left: 4px solid var(--inscription-primary);
    position: relative;
    overflow: hidden;
}

.formation-details::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.1), transparent);
    border-radius: 50%;
    transform: translate(50%, -50%);
}

.formation-details-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.formation-details-icon {
    color: var(--inscription-primary);
    font-size: 20px;
}

.formation-details-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--inscription-text-dark);
    margin: 0;
}

.formation-details-description {
    color: var(--inscription-text-light);
    margin-bottom: 20px;
    line-height: 1.6;
}

.formation-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 16px;
}

.formation-detail-item {
    background: white;
    padding: 16px;
    border-radius: var(--inscription-radius-sm);
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.formation-detail-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.formation-detail-icon {
    color: var(--inscription-primary);
    font-size: 24px;
    margin-bottom: 8px;
}

.formation-detail-label {
    font-size: 12px;
    color: var(--inscription-text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.formation-detail-value {
    font-weight: 700;
    color: var(--inscription-text-dark);
    font-size: 14px;
}

/* Checkboxes personnalisées */
.checkbox-group {
    margin: 32px 0;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
    padding: 16px;
    border-radius: var(--inscription-radius-sm);
    transition: all 0.3s ease;
    margin-bottom: 12px;
}

.checkbox-label:hover {
    background: var(--inscription-bg-light);
}

.checkbox-input {
    appearance: none;
    width: 20px;
    height: 20px;
    border: 2px solid var(--inscription-border);
    border-radius: 4px;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    flex-shrink: 0;
    margin-top: 2px;
}

.checkbox-input:checked {
    background: var(--inscription-primary);
    border-color: var(--inscription-primary);
}

.checkbox-input:checked::after {
    content: '\f00c';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    color: white;
    font-size: 12px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.checkbox-text {
    font-size: 14px;
    line-height: 1.5;
    color: var(--inscription-text-dark);
}

.checkbox-text .link {
    color: var(--inscription-primary);
    text-decoration: underline;
    transition: color 0.3s ease;
}

.checkbox-text .link:hover {
    color: var(--inscription-primary-dark);
}

/* Bouton de soumission */
.form-actions {
    text-align: center;
    margin-top: 40px;
    padding-top: 32px;
    border-top: 1px solid var(--inscription-border);
}

.submit-button {
    background: linear-gradient(135deg, var(--inscription-primary), var(--inscription-primary-dark));
    color: white;
    border: none;
    padding: 18px 48px;
    border-radius: var(--inscription-radius-sm);
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
    position: relative;
    overflow: hidden;
}

.submit-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.submit-button:hover::before {
    left: 100%;
}

.submit-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px 0 rgba(37, 99, 235, 0.5);
}

.submit-button:active {
    transform: translateY(-1px);
}

.submit-note {
    margin-top: 16px;
    font-size: 14px;
    color: var(--inscription-text-light);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* Sidebar */
.enrollment-sidebar {
    position: sticky;
    top: 100px;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.sidebar-card {
    background: white;
    border-radius: var(--inscription-radius);
    padding: 32px;
    box-shadow: var(--inscription-shadow-lg);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.sidebar-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--inscription-primary), var(--inscription-success));
}

.sidebar-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.sidebar-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.sidebar-card-icon {
    color: var(--inscription-primary);
    font-size: 20px;
}

.sidebar-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--inscription-text-dark);
    margin: 0;
}

.sidebar-card-description {
    color: var(--inscription-text-light);
    margin-bottom: 24px;
    line-height: 1.6;
}

/* Informations de contact */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-info-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: var(--inscription-bg-light);
    border-radius: var(--inscription-radius-sm);
    transition: all 0.3s ease;
}

.contact-info-item:hover {
    background: #e0f2fe;
    transform: translateX(4px);
}

.contact-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--inscription-primary), var(--inscription-primary-dark));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.contact-info-content h4 {
    margin: 0 0 4px 0;
    font-weight: 600;
    color: var(--inscription-text-dark);
    font-size: 14px;
}

.contact-info-content a {
    color: var(--inscription-primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.contact-info-content a:hover {
    color: var(--inscription-primary-dark);
    text-decoration: underline;
}

.contact-info-content span {
    color: var(--inscription-text-light);
    font-size: 14px;
}

/* Processus d'inscription */
.process-steps {
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: relative;
}

.process-step {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    position: relative;
}

.process-step:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 19px;
    top: 45px;
    width: 2px;
    height: 30px;
    background: linear-gradient(180deg, var(--inscription-primary), var(--inscription-border));
}

.process-step-number {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--inscription-primary), var(--inscription-primary-dark));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
}

.process-step-number.completed {
    background: linear-gradient(135deg, var(--inscription-success), #059669);
}

.process-step-content h4 {
    margin: 0 0 6px 0;
    font-weight: 700;
    color: var(--inscription-text-dark);
    font-size: 16px;
}

.process-step-content p {
    margin: 0;
    color: var(--inscription-text-light);
    font-size: 14px;
    line-height: 1.5;
}

/* Témoignage */
.testimonial {
    background: linear-gradient(135deg, var(--inscription-bg-light), #e0f2fe);
    border-left: 4px solid var(--inscription-primary);
}

.testimonial-quote {
    font-style: italic;
    color: var(--inscription-text-dark);
    margin-bottom: 20px;
    position: relative;
    font-size: 16px;
    line-height: 1.6;
}

.testimonial-quote::before {
    content: '\f10d';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    color: var(--inscription-primary);
    font-size: 24px;
    position: absolute;
    left: -16px;
    top: -8px;
    opacity: 0.3;
}

.testimonial-content {
    display: flex;
    align-items: center;
    gap: 16px;
}

.testimonial-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--inscription-primary);
}

.testimonial-author h5 {
    margin: 0 0 4px 0;
    font-weight: 700;
    color: var(--inscription-text-dark);
    font-size: 16px;
}

.testimonial-author span {
    color: var(--inscription-text-light);
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* États de chargement */
.submit-button.loading {
    pointer-events: none;
    opacity: 0.8;
}

.submit-button.loading .btn-text {
    opacity: 0;
}

.submit-button.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Animations */
@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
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

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Application des animations */
.enrollment-form-container {
    animation: slideInLeft 0.8s ease-out;
}

.enrollment-sidebar {
    animation: slideInRight 0.8s ease-out;
}

.form-section {
    animation: fadeInUp 0.6s ease-out;
}

.form-section:nth-child(1) { animation-delay: 0.1s; }
.form-section:nth-child(2) { animation-delay: 0.2s; }
.form-section:nth-child(3) { animation-delay: 0.3s; }

.sidebar-card {
    animation: fadeInUp 0.6s ease-out;
}

.sidebar-card:nth-child(1) { animation-delay: 0.4s; }
.sidebar-card:nth-child(2) { animation-delay: 0.5s; }
.sidebar-card:nth-child(3) { animation-delay: 0.6s; }

/* Responsive Design */
@media (max-width: 1200px) {
    .inscription-grid {
        grid-template-columns: 1fr 350px;
        gap: 32px;
    }
}

@media (max-width: 1024px) {
    .inscription-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .enrollment-sidebar {
        position: static;
        top: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }
    
    .inscription-title {
        font-size: 2.5rem;
    }
    
    .enrollment-form-container {
        padding: 32px;
    }
}

@media (max-width: 768px) {
    .inscription-container {
        padding: 0 16px;
    }
    
    .inscription-header {
        padding: 32px 20px;
        margin-bottom: 32px;
    }
    
    .inscription-title {
        font-size: 2rem;
        flex-direction: column;
        gap: 12px;
    }
    
    .inscription-description {
        font-size: 1rem;
    }
    
    .enrollment-form-container {
        padding: 24px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-section-header {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .form-section-title {
        font-size: 1.25rem;
    }
    
    .preselected-banner-content {
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .formation-details-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .contact-info-item {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .process-step {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .process-step:not(:last-child)::after {
        display: none;
    }
    
    .process-step-number {
        margin: 0 auto;
    }
    
    .testimonial-content {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .sidebar-card {
        padding: 24px;
    }
    
    .enrollment-sidebar {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .inscription-container {
        padding: 0 12px;
    }
    
    .inscription-header {
        padding: 24px 16px;
    }
    
    .inscription-title {
        font-size: 1.75rem;
    }
    
    .enrollment-form-container {
        padding: 20px;
    }
    
    .form-input,
    .form-select,
    .form-textarea {
        padding: 14px 16px;
        font-size: 16px; /* Évite le zoom sur iOS */
    }
    
    .submit-button {
        width: 100%;
        padding: 16px 32px;
        font-size: 16px;
    }
    
    .formation-details-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .sidebar-card {
        padding: 20px;
    }
    
    .preselected-banner {
        margin-left: -12px;
        margin-right: -12px;
        border-radius: 0;
    }
}

/* Mode sombre (optionnel) */
@media (prefers-color-scheme: dark) {
    .enrollment-form-container,
    .sidebar-card {
        background: #1f2937;
        color: #f9fafb;
    }
    
    .form-input,
    .form-select,
    .form-textarea {
        background: #374151;
        border-color: #4b5563;
        color: #f9fafb;
    }
    
    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        background: #4b5563;
    }
    
    .contact-info-item {
        background: #374151;
    }
    
    .formation-details {
        background: #374151;
    }
}

/* Améliorations d'accessibilité */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Focus visible pour l'accessibilité */
.form-input:focus-visible,
.form-select:focus-visible,
.form-textarea:focus-visible,
.checkbox-input:focus-visible,
.submit-button:focus-visible {
    outline: 2px solid var(--inscription-primary);
    outline-offset: 2px;
}
</style>

<main class="site-main">
    <div class="inscription-main-container">
        <div class="inscription-container">
            <!-- En-tête de la page -->
            <header class="inscription-header">
                <h1 class="inscription-title">
                    <i class="fas fa-user-plus"></i>
                    <?php echo get_inscription_customizer_text('inscription_page_title', 'Inscription aux Formations'); ?>
                </h1>
                <p class="inscription-description">
                    <?php echo get_inscription_customizer_text('inscription_page_description', 'Rejoignez notre centre de formation et développez vos compétences avec nos programmes certifiants.'); ?>
                </p>
            </header>

            <div class="inscription-grid">
                <div class="inscription-main-content">
                    <!-- Affichage de la formation présélectionnée -->
                    <?php 
                    // Récupérer l'ID de formation depuis l'URL
                    $preselected_formation_id = null;
                    
                    if (isset($_GET['f_id']) && !empty($_GET['f_id'])) {
                        $formation_id = intval($_GET['f_id']);
                    } elseif (isset($_GET['formation']) && !empty($_GET['formation'])) {
                        $formation_id = intval($_GET['formation']);
                    } else {
                        $formation_id = 0;
                    }
                    
                    if ($formation_id > 0) {
                        $formation_post = get_post($formation_id);
                        if ($formation_post && $formation_post->post_type === 'formation' && $formation_post->post_status === 'publish') {
                            $preselected_formation_id = $formation_id;
                        }
                    }
                    
                    $preselected_formation = null;
                    if ($preselected_formation_id) {
                        $preselected_formation = get_post($preselected_formation_id);
                    }
                    
                    if ($preselected_formation): ?>
                        <div class="preselected-banner">
                            <div class="preselected-banner-content">
                                <div class="preselected-banner-icon">
                                    <i class="fas fa-bullseye"></i>
                                </div>
                                <div>
                                    <h3 class="preselected-banner-title">
                                        <?php echo get_inscription_customizer_text('inscription_preselection_title', 'Formation présélectionnée'); ?>
                                    </h3>
                                    <p class="preselected-banner-subtitle">
                                        <strong><?php echo esc_html($preselected_formation->post_title); ?></strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire d'inscription -->
                    <div class="enrollment-form-container">
                        <form id="enrollment-form" class="enrollment-form" method="post">
                            <?php wp_nonce_field('training_center_nonce', 'nonce'); ?>
                            
                            <!-- Section Informations Personnelles -->
                            <div class="form-section">
                                <div class="form-section-header">
                                    <div class="form-section-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <h3 class="form-section-title">
                                        <?php echo get_inscription_customizer_text('inscription_personal_info_title', 'Informations Personnelles'); ?>
                                    </h3>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="first_name" class="form-label">
                                            <i class="fas fa-user form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_first_name_label', 'Prénom'); ?> 
                                            <span class="form-required">*</span>
                                        </label>
                                        <input type="text" id="first_name" name="first_name" required class="form-input" 
                                               placeholder="<?php echo get_inscription_customizer_text('inscription_first_name_placeholder', 'Votre prénom'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="last_name" class="form-label">
                                            <i class="fas fa-user form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_last_name_label', 'Nom'); ?> 
                                            <span class="form-required">*</span>
                                        </label>
                                        <input type="text" id="last_name" name="last_name" required class="form-input"
                                               placeholder="<?php echo get_inscription_customizer_text('inscription_last_name_placeholder', 'Votre nom'); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_email_label', 'Email'); ?> 
                                            <span class="form-required">*</span>
                                        </label>
                                        <input type="email" id="email" name="email" required class="form-input"
                                               placeholder="<?php echo get_inscription_customizer_text('inscription_email_placeholder', 'votre@email.com'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_phone_label_form', 'Téléphone'); ?>
                                        </label>
                                        <input type="tel" id="phone" name="phone" class="form-input"
                                               placeholder="<?php echo get_inscription_customizer_text('inscription_phone_placeholder', '+33 1 23 45 67 89'); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="birth_date" class="form-label">
                                            <i class="fas fa-calendar-alt form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_birth_date_label', 'Date de naissance'); ?>
                                        </label>
                                        <input type="date" id="birth_date" name="birth_date" class="form-input">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="gender" class="form-label">
                                            <i class="fas fa-venus-mars form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_gender_label', 'Genre'); ?>
                                        </label>
                                        <select id="gender" name="gender" class="form-select">
                                            <option value=""><?php echo get_inscription_customizer_text('inscription_select_option', 'Sélectionner'); ?></option>
                                            <option value="male"><?php echo get_inscription_customizer_text('inscription_gender_male', 'Homme'); ?></option>
                                            <option value="female"><?php echo get_inscription_customizer_text('inscription_gender_female', 'Femme'); ?></option>
                                            <option value="other"><?php echo get_inscription_customizer_text('inscription_gender_other', 'Autre'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="address" class="form-label">
                                        <i class="fas fa-map-marker-alt form-label-icon"></i>
                                        <?php echo get_inscription_customizer_text('inscription_address_label', 'Adresse'); ?>
                                    </label>
                                    <textarea id="address" name="address" rows="3" class="form-textarea"
                                              placeholder="<?php echo get_inscription_customizer_text('inscription_address_placeholder', 'Votre adresse complète'); ?>"></textarea>
                                </div>
                            </div>

                            <!-- Section Formation Souhaitée -->
                            <div class="form-section">
                                <div class="form-section-header">
                                    <div class="form-section-icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <h3 class="form-section-title">
                                        <?php echo get_inscription_customizer_text('inscription_formation_section_title', 'Formation Souhaitée'); ?>
                                    </h3>
                                </div>
                                
                                <div class="form-group">
                                    <label for="formation" class="form-label">
                                        <i class="fas fa-book form-label-icon"></i>
                                        <?php echo get_inscription_customizer_text('inscription_formation_label', 'Choisir une formation'); ?> 
                                        <span class="form-required">*</span>
                                    </label>
                                    <select id="formation" name="formation" required class="form-select">
                                        <option value=""><?php echo get_inscription_customizer_text('inscription_select_formation', 'Sélectionner une formation'); ?></option>
                                        <?php
                                        $formations = get_posts(array(
                                            'post_type' => 'formation',
                                            'posts_per_page' => -1,
                                            'post_status' => 'publish',
                                            'orderby' => 'title',
                                            'order' => 'ASC'
                                        ));
                                        
                                        if (!empty($formations)) {
                                            foreach ($formations as $formation) {
                                                $selected = ($preselected_formation_id && $preselected_formation_id == $formation->ID) ? 'selected' : '';
                                                echo '<option value="' . $formation->ID . '" ' . $selected . '>' . esc_html($formation->post_title) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php if ($preselected_formation): ?>
                                        <p style="margin-top: 8px; font-size: 14px; color: var(--inscription-success); display: flex; align-items: center; gap: 6px;">
                                            <i class="fas fa-check-circle"></i>
                                            <?php echo get_inscription_customizer_text('inscription_preselected_note', 'Formation présélectionnée automatiquement'); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Détails de la formation présélectionnée -->
                                <?php if ($preselected_formation): ?>
                                    <div id="formation-details" class="formation-details">
                                        <div class="formation-details-header">
                                            <i class="fas fa-clipboard-list formation-details-icon"></i>
                                            <h4 class="formation-details-title">
                                                <?php echo esc_html($preselected_formation->post_title); ?>
                                            </h4>
                                        </div>
                                        
                                        <?php if (get_the_excerpt($preselected_formation->ID)): ?>
                                            <p class="formation-details-description">
                                                <?php echo wp_trim_words(get_the_excerpt($preselected_formation->ID), 25); ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <div class="formation-details-grid">
                                            <?php 
                                            $duration = get_post_meta($preselected_formation->ID, 'duration', true);
                                            $level = get_post_meta($preselected_formation->ID, 'level', true);
                                            $price = get_post_meta($preselected_formation->ID, 'price', true);
                                            
                                            if ($duration): ?>
                                                <div class="formation-detail-item">
                                                    <div class="formation-detail-icon">
                                                        <i class="fas fa-clock"></i>
                                                    </div>
                                                    <div class="formation-detail-label">
                                                        <?php echo get_inscription_customizer_text('inscription_duration_label', 'Durée'); ?>
                                                    </div>
                                                    <div class="formation-detail-value"><?php echo esc_html($duration); ?></div>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($level): ?>
                                                <div class="formation-detail-item">
                                                    <div class="formation-detail-icon">
                                                        <i class="fas fa-signal"></i>
                                                    </div>
                                                    <div class="formation-detail-label">
                                                        <?php echo get_inscription_customizer_text('inscription_level_label', 'Niveau'); ?>
                                                    </div>
                                                    <div class="formation-detail-value"><?php echo esc_html($level); ?></div>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($price): ?>
                                                <div class="formation-detail-item">
                                                    <div class="formation-detail-icon">
                                                        <i class="fas fa-euro-sign"></i>
                                                    </div>
                                                    <div class="formation-detail-label">
                                                        <?php echo get_inscription_customizer_text('inscription_price_label', 'Prix'); ?>
                                                    </div>
                                                    <div class="formation-detail-value"><?php echo esc_html($price); ?></div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="session_preference" class="form-label">
                                            <i class="fas fa-clock form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_session_label', 'Session préférée'); ?>
                                        </label>
                                        <select id="session_preference" name="session_preference" class="form-select">
                                            <option value=""><?php echo get_inscription_customizer_text('inscription_select_option', 'Sélectionner'); ?></option>
                                            <option value="morning"><?php echo get_inscription_customizer_text('inscription_session_morning', 'Matin (9h-12h)'); ?></option>
                                            <option value="afternoon"><?php echo get_inscription_customizer_text('inscription_session_afternoon', 'Après-midi (14h-17h)'); ?></option>
                                            <option value="evening"><?php echo get_inscription_customizer_text('inscription_session_evening', 'Soir (18h-21h)'); ?></option>
                                            <option value="weekend"><?php echo get_inscription_customizer_text('inscription_session_weekend', 'Week-end'); ?></option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="start_date" class="form-label">
                                            <i class="fas fa-calendar-plus form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_start_date_label', 'Date de début souhaitée'); ?>
                                        </label>
                                        <input type="date" id="start_date" name="start_date" min="<?php echo date('Y-m-d'); ?>" class="form-input">
                                    </div>
                                </div>
                            </div>

                            <!-- Section Informations Complémentaires -->
                            <div class="form-section">
                                <div class="form-section-header">
                                    <div class="form-section-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <h3 class="form-section-title">
                                        <?php echo get_inscription_customizer_text('inscription_additional_info_title', 'Informations Complémentaires'); ?>
                                    </h3>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="education_level" class="form-label">
                                            <i class="fas fa-university form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_education_level_label', 'Niveau d\'études'); ?>
                                        </label>
                                        <select id="education_level" name="education_level" class="form-select">
                                            <option value=""><?php echo get_inscription_customizer_text('inscription_select_option', 'Sélectionner'); ?></option>
                                            <option value="high_school"><?php echo get_inscription_customizer_text('inscription_education_high_school', 'Baccalauréat'); ?></option>
                                            <option value="bachelor"><?php echo get_inscription_customizer_text('inscription_education_bachelor', 'Licence/Bachelor'); ?></option>
                                            <option value="master"><?php echo get_inscription_customizer_text('inscription_education_master', 'Master'); ?></option>
                                            <option value="phd"><?php echo get_inscription_customizer_text('inscription_education_phd', 'Doctorat'); ?></option>
                                            <option value="other"><?php echo get_inscription_customizer_text('inscription_education_other', 'Autre'); ?></option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="professional_status" class="form-label">
                                            <i class="fas fa-briefcase form-label-icon"></i>
                                            <?php echo get_inscription_customizer_text('inscription_professional_status_label', 'Statut professionnel'); ?>
                                        </label>
                                        <select id="professional_status" name="professional_status" class="form-select">
                                            <option value=""><?php echo get_inscription_customizer_text('inscription_select_option', 'Sélectionner'); ?></option>
                                            <option value="student"><?php echo get_inscription_customizer_text('inscription_status_student', 'Étudiant'); ?></option>
                                            <option value="employee"><?php echo get_inscription_customizer_text('inscription_status_employee', 'Salarié'); ?></option>
                                            <option value="freelancer"><?php echo get_inscription_customizer_text('inscription_status_freelancer', 'Freelance'); ?></option>
                                            <option value="unemployed"><?php echo get_inscription_customizer_text('inscription_status_unemployed', 'Demandeur d\'emploi'); ?></option>
                                            <option value="entrepreneur"><?php echo get_inscription_customizer_text('inscription_status_entrepreneur', 'Entrepreneur'); ?></option>
                                            <option value="retired"><?php echo get_inscription_customizer_text('inscription_status_retired', 'Retraité'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="motivation" class="form-label">
                                        <i class="fas fa-lightbulb form-label-icon"></i>
                                        <?php echo get_inscription_customizer_text('inscription_motivation_label', 'Motivation / Objectifs'); ?>
                                    </label>
                                    <textarea id="motivation" name="motivation" rows="4" class="form-textarea"
                                              placeholder="<?php echo get_inscription_customizer_text('inscription_motivation_placeholder', 'Décrivez vos objectifs et motivations pour cette formation...'); ?>"></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="how_did_you_hear" class="form-label">
                                        <i class="fas fa-question-circle form-label-icon"></i>
                                        <?php echo get_inscription_customizer_text('inscription_how_hear_label', 'Comment avez-vous connu notre centre ?'); ?>
                                    </label>
                                    <select id="how_did_you_hear" name="how_did_you_hear" class="form-select">
                                        <option value=""><?php echo get_inscription_customizer_text('inscription_select_option', 'Sélectionner'); ?></option>
                                        <option value="google"><?php echo get_inscription_customizer_text('inscription_hear_google', 'Recherche Google'); ?></option>
                                        <option value="social_media"><?php echo get_inscription_customizer_text('inscription_hear_social', 'Réseaux sociaux'); ?></option>
                                        <option value="friend"><?php echo get_inscription_customizer_text('inscription_hear_friend', 'Recommandation d\'un ami'); ?></option>
                                        <option value="advertisement"><?php echo get_inscription_customizer_text('inscription_hear_ad', 'Publicité'); ?></option>
                                        <option value="website"><?php echo get_inscription_customizer_text('inscription_hear_website', 'Site web'); ?></option>
                                        <option value="other"><?php echo get_inscription_customizer_text('inscription_hear_other', 'Autre'); ?></option>
                                    </select>
                                </div>
                            </div>

                            <!-- Conditions générales -->
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="terms" name="terms" required class="checkbox-input">
                                    <span class="checkbox-text">
                                        <?php echo get_inscription_customizer_text('inscription_terms_text', 'J\'accepte les'); ?> 
                                        <a href="#" class="link">
                                            <?php echo get_inscription_customizer_text('inscription_terms_link', 'conditions générales'); ?>
                                        </a> 
                                        <?php echo get_inscription_customizer_text('inscription_and_text', 'et la'); ?> 
                                        <a href="#" class="link">
                                            <?php echo get_inscription_customizer_text('inscription_privacy_link', 'politique de confidentialité'); ?>
                                        </a>
                                        <span class="form-required">*</span>
                                    </span>
                                </label>
                                
                                <label class="checkbox-label">
                                    <input type="checkbox" id="newsletter" name="newsletter" class="checkbox-input">
                                    <span class="checkbox-text">
                                        <i class="fas fa-envelope" style="margin-right: 6px; color: var(--inscription-primary);"></i>
                                        <?php echo get_inscription_customizer_text('inscription_newsletter_text', 'Je souhaite recevoir des informations sur les nouvelles formations et événements'); ?>
                                    </span>
                                </label>
                            </div>

                            <!-- Bouton de soumission -->
                            <div class="form-actions">
                                <button type="submit" class="submit-button" id="submitBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-paper-plane"></i>
                                        <?php echo get_inscription_customizer_text('inscription_submit_text', 'Envoyer ma Demande d\'Inscription'); ?>
                                    </span>
                                </button>
                                <p class="submit-note">
                                    <i class="fas fa-info-circle"></i>
                                    <?php echo get_inscription_customizer_text('inscription_submit_note', 'Votre demande sera traitée dans les 24h. Vous recevrez une confirmation par email.'); ?>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="enrollment-sidebar">
                    <!-- Aide et contact -->
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <i class="fas fa-life-ring sidebar-card-icon"></i>
                            <h3 class="sidebar-card-title">
                                <?php echo get_inscription_customizer_text('inscription_help_title', 'Besoin d\'aide ?'); ?>
                            </h3>
                        </div>
                        <p class="sidebar-card-description">
                            <?php echo get_inscription_customizer_text('inscription_help_description', 'Notre équipe est là pour vous accompagner dans votre inscription.'); ?>
                        </p>
                        
                        <div class="contact-info">
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-info-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_phone_label', 'Téléphone'); ?></h4>
                                    <a href="tel:<?php echo str_replace(' ', '', get_theme_mod('inscription_phone_number', '+33123456789')); ?>">
                                        <?php echo get_theme_mod('inscription_phone_number', '+33 1 23 45 67 89'); ?>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-info-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_email_label', 'Email'); ?></h4>
                                    <a href="mailto:<?php echo get_theme_mod('inscription_email_address', 'inscription@centreformation.fr'); ?>">
                                        <?php echo get_theme_mod('inscription_email_address', 'inscription@centreformation.fr'); ?>
                                    </a>
                                </div>
                            </div>

                            
                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-info-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_hours_label', 'Horaires'); ?></h4>
                                    <span><?php echo get_inscription_customizer_text('inscription_hours_text', 'Lun-Ven: 9h-18h'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Processus d'inscription -->
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <i class="fas fa-list-ol sidebar-card-icon"></i>
                            <h3 class="sidebar-card-title">
                                <?php echo get_inscription_customizer_text('inscription_process_title', 'Processus d\'Inscription'); ?>
                            </h3>
                        </div>
                        
                        <div class="process-steps">
                            <div class="process-step">
                                <div class="process-step-number">1</div>
                                <div class="process-step-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_process_step1_title', 'Soumission'); ?></h4>
                                    <p><?php echo get_inscription_customizer_text('inscription_process_step1_description', 'Remplissez le formulaire d\'inscription'); ?></p>
                                </div>
                            </div>
                            
                            <div class="process-step">
                                <div class="process-step-number">2</div>
                                <div class="process-step-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_process_step2_title', 'Validation'); ?></h4>
                                    <p><?php echo get_inscription_customizer_text('inscription_process_step2_description', 'Étude de votre dossier sous 24h'); ?></p>
                                </div>
                            </div>
                            
                            <div class="process-step">
                                <div class="process-step-number">3</div>
                                <div class="process-step-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_process_step3_title', 'Entretien'); ?></h4>
                                    <p><?php echo get_inscription_customizer_text('inscription_process_step3_description', 'Entretien téléphonique ou en personne'); ?></p>
                                </div>
                            </div>
                            
                            <div class="process-step">
                                <div class="process-step-number completed">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="process-step-content">
                                    <h4><?php echo get_inscription_customizer_text('inscription_process_step4_title', 'Confirmation'); ?></h4>
                                    <p><?php echo get_inscription_customizer_text('inscription_process_step4_description', 'Inscription confirmée et début de formation'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Témoignage -->
                    <div class="sidebar-card testimonial">
                        <div class="sidebar-card-header">
                            <i class="fas fa-quote-left sidebar-card-icon"></i>
                            <h3 class="sidebar-card-title">
                                <?php echo get_inscription_customizer_text('inscription_testimonial_title', 'Témoignage'); ?>
                            </h3>
                        </div>
                        <blockquote class="testimonial-quote">
                            <?php echo get_inscription_customizer_text('inscription_testimonial_text', 'L\'inscription était simple et l\'équipe très réactive. J\'ai été accompagné tout au long du processus.'); ?>
                        </blockquote>
                        <div class="testimonial-content">
                            <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=50" 
                                 alt="Témoignage" class="testimonial-avatar">
                            <div class="testimonial-author">
                                <h5><?php echo get_inscription_customizer_text('inscription_testimonial_author', 'Sarah M.'); ?></h5>
                                <span>
                                    <i class="fas fa-graduation-cap"></i>
                                    <?php echo get_inscription_customizer_text('inscription_testimonial_role', 'Diplômée 2023'); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('enrollment-form');
    const submitBtn = document.getElementById('submitBtn');
    const formationSelect = document.getElementById('formation');
    
    // Gestion de la soumission du formulaire
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'student_registration');
            
            const originalHTML = submitBtn.innerHTML;
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Afficher un message de succès
                    showNotification(data.data.message, 'success');
                    form.reset();
                    
                    // Redirection optionnelle
                    setTimeout(() => {
                        window.location.href = '<?php echo home_url("/dashboard/"); ?>';
                    }, 2000);
                } else {
                    showNotification(data.data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showNotification('<?php echo get_inscription_customizer_text("inscription_error_text", "Une erreur s\'est produite. Veuillez réessayer."); ?>', 'error');
            })
            .finally(() => {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            });
        });
    }
    
    // Validation en temps réel
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            validateField(this);
        });
        
        field.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });
    
    // Validation des champs
    function validateField(field) {
        const value = field.value.trim();
        const isValid = field.checkValidity() && value !== '';
        
        if (isValid) {
            field.classList.remove('error');
            field.style.borderColor = 'var(--inscription-success)';
        } else {
            field.classList.add('error');
        }
        
        return isValid;
    }
    
    // Feedback visuel pour la formation présélectionnée
    if (formationSelect && formationSelect.value) {
        formationSelect.style.borderColor = 'var(--inscription-success)';
        formationSelect.style.backgroundColor = 'rgba(16, 185, 129, 0.05)';
    }
    
    // Animation des sections au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observer les éléments animés
    const animatedElements = document.querySelectorAll('.form-section, .sidebar-card');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
    
    // Amélioration de l'UX des champs
    const inputs = document.querySelectorAll('.form-input, .form-select, .form-textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
    
    // Animation des cartes sidebar au hover
    const sidebarCards = document.querySelectorAll('.sidebar-card');
    sidebarCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Fonction pour afficher les notifications
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                <span>${message}</span>
            </div>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? 'var(--inscription-success)' : 'var(--inscription-error)'};
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideInRight 0.5s ease-out;
            max-width: 400px;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.5s ease-out forwards';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 500);
        }, 5000);
    }
    
    // Ajout des keyframes pour les notifications
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
    `;
    document.head.appendChild(style);
    
    // Effet de parallaxe léger
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const header = document.querySelector('.inscription-header');
        if (header) {
            header.style.transform = `translateY(${scrolled * 0.1}px)`;
        }
    });
    
    // Gestion du mode sombre
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.body.classList.add('dark-mode');
    }
    
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
        if (e.matches) {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    });
});

// Fonction pour créer des particules flottantes
function createFloatingElements() {
    const container = document.querySelector('.inscription-main-container');
    if (!container) return;
    
    for (let i = 0; i < 8; i++) {
        const element = document.createElement('div');
        element.style.cssText = `
            position: absolute;
            width: ${Math.random() * 8 + 4}px;
            height: ${Math.random() * 8 + 4}px;
            background: rgba(37, 99, 235, 0.2);
            border-radius: 50%;
            animation: float ${Math.random() * 8 + 6}s ease-in-out infinite;
            top: ${Math.random() * 100}%;
            left: ${Math.random() * 100}%;
            z-index: 0;
            pointer-events: none;
        `;
        container.appendChild(element);
    }
}

// Ajouter les keyframes pour l'animation des particules
const floatStyle = document.createElement('style');
floatStyle.textContent = `
    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) rotate(0deg); 
            opacity: 0.2;
        }
        50% { 
            transform: translateY(-40px) rotate(180deg); 
            opacity: 0.6;
        }
    }
`;
document.head.appendChild(floatStyle);

// Initialiser les éléments flottants
createFloatingElements();
</script>

<?php get_footer(); ?>