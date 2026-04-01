<?php
/**
 * Global Footer (required by WP)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Detect if this is the full-width page
$is_full_width = is_page_template( 'page-full-width.php' );
set_query_var( 'is_full_width_footer', $is_full_width ); // Pass to footer-main.php

get_template_part( 'template-parts/footer/footer', 'main' );

wp_footer(); ?>
</body>
</html>
