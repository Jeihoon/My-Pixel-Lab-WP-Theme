<?php
/**
 * Theme Customizer Settings for MyPixelLab
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function mypixellab_customize_register( $wp_customize ) {

    // ─────────────────────────────
    // Panel: Theme Settings
    // ─────────────────────────────
    $wp_customize->add_panel( 'mypixellab_theme_panel', [
        'title'       => __( 'MyPixelLab Settings', 'mypixellab' ),
        'description' => __( 'Customize theme colors and features.', 'mypixellab' ),
        'priority'    => 160,
    ] );

// ─────────────────────────────
// Section: Colors
// ─────────────────────────────
$wp_customize->add_section( 'mypixellab_colors_section', [
    'title'    => __( 'Theme Colors', 'mypixellab' ),
    'panel'    => 'mypixellab_theme_panel',
    'priority' => 10,
] );

// Accent (Primary) Color
$wp_customize->add_setting( 'mypixellab_accent_color', [
    'default'           => '#3aa98f',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_accent_color',
    [
        'label'    => __( 'Primary Color', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_accent_color',
    ]
) );

// Light Accent Color
$wp_customize->add_setting( 'mypixellab_light_accent_color', [
    'default'           => '#F5F3EC', // soft cream suggested
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_light_accent_color',
    [
        'label'    => __( 'Light Accent Color', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_light_accent_color',
    ]
) );

// Dark Accent Color
$wp_customize->add_setting( 'mypixellab_dark_accent_color', [
    'default'           => '#1E1E1E', // dark charcoal suggested
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_dark_accent_color',
    [
        'label'    => __( 'Dark Accent Color', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_dark_accent_color',
    ]
) );

// Secondary Color
$wp_customize->add_setting( 'mypixellab_secondary_color', [
    'default'           => '#395C70',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_secondary_color',
    [
        'label'    => __( 'Secondary Color', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_secondary_color',
    ]
) );

// Body Background Color
$wp_customize->add_setting( 'mypixellab_body_bg_color', [
    'default'           => '#ffffff',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_body_bg_color',
    [
        'label'    => __( 'Body Background Color', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_body_bg_color',
    ]
) );

// Header Text Color
$wp_customize->add_setting( 'mypixellab_header_text_color', [
    'default'           => '#B99E64',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_header_text_color',
    [
        'label'    => __( 'Header Text Color (H1–H6)', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_header_text_color',
    ]
) );

// Body Font Color
$wp_customize->add_setting( 'mypixellab_body_text_color', [
    'default'           => '#222222',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'refresh',
] );

$wp_customize->add_control( new WP_Customize_Color_Control(
    $wp_customize,
    'mypixellab_body_text_color',
    [
        'label'    => __( 'Body Text Color', 'mypixellab' ),
        'section'  => 'mypixellab_colors_section',
        'settings' => 'mypixellab_body_text_color',
    ]
) );


    // ─────────────────────────────
    // Section: Header Info (Subtitle, Phone, Email)
    // ─────────────────────────────
    $wp_customize->add_section( 'mypixellab_header_info_section', [
        'title'    => __( 'Header Info', 'mypixellab' ),
        'panel'    => 'mypixellab_theme_panel',
        'priority' => 20,
    ] );

    // Subtitle
    $wp_customize->add_setting( 'mypixellab_subtitle', [
        'default'           => "ART DIRECTION\nDESIGN",
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );

    $wp_customize->add_control( 'mypixellab_subtitle', [
        'label'    => __( 'Subtitle (use \\n for line breaks)', 'mypixellab' ),
        'section'  => 'mypixellab_header_info_section',
        'type'     => 'textarea',
    ] );

    // Phone
    $wp_customize->add_setting( 'mypixellab_contact_phone', [
        'default'           => '(+706) 898–0751',
        'sanitize_callback' => 'sanitize_text_field',
    ] );

    $wp_customize->add_control( 'mypixellab_contact_phone', [
        'label'    => __( 'Phone Number', 'mypixellab' ),
        'section'  => 'mypixellab_header_info_section',
        'type'     => 'text',
    ] );

    // Email
    $wp_customize->add_setting( 'mypixellab_contact_email', [
        'default'           => 'hayley.design@gmail.com',
        'sanitize_callback' => 'sanitize_email',
    ] );

    $wp_customize->add_control( 'mypixellab_contact_email', [
        'label'    => __( 'Email Address', 'mypixellab' ),
        'section'  => 'mypixellab_header_info_section',
        'type'     => 'email',
    ] );

// ─────────────────────────────
// Section: Social Media Links
// ─────────────────────────────
$wp_customize->add_section( 'mypixellab_social_section', [
    'title'    => __( 'Social Media', 'mypixellab' ),
    'panel'    => 'mypixellab_theme_panel',
    'priority' => 30,
] );

$social_platforms = [
    'facebook'  => 'Facebook URL',
    'twitter'   => 'Twitter URL',
    'youtube'   => 'YouTube URL',
    'instagram' => 'Instagram URL',
    'linkedin'  => 'LinkedIn URL', // ✅ LinkedIn added here
];

foreach ( $social_platforms as $slug => $label ) {
    $wp_customize->add_setting( "mypixellab_{$slug}_url", [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );

    $wp_customize->add_control( "mypixellab_{$slug}_url", [
        'label'   => __( $label, 'mypixellab' ),
        'section' => 'mypixellab_social_section',
        'type'    => 'url',
    ] );
}

foreach ( $social_platforms as $slug => $label ) {
    $wp_customize->add_setting( "mypixellab_{$slug}_url", [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );

    $wp_customize->add_control( "mypixellab_{$slug}_url", [
        'label'   => __( $label, 'mypixellab' ),
        'section' => 'mypixellab_social_section',
        'type'    => 'url',
    ] );
            // ─────────────────────────────
    // Section: Logo Settings
    // ─────────────────────────────
    $wp_customize->add_section( 'mypixellab_logo_section', [
        'title'    => __( 'Logo Settings', 'mypixellab' ),
        'panel'    => 'mypixellab_theme_panel',
        'priority' => 40,
    ] );

    // Default Logo
    $wp_customize->add_setting( 'mypixellab_default_logo', [
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( new WP_Customize_Image_Control(
        $wp_customize,
        'mypixellab_default_logo',
        [
            'label'    => __( 'Default Logo', 'mypixellab' ),
            'section'  => 'mypixellab_logo_section',
            'settings' => 'mypixellab_default_logo',
        ]
    ) );

    // Sticky Logo
    $wp_customize->add_setting( 'mypixellab_sticky_logo', [
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( new WP_Customize_Image_Control(
        $wp_customize,
        'mypixellab_sticky_logo',
        [
            'label'    => __( 'Sticky Logo', 'mypixellab' ),
            'section'  => 'mypixellab_logo_section',
            'settings' => 'mypixellab_sticky_logo',
        ]
    ) );

    // Transparent Header Logo
    $wp_customize->add_setting( 'mypixellab_transparent_logo', [
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( new WP_Customize_Image_Control(
        $wp_customize,
        'mypixellab_transparent_logo',
        [
            'label'    => __( 'Transparent Header Logo', 'mypixellab' ),
            'section'  => 'mypixellab_logo_section',
            'settings' => 'mypixellab_transparent_logo',
        ]
    ) );

    // Logo Width (Desktop)
    $wp_customize->add_setting( 'mypixellab_logo_width', [
        'default'           => 180,
        'sanitize_callback' => 'absint',
    ] );
    $wp_customize->add_control( 'mypixellab_logo_width', [
        'label'       => __( 'Logo Width (px)', 'mypixellab' ),
        'section'     => 'mypixellab_logo_section',
        'type'        => 'number',
        'input_attrs' => [
            'min' => 50,
            'max' => 600,
            'step' => 1,
        ],
    ] );

    }

}
add_action( 'customize_register', 'mypixellab_customize_register' );
