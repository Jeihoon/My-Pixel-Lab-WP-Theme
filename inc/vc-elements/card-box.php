<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// ───────────────────────────────────────────
// Register the Card Box WPBakery element
// ───────────────────────────────────────────
add_action('vc_before_init', 'mypixellab_register_card_box');

function mypixellab_register_card_box() {
    vc_map([
        'name'        => __('Card Box', 'mypixellab'),
        'base'        => 'ar_card_box',
        'category'    => __('MyPixelLab Elements', 'mypixellab'),
        'description' => __('Card with top image, title, list items, and button', 'mypixellab'),
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'params'      => [
            [
                'type'        => 'attach_image',
                'heading'     => __('Top Image', 'mypixellab'),
                'param_name'  => 'top_image',
            ],
            [
                'type'        => 'textfield',
                'heading'     => __('Card Title', 'mypixellab'),
                'param_name'  => 'title',
                'value'       => __('Name', 'mypixellab'),
            ],
            [
                'type'        => 'colorpicker',
                'heading'     => __('Card Background Color', 'mypixellab'),
                'param_name'  => 'card_bg_color',
            ],
            [
                'type'        => 'colorpicker',
                'heading'     => __('Card Title Color', 'mypixellab'),
                'param_name'  => 'title_color',
            ],
            [
    'type' => 'textarea',
    'heading' => __('Paragraph Text', 'mypixellab'),
    'param_name' => 'paragraph_text',
    'description' => __('Text shown above the bullet list.', 'mypixellab'),
],
[
    'type' => 'colorpicker',
    'heading' => __('Paragraph Text Color', 'mypixellab'),
    'param_name' => 'paragraph_color',
],

            [
                'type'        => 'colorpicker',
                'heading'     => __('Bullet List Text Color', 'mypixellab'),
                'param_name'  => 'list_color',
            ],
            [
            'type'        => 'colorpicker',
            'heading'     => __('Bullet Dot Color', 'mypixellab'),
            'param_name'  => 'bullet_dot_color',
            ],

            [
                'type'        => 'textarea',
                'heading'     => __('Bullet List', 'mypixellab'),
                'param_name'  => 'list_items',
                'description' => __('Enter one item per line starting with a dot (.)', 'mypixellab'),
                'value'       => ". Lorem ipsum dolor\n. Sit amet\n. Consectetur adipiscing",
            ],
            [
                'type'        => 'textfield',
                'heading'     => __('Button Text', 'mypixellab'),
                'param_name'  => 'button_text',
                'value'       => __('Learn More', 'mypixellab'),
            ],
            [
    'type'        => 'colorpicker',
    'heading'     => __('Button Text Color', 'mypixellab'),
    'param_name'  => 'btn_text_color',
],
[
    'type'        => 'colorpicker',
    'heading'     => __('Button Hover Text Color', 'mypixellab'),
    'param_name'  => 'btn_hover_text_color',
],
            [
                'type'        => 'vc_link',
                'heading'     => __('Button Link', 'mypixellab'),
                'param_name'  => 'button_link',
            ],
            [
                'type'        => 'colorpicker',
                'heading'     => __('Button Background Color', 'mypixellab'),
                'param_name'  => 'btn_bg_color',
            ],
            [
                'type'        => 'colorpicker',
                'heading'     => __('Button Hover Background Color', 'mypixellab'),
                'param_name'  => 'btn_hover_bg_color',
            ]
        ]
    ]);
}


// ───────────────────────────────────────────
// Shortcode Output for [ar_card_box]
// ───────────────────────────────────────────
add_shortcode('ar_card_box', 'mypixellab_card_box_output');

add_shortcode('ar_card_box', 'mypixellab_card_box_output');

function mypixellab_card_box_output($atts) {
    $atts = shortcode_atts([
        'top_image'             => '',
        'title'                 => 'Name',
        'title_color'           => '',
        'card_bg_color'         => '',
        'list_color'            => '',
        'bullet_dot_color'      => '',
        'paragraph_text'        => '',
        'paragraph_color'       => '',
        'list_items'            => '',
        'button_text'           => 'Learn More',
        'button_link'           => '',
        'btn_bg_color'          => '',
        'btn_hover_bg_color'    => '',
        'btn_text_color'        => '',
        'btn_hover_text_color'  => '',
    ], $atts, 'ar_card_box');

    $image_url  = wp_get_attachment_image_url($atts['top_image'], 'full');
    $link       = vc_build_link($atts['button_link']);
    $btn_url    = esc_url($link['url']);
    $btn_target = esc_attr($link['target'] ?: '_self');

    // Build bullet list
    $raw = wp_kses($atts['list_items'], []);
    $raw = str_replace(['<br>', '<br/>', '<br />'], "\n", $raw);
    $lines = explode("\n", $raw);
    $list_html = '<ul class="card-list" style="color:' . esc_attr($atts['list_color']) . '; --bullet-color: ' . esc_attr($atts['bullet_dot_color']) . ';">';

    foreach ($lines as $line) {
        $line = trim(ltrim($line, ".•- "));
        if (!empty($line)) {
            $list_html .= '<li>' . esc_html($line) . '</li>';
        }
    }
    $list_html .= '</ul>';

    ob_start(); ?>
    <div class="custom-card-box" style="background-color: <?php echo esc_attr($atts['card_bg_color']); ?>;">
        <?php if ($image_url): ?>
            <div class="card-image" style="background-image: url('<?php echo esc_url($image_url); ?>');"></div>
        <?php endif; ?>

<div class="card-content">
  <h3 class="card-title" style="color: <?php echo esc_attr($atts['title_color']); ?>;">
    <?php echo esc_html($atts['title']); ?>
  </h3>

  <?php if (!empty($atts['paragraph_text'])) : ?>
    <p class="card-paragraph" style="color: <?php echo esc_attr($atts['paragraph_color']); ?>;">
      <?php echo esc_html($atts['paragraph_text']); ?>
    </p>
  <?php endif; ?>

  <?php echo $list_html; ?>

  <?php if ($btn_url): ?>
    <a href="<?php echo $btn_url; ?>" 
       class="card-btn"
       style="
         background-color: <?php echo esc_attr($atts['btn_bg_color']); ?>;
         color: <?php echo esc_attr($atts['btn_text_color']); ?>;
       "
       onmouseover="this.style.backgroundColor='<?php echo esc_attr($atts['btn_hover_bg_color']); ?>'; this.style.color='<?php echo esc_attr($atts['btn_hover_text_color']); ?>';"
       onmouseout="this.style.backgroundColor='<?php echo esc_attr($atts['btn_bg_color']); ?>'; this.style.color='<?php echo esc_attr($atts['btn_text_color']); ?>';"
       target="<?php echo $btn_target; ?>">
       <?php echo esc_html($atts['button_text']); ?>
    </a>
  <?php endif; ?>
</div>

    </div>
    <?php
    return ob_get_clean();
}
