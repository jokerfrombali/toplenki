import json, re, os, html, sys
sys.stdout.reconfigure(encoding="utf-8")
D = json.load(open("data.json", encoding="utf8"))
S = D["03 Структура"]; H = D["06 План H2-H3"]; TZ = {x["page_id"]: x for x in D["05 ТЗ страниц"]}
LK = D["08 Перелинковка"]
PR = json.load(open("products.json", encoding="utf8"))
BASE = "https://toplenki.example"
e = html.escape

TXT = {
 "arkhitekturnye-plenki": "Архитектурные плёнки наклеиваются на стекло зданий и помещений: они снижают нагрев от солнца, убирают блики, защищают мебель от выгорания, добавляют приватность или усиливают стекло. Выберите тип плёнки в разделах ниже или оставьте заявку: подберём вариант под ваши окна.",
 "solntsezashchitnye-plenki": "Солнцезащитные плёнки уменьшают светопропускание и отражают часть солнечной энергии, поэтому в комнате меньше жары и бликов на мониторе и телевизоре. Чем меньше число в названии серии (например, Silver 5 или Silver 15), тем темнее плёнка. Для балкона, квартиры и офиса подбирают разные варианты.",
 "zerkalnye-plenki": "Зеркальные плёнки отражают свет и создают эффект односторонней видимости: днём снаружи окно выглядит как зеркало. Вечером при включённом свете внутри ситуация меняется, об этом стоит помнить при выборе. Подходит для первых этажей, офисов и теплиц.",
 "atermalnye-i-teplozashchitnye-plenki": "Атермальные плёнки почти не затемняют окно, но задерживают значительную часть тепла и ультрафиолета. Выбирают, когда нужно сохранить естественный свет и снизить нагрев, а также зимой уменьшить потери тепла.",
 "broniruyushchie-plenki": "Бронирующие плёнки удерживают осколки при разбитии стекла и повышают сопротивление взлому и ударам. Классы защиты различаются толщиной и способом крепления; подбор зависит от стекла, рамы и задачи. Подскажем и сделаем расчёт.",
 "dekorativnye-i-matovye-plenki": "Декоративные и матовые плёнки закрывают обзор, рассеивают свет и украшают стекло: перегородки, двери, душевые, витрины. Есть сплошные матовые, с рисунком и под плоттерную резку.",
 "avtomobilnye-plenki": "Автомобильные плёнки для тонировки стёкол: металлизированные, атермальные и неметаллизированные. Уточняйте требования к светопропусканию переднего стекла и ГОСТ перед выбором.",
 "instrumenty-dlya-tonirovki": "Инструменты и расходники для самостоятельного монтажа: ракели, шпатели, ножи, мыльный раствор. Подскажем, что нужно именно для вашей плёнки.",
 "catalog": "Каталог оконных и архитектурных плёнок: солнцезащитные, зеркальные, атермальные, бронирующие, декоративные и автомобильные. Рулоны и отрезы, доставка по России, монтаж в Москве и МО.",
}
SERV = {
 "uslugi": "Клеим плёнки на окна, балконы, перегородки, витрины и фасады в Москве и Московской области. Приезжаем на замер, подбираем плёнку и клеим под ключ.",
 "tonirovka-okon-v-kvartire": "Тонировка окон в квартире снижает жару и блики, защищает мебель от выгорания и добавляет приватность. Мы замеряем окна, подбираем плёнку по светопропусканию и аккуратно клеим без пузырей.",
 "tonirovka-balkona-i-lodzhii": "Балкон и лоджия нагреваются сильнее всего. Плёнка уменьшает нагрев и защищает отделку и вещи. Учитываем остекление, сторону света и вашу задачу.",
 "tonirovka-okon-v-ofise": "В офисе плёнка снижает нагрев рабочих мест, убирает блики на мониторах и обеспечивает приватность переговорных. Возможна оклейка по этапам без остановки работы.",
 "tonirovka-okon-v-chastnom-dome": "В частном доме большие окна и панорамное остекление дают много света и тепла. Подберём плёнку, которая сохранит обзор и снизит нагрев.",
 "tonirovka-fasadov-i-vitrin": "Фасады и торговые витрины клеим плёнкой для защиты от солнца, рекламы и приватности. Работаем с высотой и сложным доступом после осмотра объекта.",
 "bronirovanie-stekol-i-okon": "Бронирующие плёнки удерживают осколки и повышают безопасность витрин, офисов и квартир. Подбираем класс защиты под стекло и раму.",
 "okleyka-steklyannykh-peregorodok": "Матовая и декоративная плёнка превращает стеклянную перегородку в приватную зону, сохраняя свет в офисе. Возможны полосы, логотипы и рисунки.",
 "demontazh-plenki-s-okon": "Снимаем старую плёнку с окон и убираем следы клея, не повреждая стекло и раму. Затем можно сразу наклеить новую.",
}
FAQ = [
 ("Можно ли клеить плёнку на пластиковые окна?", "Да. Плёнку клеят на стекло стеклопакета. Для некоторых плёнок и стёкол нужна проверка на термошок, поэтому перед работой мы смотрим тип стекла и подбираем плёнку."),
 ("С какой стороны клеить зеркальную и солнцезащитную плёнку?", "Обычно изнутри помещения, на внутреннюю поверхность стекла. Наружные (EXT) плёнки клеят снаружи. Точный способ указан в паспорте конкретной плёнки."),
 ("Видно ли комнату вечером через зеркальную плёнку?", "Эффект односторонней видимости работает, пока снаружи светлее, чем внутри. Вечером при включённом свете внутри обзор снаружи возможен. Для приватности вечером используют шторы или матовую плёнку."),
 ("Чем отличается атермальная плёнка от обычной солнцезащитной?", "Атермальная почти не затемняет окно, но задерживает тепловое излучение и ультрафиолет. Солнцезащитная заметно снижает светопропускание."),
 ("Нужна ли бронирующая плёнка, если есть стеклопакет?", "Стеклопакет разбивается, а плёнка удерживает осколки и затрудняет проникновение. Класс защиты зависит от задачи: от безопасности при ударе до защиты витрины."),
 ("Сколько плёнки нужно на окно?", "Посчитайте площадь стекла и добавьте запас на подрезку. Используйте наш калькулятор или оставьте размеры в заявке: рассчитаем и подберём рулон или отрез."),
 ("Привозите ли вы плёнку в регионы?", "Да, отправляем рулоны и отрезы транспортными компаниями по России. Монтаж выполняем в Москве и Московской области."),
 ("Можно ли клеить плёнку самому?", "Можно: нужны ракель, мыльный раствор, нож и чистое стекло. Подскажем инструмент и расход. Для больших окон и бронирующих плёнок лучше доверить работу мастерам."),
]
INFO = {
 "o-kompanii": "<p>ТОП плёнки продаёт оконные, солнцезащитные, зеркальные, атермальные, бронирующие, декоративные и автомобильные плёнки и выполняет монтаж в Москве и Московской области. Работаем с частными клиентами, офисами, монтажными бригадами и оптовыми покупателями.</p><h2>Что мы делаем</h2><ul><li>Подбираем плёнку под задачу и считаем расход</li><li>Продаём рулоны и отрезы, отправляем по России</li><li>Клеим под ключ и демонтируем старую плёнку</li><li>Консультируем по бронирующим и защитным плёнкам</li></ul>",
 "sertifikaty": "<p>На плёнки каталога предоставляем документы по запросу: паспорта и сертификаты производителей. Для бронирующих и защитных плёнок сообщим класс и условия применения.</p><p>Если вам нужны документы для тендера или объекта, укажите это в заявке.</p>",
 "portfolio": "<p>Раздел наполняется фотографиями реализованных объектов: квартиры, офисы, витрины, фасады. Если вам нужны примеры работ под вашу задачу, оставьте заявку.</p>",
 "dostavka-i-oplata": "<h2>Доставка</h2><ul><li>Москва и МО: курьер или самовывоз</li><li>Россия: транспортные компании, рулоны и отрезы</li></ul><h2>Оплата</h2><p>Для организаций работаем по счёту. Способы оплаты для частных клиентов уточняет менеджер при заказе.</p>",
 "garantiya": "<p>Условия гарантии на плёнку и монтаж фиксируются в договоре или заказ-наряде. Гарантия не распространяется на случаи нарушения правил ухода и эксплуатации. Рекомендации по уходу даём после монтажа.</p>",
 "kontakty": "<p>Звоните, пишите или оставляйте заявку на сайте. Укажите город, размеры окон и задачу, чтобы мы сразу подготовили расчёт.</p>",
 "opt": "<p>Оптовые поставки архитектурных, солнцезащитных, зеркальных и бронирующих плёнок для монтажных компаний, дилеров и застройщиков. Рулоны 1,23, 1,52 и 1,82 м, отгрузка по России транспортными компаниями.</p><ul><li>Индивидуальные условия от объёма</li><li>Счёт и документы для организаций</li><li>Помощь с подбором ассортимента</li></ul><p>Запросите оптовый прайс и каталог образцов.</p>",
 "prices": "<p>Актуальные цены подтверждает менеджер при расчёте: итоговая стоимость зависит от размера рулона или отреза, наличия и объёма заказа.</p>",
 "calculator": "<p>Введите размеры окон, ширину рулона и запас на подрезку: калькулятор покажет площадь и ориентировочный расход плёнки. Для точного раскроя оставьте заявку.</p>",
}
TONE_TXT = {"clear": "прозрачная", "dark": "тёмная", "frost": "матовая или с рисунком", "gold": "золотистая", "blue": "цветная", "silver": "зеркальная серебристая"}

