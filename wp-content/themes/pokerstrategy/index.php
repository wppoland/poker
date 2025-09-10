<?php
/**
 * The main template file
 *
 * @package WPPoland
 * @version 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="posts-container">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('post-thumbnail', array('loading' => 'lazy')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <header class="entry-header">
                                <h2 class="post-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </header>
                            
                            <div class="entry-meta">
                                <span class="byline">
                                    by <span class="author vcard">
                                        <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                            <?php echo get_the_author(); ?>
                                        </a>
                                    </span>
                                </span>
                            </div>
                            
                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    Read More
                                </a>
                            </footer>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <?php
            // Custom pagination
            $current_page = max(1, get_query_var('paged'));
            $total_pages = $wp_query->max_num_pages;
            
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
            
        <?php else : ?>
            <div class="no-posts">
                <h2><?php _e('Nothing Found', 'wppoland'); ?></h2>
                <p><?php _e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'wppoland'); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
