
# 📚 Books Plugin

A WordPress plugin for managing books as a Custom Post Type using ACF and Bootstrap.

## 🔧 Installation

1. Copy the plugin folder to the `wp-content/plugins/` directory.
2. Make sure the **Advanced Custom Fields (ACF)** plugin is installed and activated.
3. The plugin automatically registers ACF fields (`author`, `year`, `genre`) for the `books` post type using the included `class-books-acf.php` file.
4. Activate the "Books Plugin" in the WordPress admin panel.


## 🎨 Styling with Bootstrap

The plugin automatically loads Bootstrap 5 from CDN on the following pages:
- Books archive (`archive-books.php`)
- Single book view (`single-books.php`)

No need to install Bootstrap locally.