def cd(s):
    s = "" if s is None else str(s)
    return "<![CDATA[" + s.replace("]]>", "]]]]><![CDATA[>") + "]]>"

pages = {}  # tuple(path) -> dict
nid = [1]
def add(path, d):
    d["id"] = nid[0]; nid[0] += 1; pages[tuple(path)] = d
hseo = {}
rows = []
for r in S:
    if r["URL"] == "/":
        hseo = {"title": r["Title"], "desc": r["Description"], "h1": r["H1"]}; continue
    rows.append(r)
pid2url = {r["page_id"]: r["URL"] for r in S}
links = {}
for l in LK:
    s, t = l["source_page_id"], l["target_page_id"]
    if t in pid2url and pid2url[t] != "/":
        links.setdefault(s, [])
        if all(x[0] != pid2url[t] for x in links[s]): links[s].append([pid2url[t], l["Предлагаемый анкор"]])
h2s = {}
for h in H: h2s.setdefault(h["page_id"], []).append(h)

def body_for(r):
    pid, typ, url = r["page_id"], r["Тип"], r["URL"]; slug = url.strip("/").split("/")[-1]
    rows_ = h2s.get(pid, [])
    if typ == "статья":
        out = ["<p>" + e(r["Description"] or "") + "</p>"]
        for h in rows_:
            tag = "h2" if h["Уровень"] == "H2" else "h3"
            t = str(h["Заголовок H2/H3"] or "")
            out.append("<%s>%s</%s>" % (tag, e(t), tag))
            out.append('<div class="tz"><b>Тезисы раздела:</b> %s%s</div>' % (e(str(h["Тезисы раздела"] or "")), (" <br><b>Формат:</b> " + e(str(h["Пример / Таблица / Медиа"]))) if h.get("Пример / Таблица / Медиа") else ""))
        return "".join(out)
    if typ in ("категория", "подкатегория"):
        return "<p>" + e(TXT.get(slug, r["Description"] or "")) + "</p>"
    if typ == "услуга":
        base = SERV.get(slug, r["Description"] or "")
        return "<p>%s</p><h2>Как проходит работа</h2><ol><li>Заявка и уточнение задачи по телефону</li><li>Замер окон и подбор плёнки</li><li>Согласование стоимости и сроков</li><li>Монтаж, уборка и рекомендации по уходу</li></ol><h2>От чего зависит стоимость</h2><p>Цена складывается из площади стекла, выбранной плёнки, типа и высоты окон, условий доступа и необходимости демонтажа старой плёнки. Точную стоимость называем после замера или по размерам из заявки.</p>" % e(base)
    if typ == "хаб":
        return "<p>" + e(r["Description"] or "") + "</p>"
    if slug in INFO: return INFO[slug]
    if slug == "faq": return ""
    if slug == "blog": return ""
    return "<p>" + e(r["Description"] or "") + "</p>"

