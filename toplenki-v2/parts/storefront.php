<?php if (!defined('ABSPATH')) exit;
$prods = $GLOBALS['tl_sf']['prods']; $scope = $GLOBALS['tl_sf']['scope']; $cats = tl_top_cats(); $cur = $GLOBALS['tl_sf']['cur'];
$cnt = array(); $prices = array(); foreach ($prods as $p) { $s = tl_top_slug($p->ID); $cnt[$s] = ($cnt[$s] ?? 0) + 1; $r = tl_price_range($p->ID); if ($r) $prices[] = $r[0]; }
$pmin = $prices ? min($prices) : 0; $pmax = $prices ? max($prices) : 0;
$tones = array('silver' => array('Зеркальные', '#9fb0c0'), 'dark' => array('Тёмные', '#1b2735'), 'clear' => array('Прозрачные', '#a9d8ea'), 'frost' => array('Матовые', '#e3e9ef'), 'gold' => array('Бронза и золото', '#d9a441'), 'blue' => array('Синие', '#3b79c4')); ?>
<section class="shop" id="shop" data-per="24" data-scope="<?php echo esc_attr($scope); ?>">
<aside class="shop__f" id="shopf" aria-label="Фильтры">
  <div class="shop__fh"><b>Фильтры</b><button type="button" class="sh-close" data-sf-close aria-label="Закрыть">×</button></div>
  <label class="sf-blk">Поиск по названию<input type="search" id="sf-q" placeholder="Silver 15, карбон…" autocomplete="off"></label>
  <div class="sf-blk"><div class="sf-t">Раздел</div>
  <?php if ($scope === 'all'): ?>
    <label class="sf-r"><input type="radio" name="sf-cat" value="" checked><span>Все плёнки</span><em><?php echo count($prods); ?></em></label>
    <?php foreach ($cats as $c): $n = $cnt[$c->post_name] ?? 0; if (!$n) continue; ?><label class="sf-r"><input type="radio" name="sf-cat" value="<?php echo esc_attr($c->post_name); ?>"><span><?php echo esc_html($c->post_title); ?></span><em><?php echo (int) $n; ?></em></label><?php endforeach; ?>
  <?php else: ?>
    <a class="sf-l" href="<?php echo esc_url(home_url('/catalog/')); ?>">← Все плёнки</a>
    <?php foreach ($cats as $c): ?><a class="sf-l<?php echo $c->ID === $cur ? ' on' : ''; ?>" href="<?php echo esc_url(get_permalink($c)); ?>"><?php echo esc_html($c->post_title); ?></a><?php endforeach; ?>
  <?php endif; ?></div>
  <div class="sf-blk"><div class="sf-t">Цена, ₽</div><div class="sf-p"><input type="number" id="sf-pmin" min="0" placeholder="от <?php echo (int) $pmin; ?>" aria-label="Цена от"><span>—</span><input type="number" id="sf-pmax" min="0" placeholder="до <?php echo (int) $pmax; ?>" aria-label="Цена до"></div></div>
  <div class="sf-blk"><div class="sf-t">Тип плёнки</div><div class="sf-tones"><?php foreach ($tones as $k => $t): ?><button type="button" class="sf-tone" data-tone="<?php echo esc_attr($k); ?>" aria-pressed="false"><i style="background:<?php echo esc_attr($t[1]); ?>"></i><?php echo esc_html($t[0]); ?></button><?php endforeach; ?></div></div>
  <div class="sf-blk"><div class="sf-t">Формат</div><label class="sf-c"><input type="checkbox" data-fmt="cut"><span>Отрезы (от 1 до 3 м)</span></label><label class="sf-c"><input type="checkbox" data-fmt="roll"><span>Рулоны (15–30 м)</span></label></div>
  <button type="button" class="btn btn--line sf-reset" id="sf-reset">Сбросить фильтры</button>
  <button type="button" class="btn sf-apply" data-sf-close>Показать результаты</button>
</aside>
<div class="shop__m">
  <div class="shop__bar"><button type="button" class="btn btn--line shop__fbtn" data-sf-open>Фильтры<b id="sf-badge" hidden>0</b></button><div class="shop__cnt"><b id="sf-n"><?php echo count($prods); ?></b> <span id="sf-w">плёнок</span></div>
    <label class="shop__sort">Сортировка<select id="sf-sort"><option value="">По умолчанию</option><option value="pa">Сначала дешевле</option><option value="pd">Сначала дороже</option><option value="n">По названию</option></select></label></div>
  <div class="grid shop__grid" id="prodgrid"><?php global $post; foreach ($prods as $post) { setup_postdata($post); get_template_part('parts/card'); } wp_reset_postdata(); ?></div>
  <p class="shop__none" id="sf-none" hidden>По этим условиям ничего нет. <button type="button" class="sh-link" id="sf-reset2">Сбросить фильтры</button> или <a href="#kp">опишите задачу</a>, подберём вручную.</p>
  <div class="shop__more"><button type="button" class="btn btn--line btn--lg" id="sf-more" hidden>Показать ещё</button></div>
</div></section>
