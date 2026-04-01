<?php
// inc/widgets/register-widgets.php

function mypixellab_register_widget_areas() {
  $widgets = [
    'footer-1' => __('Footer Column 1', 'mypixellab'),
    'footer-2' => __('Footer Column 2', 'mypixellab'),
    'footer-3' => __('Footer Column 3', 'mypixellab'),
    'footer-4' => __('Footer Column 4', 'mypixellab'),
  ];

  foreach ( $widgets as $id => $name ) {
    register_sidebar([
      'name'          => $name,
      'id'            => $id,
      'before_widget' => '<div class="footer-widget mb-3">',
      'after_widget'  => '</div>',
      'before_title'  => '<h5>',
      'after_title'   => '</h5>',
    ]);
  }
}
add_action('widgets_init', 'mypixellab_register_widget_areas');
