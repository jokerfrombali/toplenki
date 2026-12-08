<?php
/**
 * Тема «ТОП плёнки». Без плагинов: каталог, услуги и блог на иерархии страниц.
 * Тип страницы задаётся метой _tl_type (категория, подкатегория, товар, услуга, хаб, статья, инфо, инструмент, коммерческая, кейсы).
 */
if (!defined('ABSPATH')) exit;
define('TL_VER', '2.0.0');

/* ---------- настройки (Внешний вид → Настроить → Контакты) ---------- */
function tl_defaults() {
    return array(
        'phone1' => '+7 (919) 777-20-45', 'email' => 'info@example.ru',
        'addr' => 'Москва и Московская область (адрес склада укажите в настройках темы)',
        'hours' => 'Пн–Пт 9:00–18:00', 'metrika' => '', 'tg' => '', 'wa' => '', 'rfq_to' => '',
    );
}
function tl_opt($k) { $d = tl_defaults(); return get_theme_mod('tl_' . $k, isset($d[$k]) ? $d[$k] : ''); }
function tl_tel($p) { return 'tel:' . preg_replace('/[^\d+]/', '', $p); }
add_action('customize_register', function ($c) {
    $c->add_section('tl_contacts', array('title' => 'Контакты «ТОП плёнки»', 'priority' => 30));
    $labels = array('phone1' => 'Телефон', 'email' => 'E-mail', 'addr' => 'Адрес', 'hours' => 'Время работы', 'metrika' => 'ID Яндекс.Метрики', 'tg' => 'Telegram (ссылка)', 'wa' => 'WhatsApp (ссылка)', 'rfq_to' => 'E-mail для заявок');
    $d = tl_defaults();
    foreach ($labels as $k => $l) {
        $c->add_setting('tl_' . $k, array('default' => $d[$k], 'sanitize_callback' => 'sanitize_text_field'));
        $c->add_control('tl_' . $k, array('label' => $l, 'section' => 'tl_contacts', 'type' => 'text'));
    }
});

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_generator');
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('tl-style', get_stylesheet_uri(), array(), TL_VER);
    wp_enqueue_style('tl-v2', get_template_directory_uri() . '/assets/css/v2.css', array('tl-style'), TL_VER);
    wp_enqueue_script('tl-shop', get_template_directory_uri() . '/assets/js/shop.js', array(), TL_VER . '.' . filemtime(get_template_directory() . '/assets/js/shop.js'), array('strategy' => 'defer', 'in_footer' => true));
    wp_enqueue_script('tl-search', get_template_directory_uri() . '/assets/js/search.js', array(), TL_VER . '.' . filemtime(get_template_directory() . '/assets/js/search.js'), array('strategy' => 'defer', 'in_footer' => true));
    wp_enqueue_script('tl-v2', get_template_directory_uri() . '/assets/js/v2.js', array(), TL_VER, array('strategy' => 'defer', 'in_footer' => true));
    wp_enqueue_style('tl-v2', get_template_directory_uri() . '/assets/css/v2.css', array('tl-style'), TL_VER);
    wp_enqueue_script('tl-v2', get_template_directory_uri() . '/assets/js/v2.js', array(), TL_VER, array('strategy' => 'defer', 'in_footer' => true));
    wp_enqueue_script('tl-main', get_template_directory_uri() . '/assets/js/main.js', array(), TL_VER, array('strategy' => 'defer', 'in_footer' => true));
    wp_dequeue_style('wp-block-library'); wp_dequeue_style('global-styles'); wp_dequeue_style('classic-theme-styles');
}, 20);
add_filter('language_attributes', function ($o) { return preg_replace('/lang="[^"]*"/', 'lang="ru-RU"', $o); });
add_action('init', function () {
    register_post_type('tl_lead', array('label' => 'Заявки', 'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'supports' => array('title', 'editor'), 'capability_type' => 'post'));
});

/* ---------- хелперы ---------- */
function tl_photo($n) { return get_template_directory_uri() . '/assets/photos/' . $n . '.jpg'; }
function tl_type($id = null) { return (string) get_post_meta($id ?: get_the_ID(), '_tl_type', true); }
function tl_kids($id, $types = null) {
    $q = get_posts(array('post_type' => 'page', 'post_parent' => $id, 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'post_status' => 'publish'));
    if (!$types) return $q;
    return array_values(array_filter($q, function ($p) use ($types) { return in_array(tl_type($p->ID), $types, true); }));
}
function tl_is_cat($id) { return in_array(tl_type($id), array('категория', 'подкатегория'), true); }
function tl_all_products($root) {
    $out = array();
    foreach (tl_kids($root) as $k) {
        if (tl_type($k->ID) === 'товар') $out[] = $k;
        elseif (tl_is_cat($k->ID)) $out = array_merge($out, tl_all_products($k->ID));
    }
    return $out;
}
function tl_top_cats() {
    $cat = get_page_by_path('catalog');
    return $cat ? tl_kids($cat->ID, array('категория')) : array();
}
function tl_swatch($tone) {
    $m = array('silver' => 'linear-gradient(135deg,#f4f7fa,#9fb0c0 55%,#e8eef4)', 'dark' => 'linear-gradient(135deg,#4a5563,#0e1621 60%,#2a3441)', 'clear' => 'linear-gradient(135deg,#e9f6fb,#a9d8ea 55%,#f4fbfe)', 'frost' => 'linear-gradient(135deg,#ffffff,#d9e1e8 55%,#f7f9fb)', 'gold' => 'linear-gradient(135deg,#fff3cf,#d9a441 55%,#f6dc9a)', 'blue' => 'linear-gradient(135deg,#bfe3f5,#2b82b4 55%,#8cc6e6)');
    return isset($m[$tone]) ? $m[$tone] : $m['silver'];
}
function tl_price_range($id) {
    $p = json_decode((string) get_post_meta($id, '_tl_prices', true), true);
    if (!$p) return null;
    $v = array_map(function ($x) { return (int) $x[1]; }, $p);
    return array(min($v), max($v), $p);
}
function tl_money($n) { return number_format((int) $n, 0, ',', "\u{00A0}") . "\u{00A0}₽"; }

/* ---------- SEO ---------- */
function tl_home_seo() {
    static $h = null;
    if ($h === null) { $f = get_template_directory() . '/home-seo.json'; $h = is_file($f) ? json_decode(file_get_contents($f), true) : array(); }
    return $h ?: array();
}
add_filter('document_title_parts', function ($p) {
    if (is_front_page()) { $h = tl_home_seo(); return array('title' => !empty($h['title']) ? $h['title'] : 'ТОП плёнки — оконные, солнцезащитные и бронирующие плёнки в Москве'); }
    if (is_singular('page')) {
        $t = get_post_meta(get_the_ID(), '_tl_title', true);
        if ($t) return array('title' => $t);
    }
    return $p;
});
add_filter('pre_get_document_title', function ($t) {
    if (is_singular('page')) { $x = get_post_meta(get_the_ID(), '_tl_title', true); if ($x) return $x; }
    return $t;
}, 20);
function tl_description() {
    if (is_front_page()) { $h = tl_home_seo(); return !empty($h['desc']) ? $h['desc'] : 'Архитектурные, солнцезащитные, зеркальные, атермальные и бронирующие плёнки на окна: каталог, монтаж в Москве и МО, опт, доставка по России.'; }
    if (is_singular('page')) { $d = get_post_meta(get_the_ID(), '_tl_desc', true); if ($d) return $d; }
    return '';
}
add_action('wp_head', function () {
    $d = tl_description();
    if ($d) echo '<meta name="description" content="' . esc_attr($d) . '">' . "\n";
    if (is_front_page() && !is_paged()) echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">' . "\n";
    $draft = is_singular('page') && get_post_meta(get_the_ID(), '_tl_draft', true);
    if (is_search() || is_404() || $draft) echo '<meta name="robots" content="noindex,follow">' . "\n";
    echo '<meta property="og:site_name" content="ТОП плёнки"><meta property="og:locale" content="ru_RU"><meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    if ($d) echo '<meta property="og:description" content="' . esc_attr($d) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url(tl_photo('hero')) . '">' . "\n";
    echo '<meta name="theme-color" content="#0e1621"><link rel="icon" href="' . esc_url(get_theme_file_uri('assets/img/favicon.svg')) . '" type="image/svg+xml">' . "\n";
    if (tl_opt('metrika')) {
        $id = (int) tl_opt('metrika');
        echo "<script>window.__ym=$id;(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,'script','https://mc.yandex.ru/metrika/tag.js','ym');ym($id,'init',{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:false});</script>\n";
    }
}, 5);
add_filter('robots_txt', function ($out) {
    $o = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\nDisallow: /search/\nDisallow: /*?filter_\nDisallow: /*?orderby=\nDisallow: /*?sort=\n\n";
    foreach (array('GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-User', 'PerplexityBot', 'YandexBot', 'YandexAdditional') as $b) $o .= "User-agent: $b\nAllow: /\n\n";
    return $o . "Sitemap: " . home_url('/wp-sitemap.xml') . "\n";
}, 10, 1);
add_filter('wp_sitemaps_taxonomies', '__return_empty_array');
add_filter('wp_sitemaps_post_types', function ($t) { unset($t['post']); return $t; });
add_filter('wp_sitemaps_add_provider', function ($p, $n) { return $n === 'users' ? false : $p; }, 10, 2);
add_filter('wp_sitemaps_max_urls', function () { return 1000; });
add_filter('wp_sitemaps_posts_query_args', function ($a, $pt) {
    if ($pt === 'page') $a['meta_query'] = array(array('key' => '_tl_draft', 'compare' => 'NOT EXISTS'));
    return $a;
}, 10, 2);

/* ---------- хлебные крошки ---------- */
function tl_crumbs() {
    $items = array(array('Главная', home_url('/')));
    if (is_singular('page')) {
        $anc = array_reverse(get_post_ancestors(get_the_ID()));
        foreach ($anc as $a) $items[] = array(get_the_title($a), get_permalink($a));
        $items[] = array(get_the_title(), get_permalink());
    } elseif (is_search()) { $items[] = array('Поиск', ''); }
    return $items;
}
function tl_breadcrumbs() {
    $it = tl_crumbs(); if (count($it) < 2) return;
    echo '<nav class="crumbs" aria-label="Хлебные крошки">';
    foreach ($it as $i => $c) echo ($i ? '<span>›</span>' : '') . ($i < count($it) - 1 ? '<a href="' . esc_url($c[1]) . '">' . esc_html($c[0]) . '</a>' : '<b>' . esc_html($c[0]) . '</b>');
    echo '</nav>';
}

/* ---------- JSON-LD ---------- */
add_action('wp_head', function () {
    $g = array();
    $org = array('@type' => array('Organization', 'LocalBusiness'), '@id' => home_url('/#org'), 'name' => 'ТОП плёнки', 'url' => home_url('/'),
        'logo' => get_theme_file_uri('assets/img/logo-mark.svg'), 'image' => tl_photo('hero'), 'telephone' => tl_opt('phone1'), 'email' => tl_opt('email'),
        'address' => array('@type' => 'PostalAddress', 'addressLocality' => 'Москва', 'addressCountry' => 'RU', 'streetAddress' => tl_opt('addr')),
        'areaServed' => array('Москва', 'Московская область', 'Россия'), 'priceRange' => '₽₽');
    if (is_front_page()) {
        $g[] = $org;
        $g[] = array('@type' => 'WebSite', '@id' => home_url('/#site'), 'url' => home_url('/'), 'name' => 'ТОП плёнки', 'inLanguage' => 'ru-RU', 'publisher' => array('@id' => home_url('/#org')),
            'potentialAction' => array('@type' => 'SearchAction', 'target' => home_url('/?s={search_term_string}'), 'query-input' => 'required name=search_term_string'));
    }
    if (is_singular('page') && !is_front_page()) {
        $id = get_the_ID(); $type = tl_type($id);
        $bc = array(); foreach (tl_crumbs() as $i => $c) $bc[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]);
        $g[] = array('@type' => 'BreadcrumbList', 'itemListElement' => $bc);
        if ($type === 'товар') {
            $pr = tl_price_range($id);
            $pd = array('@type' => 'Product', 'name' => get_the_title($id), 'description' => tl_description() ?: get_the_title($id), 'url' => get_permalink($id), 'brand' => array('@type' => 'Brand', 'name' => 'ТОП плёнки'), 'image' => tl_photo('windows'));
            if ($pr) $pd['offers'] = array('@type' => 'AggregateOffer', 'priceCurrency' => 'RUB', 'lowPrice' => $pr[0], 'highPrice' => $pr[1], 'offerCount' => count($pr[2]), 'availability' => 'https://schema.org/InStock', 'url' => get_permalink($id));
            $g[] = $pd;
        } elseif ($type === 'услуга') {
            $g[] = array('@type' => 'Service', 'name' => get_the_title($id), 'description' => tl_description(), 'provider' => array('@id' => home_url('/#org')), 'areaServed' => 'Москва и Московская область', 'url' => get_permalink($id));
        } elseif ($type === 'статья') {
            $g[] = array('@type' => 'Article', 'headline' => get_the_title($id), 'description' => tl_description(), 'datePublished' => get_the_date('c', $id), 'dateModified' => get_the_modified_date('c', $id),
                'author' => array('@type' => 'Organization', 'name' => 'ТОП плёнки'), 'publisher' => array('@id' => home_url('/#org')), 'mainEntityOfPage' => get_permalink($id), 'inLanguage' => 'ru-RU');
        } elseif ($type === 'инфо' && get_post_field('post_name', $id) === 'kontakty') { $g[] = $org; }
        $faq = json_decode((string) get_post_meta($id, '_tl_faq', true), true);
        if ($faq) {
            $e = array(); foreach ($faq as $f) $e[] = array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1]));
            $g[] = array('@type' => 'FAQPage', 'mainEntity' => $e);
        }
    }
    if ($g) echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $g), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}, 6);

