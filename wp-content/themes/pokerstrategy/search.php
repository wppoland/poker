<?php
/**
 * The template for displaying search results pages
 *
 * @package WPPoland
 * @version 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <header class="page-header">
            <h1 class="page-title">
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'wppoland'),
                    '<span>' . get_search_query() . '</span>'
                );
                ?>
            </h1>
        </header>

        <?php if (have_posts()) : ?>
            <div class="search-results">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('search-result-item'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="search-result-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('post-thumbnail', array('loading' => 'lazy')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="search-result-content">
                            <header class="entry-header">
                                <h2 class="entry-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="entry-meta">
                                    <span class="byline">
                                        by <span class="author vcard">
                                            <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                <?php echo get_the_author(); ?>
                                            </a>
                                        </span>
                                    </span>
                                    <?php if (get_post_type() === 'post') : ?>
                                        <span class="cat-links">
                                            <?php the_category(', '); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </header>
                            
                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php _e('Read More', 'wppoland'); ?>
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
            <div class="no-results">
                <h2><?php _e('Nothing Found', 'wppoland'); ?></h2>
                <p>
                    <?php
                    printf(
                        esc_html__('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'wppoland')
                    );
                    ?>
                </p>
                
                <div class="search-form-container">
                    <?php get_search_form(); ?>
                </div>
                
                <div class="search-suggestions">
                    <h3><?php _e('Search Suggestions:', 'wppoland'); ?></h3>
                    <ul>
                        <li><?php _e('Make sure all words are spelled correctly', 'wppoland'); ?></li>
                        <li><?php _e('Try different keywords', 'wppoland'); ?></li>
                        <li><?php _e('Try more general keywords', 'wppoland'); ?></li>
                        <li><?php _e('Try fewer keywords', 'wppoland'); ?></li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
.page-header {
    text-align: center;
    margin-bottom: var(--dl-layout-space-fiveunits);
    padding: var(--dl-layout-space-fiveunits) 0;
    background-color: var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-cardradius);
}

.page-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--dl-color-neutral-100);
    margin: 0;
}

.page-title span {
    color: var(--dl-color-theme-primary1);
}

.search-results {
    display: grid;
    gap: var(--dl-layout-space-threeunits);
    margin-bottom: var(--dl-layout-space-fiveunits);
}

.search-result-item {
    display: flex;
    gap: var(--dl-layout-space-unit);
    padding: var(--dl-layout-space-unit);
    background-color: var(--dl-color-neutral-1000);
    border: 1px solid var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-cardradius);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.search-result-item:hover {
    box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.search-result-thumbnail {
    width: 200px;
    height: 150px;
    flex-shrink: 0;
    border-radius: var(--dl-layout-radius-imageradius);
    overflow: hidden;
    background-color: var(--dl-color-neutral-800);
}

.search-result-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.search-result-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: var(--dl-layout-space-halfunit);
}

.entry-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--dl-color-neutral-100);
    margin: 0;
    line-height: 1.3;
}

.entry-title a {
    color: inherit;
    text-decoration: none;
}

.entry-title a:hover {
    color: var(--dl-color-theme-primary1);
}

.entry-meta {
    display: flex;
    gap: var(--dl-layout-space-unit);
    flex-wrap: wrap;
    color: var(--dl-color-neutral-300);
    font-size: 14px;
}

.entry-meta span {
    display: flex;
    align-items: center;
}

.entry-meta a {
    color: var(--dl-color-theme-primary1);
    text-decoration: none;
}

.entry-meta a:hover {
    color: var(--dl-color-theme-primary2);
}

.entry-summary {
    color: var(--dl-color-neutral-100);
    line-height: 1.6;
    flex: 1;
}

.entry-summary p {
    margin: 0;
}

.read-more {
    display: inline-block;
    padding: 8px 16px;
    background-color: var(--dl-color-theme-primary1);
    color: var(--dl-color-neutral-1000);
    text-decoration: none;
    border-radius: var(--dl-layout-radius-buttonradius);
    font-weight: 600;
    transition: background-color 0.3s ease;
    align-self: flex-start;
}

.read-more:hover {
    background-color: var(--dl-color-theme-primary2);
}

.no-results {
    text-align: center;
    padding: var(--dl-layout-space-fiveunits) 0;
}

.no-results h2 {
    font-size: 32px;
    color: var(--dl-color-neutral-100);
    margin-bottom: var(--dl-layout-space-unit);
}

.no-results p {
    font-size: 18px;
    color: var(--dl-color-neutral-300);
    margin-bottom: var(--dl-layout-space-threeunits);
    line-height: 1.6;
}

.search-form-container {
    margin-bottom: var(--dl-layout-space-fiveunits);
}

.search-form-container .search-form {
    display: flex;
    gap: 10px;
    max-width: 500px;
    margin: 0 auto;
}

.search-form-container .search-field {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-inputradius);
    font-size: 16px;
    background-color: var(--dl-color-neutral-1000);
    color: var(--dl-color-neutral-100);
}

.search-form-container .search-field:focus {
    outline: none;
    border-color: var(--dl-color-theme-primary1);
}

.search-form-container .search-submit {
    padding: 12px 24px;
    background-color: var(--dl-color-theme-primary1);
    color: var(--dl-color-neutral-1000);
    border: none;
    border-radius: var(--dl-layout-radius-buttonradius);
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.search-form-container .search-submit:hover {
    background-color: var(--dl-color-theme-primary2);
}

.search-suggestions {
    text-align: left;
    max-width: 600px;
    margin: 0 auto;
}

.search-suggestions h3 {
    font-size: 20px;
    color: var(--dl-color-neutral-100);
    margin-bottom: var(--dl-layout-space-unit);
}

.search-suggestions ul {
    list-style: none;
    padding: 0;
}

.search-suggestions li {
    padding: 8px 0;
    color: var(--dl-color-neutral-300);
    position: relative;
    padding-left: 20px;
}

.search-suggestions li:before {
    content: '•';
    color: var(--dl-color-theme-primary1);
    position: absolute;
    left: 0;
}

@media (max-width: 768px) {
    .search-result-item {
        flex-direction: column;
    }
    
    .search-result-thumbnail {
        width: 100%;
        height: 200px;
    }
    
    .search-form-container .search-form {
        flex-direction: column;
    }
    
    .page-title {
        font-size: 28px;
    }
}
</style>

<?php get_footer(); ?>
