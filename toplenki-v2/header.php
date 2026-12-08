<?php if (!defined('ABSPATH')) exit; $cats = tl_top_cats(); ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">К содержимому</a>
<div class="top"><div class="wrap top__in"><span><?php echo esc_html(tl_opt('hours')); ?> · Москва и вся Россия</span><span><a href="<?php echo esc_attr(tl_tel(tl_opt('phone1'))); ?>"><?php echo esc_html(tl_opt('phone1')); ?></a></span></div></div>
<header class="hdr"><div class="wrap hdr__in">
  <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="ТОП плёнки — на главную"><img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo-mark.svg')); ?>" width="42" height="42" alt=""><span><b>ТОП</b> плёнки<small>оконные и защитные плёнки</small></span></a>
  <div class="catbtn"><button type="button" aria-expanded="false" aria-controls="mega">☰ Каталог</button>
    <div class="mega" id="mega"><?php foreach ($cats as $c): ?><div><a class="mega__h" href="<?php echo esc_url(get_permalink($c)); ?>"><?php echo esc_html($c->post_title); ?></a><?php foreach (tl_kids($c->ID, array('подкатегория')) as $k): ?><a href="<?php echo esc_url(get_permalink($k)); ?>"><?php echo esc_html($k->post_title); ?></a><?php endforeach; ?></div><?php endforeach; ?></div></div>
  <form class="search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Silver 15, бронепленка, матовая…" aria-label="Поиск"><button type="submit">Найти</button></form>
  <a class="btn" href="<?php echo esc_url(home_url('/calculator/')); ?>">Рассчитать</a>
</div>
<nav class="nav" aria-label="Основное меню"><div class="wrap nav__in">
<?php foreach (array('catalog' => 'Каталог', 'uslugi' => 'Услуги монтажа', 'prices' => 'Цены', 'calculator' => 'Калькулятор', 'opt' => 'Опт', 'blog' => 'База знаний', 'o-kompanii' => 'О компании', 'kontakty' => 'Контакты') as $s => $t): $p = get_page_by_path($s); if ($p): ?><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html($t); ?></a><?php endif; endforeach; ?>
</div></nav></header>
<main id="main">
