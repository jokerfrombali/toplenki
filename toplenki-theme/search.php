<?php if (!defined('ABSPATH')) exit; get_header(); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><div class="block"><h1>Поиск: «<?php echo esc_html(get_search_query()); ?>»</h1>
<?php if (have_posts()): ?><div class="grid"><?php while (have_posts()): the_post(); get_template_part('parts/card'); endwhile; ?></div><div class="pager"><?php echo paginate_links(array('prev_text' => '←', 'next_text' => '→')); ?></div>
<?php else: ?><p>Ничего не найдено. Оставьте заявку — подберём плёнку под вашу задачу.</p><?php tl_form(array('subject' => get_search_query())); ?><?php endif; ?></div></div>
<?php get_footer();