/* ---------- оглавление и якоря в статьях ---------- */
add_filter('the_content', function ($html) {
    if (!is_singular('page') || !in_the_loop() || !is_main_query()) return $html;
    $toc = array();
    $html = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#su', function ($m) use (&$toc) {
        $t = wp_strip_all_tags($m[2]); $id = 's' . (count($toc) + 1); $toc[] = array($id, $t);
        return '<h2 id="' . $id . '"' . $m[1] . '>' . $m[2] . '</h2>';
    }, $html);
    if (count($toc) >= 3 && tl_type() === 'статья') {
        $l = '<nav class="toc" aria-label="Содержание"><b>Содержание</b><ol>';
        foreach ($toc as $t) $l .= '<li><a href="#' . $t[0] . '">' . esc_html($t[1]) . '</a></li>';
        $html = $l . '</ol></nav>' . $html;
    }
    return $html;
}, 12);

/* ---------- форма заявки ---------- */
function tl_form($o = array()) {
    $o = wp_parse_args($o, array('subject' => '', 'title' => '', 'compact' => false));
    $sent = isset($_GET['kp']) ? sanitize_text_field(wp_unslash($_GET['kp'])) : '';
    echo '<form class="form" method="post" action="' . esc_url(admin_url('admin-post.php')) . '" id="kp">';
    if ($sent === '1') echo '<div class="notice ok">Спасибо! Заявка принята, менеджер свяжется с вами в рабочее время.</div>';
    if ($sent === '0') echo '<div class="notice err">Не удалось отправить заявку. Проверьте имя и телефон или позвоните нам.</div>';
    echo '<input type="hidden" name="action" value="tl_rfq">' . wp_nonce_field('tl_rfq', '_tlnonce', true, false) . '<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">';
    echo '<input type="hidden" name="back" value="' . esc_attr(get_permalink() ?: home_url('/')) . '">';
    echo '<div class="row"><label>Имя<input type="text" name="name" required placeholder="Как к вам обращаться"></label><label>Телефон<input type="tel" name="phone" required placeholder="+7 (___) ___-__-__"></label></div>';
    echo '<label>Что нужно<input type="text" name="subject" value="' . esc_attr($o['subject']) . '" placeholder="Плёнка, размеры, услуга (монтаж, замер)"></label>';
    if (!$o['compact']) echo '<label>Комментарий<textarea name="msg" rows="3" placeholder="Город, размеры окон, сроки"></textarea></label>';
    echo '<label class="chk"><input type="checkbox" name="agree" required> Согласен на обработку персональных данных</label>';
    echo '<button class="btn btn--lg" type="submit" data-goal="rfq">Получить расчёт</button></form>';
}
add_action('admin_post_nopriv_tl_rfq', 'tl_rfq'); add_action('admin_post_tl_rfq', 'tl_rfq');
function tl_rfq() {
    $back = isset($_POST['back']) ? esc_url_raw(wp_unslash($_POST['back'])) : home_url('/');
    if (strpos($back, home_url()) !== 0) $back = home_url('/');
    $go = function ($v) use ($back) { wp_safe_redirect(add_query_arg('kp', $v, $back) . '#kp'); exit; };
    if (!empty($_POST['website'])) $go('1');
    if (!isset($_POST['_tlnonce']) || !wp_verify_nonce($_POST['_tlnonce'], 'tl_rfq')) $go('0');
    $ip = isset($_SERVER['REMOTE_ADDR']) ? md5($_SERVER['REMOTE_ADDR']) : 'x';
    if (get_transient('tl_rl_' . $ip)) $go('0');
    $n = sanitize_text_field(wp_unslash($_POST['name'] ?? '')); $p = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $s = sanitize_text_field(wp_unslash($_POST['subject'] ?? '')); $m = sanitize_textarea_field(wp_unslash($_POST['msg'] ?? ''));
    if (mb_strlen($n) < 2 || strlen(preg_replace('/\D/', '', $p)) < 10) $go('0');
    set_transient('tl_rl_' . $ip, 1, 30);
    wp_insert_post(array('post_type' => 'tl_lead', 'post_status' => 'publish', 'post_title' => $n . ' · ' . $p, 'post_content' => "Тема: $s\nТелефон: $p\nСообщение: $m\nСтраница: $back"));
    $to = tl_opt('rfq_to') ?: get_option('admin_email');
    wp_mail($to, 'Заявка с сайта ТОП плёнки: ' . $n, "Имя: $n\nТелефон: $p\nТема: $s\nСообщение: $m\nСтраница: $back");
    $go('1');
}

