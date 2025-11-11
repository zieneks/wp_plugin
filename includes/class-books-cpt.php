<?php
class Books_CPT {
    public function __construct() {
        add_action('init', [$this, 'register_post_type']);
        add_filter('template_include', [$this, 'load_templates']);
    }

    public function register_post_type() {
        register_post_type('books', [
            'label' => 'Books',
            'public' => true,
            'has_archive' => true,
            'rewrite' => ['slug' => 'books'],
            'supports' => ['title', 'editor', 'thumbnail'],
            'show_in_rest' => true,
        ]);
    }

    public function load_templates($template) {
        if (is_singular('books')) {
            $custom = plugin_dir_path(__FILE__) . '../templates/single-books.php';
            if (file_exists($custom)) return $custom;
        }
        if (is_post_type_archive('books')) {
            $custom = plugin_dir_path(__FILE__) . '../templates/archive-books.php';
            if (file_exists($custom)) return $custom;
        }
        return $template;
    }
}
