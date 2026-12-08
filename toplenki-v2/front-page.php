<?php if (!defined('ABSPATH')) exit; get_header();
$cats = tl_top_cats();
$ph = array('arkhitekturnye-plenki' => 'facade', 'solntsezashchitnye-plenki' => 'living', 'zerkalnye-plenki' => 'office', 'atermalnye-i-teplozashchitnye-plenki' => 'windows', 'broniruyushchie-plenki' => 'interior', 'dekorativnye-i-matovye-plenki' => 'office', 'avtomobilnye-plenki' => 'car', 'instrumenty-dlya-tonirovki' => 'installer');
$feat = array();
foreach (array('solntsezashchitnye-plenki', 'broniruyushchie-plenki', 'zerkalnye-plenki', 'atermalnye-i-teplozashchitnye-plenki') as $s) { $c = get_page_by_path('catalog/' . $s); if ($c) { $k = tl_kids($c->ID, array('товар')); foreach (array_slice($k, 0, 2) as $x) $feat[] = $x; } }
$hubs = ($b = get_page_by_path('blog')) ? tl_kids($b->ID, array('хаб')) : array();
$tasks = array(array('Балкон и лоджия', 'catalog/solntsezashchitnye-plenki/na-balkon-i-lodzhiyu', 'living'), array('Защита от посторонних глаз', 'catalog/zerkalnye-plenki/ot-postoronnikh-glaz', 'office'), array('Офис и перегородки', 'uslugi/okleyka-steklyannykh-peregorodok', 'interior'), array('Бронирование стёкол', 'uslugi/bronirovanie-stekol-i-okon', 'facade'), array('Автомобильная тонировка', 'catalog/avtomobilnye-plenki', 'car'), array('Монтаж под ключ', 'uslugi', 'installer')); ?>
<section class="v2hero" style="--hero:url('<?php echo esc_url(tl_photo('hero')); ?>')"><div class="v2hero__bg"></div><div class="v2hero__in"><div class="v2hero__txt">
  <span class="eyebrow rv"><i></i>Плёнки на окна: от солнца, глаз и ударов</span>
  <?php $hs = tl_home_seo(); ?><h1 class="rv"><?php echo esc_html(!empty($hs['h1']) ? $hs['h1'] : 'Плёнки на окна в Москве и по России'); ?></h1>
  <p class="lead rv">Солнцезащитные, зеркальные, атермальные, бронирующие и декоративные плёнки. Продаём рулоны и отрезы, считаем площадь, клеим под ключ.</p>
  <div class="v2cta rv"><a class="btn btn--lg" data-rfq href="#kp">Получить расчёт за 15 минут</a><a class="btn btn--lg btn--line" href="<?php echo esc_url(home_url('/catalog/')); ?>">Каталог плёнок</a></div></div>
  <figure class="v2hero__photo"><img src="<?php echo esc_url(tl_photo('installer')); ?>" alt="Мастер клеит плёнку на стекло автомобиля" width="1200" height="800"><figcaption><b>Монтаж под ключ</b>мастер клеит плёнку аккуратно, без пузырей</figcaption></figure>
  <div class="v2stats"><div><b data-count="1820" data-plain="1" data-suf=" мм">0</b><span>ширина рулона до 1,82 м</span></div><div><b data-count="107" data-suf="+">0</b><span>плёнок в каталоге</span></div><div><b data-count="34" data-suf=" объекта">0</b><span>реальных работ в портфолио</span></div><div><b data-count="15" data-suf=" мин">0</b><span>на расчёт стоимости</span></div></div>
</div></section>
<div class="marq" aria-hidden="true"><div class="marq__t"><?php for ($i = 0; $i < 2; $i++): ?><span>Солнцезащитные</span><span>Зеркальные</span><span>Атермальные</span><span>Бронирующие</span><span>Матовые</span><span>Автомобильные</span><span>Монтаж под ключ</span><?php endfor; ?></div></div>
<div class="wrap">
<section class="trust rv"><div><b>Рулоны 1,23 / 1,52 / 1,82 м</b>и отрезы 1,52×3 м</div><div><b>Монтаж в Москве и МО</b>замер и работа под ключ</div><div><b>Опт и доставка по РФ</b>отгрузка транспортными компаниями</div><div><b>Документы</b>сертификаты и паспорта на плёнки</div></section>

<section class="block"><div class="block__head"><h2>Подберите плёнку под задачу</h2></div><div class="tasks">
<?php foreach ($tasks as $t): $p = get_page_by_path($t[1]); if (!$p) continue; ?><a class="task" href="<?php echo esc_url(get_permalink($p)); ?>" style="--img:url('<?php echo esc_url(tl_photo($t[2])); ?>')"><span><?php echo esc_html($t[0]); ?></span></a><?php endforeach; ?></div></section>

<section class="block people"><div class="people__txt"><span class="tag tag--d">Живое общение</span><h2>С вами работают люди, а не форма на сайте</h2><p>Менеджер уточнит задачу, подскажет плёнку и честно скажет, когда она не нужна. Мастер приедет на замер и объяснит, что будет с окном и светом после монтажа.</p>
<ul class="ticks"><li>Отвечаем на звонок и в мессенджерах в рабочее время</li><li>Выезжаем на замер по Москве и МО</li><li>Объясняем без жаргона, как ухаживать за плёнкой</li></ul><a class="btn" data-rfq href="#kp">Поговорить с менеджером</a></div>
<div class="people__img"><img src="<?php echo esc_url(tl_photo('team')); ?>" alt="Консультация: менеджер и клиент обсуждают подбор плёнки" width="1200" height="800" loading="lazy"></div></section>

