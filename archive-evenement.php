<?php
/**
 * Template pour l'archive des événements - Version Responsive
 */
get_header();

// Récupération des options du customizer
$header_bg = get_theme_mod('evenement_header_bg', '#f8f9fa');
$header_gradient = get_theme_mod('evenement_header_gradient', '#fff3e0');
$header_text_color = get_theme_mod('evenement_header_text_color', '#2c3e50');
$header_subtitle_color = get_theme_mod('evenement_header_subtitle_color', '#6c757d');
$card_bg = get_theme_mod('evenement_card_bg', '#ffffff');
$card_border_radius = get_theme_mod('evenement_card_border_radius', 12);
$card_shadow = get_theme_mod('evenement_card_shadow', '0 4px 15px rgba(0,0,0,0.1)');
$primary_color = get_theme_mod('evenement_primary_color', '#007bff');
$secondary_color = get_theme_mod('evenement_secondary_color', '#6c757d');
$success_color = get_theme_mod('evenement_success_color', '#28a745');
$warning_color = get_theme_mod('evenement_warning_color', '#ffc107');
$danger_color = get_theme_mod('evenement_danger_color', '#dc3545');
$show_calendar = get_theme_mod('evenement_show_calendar', true);
$show_newsletter = get_theme_mod('evenement_show_newsletter', true);
$show_upcoming = get_theme_mod('evenement_show_upcoming', true);
$grid_columns = get_theme_mod('evenement_grid_columns', 2);
$show_speaker = get_theme_mod('evenement_show_speaker', true);
$show_price = get_theme_mod('evenement_show_price', true);
$show_capacity = get_theme_mod('evenement_show_capacity', true);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
.evenements-page-wrapper {
    --evenement-primary: <?php echo $primary_color; ?>;
    --evenement-secondary: <?php echo $secondary_color; ?>;
    --evenement-success: <?php echo $success_color; ?>;
    --evenement-warning: <?php echo $warning_color; ?>;
    --evenement-danger: <?php echo $danger_color; ?>;
    --evenement-card-bg: <?php echo $card_bg; ?>;
    --evenement-card-radius: <?php echo $card_border_radius; ?>px;
    --evenement-card-shadow: <?php echo $card_shadow; ?>;
    
    /* Breakpoints standards WordPress */
    --bp-mobile: 480px;
    --bp-tablet: 768px;
    --bp-desktop: 1024px;
    --bp-wide: 1200px;
}

/* Reset et base encapsulé */
.evenements-page-wrapper * {
    box-sizing: border-box;
}

.evenements-page-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 0;
}

/* Container responsive */
.evenements-page-wrapper .evenement-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

@media (min-width: 576px) {
    .evenements-page-wrapper .evenement-container {
        padding: 0 20px;
    }
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-container {
        padding: 0 30px;
    }
}

@media (min-width: 1200px) {
    .evenements-page-wrapper .evenement-container {
        padding: 0 40px;
    }
}

/* Header responsive */
.evenements-page-wrapper .evenement-header {
    text-align: center;
    margin-bottom: 30px;
    padding: 40px 20px;
    background: linear-gradient(135deg, <?php echo $header_bg; ?> 0%, <?php echo $header_gradient; ?> 100%);
    border-radius: <?php echo $card_border_radius; ?>px;
    position: relative;
    overflow: hidden;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-header {
        margin-bottom: 40px;
        padding: 60px 40px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-header {
        margin-bottom: 50px;
        padding: 80px 60px;
    }
}

.evenements-page-wrapper .evenement-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="20" cy="80" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.5;
}

