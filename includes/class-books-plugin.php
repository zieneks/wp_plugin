<?php
class Books_Plugin {
    public function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        require_once plugin_dir_path(__FILE__) . 'class-books-cpt.php';
        require_once plugin_dir_path(__FILE__) . 'class-books-acf.php';
        require_once plugin_dir_path(__FILE__) . 'class-books-assets.php';
    }

    private function init_hooks() {
        new Books_CPT();
        new Books_ACF();
        new Books_Assets();
    }
}