/* ---------- мета-боксы ---------- */
add_action('add_meta_boxes', function () {
    add_meta_box('tl_seo', 'SEO и тип страницы', function ($post) {
        wp_nonce_field('tl_meta', '_tl_metanonce');
        $f = array('_tl_type' => 'Тип (категория, подкатегория, товар, услуга, хаб, статья, инфо, инструмент, коммерческая, кейсы)', '_tl_title' => 'Title', '_tl_desc' => 'Description', '_tl_h1' => 'H1');
        foreach ($f as $k => $l) echo '<p><label><b>' . esc_html($l) . '</b><br><input type="text" style="width:100%" name="' . $k . '" value="' . esc_attr(get_post_meta($post->ID, $k, true)) . '"></label></p>';
        echo '<p><label><input type="checkbox" name="_tl_draft" value="1" ' . checked(get_post_meta($post->ID, '_tl_draft', true), '1', false) . '> Черновик: noindex и вне sitemap</label></p>';
    }, 'page', 'normal', 'default');
});
add_action('save_post_page', function ($id) {
    if (!isset($_POST['_tl_metanonce']) || !wp_verify_nonce($_POST['_tl_metanonce'], 'tl_meta') || !current_user_can('edit_page', $id)) return;
    foreach (array('_tl_type', '_tl_title', '_tl_desc', '_tl_h1') as $k) update_post_meta($id, $k, sanitize_text_field(wp_unslash($_POST[$k] ?? '')));
    if (!empty($_POST['_tl_draft'])) update_post_meta($id, '_tl_draft', '1'); else delete_post_meta($id, '_tl_draft');
});

