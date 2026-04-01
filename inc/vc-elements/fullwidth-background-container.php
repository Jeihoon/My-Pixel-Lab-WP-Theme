<?php
if (!defined('ABSPATH')) exit;

// Register WPBakery Element
add_action('vc_before_init', 'mypixellab_fullwidth_background_container');
function mypixellab_fullwidth_background_container() {
    vc_map([
        'name' => __('Image  Background Container', 'mypixellab'),
        'base' => 'mypixellab_fullwidth_background',
        'description' => __('Image  Background Container With Parallax Effect', 'mypixellab'),
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'category' => __('MyPixelLab Elements', 'mypixellab'),
        'content_element' => true,
        'as_parent' => ['except' => ''],
        'is_container' => true,
        'js_view' => 'VcContainerView',
        'params' => [
            [
                'type' => 'dropdown',
                'heading' => __('Text Alignment', 'mypixellab'),
                'param_name' => 'text_align',
                'value' => [
                    'Center' => 'center',
                    'Left' => 'left',
                    'Right' => 'right',
                ],
                'std' => 'center',
            ],
            [
                'type' => 'colorpicker',
                'heading' => __('Background Color', 'mypixellab'),
                'param_name' => 'bg_color',
            ],
            [
                'type' => 'attach_image',
                'heading' => __('Background Image', 'mypixellab'),
                'param_name' => 'bg_image',
            ],
[
    'type' => 'textfield',
    'heading' => __('Background Video URL (YouTube or MP4/WebM)', 'mypixellab'),
    'param_name' => 'video_url',
],


            [
                'type' => 'dropdown',
                'heading' => __('Background Effect', 'mypixellab'),
                'param_name' => 'bg_effect',
                'value' => [
                    'None' => '',
                    'Fixed (background-attachment: fixed)' => 'fixed',
                    'Parallax (CSS scroll effect)' => 'parallax',
                ],
                'description' => __('Choose how the background image behaves on scroll.', 'mypixellab')
            ],
            [
                'type' => 'colorpicker',
                'heading' => __('Overlay Color', 'mypixellab'),
                'param_name' => 'overlay_color',
                'value' => '#000000',
            ],
            [
                'type' => 'textfield',
                'heading' => __('Overlay Opacity (0 to 1)', 'mypixellab'),
                'param_name' => 'overlay_opacity',
                'value' => '0.5',
            ],
            [
                'type' => 'textfield',
                'heading' => __('Title Text', 'mypixellab'),
                'param_name' => 'title_text',
            ],
            [
                'type' => 'colorpicker',
                'heading' => __('Title Color', 'mypixellab'),
                'param_name' => 'title_color',
            ],
            [
                'type' => 'textarea',
                'heading' => __('Paragraph Text', 'mypixellab'),
                'param_name' => 'paragraph_text',
            ],
            [
                'type' => 'colorpicker',
                'heading' => __('Paragraph Color', 'mypixellab'),
                'param_name' => 'paragraph_color',
            ],
[
    'type' => 'textfield',
    'heading' => __('Button Text', 'mypixellab'),
    'param_name' => 'button_text',
],
[
    'type' => 'vc_link',
    'heading' => __('Button Link', 'mypixellab'),
    'param_name' => 'button_link',
],
[
    'type' => 'colorpicker',
    'heading' => __('Button Text Color', 'mypixellab'),
    'param_name' => 'button_text_color',
],
[
    'type' => 'colorpicker',
    'heading' => __('Button Background Color', 'mypixellab'),
    'param_name' => 'button_bg_color',
],
[
    'type' => 'colorpicker',
    'heading' => __('Button Hover Background Color', 'mypixellab'),
    'param_name' => 'button_hover_bg_color',
],

            [
                'type' => 'textfield',
                'heading' => __('Extra Class Name', 'mypixellab'),
                'param_name' => 'el_class',
            ],

        ]
    ]);
}