for r in rows:
    url = r["URL"]; path = [x for x in url.strip("/").split("/")]
    typ = r["Тип"]; slug = path[-1]
    tz = TZ.get(r["page_id"], {})
    meta = {"_tl_type": typ, "_tl_h1": r["H1"], "_tl_title": r["Title"], "_tl_desc": r["Description"], "_tl_pid": r["page_id"], "_tl_cluster": r["Кластер"]}
    if typ == "статья": meta["_tl_draft"] = "1"
    lk = links.get(r["page_id"], [])[:8]
    if lk: meta["_tl_links"] = json.dumps(lk, ensure_ascii=False)
    if slug == "faq": meta["_tl_faq"] = json.dumps([[q, a] for q, a in FAQ], ensure_ascii=False)
    title = r["H1"]
    if typ in ("категория", "подкатегория"): title = re.split(r"\s[—–]\s|:", r["H1"])[0] if len(r["H1"]) > 60 else r["H1"]
    add(path, {"title": title, "slug": slug, "content": body_for(r), "status": "publish", "meta": meta, "order": int(re.sub(r"\D", "", r["page_id"]) or 0)})

# товары
nprod = 0
for p in PR:
    cat = "catalog/" + p["cat"]
    path = cat.split("/") + [p["slug"]]
    if tuple(cat.split("/")) not in pages: continue
    name = re.sub(r"^Src Pg \d+\s+", "", p["h1"]).strip()
    props = p["props"]
    pl = "; ".join("%s: %s" % (k.rstrip(), v) for k, v in props[:6])
    desc = "%s: характеристики, размеры рулонов и цены. Доставка по России, монтаж в Москве и МО." % name
    meta = {"_tl_type": "товар", "_tl_h1": name, "_tl_title": (name + " — купить в Москве")[:78], "_tl_desc": desc[:200], "_tl_tone": p["tone"],
            "_tl_props": json.dumps(props, ensure_ascii=False)}
    if p["prices"]: meta["_tl_prices"] = json.dumps(p["prices"], ensure_ascii=False)
    body = "<p>%s%s</p>" % (e(name) + ". " + ("Размеры: " + ", ".join(p["sizes"]) + ". " if p["sizes"] else ""), e(pl + ".") if pl else "")
    add(path, {"title": name, "slug": p["slug"], "content": body, "status": "publish", "meta": meta, "order": 1000})
    nprod += 1

