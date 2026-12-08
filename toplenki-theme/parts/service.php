<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); $h1 = get_post_meta($id, '_tl_h1', true) ?: get_the_title(); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?>
<section class="phero phero--img" style="--img:url('<?php echo esc_url(tl_photo('installer')); ?>')"><div><h1><?php echo esc_html($h1); ?></h1><p><?php echo esc_html(get_post_meta($id, '_tl_desc', true)); ?></p>
<div class="phero__cta"><a class="btn btn--lg" data-rfq href="#kp">Вызвать замерщика</a><a class="btn btn--lg btn--ghost" href="<?php echo esc_attr(tl_tel(tl_opt('phone1'))); ?>"><?php echo esc_html(tl_opt('phone1')); ?></a></div></div></section>
<section class="trust"><div><b>Замер и расчёт</b>считаем площадь, подбираем плёнку</div><div><b>Монтаж под ключ</b>Москва и Московская область</div><div><b>Гарантия</b>на плёнку и работу</div><div><b>Сертификаты</b>документы на материалы</div></section>
<article class="block desc"><figure class="side"><img src="<?php echo esc_url(tl_photo($id % 2 ? 'family' : 'team')); ?>" alt="" loading="lazy" width="1200" height="800"></figure><?php the_content(); ?></article>
<?php get_template_part('parts/related'); get_template_part('parts/cta'); ?>
<section class="block" id="kp"><h2>Заявка на замер</h2><?php tl_form(array('subject' => $h1)); ?></section></div>
