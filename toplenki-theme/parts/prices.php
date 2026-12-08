<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><article class="block"><h1><?php echo esc_html(get_post_meta($id, '_tl_h1', true) ?: get_the_title()); ?></h1>
<p>Ориентировочные цены на рулоны и отрезы. Точную стоимость и наличие подтверждает менеджер, монтаж считается за м² после замера. <a href="<?php echo esc_url(home_url('/calculator/')); ?>">Рассчитать плёнку</a>.</p>
<?php foreach (tl_top_cats() as $c): $pp = tl_all_products($c->ID); if (!$pp) continue; ?>
<h2><?php echo esc_html($c->post_title); ?></h2><div class="tblwrap"><table class="tbl"><thead><tr><th>Плёнка</th><th>Размеры</th><th>Цена от</th></tr></thead><tbody>
<?php foreach ($pp as $p): $r = tl_price_range($p->ID); ?><tr><td><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html($p->post_title); ?></a></td><td><?php echo $r ? esc_html(implode(' · ', array_map(function ($x) { return $x[0]; }, $r[2]))) : '—'; ?></td><td><?php echo $r ? esc_html(tl_money($r[0])) : 'по запросу'; ?></td></tr><?php endforeach; ?></tbody></table></div><?php endforeach; ?>
<div class="desc"><?php the_content(); ?></div></article><?php get_template_part('parts/cta'); ?><section class="block" id="kp"><h2>Запросить актуальный прайс</h2><?php tl_form(array('subject' => 'Актуальный прайс')); ?></section></div>
