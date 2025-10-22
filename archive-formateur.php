<?php
/**
 * Template pour l'archive des formateurs - Version Responsive avec styles encapsulés
 */
get_header();

// Récupération des options du customizer
$header_bg = get_theme_mod('formateur_header_bg', '#f8f9fa');
$header_gradient = get_theme_mod('formateur_header_gradient', '#e8f5e8');
$header_text_color = get_theme_mod('formateur_header_text_color', '#2c3e50');
$header_subtitle_color = get_theme_mod('formateur_header_subtitle_color', '#6c757d');
$card_bg = get_theme_mod('formateur_card_bg', '#ffffff');
$card_border_radius = get_theme_mod('formateur_card_border_radius', 12);
$card_shadow = get_theme_mod('formateur_card_shadow', '0 4px 15px rgba(0,0,0,0.1)');
$primary_color = get_theme_mod('formateur_primary_color', '#007bff');
$secondary_color = get_theme_mod('formateur_secondary_color', '#6c757d');
$success_color = get_theme_mod('formateur_success_color', '#28a745');
$warning_color = get_theme_mod('formateur_warning_color', '#ffc107');
$danger_color = get_theme_mod('formateur_danger_color', '#dc3545');
$show_stats = get_theme_mod('formateur_show_stats', true);
$show_testimonials = get_theme_mod('formateur_show_testimonials', true);
$show_recruitment = get_theme_mod('formateur_show_recruitment', true);
$grid_columns = get_theme_mod('formateur_grid_columns', 3);
$show_experience = get_theme_mod('formateur_show_experience', true);
$show_languages = get_theme_mod('formateur_show_languages', true);
$show_formations = get_theme_mod('formateur_show_formations', true);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* Variables CSS encapsulées pour la page formateurs */
.formateurs-page-wrapper {
    --formateur-primary: <?php echo $primary_color; ?>;
    --formateur-secondary: <?php echo $secondary_color; ?>;
    --formateur-success: <?php echo $success_color; ?>;
    --formateur-warning: <?php echo $warning_color; ?>;
    --formateur-danger: <?php echo $danger_color; ?>;
    --formateur-card-bg: <?php echo $card_bg; ?>;
    --formateur-card-radius: <?php echo $card_border_radius; ?>px;
    --formateur-card-shadow: <?php echo $card_shadow; ?>;
    
    /* Breakpoints standards */
    --bp-mobile: 480px;
    --bp-tablet: 768px;
    --bp-desktop: 1024px;
    --bp-wide: 1200px;
}

/* Reset spécifique à la page formateurs */
.formateurs-page-wrapper *,
.formateurs-page-wrapper *::before,
.formateurs-page-wrapper *::after {
    box-sizing: border-box;
}

.formateurs-page-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 0;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
}

/* Container responsive */
.formateurs-page-wrapper .formateur-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

@media (min-width: 576px) {
    .formateurs-page-wrapper .formateur-container {
        padding: 0 20px;
    }
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-container {
        padding: 0 30px;
    }
}

@media (min-width: 1200px) {
    .formateurs-page-wrapper .formateur-container {
        padding: 0 40px;
    }
}

/* Header responsive */
.formateurs-page-wrapper .formateur-header {
    text-align: center;
    margin-bottom: 30px;
    padding: 40px 20px;
    background: linear-gradient(135deg, <?php echo $header_bg; ?> 0%, <?php echo $header_gradient; ?> 100%);
    border-radius: var(--formateur-card-radius);
    position: relative;
    overflow: hidden;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-header {
        margin-bottom: 40px;
        padding: 60px 40px;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .formateur-header {
        margin-bottom: 50px;
        padding: 80px 60px;
    }
}

.formateurs-page-wrapper .formateur-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="formateur-grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23formateur-grid)"/></svg>');
    opacity: 0.5;
}

