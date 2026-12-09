<?php
/**
 * GlassPress 毛玻璃主题 — 功能设置
 */

if (!defined('ABSPATH')) { exit; }

function glasspress_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height'      => 68,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    register_nav_menus(array(
        'primary' => '主导航菜单',
    ));
}
add_action('after_setup_theme', 'glasspress_setup');

function glasspress_widgets_init() {
    register_sidebar(array(
        'name'          => '侧边栏',
        'id'            => 'sidebar-1',
        'description'   => '显示在文章列表与正文页右侧的小工具区域',
        'before_widget' => '<section class="widget glass">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'glasspress_widgets_init');

function glasspress_enqueue() {
    wp_enqueue_style('glasspress-style', get_stylesheet_uri(), array(), '1.0.0');
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'glasspress_enqueue');

// 未分配菜单时的兜底：列出页面
function glasspress_fallback_menu() {
    echo '<ul>';
    wp_list_pages(array('title_li' => '', 'depth' => 1));
    echo '</ul>';
}

// 摘要长度
function glasspress_excerpt_length($length) { return 42; }
add_filter('excerpt_length', 'glasspress_excerpt_length');

function glasspress_excerpt_more($more) { return '…'; }
add_filter('excerpt_more', 'glasspress_excerpt_more');
