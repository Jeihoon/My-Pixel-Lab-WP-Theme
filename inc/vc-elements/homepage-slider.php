<?php
// Register Homepage Slider with multiple slides and advanced options
add_action('vc_before_init', 'mypixellab_vc_homepage_slider');
function mypixellab_vc_homepage_slider() {
    vc_map(array(
        'name' => __('Homepage Slider', 'mypixellab'),
        'base' => 'homepage_slider',
        'category' => 'MyPixelLab Elements',
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => 'Fullscreen slider with positioning and styling options.',
        'params' => array(
            array(
                'type' => 'param_group',
                'heading' => 'Slides',
                'param_name' => 'slides',
                'params' => array(
                    array(
                        'type' => 'attach_image',
                        'heading' => 'Background Image',
                        'param_name' => 'bg_image',
                    ),
                    array(
                        'type' => 'attach_image',
                        'heading' => 'Right Side Image',
                        'param_name' => 'right_image',
                        'description' => 'Image displayed on the right side covering 30% of the slider.',
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' => 'Title',
                        'param_name' => 'title',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Title Color',
                        'param_name' => 'title_color',
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' => 'Subtitle',
                        'param_name' => 'subtitle',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Subtitle Color',
                        'param_name' => 'subtitle_color',
                    ),
                    array(
                        'type' => 'textarea',
                        'heading' => 'Description',
                        'param_name' => 'description',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Description Color',
                        'param_name' => 'desc_color',
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' => 'Button Text',
                        'param_name' => 'btn_text',
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' => 'Button URL',
                        'param_name' => 'btn_url',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Button Text Color',
                        'param_name' => 'btn_text_color',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Button Background Color',
                        'param_name' => 'btn_bg_color',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Button Hover Text Color',
                        'param_name' => 'btn_hover_text_color',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => 'Button Hover Background Color',
                        'param_name' => 'btn_hover_bg_color',
                    ),
                    array(
                        'type' => 'dropdown',
                        'heading' => 'Vertical Alignment',
                        'param_name' => 'v_align',
                        'value' => array(
                            'Top' => 'top',
                            'Middle' => 'middle',
                            'Bottom' => 'bottom',
                        ),
                        'std' => 'middle',
                    ),
                    array(
                        'type' => 'dropdown',
                        'heading' => 'Horizontal Alignment',
                        'param_name' => 'h_align',
                        'value' => array(
                            'Left' => 'left',
                            'Center' => 'center',
                            'Right' => 'right',
                        ),
                        'std' => 'center',
                    ),
                )
            )
        )
    ));
}

add_shortcode('homepage_slider', 'mypixellab_render_homepage_slider');
function mypixellab_render_homepage_slider($atts) {
    $atts = vc_map_get_attributes('homepage_slider', $atts);
    $slides = vc_param_group_parse_atts($atts['slides']);

    ob_start();
    if (!empty($slides)) :
?>
<section class="homepage-slider-fullscreen swiper mypixel-slider">
  <div class="swiper-wrapper">
    <?php foreach ($slides as $slide) :
    $bg = wp_get_attachment_image_url($slide['bg_image'], 'full');
    $right_image_url = !empty($slide['right_image']) ? wp_get_attachment_image_url($slide['right_image'], 'full') : '';
?>
  <div class="swiper-slide" style="background-image: url('<?php echo esc_url($bg); ?>');">
    <div class="slide-caption-wrapper d-flex align-<?php echo esc_attr($slide['v_align']); ?> justify-<?php echo esc_attr($slide['h_align']); ?>">
      <div class="slide-caption text-block" style="flex: 0 0 70%;">
        <?php if (!empty($slide['title'])) : ?>
          <h1 style="color: <?php echo esc_attr($slide['title_color']); ?>"><?php echo esc_html($slide['title']); ?></h1>
        <?php endif; ?>
        <?php if (!empty($slide['subtitle'])) : ?>
          <h3 style="color: <?php echo esc_attr($slide['subtitle_color']); ?>"><?php echo esc_html($slide['subtitle']); ?></h3>
        <?php endif; ?>
        <?php if (!empty($slide['description'])) : ?>
          <p style="color: <?php echo esc_attr($slide['desc_color']); ?>"><?php echo esc_html($slide['description']); ?></p>
        <?php endif; ?>
        <?php if (!empty($slide['btn_text'])) : ?>
          <a href="<?php echo esc_url($slide['btn_url']); ?>" 
             class="btn-slider" 
             style="color: <?php echo esc_attr($slide['btn_text_color']); ?>; background-color: <?php echo esc_attr($slide['btn_bg_color']); ?>;"
             onmouseover="this.style.color='<?php echo esc_attr($slide['btn_hover_text_color']); ?>'; this.style.backgroundColor='<?php echo esc_attr($slide['btn_hover_bg_color']); ?>';"
             onmouseout="this.style.color='<?php echo esc_attr($slide['btn_text_color']); ?>'; this.style.backgroundColor='<?php echo esc_attr($slide['btn_bg_color']); ?>';">
             <?php echo esc_html($slide['btn_text']); ?>
          </a>
        <?php endif; ?>
      </div>
      <?php if ( $right_image_url ) : ?>
        <div class="right-image-block" style="flex: 0 0 30%; text-align: right;">
          <img src="<?php echo esc_url($right_image_url); ?>" alt="Right Side" style="max-width: 100%; height: auto;">
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
  </div>

  <!-- Swiper Controls -->
  <div class="swiper-pagination"></div>
  <div class="swiper-button-prev"></div>
  <div class="swiper-button-next"></div>

  <!-- Scroll Down Icon -->
<div class="scroll-down-icon">
  <span></span>
</div>
</section>
<?php
    endif;
    return ob_get_clean();
}