# проверка родителей
for p in list(pages):
    if len(p) > 1 and p[:-1] not in pages: print("НЕТ РОДИТЕЛЯ", p)

out = ['<?xml version="1.0" encoding="UTF-8" ?>\n<rss version="2.0" xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:wp="http://wordpress.org/export/1.2/">\n<channel>\n<title>ТОП плёнки</title><link>%s</link><description></description><language>ru-RU</language><wp:wxr_version>1.2</wp:wxr_version><wp:base_site_url>%s</wp:base_site_url><wp:base_blog_url>%s</wp:base_blog_url>\n' % (BASE, BASE, BASE)]
def item(d, parent):
    s = ["<item>\n<title>%s</title><link>%s</link><pubDate>Tue, 01 Dec 2026 09:00:00 +0000</pubDate><dc:creator>%s</dc:creator><guid isPermaLink=\"false\">%s/?p=%d</guid><description></description>" % (cd(d["title"]), BASE, cd("admin"), BASE, d["id"]),
         "<content:encoded>%s</content:encoded><excerpt:encoded>%s</excerpt:encoded>" % (cd(d["content"]), cd("")),
         "<wp:post_id>%d</wp:post_id><wp:post_date>2026-12-01 09:00:00</wp:post_date><wp:post_date_gmt>2026-12-01 09:00:00</wp:post_date_gmt><wp:post_modified>2026-12-01 09:00:00</wp:post_modified><wp:post_modified_gmt>2026-12-01 09:00:00</wp:post_modified_gmt><wp:comment_status>closed</wp:comment_status><wp:ping_status>closed</wp:ping_status>" % d["id"],
         "<wp:post_name>%s</wp:post_name><wp:status>%s</wp:status><wp:post_parent>%d</wp:post_parent><wp:menu_order>%d</wp:menu_order><wp:post_type>page</wp:post_type><wp:post_password></wp:post_password><wp:is_sticky>0</wp:is_sticky>" % (d["slug"], d["status"], parent, d.get("order", 0))]
    for k, v in d["meta"].items():
        if v in (None, ""): continue
        s.append("<wp:postmeta><wp:meta_key>%s</wp:meta_key><wp:meta_value>%s</wp:meta_value></wp:postmeta>" % (k, cd(v)))
    s.append("</item>\n"); return "".join(s)
for p in sorted(pages, key=lambda x: (len(x), x)):
    d = pages[p]; par = pages[p[:-1]]["id"] if len(p) > 1 else 0
    out.append(item(d, par))
out.append("</channel>\n</rss>\n")
os.makedirs("out", exist_ok=True)
open("out/toplenki-import.xml", "w", encoding="utf-8").write("".join(out))
json.dump(hseo, open("toplenki-theme/home-seo.json", "w", encoding="utf8"), ensure_ascii=False)
print("pages", len(pages), "products", nprod, "drafts", sum(1 for d in pages.values() if d["meta"].get("_tl_draft")))

json.dump({"+".join(k):d["title"] for k,d in pages.items()},open("out/pages_index.json","w",encoding="utf8"),ensure_ascii=False)
