<?php
if (!defined('ABSPATH')) exit;
function surenmah_setup(){
 load_theme_textdomain('surenmah-studio',get_template_directory().'/languages');
 add_theme_support('title-tag'); add_theme_support('post-thumbnails');
 add_theme_support('custom-logo',['height'=>80,'width'=>240,'flex-height'=>true,'flex-width'=>true]);
 add_theme_support('html5',['search-form','comment-form','comment-list','gallery','caption','style','script']);
 add_theme_support('woocommerce'); add_theme_support('wc-product-gallery-zoom'); add_theme_support('wc-product-gallery-lightbox'); add_theme_support('wc-product-gallery-slider');
 register_nav_menus(['primary'=>'منوی اصلی','footer'=>'منوی پابرگ']);
}
add_action('after_setup_theme','surenmah_setup');
function surenmah_assets(){

 wp_enqueue_style('surenmah-style',get_stylesheet_uri(),[],'1.2.0');
 wp_enqueue_script('surenmah-script',get_template_directory_uri().'/assets/js/theme.js',[], '1.1.0',true);
}
add_action('wp_enqueue_scripts','surenmah_assets');
function surenmah_customize($wp_customize){
 $wp_customize->add_section('surenmah_contact',['title'=>'اطلاعات تماس سورن‌ماه']);
 foreach(['phone'=>'شماره تماس','email'=>'ایمیل','linkedin'=>'لینک LinkedIn'] as $key=>$label){$wp_customize->add_setting('surenmah_'.$key,['sanitize_callback'=>'sanitize_text_field']);$wp_customize->add_control('surenmah_'.$key,['label'=>$label,'section'=>'surenmah_contact','type'=>'text']);}
}
add_action('customize_register','surenmah_customize');

/**
 * Basic SEO metadata for the Studio pages.
 * SEO plugins remain the source of metadata when one is active.
 */
function surenmah_has_seo_plugin() {
    return defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('AIOSEO_VERSION')
        || defined('SEOPRESS_VERSION');
}

function surenmah_is_english() {
    return function_exists('pll_current_language')
        && pll_current_language('slug') === 'en';
}

function surenmah_seo_page_data() {
    $is_en = surenmah_is_english();

    $request_path = isset($_SERVER['REQUEST_URI'])
        ? trim((string) parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH), '/')
        : '';
    $is_english_home = $request_path === 'en';

    if (is_front_page() || $is_english_home) {
        return $is_en
            ? [
                'title' => 'Surenmah Digital Studio | Web, Software & AI',
                'description' => 'Surenmah Digital Studio designs and develops business websites, custom software, web applications, and practical AI solutions.',
            ]
            : [
                'title' => 'سورن‌ماه | طراحی سایت، توسعه نرم‌افزار و هوش مصنوعی',
                'description' => 'سورن‌ماه ارائه‌دهنده خدمات طراحی سایت، توسعه نرم‌افزار اختصاصی، اپلیکیشن‌های تحت وب و راهکارهای کاربردی هوش مصنوعی برای کسب‌وکارهاست.',
            ];
    }

    if (! is_singular('page')) {
        return null;
    }

    $slug = get_post_field('post_name', get_queried_object_id());
    $pages = [
        'services' => [
            'fa' => ['title' => 'خدمات طراحی سایت و توسعه نرم‌افزار | سورن‌ماه', 'description' => 'خدمات سورن‌ماه شامل طراحی سایت شرکتی و فروشگاهی، توسعه WordPress، نرم‌افزار اختصاصی، اپلیکیشن تحت وب و راهکارهای هوش مصنوعی است.'],
            'en' => ['title' => 'Web & Software Development Services | Surenmah', 'description' => 'Explore Surenmah services: business websites, WordPress development, e-commerce, custom software, web applications, and practical AI solutions.'],
        ],
        '30-2' => [
            'en' => ['title' => 'Web & Software Development Services | Surenmah', 'description' => 'Explore Surenmah services: business websites, WordPress development, e-commerce, custom software, web applications, and practical AI solutions.'],
        ],
        'portfolio' => [
            'fa' => ['title' => 'نمونه‌کارهای طراحی سایت و نرم‌افزار | سورن‌ماه', 'description' => 'نمونه‌کارهای سورن‌ماه در طراحی وب‌سایت، توسعه نرم‌افزار و ساخت محصولات دیجیتال را ببینید و با تجربه اجرایی ما آشنا شوید.'],
        ],
        'portfolio-2' => [
            'en' => ['title' => 'Web & Software Portfolio | Surenmah Digital Studio', 'description' => 'View selected Surenmah work in website development, custom software, and digital products, including our live AI skin analysis platform.'],
        ],
        'about' => [
            'fa' => ['title' => 'درباره سورن‌ماه | استودیو توسعه دیجیتال', 'description' => 'با سورن‌ماه، رویکرد ما به مهندسی نرم‌افزار، طراحی محصولات دیجیتال و ارائه راهکارهای متناسب با نیاز واقعی کسب‌وکارها آشنا شوید.'],
        ],
        '26-2' => [
            'en' => ['title' => 'About Surenmah | Digital Studio', 'description' => 'Learn about Surenmah Digital Studio and our approach to software engineering, digital product development, and practical business solutions.'],
        ],
        'contact' => [
            'fa' => ['title' => 'تماس با سورن‌ماه | مشاوره و همکاری', 'description' => 'برای مشاوره طراحی سایت، توسعه نرم‌افزار اختصاصی یا بررسی پروژه دیجیتال خود با سورن‌ماه تماس بگیرید.'],
        ],
        'contact-us' => [
            'en' => ['title' => 'Contact Surenmah | Discuss Your Project', 'description' => 'Contact Surenmah Digital Studio to discuss a business website, e-commerce project, custom software, web application, or AI solution.'],
        ],
    ];

    $language = $is_en ? 'en' : 'fa';
    if (isset($pages[$slug][$language])) {
        return $pages[$slug][$language];
    }

    $post = get_post(get_queried_object_id());
    if (! $post) {
        return null;
    }

    $description = has_excerpt($post)
        ? $post->post_excerpt
        : wp_strip_all_tags(strip_shortcodes($post->post_content));
    $description = trim(preg_replace('/\\s+/', ' ', $description));
    if ($description === '') {
        $description = $is_en
            ? 'Contact Surenmah Digital Studio for website development, custom software, and practical AI solutions.'
            : 'برای آشنایی با خدمات و راهکارهای دیجیتال سورن‌ماه، جزئیات این صفحه را مطالعه کنید.';
    }

    return [
        'title' => wp_strip_all_tags(get_the_title($post)) . ($is_en ? ' | Surenmah Digital Studio' : ' | سورن‌ماه'),
        'description' => wp_trim_words($description, 30, ''),
    ];
}

function surenmah_filter_document_title($title) {
    if (surenmah_has_seo_plugin()) {
        return $title;
    }

    $data = surenmah_seo_page_data();
    return $data && ! empty($data['title']) ? $data['title'] : $title;
}
add_filter('pre_get_document_title', 'surenmah_filter_document_title', 20);

function surenmah_output_meta_description() {
    if (is_admin() || surenmah_has_seo_plugin()) {
        return;
    }

    $data = surenmah_seo_page_data();
    if ($data && ! empty($data['description'])) {
        echo '<meta name="description" content="' . esc_attr($data['description']) . '">' . "\n";
    }
}
add_action('wp_head', 'surenmah_output_meta_description', 1);
