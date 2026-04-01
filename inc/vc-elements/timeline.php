<?php
// Register WPBakery Timeline Element
add_action('vc_before_init', 'mypixellab_timeline_element');
function mypixellab_timeline_element() {
    vc_map(array(
        'name' => __('Timeline', 'mypixellab'),
        'base' => 'mypixellab_timeline',
        'category' => __('MyPixelLab Elements', 'mypixellab'),
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => 'Timeline with icon and color options for creating resume',
        'params' => array(

            // Global title and subtitle
            array(
                'type' => 'textfield',
                'heading' => __('Timeline Title', 'mypixellab'),
                'param_name' => 'timeline_title',
                'description' => __('Displayed once above the timeline.', 'mypixellab'),
            ),
            array(
                'type' => 'colorpicker',
                'heading' => __('Title Color', 'mypixellab'),
                'param_name' => 'timeline_title_color',
            ),
            array(
                'type' => 'textfield',
                'heading' => __('Timeline Subtitle', 'mypixellab'),
                'param_name' => 'timeline_subtitle',
                'description' => __('Appears under the main title.', 'mypixellab'),
            ),
            array(
                'type' => 'colorpicker',
                'heading' => __('Subtitle Color', 'mypixellab'),
                'param_name' => 'timeline_subtitle_color',
            ),

            // Timeline Items (Repeater)
            array(
                'type' => 'param_group',
                'heading' => __('Timeline Items', 'mypixellab'),
                'param_name' => 'items',
                'params' => array(
                    array(
                        'type' => 'textfield',
                        'heading' => __('Timeline Title / Company (h4)', 'mypixellab'),
                        'param_name' => 'title',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => __('Title Color', 'mypixellab'),
                        'param_name' => 'title_color',
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' => __('Timeline Info / Position (h5)', 'mypixellab'),
                        'param_name' => 'info',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => __('Info Color (h5)', 'mypixellab'),
                        'param_name' => 'info_color',
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' => __('Subtitle / Date', 'mypixellab'),
                        'param_name' => 'subtitle',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => __('Subtitle Color', 'mypixellab'),
                        'param_name' => 'subtitle_color',
                    ),
                    array(
                        'type' => 'textarea',
                        'heading' => __('Description', 'mypixellab'),
                        'param_name' => 'desc',
                    ),
                    array(
                        'type' => 'textarea',
                        'heading' => __('List Items (One Per Line)', 'mypixellab'),
                        'param_name' => 'list_items',
                        'description' => __('These appear after the paragraph as a custom bullet list.', 'mypixellab'),
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => __('List Bullet Color', 'mypixellab'),
                        'param_name' => 'bullet_color',
                        'description' => __('Customize bullet color for the list.', 'mypixellab'),
                    ),
                    array(
                        'type' => 'iconpicker',
                        'heading' => __('Icon', 'mypixellab'),
                        'param_name' => 'icon',
                        'settings' => array(
                            'emptyIcon' => false,
                            'iconsPerPage' => 200,
                        ),
                        'description' => __('Font Awesome icon (used instead of dot)', 'mypixellab'),
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => __('Icon Color', 'mypixellab'),
                        'param_name' => 'icon_color',
                    ),
                ),
            ),

        )
    ));
}

// Timeline shortcode
add_shortcode('mypixellab_timeline', 'mypixellab_timeline_callback');
function mypixellab_timeline_callback($atts) {
    $atts = vc_map_get_attributes('mypixellab_timeline', $atts);
    $items = vc_param_group_parse_atts($atts['items']);

    $title           = $atts['timeline_title'] ?? '';
    $title_color     = $atts['timeline_title_color'] ?? '#000';
    $subtitle        = $atts['timeline_subtitle'] ?? '';
    $subtitle_color  = $atts['timeline_subtitle_color'] ?? '#555';

    ob_start();
    ?>
    <div class="timeline-wrapper">
        <?php if (!empty($title)) : ?>
            <div class="timeline-header">
                <h2 class="timeline-main-title" style="color: <?php echo esc_attr($title_color); ?>">
                    <?php echo esc_html($title); ?>
                </h2>

                <?php if (!empty($subtitle)) : ?>
                    <p class="timeline-subtitle-text" style="color: <?php echo esc_attr($subtitle_color); ?>">
                        <?php echo esc_html($subtitle); ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="timeline">
            <?php foreach ($items as $item): ?>
                <div class="timeline-item">
                    <?php if (!empty($item['icon'])) : ?>
                        <div class="timeline-icon">
                            <i class="<?php echo esc_attr($item['icon']); ?>"
                               style="color: <?php echo esc_attr($item['icon_color'] ?? 'var(--secondary-color)'); ?>;">
                            </i>
                        </div>
                    <?php else : ?>
                        <div class="timeline-dot"></div>
                    <?php endif; ?>

                    <div class="timeline-content">
                        <?php if (!empty($item['title'])): ?>
                            <h4 style="color: <?php echo esc_attr($item['title_color']); ?>">
                                <?php echo esc_html($item['title']); ?>
                            </h4>
                        <?php endif; ?>

                        <?php if (!empty($item['info'])): ?>
                            <h5 class="timeline-info" style="color: <?php echo esc_attr($item['info_color'] ?? '#444'); ?>">
                                <?php echo esc_html($item['info']); ?>
                            </h5>
                        <?php endif; ?>

                        <?php if (!empty($item['subtitle'])): ?>
                            <div class="timeline-subtitle" style="color: <?php echo esc_attr($item['subtitle_color']); ?>">
                                <?php echo esc_html($item['subtitle']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($item['desc'])): ?>
                            <p><?php echo esc_html($item['desc']); ?></p>
                        <?php endif; ?>

                        <?php if (!empty($item['list_items'])):
                            $list_items = array_filter(array_map('trim', explode("\n", $item['list_items'])));
                            if (!empty($list_items)) :
                                $bullet_color = $item['bullet_color'] ?? 'var(--secondary-color)';
                                ?>
                                <ul class="card-list" style="--bullet-color: <?php echo esc_attr($bullet_color); ?>;">
                                    <?php foreach ($list_items as $line): ?>
                                        <li><?php echo esc_html($line); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif;
                        endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