// Shortcode Output
add_shortcode('mypixellab_fullwidth_background', 'mypixellab_fullwidth_background_render');
function mypixellab_fullwidth_background_render($atts, $content = null) {
$atts = shortcode_atts([
    'text_align' => 'center',
    'bg_color' => '',
    'bg_image' => '',
    'bg_video' => '',
    'video_url' => '',
    'bg_effect' => '',
    'overlay_color' => '#000000',
    'overlay_opacity' => '0.5',
    'title_text' => '',
    'title_color' => '',
    'paragraph_text' => '',
    'paragraph_color' => '',
    'button_text' => '',
    'button_link' => '',
    'button_text_color' => '',
    'button_bg_color' => '',
    'button_hover_bg_color' => '', /* ✅ ADD THIS */
    'el_class' => '',
], $atts);


    // Background styles
    $bg_style = '';
    if ($atts['bg_color']) {
        $bg_style .= 'background-color:' . esc_attr($atts['bg_color']) . ';';
    }

    // Background image logic
    $bg_image_url = '';
    if ($atts['bg_image']) {
        $bg_image_url = wp_get_attachment_image_url($atts['bg_image'], 'full');
        if ($atts['bg_effect'] === 'fixed') {
            $bg_style .= 'background-image: url(' . esc_url($bg_image_url) . '); background-size: cover; background-position: center top; background-repeat: no-repeat; background-attachment: fixed;';
        } else {
            $bg_style .= 'background-image: url(' . esc_url($bg_image_url) . '); background-size: cover; background-position: center top; background-repeat: no-repeat;';
        }
    }

    // Overlay style
    $overlay_style = '';
    $overlay_opacity = floatval($atts['overlay_opacity']);
    if ($atts['overlay_color']) {
        $overlay_style .= 'background-color:' . esc_attr($atts['overlay_color']) . ';opacity:' . esc_attr($overlay_opacity) . ';';
    }

    // Title & paragraph styles
    $title_style = $atts['title_color'] ? 'color:' . esc_attr($atts['title_color']) . ';' : '';
    $para_style = $atts['paragraph_color'] ? 'color:' . esc_attr($atts['paragraph_color']) . ';' : '';

    // Button styles
    $btn_style = '';
    $btn_style .= $atts['button_text_color'] ? 'color:' . esc_attr($atts['button_text_color']) . ';' : '';
    $btn_style .= $atts['button_bg_color'] ? 'background-color:' . esc_attr($atts['button_bg_color']) . ';' : '';

    $link = $atts['button_link'] ? vc_build_link($atts['button_link']) : [];

    ob_start();
    ?>
<div class="mypixellab-fullwidth-background <?php echo esc_attr($atts['el_class']); ?>" style="position:relative; width:100%; overflow:hidden; <?php echo esc_attr($bg_style); ?>">

<!--Video Background-->
<?php
$video_url = trim($atts['video_url'] ?? '');
$youtube_id = '';

// Match YouTube video
if (preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([^\?&"\'<> #]+)/', $video_url, $matches)) {
    $youtube_id = $matches[1];
}

if (!empty($video_url)) :
    if (!empty($youtube_id)) : ?>
        <div class="mypixellab-bg-video-wrap">
            <iframe
                src="https://www.youtube.com/embed/<?php echo esc_attr($youtube_id); ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo esc_attr($youtube_id); ?>&controls=0&showinfo=0&rel=0&modestbranding=1"
                frameborder="0"
                allow="autoplay; loop; muted"
                allowfullscreen
                style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
            </iframe>
        </div>
    <?php
    elseif (preg_match('/\.(mp4|webm)(\?.*)?$/i', $video_url)) : ?>
        <div class="mypixellab-bg-video-wrap">
            <video autoplay loop muted playsinline
                   style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                <source src="<?php echo esc_url($video_url); ?>" type="video/<?php echo pathinfo($video_url, PATHINFO_EXTENSION); ?>">
                Your browser does not support the video tag.
            </video>
        </div>
    <?php else : ?>
        <!-- Invalid video URL format -->
        <div style="color:red; padding:10px;">Invalid video format. Use YouTube or direct .mp4/.webm</div>
    <?php endif;
endif;
?>





        <?php if ($bg_image_url && $atts['bg_effect'] === 'parallax') : ?>
            <div class="mypixellab-parallax-bg rellax" data-rellax-speed="-2"
                 style="background-image: url('<?php echo esc_url($bg_image_url); ?>'); background-size:cover; background-position:center center; background-repeat:no-repeat; position:absolute; top:0; left:0; right:0; bottom:0; z-index:0;">
            </div>
        <?php elseif ($bg_image_url && $atts['bg_effect'] !== 'fixed') : ?>
            <div class="mypixellab-static-bg"
                 style="background-image: url('<?php echo esc_url($bg_image_url); ?>'); background-size:cover; background-position:center center; background-repeat:no-repeat; position:absolute; top:0; left:0; right:0; bottom:0; z-index:0;">
            </div>
        <?php endif; ?>

        <?php if ($overlay_style) : ?>
            <div class="mypixellab-bg-overlay" style="<?php echo esc_attr($overlay_style); ?> position:absolute; top:0; left:0; right:0; bottom:0; z-index:1;"></div>
        <?php endif; ?>

        <div class="mypixellab-bg-inner container" style="position:relative; z-index:2; padding:80px 15px; text-align:<?php echo esc_attr($atts['text_align']); ?>;">
            <?php if ($atts['title_text']) : ?>
                <h2 style="<?php echo esc_attr($title_style); ?>"><?php echo esc_html($atts['title_text']); ?></h2>
            <?php endif; ?>
            <?php if ($atts['paragraph_text']) : ?>
                <p style="<?php echo esc_attr($para_style); ?>"><?php echo esc_html($atts['paragraph_text']); ?></p>
            <?php endif; ?>

<?php
$link = vc_build_link($atts['button_link']);

if (
    !empty($atts['button_text']) &&
    !empty($link['url']) &&
    $link['url'] !== '||'
) :
    $btn_style = '';
    $btn_style .= $atts['button_text_color'] ? 'color:' . esc_attr($atts['button_text_color']) . ';' : 'color:#fff;';
    $btn_style .= $atts['button_bg_color'] ? 'background-color:' . esc_attr($atts['button_bg_color']) . ';' : 'background-color:#0073aa;';

    // Add a unique class to support inline hover color
    $unique_class = 'mypixellab-bg-btn-' . uniqid();
    ?>
    <a href="<?php echo esc_url($link['url']); ?>"
       target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
       rel="<?php echo esc_attr($link['rel'] ?? ''); ?>"
       class="mypixellab-bg-btn <?php echo esc_attr($unique_class); ?>"
       style="<?php echo esc_attr($btn_style); ?>">
        <?php echo esc_html($atts['button_text']); ?>
    </a>

    <?php if (!empty($atts['button_hover_bg_color'])) : ?>
        <style>
            .<?php echo esc_attr($unique_class); ?>:hover {
                background-color: <?php echo esc_attr($atts['button_hover_bg_color']); ?> !important;
                opacity: 1 !important; /* override global fade */
            }
        </style>
    <?php endif; ?>
<?php endif; ?>




            <?php echo do_shortcode($content); ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
