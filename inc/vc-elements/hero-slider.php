<?php
// Register the Hero Slider WPBakery element
add_action( 'vc_before_init', 'mypixellab_register_hero_slider' );

function mypixellab_register_hero_slider() {
    vc_map([
        'name'        => 'Hero Slider',
        'base'        => 'ar_hero_slider',
        'category'    => 'MyPixelLab Elements',
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => ' Adjustable height Swiper slider with images and captions and color options',
        'params'      => [
            [
                'type'       => 'param_group',
                'param_name' => 'slides',
                'params'     => [
                    [
                        'type'       => 'attach_image',
                        'heading'    => 'Background Image',
                        'param_name' => 'image',
                    ],
                    [
                        'type'       => 'textfield',
                        'heading'    => 'Title',
                        'param_name' => 'title',
                    ],
                    [
                        'type'       => 'colorpicker',
                        'heading'    => 'Title Color',
                        'param_name' => 'title_color',
                        'description'=> 'Optional color for the title',
                    ],
                    [
                        'type'       => 'textarea',
                        'heading'    => 'Subtitle / Description',
                        'param_name' => 'desc',
                    ],
                    [
                        'type'       => 'colorpicker',
                        'heading'    => 'Subtitle Color',
                        'param_name' => 'desc_color',
                        'description'=> 'Optional color for the subtitle/description',
                    ]
                ]
            ],
            [
                'type'        => 'textfield',
                'heading'     => 'Slider Height (e.g. 100vh, 80vh, 600px)',
                'param_name'  => 'slider_height',
                'description' => 'Set the height of the slider container',
                'std'         => '100vh'
            ]
        ]
    ]);
}

add_shortcode( 'ar_hero_slider', 'mypixellab_hero_slider_output' );

function mypixellab_hero_slider_output( $atts ) {
    $atts = vc_map_get_attributes( 'ar_hero_slider', $atts );
    $slides = vc_param_group_parse_atts( $atts['slides'] );
    $height = !empty($atts['slider_height']) ? esc_attr($atts['slider_height']) : '100vh';

    ob_start();
    ?>
    <section class="hero-slider-wrapper" style="height: <?php echo $height; ?>;">
      <div class="swiper hero-swiper" style="height: 100%;">
        <div class="swiper-wrapper">
          <?php foreach ( $slides as $slide ) :
              $img_id = isset($slide['image']) ? $slide['image'] : '';
              $img_url = wp_get_attachment_image_url( $img_id, 'full' );
              $title = isset($slide['title']) ? $slide['title'] : '';
              $desc  = isset($slide['desc']) ? $slide['desc'] : '';
              $title_color = !empty($slide['title_color']) ? esc_attr($slide['title_color']) : '#ffffff';
              $desc_color  = !empty($slide['desc_color'])  ? esc_attr($slide['desc_color'])  : '#ffffff';
              ?>
              <div class="swiper-slide" style="background-image: url('<?php echo esc_url( $img_url ); ?>'); height: 100%; background-size: cover; background-position: center;">
                  <div class="slide-caption-wrapper" style="display: flex; align-items: center; justify-content: center; height: 100%;">
                      <div class="slide-caption text-center" style="text-align: center;">
                          <?php if ( $title ) : ?>
                            <h2 style="color: <?php echo $title_color; ?>;"><?php echo esc_html( $title ); ?></h2>
                          <?php endif; ?>
                          <?php if ( $desc ) : ?>
                            <p style="color: <?php echo $desc_color; ?>;"><?php echo esc_html( $desc ); ?></p>
                          <?php endif; ?>
                      </div>
                  </div>
              </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}
