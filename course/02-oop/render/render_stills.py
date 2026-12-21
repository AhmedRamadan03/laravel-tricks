#!/usr/bin/env python3
"""Render one 1920x1080 still per scene from shots.json using headless Chrome.

Run:  python3 render_stills.py [scene-id ...]
"""
import html
import json
import re
import subprocess
import sys
from pathlib import Path

HERE = Path(__file__).resolve().parent
ROOT = HERE.parents[2]  # course/00-intro/render -> repo root (paths in shots.json are repo-relative)
FONTS = HERE / "fonts"
PNG = HERE / "stills"
HTM = HERE / "html"
PNG.mkdir(exist_ok=True)
HTM.mkdir(exist_ok=True)

KW = {
    "class", "implements", "extends", "public", "private", "protected", "function",
    "return", "use", "new", "if", "else", "foreach", "for", "while", "fn", "static",
    "void", "array", "int", "bool", "string", "true", "false", "null", "namespace",
    "const", "set", "echo", "try", "catch", "throw",
}

TOKEN = re.compile(
    r"(?P<comment>//[^\n]*|\#[^\n]*)"
    r"|(?P<string>'(?:\\.|[^'\\])*'|\"(?:\\.|[^\"\\])*\")"
    r"|(?P<var>\$[A-Za-z_]\w*)"
    r"|(?P<number>\b\d+(?:\.\d+)?\b)"
    r"|(?P<word>[A-Za-z_]\w*)"
    r"|(?P<arrow>->|::)"
    r"|(?P<other>[\s\S])"
)


def hl(code: str) -> str:
    out = []
    pos = 0
    for m in TOKEN.finditer(code):
        if m.start() > pos:
            out.append(html.escape(code[pos:m.start()]))
        pos = m.end()
        kind = m.lastgroup
        text = html.escape(m.group())
        if kind == "comment":
            out.append(f'<span class="c">{text}</span>')
        elif kind == "string":
            out.append(f'<span class="s">{text}</span>')
        elif kind == "var":
            out.append(f'<span class="v">{text}</span>')
        elif kind == "number":
            out.append(f'<span class="n">{text}</span>')
        elif kind == "word":
            if m.group() in KW:
                out.append(f'<span class="k">{text}</span>')
            else:
                out.append(f'<span class="w">{text}</span>')
        elif kind == "arrow":
            out.append(f'<span class="a">{text}</span>')
        else:
            out.append(text)
    if pos < len(code):
        out.append(html.escape(code[pos:]))
    return "".join(out)


