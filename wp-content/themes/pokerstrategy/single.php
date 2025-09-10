<?php
/**
 * The template for displaying all single posts
 *
 * @package WPPoland
 * @version 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    
                    <div class="entry-meta">
                        <span class="byline">
                            by <span class="author vcard">
                                <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                    <?php echo get_the_author(); ?>
                                </a>
                            </span>
                        </span>
                        <?php if (has_category()) : ?>
                            <span class="cat-links">
                                <?php the_category(', '); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="entry-thumbnail">
                        <?php the_post_thumbnail('large', array('loading' => 'lazy')); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'wppoland'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php if (has_tag()) : ?>
                        <div class="tag-links">
                            <span class="tags-title"><?php _e('Tags:', 'wppoland'); ?></span>
                            <?php the_tags('', ', ', ''); ?>
                        </div>
                    <?php endif; ?>
                </footer>
            </article>

            <?php
            // Author bio
            if (get_the_author_meta('description')) :
            ?>
                <div class="author-bio">
                    <div class="author-bio-content">
                        <div class="author-bio-avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                        </div>
                        <div class="author-bio-text">
                            <h3 class="author-bio-title">
                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                    <?php echo get_the_author(); ?>
                                </a>
                            </h3>
                            <p><?php the_author_meta('description'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            // Post navigation
            the_post_navigation(array(
                'prev_text' => '<span class="nav-subtitle">' . __('Previous:', 'wppoland') . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . __('Next:', 'wppoland') . '</span> <span class="nav-title">%title</span>',
            ));
            ?>

            <?php
            // If comments are open or we have at least one comment, load up the comment template.
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>
    </div>
</main>

<style>
.single-post {
    max-width: 800px;
    margin: 0 auto;
    padding: var(--dl-layout-space-fiveunits) 0;
}

.entry-header {
    margin-bottom: var(--dl-layout-space-threeunits);
    text-align: center;
}

.entry-title {
    font-size: 48px;
    font-weight: 700;
    color: var(--dl-color-neutral-100);
    margin-bottom: var(--dl-layout-space-unit);
    line-height: 1.2;
}

.entry-meta {
    display: flex;
    justify-content: center;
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

.entry-thumbnail {
    margin-bottom: var(--dl-layout-space-threeunits);
    border-radius: var(--dl-layout-radius-cardradius);
    overflow: hidden;
}

.entry-thumbnail img {
    width: 100%;
    height: auto;
    display: block;
}

.entry-content {
    font-size: 18px;
    line-height: 1.8;
    color: var(--dl-color-neutral-100);
    margin-bottom: var(--dl-layout-space-fiveunits);
}

.entry-content h2,
.entry-content h3,
.entry-content h4,
.entry-content h5,
.entry-content h6 {
    margin-top: var(--dl-layout-space-fourunits);
    margin-bottom: var(--dl-layout-space-unit);
    color: var(--dl-color-neutral-100);
}

.entry-content p {
    margin-bottom: var(--dl-layout-space-unit);
}

.entry-content ul,
.entry-content ol {
    margin-bottom: var(--dl-layout-space-unit);
    padding-left: var(--dl-layout-space-threeunits);
}

.entry-content li {
    margin-bottom: 8px;
}

.entry-content blockquote {
    border-left: 4px solid var(--dl-color-theme-primary1);
    padding-left: var(--dl-layout-space-unit);
    margin: var(--dl-layout-space-threeunits) 0;
    font-style: italic;
    color: var(--dl-color-neutral-300);
}

.entry-content img {
    max-width: 100%;
    height: auto;
    border-radius: var(--dl-layout-radius-imageradius);
}

.entry-content a {
    color: var(--dl-color-theme-primary1);
    text-decoration: underline;
}

.entry-content a:hover {
    color: var(--dl-color-theme-primary2);
}

.page-links {
    margin: var(--dl-layout-space-threeunits) 0;
    text-align: center;
}

.page-links a {
    display: inline-block;
    padding: 8px 16px;
    margin: 0 4px;
    background-color: var(--dl-color-neutral-800);
    color: var(--dl-color-neutral-100);
    text-decoration: none;
    border-radius: var(--dl-layout-radius-radius4);
    transition: background-color 0.3s ease;
}

.page-links a:hover {
    background-color: var(--dl-color-theme-primary1);
}

.entry-footer {
    margin-top: var(--dl-layout-space-fiveunits);
    padding-top: var(--dl-layout-space-threeunits);
    border-top: 1px solid var(--dl-color-neutral-800);
}

.tag-links {
    display: flex;
    align-items: center;
    gap: var(--dl-layout-space-halfunit);
    flex-wrap: wrap;
}

.tags-title {
    font-weight: 600;
    color: var(--dl-color-neutral-100);
}

.tag-links a {
    display: inline-block;
    padding: 4px 12px;
    background-color: var(--dl-color-neutral-800);
    color: var(--dl-color-neutral-100);
    text-decoration: none;
    border-radius: var(--dl-layout-radius-radius4);
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.tag-links a:hover {
    background-color: var(--dl-color-theme-primary1);
}

.author-bio {
    margin: var(--dl-layout-space-fiveunits) 0;
    padding: var(--dl-layout-space-threeunits);
    background-color: var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-cardradius);
}

.author-bio-content {
    display: flex;
    gap: var(--dl-layout-space-unit);
    align-items: flex-start;
}

.author-bio-avatar {
    flex-shrink: 0;
}

.author-bio-avatar img {
    border-radius: 50%;
}

.author-bio-title {
    margin-bottom: var(--dl-layout-space-halfunit);
    font-size: 20px;
}

.author-bio-title a {
    color: var(--dl-color-neutral-100);
    text-decoration: none;
}

.author-bio-title a:hover {
    color: var(--dl-color-theme-primary1);
}

.author-bio-text p {
    margin: 0;
    color: var(--dl-color-neutral-300);
    line-height: 1.6;
}

.post-navigation {
    margin: var(--dl-layout-space-fiveunits) 0;
}

.post-navigation .nav-links {
    display: flex;
    justify-content: space-between;
    gap: var(--dl-layout-space-unit);
}

.post-navigation .nav-previous,
.post-navigation .nav-next {
    flex: 1;
    max-width: 45%;
}

.post-navigation a {
    display: block;
    padding: var(--dl-layout-space-unit);
    background-color: var(--dl-color-neutral-800);
    color: var(--dl-color-neutral-100);
    text-decoration: none;
    border-radius: var(--dl-layout-radius-cardradius);
    transition: background-color 0.3s ease;
}

.post-navigation a:hover {
    background-color: var(--dl-color-theme-primary1);
}

.nav-subtitle {
    display: block;
    font-size: 14px;
    color: var(--dl-color-neutral-300);
    margin-bottom: 4px;
}

.nav-title {
    display: block;
    font-weight: 600;
}

@media (max-width: 768px) {
    .entry-title {
        font-size: 32px;
    }
    
    .entry-meta {
        flex-direction: column;
        align-items: center;
    }
    
    .author-bio-content {
        flex-direction: column;
        text-align: center;
    }
    
    .post-navigation .nav-links {
        flex-direction: column;
    }
    
    .post-navigation .nav-previous,
    .post-navigation .nav-next {
        max-width: 100%;
    }
}
</style>

<?php get_footer(); ?>
