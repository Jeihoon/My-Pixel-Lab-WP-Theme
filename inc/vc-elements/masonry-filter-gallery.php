<?php
/**
 * Masonry Filter Gallery element
 * File: /inc/vc-elements/masonry-gallery.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*--------------------------------------------------------------
# 1. Register element with WPBakery
--------------------------------------------------------------*/
add_action( 'vc_before_init', 'mypixellab_register_masonry_gallery' );
function mypixellab_register_masonry_gallery() {

	vc_map( [
		'name'        => 'Masonry Filter Gallery',
		'base'        => 'masonry_gallery',
		'category'    => 'MyPixelLab Elements',
		'icon'        => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
		'description' => 'Filerable Masonary Gallery Portfolio.',
		'params'      => [
			[
				'type'        => 'textfield',
				'heading'     => 'Gallery Title',
				'param_name'  => 'title',
			],
			[
				'type'        => 'param_group',
				'heading'     => 'Gallery Items',
				'param_name'  => 'items',
				'params'      => [
					[
						'type'       => 'attach_images',
						'heading'    => 'Images',
						'param_name' => 'images',
					],
					[
						'type'       => 'textfield',
						'heading'    => 'Category (for filter)',
						'param_name' => 'category',
					],
				],
			],
		],
	] );
}

/*--------------------------------------------------------------
# 2. Shortcode output
--------------------------------------------------------------*/
add_shortcode( 'masonry_gallery', 'mypixellab_masonry_gallery_shortcode' );
function mypixellab_masonry_gallery_shortcode( $atts ) {

	$atts        = vc_map_get_attributes( 'masonry_gallery', $atts );
	$items       = vc_param_group_parse_atts( $atts['items'] );
	$categories  = [];   // slug => label
	$all_images  = [];

	/* --- Build category list & image list --- */
	foreach ( $items as $item ) {
		$label_raw = trim( $item['category'] ?? '' );
		if ( $label_raw === '' ) {
			continue;
		}

		$slug = sanitize_title( $label_raw );   // e.g. "Web Design" → "web-design"
		$label = $label_raw;                    // preserve original casing

		// Save first occurrence of each category
		if ( ! isset( $categories[ $slug ] ) ) {
			$categories[ $slug ] = $label;
		}

		$image_ids = isset( $item['images'] ) ? explode( ',', $item['images'] ) : [];
		foreach ( $image_ids as $image_id ) {
			$all_images[] = [
				'image_id'     => (int) $image_id,
				'category_slug'=> $slug,
			];
		}
	}

	// Randomise image order
	shuffle( $all_images );

	/* --- Begin output buffer --- */
	ob_start(); ?>

	<div class="gallery-wrapper loading">
		<div class="content-box">
			<?php if ( ! empty( $atts['title'] ) ) : ?>
				<h2 class="gallery-title"><?php echo esc_html( $atts['title'] ); ?></h2>
			<?php endif; ?>

			<!-- Filter buttons -->
			<div class="gallery-filters">
				<button class="filter-btn active" data-filter="*">All</button>
				<?php
				foreach ( $categories as $slug => $label ) {
					printf(
						'<button class="filter-btn" data-filter=".%1$s">%2$s</button>',
						esc_attr( $slug ),
						esc_html( $label )
					);
				}
				?>
			</div>

			<!-- Masonry grid -->
			<div class="gallery-grid">
				<?php
				foreach ( $all_images as $img ) {
					$img_url = wp_get_attachment_image_url( $img['image_id'], 'large' );
					if ( ! $img_url ) {
						continue;
					}
					$slug = esc_attr( $img['category_slug'] );
					?>
					<div class="gallery-item <?php echo $slug; ?>" data-category="<?php echo $slug; ?>">
						<a href="<?php echo esc_url( $img_url ); ?>" class="lightbox-trigger">
							<img src="<?php echo esc_url( $img_url ); ?>" alt="" />
						</a>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>

	<?php
	return ob_get_clean();
}