CSS = """
@font-face{font-family:'CairoX';src:url('file://{FONTS}/Cairo.ttf');font-weight:200 1000;font-style:normal}
@font-face{font-family:'MonoX';src:url('file://{FONTS}/JetBrainsMono.ttf');font-weight:100 800;font-style:normal}
*{margin:0;padding:0;box-sizing:border-box}
html,body{width:1920px;height:1080px;overflow:hidden}
body{background:#090B0F;font-family:'CairoX',sans-serif;color:#E9ECF1}
.stage{position:relative;width:1920px;height:1080px;overflow:hidden;
  background:radial-gradient(1200px 700px at 78% 8%,#141B25 0%,#0A0D12 55%,#07090C 100%)}
.glow{position:absolute;width:900px;height:900px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,77,69,.10) 0%,rgba(255,77,69,0) 70%);
  right:-260px;top:-320px}
.grid{position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),
  linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
  background-size:64px 64px}
.head{position:absolute;top:64px;right:96px;left:96px;text-align:right}
.kicker{font-size:26px;font-weight:600;color:#FF6A62;letter-spacing:0}
.kicker span{color:#7C8797}
.headline{font-size:58px;font-weight:800;line-height:1.25;margin-top:6px;color:#FFFFFF}
.card{position:absolute;left:96px;right:96px;top:200px;bottom:120px;
  background:#0F141B;border:1px solid #222A35;border-radius:26px;overflow:hidden;
  box-shadow:0 40px 80px rgba(0,0,0,.55)}
.cardhead{display:flex;align-items:center;justify-content:space-between;direction:ltr;
  padding:20px 34px;border-bottom:1px solid #1C232C;background:#0C1117}
.file{font-family:'MonoX',monospace;font-size:24px;color:#8A94A6;direction:ltr}
.badge{font-size:24px;font-weight:700;padding:6px 22px;border-radius:999px}
.badge.before{color:#FF7A72;background:rgba(255,77,69,.12);border:1px solid rgba(255,77,69,.35)}
.badge.after{color:#4ADE80;background:rgba(74,222,128,.10);border:1px solid rgba(74,222,128,.32)}
pre.code{position:absolute;top:70px;left:0;right:0;bottom:0;padding:22px 34px;
  font-family:'MonoX',monospace;direction:ltr;text-align:left;color:#C9D1D9;
  white-space:pre;overflow:hidden}
.c{color:#5F7D63;font-style:italic}
.s{color:#CE9178}
.v{color:#9CDCFE}
.n{color:#B5CEA8}
.k{color:#569CD6}
.w{color:#D7DEE8}
.a{color:#C8C8C8}
.footer{position:absolute;left:96px;right:96px;bottom:44px;display:flex;direction:ltr;
  align-items:center;justify-content:space-between}
.brand{display:flex;align-items:center;gap:14px;direction:ltr;border:1px solid #2A3340;
  border-radius:12px;padding:8px 18px;background:rgba(12,16,22,.7)}
.mark{color:#FF4D45;font-family:'MonoX',monospace;font-weight:800;font-size:30px}
.brandname{font-size:26px;font-weight:700;color:#E9ECF1}
.handle{font-family:'MonoX',monospace;font-size:24px;color:#5F6B7C;direction:ltr;unicode-bidi:isolate}
.bar{position:absolute;left:0;bottom:0;height:5px;background:#FF4D45;opacity:.85}
.bartrack{position:absolute;left:0;bottom:0;right:0;height:5px;background:rgba(255,255,255,.06)}
/* chat */
.chat{position:absolute;left:50%;transform:translateX(-50%);top:250px;width:1020px;
  background:#0F141B;border:1px solid #222A35;border-radius:26px;padding:0;overflow:hidden;
  box-shadow:0 40px 80px rgba(0,0,0,.55)}
.chathead{display:flex;align-items:center;gap:16px;padding:20px 28px;background:#0C1117;
  border-bottom:1px solid #1C232C;direction:rtl}
.avatar{width:46px;height:46px;border-radius:50%;background:#243040;color:#9FB0C6;
  display:flex;align-items:center;justify-content:center;font-weight:700;font-size:22px}
.who{font-size:26px;font-weight:700}
.chatbody{padding:44px 40px 54px;direction:rtl}
.bubble{max-width:760px;background:#16212C;border:1px solid #223040;border-radius:18px 18px 6px 18px;
  padding:24px 28px;font-size:33px;line-height:1.65;margin-right:auto}
.time{font-size:22px;color:#6B7789;margin-top:14px;text-align:left;direction:ltr;unicode-bidi:isolate}
/* table */
.tbl{position:absolute;left:50%;transform:translateX(-50%);top:238px;width:1500px;
  background:#0F141B;border:1px solid #222A35;border-radius:24px;overflow:hidden;
  box-shadow:0 40px 80px rgba(0,0,0,.55)}
.tblhead{display:flex;align-items:center;justify-content:space-between;padding:18px 30px;
  background:#0C1117;border-bottom:1px solid #1C232C}
.tblname{font-family:'MonoX',monospace;font-size:26px;color:#8A94A6;direction:ltr}
.tblcnt{font-size:24px;color:#FF7A72}
table{width:100%;border-collapse:collapse;font-family:'MonoX',monospace;font-size:22px;direction:ltr}
th,td{text-align:left;padding:18px 24px;border-bottom:1px solid #1A212A;color:#A9B4C4}
th{color:#6B7789;font-weight:500;font-size:20px;letter-spacing:.04em;text-transform:uppercase}
tr.bad td{background:rgba(255,77,69,.07);color:#FFB4AF}
tr.bad td.exc{color:#FF8B84}
/* list */
.list{position:absolute;left:50%;transform:translateX(-50%);top:226px;width:1320px;direction:rtl}
.row{display:flex;align-items:center;gap:26px;padding:13px 26px;margin-bottom:12px;
  background:#0F141B;border:1px solid #1E2632;border-radius:16px}
.num{width:56px;height:56px;border-radius:50%;background:rgba(255,77,69,.12);
  border:1px solid rgba(255,77,69,.4);color:#FF6A62;font-weight:800;font-size:26px;
  display:flex;align-items:center;justify-content:center;flex:0 0 auto}
.lbl{font-size:31px;font-weight:700;flex:1}
.eng{font-family:'MonoX',monospace;font-size:24px;color:#7F8B9D;direction:ltr}
/* callout */
.callout{position:absolute;left:50%;transform:translateX(-50%);top:300px;width:1280px;
  background:#0F141B;border:1px solid #2A3340;border-radius:24px;padding:54px 60px;
  direction:rtl;box-shadow:0 40px 80px rgba(0,0,0,.55)}
.callout .ln{font-family:'MonoX',monospace;font-size:46px;color:#F5D76E;direction:ltr;
  text-align:left;margin-bottom:18px}
.callout .note{font-size:30px;color:#9AA6B8;margin-top:26px}
/* term */
.term{position:absolute;left:50%;transform:translateX(-50%);top:300px;width:1400px;
  background:#0B0F14;border:1px solid #222A35;border-radius:20px;overflow:hidden;
  box-shadow:0 40px 80px rgba(0,0,0,.55)}
.termhead{display:flex;gap:10px;padding:16px 22px;background:#0F141B;border-bottom:1px solid #1C232C}
.dot{width:14px;height:14px;border-radius:50%}
.termbody{padding:44px 46px;font-family:'MonoX',monospace;font-size:38px;direction:ltr;text-align:left}
.prompt{color:#4ADE80}
.cmd{color:#E9ECF1}
.termnote{font-family:'CairoX';font-size:30px;color:#9AA6B8;padding:0 46px 44px;direction:rtl;text-align:right}
/* hero */
.hero{position:absolute;left:120px;right:120px;top:0;bottom:0;display:flex;flex-direction:column;
  align-items:center;justify-content:center;text-align:center;direction:rtl;padding-bottom:80px}
.hero .big{font-size:104px;font-weight:800;line-height:1.28;color:#FFFFFF;max-width:1560px}
.hero .rule{width:180px;height:8px;background:#FF4D45;border-radius:999px;margin:34px 0 30px}
.hero .sub{font-size:40px;color:#9AA6B8;font-weight:600}
.num.pill{width:auto;min-width:130px;padding:0 18px;border-radius:999px;font-family:'CairoX',sans-serif;
  font-size:24px}
.list.tight{top:206px}
.list.tight .row{padding:7px 26px;margin-bottom:9px}
.list.tight .num{width:50px;height:50px;font-size:24px}
.list.tight .lbl{font-size:29px}
/* outro */
.outro{position:absolute;left:50%;transform:translate(-50%,-50%);top:50%;width:1500px;direction:rtl;text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:14px;margin-top:8px;justify-content:center}
.chip{font-family:'MonoX',monospace;font-size:24px;color:#C9D1D9;background:#0F141B;
  border:1px solid #222A35;border-radius:12px;padding:12px 20px;direction:ltr}
.biglink{font-family:'MonoX',monospace;font-size:52px;color:#FF6A62;direction:ltr;
  margin-top:40px;display:block;text-align:center}
.sub{font-size:32px;color:#9AA6B8;margin-top:30px}
.cta{font-size:34px;font-weight:800;color:#FFFFFF;margin-top:34px}
.cta span{color:#FF6A62}
"""


