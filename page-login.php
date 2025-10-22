<?php
/**
 * Template pour la page de connexion personnalisée
 */

// Rediriger si déjà connecté
if (is_user_logged_in()) {
    wp_redirect(home_url('/dashboard/'));
    exit;
}

// Traitement de la connexion
$login_error = '';
$login_success = '';

if (isset($_POST['login_submit'])) {
    $username = sanitize_text_field($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    if (empty($username) || empty($password)) {
        $login_error = __tc('Veuillez remplir tous les champs.', get_current_language());
    } else {
        $creds = array(
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => $remember
        );
        
        $user = wp_signon($creds, false);
        
        if (is_wp_error($user)) {
            $login_error = __tc('Nom d\'utilisateur ou mot de passe incorrect.', get_current_language());
        } else {
            wp_redirect(home_url('/dashboard/'));
            exit;
        }
    }
}

get_header(); ?>

<style>
/* Variables CSS pour la cohérence */
:root {
    --login-primary: #2563eb;
    --login-primary-dark: #1d4ed8;
    --login-success: #10b981;
    --login-error: #ef4444;
    --login-warning: #f59e0b;
    --login-text-dark: #1f2937;
    --login-text-light: #6b7280;
    --login-bg-light: #f8fafc;
    --login-border: #e5e7eb;
    --login-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1);
    --login-shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    --login-radius: 16px;
    --login-radius-sm: 8px;
}

/* Reset et base */
* {
    box-sizing: border-box;
}

/* Layout principal */
.login-main-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.login-main-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

.login-wrapper {
    width: 100%;
    max-width: 1200px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

/* Section gauche - Informations */
.login-info-section {
    color: white;
    padding: 40px;
}

.login-info-section h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.1;
    background: linear-gradient(135deg, #ffffff, #e0e7ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.login-info-section p {
    font-size: 1.25rem;
    margin-bottom: 32px;
    opacity: 0.9;
    line-height: 1.6;
}

.login-features {
    display: grid;
    gap: 20px;
}

.login-feature {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: var(--login-radius-sm);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.login-feature:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateX(8px);
}

.login-feature-icon {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.login-feature-content h3 {
    margin: 0 0 4px 0;
    font-size: 16px;
    font-weight: 600;
}

.login-feature-content p {
    margin: 0;
    font-size: 14px;
    opacity: 0.8;
}

/* Section droite - Formulaire */
.login-form-section {
    background: white;
    border-radius: var(--login-radius);
    padding: 48px;
    box-shadow: var(--login-shadow-lg);
    position: relative;
    overflow: hidden;
}

.login-form-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--login-primary), var(--login-success));
}

.login-form-header {
    text-align: center;
    margin-bottom: 40px;
}

.login-form-header .logo {
    width: 64px;
    height: 64px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--login-primary), var(--login-success));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.login-form-header h2 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--login-text-dark);
    margin-bottom: 8px;
}

.login-form-header p {
    color: var(--login-text-light);
    font-size: 16px;
    margin: 0;
}

/* Styles des champs de formulaire */
.form-group {
    margin-bottom: 24px;
    position: relative;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--login-text-dark);
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-input {
    width: 100%;
    padding: 16px 20px;
    border: 2px solid var(--login-border);
    border-radius: var(--login-radius-sm);
    font-size: 16px;
    transition: all 0.3s ease;
    background: var(--login-bg-light);
    font-family: inherit;
}

.form-input:focus {
    outline: none;
    border-color: var(--login-primary);
    background: white;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    transform: translateY(-2px);
}

.form-input:hover:not(:focus) {
    border-color: #d1d5db;
    background: white;
}

.form-input.has-icon {
    padding-right: 50px;
}

.input-icon {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--login-text-light);
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.input-icon:hover {
    color: var(--login-primary);
    background: rgba(37, 99, 235, 0.1);
}

/* Options du formulaire */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    gap: 16px;
}

.custom-checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-size: 14px;
    color: var(--login-text-dark);
    user-select: none;
}

.custom-checkbox input[type="checkbox"] {
    appearance: none;
    width: 20px;
    height: 20px;
    border: 2px solid var(--login-border);
    border-radius: 4px;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    flex-shrink: 0;
}

.custom-checkbox input[type="checkbox"]:checked {
    background: var(--login-primary);
    border-color: var(--login-primary);
}

