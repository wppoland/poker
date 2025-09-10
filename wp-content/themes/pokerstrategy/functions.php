<?php
/**
 * WPPoland Theme Functions
 *
 * @package WPPoland
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function wppoland_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('customize-selective-refresh-widgets');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'wppoland'),
        'footer' => __('Footer Menu', 'wppoland'),
    ));
    
    // Add image sizes
    add_image_size('author-thumbnail', 177, 177, true);
    add_image_size('post-thumbnail', 120, 80, true);
    add_image_size('sidebar-thumbnail', 60, 40, true);
    add_image_size('large-mobile', 768, 512, true);
    add_image_size('medium-mobile', 480, 320, true);
}
add_action('after_setup_theme', 'wppoland_setup');

// Enqueue scripts and styles
function wppoland_scripts() {
    // Enqueue main stylesheet with media query optimization
    wp_enqueue_style('wppoland-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Add media query optimization
    add_filter('style_loader_tag', 'wppoland_optimize_css_loading', 10, 2);
    
    // Enqueue Google Fonts
    wp_enqueue_style('wppoland-fonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap', array(), null);
    
    // Enqueue main JavaScript with defer
    wp_enqueue_script('wppoland-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
    wp_script_add_data('wppoland-main', 'defer', true);
    
    // Enqueue service worker registration
    wp_enqueue_script('wppoland-sw', get_template_directory_uri() . '/js/sw-register.js', array(), '1.0.0', true);
    wp_script_add_data('wppoland-sw', 'defer', true);
    
    // Localize script for AJAX
    wp_localize_script('wppoland-main', 'wppoland_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('wppoland_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'wppoland_scripts');

// Add font preloading and resource hints
function wppoland_preload_resources() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n";
    echo '<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap"></noscript>' . "\n";
    
    // Preload critical resources
    echo '<link rel="preload" href="' . get_stylesheet_uri() . '" as="style">' . "\n";
    echo '<link rel="preload" href="' . get_template_directory_uri() . '/js/main.js" as="script">' . "\n";
    
    // DNS prefetch for external resources
    echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
    echo '<link rel="dns-prefetch" href="//fonts.gstatic.com">' . "\n";
}
add_action('wp_head', 'wppoland_preload_resources', 1);

// Add schema markup for SEO
function wppoland_schema_markup() {
    if (is_author()) {
        $author = get_queried_object();
        $author_id = $author->ID;
        $author_name = get_the_author_meta('display_name', $author_id);
        $author_description = get_the_author_meta('description', $author_id);
        $author_url = get_author_posts_url($author_id);
        $site_url = home_url();
        $site_name = get_bloginfo('name');
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $author_name,
            'url' => $author_url,
            'description' => $author_description,
            'affiliation' => array(
                '@type' => 'Organization',
                'name' => $site_name,
                'url' => $site_url
            )
        );
        
        // Add social media profiles
        $social_links = wppoland_get_author_social_links($author_id);
        if (!empty($social_links)) {
            $same_as = array();
            foreach ($social_links as $platform => $url) {
                if (!empty($url) && $url !== '#') {
                    $same_as[] = $url;
                }
            }
            if (!empty($same_as)) {
                $schema['sameAs'] = $same_as;
            }
        }
        
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    } elseif (is_single()) {
        global $post;
        $author_id = get_the_author_meta('ID', $post->post_author);
        $author_name = get_the_author_meta('display_name', $author_id);
        $post_url = get_permalink();
        $post_title = get_the_title();
        $post_excerpt = get_the_excerpt();
        $post_date = get_the_date('c');
        $post_modified = get_the_modified_date('c');
        $featured_image = get_the_post_thumbnail_url($post->ID, 'large');
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post_title,
            'description' => $post_excerpt,
            'url' => $post_url,
            'datePublished' => $post_date,
            'dateModified' => $post_modified,
            'author' => array(
                '@type' => 'Person',
                'name' => $author_name,
                'url' => get_author_posts_url($author_id)
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url()
            )
        );
        
        if ($featured_image) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => $featured_image
            );
        }
        
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
add_action('wp_head', 'wppoland_schema_markup');

// Add meta descriptions and Open Graph tags
function wppoland_meta_tags() {
    if (is_author()) {
        $author = get_queried_object();
        $author_name = get_the_author_meta('display_name', $author->ID);
        $author_description = get_the_author_meta('description', $author->ID);
        $author_url = get_author_posts_url($author->ID);
        $site_name = get_bloginfo('name');
        
        $meta_description = !empty($author_description) ? $author_description : "Read articles by {$author_name} on {$site_name}";
        
        echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($author_name) . ' - ' . esc_attr($site_name) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url($author_url) . '">' . "\n";
        echo '<meta property="og:type" content="profile">' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($author_name) . ' - ' . esc_attr($site_name) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
    } elseif (is_single()) {
        global $post;
        $post_title = get_the_title();
        $post_excerpt = get_the_excerpt();
        $post_url = get_permalink();
        $post_image = get_the_post_thumbnail_url($post->ID, 'large');
        $site_name = get_bloginfo('name');
        
        $meta_description = !empty($post_excerpt) ? $post_excerpt : "Read {$post_title} on {$site_name}";
        
        echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($post_title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url($post_url) . '">' . "\n";
        echo '<meta property="og:type" content="article">' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
        if ($post_image) {
            echo '<meta property="og:image" content="' . esc_url($post_image) . '">' . "\n";
            echo '<meta name="twitter:image" content="' . esc_url($post_image) . '">' . "\n";
        }
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($post_title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
    }
}
add_action('wp_head', 'wppoland_meta_tags');

// Add critical CSS for above-the-fold content
function wppoland_critical_css() {
    if (is_author() || is_single()) {
        echo '<style id="critical-css">
        /* Critical CSS for above-the-fold content */
        *{box-sizing:border-box}body{margin:0;font-family:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;font-size:16px;line-height:1.5;color:#333;background:#fbfaf9;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}
        .mobile-header{display:none;background-color:white;border-bottom:1px solid #e0e0e0;padding:8px 16px;width:100%;position:relative;z-index:1000;margin:0}
        .mobile-header-content{display:flex;align-items:center;justify-content:space-between;width:100%;max-width:100%;min-height:40px}
        .mobile-logo{flex-shrink:0}
        .mobile-logo-img{width:32px;height:32px;display:block}
        .mobile-notification-area{flex:1;display:flex;justify-content:center;margin:0 20px}
        .mobile-action-button{flex-shrink:0;margin-right:12px}
        .mobile-menu-toggle{flex-shrink:0}
        .author-page-container{width:100%;display:flex;min-height:100vh;align-items:center;flex-direction:column;background-color:#fbfaf9}
        .author-page-content{display:flex;flex-grow:1;box-shadow:0 0 3px rgba(0,0,0,.25);align-items:flex-start;justify-content:center;background-color:white;max-width:960px;margin:0 auto;width:100%}
        .author-section{gap:40px;flex:1;min-width:0;display:flex;padding:40px;align-items:flex-start;flex-shrink:0;border-right:1px solid #e6e6e6;flex-direction:column}
        .author-frame11494{gap:20px;width:560px;display:flex;align-items:flex-start;flex-shrink:0}
        .author-image-container{width:177px;height:177px;display:flex;overflow:hidden;position:relative;align-items:flex-start;flex-shrink:0;background-color:#e6e6e6}
        .author-image{width:100%;height:100%;object-fit:cover}
        .author-name{color:#333;height:auto;align-self:stretch;text-align:left;line-height:40px;font-size:33.3px;font-family:"Open Sans",sans-serif;font-weight:800;margin:0}
        .author-title{color:#333;height:auto;align-self:stretch;text-align:left;line-height:18.4px;font-size:15.3px;font-family:"Open Sans",sans-serif;font-weight:600;margin:0}
        @media (max-width:768px){.mobile-header{display:block!important}.desktop-header{display:none!important}}
        </style>' . "\n";
    }
}
add_action('wp_head', 'wppoland_critical_css', 1);

// Optimize CSS loading
function wppoland_optimize_css_loading($html, $handle) {
    if ($handle === 'wppoland-style') {
        // Add media query for non-critical CSS
        $html = str_replace('rel=\'stylesheet\'', 'rel=\'stylesheet\' media=\'print\' onload="this.media=\'all\'"', $html);
        $html .= '<noscript><link rel="stylesheet" href="' . get_stylesheet_uri() . '"></noscript>';
    }
    return $html;
}

// Add customizer options for author page
function wppoland_customize_register($wp_customize) {
    // Add Author Page section
    $wp_customize->add_section('author_page_settings', array(
        'title' => __('Author Page Settings', 'wppoland'),
        'priority' => 30,
    ));
    
    // Author Profile Picture
    $wp_customize->add_setting('author_profile_picture', array(
        'default' => '',
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'author_profile_picture', array(
        'label' => __('Author Profile Picture', 'wppoland'),
        'section' => 'author_page_settings',
        'settings' => 'author_profile_picture',
        'mime_type' => 'image',
    )));
    
    // Social Media Links
    $social_networks = array(
        'facebook' => __('Facebook URL', 'wppoland'),
        'twitter' => __('Twitter URL', 'wppoland'),
        'youtube' => __('YouTube URL', 'wppoland'),
        'instagram' => __('Instagram URL', 'wppoland'),
        'linkedin' => __('LinkedIn URL', 'wppoland'),
    );
    
    foreach ($social_networks as $network => $label) {
        $wp_customize->add_setting("author_{$network}_url", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("author_{$network}_url", array(
            'label' => $label,
            'section' => 'author_page_settings',
            'settings' => "author_{$network}_url",
            'type' => 'url',
        ));
    }
    
    // Author Bio
    $wp_customize->add_setting('author_bio', array(
        'default' => '',
        'sanitize_callback' => 'wp_kses_post',
    ));
    
    $wp_customize->add_control('author_bio', array(
        'label' => __('Author Bio', 'wppoland'),
        'section' => 'author_page_settings',
        'settings' => 'author_bio',
        'type' => 'textarea',
    ));
    
    // Author Title
    $wp_customize->add_setting('author_title', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('author_title', array(
        'label' => __('Author Title', 'wppoland'),
        'section' => 'author_page_settings',
        'settings' => 'author_title',
        'type' => 'text',
    ));
}
add_action('customize_register', 'wppoland_customize_register');

// Get author profile picture
function wppoland_get_author_profile_picture($author_id = null) {
    if (!$author_id) {
        $author_id = get_the_author_meta('ID');
    }
    
    // Check for custom profile picture first
    $custom_picture = get_theme_mod('author_profile_picture');
    if ($custom_picture) {
        return wp_get_attachment_image_url($custom_picture, 'author-thumbnail');
    }
    
    // Fallback to default image
    return get_template_directory_uri() . '/public/image41923-c46-300w.png';
}

// Get author social links
function wppoland_get_author_social_links() {
    $social_networks = array('facebook', 'twitter', 'youtube', 'instagram', 'linkedin');
    $social_links = array();
    
    // Default social media URLs
    $default_urls = array(
        'facebook' => '#',
        'twitter' => '#',
        'youtube' => '#',
        'instagram' => '#',
        'linkedin' => '#'
    );
    
    foreach ($social_networks as $network) {
        $url = get_theme_mod("author_{$network}_url");
        if ($url) {
            $social_links[$network] = $url;
        } else {
            // Use default URL if no custom URL is set
            $social_links[$network] = $default_urls[$network];
        }
    }
    
    return $social_links;
}

// Get author bio
function wppoland_get_author_bio($author_id = null) {
    if (!$author_id) {
        $author_id = get_the_author_meta('ID');
    }
    
    // Check for custom bio first
    $custom_bio = get_theme_mod('author_bio');
    if ($custom_bio) {
        return $custom_bio;
    }
    
    // Fallback to author's description
    $bio = get_the_author_meta('description', $author_id);
    
    // If no bio, return default text
    if (empty($bio)) {
        $bio = 'Barry Carter is a poker writer, author and editor from Sheffield, England. He first discovered poker through a workmate who was winning a lot at the time and who taught him the game. This was back at a time which he describes as when "poker was easy and there was no such thing as the poker...';
    }
    
    return $bio;
}

// Get author title
function wppoland_get_author_title($author_id = null) {
    if (!$author_id) {
        $author_id = get_the_author_meta('ID');
    }
    
    // Check for custom title first
    $custom_title = get_theme_mod('author_title');
    if ($custom_title) {
        return $custom_title;
    }
    
    // Default title
    return 'Poker Expert';
}

// Customize excerpt length
function wppoland_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'wppoland_excerpt_length');

// Customize excerpt more
function wppoland_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'wppoland_excerpt_more');

// Add lazy loading to images
function wppoland_add_lazy_loading($content) {
    if (is_admin() || is_feed() || is_preview()) {
        return $content;
    }
    
    $content = preg_replace('/<img(.*?)src=/', '<img$1loading="lazy" src=', $content);
    return $content;
}
add_filter('the_content', 'wppoland_add_lazy_loading');

// Add responsive image support
function wppoland_responsive_images($html, $attachment_id, $size, $icon) {
    if (is_admin()) {
        return $html;
    }
    
    $image = wp_get_attachment_image_src($attachment_id, $size);
    if (!$image) {
        return $html;
    }
    
    $width = $image[1];
    $height = $image[2];
    
    // Add width and height attributes to prevent CLS
    $html = preg_replace('/<img(.*?)>/', '<img$1 width="' . $width . '" height="' . $height . '">', $html);
    
    return $html;
}
add_filter('wp_get_attachment_image', 'wppoland_responsive_images', 10, 4);

// Optimize images
function wppoland_optimize_images() {
    // Add WebP support
    add_filter('wp_generate_attachment_metadata', 'wppoland_webp_support', 10, 2);
    
    // Add WebP to allowed mime types
    add_filter('upload_mimes', 'wppoland_add_webp_support');
    
    // Serve WebP images when supported
    add_filter('wp_get_attachment_image_src', 'wppoland_serve_webp', 10, 4);
}
add_action('init', 'wppoland_optimize_images');

// Add WebP support to WordPress
function wppoland_add_webp_support($mimes) {
    $mimes['webp'] = 'image/webp';
    return $mimes;
}

// Serve WebP images when browser supports it
function wppoland_serve_webp($image, $attachment_id, $size, $icon) {
    if (is_admin() || !$image) {
        return $image;
    }
    
    // Check if browser supports WebP
    if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false) {
        $webp_url = str_replace(array('.jpg', '.jpeg', '.png'), '.webp', $image[0]);
        
        // Check if WebP version exists
        $webp_path = str_replace(wp_upload_dir()['baseurl'], wp_upload_dir()['basedir'], $webp_url);
        if (file_exists($webp_path)) {
            $image[0] = $webp_url;
        }
    }
    
    return $image;
}

// Add WebP support
function wppoland_webp_support($metadata, $attachment_id) {
    if (!function_exists('imagewebp')) {
        return $metadata;
    }
    
    $upload_dir = wp_upload_dir();
    $file_path = get_attached_file($attachment_id);
    $file_info = pathinfo($file_path);
    
    if ($file_info['extension'] === 'jpg' || $file_info['extension'] === 'jpeg') {
        $webp_path = $file_info['dirname'] . '/' . $file_info['filename'] . '.webp';
        
        $image = imagecreatefromjpeg($file_path);
        if ($image) {
            imagewebp($image, $webp_path, 80);
            imagedestroy($image);
        }
    }
    
    return $metadata;
}

// Add performance optimizations
function wppoland_performance_optimizations() {
    // Remove unnecessary WordPress features
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Disable emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    
    // Disable embed scripts
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
}
add_action('init', 'wppoland_performance_optimizations');

// Add security headers
function wppoland_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
    }
}
add_action('send_headers', 'wppoland_security_headers');

// Customize admin bar
function wppoland_customize_admin_bar($wp_admin_bar) {
    $wp_admin_bar->remove_node('wp-logo');
    $wp_admin_bar->remove_node('about');
    $wp_admin_bar->remove_node('wporg');
    $wp_admin_bar->remove_node('documentation');
    $wp_admin_bar->remove_node('support-forums');
    $wp_admin_bar->remove_node('feedback');
}
add_action('admin_bar_menu', 'wppoland_customize_admin_bar', 999);

// Add custom post types support
function wppoland_add_post_type_support() {
    add_post_type_support('page', 'excerpt');
}
add_action('init', 'wppoland_add_post_type_support');

// Customize login page
function wppoland_customize_login() {
    wp_enqueue_style('wppoland-login', get_template_directory_uri() . '/css/login.css', array(), '1.0.0');
}
add_action('login_enqueue_scripts', 'wppoland_customize_login');

// Add custom body classes
function wppoland_body_classes($classes) {
    if (is_author()) {
        $classes[] = 'author-page';
    }
    
    if (is_home() || is_front_page()) {
        $classes[] = 'home-page';
    }
    
    return $classes;
}
add_filter('body_class', 'wppoland_body_classes');

// Add customizer CSS
function wppoland_customizer_css() {
    $css = '';
    
    // Add custom CSS from customizer
    $custom_css = get_theme_mod('custom_css');
    if ($custom_css) {
        $css .= $custom_css;
    }
    
    if ($css) {
        wp_add_inline_style('wppoland-style', $css);
    }
}
add_action('wp_enqueue_scripts', 'wppoland_customizer_css');

// Add theme support for Gutenberg
function wppoland_gutenberg_support() {
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('css/editor-style.css');
}
add_action('after_setup_theme', 'wppoland_gutenberg_support');

// Add customizer CSS field
function wppoland_add_customizer_css_field($wp_customize) {
    $wp_customize->add_section('custom_css', array(
        'title' => __('Additional CSS', 'wppoland'),
        'priority' => 200,
    ));
    
    $wp_customize->add_setting('custom_css', array(
        'default' => '',
        'sanitize_callback' => 'wp_strip_all_tags',
    ));
    
    $wp_customize->add_control('custom_css', array(
        'label' => __('Custom CSS', 'wppoland'),
        'section' => 'custom_css',
        'settings' => 'custom_css',
        'type' => 'textarea',
    ));
}
add_action('customize_register', 'wppoland_add_customizer_css_field');

// Fallback menu for header
function wppoland_fallback_menu() {
    $menu_items = array(
        'Home' => home_url('/'),
        'Bonus Offers' => '#',
        'Free Play' => '#',
        'Promotions' => '#',
        'Forum' => '#',
        'News' => get_permalink(get_option('page_for_posts')),
        'Strategy' => '#',
        'Videos' => '#',
        'Poker Tools' => '#',
        'Invite Friends' => '#',
        'Buy Status' => '#',
    );
    
    echo '<div class="header-wrapper">';
    foreach ($menu_items as $title => $url) {
        $class = 'header-item-link';
        // Add current class for News on home page, blog page, or author page
        if ($title === 'News' && (is_home() || is_author() || is_single())) {
            $class .= ' current';
        }
        echo '<div class="' . esc_attr($class) . '">';
        echo '<a href="' . esc_url($url) . '">';
        echo '<span class="header-text ExtraSmallDefault">' . esc_html($title) . '</span>';
        echo '</a>';
        echo '</div>';
    }
    echo '</div>';
}