CSS = CSS.replace("{FONTS}", str(FONTS))


def footer(idx, total):
    pct = 100.0 * idx / total
    return f"""
  <div class="bartrack"></div><div class="bar" style="width:{pct:.2f}%"></div>
  <div class="footer">
    <div class="brand"><span class="mark">L.</span><span class="brandname">لارافيل بالمصري</span></div>
    <div class="handle">@laravelbelmasry</div>
  </div>"""


def head(shot):
    kicker = shot.get("kicker")
    k = f'<div class="kicker">{html.escape(kicker)}</div>' if kicker else ""
    return f'<div class="head">{k}<div class="headline">{html.escape(shot["headline"])}</div></div>'


def code_card(shot):
    path = ROOT / shot["file"]
    code = path.read_text().rstrip("\n")
    lines = code.split("\n")
    longest = max(len(l) for l in lines)
    # fit font size into the card
    h_room = 1080 - 200 - 120 - 70 - 22 - 22 - 24   # card, header, padding, slack
    s_h = h_room / (len(lines) * 1.4)
    s_w = (1920 - 192 - 68) / (longest * 0.6)
    size = max(shot.get("min_font", 12.0), min(27.0, s_h, s_w))
    badge = shot.get("badge", "")
    cls = "before" if badge == "قبل" else "after"
    badge_html = f'<span class="badge {cls}">{html.escape(badge)}</span>' if badge else ""
    return f"""
  <div class="card">
    <div class="cardhead"><span class="file">{html.escape(shot["file"])}</span>{badge_html}</div>
    <pre class="code" style="font-size:{size:.1f}px;line-height:1.4">{hl(code)}</pre>
  </div>"""


def hero(shot):
    big = shot.get("big", "")
    size = 104 if len(big) <= 24 else 86
    sub = shot.get("sub", "")
    sub_html = f'<div class="sub">{html.escape(sub)}</div>' if sub else ""
    return f"""
  <div class="hero">
    <div class="big" style="font-size:{size}px">{html.escape(big)}</div>
    <div class="rule"></div>
    {sub_html}
  </div>"""


