<?php
/**
 * The template for displaying author pages
 *
 * @package WPPoland
 * @version 1.0.0
 */

get_header();

// Get the author data
$author_id = get_the_author_meta('ID');
$author_name = get_the_author_meta('display_name', $author_id);
$author_title = wppoland_get_author_title($author_id);
$author_bio = wppoland_get_author_bio($author_id);
$author_profile_picture = wppoland_get_author_profile_picture($author_id);
$social_links = wppoland_get_author_social_links();

// Get author posts
$author_posts = new WP_Query(array(
    'author' => $author_id,
    'posts_per_page' => 10,
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
));
?>

<main id="main" class="site-main">
    <div class="author-page-container">
        <div class="author-page-padding">
            <div class="author-page-content">
                <div class="author-section">
                    <div class="author-frame11">
                        <div class="author-frame11496">
                            <div class="author-frame11494">
                                <div class="author-figure">
                                    <div class="author-image-container">
                                        <?php
                                        $author_avatar_id = get_post_meta(get_the_ID(), 'author_profile_picture', true);
                                        if ($author_avatar_id) {
                                            echo wp_get_attachment_image($author_avatar_id, 'author-thumbnail', false, array(
                                                'class' => 'author-image lazy-load',
                                                'loading' => 'lazy',
                                                'alt' => esc_attr($author_name),
                                                'onerror' => "this.style.display='none'; this.nextElementSibling.style.display='block';"
                                            ));
                                        } else {
                                            echo '<img src="' . esc_url($author_profile_picture) . '" 
                                                 alt="' . esc_attr($author_name) . '" 
                                                 class="author-image lazy-load"
                                                 loading="lazy"
                                                 width="177" height="177"
                                                 onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';"
                                            >';
                                        }
                                        ?>
                                        <div class="author-image-placeholder" style="display: none;">
                                            <span class="sr-only"><?php echo esc_html($author_name); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="author-frame1">
                                    <div class="author-frame11497">
                                        <h1 class="author-name"><?php echo esc_html($author_name); ?></h1>
                                        <p class="author-title"><?php echo esc_html($author_title); ?></p>
                                    </div>
                                    
                                    <?php if (!empty($social_links)) : ?>
                                        <div class="author-social">
                                            <?php foreach ($social_links as $network => $url) : ?>
                                                <a href="<?php echo esc_url($url); ?>" 
                                                   class="social-link <?php echo esc_attr($network); ?>" 
                                                   target="_blank" 
                                                   rel="noopener noreferrer"
                                                   aria-label="<?php echo esc_attr(sprintf(__('Follow %s on %s', 'wppoland'), $author_name, ucfirst($network))); ?>">
                                                    <?php
                                                    $icon_file = '';
                                                    switch ($network) {
                                                        case 'facebook':
                                                            $icon_file = 'fb.svg';
                                                            break;
                                                        case 'twitter':
                                                            $icon_file = 'x.svg';
                                                            break;
                                                        case 'youtube':
                                                            $icon_file = 'youtube3396-ga8.svg';
                                                            break;
                                                        case 'instagram':
                                                            $icon_file = 'vectori339-ti48.svg';
                                                            break;
                                                        case 'linkedin':
                                                            $icon_file = 'linkedin.svg';
                                                            break;
                                                        default:
                                                            // Fallback to generic icon for other networks
                                                            $icon_file = 'iconi339-0vr.svg';
                                                            break;
                                                    }
                                                    ?>
                                                    <?php
                                                    // Unified inline SVG approach for all social media icons
                                                    switch ($network) {
                                                        case 'facebook':
                                                            echo '<svg width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="social-icon">
                                                                <path d="M8.72314 9L9.16752 6.10437H6.38908V4.22531C6.38908 3.43313 6.77721 2.66094 8.02158 2.66094H9.28471V0.195625C9.28471 0.195625 8.13846 0 7.04252 0C4.75439 0 3.25877 1.38688 3.25877 3.8975V6.10437H0.715332V9H3.25877V16H6.38908V9H8.72314Z" fill="white"/>
                                                            </svg>';
                                                            break;
                                                        case 'twitter':
                                                            echo '<svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="social-icon">
                                                                <path d="M4.57495 1.021L7.07593 4.32764L7.41772 4.77881L7.79077 4.35303L10.7058 1.021H11.3328L7.95483 4.88232L7.70776 5.16455L7.93433 5.46338L12.1355 11.019H9.56226L6.78101 7.38232L6.43921 6.93506L6.06812 7.35889L2.86499 11.019H2.23706L5.89624 6.83643L6.14526 6.55225L5.91577 6.25244L1.91479 1.021H4.57495ZM2.77905 1.89111L9.48022 10.6509L9.6189 10.8325H11.7996L11.241 10.0933L4.61499 1.33252L4.47632 1.1499H2.21265L2.77905 1.89111Z" fill="white" stroke="white" stroke-width="0.921856"/>
                                                            </svg>';
                                                            break;
                                                        case 'youtube':
                                                            echo '<svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="social-icon">
                                                                <path d="M15.2682 2.33572C15.0937 1.67878 14.5797 1.16139 13.927 0.985804C12.7439 0.666748 7.99999 0.666748 7.99999 0.666748C7.99999 0.666748 3.2561 0.666748 2.07302 0.985804C1.42032 1.16141 0.906267 1.67878 0.731795 2.33572C0.414795 3.52647 0.414795 6.01086 0.414795 6.01086C0.414795 6.01086 0.414795 8.49525 0.731795 9.686C0.906267 10.3429 1.42032 10.8388 2.07302 11.0144C3.2561 11.3334 7.99999 11.3334 7.99999 11.3334C7.99999 11.3334 12.7439 11.3334 13.927 11.0144C14.5797 10.8388 15.0937 10.3429 15.2682 9.686C15.5852 8.49525 15.5852 6.01086 15.5852 6.01086C15.5852 6.01086 15.5852 3.52647 15.2682 2.33572ZM6.44846 8.2665V3.75522L10.4134 6.01091L6.44846 8.2665Z" fill="white"/>
                                                            </svg>';
                                                            break;
                                                        case 'instagram':
                                                            echo '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="social-icon">
                                                                <path d="M13.3586 4.37783C13.3515 3.84039 13.2507 3.30829 13.0608 2.80533C12.8961 2.38109 12.6447 1.9958 12.3224 1.67409C12.0002 1.35237 11.6142 1.1013 11.1893 0.93692C10.692 0.750545 10.1666 0.649769 9.63548 0.638882C8.9517 0.608369 8.7349 0.599854 6.99914 0.599854C5.26338 0.599854 5.0409 0.599854 4.36209 0.638882C3.83124 0.649849 3.3061 0.750624 2.809 0.93692C2.38399 1.10119 1.998 1.35222 1.67574 1.67395C1.35347 1.99568 1.10202 2.38102 0.937481 2.80533C0.750422 3.30144 0.649697 3.82583 0.639658 4.35584C0.609094 5.03919 0.599854 5.25563 0.599854 6.9885C0.599854 8.72138 0.599854 8.94277 0.639658 9.62116C0.65032 10.152 0.750542 10.6757 0.937481 11.1731C1.1023 11.5973 1.35393 11.9825 1.67631 12.3041C1.99868 12.6256 2.38471 12.8766 2.80972 13.0408C3.30545 13.2347 3.83068 13.3426 4.3628 13.3601C5.0473 13.3906 5.26409 13.3999 6.99985 13.3999C8.73562 13.3999 8.95809 13.3999 9.6369 13.3601C10.168 13.3497 10.6934 13.2491 11.1907 13.0628C11.6155 12.8982 12.0014 12.6471 12.3236 12.3254C12.6458 12.0037 12.8974 11.6185 13.0622 11.1944C13.2492 10.6976 13.3494 10.174 13.36 9.64245C13.3906 8.95981 13.3999 8.74337 13.3999 7.00979C13.3984 5.27691 13.3984 5.05693 13.3586 4.37783V4.37783ZM6.99488 10.2655C5.17951 10.2655 3.70887 8.7973 3.70887 6.98495C3.70887 5.1726 5.17951 3.70441 6.99488 3.70441C7.86638 3.70441 8.70219 4.05004 9.31843 4.66526C9.93468 5.28048 10.2809 6.1149 10.2809 6.98495C10.2809 7.85501 9.93468 8.68942 9.31843 9.30464C8.70219 9.91987 7.86638 10.2655 6.99488 10.2655V10.2655ZM10.4117 4.34803C10.311 4.34812 10.2113 4.3284 10.1183 4.28999C10.0253 4.25158 9.94082 4.19524 9.86965 4.12419C9.79848 4.05313 9.74204 3.96877 9.70357 3.87592C9.66509 3.78306 9.64534 3.68355 9.64543 3.58307C9.64543 3.48266 9.66524 3.38323 9.70373 3.29046C9.74222 3.1977 9.79864 3.11341 9.86976 3.04241C9.94087 2.97141 10.0253 2.91509 10.1182 2.87666C10.2111 2.83824 10.3107 2.81846 10.4113 2.81846C10.5119 2.81846 10.6115 2.83824 10.7044 2.87666C10.7973 2.91509 10.8818 2.97141 10.9529 3.04241C11.024 3.11341 11.0804 3.1977 11.1189 3.29046C11.1574 3.38323 11.1772 3.48266 11.1772 3.58307C11.1772 4.006 10.8346 4.34803 10.4117 4.34803Z" fill="white"/>
                                                                <path d="M6.98448 9.11618C8.16139 9.11618 9.11545 8.16212 9.11545 6.98522C9.11545 5.80832 8.16139 4.85425 6.98448 4.85425C5.80758 4.85425 4.85352 5.80832 4.85352 6.98522C4.85352 8.16212 5.80758 9.11618 6.98448 9.11618Z" fill="white"/>
                                                            </svg>';
                                                            break;
                                                        case 'linkedin':
                                                            echo '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="social-icon">
                                                                <path d="M3.13375 13.9999H0.23125V4.65306H3.13375V13.9999ZM1.68094 3.37806C0.752813 3.37806 0 2.60931 0 1.68118C6.64312e-09 1.23537 0.177098 0.807816 0.492335 0.492579C0.807572 0.177342 1.23513 0.000244141 1.68094 0.000244141C2.12675 0.000244141 2.5543 0.177342 2.86954 0.492579C3.18478 0.807816 3.36188 1.23537 3.36188 1.68118C3.36188 2.60931 2.60875 3.37806 1.68094 3.37806ZM13.9969 13.9999H11.1006V9.44993C11.1006 8.36556 11.0787 6.97493 9.59156 6.97493C8.0825 6.97493 7.85125 8.15306 7.85125 9.37181V13.9999H4.95188V4.65306H7.73562V5.92806H7.77625C8.16375 5.19368 9.11031 4.41868 10.5225 4.41868C13.46 4.41868 14 6.35306 14 8.86556V13.9999H13.9969Z" fill="white"/>
                                                            </svg>';
                                                            break;
                                                        default:
                                                            echo '<img src="' . get_template_directory_uri() . '/public/' . $icon_file . '" alt="' . esc_attr(ucfirst($network)) . '" class="social-icon">';
                                                            break;
                                                    }
                                                    ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($author_bio) : ?>
                                <div class="author-about">
                                    <h2 class="author-about-title"><?php printf(__('About %s', 'wppoland'), $author_name); ?></h2>
                <div class="author-about-text">
                    <span class="author-bio-content"><?php echo wp_kses_post($author_bio); ?></span>
                    <?php 
                    // Only show expand button if bio is long enough
                    $bio_words = explode(' ', $author_bio);
                    if (count($bio_words) > 30) : 
                    ?>
                        <button class="expand-button" id="expand-bio-btn">Expand</button>
                    <?php endif; ?>
                </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($author_posts->have_posts()) : ?>
                            <div class="author-posts-section">
                                <h2 class="author-posts-title">
                                    <?php printf(__('Latest Posts from %s', 'wppoland'), $author_name); ?>
                                </h2>
                                
                                <div class="posts-grid">
                                    <?php while ($author_posts->have_posts()) : $author_posts->the_post(); ?>
                                        <div class="post-item">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <div class="post-thumbnail">
                                                    <a href="<?php the_permalink(); ?>">
                                                        <?php the_post_thumbnail('post-thumbnail', array('loading' => 'lazy', 'width' => '120', 'height' => '80')); ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="post-content">
                                                <h3 class="post-title">
                                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h3>
                                                <div class="post-excerpt">
                                                    <?php the_excerpt(); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                                
                                <?php
                                // Custom pagination for author posts
                                $current_page = max(1, get_query_var('paged'));
                                $total_pages = $author_posts->max_num_pages;
                                
                                if ($total_pages > 1) :
                                ?>
                                    <div class="pagination">
                                        <?php
                                        // Show page numbers 1, 2, 3
                                        for ($i = 1; $i <= min(3, $total_pages); $i++) :
                                            $is_current = ($i == $current_page);
                                        ?>
                                            <a href="<?php echo esc_url(get_pagenum_link($i)); ?>" 
                                               class="page-numbers <?php echo $is_current ? 'current' : ''; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        <?php endfor; ?>
                                        
                                        <?php if ($current_page < $total_pages) : ?>
                                            <a href="<?php echo esc_url(get_pagenum_link($current_page + 1)); ?>" 
                                               class="page-numbers next">></a>
                                        <?php endif; ?>
                                        
                                        <a href="<?php echo esc_url(get_pagenum_link($total_pages)); ?>" 
                                           class="page-numbers last">Last (<?php echo $total_pages; ?>)</a>
                                        
                                        <a href="<?php echo esc_url(get_pagenum_link($total_pages)); ?>" 
                                           class="page-numbers last">>></a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php wp_reset_postdata(); ?>
                    </div>
                </div>
                
                <div class="author-sidebar">
                    <div class="sidebar-section">
                        <h3 class="sidebar-title"><?php _e('Latest News', 'wppoland'); ?></h3>
                        <ul class="sidebar-list">
                            <?php
                            $latest_posts = new WP_Query(array(
                                'posts_per_page' => 5,
                                'post__not_in' => $author_posts->posts ? wp_list_pluck($author_posts->posts, 'ID') : array(),
                            ));
                            
                            if ($latest_posts->have_posts()) :
                                while ($latest_posts->have_posts()) : $latest_posts->the_post();
                            ?>
                                <li class="sidebar-item">
                                    <a href="<?php the_permalink(); ?>" class="sidebar-link">
                                        <div class="sidebar-thumbnail">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('sidebar-thumbnail', array('loading' => 'lazy', 'alt' => get_the_title(), 'width' => '60', 'height' => '40')); ?>
                                            <?php else : ?>
                                                <div class="sidebar-thumbnail-placeholder">
                                                    <span class="sidebar-thumbnail-text"><?php echo strtoupper(substr(get_the_title(), 0, 1)); ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="sidebar-content">
                                            <h4 class="sidebar-post-title"><?php the_title(); ?></h4>
                                        </div>
                                    </a>
                                </li>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="sidebar-link">
                            <span class="sidebar-show-all"><?php _e('Show all news', 'wppoland'); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