/* ---------- поиск: только страницы ---------- */
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && $q->is_search()) {
        $q->set('post_type', 'page');
        $q->set('meta_query', array(array('key' => '_tl_draft', 'compare' => 'NOT EXISTS')));
    }
});

/* ---------- llms.txt ---------- */
add_action('template_redirect', function () {
    if (!isset($_SERVER['REQUEST_URI']) || strtok($_SERVER['REQUEST_URI'], '?') !== '/llms.txt') return;
    status_header(200); header('Content-Type: text/plain; charset=utf-8');
    echo "# ТОП плёнки\n\n> Оконные, солнцезащитные, зеркальные, атермальные, бронирующие и автомобильные плёнки: продажа рулонов и отрезов, монтаж в Москве и МО, опт, доставка по России.\n\n";
    echo "- Телефон: " . tl_opt('phone1') . "\n- E-mail: " . tl_opt('email') . "\n- Время работы: " . tl_opt('hours') . "\n\n## Разделы\n";
    foreach (tl_top_cats() as $c) echo '- [' . $c->post_title . '](' . get_permalink($c) . ")\n";
    foreach (array('uslugi' => 'Услуги монтажа', 'prices' => 'Цены', 'calculator' => 'Калькулятор плёнки', 'blog' => 'База знаний', 'opt' => 'Опт', 'faq' => 'Частые вопросы') as $s => $t) { $p = get_page_by_path($s); if ($p) echo "- [$t](" . get_permalink($p) . ")\n"; }
    exit;
});