.formateurs-page-wrapper .formateur-header .archive-title {
    font-size: 2rem;
    font-weight: 700;
    color: <?php echo $header_text_color; ?>;
    margin-bottom: 15px;
    position: relative;
    z-index: 1;
    line-height: 1.2;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-header .archive-title {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .formateur-header .archive-title {
        font-size: 3.5rem;
        margin-bottom: 20px;
    }
}

.formateurs-page-wrapper .formateur-header .archive-description {
    font-size: 1rem;
    color: <?php echo $header_subtitle_color; ?>;
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    line-height: 1.6;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-header .archive-description {
        font-size: 1.1rem;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .formateur-header .archive-description {
        font-size: 1.2rem;
    }
}

/* Layout responsive */
.formateurs-page-wrapper .main-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .main-content {
        flex-direction: row;
        gap: 40px;
    }
}

.formateurs-page-wrapper .content-area {
    flex: 1;
    order: 2;
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .content-area {
        order: 1;
    }
}

.formateurs-page-wrapper .sidebar-area {
    width: 100%;
    order: 1;
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .sidebar-area {
        width: 320px;
        flex-shrink: 0;
        order: 2;
        position: sticky;
        top: 20px;
        align-self: flex-start;
    }
}

/* Sidebar mobile toggle */
.formateurs-page-wrapper .sidebar-toggle {
    display: block;
    width: 100%;
    background: var(--formateur-card-bg);
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: var(--formateur-card-radius);
    padding: 15px 20px;
    margin-bottom: 20px;
    font-weight: 600;
    color: var(--formateur-primary);
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
    font-size: 1rem;
}

.formateurs-page-wrapper .sidebar-toggle:hover {
    background: var(--formateur-primary);
    color: white;
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .sidebar-toggle {
        display: none;
    }
}

.formateurs-page-wrapper .sidebar-content {
    display: none;
}

.formateurs-page-wrapper .sidebar-content.active {
    display: block;
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .sidebar-content {
        display: block !important;
    }
}

/* Filtres responsive */
.formateurs-page-wrapper .formateur-filters {
    background: var(--formateur-card-bg);
    padding: 20px;
    border-radius: var(--formateur-card-radius);
    box-shadow: var(--formateur-card-shadow);
    margin-bottom: 30px;
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-filters {
        padding: 25px;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .formateur-filters {
        padding: 30px;
        margin-bottom: 40px;
    }
}

.formateurs-page-wrapper .formateur-filters form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-filters form {
        flex-direction: row;
        flex-wrap: wrap;
        align-items: end;
    }
}

.formateurs-page-wrapper .filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    width: 100%;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .filter-group {
        min-width: 200px;
        flex: 1;
    }
}

.formateurs-page-wrapper .filter-group label {
    font-weight: 600;
    color: var(--formateur-secondary);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.formateurs-page-wrapper .filter-group select {
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: white;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    font-family: inherit;
    cursor: pointer;
}

.formateurs-page-wrapper .filter-group select:focus {
    outline: none;
    border-color: var(--formateur-primary);
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
}

.formateurs-page-wrapper .filter-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
}

@media (min-width: 480px) {
    .formateurs-page-wrapper .filter-actions {
        flex-direction: row;
    }
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .filter-actions {
        flex-shrink: 0;
        width: auto;
    }
}

.formateurs-page-wrapper .formateur-btn {
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 1rem;
    white-space: nowrap;
    min-height: 48px;
    font-family: inherit;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formateur-btn {
        padding: 12px 24px;
        min-height: auto;
    }
}

.formateurs-page-wrapper .formateur-btn-primary {
    background: var(--formateur-primary);
    color: white;
}

.formateurs-page-wrapper .formateur-btn-primary:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
}

.formateurs-page-wrapper .formateur-btn-secondary {
    background: var(--formateur-secondary);
    color: white;
}

.formateurs-page-wrapper .formateur-btn-secondary:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
}

/* Grille responsive */
.formateurs-page-wrapper .team-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 40px;
}

@media (min-width: 576px) {
    .formateurs-page-wrapper .team-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .team-grid {
        grid-template-columns: repeat(<?php echo min($grid_columns, 2); ?>, 1fr);
        gap: 30px;
        margin-bottom: 50px;
    }
}

@media (min-width: 1200px) {
    .formateurs-page-wrapper .team-grid {
        grid-template-columns: repeat(<?php echo $grid_columns; ?>, 1fr);
    }
}

/* Cartes membres responsive */
.formateurs-page-wrapper .team-member {
    background: var(--formateur-card-bg);
    border-radius: var(--formateur-card-radius);
    padding: 20px;
    box-shadow: var(--formateur-card-shadow);
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .team-member {
        padding: 25px;
    }
}

