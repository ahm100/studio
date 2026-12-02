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
 wp_enqueue_style('surenmah-font','https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap',[],null);
 wp_enqueue_style('surenmah-style',get_stylesheet_uri(),['surenmah-font'],'1.1.0');
 wp_enqueue_script('surenmah-script',get_template_directory_uri().'/assets/js/theme.js',[], '1.1.0',true);
}
add_action('wp_enqueue_scripts','surenmah_assets');
function surenmah_customize($wp_customize){
 $wp_customize->add_section('surenmah_contact',['title'=>'اطلاعات تماس سورن‌ماه']);
 foreach(['phone'=>'شماره تماس','email'=>'ایمیل','linkedin'=>'لینک LinkedIn'] as $key=>$label){$wp_customize->add_setting('surenmah_'.$key,['sanitize_callback'=>'sanitize_text_field']);$wp_customize->add_control('surenmah_'.$key,['label'=>$label,'section'=>'surenmah_contact','type'=>'text']);}
}
add_action('customize_register','surenmah_customize');
