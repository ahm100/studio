<?php
if (
    function_exists('pll_current_language') &&
    pll_current_language('slug') === 'en' &&
    trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'en'
) {
    require get_template_directory() . '/front-page.php';
    exit;
}

get_header();
?>

<section class="page-hero">
    <div class="container">
        <div class="eyebrow">SURENMAH JOURNAL</div>
        <h1><?php single_post_title(); ?></h1>
    </div>
</section>

<section class="container content-area">
    <div class="posts">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article>
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) the_post_thumbnail('medium_large'); ?>
                    <h2><?php the_title(); ?></h2>
                </a>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; the_posts_pagination(); else : ?>
            <p>هنوز محتوایی منتشر نشده است.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
