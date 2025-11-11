<?php
class Books_ACF {
    public function __construct() {
        add_action('acf/init', [$this, 'register_fields']);
    }

    public function register_fields() {
        if (!function_exists('acf_add_local_field_group')) return;

        acf_add_local_field_group([
            'key' => 'group_books',
            'title' => 'Book Details',
            'fields' => [
                ['key' => 'field_author', 'label' => 'Author', 'name' => 'author', 'type' => 'text'],
                ['key' => 'field_year', 'label' => 'Year', 'name' => 'year', 'type' => 'number'],
                ['key' => 'field_genre', 'label' => 'Genre', 'name' => 'genre', 'type' => 'text'],
            ],
            'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'books']]],
        ]);
    }
}
