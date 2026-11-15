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