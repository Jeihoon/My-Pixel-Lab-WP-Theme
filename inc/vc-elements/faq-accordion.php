<?php
if (!defined('ABSPATH')) exit;

// Register WPBakery Element
add_action('vc_before_init', 'mypixellab_faq_accordion_element');
function mypixellab_faq_accordion_element() {
    vc_map([
        'name' => 'FAQ',
        'base' => 'faq_accordion',
        'category' => 'MyPixelLab Elements',
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => 'Questions & Answers with Accordion Effect',
        'params' => [
            ['type' => 'textfield', 'heading' => 'Section Title', 'param_name' => 'title'],
            ['type' => 'colorpicker', 'heading' => 'Title Color', 'param_name' => 'title_color'],
            ['type' => 'textfield', 'heading' => 'Section Subtitle', 'param_name' => 'subtitle'],
            ['type' => 'colorpicker', 'heading' => 'Subtitle Color', 'param_name' => 'subtitle_color'],
            ['type' => 'attach_image', 'heading' => 'Right Side Image', 'param_name' => 'right_image'],
            [
                'type' => 'param_group',
                'heading' => 'FAQ Items',
                'param_name' => 'items',
                'params' => [
                    ['type' => 'textfield', 'heading' => 'Question', 'param_name' => 'question'],
                    ['type' => 'textarea', 'heading' => 'Answer', 'param_name' => 'answer'],
                    [
                        'type' => 'textarea',
                        'heading' => 'Unordered List Items (one per line)',
                        'param_name' => 'list_items',
                        'description' => 'Enter each list item on a new line.'
                    ]
                ]
            ]
        ]
    ]);
}

// Shortcode Output
add_shortcode('faq_accordion', 'mypixellab_faq_accordion_shortcode');
function mypixellab_faq_accordion_shortcode($atts) {
    $atts = vc_map_get_attributes('faq_accordion', $atts);
    $items = vc_param_group_parse_atts($atts['items'] ?? []);
    $image_url = $atts['right_image'] ? wp_get_attachment_image_url($atts['right_image'], 'full') : '';

    ob_start(); ?>
    <div class="faq-section">
      <div class="faq-content-row">
        <!-- Left Column -->
        <div class="faq-left">
          <?php if (!empty($atts['subtitle'])) : ?>
            <p class="faq-subtitle" style="color: <?= esc_attr($atts['subtitle_color']) ?>;">
              <?= esc_html($atts['subtitle']) ?>
            </p>
          <?php endif; ?>

          <?php if (!empty($atts['title'])) : ?>
            <h2 class="faq-title" style="color: <?= esc_attr($atts['title_color']) ?>;">
              <?= esc_html($atts['title']) ?>
            </h2>
          <?php endif; ?>

          <div class="faq-accordion">
            <?php foreach ($items as $faq) : ?>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="question-text"><?= esc_html($faq['question']) ?></span>
                  <span class="faq-toggle-icon"></span>
                </button>
                <div class="faq-answer">
                  <p><?= wp_kses_post($faq['answer']) ?></p>

                  <?php
                  if (!empty($faq['list_items'])) :
                      $list_items = array_filter(array_map('trim', explode("\n", $faq['list_items'])));
                      if (!empty($list_items)) : ?>
                        <ul class="card-list">
                          <?php foreach ($list_items as $item) : ?>
                            <li><?= esc_html($item) ?></li>
                          <?php endforeach; ?>
                        </ul>
                  <?php endif; endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Right Column (Image) -->
        <?php if (!empty($image_url)) : ?>
          <div class="faq-right">
            <img src="<?= esc_url($image_url) ?>" alt="FAQ Image" />
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
