<?php
/**
 * Theme setup, styles, scripts, and CSS variables for MyPixelLab
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ─────────────────────────────
// Theme Support
// ─────────────────────────────
function mypixellab_theme_support() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo', [
        'height' => 100,
        'width'  => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );

    register_nav_menus([
        'main_menu'   => __( 'Main Menu', 'mypixellab' ),
        'footer_menu' => __( 'Footer Menu', 'mypixellab' ),
    ]);
}
add_action( 'after_setup_theme', 'mypixellab_theme_support' );


// ─────────────────────────────
// Enqueue CSS and JS
// ─────────────────────────────
function mypixellab_enqueue_assets() {
    // Core Theme Styles
    wp_enqueue_style( 'mypixellab-style', get_stylesheet_uri() );
    wp_enqueue_style( 'mypixellab-main-style', get_template_directory_uri() . '/assets/css/style.css', [], null );
    wp_enqueue_style( 'mypixellab-fonts', get_template_directory_uri() . '/assets/css/fonts.css', [], null );

    // Fonts & Icons
    wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], '6.5.0' );
    wp_enqueue_style( 'mypixellab-google-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap', [], null );

    // Swiper (conditionally enqueue Swiper settings later)
    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css', [], null );
    wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js', [], null, true );

    // Lightbox (basicLightbox)
    wp_enqueue_style( 'basiclightbox', 'https://cdn.jsdelivr.net/npm/basiclightbox@5/dist/basicLightbox.min.css', [], null );
    wp_enqueue_script( 'basiclightbox', 'https://cdn.jsdelivr.net/npm/basiclightbox@5/dist/basicLightbox.min.js', [], null, true );

    // VC Element Styles & Scripts
    wp_enqueue_style( 'mypixellab-hero-slider', get_template_directory_uri() . '/assets/css/hero-slider.css', [], '1.0' );
    wp_enqueue_style( 'mypixellab-homepage-slider', get_template_directory_uri() . '/assets/css/homepage-slider.css', [], '1.0' );
    wp_enqueue_script( 'mypixellab-homepage-slider', get_template_directory_uri() . '/assets/js/homepage-slider.js', ['jquery'], '1.0', true );

    wp_enqueue_style( 'mypixellab-card-box', get_template_directory_uri() . '/assets/css/card-box.css', [], '1.0' );
    wp_enqueue_style( 'mypixellab-faq-accordion', get_template_directory_uri() . '/assets/css/faq-accordion.css', [], '1.0' );
    wp_enqueue_script( 'mypixellab-faq-accordion', get_template_directory_uri() . '/assets/js/faq-accordion.js', [], '1.0', true );

    wp_enqueue_style( 'mypixellab-fancy-list', get_template_directory_uri() . '/assets/css/fancy-list.css', [], '1.0' );
    wp_enqueue_style( 'mypixellab-skill-slider', get_template_directory_uri() . '/assets/css/skills-slider.css', [], '1.0' );
    wp_enqueue_script( 'mypixellab-skill-slider', get_template_directory_uri() . '/assets/js/skills-slider.js', [], '1.0', true );

    wp_enqueue_style( 'mypixellab-masonry-gallery', get_template_directory_uri() . '/assets/css/masonry-gallery.css', [], '1.0' );
    wp_enqueue_script( 'mypixellab-masonry-gallery', get_template_directory_uri() . '/assets/js/masonry-gallery.js', ['jquery'], '1.0', true );

    wp_enqueue_style( 'mypixellab-experience-slider', get_template_directory_uri() . '/assets/css/experience-slider.css', [], '1.0' );
    wp_enqueue_script( 'mypixellab-experience-slider', get_template_directory_uri() . '/assets/js/experience-slider.js', ['jquery'], '1.0', true );

    wp_enqueue_style( 'mypixellab-timeline', get_template_directory_uri() . '/assets/css/timeline.css', [], '1.0' );
    wp_enqueue_script( 'mypixellab-timeline', get_template_directory_uri() . '/assets/js/timeline.js', ['jquery'], '1.0', true );
    
    wp_enqueue_style('mypixellab-fullwidth-background', get_template_directory_uri() . '/assets/css/fullwidth-background.css');
    
    // Load the CSS for the contact form
    wp_enqueue_style( 'mypixellab-contact-form', get_template_directory_uri() . '/assets/css/contact-form.css', [], '1.0' );

    // Load the JS for the contact form
    wp_enqueue_script( 'mypixellab-contact-form', get_template_directory_uri() . '/assets/js/contact-form.js', ['jquery'], '1.0', true );

    wp_localize_script( 'mypixellab-contact-form', 'mypixellab_ajax', [
    'ajax_url' => admin_url( 'admin-ajax.php' )
    ]);



    


    // ✅ NEW: Video Player
// In mypixellab_enqueue_assets()
wp_enqueue_style( 'mypixellab-video-player', get_template_directory_uri() . '/assets/css/video-player.css', [], '1.0' );
wp_enqueue_script( 'mypixellab-video-player-init', get_template_directory_uri() . '/assets/js/video-player.js', ['jquery', 'basiclightbox'], '1.0', true );



    // Main Theme JS
    wp_enqueue_script( 'mypixellab-main', get_template_directory_uri() . '/assets/js/main.js', ['jquery'], null, true );

    // Swiper Init
    if ( wp_script_is( 'swiper-js', 'enqueued' ) ) {
        wp_add_inline_script( 'swiper-js', "
            const defaultSwiper = new Swiper('.swiper', {
                loop: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev'
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true
                }
            });

            const homepageSwiper = new Swiper('.mypixel-slider', {
                loop: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev'
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true
                }
            });
        " );
    }
}
add_action( 'wp_enqueue_scripts', 'mypixellab_enqueue_assets' );

// ─────────────────────────────
// Dynamic Contact Form Options
// ─────────────────────────────
function mypixellab_submit_contact_form() {
    // Bail if missing expected data
    if ( empty($_POST['data']) ) {
        wp_send_json_error(['message' => 'No data received.']);
        return;
    }

    parse_str($_POST['data'], $data);

    // Sanitize inputs
    $to         = sanitize_email($data['form_receiver'] ?? '');
    $subject    = sanitize_text_field($data['form_subject'] ?? 'New Contact Form Submission');
    $name       = sanitize_text_field($data['name'] ?? '');
    $phone      = sanitize_text_field($data['phone'] ?? '');
    $email      = sanitize_email($data['email'] ?? '');
    $form_subj  = sanitize_text_field($data['subject'] ?? '');
    $msg        = sanitize_textarea_field($data['message'] ?? '');

    // Validate email and recipient
    if ( empty($to) || !is_email($to) ) {
        wp_send_json_error(['message' => 'Invalid recipient email.']);
        return;
    }

    // Email message
    $message = "Name: {$name}\n";
    $message .= "Phone: {$phone}\n";
    $message .= "Email: {$email}\n";
    $message .= "Subject: {$form_subj}\n\n";
    $message .= "Message:\n{$msg}";

    // Email headers with Reply-To
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email
    ];

    // Send email
    $success = wp_mail($to, $subject, $message, $headers);

    if ($success) {
        wp_send_json_success(['message' => '✅ Thank you! Your message has been sent.']);
    } else {
        wp_send_json_error(['message' => '❌ Failed to send message. Please try again later.']);
    }
}
add_action('wp_ajax_mypixellab_submit_contact_form', 'mypixellab_submit_contact_form');
add_action('wp_ajax_nopriv_mypixellab_submit_contact_form', 'mypixellab_submit_contact_form');




// ─────────────────────────────
// Dynamic Theme CSS Variables
// ─────────────────────────────
add_action( 'wp_head', function() {
    $accent    = get_theme_mod( 'mypixellab_accent_color', '#3aa98f' );
    $secondary = get_theme_mod( 'mypixellab_secondary_color', '#395C70' );
    $bg        = get_theme_mod( 'mypixellab_body_bg_color', '#ffffff' );
    $header    = get_theme_mod( 'mypixellab_header_text_color', '#B99E64' );
    $body      = get_theme_mod( 'mypixellab_body_text_color', '#222222' );
    $light     = get_theme_mod( 'mypixellab_light_accent_color', '#F5F3EC' );
    $dark      = get_theme_mod( 'mypixellab_dark_accent_color', '#1E1E1E' );

    echo "<style>
      :root {
        --ar-accent: {$accent};
        --secondary-color: {$secondary};
        --ar-body-bg: {$bg};
        --ar-header-color: {$header};
        --ar-body-text: {$body};
        --ar-light-accent: {$light};
        --ar-dark-accent: {$dark};
      }
      body {
        background-color: var(--ar-body-bg);
        color: var(--ar-body-text);
      }
      h1, h2, h3, h4, h5, h6 {
        color: var(--ar-header-color);
      }
    </style>";
});

add_action('vc_load_default_params', 'mypixellab_register_attach_video_param');
function mypixellab_register_attach_video_param() {
    vc_add_shortcode_param('attach_video', 'mypixellab_attach_video_form_field');
}
// ─────────────────────────────
// Enqueue rellax.min.js
// ─────────────────────────────
function mypixellab_enqueue_rellax() {
    wp_enqueue_script('rellax', 'https://cdnjs.cloudflare.com/ajax/libs/rellax/1.12.1/rellax.min.js', [], null, true);
    wp_add_inline_script('rellax', "
        document.addEventListener('DOMContentLoaded', function () {
            new Rellax('.mypixellab-parallax-bg', { speed: -2, center: true });
        });
    ");
}
add_action('wp_enqueue_scripts', 'mypixellab_enqueue_rellax');
