<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); ?>
<div class="wrap"><?php tl_breadcrumbs(); ?><article class="block"><h1><?php echo esc_html(get_post_meta($id, '_tl_h1', true) ?: get_the_title()); ?></h1>
<div class="calc" id="calc"><div class="calc__in"><h2>Размеры окон</h2><div id="calcrows"></div><button type="button" class="btn btn--ghost" id="addrow">+ Добавить окно</button>
<label>Ширина рулона<select id="roll"><option value="1.23">1,23 м</option><option value="1.52" selected>1,52 м</option><option value="1.82">1,82 м</option></select></label>
<label>Запас на подрезку, %<input type="number" id="reserve" value="10" min="0" max="30"></label></div>
<div class="calc__out"><h2>Результат</h2><dl><dt>Площадь стекла</dt><dd id="r_area">0 м²</dd><dt>С запасом</dt><dd id="r_res">0 м²</dd><dt>Погонных метров рулона</dt><dd id="r_len">0 м</dd><dt>Отрез 1,52×3 м (4,56 м²)</dt><dd id="r_m3">0 шт.</dd><dt>Рулон 1,52×30 м (45,6 м²)</dt><dd id="r_m30">0 шт.</dd></dl><p class="prod__note">Расчёт ориентировочный: полотна раскладываются по ширине рулона. Точный раскрой посчитает менеджер.</p></div></div>
<div class="desc"><?php the_content(); ?></div></article><?php get_template_part('parts/cta'); ?><section class="block" id="kp"><h2>Рассчитать точно и заказать</h2><?php tl_form(array('subject' => 'Расчёт плёнки по размерам')); ?></section></div>
