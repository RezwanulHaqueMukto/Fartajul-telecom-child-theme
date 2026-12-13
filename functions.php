<?php

// ?####ADDING THE FILES######
add_action( 'wp_enqueue_scripts', 'rez_test_enqueue_styles' );
function rez_test_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style')
    );

	//  adding lenis smooth scroll library
	 	wp_enqueue_style( 'lenis', 'https://unpkg.com/lenis@1.3.11/dist/lenis.css', array(), '1.3.11' );
	wp_enqueue_script( 'lenis', 'https://unpkg.com/lenis@1.3.11/dist/lenis.min.js', array(), '1.3.11', true );

	wp_add_inline_script( 'lenis', "
		if ( typeof Lenis !== 'undefined' ) {
			const lenis = new Lenis({
				duration: 1.2,
				smoothWheel: true,
			});
			function raf( time ) {
				lenis.raf( time );
				requestAnimationFrame( raf );
			}
			requestAnimationFrame( raf );
		}
	" );
}


//? adding plus and minus sign to the quantity field in woocommerce
//? Add the buttons around the quantity input
add_action('woocommerce_before_quantity_input_field', function () {
    echo '<button type="button" class="qty-btn qty-minus">−</button>';
});
add_action('woocommerce_after_quantity_input_field', function () {
    echo '<button type="button" class="qty-btn qty-plus">+</button>';
});

// Make them work
add_action('wp_footer', function () { ?>
<script>
jQuery(function ($) {
  $(document).on('click', '.qty-btn', function () {
    var $q = $(this).closest('.quantity').find('input.qty');
    var v = parseFloat($q.val()) || 0;
    var step = parseFloat($q.attr('step')) || 1;
    var min = parseFloat($q.attr('min')); if (isNaN(min)) min = 0;
    var max = parseFloat($q.attr('max'));
    v = $(this).hasClass('qty-plus') ? v + step : v - step;
    if (v < min) v = min;
    if (!isNaN(max) && v > max) v = max;
    $q.val(v).trigger('change');
  });
});
</script>
<style>
.quantity { display: flex; align-items: center; }
.qty-btn { width: 36px; height: 40px; border: 1px solid #ddd; background: #f7f7f7; cursor: pointer; font-size: 18px; }
.quantity input.qty { height: 40px; width: 60px; text-align: center; border-radius: 0; margin: 0; -moz-appearance: textfield; }
.quantity input.qty::-webkit-outer-spin-button,
.quantity input.qty::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
</style>
<?php });

//? add mobile sticky header 
//? ##################################

/**
 * Sticky header after 400px scroll - tablet & mobile only.
 */
add_action( 'wp_head', function () { ?>
	<style id="sticky-400-css">
		@media (max-width: 1024px) {
			#sticky-header {
				position: relative !important;
				top: auto !important;
				width: 100% !important;
			}
			#sticky-header.is-fixed {
				position: fixed !important;
				top: 0 !important;
				left: 0;
				right: 0;
				z-index: 9999;
				background: #fff; /* match your header color */
				box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
			}
			.admin-bar #sticky-header.is-fixed { top: 46px !important; }
		}
	</style>
<?php } );

add_action( 'wp_footer', function () { ?>
	<script id="sticky-400-js">
	jQuery(function ($) {
		var $header   = $('#sticky-header');
		var threshold = 350;
		var maxWidth  = 1024;

		if (!$header.length) return;

		function toggleSticky() {
			var $wrapper = $header.parent();
			var active   = window.innerWidth <= maxWidth;
			var scrolled = $(window).scrollTop() > threshold;

			if (active && scrolled && !$header.hasClass('is-fixed')) {
				$wrapper.css('height', $header.outerHeight());
				$header.addClass('is-fixed');
			} else if ((!active || !scrolled) && $header.hasClass('is-fixed')) {
				$header.removeClass('is-fixed');
				$wrapper.css('height', '');
			}
		}

		$(window).on('scroll resize', toggleSticky);
		toggleSticky();
	});
	</script>
<?php }, 99 );

/**
 * Remove the default product brand display and add a custom one.
 */
