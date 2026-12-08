<?php if (!defined('ABSPATH')) exit; $id = get_the_ID();
$h1 = get_post_meta($id, '_tl_h1', true) ?: get_the_title();
$subs = tl_kids($id, array('подкатегория', 'категория')); $prods = tl_kids($id, array('товар')); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?>
<section class="phero"><div><h1><?php echo esc_html($h1); ?></h1><p><?php echo esc_html(get_post_meta($id, '_tl_desc', true)); ?></p>
<div class="phero__cta"><a class="btn btn--lg" data-rfq href="#kp">Подобрать плёнку</a><a class="btn btn--lg btn--ghost" href="<?php echo esc_url(home_url('/calculator/')); ?>">Калькулятор</a></div></div></section>
<?php if ($subs): ?><section class="block"><h2>Разделы</h2><div class="chips"><?php foreach ($subs as $s): ?><a class="chip" href="<?php echo esc_url(get_permalink($s)); ?>"><?php echo esc_html($s->post_title); ?></a><?php endforeach; ?></div></section><?php endif; ?>
<?php if ($prods): ?><section class="block"><div class="block__head"><h2>Товары в разделе (<?php echo count($prods); ?>)</h2><input id="prodfilter" type="search" placeholder="Найти в разделе" aria-label="Фильтр товаров"></div>
<div class="grid" id="prodgrid"><?php global $post; foreach ($prods as $post) { setup_postdata($post); get_template_part('parts/card'); } wp_reset_postdata(); ?></div></section><?php endif; ?>
<?php $c = trim(get_post_field('post_content', $id)); if ($c): ?><section class="block desc"><?php echo apply_filters('the_content', $c); ?></section><?php endif; ?>
<?php get_template_part('parts/related'); get_template_part('parts/cta'); ?>
<section class="block" id="kp"><h2>Заявка на подбор и расчёт</h2><?php tl_form(array('subject' => $h1)); ?></section>
</div>
