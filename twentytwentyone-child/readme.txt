# WordPress AJAX Form Submission

This project demonstrates how to submit a form in WordPress using **AJAX** without reloading the page. It works with both logged-in and non-logged-in users.

---

## Features

- Submit forms via AJAX
- Display server response without page reload
- Secure with WordPress nonces
- Works with both **frontend** and **child theme** setup
- Easy to customize for your own form fields

---

## Setup

1. **Enqueue JavaScript in your theme** (usually in `functions.php`):

```php
function ajax_form_enqueue_scripts() {
    wp_enqueue_script(
        'ajax-form-script',
        get_stylesheet_directory_uri() . '/assets/js/ajax-form.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );

    wp_localize_script('ajax-form-script', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ajax-form-nonce')
    ));
}
add_action('wp_enqueue_scripts', 'ajax_form_enqueue_scripts');
