<?php if (!defined('ABSPATH')) exit; $id = get_the_ID(); $t = tl_type($id); $pr = $t === 'товар' ? tl_price_range($id) : null; ?>
<a class="card" href="<?php the_permalink(); ?>">
  <?php if ($t === 'товар'): ?><div class="card__sw" style="background:<?php echo esc_attr(tl_swatch(get_post_meta($id, '_tl_tone', true))); ?>"></div><?php endif; ?>
  <div class="card__body"><span class="card__name"><?php the_title(); ?></span>
  <?php if ($t === 'товар'): ?><span class="card__price"><?php echo $pr ? 'от ' . esc_html(tl_money($pr[0])) : 'Цена по запросу'; ?></span><?php else: ?><span class="card__go">Открыть →</span><?php endif; ?></div>
</a>