.formateurs-page-wrapper .team-member::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--formateur-primary), var(--formateur-success));
}

.formateurs-page-wrapper .team-member:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.formateurs-page-wrapper .member-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    text-align: center;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-header {
        flex-direction: row;
        text-align: left;
        gap: 20px;
    }
}

.formateurs-page-wrapper .member-photo {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--formateur-primary);
    transition: all 0.3s ease;
    flex-shrink: 0;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-photo {
        width: 80px;
        height: 80px;
    }
}

.formateurs-page-wrapper .team-member:hover .member-photo {
    transform: scale(1.05);
    border-color: var(--formateur-success);
}

.formateurs-page-wrapper .member-basic-info {
    flex: 1;
}

.formateurs-page-wrapper .member-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--formateur-primary);
    margin: 0 0 8px 0;
    line-height: 1.2;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-name {
        font-size: 1.3rem;
    }
}

.formateurs-page-wrapper .member-role {
    font-size: 0.9rem;
    color: var(--formateur-secondary);
    margin: 0 0 6px 0;
    font-weight: 500;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-role {
        font-size: 1rem;
    }
}

.formateurs-page-wrapper .member-specialty {
    font-size: 0.8rem;
    color: var(--formateur-secondary);
    margin: 0;
    font-style: italic;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-specialty {
        font-size: 0.9rem;
    }
}

.formateurs-page-wrapper .member-details {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    margin-bottom: 20px;
}

@media (min-width: 480px) {
    .formateurs-page-wrapper .member-details {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
}

.formateurs-page-wrapper .detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: var(--formateur-secondary);
    padding: 8px 12px;
    background: rgba(0, 123, 255, 0.05);
    border-radius: 8px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .detail-item {
        font-size: 0.9rem;
    }
}

.formateurs-page-wrapper .detail-item i {
    width: 16px;
    color: var(--formateur-primary);
    flex-shrink: 0;
}

.formateurs-page-wrapper .availability-badge {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-align: center;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .availability-badge {
        font-size: 0.9rem;
    }
}

.formateurs-page-wrapper .availability-disponible {
    background: rgba(40, 167, 69, 0.1);
    color: var(--formateur-success);
    border: 2px solid rgba(40, 167, 69, 0.2);
}

.formateurs-page-wrapper .availability-occupe {
    background: rgba(255, 193, 7, 0.1);
    color: var(--formateur-warning);
    border: 2px solid rgba(255, 193, 7, 0.2);
}

.formateurs-page-wrapper .availability-conge {
    background: rgba(220, 53, 69, 0.1);
    color: var(--formateur-danger);
    border: 2px solid rgba(220, 53, 69, 0.2);
}

.formateurs-page-wrapper .member-bio {
    font-size: 0.85rem;
    color: var(--formateur-secondary);
    line-height: 1.5;
    margin-bottom: 20px;
    flex-grow: 1;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-bio {
        font-size: 0.9rem;
    }
}

.formateurs-page-wrapper .member-formations {
    margin-bottom: 20px;
}

.formateurs-page-wrapper .formations-title {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--formateur-primary);
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formations-title {
        font-size: 0.8rem;
    }
}

.formateurs-page-wrapper .formation-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.formateurs-page-wrapper .formation-tag {
    background: rgba(0, 123, 255, 0.1);
    color: var(--formateur-primary);
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.65rem;
    font-weight: 500;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .formation-tag {
        font-size: 0.7rem;
    }
}

.formateurs-page-wrapper .member-footer {
    margin-top: auto;
}

.formateurs-page-wrapper .member-contact {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-bottom: 20px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .member-contact {
        gap: 15px;
    }
}

.formateurs-page-wrapper .contact-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--formateur-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1rem;
    min-height: 44px;
    min-width: 44px;
}

.formateurs-page-wrapper .contact-link:hover {
    transform: translateY(-2px);
    filter: brightness(1.1);
    color: white;
}

.formateurs-page-wrapper .contact-link.email {
    background: #ea4335;
}

.formateurs-page-wrapper .contact-link.linkedin {
    background: #0077b5;
}

