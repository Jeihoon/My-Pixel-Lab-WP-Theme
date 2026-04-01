<?php
if (!defined('ABSPATH')) exit;

// Register WPBakery Element
if (!defined('ABSPATH')) exit;

add_action('vc_before_init', 'mypixellab_experience_slider_element');
function mypixellab_experience_slider_element() {
    vc_map([
        'name' => 'Experience Slider',
        'base' => 'experience_slider',
        'category' => 'MyPixelLab Elements',
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => 'Experience / Work History Slider.',
        'params' => [
            [
                'type' => 'param_group',
                'heading' => 'Experiences',
                'param_name' => 'experiences',
                'params' => [
                    ['type' => 'textfield', 'heading' => 'Company Name', 'param_name' => 'company'],
                    ['type' => 'colorpicker', 'heading' => 'Company Color', 'param_name' => 'company_color', 'value' => '#000000'],
                    ['type' => 'textfield', 'heading' => 'Year Range', 'param_name' => 'years'],
                    ['type' => 'textfield', 'heading' => 'Role Title', 'param_name' => 'role'],
                    ['type' => 'colorpicker', 'heading' => 'Role Title Color', 'param_name' => 'role_color', 'value' => '#333333'],
                    ['type' => 'textarea', 'heading' => 'Description', 'param_name' => 'description'],
                    ['type' => 'textarea', 'heading' => 'Bullet Points (one per line)', 'param_name' => 'bullet_lines'],
                    ['type' => 'colorpicker', 'heading' => 'Bullet Color', 'param_name' => 'bullet_color', 'value' => '#444444'],
                ]
            ]
        ]
    ]);
}

// Shortcode Output
// Shortcode Output
add_shortcode('experience_slider', 'mypixellab_experience_slider_shortcode');
function mypixellab_experience_slider_shortcode($atts) {
    $atts = vc_map_get_attributes('experience_slider', $atts);
    $experiences = vc_param_group_parse_atts($atts['experiences']);
    ob_start();

    if (!empty($experiences) && is_array($experiences)) : ?>
        <div class="experience-slider-container">
            <div class="experience-nav">
                <button class="exp-prev">&larr;</button>
                <button class="exp-next">&rarr;</button>
            </div>

            <div class="experience-slider-wrapper">
                <div class="experience-slider-track">
                    <?php
                    $grouped = array_chunk($experiences, 2);
                    foreach ($grouped as $group) : ?>
                        <div class="experience-slide-group">
                            <?php foreach ($group as $item) :
                                $company_color = !empty($item['company_color']) ? esc_attr($item['company_color']) : '#000000';
                                $role_color = !empty($item['role_color']) ? esc_attr($item['role_color']) : '#333333';
                                $bullet_color = !empty($item['bullet_color']) ? esc_attr($item['bullet_color']) : '#444444';
                                ?>
                                <div class="experience-slide">
                                    <div class="exp-grid">
                                        <div class="exp-col exp-left">
                                            <?php if (!empty($item['years'])) : ?>
                                                <div class="exp-years"><?= esc_html($item['years']) ?></div>
                                            <?php endif; ?>

                                            <?php if (!empty($item['company'])) : ?>
                                                <div class="exp-company" style="color: <?= $company_color ?>;">
                                                    <?= esc_html($item['company']) ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($item['role'])) : ?>
                                                <div class="exp-role" style="color: <?= $role_color ?>;">
                                                    <?= esc_html($item['role']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="exp-col exp-right">
                                            <?php if (!empty($item['description'])) : ?>
                                                <div class="exp-desc"><?= esc_html($item['description']) ?></div>
                                            <?php endif; ?>

                                            <?php if (!empty($item['bullet_lines'])) :
                                                $lines = explode("\n", $item['bullet_lines']); ?>
                                                <ul class="card-list custom-bullets" style="--bullet-color: <?= esc_attr($bullet_color) ?>;">
                                                    <?php foreach ($lines as $line) :
                                                        $line = trim($line);
                                                        if (!empty($line)) : ?>
                                                            <li><?= esc_html($line) ?></li>
                                                        <?php endif;
                                                    endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif;

    return ob_get_clean();
}
