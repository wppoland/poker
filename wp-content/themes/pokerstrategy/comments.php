<?php
/**
 * The template for displaying comments
 *
 * @package WPPoland
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// If the current post is protected by a password and the visitor hasn't entered the password, return early
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            if ('1' === $comments_number) {
                printf(
                    esc_html__('One thought on &ldquo;%1$s&rdquo;', 'wppoland'),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    esc_html(_nx(
                        '%1$s thought on &ldquo;%2$s&rdquo;',
                        '%1$s thoughts on &ldquo;%2$s&rdquo;',
                        $comments_number,
                        'comments title',
                        'wppoland'
                    )),
                    number_format_i18n($comments_number),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'callback'   => 'wppoland_comment_callback',
            ));
            ?>
        </ol>

        <?php
        // Are there comments to navigate through?
        if (get_comment_pages_count() > 1 && get_option('page_comments')) :
        ?>
            <nav class="comment-navigation" role="navigation">
                <h2 class="sr-only"><?php _e('Comment navigation', 'wppoland'); ?></h2>
                <div class="nav-links">
                    <div class="nav-previous">
                        <?php previous_comments_link(__('Older Comments', 'wppoland')); ?>
                    </div>
                    <div class="nav-next">
                        <?php next_comments_link(__('Newer Comments', 'wppoland')); ?>
                    </div>
                </div>
            </nav>
        <?php endif; ?>

    <?php endif; ?>

    <?php
    // If comments are closed and there are comments, let's leave a little note
    if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
    ?>
        <p class="no-comments"><?php _e('Comments are closed.', 'wppoland'); ?></p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply'          => __('Leave a Comment', 'wppoland'),
        'title_reply_to'       => __('Leave a Reply to %s', 'wppoland'),
        'cancel_reply_link'    => __('Cancel Reply', 'wppoland'),
        'label_submit'         => __('Post Comment', 'wppoland'),
        'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . _x('Comment', 'noun', 'wppoland') . '</label><textarea id="comment" name="comment" cols="45" rows="8" required></textarea></p>',
        'must_log_in'          => '<p class="must-log-in">' . sprintf(
            __('You must be <a href="%s">logged in</a> to post a comment.', 'wppoland'),
            wp_login_url(apply_filters('the_permalink', get_permalink()))
        ) . '</p>',
        'logged_in_as'         => '<p class="logged-in-as">' . sprintf(
            __('Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>', 'wppoland'),
            get_edit_user_link(),
            $user_identity,
            wp_logout_url(apply_filters('the_permalink', get_permalink()))
        ) . '</p>',
    ));
    ?>
</div>

<style>
.comments-area {
    margin-top: var(--dl-layout-space-fiveunits);
    padding-top: var(--dl-layout-space-fiveunits);
    border-top: 1px solid var(--dl-color-neutral-800);
}

.comments-title {
    font-size: 28px;
    font-weight: 700;
    color: var(--dl-color-neutral-100);
    margin-bottom: var(--dl-layout-space-threeunits);
}

.comment-list {
    list-style: none;
    padding: 0;
    margin: 0 0 var(--dl-layout-space-threeunits) 0;
}

.comment {
    margin-bottom: var(--dl-layout-space-threeunits);
    padding: var(--dl-layout-space-unit);
    background-color: var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-cardradius);
}

.comment-body {
    display: flex;
    gap: var(--dl-layout-space-unit);
}

.comment-avatar {
    flex-shrink: 0;
}

.comment-avatar img {
    border-radius: 50%;
}

.comment-content {
    flex: 1;
}

.comment-meta {
    margin-bottom: var(--dl-layout-space-halfunit);
}

.comment-author {
    font-weight: 600;
    color: var(--dl-color-neutral-100);
    margin-right: var(--dl-layout-space-halfunit);
}

.comment-author a {
    color: inherit;
    text-decoration: none;
}

.comment-author a:hover {
    color: var(--dl-color-theme-primary1);
}

.comment-metadata {
    font-size: 14px;
    color: var(--dl-color-neutral-300);
}

.comment-metadata a {
    color: inherit;
    text-decoration: none;
}

.comment-metadata a:hover {
    color: var(--dl-color-theme-primary1);
}

.comment-text {
    color: var(--dl-color-neutral-100);
    line-height: 1.6;
}

.comment-text p {
    margin: 0 0 var(--dl-layout-space-halfunit) 0;
}

.comment-reply-link {
    display: inline-block;
    padding: 4px 12px;
    background-color: var(--dl-color-theme-primary1);
    color: var(--dl-color-neutral-1000);
    text-decoration: none;
    border-radius: var(--dl-layout-radius-radius4);
    font-size: 14px;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.comment-reply-link:hover {
    background-color: var(--dl-color-theme-primary2);
}

.children {
    margin-left: var(--dl-layout-space-threeunits);
    margin-top: var(--dl-layout-space-unit);
}

.comment-navigation {
    margin: var(--dl-layout-space-threeunits) 0;
}

.nav-links {
    display: flex;
    justify-content: space-between;
    gap: var(--dl-layout-space-unit);
}

.nav-previous a,
.nav-next a {
    display: inline-block;
    padding: 8px 16px;
    background-color: var(--dl-color-neutral-800);
    color: var(--dl-color-neutral-100);
    text-decoration: none;
    border-radius: var(--dl-layout-radius-radius4);
    transition: background-color 0.3s ease;
}

.nav-previous a:hover,
.nav-next a:hover {
    background-color: var(--dl-color-theme-primary1);
}

.no-comments {
    text-align: center;
    padding: var(--dl-layout-space-threeunits);
    background-color: var(--dl-color-neutral-800);
    border-radius: var(--dl-layout-radius-cardradius);
    color: var(--dl-color-neutral-300);
}

.comment-form {
    background-color: var(--dl-color-neutral-800);
    padding: var(--dl-layout-space-threeunits);
    border-radius: var(--dl-layout-radius-cardradius);
}

.comment-form h3 {
    margin-top: 0;
    margin-bottom: var(--dl-layout-space-unit);
    color: var(--dl-color-neutral-100);
}

.comment-form p {
    margin-bottom: var(--dl-layout-space-unit);
}

.comment-form label {
    display: block;
    margin-bottom: 4px;
    font-weight: 600;
    color: var(--dl-color-neutral-100);
}

.comment-form input[type="text"],
.comment-form input[type="email"],
.comment-form input[type="url"],
.comment-form textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid var(--dl-color-neutral-700);
    border-radius: var(--dl-layout-radius-inputradius);
    background-color: var(--dl-color-neutral-1000);
    color: var(--dl-color-neutral-100);
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.comment-form input[type="text"]:focus,
.comment-form input[type="email"]:focus,
.comment-form input[type="url"]:focus,
.comment-form textarea:focus {
    outline: none;
    border-color: var(--dl-color-theme-primary1);
}

.comment-form textarea {
    resize: vertical;
    min-height: 120px;
}

.comment-form .form-submit {
    margin-top: var(--dl-layout-space-unit);
}

.comment-form #submit {
    padding: 12px 24px;
    background-color: var(--dl-color-theme-primary1);
    color: var(--dl-color-neutral-1000);
    border: none;
    border-radius: var(--dl-layout-radius-buttonradius);
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.comment-form #submit:hover {
    background-color: var(--dl-color-theme-primary2);
}

.must-log-in,
.logged-in-as {
    background-color: var(--dl-color-neutral-700);
    padding: var(--dl-layout-space-unit);
    border-radius: var(--dl-layout-radius-radius4);
    margin-bottom: var(--dl-layout-space-unit);
}

.must-log-in a,
.logged-in-as a {
    color: var(--dl-color-theme-primary1);
    text-decoration: none;
}

.must-log-in a:hover,
.logged-in-as a:hover {
    color: var(--dl-color-theme-primary2);
}

@media (max-width: 768px) {
    .comment-body {
        flex-direction: column;
    }
    
    .children {
        margin-left: var(--dl-layout-space-unit);
    }
    
    .nav-links {
        flex-direction: column;
    }
}
</style>

<?php
/**
 * Custom comment callback function
 */
function wppoland_comment_callback($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <div class="comment-body">
            <div class="comment-avatar">
                <?php echo get_avatar($comment, 60); ?>
            </div>
            <div class="comment-content">
                <div class="comment-meta">
                    <span class="comment-author">
                        <?php comment_author_link(); ?>
                    </span>
                    <span class="comment-metadata">
                        <a href="<?php echo esc_url(get_comment_link($comment)); ?>">
                            <time datetime="<?php comment_time('c'); ?>">
                                <?php comment_date(); ?> at <?php comment_time(); ?>
                            </time>
                        </a>
                    </span>
                </div>
                <div class="comment-text">
                    <?php comment_text(); ?>
                </div>
                <div class="comment-reply">
                    <?php
                    comment_reply_link(array_merge($args, array(
                        'depth'     => $depth,
                        'max_depth' => $args['max_depth'],
                    )));
                    ?>
                </div>
            </div>
        </div>
    <?php
}
?>