def chat(shot):
    c = shot.get("chat", {})
    who = c.get("who", "عميل")
    avatar = c.get("avatar", who[:1])
    bubble = c.get("bubble", "")
    time = c.get("time", "")
    return f"""
  <div class="chat">
    <div class="chathead"><div class="avatar">{html.escape(avatar)}</div><div class="who">{html.escape(who)}</div></div>
    <div class="chatbody">
      <div class="bubble">{html.escape(bubble)}</div>
      <div class="time">{html.escape(time)}</div>
    </div>
  </div>"""


def table(shot):
    t = shot.get("table", {})
    cols = t.get("cols", [])
    thead = "".join(f"<th>{html.escape(str(c))}</th>" for c in cols)
    body = ""
    for r in t.get("rows", []):
        cells = r.get("cells", []) if isinstance(r, dict) else r
        bad = bool(r.get("bad")) if isinstance(r, dict) else False
        cls = ' class="bad"' if bad else ""
        tds = "".join(f"<td>{html.escape(str(c))}</td>" for c in cells)
        body += f"<tr{cls}>{tds}</tr>"
    return f"""
  <div class="tbl">
    <div class="tblhead"><span class="tblname">{html.escape(t.get('name', ''))}</span>
      <span class="tblcnt">{html.escape(t.get('count', ''))}</span></div>
    <table><thead><tr>{thead}</tr></thead>
    <tbody>{body}</tbody></table>
  </div>"""


def listing(shot):
    rows = ""
    for it in shot.get("items", []):
        cls = "num pill" if it.get("pill") else "num"
        eng = f'<div class="eng">{html.escape(it["eng"])}</div>' if it.get("eng") else ""
        rows += (f'<div class="row"><div class="{cls}">{html.escape(str(it.get("num", "")))}</div>'
                 f'<div class="lbl">{html.escape(it.get("label", ""))}</div>{eng}</div>')
    extra = " tight" if len(shot.get("items", [])) >= 8 else ""
    return f'<div class="list{extra}">{rows}</div>'


def callout(shot):
    lines = "".join(f'<div class="ln">{html.escape(l)}</div>' for l in shot["lines"])
    return f"""
  <div class="callout">{lines}<div class="note">{html.escape(shot.get("note",""))}</div></div>"""


def term(shot):
    return f"""
  <div class="term">
    <div class="termhead"><span class="dot" style="background:#FF5F57"></span>
      <span class="dot" style="background:#FEBC2E"></span>
      <span class="dot" style="background:#28C840"></span></div>
    <div class="termbody"><span class="prompt">$ </span><span class="cmd">{html.escape(shot["cmd"])}</span></div>
    <div class="termnote">{html.escape(shot.get("note",""))}</div>
  </div>"""


def outro(shot):
    chips = "".join(f'<span class="chip">{html.escape(c)}</span>' for c in shot.get("chips", []))
    return f"""
  <div class="outro">
    <div class="chips">{chips}</div>
    <span class="biglink">{html.escape(shot.get("link",""))}</span>
    <div class="sub">{html.escape(shot.get("sub",""))}</div>
    <div class="cta">{html.escape(shot.get("cta",""))}</div>
  </div>"""



def build_html(shot, idx, total):
    kind = shot["kind"]
    body = {"code": code_card, "hero": hero, "chat": chat, "table": table, "list": listing,
            "callout": callout, "term": term, "outro": outro}[kind](shot)
    head_html = "" if kind == "hero" else head(shot)
    return f"""<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8">
<style>{CSS}</style></head><body><div class="stage">
  <div class="glow"></div><div class="grid"></div>
  {head_html}
  {body}
  {footer(idx, total)}
</div></body></html>"""


def main():
    shots = json.loads((HERE / "shots.json").read_text())
    only = sys.argv[1:] or None
    total = len(shots)
    for i, shot in enumerate(shots, 1):
        if only and shot["id"] not in only:
            continue
        html_path = HTM / f'{shot["id"]}.html'
        html_path.write_text(build_html(shot, i, total))
        out = PNG / f'{shot["id"]}.png'
        subprocess.run(
            ["google-chrome", "--headless=new", "--no-sandbox", "--disable-gpu",
             "--hide-scrollbars", "--force-device-scale-factor=1",
             "--window-size=1920,1080", "--virtual-time-budget=4000",
             f"--screenshot={out}", f"file://{html_path}"],
            check=True, capture_output=True,
        )
        print("rendered", shot["id"], out.stat().st_size)


if __name__ == "__main__":
    main()
