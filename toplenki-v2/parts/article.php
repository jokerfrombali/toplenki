<?php if (!defined('ABSPATH')) exit; global $post; $id = get_the_ID(); $draft = get_post_meta($id, '_tl_draft', true);
$sibs = array(); if ($post->post_parent) { foreach (tl_kids($post->post_parent, array('статья')) as $s) if ($s->ID !== $id) $sibs[] = $s; $sibs = array_slice($sibs, 0, 6); } ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><article class="block article"><h1><?php echo esc_html(get_post_meta($id, '_tl_h1', true) ?: get_the_title()); ?></h1>
<p class="meta">Обновлено: <?php echo esc_html(get_the_modified_date('j.m.Y')); ?> · Редакция «ТОП плёнки»</p>
<?php if ($draft): ?><div class="notice warn"><b>Черновик по ТЗ.</b> Структура статьи подготовлена по семантическому ядру, экспертный текст в работе. Страница закрыта от индексации.</div><?php endif; ?>
<div class="desc"><?php the_content(); ?></div></article>
<?php if ($sibs): ?><section class="block"><h2>Читайте также</h2><ul class="artlist"><?php foreach ($sibs as $s): ?><li><a href="<?php echo esc_url(get_permalink($s)); ?>"><?php echo esc_html($s->post_title); ?></a></li><?php endforeach; ?></ul></section><?php endif; ?>
<?php get_template_part('parts/related'); get_template_part('parts/cta'); ?><section class="block" id="kp"><h2>Нужна помощь с выбором?</h2><?php tl_form(array('compact' => true)); ?></section></div>
