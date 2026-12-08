<?php if (!defined('ABSPATH')) exit; global $post; $id = get_the_ID(); $pr = tl_price_range($id);
$props = json_decode((string) get_post_meta($id, '_tl_props', true), true) ?: array();
$tone = get_post_meta($id, '_tl_tone', true); $h1 = get_post_meta($id, '_tl_h1', true) ?: get_the_title();
$sibs = array(); if ($post->post_parent) { foreach (tl_kids($post->post_parent, array('товар')) as $s) if ($s->ID !== $id) $sibs[] = $s; $sibs = array_slice($sibs, 0, 4); } ?>
<div class="wrap"><?php tl_breadcrumbs(); ?>
<article class="block"><h1><?php echo esc_html($h1); ?></h1>
<div class="prod"><div class="prod__sw" style="background:<?php echo esc_attr(tl_swatch($tone)); ?>"><span>Образец тона — ориентир. Цвет на стекле зависит от освещения</span></div>
<div><div class="prod__price"><?php echo $pr ? 'от ' . esc_html(tl_money($pr[0])) : 'Цена по запросу'; ?></div>
<p class="prod__note">Цена зависит от размера рулона или отреза. Это ориентир по прайсу: менеджер подтвердит наличие и стоимость.</p>
<div class="prod__cta"><a class="btn btn--lg" data-rfq href="#kp">Заказать или уточнить цену</a><a class="btn btn--lg btn--ghost" href="<?php echo esc_attr(tl_tel(tl_opt('phone1'))); ?>"><?php echo esc_html(tl_opt('phone1')); ?></a></div>
<ul class="badges"><li>Рулоны и отрезы</li><li>Доставка по России</li><li>Монтаж в Москве и МО</li></ul></div></div>
<?php if ($pr): ?><h2>Размеры и цены</h2><table class="tbl"><thead><tr><th>Размер</th><th>Цена, ориентир</th></tr></thead><tbody><?php foreach ($pr[2] as $r): ?><tr><td><?php echo esc_html($r[0]); ?></td><td><?php echo esc_html(tl_money($r[1])); ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
<?php if ($props): ?><h2>Характеристики</h2><table class="tbl"><tbody><?php foreach ($props as $r): ?><tr><th><?php echo esc_html($r[0]); ?></th><td><?php echo esc_html($r[1]); ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
<?php $c = trim(get_post_field('post_content', $id)); if ($c): ?><div class="desc"><?php echo apply_filters('the_content', $c); ?></div><?php endif; ?></article>
<?php if ($sibs): ?><section class="block"><h2>Похожие плёнки</h2><div class="grid"><?php foreach ($sibs as $post) { setup_postdata($post); get_template_part('parts/card'); } wp_reset_postdata(); ?></div></section><?php endif; ?>
<section class="block" id="kp"><h2>Запросить цену: <?php the_title(); ?></h2><?php tl_form(array('subject' => get_the_title())); ?></section></div>
