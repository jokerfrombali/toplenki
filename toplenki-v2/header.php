<?php if (!defined('ABSPATH')) exit; $cats = tl_top_cats(); ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">К содержимому</a>
<header class="hdr"><div class="hdr__in hdr__row">
  <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="ТОП плёнки — на главную"><img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo-mark.svg')); ?>" width="42" height="42" alt=""><span><b>ТОП</b> плёнки<small>оконные и защитные плёнки</small></span></a>
  <div class="catbtn"><button type="button" aria-expanded="false" aria-controls="mega"><svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M3 6h18v2H3zm0 5h12v2H3zm0 5h18v2H3z"/></svg> Каталог</button>
    <div class="mega" id="mega"><?php foreach ($cats as $c): ?><div><a class="mega__h" href="<?php echo esc_url(get_permalink($c)); ?>"><?php echo esc_html($c->post_title); ?></a><?php foreach (tl_kids($c->ID, array('подкатегория')) as $k): ?><a href="<?php echo esc_url(get_permalink($k)); ?>"><?php echo esc_html($k->post_title); ?></a><?php endforeach; ?></div><?php endforeach; ?></div></div>
  <nav class="hnav" aria-label="Основное меню"><?php foreach (array('uslugi' => 'Услуги монтажа', 'prices' => 'Цены', 'calculator' => 'Калькулятор', 'portfolio' => 'Работы', 'opt' => 'Опт', 'blog' => 'База знаний', 'kontakty' => 'Контакты') as $s => $t): $p = get_page_by_path($s); if ($p): ?><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html($t); ?></a><?php endif; endforeach; ?></nav>
  <div class="hright">
    <form class="search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Silver 15, бронепленка…" aria-label="Поиск"><button type="submit" aria-label="Найти">⌕</button></form>
    <a class="hphone" href="<?php echo esc_attr(tl_tel(tl_opt('phone1'))); ?>"><i></i><?php echo esc_html(tl_opt('phone1')); ?></a>
    <a class="hsoc" href="https://t.me/+79197772045" rel="noopener" aria-label="Telegram"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M21.9 4.3 18.7 19.5c-.2 1-.9 1.3-1.7.8l-4.8-3.6-2.3 2.3c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.4 13 1.7 11.500c-1-.3-1-1 .2-1.500L20.200 3.400c.9-.3 1.700.2 1.700.9z"/></svg></a>
    <a class="hsoc" href="https://wa.me/79197772045" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.600 15L2 22l5.200-1.400A10 10 0 1 0 12 2zm5.200 14.200c-.2.600-1.300 1.200-1.800 1.200-.5.100-1 .2-3.300-.7-2.800-1.200-4.600-4-4.700-4.200-.1-.2-1.100-1.500-1.100-2.800s.7-2 1-2.300c.2-.3.500-.3.700-.3h.5c.2 0 .4 0 .6.500l.8 2c.1.200.1.300 0 .500l-.3.400-.4.400c-.1.200-.3.300-.1.600.2.300.8 1.300 1.700 2.100 1.200 1 2.100 1.300 2.400 1.500.3.100.4.100.6-.1l.8-1c.2-.3.400-.2.600-.1l1.900.9c.3.100.5.200.5.300.1.200.1.700-.1 1.300z"/></svg></a>
  </div>
</div></header>
<main id="main">