.custom-checkbox input[type="checkbox"]:checked::after {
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

.forgot-password {
    color: var(--login-primary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.forgot-password:hover {
    color: var(--login-primary-dark);
    text-decoration: underline;
}

/* Boutons */
.btn {
    padding: 16px 32px;
    border-radius: var(--login-radius-sm);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 16px;
    font-family: inherit;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, var(--login-primary), var(--login-primary-dark));
    color: white;
    box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px 0 rgba(37, 99, 235, 0.5);
}

.btn-secondary {
    background: transparent;
    color: var(--login-primary);
    border: 2px solid var(--login-primary);
}

.btn-secondary:hover {
    background: var(--login-primary);
    color: white;
    transform: translateY(-2px);
}

/* Alertes */
.alert {
    padding: 16px 20px;
    border-radius: var(--login-radius-sm);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
    animation: slideInDown 0.5s ease-out;
}

.alert-error {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    color: #dc2626;
    border-left: 4px solid var(--login-error);
}

.alert-success {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    color: #16a34a;
    border-left: 4px solid var(--login-success);
}

/* Section des types d'utilisateurs */
.user-types-section {
    margin-top: 40px;
    padding-top: 32px;
    border-top: 1px solid var(--login-border);
    position: relative;
}

.user-types-section::before {
    content: '';
    position: absolute;
    top: -2px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, var(--login-primary), var(--login-success));
    border-radius: 2px;
}

.user-types-title {
    text-align: center;
    color: var(--login-text-dark);
    margin-bottom: 24px;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.user-types-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.user-type-card {
    text-align: center;
    padding: 20px 16px;
    background: var(--login-bg-light);
    border-radius: var(--login-radius-sm);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.user-type-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(37, 99, 235, 0.1), transparent);
    transition: left 0.5s;
}

.user-type-card:hover::before {
    left: 100%;
}

.user-type-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--login-shadow);
    border-color: var(--login-primary);
    background: white;
}

.user-type-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 12px;
    background: linear-gradient(135deg, var(--login-primary), var(--login-success));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    transition: all 0.3s ease;
}

.user-type-card:hover .user-type-icon {
    transform: scale(1.1) rotate(5deg);
}

.user-type-title {
    font-weight: 600;
    color: var(--login-text-dark);
    font-size: 14px;
    margin-bottom: 6px;
}

.user-type-description {
    font-size: 12px;
    color: var(--login-text-light);
    line-height: 1.4;
}

/* Section des liens d'inscription */
.signup-section {
    margin-top: 32px;
    text-align: center;
}

.signup-text {
    color: var(--login-text-light);
    margin-bottom: 20px;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.signup-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}

/* Section de contact */
.contact-section {
    margin-top: 40px;
    text-align: center;
    padding: 24px;
    background: var(--login-bg-light);
    border-radius: var(--login-radius-sm);
}

