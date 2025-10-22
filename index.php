<?php
/**
 * Template principal du thème Centre de Formation
 */

get_header(); ?>

<main class="site-main">
    <?php if (is_home() || is_front_page()) : ?>
        <?php get_template_part('template-parts/homepage'); ?>
    <?php else : ?>
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('article-content'); ?>>
                                <header class="entry-header">
                                    <h1 class="entry-title"><?php the_title(); ?></h1>
                                    <?php if (get_post_type() === 'post') : ?>
                                        <div class="entry-meta">
                                            <span class="posted-on">
                                                <?php echo get_the_date(); ?>
                                            </span>
                                            <span class="byline">
                                                <?php echo __tc('Par', get_current_language()); ?> 
                                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                    <?php the_author(); ?>
                                                </a>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </header>

                                <div class="entry-content">
                                    <?php
                                    if (is_singular()) {
                                        the_content();
                                    } else {
                                        the_excerpt();
                                        echo '<p><a href="' . get_permalink() . '" class="read-more">' . 
                                             __tc('Lire la suite', get_current_language()) . '</a></p>';
                                    }
                                    ?>
                                </div>

                                <?php if (is_singular() && (comments_open() || get_comments_number())) : ?>
                                    <div class="comments-section">
                                        <?php comments_template(); ?>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endwhile; ?>

                        <?php if (!is_singular()) : ?>
                            <div class="pagination">
                                <?php
                                the_posts_pagination(array(
                                    'prev_text' => __tc('Précédent', get_current_language()),
                                    'next_text' => __tc('Suivant', get_current_language()),
                                ));
                                ?>
                            </div>
                        <?php endif; ?>

                    <?php else : ?>
                        <div class="no-results">
                            <h2><?php echo __tc('Aucun contenu trouvé', get_current_language()); ?></h2>
                            <p><?php echo __tc('Désolé, aucun contenu ne correspond à votre recherche.', get_current_language()); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-4">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>