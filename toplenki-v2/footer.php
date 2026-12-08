<?php if (!defined('ABSPATH')) exit; ?></main>
<footer class="ftr"><div class="wrap ftr__grid">
  <div><a class="logo logo--w" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo-mark.svg')); ?>" width="40" height="40" alt=""><span><b>ТОП</b> плёнки</span></a>
    <p>Оконные, солнцезащитные, зеркальные, атермальные и бронирующие плёнки. Продажа рулонов и отрезов, монтаж в Москве и МО, опт.</p></div>
  <div><h4>Каталог</h4><?php foreach (tl_top_cats() as $c): ?><a href="<?php echo esc_url(get_permalink($c)); ?>"><?php echo esc_html($c->post_title); ?></a><?php endforeach; ?></div>
  <div><h4>Клиентам</h4><?php foreach (array('uslugi' => 'Услуги монтажа', 'prices' => 'Цены', 'portfolio' => 'Наши работы', 'calculator' => 'Калькулятор', 'opt' => 'Оптовикам', 'dostavka-i-oplata' => 'Доставка и оплата', 'garantiya' => 'Гарантия', 'sertifikaty' => 'Сертификаты', 'faq' => 'Вопросы и ответы', 'blog' => 'База знаний') as $s => $t): $p = get_page_by_path($s); if ($p): ?><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html($t); ?></a><?php endif; endforeach; ?></div>
  <div><h4>Контакты</h4><a href="<?php echo esc_attr(tl_tel(tl_opt('phone1'))); ?>"><?php echo esc_html(tl_opt('phone1')); ?></a><a href="mailto:<?php echo esc_attr(tl_opt('email')); ?>"><?php echo esc_html(tl_opt('email')); ?></a><span><?php echo esc_html(tl_opt('addr')); ?></span><span><?php echo esc_html(tl_opt('hours')); ?></span>
    <?php if (tl_opt('tg')): ?><a href="<?php echo esc_url(tl_opt('tg')); ?>" rel="noopener">Telegram</a><?php endif; ?><?php if (tl_opt('wa')): ?><a href="<?php echo esc_url(tl_opt('wa')); ?>" rel="noopener">WhatsApp</a><?php endif; ?></div>
</div><div class="wrap ftr__bot"><span>© <?php echo (int) date('Y'); ?> ТОП плёнки. Информация на сайте не является публичной офертой.</span><a href="<?php echo esc_url(home_url('/llms.txt')); ?>">llms.txt</a></div></footer>
<?php wp_footer(); ?></body></html>
