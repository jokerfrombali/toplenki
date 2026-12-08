<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); $h1 = get_post_meta($id, '_tl_h1', true) ?: get_the_title();
$GLOBALS['tl_sf'] = array('prods' => tl_all_products($id), 'scope' => 'all', 'cur' => $id); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?>
<div class="shop__head"><h1><?php echo esc_html($h1); ?></h1><p>Выберите размер рулона или отреза, положите в корзину и оформите заказ: физлицам и компаниям, оплата СБП, картой, наличными или по счёту с НДС.</p></div>
<?php get_template_part('parts/storefront'); ?>
<?php $c = trim(get_post_field('post_content', $id)); if ($c): ?><section class="block desc"><?php echo apply_filters('the_content', $c); ?></section><?php endif; ?>
<?php get_template_part('parts/related'); get_template_part('parts/cta'); ?>
<section class="block" id="kp"><h2>Не нашли нужную плёнку?</h2><?php tl_form(array('subject' => 'Подбор плёнки из каталога')); ?></section>
</div>
