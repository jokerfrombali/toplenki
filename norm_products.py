import json,re
R=json.load(open("donor.json",encoding="utf8"))
CAT={"solntsezashchitnye-plenki":"solntsezashchitnye-plenki","broniruyushchie_plenki":"broniruyushchie-plenki","dekorativnye_plenki":"dekorativnye-i-matovye-plenki","zerkalnye_plenki":"zerkalnye-plenki","teplozashchitnye_plenki":"atermalnye-i-teplozashchitnye-plenki","avtomobilnaya":"avtomobilnye-plenki","instrumenty_dlya_tonirovki":"instrumenty-dlya-tonirovki"}
def props(body):
    m=re.search(r"Характеристики(.*?)(?:Другие характеристики|if \(document|$)",body)
    s=m.group(1) if m else ""
    out=[]
    for k,v in re.findall(r"([А-ЯA-Z][^:]{2,45}?):\s*(.+?)(?=\s+[А-ЯA-Z][^:]{2,45}?:|$)",s):
        if k.strip().lower().startswith("артикул"): continue
        out.append([k.strip(),v.strip()[:80]])
    return out
def tone(h):
    h=h.lower()
    if any(x in h for x in["прозрач","cl "," cl"]): return "clear"
    if any(x in h for x in["уголь","carbon","карбон","ch ","black","чёрн","черн"]): return "dark"
    if any(x in h for x in["матов","белая","иней","frost","декор"]): return "frost"
    if any(x in h for x in["gold","золот","bronze","бронз"]): return "gold"
    if any(x in h for x in["blue","син","green","зелен","зелён"]): return "blue"
    return "silver"
P=[]
for r in R:
    if not r.get("product"): continue
    segs=r["url"].strip("/").split("/")
    cat=None
    for s in segs:
        if s in CAT: cat=CAT[s]
    if not cat: cat="arkhitekturnye-plenki"
    slug=segs[-1].replace("_","-")[:70]
    sizes=r["sku"] if r["sku"] else []
    sizes=[s for s in sizes if re.search(r"\d",s) and len(s)<25]
    off=r["offers"]
    prices=None
    if sizes and len(sizes)==len(off): prices=[[s,int(p)] for s,p in zip(sizes,off)]
    name=re.sub(r"\s*\((?:Ю\.? ?К.*?|Тайвань.*?|Корея.*?|[^)]*рулон[^)]*)\)\s*$","",r["h1"]).strip()
    art=re.search(r"Артикул:\s*(\S[^ ]*(?: [^ ]+)?)",r["body"])
    P.append({"cat":cat,"slug":slug,"h1":r["h1"],"name":name,"sizes":sizes,"prices":prices,"props":props(r["body"]),"tone":tone(r["h1"]),"orig":r["url"]})
seen={};
for p in P:
    k=(p["cat"],p["slug"]); seen[k]=seen.get(k,0)+1
    if seen[k]>1: p["slug"]+=f"-{seen[k]}"
json.dump(P,open("products.json","w",encoding="utf8"),ensure_ascii=False,indent=0)
import collections
print(len(P),collections.Counter(p["cat"] for p in P),collections.Counter(p["tone"] for p in P),sum(1 for p in P if p["prices"]),sum(1 for p in P if p["props"]))
for p in P[:6]+P[70:74]: print(p["slug"],"|",p["h1"][:60],"|",p["sizes"],p["prices"],p["props"][:4])
