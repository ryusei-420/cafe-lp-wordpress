<?php

function cafe_setup() {
  add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'cafe_setup');


function cafe_enqueue_assets() {

  wp_enqueue_style(
    'cafe-style',
    get_template_directory_uri() . '/css/style.css'
  );

  wp_enqueue_script(
    'cafe-main',
    get_template_directory_uri() . '/js/main.js',
    [],
    null,
    true
  );
}

add_action('wp_enqueue_scripts', 'cafe_enqueue_assets');


function cafe_menu_post_type() {

  register_post_type('menu', [
    'labels' => [
      'name' => 'Menu',
      'singular_name' => 'Menu',
    ],

    'public' => true,

    'show_in_rest' => true,

    'supports' => [
      'title',
      'editor',
      'thumbnail',
    ],

    'menu_icon' => 'dashicons-coffee',
  ]);
}

add_action('init', 'cafe_menu_post_type');

function cafe_register_menu_taxonomy() {

  register_taxonomy('menu_type', 'menu', [

    'labels' => [
      'name' => 'Menu Type',
      'singular_name' => 'Menu Type',
    ],

    'hierarchical' => true,

    'show_in_rest' => true,

  ]);

}

add_action('init', 'cafe_register_menu_taxonomy');

function cafe_add_price_meta_box() {

  add_meta_box(
    'menu_price',
    'Price',
    'cafe_price_callback',
    'menu'
  );
}

add_action('add_meta_boxes', 'cafe_add_price_meta_box');

function cafe_price_callback($post) {

  $price = get_post_meta(
    $post->ID,
    'price',
    true
  );

  ?>

  <input
    type="text"
    name="price"
    value="<?php echo esc_attr($price); ?>"
    placeholder="780">
  <?php
}

function cafe_save_price($post_id) {

  if (isset($_POST['price'])) {

    update_post_meta(
      $post_id,
      'price',
      sanitize_text_field($_POST['price'])
    );
  }
}

add_action(
  'save_post_menu',
  'cafe_save_price'
);