.formateurs-page-wrapper .contact-link.website {
    background: #6c757d;
}

.formateurs-page-wrapper .member-actions {
    margin-top: 15px;
}

.formateurs-page-wrapper .member-actions .formateur-btn {
    width: 100%;
    text-align: center;
}

/* Sidebar responsive */
.formateurs-page-wrapper .sidebar-widget {
    background: var(--formateur-card-bg);
    padding: 20px;
    border-radius: var(--formateur-card-radius);
    box-shadow: var(--formateur-card-shadow);
    margin-bottom: 20px;
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .sidebar-widget {
        padding: 25px;
        margin-bottom: 25px;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .sidebar-widget {
        padding: 30px;
        margin-bottom: 30px;
    }
}

.formateurs-page-wrapper .sidebar-widget h3 {
    margin-top: 0;
    color: var(--formateur-primary);
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .sidebar-widget h3 {
        font-size: 1.2rem;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .sidebar-widget h3 {
        font-size: 1.3rem;
    }
}

.formateurs-page-wrapper .stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .stats-grid {
        gap: 15px;
    }
}

.formateurs-page-wrapper .stat-item {
    text-align: center;
    padding: 15px;
    background: rgba(0, 123, 255, 0.05);
    border-radius: 12px;
    transition: all 0.3s ease;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .stat-item {
        padding: 20px;
    }
}

.formateurs-page-wrapper .stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.formateurs-page-wrapper .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--formateur-primary);
    margin-bottom: 5px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .stat-number {
        font-size: 1.8rem;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .stat-number {
        font-size: 2rem;
    }
}

.formateurs-page-wrapper .stat-label {
    font-size: 0.7rem;
    color: var(--formateur-secondary);
    font-weight: 500;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .stat-label {
        font-size: 0.75rem;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .stat-label {
        font-size: 0.8rem;
    }
}

.formateurs-page-wrapper .specialty-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .specialty-item {
        padding: 12px 0;
    }
}

.formateurs-page-wrapper .specialty-item:last-child {
    border-bottom: none;
}

