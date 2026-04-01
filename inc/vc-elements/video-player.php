<?php
if (!defined('ABSPATH')) exit;

/**
 * Register WPBakery Video Player Element
 */
add_action('vc_before_init', 'mypixellab_video_player_element');
function mypixellab_video_player_element() {
    vc_map([
        'name'        => __('Video Player', 'mypixellab'),
        'base'        => 'mypixellab_video_player',
        'category'    => __('MyPixelLab Elements', 'mypixellab'),
        'description' => __('Video Player With Lighbox Pop Up', 'mypixellab'),
        'icon' => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'params'      => [
            [
                'type'        => 'attach_image',
                'heading'     => __('Cover Image', 'mypixellab'),
                'param_name'  => 'cover_image',
            ],
            [
                'type'        => 'textfield',
                'heading'     => __('YouTube/Vimeo URL 0r Self-hosted URL', 'mypixellab'),
                'param_name'  => 'video_url',
            ],
            
            [
                'type'        => 'iconpicker',
                'heading'     => __('Play Icon', 'mypixellab'),
                'param_name'  => 'icon',
                'value'       => 'fas fa-play',
            ],
            [
                'type'        => 'colorpicker',
                'heading'     => __('Icon Color', 'mypixellab'),
                'param_name'  => 'icon_color',
                'value'       => '#ffffff',
            ]
        ]
    ]);
}

/**
 * Helper: Convert YouTube/Vimeo URL to embed
 */
function mypixellab_convert_to_embed_url($url) {
    if (strpos($url, 'youtube.com/watch?v=') !== false) {
        return preg_replace('/watch\?v=([^\&\?\/]+)/', 'embed/$1', $url);
    } elseif (strpos($url, 'youtu.be/') !== false) {
        return preg_replace('/youtu\.be\/([^\&\?\/]+)/', 'youtube.com/embed/$1', $url);
    } elseif (strpos($url, 'vimeo.com/') !== false) {
        return preg_replace('/vimeo\.com\/([^\&\?\/]+)/', 'player.vimeo.com/video/$1', $url);
    }
    return $url;
}

/**
 * Shortcode Output
 */
function mypixellab_video_player_shortcode($atts) {
    $atts = shortcode_atts([
        'cover_image'       => '',
        'video_url'         => '',
        'self_hosted_video' => '',
        'icon'              => 'fas fa-play',
        'icon_color'        => '#ffffff',
    ], $atts);

    // Get cover image
    $cover_url = wp_get_attachment_image_url($atts['cover_image'], 'full');
    if (!$cover_url) {
        $cover_url = 'https://via.placeholder.com/800x450';
    }

    // Build icon HTML
    $icon_html = '<span class="video-icon-circle" style="background-color: rgba(0,0,0,0.6); border-radius: 50%; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="' . esc_attr($atts['icon']) . '" style="color:' . esc_attr($atts['icon_color']) . '; font-size: 32px;"></i>
                  </span>';

    $video_html = '';

    // YouTube or Vimeo video
    if (!empty($atts['video_url'])) {
        $embed_url = mypixellab_convert_to_embed_url($atts['video_url']);
        $video_html = '<a href="' . esc_url($embed_url) . '" class="video-popup" aria-label="Play Video">
            <div class="video-thumbnail" style="background-image:url(\'' . esc_url($cover_url) . '\')">
                <div class="video-icon">' . $icon_html . '</div>
            </div>
        </a>';

    // Self-hosted video
    } elseif (!empty($atts['self_hosted_video']) && is_numeric($atts['self_hosted_video'])) {
        $video_src = wp_get_attachment_url($atts['self_hosted_video']);
        $video_html = '
        <div class="video-thumbnail self-hosted-trigger" style="background-image:url(\'' . esc_url($cover_url) . '\')" aria-label="Play Video">
            <div class="video-icon">' . $icon_html . '</div>
        </div>
        <video class="mypixellab-selfhosted" controls style="display:none; width:100%; max-width:1000px; margin-top: 20px; border-radius: 10px;">
            <source src="' . esc_url($video_src) . '" type="video/mp4">
            Your browser does not support the video tag.
        </video>';
    } else {
        return '<p style="color:red;">Please provide a video URL or upload a self-hosted video.</p>';
    }

    return '<div class="mypixellab-video-wrapper">' . $video_html . '</div>';
}
add_shortcode('mypixellab_video_player', 'mypixellab_video_player_shortcode');
