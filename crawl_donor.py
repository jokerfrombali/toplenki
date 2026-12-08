import re,json,html,urllib.request,os
from concurrent.futures import ThreadPoolExecutor
urls=[]
for f in ["sm-iblock-4.xml","sm-iblock-6.xml"]:
    urls+=re.findall(r"<loc>([^<]+)",open(f,encoding="utf8").read())
urls=[u for u in dict.fromkeys(urls)]
U="https://ultrasolarblock.ru"
def txt(s): return re.sub(r"\s+"," ",html.unescape(re.sub(r"<[^>]+>"," ",s))).strip()
def get(u):
    for _ in range(2):
        try: return urllib.request.urlopen(urllib.request.Request(u,headers={"User-Agent":"Mozilla/5.0"}),timeout=40).read().decode("utf8","replace")
        except Exception as e: err=e
    return ""
def parse(u):
    t=get(u)
    if not t: return {"url":u,"err":1}
    d={"url":u.replace(U,"")}
    m=re.search(r"<h1[^>]*>(.*?)</h1>",t,re.S); d["h1"]=txt(m.group(1)) if m else ""
    m=re.search(r"<title>(.*?)</title>",t,re.S); d["title"]=txt(m.group(1)) if m else ""
    m=re.search(r'name="description" content="([^"]*)"',t); d["desc"]=html.unescape(m.group(1)) if m else ""
    m=re.search(r'property="og:image" content="([^"]*)"',t); d["og"]=m.group(1) if m else ""
    d["product"]="product_detail_title" in t
    if d["product"]:
        m=re.search(r'js-product-price"[^>]*>([^<]*)',t); d["price"]=re.sub(r"\D","",html.unescape(m.group(1))) if m else ""
        m=re.search(r'product_card__block__code[^>]*>(.*?)</',t,re.S)
        imgs=re.findall(r'(?:data-src|src|href)="(/upload/iblock/[^"]+\.(?:jpg|jpeg|png|webp))"',t)
        d["imgs"]=list(dict.fromkeys(imgs))[:4]
        i=t.find('data-entity="product-name"'); seg=t[i:i+20000]
        d["body"]=txt(seg)[:2500]
        d["offers"]=list(dict.fromkeys(re.findall(r'itemprop="price" content="(\d+)"',t)))[:10]
        d["sku"]=[txt(x) for x in re.findall(r'block-property-text-item[^>]*>(.*?)</div>',t,re.S)][:12]
    else:
        m=re.search(r'class="[^"]*(?:section_description|category-description|catalog-section-desc)[^"]*"[^>]*>(.*?)</div>',t,re.S)
        d["body"]=txt(m.group(1))[:1500] if m else ""
    return d
with ThreadPoolExecutor(8) as ex: R=list(ex.map(parse,urls))
json.dump(R,open("donor.json","w",encoding="utf8"),ensure_ascii=False)
print(len(R),sum(1 for r in R if r.get("product")),sum(1 for r in R if r.get("err")))