add_action( 'init', function () {
	remove_action( 'shoppingcart_display_front_page_product_brand', 'shoppingcart_frontpage_product_brand' );
	add_action( 'shoppingcart_display_front_page_product_brand', 'shoppingcart_child_frontpage_product_brand' );
} );

function shoppingcart_child_frontpage_product_brand() {
	if ( ! function_exists( 'shoppingcart_get_theme_options' ) ) {
		return;
	}
	$s           = shoppingcart_get_theme_options();
	$title       = isset( $s['shoppingcart_features_title'] ) ? $s['shoppingcart_features_title'] : '';
	$description = isset( $s['shoppingcart_features_description'] ) ? $s['shoppingcart_features_description'] : '';
	$total       = isset( $s['shoppingcart_total_brand_features'] ) ? absint( $s['shoppingcart_total_brand_features'] ) : 0;
	$disabled    = isset( $s['shoppingcart_disable_product_brand'] ) ? $s['shoppingcart_disable_product_brand'] : 0;

	if ( $disabled != 0 ) {
		return;
	}

	$items = array();

	// 1) WooCommerce Brands (needs Woo 9.6+). Filter by image first, then limit.
	if ( taxonomy_exists( 'product_brand' ) ) {
		$brands = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => false ) );
		if ( ! is_wp_error( $brands ) ) {
			foreach ( $brands as $brand ) {
				$img  = wp_get_attachment_image_src( get_term_meta( $brand->term_id, 'thumbnail_id', true ), 'shoppingcart-featured-brand-image' );
				$link = get_term_link( $brand );
				if ( ! empty( $img[0] ) && ! is_wp_error( $link ) ) {
					$items[] = array( 'name' => $brand->name, 'link' => $link, 'img' => $img[0] );
				}
			}
		}
	}

	// 2) Fallback: the original Customizer-selected categories.
	if ( empty( $items ) ) {
		for ( $i = 1; $i <= $total; $i++ ) {
			$key = 'shoppingcart_featured_product_brand_' . $i;
			if ( empty( $s[ $key ] ) || $s[ $key ] === '-' ) {
				continue;
			}
			$term = get_term( $s[ $key ] );
			if ( ! $term || is_wp_error( $term ) ) {
				continue;
			}
			$img  = wp_get_attachment_image_src( get_term_meta( $term->term_id, 'thumbnail_id', true ), 'shoppingcart-featured-brand-image' );
			$link = get_term_link( $term );
			if ( ! empty( $img[0] ) && ! is_wp_error( $link ) ) {
				$items[] = array( 'name' => $term->name, 'link' => $link, 'img' => $img[0] );
			}
		}
	}

	// Apply the limit after filtering.
	if ( $total > 0 ) {
		$items = array_slice( $items, 0, $total );
	}

	// 3) Nothing to show and no title/description: render nothing at all.
	if ( empty( $items ) && $title == '' && $description == '' ) {
		return;
	} ?>
	<div class="brand-content-box">
		<div class="wrap">
			<div class="brand-wrap">
			<?php
			if ( $title != '' || $description != '' ) {
				echo '<div class="box-header">';
				if ( $title != '' ) { ?>
					<h2 class="box-title"><?php echo esc_html( $title ); ?> </h2>
				<?php }
				if ( $description != '' ) { ?>
					<p class="box-sub-title"><?php echo esc_html( $description ); ?></p>
				<?php }
				echo '</div><!-- end .box-header -->';
			}
			if ( ! empty( $items ) ) { ?>
				<div class="brand-slider">
					<ul class="slides">
						<?php foreach ( $items as $item ) { ?>
							<li>
								<a href="<?php echo esc_url( $item['link'] ); ?>" title="<?php echo esc_attr( $item['name'] ); ?>">
									<img src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" />
								</a>
							</li>
						<?php } ?>
					</ul>
				</div><!-- end .brand-slider -->
			<?php } ?>
			</div><!-- end .brand-wrap -->
		</div><!-- end .wrap -->
	</div><!-- end .brand-content-box -->
	<?php
	wp_reset_postdata();
}