.evenements-page-wrapper .evenement-header .archive-title {
    font-size: 2rem;
    font-weight: 700;
    color: <?php echo $header_text_color; ?>;
    margin-bottom: 15px;
    position: relative;
    z-index: 1;
    line-height: 1.2;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-header .archive-title {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-header .archive-title {
        font-size: 3.5rem;
        margin-bottom: 20px;
    }
}

.evenements-page-wrapper .evenement-header .archive-description {
    font-size: 1rem;
    color: <?php echo $header_subtitle_color; ?>;
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    line-height: 1.6;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-header .archive-description {
        font-size: 1.1rem;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-header .archive-description {
        font-size: 1.2rem;
    }
}

/* Layout responsive */
.evenements-page-wrapper .evenement-main-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-main-content {
        flex-direction: row;
        gap: 40px;
    }
}

.evenements-page-wrapper .evenement-content-area {
    flex: 1;
    order: 2;
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-content-area {
        order: 1;
    }
}

.evenements-page-wrapper .evenement-sidebar-area {
    width: 100%;
    order: 1;
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-sidebar-area {
        width: 320px;
        flex-shrink: 0;
        order: 2;
        position: sticky;
        top: 20px;
        align-self: flex-start;
    }
}

/* Sidebar mobile toggle */
.evenements-page-wrapper .evenement-sidebar-toggle {
    display: block;
    width: 100%;
    background: var(--evenement-card-bg);
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: var(--evenement-card-radius);
    padding: 15px 20px;
    margin-bottom: 20px;
    font-weight: 600;
    color: var(--evenement-primary);
    cursor: pointer;
    transition: all 0.3s ease;
}

.evenements-page-wrapper .evenement-sidebar-toggle:hover {
    background: var(--evenement-primary);
    color: white;
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-sidebar-toggle {
        display: none;
    }
}

.evenements-page-wrapper .evenement-sidebar-content {
    display: none;
}

.evenements-page-wrapper .evenement-sidebar-content.active {
    display: block;
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-sidebar-content {
        display: block !important;
    }
}

/* Filtres responsive */
.evenements-page-wrapper .evenement-filters {
    background: var(--evenement-card-bg);
    padding: 20px;
    border-radius: var(--evenement-card-radius);
    box-shadow: var(--evenement-card-shadow);
    margin-bottom: 30px;
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-filters {
        padding: 25px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-filters {
        padding: 30px;
        margin-bottom: 40px;
    }
}

.evenements-page-wrapper .evenement-filters form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-filters form {
        flex-direction: row;
        flex-wrap: wrap;
        align-items: end;
    }
}

.evenements-page-wrapper .evenement-filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    width: 100%;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-filter-group {
        min-width: 200px;
        flex: 1;
    }
}

.evenements-page-wrapper .evenement-filter-group label {
    font-weight: 600;
    color: var(--evenement-secondary);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.evenements-page-wrapper .evenement-filter-group select {
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: white;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="%23666" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>');
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 12px;
}

.evenements-page-wrapper .evenement-filter-group select:focus {
    outline: none;
    border-color: var(--evenement-primary);
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
}

.evenements-page-wrapper .evenement-filter-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
}

@media (min-width: 480px) {
    .evenements-page-wrapper .evenement-filter-actions {
        flex-direction: row;
    }
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-filter-actions {
        flex-shrink: 0;
        width: auto;
    }
}

.evenements-page-wrapper .evenement-btn {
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
    min-height: 48px; /* Touch-friendly */
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-btn {
        padding: 12px 24px;
        min-height: auto;
    }
}

.evenements-page-wrapper .evenement-btn-primary {
    background: var(--evenement-primary);
    color: white;
}

.evenements-page-wrapper .evenement-btn-primary:hover {
    background: var(--evenement-primary);
    filter: brightness(1.1);
    transform: translateY(-2px);
}

.evenements-page-wrapper .evenement-btn-secondary {
    background: var(--evenement-secondary);
    color: white;
}

.evenements-page-wrapper .evenement-btn-secondary:hover {
    background: var(--evenement-secondary);
    filter: brightness(1.1);
    transform: translateY(-2px);
}

.evenements-page-wrapper .evenement-btn-success {
    background: var(--evenement-success);
    color: white;
}

.evenements-page-wrapper .evenement-btn-success:hover {
    background: var(--evenement-success);
    filter: brightness(1.1);
    transform: translateY(-2px);
}

/* Grille responsive */
.evenements-page-wrapper .events-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 40px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .events-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
}

@media (min-width: 1200px) {
    .evenements-page-wrapper .events-grid {
        grid-template-columns: repeat(<?php echo min($grid_columns, 2); ?>, 1fr);
        gap: 30px;
        margin-bottom: 50px;
    }
}

/* Cartes événements responsive */
.evenements-page-wrapper .event-card {
    background: var(--evenement-card-bg);
    border-radius: var(--evenement-card-radius);
    overflow: hidden;
    box-shadow: var(--evenement-card-shadow);
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.evenements-page-wrapper .event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.evenements-page-wrapper .event-card.past-event {
    opacity: 0.7;
}

.evenements-page-wrapper .event-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .event-image {
        height: 200px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .event-image {
        height: 220px;
    }
}

.evenements-page-wrapper .event-content {
    padding: 20px;
    position: relative;
    flex: 1;
    display: flex;
    flex-direction: column;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .event-content {
        padding: 25px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .event-content {
        padding: 30px;
    }
}

.evenements-page-wrapper .status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .status-badge {
        font-size: 0.8rem;
    }
}

.evenements-page-wrapper .status-today {
    background: var(--evenement-danger);
    color: white;
}

.evenements-page-wrapper .status-past {
    background: var(--evenement-secondary);
    color: white;
}

.evenements-page-wrapper .status-upcoming {
    background: var(--evenement-success);
    color: white;
}

.evenements-page-wrapper .event-type-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .event-type-badge {
        font-size: 0.8rem;
    }
}

