<?php
// --------------------------
// WP Head tozalash
// --------------------------

// 1. WordPress generator meta olib tashlash (versiya)
remove_action('wp_head', 'wp_generator');

// 2. Shortlink olib tashlash
remove_action('wp_head', 'wp_shortlink_wp_head');

// 3. Emojis JS va CSS olib tashlash
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// 4. REST API link olib tashlash
remove_action('wp_head', 'rest_output_link_wp_head', 10);

// 5. oEmbed discovery links olib tashlash
remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);

// 6. Adjacent posts links (old/next post) olib tashlash
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);

// 7. RSS feed linklarni saqlab qo‘yish (agar kerak bo‘lsa)
remove_action('wp_head', 'feed_links_extra', 3); // Category feed
remove_action('wp_head', 'feed_links', 2);       // Main feed

// --------------------------
// Canonical URL saqlanadi
// --------------------------
// WordPress avtomatik qo‘shadi, Yoast SEO ishlatilsa ham qoladi
// Agar kerak bo‘lsa o‘zingiz filter orqali o‘zgartirishingiz mumkin
// misol:
// add_filter('wpseo_canonical', function($canonical) { return $canonical; });

function twentytwentyone_child_enqueue_styles()
{
  wp_enqueue_style('twentytwentyone-child-style', get_stylesheet_uri(), array('twenty-twenty-one-style'), wp_get_theme()->get('Version'));

  wp_enqueue_script('twentytwentyone-child-script', get_stylesheet_directory_uri() . '/assets/main.js', array('jquery'), wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'twentytwentyone_child_enqueue_styles');
