<?php
/**
 * Template for displaying search forms
 *
 * @package WPPoland
 * @version 1.0.0
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="search-field" class="sr-only">
        <?php _e('Search for:', 'wppoland'); ?>
    </label>
    <input type="search" 
           id="search-field" 
           class="search-field" 
           placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'wppoland'); ?>" 
           value="<?php echo get_search_query(); ?>" 
           name="s" 
           required>
    <button type="submit" class="search-submit">
        <span class="sr-only"><?php _e('Search', 'wppoland'); ?></span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
        </svg>
    </button>
</form>