/* ---------- портфолио: реальные фото объектов ---------- */
function tl_work() {
    static $w = null;
    if ($w === null) { $f = get_template_directory() . '/work.json'; $w = is_file($f) ? json_decode(file_get_contents($f), true) : array(); }
    return $w ?: array();
}
function tl_work_url($f) { return get_template_directory_uri() . '/assets/work/' . $f; }

/* ---------- магазин: приём заказов ---------- */
add_action('wp_head', function () {
    echo '<script>window.TLSHOP=' . wp_json_encode(array('ajax' => admin_url('admin-post.php'), 'nonce' => wp_create_nonce('tl_order'), 'tel' => tl_tel(tl_opt('phone1')), 'phone' => tl_opt('phone1'))) . ';</script>';
}, 1);
add_action('admin_post_nopriv_tl_order', 'tl_order'); add_action('admin_post_tl_order', 'tl_order');
function tl_order() {
    $out = function ($a, $code = 200) { wp_send_json($a, $code); };
    if (!empty($_POST['website'])) $out(array('ok' => true, 'num' => 'X'));
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'tl_order')) $out(array('ok' => false, 'err' => 'nonce'), 403);
    $ip = isset($_SERVER['REMOTE_ADDR']) ? md5($_SERVER['REMOTE_ADDR']) : 'x';
    if (get_transient('tl_ro_' . $ip)) $out(array('ok' => false, 'err' => 'rate'), 429);
    $g = function ($k) { return sanitize_text_field(wp_unslash($_POST[$k] ?? '')); };
    $name = $g('name'); $phone = $g('phone');
    if (strlen(preg_replace('/\D/', '', $phone)) < 10) $out(array('ok' => false, 'err' => 'phone'), 422);
    $items = json_decode(wp_unslash($_POST['items'] ?? '[]'), true); if (!is_array($items) || !$items) $out(array('ok' => false, 'err' => 'items'), 422);
    set_transient('tl_ro_' . $ip, 1, 10);
    $lines = array(); $sum = 0;
    foreach (array_slice($items, 0, 50) as $it) { $q = max(1, min(999, (int) ($it['qty'] ?? 1))); $p = max(0, (int) ($it['price'] ?? 0)); $sum += $q * $p; $lines[] = sanitize_text_field($it['name'] ?? '') . ' · ' . sanitize_text_field($it['size'] ?? '') . ' · ' . $q . ' шт. × ' . tl_money($p); }
    $num = date('ymd') . '-' . wp_rand(100, 999);
    $body = "Заказ № $num" . ($g('kind') === 'oneclick' ? ' (в 1 клик)' : '') . "\nПокупатель: " . $g('type') . "\nИмя: $name\nТелефон: $phone\nE-mail: " . $g('email') . "\nКомпания: " . $g('company') . ' ИНН ' . $g('inn') . "\nДоставка: " . $g('delivery') . "\nАдрес: " . $g('address') . "\nОплата: " . $g('pay') . "\nКомментарий: " . sanitize_textarea_field(wp_unslash($_POST['msg'] ?? '')) . "\n\nПозиции:\n" . implode("\n", $lines) . "\n\nИтого (ориентир): " . tl_money($sum);
    wp_insert_post(array('post_type' => 'tl_lead', 'post_status' => 'publish', 'post_title' => 'Заказ ' . $num . ' · ' . $name . ' · ' . $phone, 'post_content' => $body));
    wp_mail(tl_opt('rfq_to') ?: get_option('admin_email'), 'Заказ ' . $num . ' с сайта ТОП плёнки', $body);
    $out(array('ok' => true, 'num' => $num));
}

