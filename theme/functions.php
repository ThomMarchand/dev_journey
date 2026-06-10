<?php

require_once get_template_directory() . '/lib/Parsedown.php';

function thomas_blog_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
}
add_action('after_setup_theme', 'thomas_blog_setup');

function thomas_blog_enqueue(): void {
    $css = get_template_directory() . '/dist/style.css';
    wp_enqueue_style(
        'thomas-blog',
        get_template_directory_uri() . '/dist/style.css',
        [],
        file_exists($css) ? filemtime($css) : '1'
    );

    $phosphor = get_template_directory() . '/dist/phosphor/style.css';
    wp_enqueue_style(
        'phosphor-icons',
        get_template_directory_uri() . '/dist/phosphor/style.css',
        [],
        file_exists($phosphor) ? filemtime($phosphor) : '1'
    );
}
add_action('wp_enqueue_scripts', 'thomas_blog_enqueue');

// Disable Gutenberg — use Classic Editor in Text mode for Markdown
add_filter('use_block_editor_for_post', '__return_false');

// Replace wpautop with Parsedown so raw Markdown renders correctly
remove_filter('the_content', 'wpautop');
add_filter('the_content', function (string $content): string {
    $pd = new Parsedown();
    $pd->setSafeMode(false);
    return $pd->text($content);
}, 9);

function thomas_blog_read_time(int $post_id = 0): string {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field('post_content', $post_id);
    $words   = str_word_count(strip_tags($content));
    return max(1, (int) ceil($words / 200)) . ' min';
}

function thomas_blog_excerpt(int $post_id, int $words = 25): string {
    $post = get_post($post_id);
    $text = $post->post_excerpt ?: $post->post_content;
    return wp_trim_words(wp_strip_all_tags($text), $words);
}

// Emoji meta box
function thomas_blog_meta_boxes(): void {
    add_meta_box(
        'article_emoji',
        "Emoji de l'article",
        function (WP_Post $post): void {
            $val = get_post_meta($post->ID, 'article_emoji', true);
            echo '<input type="text" name="article_emoji" value="' . esc_attr($val) . '"'
               . ' style="font-size:2rem;width:80px;" maxlength="4" placeholder="📝">';
        },
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'thomas_blog_meta_boxes');

function thomas_blog_save_meta(int $post_id): void {
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['article_emoji'])) {
        update_post_meta($post_id, 'article_emoji', sanitize_text_field($_POST['article_emoji']));
    }
}
add_action('save_post', 'thomas_blog_save_meta');
