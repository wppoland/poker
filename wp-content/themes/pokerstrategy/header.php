<?php
/**
 * The header for our theme
 *
 * @package WPPoland
 * @version 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link sr-only" href="#main"><?php _e('Skip to content', 'wppoland'); ?></a>

    <header id="masthead" class="site-header">
        <!-- Desktop Header -->
        <div class="header-container desktop-header">
            <div class="header-header">
                <div class="header-nav">
                    <div class="header-frame10975">
                        <div class="header-logo">
                            <?php
                            if (has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                echo '<a href="' . esc_url(home_url('/')) . '" rel="home">';
                                echo '<img src="' . get_template_directory_uri() . '/public/image1i191-qq5r-200h.png" alt="' . get_bloginfo('name') . '" class="header-image1">';
                                echo '</a>';
                            }
                            ?>
                        </div>
                        
                        <div class="header-frame11479">
                            <div class="header-login-section">
                                <div class="header-notification">
                                    <div class="notification-icon">
                                        <span class="notification-count">10</span>
                                    </div>
                                </div>
                                <div class="header-login-form">
                                    <div class="login-fields">
                                        <input type="text" placeholder="Username" class="login-field">
                                        <input type="password" placeholder="Password" class="login-field">
                                        <button class="login-button">Login</button>
                                    </div>
                                    <div class="login-links">
                                        <a href="#" class="login-link">Register</a>
                                        <a href="#" class="login-link">Have you forgotten your password?</a>
                                        <a href="#" class="login-link">Help</a>
                                        <label class="login-checkbox">
                                            <input type="checkbox"> Save login
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="header-navigation">
                    <div class="header-background2"></div>
                    <div class="header-list">
                        <div class="header-wrapper">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'menu_class' => 'header-menu',
                                'container' => false,
                                'fallback_cb' => 'wppoland_fallback_menu',
                            ));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Header -->
        <div class="mobile-header">
            <div class="mobile-header-content">
                <!-- Mobile Logo -->
                <div class="mobile-logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <img src="<?php echo get_template_directory_uri(); ?>/public/logomobile.svg" alt="<?php bloginfo('name'); ?>" class="mobile-logo-img">
                    </a>
                </div>

                <!-- Notification Area -->
                <div class="mobile-notification-area">
                    <div class="header-notification">
                        <div class="notification-icon">
                            <span class="notification-count">10</span>
                        </div>
                    </div>
                </div>

                <!-- Circular Button -->
                <div class="mobile-action-button">
                    <button class="circular-button">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 4L10 8L6 12" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>

                <!-- Hamburger Menu -->
                <div class="mobile-menu-toggle">
                    <button class="hamburger-button" id="mobile-menu-toggle">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu-overlay" id="mobile-menu-overlay">
            <div class="mobile-menu-content">
                <div class="mobile-menu-header">
                    <div class="mobile-menu-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/public/logomobile.svg" alt="<?php bloginfo('name'); ?>" class="mobile-menu-logo-img">
                    </div>
                    <button class="mobile-menu-close" id="mobile-menu-close">
                        <span class="close-line"></span>
                        <span class="close-line"></span>
                    </button>
                </div>
                <nav class="mobile-menu-nav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class' => 'mobile-menu-list',
                        'container' => false,
                        'fallback_cb' => 'wppoland_fallback_menu',
                    ));
                    ?>
                </nav>
            </div>
        </div>
    </header>

    <div id="content" class="site-content">
