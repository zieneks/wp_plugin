<?php
class Books_Assets {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function enqueue_assets() {
        if (is_singular('books') || is_post_type_archive('books')) {
			wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
            wp_enqueue_style('books-style', plugin_dir_url(__FILE__) . '../assets/css/books-style.css');
            wp_enqueue_script('books-script', plugin_dir_url(__FILE__) . '../assets/js/books-script.js', [], false, true);
        }
    }
}