.formateurs-page-wrapper .specialty-link {
    color: var(--formateur-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .specialty-link {
        font-size: 1rem;
    }
}

.formateurs-page-wrapper .specialty-link:hover {
    color: var(--formateur-primary);
}

.formateurs-page-wrapper .specialty-count {
    background: var(--formateur-primary);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .specialty-count {
        font-size: 0.8rem;
    }
}

.formateurs-page-wrapper .recruitment-widget {
    background: linear-gradient(135deg, var(--formateur-success), #20c997);
    color: white;
}

.formateurs-page-wrapper .recruitment-widget h3 {
    color: white;
}

.formateurs-page-wrapper .recruitment-widget p {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 20px;
}

.formateurs-page-wrapper .recruitment-btn {
    background: white;
    color: var(--formateur-success);
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
    min-height: 48px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .recruitment-btn {
        width: auto;
        display: inline-flex;
        min-height: auto;
        padding: 12px 24px;
    }
}

.formateurs-page-wrapper .recruitment-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    color: var(--formateur-success);
}

.formateurs-page-wrapper .testimonial-item {
    border-left: 4px solid var(--formateur-primary);
    padding-left: 15px;
    margin-bottom: 20px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .testimonial-item {
        padding-left: 20px;
    }
}

.formateurs-page-wrapper .testimonial-item:last-child {
    margin-bottom: 0;
}

.formateurs-page-wrapper .testimonial-quote {
    font-style: italic;
    color: var(--formateur-secondary);
    margin-bottom: 10px;
    line-height: 1.5;
    font-size: 0.85rem;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .testimonial-quote {
        font-size: 0.9rem;
    }
}

.formateurs-page-wrapper .testimonial-author {
    font-size: 0.8rem;
    color: var(--formateur-secondary);
    font-weight: 500;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .testimonial-author {
        font-size: 0.9rem;
    }
}

.formateurs-page-wrapper .no-instructors {
    background: var(--formateur-card-bg);
    padding: 40px 20px;
    text-align: center;
    border-radius: var(--formateur-card-radius);
    box-shadow: var(--formateur-card-shadow);
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .no-instructors {
        padding: 60px 40px;
    }
}

@media (min-width: 1024px) {
    .formateurs-page-wrapper .no-instructors {
        padding: 80px 40px;
    }
}

.formateurs-page-wrapper .no-instructors h3 {
    color: var(--formateur-primary);
    font-size: 1.3rem;
    margin-bottom: 15px;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .no-instructors h3 {
        font-size: 1.5rem;
    }
}

.formateurs-page-wrapper .no-instructors p {
    color: var(--formateur-secondary);
    margin-bottom: 30px;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .no-instructors p {
        font-size: 1rem;
    }
}

/* Pagination responsive */
.formateurs-page-wrapper .pagination-wrapper {
    margin-top: 40px;
    text-align: center;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .pagination-wrapper {
        margin-top: 50px;
    }
}

.formateurs-page-wrapper .pagination {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    justify-content: center;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .pagination {
        gap: 10px;
    }
}

.formateurs-page-wrapper .pagination a,
.formateurs-page-wrapper .pagination span {
    padding: 10px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    min-height: 44px;
    min-width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .formateurs-page-wrapper .pagination a,
    .formateurs-page-wrapper .pagination span {
        padding: 12px 16px;
        min-height: auto;
        min-width: auto;
        font-size: 1rem;
    }
}

.formateurs-page-wrapper .pagination a {
    background: var(--formateur-card-bg);
    color: var(--formateur-primary);
    border: 1px solid rgba(0,0,0,0.1);
}

.formateurs-page-wrapper .pagination a:hover {
    background: var(--formateur-primary);
    color: white;
    transform: translateY(-2px);
}

.formateurs-page-wrapper .pagination .current {
    background: var(--formateur-primary);
    color: white;
}

/* Accessibilité */
@media (prefers-reduced-motion: reduce) {
    .formateurs-page-wrapper *,
    .formateurs-page-wrapper *::before,
    .formateurs-page-wrapper *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Focus visible pour l'accessibilité */
.formateurs-page-wrapper .formateur-btn:focus-visible,
.formateurs-page-wrapper .contact-link:focus-visible,
.formateurs-page-wrapper select:focus-visible {
    outline: 2px solid var(--formateur-primary);
    outline-offset: 2px;
}

/* Print styles */
@media print {
    .formateurs-page-wrapper .formateur-filters,
    .formateurs-page-wrapper .sidebar-area,
    .formateurs-page-wrapper .pagination-wrapper {
        display: none;
    }
    
    .formateurs-page-wrapper .team-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .formateurs-page-wrapper .team-member {
        break-inside: avoid;
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<main class="site-main formateurs-page-wrapper">
    <div class="formateur-container">
        <!-- En-tête de l'archive -->
        <header class="formateur-header">
            <h1 class="archive-title">
                <i class="fas fa-users"></i>
                <?php echo __tc('Notre Équipe Pédagogique', get_current_language()); ?>
            </h1>
            <p class="archive-description">
                <?php echo __tc('Rencontrez nos formateurs experts, passionnés par la transmission de leurs connaissances et dédiés à votre réussite professionnelle.', get_current_language()); ?>
            </p>
        </header>

        <div class="main-content">
            <!-- Zone de contenu principal -->
            <div class="content-area">
                <!-- Filtres -->
                <div class="formateur-filters">
                    <form method="get">
                        <div class="filter-group">
                            <label for="specialty-filter">
                                <i class="fas fa-graduation-cap"></i>
                                <?php echo __tc('Spécialité:', get_current_language()); ?>
                            </label>
                            <select name="formateur_specialty" id="specialty-filter">
                                <option value=""><?php echo __tc('Toutes les spécialités', get_current_language()); ?></option>
                                <?php
                                $specialties = get_terms(array(
                                    'taxonomy' => 'formateur_specialty',
                                    'hide_empty' => false,
                                ));
                                if (!empty($specialties)) {
                                    foreach ($specialties as $specialty) {
                                        $selected = isset($_GET['formateur_specialty']) && $_GET['formateur_specialty'] === $specialty->slug ? 'selected' : '';
                                        echo '<option value="' . esc_attr($specialty->slug) . '" ' . $selected . '>' . esc_html($specialty->name) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="availability-filter">
                                <i class="fas fa-calendar-check"></i>
                                <?php echo __tc('Disponibilité:', get_current_language()); ?>
                            </label>
                            <select name="availability" id="availability-filter">
                                <option value=""><?php echo __tc('Tous', get_current_language()); ?></option>
                                <option value="disponible" <?php selected(isset($_GET['availability']) ? $_GET['availability'] : '', 'disponible'); ?>><?php echo __tc('Disponible', get_current_language()); ?></option>
                                <option value="occupe" <?php selected(isset($_GET['availability']) ? $_GET['availability'] : '', 'occupe'); ?>><?php echo __tc('Occupé', get_current_language()); ?></option>
                                <option value="conge" <?php selected(isset($_GET['availability']) ? $_GET['availability'] : '', 'conge'); ?>><?php echo __tc('En congé', get_current_language()); ?></option>
                            </select>
                        </div>
                        
                        <div class="filter-actions">
                            <button type="submit" class="formateur-btn formateur-btn-primary">
                                <i class="fas fa-filter"></i>
                                <?php echo __tc('Filtrer', get_current_language()); ?>
                            </button>
                            <a href="<?php echo get_post_type_archive_link('formateur'); ?>" class="formateur-btn formateur-btn-secondary">
                                <i class="fas fa-refresh"></i>
                                <?php echo __tc('Réinitialiser', get_current_language()); ?>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Grille des formateurs -->
                <?php if (have_posts()) : ?>
                    <div class="team-grid">
                        <?php while (have_posts()) : the_post(); ?>
                            <article class="team-member">
                                <div class="member-header">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'team-thumbnail'); ?>" 
                                             alt="<?php echo esc_attr(get_the_title()); ?>" class="member-photo">
                                    <?php else : ?>
                                        <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=200" 
                                             alt="<?php echo esc_attr(get_the_title()); ?>" class="member-photo">
                                    <?php endif; ?>
                                    
                                    <div class="member-basic-info">
                                        <h3 class="member-name"><?php the_title(); ?></h3>
                                        <p class="member-role">
                                            <?php echo esc_html(get_post_meta(get_the_ID(), 'role', true) ?: __tc('Formateur', get_current_language())); ?>
                                        </p>
                                        <p class="member-specialty">
                                            <?php echo esc_html(get_post_meta(get_the_ID(), 'specialty', true) ?: __tc('Expert en formation', get_current_language())); ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="member-details">
                                    <!-- Expérience -->
                                    <?php if ($show_experience && $experience = get_post_meta(get_the_ID(), 'experience', true)) : ?>
                                        <div class="detail-item">
                                            <i class="fas fa-medal"></i>
                                            <span><?php echo esc_html($experience); ?> <?php echo __tc('ans d\'expérience', get_current_language()); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Langues -->
                                    <?php if ($show_languages && $languages = get_post_meta(get_the_ID(), 'languages', true)) : ?>
                                        <div class="detail-item">
                                            <i class="fas fa-language"></i>
                                            <span><?php echo esc_html($languages); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Disponibilité -->
                                    <?php 
                                    $availability = get_post_meta(get_the_ID(), 'availability', true);
                                    $availability_labels = array(
                                        'disponible' => __tc('Disponible', get_current_language()),
                                        'occupe' => __tc('Occupé', get_current_language()),
                                        'conge' => __tc('En congé', get_current_language())
                                    );
                                    ?>
                                    <div class="availability-badge availability-<?php echo esc_attr($availability); ?>">
                                        <i class="fas fa-circle"></i>
                                        <span><?php echo esc_html($availability_labels[$availability] ?? __tc('Non défini', get_current_language())); ?></span>
                                    </div>
                                </div>
                                
                                <!-- Bio courte -->
                                <?php if ($bio = get_post_meta(get_the_ID(), 'bio', true)) : ?>
                                    <p class="member-bio">
                                        <?php echo esc_html(wp_trim_words($bio, 20)); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <!-- Formations enseignées -->
                                <?php if ($show_formations) :
                                    $instructor_formations = get_posts(array(
                                        'post_type' => 'formation',
                                        'posts_per_page' => -1,
                                        'meta_key' => 'instructor',
                                        'meta_value' => get_the_ID(),
                                        'meta_compare' => '='
                                    ));
                                    
                                    if (!empty($instructor_formations)) : ?>
                                        <div class="member-formations">
                                            <div class="formations-title">
                                                <i class="fas fa-book"></i>
                                                <?php echo __tc('Formations:', get_current_language()); ?>
                                            </div>
                                            <div class="formation-tags">
                                                <?php foreach (array_slice($instructor_formations, 0, 3) as $formation) : ?>
                                                    <span class="formation-tag"><?php echo esc_html($formation->post_title); ?></span>
                                                <?php endforeach; ?>
                                                <?php if (count($instructor_formations) > 3) : ?>
                                                    <span class="formation-tag">+<?php echo count($instructor_formations) - 3; ?> <?php echo __tc('autres', get_current_language()); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <div class="member-footer">
                                    <!-- Contact -->
                                    <div class="member-contact">
                                        <?php if ($email = get_post_meta(get_the_ID(), 'email', true)) : ?>
                                            <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-link email" title="<?php echo esc_attr(__tc('Email', get_current_language())); ?>">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($linkedin = get_post_meta(get_the_ID(), 'linkedin', true)) : ?>
                                            <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer" class="contact-link linkedin" title="LinkedIn">
                                                <i class="fab fa-linkedin"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($website = get_post_meta(get_the_ID(), 'website', true)) : ?>
                                            <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener noreferrer" class="contact-link website" title="<?php echo esc_attr(__tc('Site web', get_current_language())); ?>">
                                                <i class="fas fa-globe"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Bouton voir profil -->
                                    <div class="member-actions">
                                        <a href="<?php the_permalink(); ?>" class="formateur-btn formateur-btn-primary">
                                            <i class="fas fa-user"></i>
                                            <?php echo __tc('Voir le profil', get_current_language()); ?>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        <?php
                        the_posts_pagination(array(
                            'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __tc('Précédent', get_current_language()),
                            'next_text' => __tc('Suivant', get_current_language()) . ' <i class="fas fa-chevron-right"></i>',
                            'before_page_number' => '<span class="screen-reader-text">' . __tc('Page', get_current_language()) . ' </span>',
                        ));
                        ?>
                    </div>

                <?php else : ?>
                    <div class="no-instructors">
                        <i class="fas fa-user-slash" style="font-size: 3rem; color: var(--formateur-secondary); margin-bottom: 20px;"></i>
                        <h3><?php echo __tc('Aucun formateur trouvé', get_current_language()); ?></h3>
                        <p><?php echo __tc('Aucun formateur ne correspond à vos critères de recherche. Essayez de modifier vos filtres.', get_current_language()); ?></p>
                        <a href="<?php echo get_post_type_archive_link('formateur'); ?>" class="formateur-btn formateur-btn-primary">
                            <i class="fas fa-users"></i>
                            <?php echo __tc('Voir tous les formateurs', get_current_language()); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="sidebar-area">
                <!-- Toggle mobile pour la sidebar -->
                <button class="sidebar-toggle" onclick="toggleFormateursPageSidebar()">
                    <i class="fas fa-bars"></i>
                    <?php echo __tc('Informations et filtres', get_current_language()); ?>
                </button>

                <div class="sidebar-content" id="formateurs-sidebar-content">
                    <!-- Statistiques équipe -->
                    <?php if ($show_stats) : ?>
                        <div class="sidebar-widget">
                            <h3>
                                <i class="fas fa-chart-bar"></i>
                                <?php echo __tc('Notre Équipe', get_current_language()); ?>
                            </h3>
                            
                            <?php
                            $total_instructors = wp_count_posts('formateur')->publish;
                            $available_instructors = count(get_posts(array(
                                'post_type' => 'formateur',
                                'posts_per_page' => -1,
                                'meta_key' => 'availability',
                                'meta_value' => 'disponible'
                            )));
                            $avg_experience = 0;
                            $instructors_with_exp = get_posts(array(
                                'post_type' => 'formateur',
                                'posts_per_page' => -1,
                                'meta_key' => 'experience'
                            ));
                            if (!empty($instructors_with_exp)) {
                                $total_exp = 0;
                                foreach ($instructors_with_exp as $instructor) {
                                    $exp = get_post_meta($instructor->ID, 'experience', true);
                                    if (is_numeric($exp)) {
                                        $total_exp += intval($exp);
                                    }
                                }
                                $avg_experience = round($total_exp / count($instructors_with_exp), 1);
                            }
                            ?>
                            
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $total_instructors; ?></div>
                                    <div class="stat-label"><?php echo __tc('Formateurs', get_current_language()); ?></div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $available_instructors; ?></div>
                                    <div class="stat-label"><?php echo __tc('Disponibles', get_current_language()); ?></div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $avg_experience; ?></div>
                                    <div class="stat-label"><?php echo __tc('Ans d\'exp. moy.', get_current_language()); ?></div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">100%</div>
                                    <div class="stat-label"><?php echo __tc('Certifiés', get_current_language()); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Spécialités -->
                    <div class="sidebar-widget">
                        <h3>
                            <i class="fas fa-tags"></i>
                            <?php echo __tc('Spécialités', get_current_language()); ?>
                        </h3>
                        
                        <?php
                        $specialties = get_terms(array(
                            'taxonomy' => 'formateur_specialty',
                            'hide_empty' => true,
                        ));
                        
                        if (!empty($specialties)) :
                            foreach ($specialties as $specialty) : ?>
                                <div class="specialty-item">
                                    <a href="<?php echo get_term_link($specialty); ?>" class="specialty-link">
                                        <?php echo esc_html($specialty->name); ?>
                                    </a>
                                    <span class="specialty-count"><?php echo $specialty->count; ?></span>
                                </div>
                            <?php endforeach;
                        endif;
                        ?>
                    </div>

                    <!-- Rejoindre l'équipe -->
                    <?php if ($show_recruitment) : ?>
                        <div class="sidebar-widget recruitment-widget">
                            <h3>
                                <i class="fas fa-handshake"></i>
                                <?php echo __tc('Rejoignez-nous !', get_current_language()); ?>
                            </h3>
                            <p><?php echo __tc('Vous êtes un expert dans votre domaine ? Rejoignez notre équipe pédagogique et participez à la formation de la prochaine génération.', get_current_language()); ?></p>
                            
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="recruitment-btn">
                                <i class="fas fa-paper-plane"></i>
                                <?php echo __tc('Candidater', get_current_language()); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Témoignages -->
                    <?php if ($show_testimonials) : ?>
                        <div class="sidebar-widget">
                            <h3>
                                <i class="fas fa-comments"></i>
                                <?php echo __tc('Témoignages', get_current_language()); ?>
                            </h3>
                            
                            <div class="testimonial-item">
                                <p class="testimonial-quote">
                                    "<?php echo __tc('Une équipe exceptionnelle, toujours à l\'écoute et très professionnelle. L\'accompagnement personnalisé fait toute la différence.', get_current_language()); ?>"
                                </p>
                                <small class="testimonial-author">— <?php echo __tc('Marie D., ancienne étudiante', get_current_language()); ?></small>
                            </div>
                            
                            <div class="testimonial-item">
                                <p class="testimonial-quote">
                                    "<?php echo __tc('Des formateurs passionnés qui savent transmettre leur expertise avec pédagogie et bienveillance.', get_current_language()); ?>"
                                </p>
                                <small class="testimonial-author">— <?php echo __tc('Pierre L., diplômé 2023', get_current_language()); ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</main>

<script>
function toggleFormateursPageSidebar() {
    const sidebarContent = document.getElementById('formateurs-sidebar-content');
    const isActive = sidebarContent.classList.contains('active');
    
    if (isActive) {
        sidebarContent.classList.remove('active');
    } else {
        sidebarContent.classList.add('active');
    }
}

// Fermer la sidebar en cliquant en dehors sur mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('formateurs-sidebar-content');
    const toggle = document.querySelector('.formateurs-page-wrapper .sidebar-toggle');
    
    if (window.innerWidth < 1024 && 
        sidebar &&
        toggle &&
        !sidebar.contains(event.target) && 
        !toggle.contains(event.target) && 
        sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
    }
});

// Gérer le redimensionnement de la fenêtre
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('formateurs-sidebar-content');
    if (sidebar && window.innerWidth >= 1024) {
        sidebar.classList.remove('active');
    }
});
</script>

<?php get_footer(); ?>