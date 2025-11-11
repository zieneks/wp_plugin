<?php
/**
 * Plugin Name: Books Plugin
 * Description: Wtyczka do zarządzania książkami jako Custom Post Type.
 * Version: 2.0
 * Author: Cynk Marcin
 */

if (!defined('ABSPATH')) exit;
require_once plugin_dir_path(__FILE__) . 'includes/class-books-plugin.php';
new Books_Plugin();
