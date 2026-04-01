<?php
if (!defined('ABSPATH')) exit;

// ─────────────────────────────
// Register WPBakery Element
// ─────────────────────────────
add_action('vc_before_init', 'mypixellab_register_skill_slider');
function mypixellab_register_skill_slider() {
    vc_map([
        'name' => 'Skills Slider',
        'base' => 'skill_slider',
        'category' => 'MyPixelLab Elements',
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => 'Skills Slider with Image and color options',
        'params' => [
            [
                'type' => 'param_group',
                'heading' => 'Slides',
                'param_name' => 'slides',
                'params' => [
                    ['type' => 'textfield', 'heading' => 'Title', 'param_name' => 'title'],
                    ['type' => 'textarea', 'heading' => 'Description (sentences end with a period)', 'param_name' => 'description'],
                    ['type' => 'attach_image', 'heading' => 'Right Side Image', 'param_name' => 'image'],
                    ['type' => 'colorpicker', 'heading' => 'Bullet Color', 'param_name' => 'bullet_color', 'value' => '#333333'],
                ]
            ]
        ]
    ]);
}

// ─────────────────────────────
// Shortcode Output (only skill-list bullets)
// ─────────────────────────────
add_shortcode('skill_slider', 'mypixellab_skill_slider_shortcode');
function mypixellab_skill_slider_shortcode($atts) {
    $atts = vc_map_get_attributes('skill_slider', $atts);
    $slides = vc_param_group_parse_atts($atts['slides'] ?? []);
    ob_start();

    if (!empty($slides)) : ?>
        <div class="skill-slider-container">
            <!-- Navigation Arrows Above -->
            <div class="skill-slider-nav">
                <button class="skill-prev">&larr;</button>
                <button class="skill-next">&rarr;</button>
            </div>

            <!-- Slider Wrapper -->
            <div class="skill-slider-wrapper">
                <div class="skill-slider-track">
                    <?php foreach ($slides as $slide) :
                        $img_url = isset($slide['image']) ? wp_get_attachment_image_url($slide['image'], 'full') : '';
                        $description_items = !empty($slide['description']) ? preg_split('/(?<=[.?!])\s+/', trim($slide['description'])) : [];
                        $bullet_color = !empty($slide['bullet_color']) ? esc_attr($slide['bullet_color']) : '#333333';
                    ?>
                        <div class="skill-slide">
                            <div class="skill-content-box">
                                <div class="skill-content-row">
                                    <div class="skill-left">
                                        <?php if (!empty($slide['title'])) : ?>
                                            <h2 class="skill-title"><?= esc_html($slide['title']) ?></h2>
                                        <?php endif; ?>

                                        <?php if (!empty($description_items)) : ?>
                                            <ul class="skill-list" style="--bullet-color: <?= $bullet_color ?>;">
                                                <?php foreach ($description_items as $item) :
                                                    $item = trim($item);
                                                    if (!empty($item)) : ?>
                                                        <li><?= esc_html($item) ?></li>
                                                    <?php endif;
                                                endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>

                                    <div class="skill-right">
                                        <?php if ($img_url) : ?>
                                            <img src="<?= esc_url($img_url) ?>" alt="Skill Image" />
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif;

    return ob_get_clean();
}