<section class="trio" aria-label="Для кого плёнки"><figure><img src="<?php echo esc_url(tl_photo('family')); ?>" alt="Семья дома у окна" loading="lazy"><figcaption><b>Дом без жары</b>меньше нагрева и бликов, мебель не выгорает</figcaption></figure><figure><img src="<?php echo esc_url(tl_photo('light')); ?>" alt="Женщина читает у окна" loading="lazy"><figcaption><b>Свет без слепящего солнца</b>комфорт у окна в любое время дня</figcaption></figure><figure><img src="<?php echo esc_url(tl_photo('installer')); ?>" alt="Мастер клеит плёнку" loading="lazy"><figcaption><b>Аккуратный монтаж</b>без пузырей, пыли и сюрпризов</figcaption></figure></section>

<?php $wk = tl_work(); if ($wk): $pick = array(); foreach (array('w22.jpg', 'w39.jpg', 'w15.jpg', 'w35.jpg') as $n) foreach ($wk as $x) if ($x[0] === $n) $pick[] = $x; ?>
<section class="block"><div class="block__head"><h2>Наши работы</h2><a class="more" href="<?php echo esc_url(home_url('/portfolio/')); ?>">Всё портфолио (<?php echo count($wk); ?> фото) →</a></div><div class="works"><?php foreach ($pick as $x): ?><a href="<?php echo esc_url(home_url('/portfolio/')); ?>"><img src="<?php echo esc_url(tl_work_url($x[0])); ?>" alt="<?php echo esc_attr($x[2]); ?>" loading="lazy" width="<?php echo (int) $x[3]; ?>" height="<?php echo (int) $x[4]; ?>"></a><?php endforeach; ?></div></section><?php endif; ?>

<section class="block"><div class="block__head"><h2>Каталог плёнок</h2><a class="more" href="<?php echo esc_url(home_url('/catalog/')); ?>">Весь каталог →</a></div>
<div class="cats"><?php foreach ($cats as $c): $s = $c->post_name; $n = count(tl_all_products($c->ID)); ?>
<a class="cat" href="<?php echo esc_url(get_permalink($c)); ?>"><div class="cat__img" style="background-image:url('<?php echo esc_url(tl_photo(isset($ph[$s]) ? $ph[$s] : 'windows')); ?>')"></div><div class="cat__body"><b><?php echo esc_html($c->post_title); ?></b><span><?php echo $n ? (int) $n . ' товаров' : 'Подробнее'; ?></span></div></a><?php endforeach; ?></div></section>

<?php if ($feat): ?><section class="block"><div class="block__head"><h2>Популярные плёнки</h2><a class="more" href="<?php echo esc_url(home_url('/prices/')); ?>">Цены →</a></div><div class="grid"><?php global $post; foreach ($feat as $post) { setup_postdata($post); get_template_part('parts/card'); } wp_reset_postdata(); ?></div></section><?php endif; ?>

<section class="block split"><div class="split__img"><img src="<?php echo esc_url(tl_photo('installer')); ?>" alt="Мастер клеит плёнку на стекло" width="1200" height="800" loading="lazy"></div>
<div><h2>За каждым окном — замер, расчёт и аккуратный монтаж</h2><p>Мастера приезжают на замер, подбирают плёнку под задачу и клеят без пузырей и пыли. Если вы клеите сами, подскажем инструмент и расход, а справочник расскажет, как не получить термошок стекла.</p>
<ul class="ticks"><li>Расчёт по размерам окон за 15 минут</li><li>Работаем с квартирами, офисами, фасадами и витринами</li><li>Бронирование и защитные плёнки по классам</li></ul><a class="btn" href="<?php echo esc_url(home_url('/uslugi/')); ?>">Услуги монтажа</a></div></section>

<section class="block"><div class="block__head"><h2>Как мы работаем</h2></div><div class="process"><div class="line"><i></i></div><div class="step rv"><b>Заявка</b><p>Позвоните или оставьте заявку: окна, задача, город.</p></div><div class="step rv"><b>Замер и расчёт</b><p>Считаем площадь и подбираем плёнку и стоимость.</p></div><div class="step rv"><b>Заказ</b><p>Согласуем условия, оплату и доставку или дату монтажа.</p></div><div class="step rv"><b>Монтаж или отгрузка</b><p>Клеим под ключ или отправляем рулон в вашу сторону.</p></div></div></section>

<?php if ($hubs): ?><section class="block"><div class="block__head"><h2>База знаний</h2><a class="more" href="<?php echo esc_url(home_url('/blog/')); ?>">Все материалы →</a></div><div class="grid"><?php foreach (array_slice($hubs, 0, 6) as $h): ?><a class="card" href="<?php echo esc_url(get_permalink($h)); ?>"><div class="card__body"><span class="card__name"><?php echo esc_html($h->post_title); ?></span><span class="card__go">Читать →</span></div></a><?php endforeach; ?></div></section><?php endif; ?>

<section class="block" id="kp"><div class="contacts"><div><h2>Получить расчёт стоимости</h2><p>Напишите, какие окна нужно закрыть и от чего, и мы пришлём варианты плёнок и цену.</p>
<dl><dt>Телефон</dt><dd><a href="<?php echo esc_attr(tl_tel(tl_opt('phone1'))); ?>"><?php echo esc_html(tl_opt('phone1')); ?></a></dd><dt>E-mail</dt><dd><a href="mailto:<?php echo esc_attr(tl_opt('email')); ?>"><?php echo esc_html(tl_opt('email')); ?></a></dd><dt>Время работы</dt><dd><?php echo esc_html(tl_opt('hours')); ?></dd></dl></div><div><?php tl_form(array()); ?></div></div></section>
</div>
<?php get_footer();