.contact-title {
    color: var(--login-text-dark);
    margin-bottom: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.contact-links {
    display: flex;
    gap: 24px;
    justify-content: center;
    flex-wrap: wrap;
}

.contact-link {
    color: var(--login-primary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 6px;
}

.contact-link:hover {
    background: rgba(37, 99, 235, 0.1);
    transform: translateY(-2px);
}

/* Animations */
@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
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
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.login-info-section {
    animation: slideInLeft 0.8s ease-out;
}

.login-form-section {
    animation: slideInRight 0.8s ease-out;
}

.login-feature {
    animation: fadeInUp 0.6s ease-out;
}

.login-feature:nth-child(1) { animation-delay: 0.2s; }
.login-feature:nth-child(2) { animation-delay: 0.4s; }
.login-feature:nth-child(3) { animation-delay: 0.6s; }

/* Responsive Design */
@media (max-width: 1024px) {
    .login-wrapper {
        grid-template-columns: 1fr;
        gap: 40px;
        max-width: 600px;
    }
    
    .login-info-section {
        text-align: center;
        padding: 30px;
    }
    
    .login-info-section h1 {
        font-size: 2.5rem;
    }
    
    .login-features {
        grid-template-columns: 1fr;
        max-width: 400px;
        margin: 0 auto;
    }
}

@media (max-width: 768px) {
    .login-main-container {
        padding: 15px;
    }
    
    .login-form-section {
        padding: 32px 24px;
    }
    
    .login-info-section {
        padding: 24px;
    }
    
    .login-info-section h1 {
        font-size: 2rem;
    }
    
    .login-info-section p {
        font-size: 1rem;
    }
    
    .form-options {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .user-types-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .signup-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .signup-buttons .btn {
        width: 100%;
        max-width: 280px;
    }
    
    .contact-links {
        flex-direction: column;
        gap: 12px;
    }
}

@media (max-width: 480px) {
    .login-form-section {
        padding: 24px 20px;
    }
    
    .login-info-section {
        padding: 20px;
    }
    
    .login-info-section h1 {
        font-size: 1.75rem;
    }
    
    .form-input {
        padding: 14px 16px;
        font-size: 16px; /* Évite le zoom sur iOS */
    }
    
    .btn {
        padding: 14px 24px;
        font-size: 15px;
    }
    
    .login-feature {
        padding: 12px;
    }
    
    .login-feature-icon {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
    
    .user-type-card {
        padding: 16px 12px;
    }
    
    .user-type-icon {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}

/* Mode sombre (optionnel) */
@media (prefers-color-scheme: dark) {
    .login-form-section {
        background: #1f2937;
        color: #f9fafb;
    }
    
    .form-input {
        background: #374151;
        border-color: #4b5563;
        color: #f9fafb;
    }
    
    .form-input:focus {
        background: #4b5563;
    }
    
    .user-type-card {
        background: #374151;
    }
    
    .contact-section {
        background: #374151;
    }
}

/* États de chargement */
.btn.loading {
    pointer-events: none;
    opacity: 0.7;
}

.btn.loading .btn-text {
    opacity: 0;
}

.btn.loading::after {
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
    to {
        transform: rotate(360deg);
    }
}
</style>

<main class="site-main">
    <div class="login-main-container">
        <div class="login-wrapper">
            <!-- Section gauche - Informations -->
            <div class="login-info-section">
                <h1>
                    <i class="fas fa-graduation-cap"></i>
                    <?php echo __tc('Bienvenue', get_current_language()); ?>
                </h1>
                <p>
                    <?php echo __tc('Accédez à votre espace de formation personnalisé et développez vos compétences avec nos programmes certifiants.', get_current_language()); ?>
                </p>
                
                <div class="login-features">
                    <div class="login-feature">
                        <div class="login-feature-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="login-feature-content">
                            <h3><?php echo __tc('Cours en ligne', get_current_language()); ?></h3>
                            <p><?php echo __tc('Accès 24/7 à tous vos cours et ressources', get_current_language()); ?></p>
                        </div>
                    </div>
                    
                    <div class="login-feature">
                        <div class="login-feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="login-feature-content">
                            <h3><?php echo __tc('Certifications', get_current_language()); ?></h3>
                            <p><?php echo __tc('Obtenez des certificats reconnus par l\'industrie', get_current_language()); ?></p>
                        </div>
                    </div>
                    
                    <div class="login-feature">
                        <div class="login-feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="login-feature-content">
                            <h3><?php echo __tc('Communauté', get_current_language()); ?></h3>
                            <p><?php echo __tc('Échangez avec d\'autres apprenants et formateurs', get_current_language()); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section droite - Formulaire -->
            <div class="login-form-section">
                <div class="login-form-header">
                    <div class="logo">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2><?php echo __tc('Connexion', get_current_language()); ?></h2>
                    <p><?php echo __tc('Connectez-vous à votre compte', get_current_language()); ?></p>
                </div>

                <?php if ($login_error) : ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>
                            <strong><?php echo __tc('Erreur:', get_current_language()); ?></strong> 
                            <?php echo $login_error; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($login_success) : ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <div><?php echo $login_success; ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" class="login-form" id="loginForm">
                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="fas fa-user"></i>
                            <?php echo __tc('Nom d\'utilisateur ou Email', get_current_language()); ?>
                        </label>
                        <input type="text" id="username" name="username" required 
                               value="<?php echo isset($_POST['username']) ? esc_attr($_POST['username']) : ''; ?>"
                               class="form-input"
                               placeholder="<?php echo __tc('Entrez votre nom d\'utilisateur ou email', get_current_language()); ?>"
                               autocomplete="username">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i>
                            <?php echo __tc('Mot de passe', get_current_language()); ?>
                        </label>
                        <div style="position: relative;">
                            <input type="password" id="password" name="password" required 
                                   class="form-input has-icon"
                                   placeholder="<?php echo __tc('Entrez votre mot de passe', get_current_language()); ?>"
                                   autocomplete="current-password">
                            <button type="button" onclick="togglePassword()" class="input-icon">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember" value="1">
                            <span><?php echo __tc('Se souvenir de moi', get_current_language()); ?></span>
                        </label>
                        <a href="<?php echo wp_lostpassword_url(); ?>" class="forgot-password">
                            <i class="fas fa-question-circle"></i>
                            <?php echo __tc('Mot de passe oublié ?', get_current_language()); ?>
                        </a>
                    </div>

                    <button type="submit" name="login_submit" class="btn btn-primary" style="width: 100%;" id="loginBtn">
                        <span class="btn-text">
                            <i class="fas fa-sign-in-alt"></i>
                            <?php echo __tc('Se Connecter', get_current_language()); ?>
                        </span>
                    </button>
                </form>

                <!-- Types d'utilisateurs -->
                <div class="user-types-section">
                    <h4 class="user-types-title">
                        <i class="fas fa-users"></i>
                        <?php echo __tc('Types de comptes', get_current_language()); ?>
                    </h4>
                    <div class="user-types-grid">
                        <div class="user-type-card">
                            <div class="user-type-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="user-type-title">
                                <?php echo __tc('Étudiants', get_current_language()); ?>
                            </div>
                            <div class="user-type-description">
                                <?php echo __tc('Accès aux cours et ressources pédagogiques', get_current_language()); ?>
                            </div>
                        </div>
                        <div class="user-type-card">
                            <div class="user-type-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="user-type-title">
                                <?php echo __tc('Formateurs', get_current_language()); ?>
                            </div>
                            <div class="user-type-description">
                                <?php echo __tc('Gestion des cours et suivi des étudiants', get_current_language()); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liens d'inscription -->
                <div class="signup-section">
                    <p class="signup-text">
                        <i class="fas fa-user-plus"></i>
                        <?php echo __tc('Pas encore de compte ?', get_current_language()); ?>
                    </p>
                    <div class="signup-buttons">
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('inscription'))); ?>" class="btn btn-secondary">
                            <i class="fas fa-graduation-cap"></i>
                            <?php echo __tc('S\'inscrire comme Étudiant', get_current_language()); ?>
                        </a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-secondary">
                            <i class="fas fa-user-tie"></i>
                            <?php echo __tc('Devenir Formateur', get_current_language()); ?>
                        </a>
                    </div>
                </div>

                <!-- Contact -->
                <div class="contact-section">
                    <h4 class="contact-title">
                        <i class="fas fa-life-ring"></i>
                        <?php echo __tc('Besoin d\'aide ?', get_current_language()); ?>
                    </h4>
                    <div class="contact-links">
                        <a href="tel:+33123456789" class="contact-link">
                            <i class="fas fa-phone"></i>
                            +33 1 23 45 67 89
                        </a>
                        <a href="mailto:support@centreformation.fr" class="contact-link">
                            <i class="fas fa-envelope"></i>
                            support@centreformation.fr
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function togglePassword() {
    const passwordField = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        passwordIcon.className = 'fas fa-eye-slash';
    } else {
        passwordField.type = 'password';
        passwordIcon.className = 'fas fa-eye';
    }
}

// Gestion du formulaire et animations
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    
    // Animation des cartes de types d'utilisateurs
    const userTypeCards = document.querySelectorAll('.user-type-card');
    userTypeCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 1000 + (index * 200));
    });
    
    // Gestion de la soumission du formulaire
    if (form) {
        form.addEventListener('submit', function(e) {
            loginBtn.classList.add('loading');
            
            // Réactiver le bouton après 5 secondes si pas de redirection
            setTimeout(() => {
                loginBtn.classList.remove('loading');
            }, 5000);
        });
    }
    
    // Effet de focus amélioré sur les champs
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
        
        // Validation en temps réel
        input.addEventListener('input', function() {
            if (this.value.length > 0) {
                this.style.borderColor = 'var(--login-success)';
            } else {
                this.style.borderColor = 'var(--login-border)';
            }
        });
    });
    
    // Animation des boutons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            if (!this.classList.contains('loading')) {
                this.style.transform = 'translateY(-2px) scale(1.02)';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            if (!this.classList.contains('loading')) {
                this.style.transform = 'translateY(0) scale(1)';
            }
        });
    });
    
    // Animation des features avec intersection observer
    const features = document.querySelectorAll('.login-feature');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateX(0)';
            }
        });
    }, { threshold: 0.1 });
    
    features.forEach(feature => {
        feature.style.opacity = '0';
        feature.style.transform = 'translateX(-30px)';
        feature.style.transition = 'all 0.6s ease';
        observer.observe(feature);
    });
    
    // Effet de parallaxe léger sur le scroll
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('.login-info-section');
        if (parallax) {
            parallax.style.transform = `translateY(${scrolled * 0.1}px)`;
        }
    });
    
    // Gestion du mode sombre automatique
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.body.classList.add('dark-mode');
    }
    
    // Écouter les changements de préférence de couleur
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
        if (e.matches) {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    });
});

// Fonction pour créer des particules flottantes
function createFloatingParticles() {
    const container = document.querySelector('.login-main-container');
    if (!container) return;
    
    for (let i = 0; i < 6; i++) {
        const particle = document.createElement('div');
        particle.style.cssText = `
            position: absolute;
            width: ${Math.random() * 6 + 2}px;
            height: ${Math.random() * 6 + 2}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: float ${Math.random() * 6 + 4}s ease-in-out infinite;
            top: ${Math.random() * 100}%;
            left: ${Math.random() * 100}%;
            z-index: 1;
            pointer-events: none;
        `;
        container.appendChild(particle);
    }
}

// Ajouter les keyframes pour l'animation des particules
const style = document.createElement('style');
style.textContent = `
    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) rotate(0deg); 
            opacity: 0.3;
        }
        50% { 
            transform: translateY(-30px) rotate(180deg); 
            opacity: 0.8;
        }
    }
`;
document.head.appendChild(style);

// Initialiser les particules
createFloatingParticles();
</script>

<?php get_footer(); ?>