/* ---------- каталог и поиск ---------- */
function tl_cat_photo($slug) {
    $m = array('arkhitekturnye-plenki' => 'facade', 'solntsezashchitnye-plenki' => 'living', 'zerkalnye-plenki' => 'office', 'atermalnye-i-teplozashchitnye-plenki' => 'windows', 'broniruyushchie-plenki' => 'interior', 'dekorativnye-i-matovye-plenki' => 'light', 'avtomobilnye-plenki' => 'car', 'instrumenty-dlya-tonirovki' => 'installer');
    return tl_photo(isset($m[$slug]) ? $m[$slug] : 'windows');
}
add_action('wp_head', function () {
    echo '<script>window.TLSEARCH=' . wp_json_encode(array('index' => get_theme_file_uri('assets/search.json'), 'home' => home_url('/'))) . ';</script>';
}, 1);

function tl_top_slug($id) { $a = array_reverse(get_post_ancestors($id)); return isset($a[1]) ? get_post_field('post_name', $a[1]) : ''; }
function tl_fmt($id) {
    $pr = tl_price_range($id); $f = array();
    if ($pr) foreach ($pr[2] as $r) { if (preg_match('/[xх]\s*3\s*м/ui', $r[0]) || preg_match('/[xх]\s*(1|2|5)\s*м/ui', $r[0])) $f['cut'] = 1; else $f['roll'] = 1; }
    return implode(' ', array_keys($f));
}
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('tl-catalog', get_template_directory_uri() . '/assets/js/catalog.js', array(), TL_VER . '.' . filemtime(get_template_directory() . '/assets/js/catalog.js'), array('strategy' => 'defer', 'in_footer' => true));
}, 20);