.evenements-page-wrapper .type-conference {
    background: rgba(30, 136, 229, 0.1);
    color: #1e88e5;
}

.evenements-page-wrapper .type-atelier {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
}

.evenements-page-wrapper .type-seminaire {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
}

.evenements-page-wrapper .type-webinaire {
    background: rgba(156, 39, 176, 0.1);
    color: #9c27b0;
}

.evenements-page-wrapper .event-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--evenement-primary);
    margin: 0 0 20px 0;
    line-height: 1.3;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .event-title {
        font-size: 1.3rem;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .event-title {
        font-size: 1.4rem;
    }
}

.evenements-page-wrapper .event-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.evenements-page-wrapper .event-title a:hover {
    color: var(--evenement-success);
}

.evenements-page-wrapper .event-meta {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .event-meta {
        gap: 12px;
    }
}

.evenements-page-wrapper .meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: var(--evenement-secondary);
}

@media (min-width: 768px) {
    .evenements-page-wrapper .meta-item {
        font-size: 0.9rem;
        gap: 10px;
    }
}

.evenements-page-wrapper .meta-item i {
    width: 16px;
    color: var(--evenement-primary);
    flex-shrink: 0;
}

.evenements-page-wrapper .meta-item strong {
    color: var(--evenement-primary);
}

.evenements-page-wrapper .event-excerpt {
    font-size: 0.9rem;
    color: var(--evenement-secondary);
    line-height: 1.6;
    margin-bottom: 20px;
    flex-grow: 1;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .event-excerpt {
        font-size: 0.95rem;
    }
}

.evenements-page-wrapper .event-speaker {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 20px 0;
    padding: 15px;
    background: rgba(0, 123, 255, 0.05);
    border-radius: 12px;
    border-left: 4px solid var(--evenement-primary);
}

@media (max-width: 480px) {
    .evenements-page-wrapper .event-speaker {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
}

.evenements-page-wrapper .speaker-photo {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--evenement-primary);
    flex-shrink: 0;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .speaker-photo {
        width: 50px;
        height: 50px;
    }
}

.evenements-page-wrapper .speaker-info {
    flex: 1;
}

.evenements-page-wrapper .speaker-name {
    font-weight: 600;
    color: var(--evenement-primary);
    margin: 0 0 4px 0;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .speaker-name {
        font-size: 1rem;
    }
}

.evenements-page-wrapper .speaker-specialty {
    font-size: 0.8rem;
    color: var(--evenement-secondary);
    margin: 0;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .speaker-specialty {
        font-size: 0.85rem;
    }
}

.evenements-page-wrapper .event-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: auto;
}

@media (min-width: 480px) {
    .evenements-page-wrapper .event-actions {
        flex-direction: row;
    }
}

.evenements-page-wrapper .event-actions .evenement-btn {
    flex: 1;
    text-align: center;
    justify-content: center;
}

