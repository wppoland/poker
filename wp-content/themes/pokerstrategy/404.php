<?php
/**
 * The template for displaying 404 pages
 *
 * @package WPPoland
 * @version 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <div class="error-404">
            <div class="error-content">
                <h1 class="error-title"><?php _e('404', 'wppoland'); ?></h1>
                <h2 class="error-subtitle"><?php _e('Page Not Found', 'wppoland'); ?></h2>
                <p class="error-description">
                    <?php _e('Sorry, the page you are looking for could not be found. It might have been moved, deleted, or you entered the wrong URL.', 'wppoland'); ?>
                </p>
                
                <div class="error-actions">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        <?php _e('Go Home', 'wppoland'); ?>
                    </a>
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        <?php _e('Go Back', 'wppoland'); ?>
                    </a>
                </div>
                
                <div class="error-search">
                    <h3><?php _e('Search for something else:', 'wppoland'); ?></h3>
                    <?php get_search_form(); ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.error-404 {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    text-align: center;
    padding: var(--dl-layout-space-fiveunits) 0;
}

.error-content {
    max-width: 600px;
    margin: 0 auto;
}

.error-title {
    font-size: 120px;
    font-weight: 800;
    color: var(--dl-color-theme-primary1);
    margin: 0;
    line-height: 1;
}

.error-subtitle {
    font-size: 32px;
    font-weight: 700;
    color: var(--dl-color-neutral-100);
    margin: 20px 0;
}

.error-description {
    font-size: 18px;
    color: var(--dl-color-neutral-100);
    margin-bottom: 40px;
    line-height: 1.6;
}

.error-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: var(--dl-layout-radius-buttonradius);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: var(--dl-color-theme-primary1);
    color: var(--dl-color-neutral-1000);
    border: 2px solid var(--dl-color-theme-primary1);
}

.btn-primary:hover {
    background-color: var(--dl-color-theme-primary2);
    border-color: var(--dl-color-theme-primary2);
    transform: translateY(-2px);
}

.btn-secondary {
    background-color: transparent;
    color: var(--dl-color-neutral-100);
    border: 2px solid var(--dl-color-neutral-100);
}

.btn-secondary:hover {
    background-color: var(--dl-color-neutral-100);
    color: var(--dl-color-neutral-1000);
}

.error-search {
    margin-top: 40px;
}

.error-search h3 {
    font-size: 20px;
    color: var(--dl-color-neutral-100);
    margin-bottom: 20px;
}

.error-search .search-form {
    display: flex;
    gap: 10px;
    max-width: 400px;
    margin: 0 auto;
}

.error-search .search-field {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-inputradius);
    font-size: 16px;
}

.error-search .search-submit {
    padding: 12px 24px;
    background-color: var(--dl-color-theme-primary1);
    color: var(--dl-color-neutral-1000);
    border: none;
    border-radius: var(--dl-layout-radius-buttonradius);
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.error-search .search-submit:hover {
    background-color: var(--dl-color-theme-primary2);
}

@media (max-width: 768px) {
    .error-title {
        font-size: 80px;
    }
    
    .error-subtitle {
        font-size: 24px;
    }
    
    .error-description {
        font-size: 16px;
    }
    
    .error-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .error-search .search-form {
        flex-direction: column;
    }
}
</style>

<?php get_footer(); ?>
