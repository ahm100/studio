<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-7ZP73LFSKZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-7ZP73LFSKZ');
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$is_en = function_exists('pll_current_language') && pll_current_language('slug') === 'en';
$contact_page = get_page_by_path('contact', OBJECT, 'page');
$contact_url = '';

if ($contact_page && function_exists('pll_get_post')) {
    $translated_contact_id = pll_get_post($contact_page->ID, $is_en ? 'en' : 'fa');
    if ($translated_contact_id) {
        $contact_url = get_permalink($translated_contact_id);
    }
}

if (!$contact_url) {
    $contact_url = home_url($is_en ? '/en/contact/' : '/contact/');
}
?>

<header class="site-header">
    <div class="container head-inner">
        <a class="brand" href="<?php echo esc_url(function_exists('pll_home_url') ? pll_home_url($is_en ? 'en' : 'fa') : home_url('/')); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="brand-icon">S</span>
                <span><b>SURENMAH</b><small>DIGITAL STUDIO</small></span>
            <?php endif; ?>
        </a>

        <button class="menu-toggle" aria-label="<?php echo esc_attr($is_en ? 'Menu' : 'منو'); ?>">☰</button>

        <nav class="main-nav">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => false,
                'menu_class' => 'nav-list'
            ]);
            ?>
        </nav>

        <a class="head-cta" href="<?php echo esc_url($contact_url); ?>">
            <?php echo $is_en ? "Let's Work Together" : 'شروع همکاری'; ?> <b>↗</b>
        </a>
    </div>
</header>

<main id="content">
