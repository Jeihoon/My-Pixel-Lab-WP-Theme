<?php
/**
 * Page Options Metabox for MyPixelLab Theme
 */

// ─────────────────────────────
// 1. Register the Metabox
// ─────────────────────────────
function mypixellab_add_page_options_meta_box() {
    add_meta_box(
        'mypixellab_page_options',
        'Page Display Options',
        'mypixellab_render_page_options_meta_box',
        'page',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'mypixellab_add_page_options_meta_box' );

// ─────────────────────────────
// 2. Render the Metabox Content
// ─────────────────────────────
function mypixellab_render_page_options_meta_box( $post ) {
    $show_title      = get_post_meta( $post->ID, '_mypixellab_show_title', true );
    $show_breadcrumb = get_post_meta( $post->ID, '_mypixellab_show_breadcrumb', true );

    wp_nonce_field( 'mypixellab_save_page_options', 'mypixellab_page_options_nonce' );
    ?>
    <p>
        <label>
            <input type="checkbox" name="mypixellab_show_title" value="1" <?php checked( $show_title, '1' ); ?> />
            Show Page Title
        </label>
    </p>
    <p>
        <label>
            <input type="checkbox" name="mypixellab_show_breadcrumb" value="1" <?php checked( $show_breadcrumb, '1' ); ?> />
            Show Breadcrumb
        </label>
    </p>
    <?php
}

// ─────────────────────────────
// 3. Save the Metabox Values
// ─────────────────────────────
function mypixellab_save_page_options( $post_id ) {
    if (
        ! isset( $_POST['mypixellab_page_options_nonce'] ) ||
        ! wp_verify_nonce( $_POST['mypixellab_page_options_nonce'], 'mypixellab_save_page_options' )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    if ( isset( $_POST['post_type'] ) && 'page' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_page', $post_id ) ) return;
    }

    // Show title
    if ( isset( $_POST['mypixellab_show_title'] ) ) {
        update_post_meta( $post_id, '_mypixellab_show_title', '1' );
    } else {
        delete_post_meta( $post_id, '_mypixellab_show_title' );
    }

    // Show breadcrumb
    if ( isset( $_POST['mypixellab_show_breadcrumb'] ) ) {
        update_post_meta( $post_id, '_mypixellab_show_breadcrumb', '1' );
    } else {
        delete_post_meta( $post_id, '_mypixellab_show_breadcrumb' );
    }
}
add_action( 'save_post', 'mypixellab_save_page_options' );
