<?php

// ?####ADDING THE FILES######
add_action( 'wp_enqueue_scripts', 'rez_test_enqueue_styles' );
function rez_test_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style')
    );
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