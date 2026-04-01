<?php
if (!defined('ABSPATH')) exit;

// ───────────────────────────────────────────
// Register the Fancy List WPBakery element
// ───────────────────────────────────────────
add_action('vc_before_init', 'mypixellab_fancy_list_element');
function mypixellab_fancy_list_element() {
    vc_map([
        'name'        => __('Fancy List', 'mypixellab'),
        'base'        => 'fancy_list',
        'category'    => __('MyPixelLab Elements', 'mypixellab'),
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => __('Styled ordered or unordered list with optional title', 'mypixellab'),
        'params'      => [
            [
                'type'        => 'textfield',
                'heading'     => __('List Title (Optional)', 'mypixellab'),
                'param_name'  => 'title',
            ],
            [
                'type'        => 'dropdown',
                'heading'     => __('List Type', 'mypixellab'),
                'param_name'  => 'list_type',
                'value'       => [
                    'Unordered (Square Bullets)' => 'unordered',
                    'Ordered (Numbered Circles)' => 'ordered'
                ],
                'std'         => 'unordered'
            ],
            [
                'type'        => 'textarea',
                'heading'     => __('List Items (One per line)', 'mypixellab'),
                'param_name'  => 'list_items',
                'description' => __('Enter one item per line. You can start lines with dot (.) or dash (-) optionally.', 'mypixellab'),
                'value'       => ". Item One\n. Item Two\n. Item Three"
            ]
        ]
    ]);
}

// ───────────────────────────────────────────
// Shortcode Output for [fancy_list]
// ───────────────────────────────────────────
add_shortcode('fancy_list', 'mypixellab_fancy_list_shortcode');
function mypixellab_fancy_list_shortcode($atts) {
    $atts = shortcode_atts([
        'title'      => '',
        'list_type'  => 'unordered',
        'list_items' => ''
    ], $atts, 'fancy_list');

    // Clean and split the list items
    $raw = wp_kses($atts['list_items'], []);
    $raw = str_replace(['<br>', '<br/>', '<br />'], "\n", $raw);
    $lines = explode("\n", $raw);

    $list_html = $atts['list_type'] === 'ordered' ? '<ol class="mpl-fancy-list ordered">' : '<ul class="mpl-fancy-list unordered">';

    foreach ($lines as $line) {
        $line = trim(ltrim($line, ".•- "));
        if (!empty($line)) {
            $list_html .= '<li>' . esc_html($line) . '</li>';
        }
    }

    $list_html .= $atts['list_type'] === 'ordered' ? '</ol>' : '</ul>';

    ob_start(); ?>
    <div class="mpl-fancy-list-wrap">
        <?php if (!empty($atts['title'])) : ?>
            <h3 class="mpl-fancy-list-title"><?php echo esc_html($atts['title']); ?></h3>
        <?php endif; ?>
        <?php echo $list_html; ?>
    </div>
    <?php
    return ob_get_clean();
}