/* Sidebar responsive */
.evenements-page-wrapper .evenement-sidebar-widget {
    background: var(--evenement-card-bg);
    padding: 20px;
    border-radius: var(--evenement-card-radius);
    box-shadow: var(--evenement-card-shadow);
    margin-bottom: 20px;
    border: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-sidebar-widget {
        padding: 25px;
        margin-bottom: 25px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-sidebar-widget {
        padding: 30px;
        margin-bottom: 30px;
    }
}

.evenements-page-wrapper .evenement-sidebar-widget h3 {
    margin-top: 0;
    color: var(--evenement-primary);
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-sidebar-widget h3 {
        font-size: 1.2rem;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .evenement-sidebar-widget h3 {
        font-size: 1.3rem;
    }
}

.evenements-page-wrapper .upcoming-event {
    padding: 12px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .evenements-page-wrapper .upcoming-event {
        padding: 15px 0;
    }
}

.evenements-page-wrapper .upcoming-event:last-child {
    border-bottom: none;
}

.evenements-page-wrapper .upcoming-event h4 {
    margin: 0 0 8px 0;
    font-size: 0.9rem;
    font-weight: 600;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .upcoming-event h4 {
        font-size: 1rem;
    }
}

.evenements-page-wrapper .upcoming-event a {
    color: var(--evenement-primary);
    text-decoration: none;
    transition: color 0.3s ease;
}

.evenements-page-wrapper .upcoming-event a:hover {
    color: var(--evenement-success);
}

.evenements-page-wrapper .upcoming-meta {
    font-size: 0.8rem;
    color: var(--evenement-secondary);
    margin-bottom: 8px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .upcoming-meta {
        font-size: 0.85rem;
    }
}

.evenements-page-wrapper .calendar-widget {
    text-align: center;
}

.evenements-page-wrapper .calendar-header {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--evenement-primary);
    margin-bottom: 20px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .calendar-header {
        font-size: 1.3rem;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .calendar-header {
        font-size: 1.5rem;
    }
}

.evenements-page-wrapper .calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
    font-size: 0.75rem;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .calendar-grid {
        gap: 4px;
        font-size: 0.8rem;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .calendar-grid {
        font-size: 0.85rem;
    }
}

.evenements-page-wrapper .calendar-day {
    padding: 6px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .calendar-day {
        padding: 8px;
    }
}

.evenements-page-wrapper .calendar-day.header {
    font-weight: 700;
    color: var(--evenement-secondary);
}

.evenements-page-wrapper .calendar-day.today {
    background: var(--evenement-primary);
    color: white;
    font-weight: 700;
}

.evenements-page-wrapper .calendar-day.has-event {
    background: var(--evenement-success);
    color: white;
    cursor: pointer;
}

.evenements-page-wrapper .type-stats {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

@media (min-width: 768px) {
    .evenements-page-wrapper .type-stats {
        padding: 12px 0;
    }
}

.evenements-page-wrapper .type-stats:last-child {
    border-bottom: none;
}

.evenements-page-wrapper .type-link {
    color: var(--evenement-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .type-link {
        font-size: 1rem;
    }
}

.evenements-page-wrapper .type-link:hover {
    color: var(--evenement-primary);
}

.evenements-page-wrapper .type-count {
    background: var(--evenement-primary);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .type-count {
        font-size: 0.8rem;
    }
}

.evenements-page-wrapper .newsletter-widget {
    background: linear-gradient(135deg, var(--evenement-warning), #ffd54f);
    color: white;
}

.evenements-page-wrapper .newsletter-widget h3 {
    color: white;
}

.evenements-page-wrapper .newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.evenements-page-wrapper .newsletter-form input {
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    min-height: 48px; /* Touch-friendly */
}

.evenements-page-wrapper .newsletter-form button {
    background: white;
    color: var(--evenement-warning);
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    min-height: 48px; /* Touch-friendly */
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.evenements-page-wrapper .newsletter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.evenements-page-wrapper .no-events {
    background: var(--evenement-card-bg);
    padding: 40px 20px;
    text-align: center;
    border-radius: var(--evenement-card-radius);
    box-shadow: var(--evenement-card-shadow);
}

@media (min-width: 768px) {
    .evenements-page-wrapper .no-events {
        padding: 60px 40px;
    }
}

@media (min-width: 1024px) {
    .evenements-page-wrapper .no-events {
        padding: 80px 40px;
    }
}

.evenements-page-wrapper .no-events h3 {
    color: var(--evenement-primary);
    font-size: 1.3rem;
    margin-bottom: 15px;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .no-events h3 {
        font-size: 1.5rem;
    }
}

.evenements-page-wrapper .no-events p {
    color: var(--evenement-secondary);
    margin-bottom: 30px;
    font-size: 0.9rem;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .no-events p {
        font-size: 1rem;
    }
}

/* Pagination responsive */
.evenements-page-wrapper .evenement-pagination-wrapper {
    margin-top: 40px;
    text-align: center;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-pagination-wrapper {
        margin-top: 50px;
    }
}

.evenements-page-wrapper .evenement-pagination {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    justify-content: center;
}

@media (min-width: 768px) {
    .evenements-page-wrapper .evenement-pagination {
        gap: 10px;
    }
}

.evenements-page-wrapper .evenement-pagination a,
.evenements-page-wrapper .evenement-pagination span {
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
    .evenements-page-wrapper .evenement-pagination a,
    .evenements-page-wrapper .evenement-pagination span {
        padding: 12px 16px;
        min-height: auto;
        min-width: auto;
        font-size: 1rem;
    }
}

.evenements-page-wrapper .evenement-pagination a {
    background: var(--evenement-card-bg);
    color: var(--evenement-primary);
    border: 1px solid rgba(0,0,0,0.1);
}

.evenements-page-wrapper .evenement-pagination a:hover {
    background: var(--evenement-primary);
    color: white;
    transform: translateY(-2px);
}

.evenements-page-wrapper .evenement-pagination .current {
    background: var(--evenement-primary);
    color: white;
}

/* Accessibilité */
@media (prefers-reduced-motion: reduce) {
    .evenements-page-wrapper * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Focus visible pour l'accessibilité */
.evenements-page-wrapper .evenement-btn:focus-visible,
.evenements-page-wrapper .newsletter-form button:focus-visible,
.evenements-page-wrapper select:focus-visible,
.evenements-page-wrapper input:focus-visible {
    outline: 2px solid var(--evenement-primary);
    outline-offset: 2px;
}

/* Print styles */
@media print {
    .evenements-page-wrapper .evenement-filters,
    .evenements-page-wrapper .evenement-sidebar-area,
    .evenements-page-wrapper .evenement-pagination-wrapper {
        display: none;
    }
    
    .evenements-page-wrapper .events-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .evenements-page-wrapper .event-card {
        break-inside: avoid;
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<div class="evenements-page-wrapper">
    <main class="site-main evenement-archive">
        <div class="evenement-container">
            <!-- En-tête de l'archive -->
            <header class="evenement-header">
                <h1 class="archive-title">
                    <i class="fas fa-calendar-alt"></i>
                    <?php echo __tc('Nos Événements', get_current_language()); ?>
                </h1>
                <p class="archive-description">
                    <?php echo __tc('Découvrez nos conférences, ateliers et événements pour enrichir vos connaissances et développer votre réseau professionnel.', get_current_language()); ?>
                </p>
            </header>

            <div class="evenement-main-content">
                <!-- Zone de contenu principal -->
                <div class="evenement-content-area">
                    <!-- Filtres -->
                    <div class="evenement-filters">
                        <form method="get">
                            <div class="evenement-filter-group">
                                <label for="type-filter">
                                    <i class="fas fa-tag"></i>
                                    <?php echo __tc('Type:', get_current_language()); ?>
                                </label>
                                <select name="event_type" id="type-filter">
                                    <option value=""><?php echo __tc('Tous les types', get_current_language()); ?></option>
                                    <option value="conference" <?php selected(isset($_GET['event_type']) ? $_GET['event_type'] : '', 'conference'); ?>><?php echo __tc('Conférence', get_current_language()); ?></option>
                                    <option value="atelier" <?php selected(isset($_GET['event_type']) ? $_GET['event_type'] : '', 'atelier'); ?>><?php echo __tc('Atelier', get_current_language()); ?></option>
                                    <option value="seminaire" <?php selected(isset($_GET['event_type']) ? $_GET['event_type'] : '', 'seminaire'); ?>><?php echo __tc('Séminaire', get_current_language()); ?></option>
                                    <option value="webinaire" <?php selected(isset($_GET['event_type']) ? $_GET['event_type'] : '', 'webinaire'); ?>><?php echo __tc('Webinaire', get_current_language()); ?></option>
                                </select>
                            </div>
                            
                            <div class="evenement-filter-group">
                                <label for="period-filter">
                                    <i class="fas fa-calendar-week"></i>
                                    <?php echo __tc('Période:', get_current_language()); ?>
                                </label>
                                <select name="period" id="period-filter">
                                    <option value=""><?php echo __tc('Toutes les périodes', get_current_language()); ?></option>
                                    <option value="upcoming" <?php selected(isset($_GET['period']) ? $_GET['period'] : '', 'upcoming'); ?>><?php echo __tc('À venir', get_current_language()); ?></option>
                                    <option value="this_month" <?php selected(isset($_GET['period']) ? $_GET['period'] : '', 'this_month'); ?>><?php echo __tc('Ce mois-ci', get_current_language()); ?></option>
                                    <option value="past" <?php selected(isset($_GET['period']) ? $_GET['period'] : '', 'past'); ?>><?php echo __tc('Passés', get_current_language()); ?></option>
                                </select>
                            </div>
                            
                            <div class="evenement-filter-actions">
                                <button type="submit" class="evenement-btn evenement-btn-primary">
                                    <i class="fas fa-search"></i>
                                    <?php echo __tc('Filtrer', get_current_language()); ?>
                                </button>
                                <a href="<?php echo get_post_type_archive_link('evenement'); ?>" class="evenement-btn evenement-btn-secondary">
                                    <i class="fas fa-refresh"></i>
                                    <?php echo __tc('Réinitialiser', get_current_language()); ?>
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Grille des événements -->
                    <?php if (have_posts()) : ?>
                        <div class="events-grid">
                            <?php while (have_posts()) : the_post(); ?>
                                <?php
                                $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                                $event_time = get_post_meta(get_the_ID(), 'event_time', true);
                                $event_end_time = get_post_meta(get_the_ID(), 'event_end_time', true);
                                $event_location = get_post_meta(get_the_ID(), 'event_location', true);
                                $event_capacity = get_post_meta(get_the_ID(), 'event_capacity', true);
                                $event_price = get_post_meta(get_the_ID(), 'event_price', true);
                                $event_type = get_post_meta(get_the_ID(), 'event_type', true);
                                $event_speaker = get_post_meta(get_the_ID(), 'event_speaker', true);
                                $registration_required = get_post_meta(get_the_ID(), 'event_registration_required', true);
                                
                                $is_past = $event_date && strtotime($event_date) < time();
                                $is_today = $event_date && date('Y-m-d', strtotime($event_date)) === date('Y-m-d');
                                ?>
                                <article class="event-card <?php echo $is_past ? 'past-event' : ''; ?>">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'event-thumbnail'); ?>" 
                                             alt="<?php echo esc_attr(get_the_title()); ?>" class="event-image">
                                    <?php else : ?>
                                        <img src="https://images.pexels.com/photos/2774556/pexels-photo-2774556.jpeg?auto=compress&cs=tinysrgb&w=350" 
                                             alt="<?php echo esc_attr(get_the_title()); ?>" class="event-image">
                                    <?php endif; ?>
                                    
                                    <div class="event-content">
                                        <!-- Badge de statut -->
                                        <?php if ($is_today) : ?>
                                            <span class="status-badge status-today">
                                                <i class="fas fa-calendar-day"></i>
                                                <?php echo __tc('Aujourd\'hui', get_current_language()); ?>
                                            </span>
                                        <?php elseif ($is_past) : ?>
                                            <span class="status-badge status-past">
                                                <i class="fas fa-history"></i>
                                                <?php echo __tc('Terminé', get_current_language()); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="status-badge status-upcoming">
                                                <i class="fas fa-clock"></i>
                                                <?php echo __tc('À venir', get_current_language()); ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <!-- Type d'événement -->
                                        <?php if ($event_type) : ?>
                                            <span class="event-type-badge type-<?php echo esc_attr($event_type); ?>">
                                                <?php echo esc_html(ucfirst($event_type)); ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <h3 class="event-title">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_title(); ?>
                                            </a>
                                        </h3>
                                        
                                        <div class="event-meta">
                                            <div class="meta-item">
                                                <i class="fas fa-calendar"></i>
                                                <strong>
                                                    <?php 
                                                    if ($event_date) {
                                                        echo date('d/m/Y', strtotime($event_date));
                                                    } else {
                                                        echo __tc('Date à définir', get_current_language());
                                                    }
                                                    ?>
                                                </strong>
                                            </div>
                                            
                                            <?php if ($event_time) : ?>
                                                <div class="meta-item">
                                                    <i class="fas fa-clock"></i>
                                                    <span>
                                                        <?php echo esc_html($event_time); ?>
                                                        <?php if ($event_end_time) echo ' - ' . esc_html($event_end_time); ?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="meta-item">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <span><?php echo esc_html($event_location ?: __tc('Lieu à définir', get_current_language())); ?></span>
                                            </div>
                                            
                                            <?php if ($show_capacity && $event_capacity) : ?>
                                                <div class="meta-item">
                                                    <i class="fas fa-users"></i>
                                                    <span><?php echo esc_html($event_capacity); ?> <?php echo __tc('places', get_current_language()); ?></span>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($show_price && $event_price) : ?>
                                                <div class="meta-item">
                                                    <i class="fas fa-euro-sign"></i>
                                                    <strong style="color: var(--evenement-success);"><?php echo esc_html($event_price); ?></strong>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="event-excerpt">
                                            <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                                        </div>
                                        
                                        <!-- Intervenant -->
                                        <?php if ($show_speaker && $event_speaker && get_post($event_speaker)) : 
                                            $speaker = get_post($event_speaker);
                                            $speaker_photo = get_the_post_thumbnail_url($event_speaker, 'thumbnail');
                                            $speaker_specialty = get_post_meta($event_speaker, 'specialty', true);
                                        ?>
                                            <div class="event-speaker">
                                                <img src="<?php echo $speaker_photo ?: 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=50'; ?>" 
                                                     alt="<?php echo esc_attr($speaker->post_title); ?>" 
                                                     class="speaker-photo">
                                                <div class="speaker-info">
                                                    <div class="speaker-name">
                                                        <i class="fas fa-user"></i>
                                                        <?php echo esc_html($speaker->post_title); ?>
                                                    </div>
                                                    <div class="speaker-specialty">
                                                        <?php echo esc_html($speaker_specialty ?: __tc('Intervenant', get_current_language())); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="event-actions">
                                            <a href="<?php the_permalink(); ?>" class="evenement-btn evenement-btn-secondary">
                                                <i class="fas fa-info-circle"></i>
                                                <?php echo __tc('Détails', get_current_language()); ?>
                                            </a>
                                            
                                            <?php if (!$is_past && $registration_required) : ?>
                                                <a href="<?php echo esc_url(get_permalink(get_page_by_path('inscription'))); ?>?event=<?php echo get_the_ID(); ?>" 
                                                   class="evenement-btn evenement-btn-primary">
                                                    <i class="fas fa-user-plus"></i>
                                                    <?php echo __tc('S\'inscrire', get_current_language()); ?>
                                                </a>
                                            <?php elseif (!$is_past) : ?>
                                                <span class="evenement-btn evenement-btn-success">
                                                    <i class="fas fa-check"></i>
                                                    <?php echo __tc('Accès libre', get_current_language()); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endwhile; ?>
                        </div>

                        <!-- Pagination -->
                        <div class="evenement-pagination-wrapper">
                            <?php
                            the_posts_pagination(array(
                                'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __tc('Précédent', get_current_language()),
                                'next_text' => __tc('Suivant', get_current_language()) . ' <i class="fas fa-chevron-right"></i>',
                                'before_page_number' => '<span class="screen-reader-text">' . __tc('Page', get_current_language()) . ' </span>',
                            ));
                            ?>
                        </div>

                    <?php else : ?>
                        <div class="no-events">
                            <i class="fas fa-calendar-times" style="font-size: 3rem; color: var(--evenement-secondary); margin-bottom: 20px;"></i>
                            <h3><?php echo __tc('Aucun événement trouvé', get_current_language()); ?></h3>
                            <p><?php echo __tc('Aucun événement ne correspond à vos critères de recherche. Essayez de modifier vos filtres.', get_current_language()); ?></p>
                            <a href="<?php echo get_post_type_archive_link('evenement'); ?>" class="evenement-btn evenement-btn-primary">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo __tc('Voir tous les événements', get_current_language()); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <aside class="evenement-sidebar-area">
                    <!-- Toggle mobile pour la sidebar -->
                    <button class="evenement-sidebar-toggle" onclick="toggleEvenementsPageSidebar()">
                        <i class="fas fa-bars"></i>
                        <?php echo __tc('Informations et filtres', get_current_language()); ?>
                    </button>

                    <div class="evenement-sidebar-content" id="evenements-sidebar-content">
                        <!-- Événements à venir -->
                        <?php if ($show_upcoming) : ?>
                            <div class="evenement-sidebar-widget">
                                <h3>
                                    <i class="fas fa-calendar-plus"></i>
                                    <?php echo __tc('Prochains Événements', get_current_language()); ?>
                                </h3>
                                
                                <?php
                                $upcoming_events = new WP_Query(array(
                                    'post_type' => 'evenement',
                                    'posts_per_page' => 3,
                                    'meta_key' => 'event_date',
                                    'orderby' => 'meta_value',
                                    'order' => 'ASC',
                                    'meta_query' => array(
                                        array(
                                            'key' => 'event_date',
                                            'value' => date('Y-m-d'),
                                            'compare' => '>='
                                        )
                                    )
                                ));
                                
                                if ($upcoming_events->have_posts()) :
                                    while ($upcoming_events->have_posts()) : $upcoming_events->the_post();
                                        $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                                        $event_time = get_post_meta(get_the_ID(), 'event_time', true);
                                        $event_location = get_post_meta(get_the_ID(), 'event_location', true);
                                        ?>
                                        <div class="upcoming-event">
                                            <h4>
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php the_title(); ?>
                                                </a>
                                            </h4>
                                            <div class="upcoming-meta">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo $event_date ? date('d/m/Y', strtotime($event_date)) : __tc('Date à définir', get_current_language()); ?>
                                                <?php if ($event_time) echo ' • ' . esc_html($event_time); ?>
                                            </div>
                                            <div class="upcoming-meta">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?php echo esc_html($event_location ?: __tc('Lieu à définir', get_current_language())); ?>
                                            </div>
                                        </div>
                                    <?php endwhile;
                                    wp_reset_postdata();
                                else : ?>
                                    <p style="color: var(--evenement-secondary); text-align: center; padding: 20px;">
                                        <i class="fas fa-calendar-times"></i>
                                        <?php echo __tc('Aucun événement programmé.', get_current_language()); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Calendrier -->
                        <?php if ($show_calendar) : ?>
                            <div class="evenement-sidebar-widget calendar-widget">
                                <h3>
                                    <i class="fas fa-calendar"></i>
                                    <?php echo __tc('Calendrier', get_current_language()); ?>
                                </h3>
                                
                                <div class="calendar-header">
                                    <?php echo date_i18n('F Y'); ?>
                                </div>
                                
                                <!-- Mini calendrier simplifié -->
                                <div class="calendar-grid">
                                    <div class="calendar-day header">L</div>
                                    <div class="calendar-day header">M</div>
                                    <div class="calendar-day header">M</div>
                                    <div class="calendar-day header">J</div>
                                    <div class="calendar-day header">V</div>
                                    <div class="calendar-day header">S</div>
                                    <div class="calendar-day header">D</div>
                                    
                                    <?php
                                    $first_day = date('Y-m-01');
                                    $last_day = date('Y-m-t');
                                    $start_day = date('N', strtotime($first_day)) - 1;
                                    
                                    // Jours vides au début
                                    for ($i = 0; $i < $start_day; $i++) {
                                        echo '<div class="calendar-day"></div>';
                                    }
                                    
                                    // Jours du mois
                                    for ($day = 1; $day <= date('t'); $day++) {
                                        $current_date = date('Y-m-') . sprintf('%02d', $day);
                                        $is_today = $current_date === date('Y-m-d');
                                        $has_event = false; // Ici vous pourriez vérifier s'il y a un événement ce jour
                                        
                                        $classes = ['calendar-day'];
                                        if ($is_today) $classes[] = 'today';
                                        if ($has_event) $classes[] = 'has-event';
                                        
                                        echo '<div class="' . implode(' ', $classes) . '">' . $day . '</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Types d'événements -->
                        <div class="evenement-sidebar-widget">
                            <h3>
                                <i class="fas fa-tags"></i>
                                <?php echo __tc('Types d\'Événements', get_current_language()); ?>
                            </h3>
                            
                            <?php
                            $event_types = array(
                                'conference' => __tc('Conférences', get_current_language()),
                                'atelier' => __tc('Ateliers', get_current_language()),
                                'seminaire' => __tc('Séminaires', get_current_language()),
                                'webinaire' => __tc('Webinaires', get_current_language())
                            );
                            
                            foreach ($event_types as $type => $label) :
                                $count = count(get_posts(array(
                                    'post_type' => 'evenement',
                                    'posts_per_page' => -1,
                                    'meta_key' => 'event_type',
                                    'meta_value' => $type
                                )));
                            ?>
                                <div class="type-stats">
                                    <a href="<?php echo add_query_arg('event_type', $type, get_post_type_archive_link('evenement')); ?>" 
                                       class="type-link">
                                        <?php echo esc_html($label); ?>
                                    </a>
                                    <span class="type-count"><?php echo $count; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Newsletter événements -->
                        <?php if ($show_newsletter) : ?>
                            <div class="evenement-sidebar-widget newsletter-widget">
                                <h3>
                                    <i class="fas fa-bell"></i>
                                    <?php echo __tc('Restez Informé', get_current_language()); ?>
                                </h3>
                                <p><?php echo __tc('Recevez les notifications de nos prochains événements et ne manquez aucune opportunité de formation.', get_current_language()); ?></p>
                                
                                <form class="newsletter-form" method="post">
                                    <input type="email" placeholder="<?php echo esc_attr(__tc('Votre email', get_current_language())); ?>" required>
                                    <button type="submit">
                                        <i class="fas fa-paper-plane"></i>
                                        <?php echo __tc('S\'abonner', get_current_language()); ?>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</div>

<script>
function toggleEvenementsPageSidebar() {
    const sidebarContent = document.getElementById('evenements-sidebar-content');
    const isActive = sidebarContent.classList.contains('active');
    
    if (isActive) {
        sidebarContent.classList.remove('active');
    } else {
        sidebarContent.classList.add('active');
    }
}

// Fermer la sidebar en cliquant en dehors sur mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('evenements-sidebar-content');
    const toggle = document.querySelector('.evenement-sidebar-toggle');
    
    if (window.innerWidth < 1024 && 
        !sidebar.contains(event.target) && 
        !toggle.contains(event.target) && 
        sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
    }
});

// Gérer le redimensionnement de la fenêtre
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('evenements-sidebar-content');
    if (window.innerWidth >= 1024) {
        sidebar.classList.remove('active');
    }
});
</script>

<?php get_footer(); ?>