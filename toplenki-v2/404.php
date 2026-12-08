<?php if (!defined('ABSPATH')) exit; get_header(); ?>
<div class="wrap"><div class="block"><h1>Страница не найдена</h1><p>Такой страницы нет. Попробуйте поиск или откройте <a href="<?php echo esc_url(home_url('/catalog/')); ?>">каталог</a>.</p>
<form class="search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" name="s" placeholder="Что ищете?" aria-label="Поиск"><button type="submit">Найти</button></form></div></div>
<?php get_footer();
