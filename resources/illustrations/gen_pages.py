"""Hero illustrations for the service and product pages (hero-*.webp).

Each is an HTML page styled by base.css + pages.css, drawn with headless Chrome and saved as a
transparent WebP straight into public/assets/images/. Needs Chrome and ffmpeg (no Pillow).

usage: python -X utf8 gen_pages.py [name ...]      (no names = all)
"""
import random
import subprocess
import sys
from pathlib import Path

HERE = Path(__file__).parent
OUT = HERE / "out"
PUBLIC = HERE.parent.parent / "public" / "assets" / "images"
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
W, H = 1000, 740

CSS = """
@import url("https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap");
.stage{width:1000px;height:740px}
.glow{position:absolute;inset:60px 60px 40px;border-radius:50%;background:radial-gradient(closest-side,rgba(8,120,212,.2),transparent)}
.abs{position:absolute}.main{position:absolute;overflow:hidden}
.chip{z-index:9;font-size:17px;padding:14px 20px 14px 14px;gap:13px}.chip small{font-size:13.5px}.chip .ico{width:46px;height:46px;font-size:20px}
h3{font-size:22px;letter-spacing:-.02em}h4{font-size:17px}
.dark{background:#0f1f3d;border-color:#1d3157;color:#dbe8fb}
.code{font:15.5px/1.95 Consolas,monospace;padding:20px 24px;white-space:pre}
.code i{font-style:normal}.k{color:#7fb8f0}.s{color:#5fd39a}.t{color:#f5b454}.c{color:#6f86ab}
.ln{height:9px;border-radius:6px;background:#dfe9f5}
.pillbig{display:inline-flex;gap:9px;align-items:center;padding:11px 18px;border-radius:11px;background:var(--blue);color:#fff;font-weight:600;font-size:15px}
.led{width:9px;height:9px;border-radius:50%;background:#34d27f;box-shadow:0 0 10px #34d27f}
.tile{display:grid;gap:9px;justify-items:center;padding:17px 8px;border:1px solid var(--line);border-radius:14px;font-size:13.5px;font-weight:600}
.r{display:flex;align-items:center;gap:13px}
table{width:100%;border-collapse:collapse;font-size:14.5px}td,th{text-align:left;padding:12px 8px;border-top:1px solid var(--line)}th{border:0;color:var(--muted);font-weight:500;font-size:13px;padding-bottom:6px}td{font-weight:500}
"""


def ico(name, color="", style=""):
    return f'<span class="ico {color}" style="{style}"><i class="{name if " " in name else "fa-solid " + name}"></i></span>'


def chip(name, title, sub, color, pos):
    return f'<div class="chip" style="{pos}">{ico(name, color)}<div>{title}<small>{sub}</small></div></div>'


def bar(title="", dark=False):
    edge = "border-color:#1d3157" if dark else ""
    ink = "color:#9db4d6" if dark else ""
    return f'<div class="win-bar" style="{edge}"><i class="dot"></i><i class="dot"></i><i class="dot"></i><span class="title" style="font-size:14px;{ink}">{title}</span></div>'


def rack(x, y, w, rows, z=1):
    """rows: list of (height in U, kind). kind: server, blank, you."""
    out, u = "", 34
    for n, kind in rows:
        h = n * u + (n - 1) * 5
        if kind == "blank":
            out += f'<div style="height:{h}px;border-radius:5px;background:repeating-linear-gradient(90deg,#16294b 0 7px,#122342 7px 14px)"></div>'
        elif kind == "you":
            out += f'<div class="r" style="height:{h}px;padding:0 16px;border-radius:6px;background:linear-gradient(90deg,#0878d4,#2ba4f8);color:#fff;font-weight:700;font-size:17px;box-shadow:0 0 0 3px #a9d8ff,0 10px 34px rgba(21,153,237,.75)"><i class="fa-solid fa-server"></i> Your server <span class="led" style="margin-left:auto"></span></div>'
        else:
            holes = '<span style="flex:1;height:10px;border-radius:3px;background:repeating-linear-gradient(90deg,#405b88 0 5px,#2b4268 5px 10px)"></span>'
            out += f'<div class="r" style="height:{h}px;padding:0 14px;border-radius:5px;background:linear-gradient(#2c4470,#223659)"><span class="led"></span><span class="led" style="background:#3aa8ff;box-shadow:0 0 10px #3aa8ff"></span>{holes}</div>'
    return f'<div class="abs" style="left:{x}px;top:{y}px;width:{w}px;z-index:{z};display:grid;gap:5px;padding:18px 16px;border-radius:16px;background:#0c1a33;border:9px solid #1b2f55;box-shadow:0 34px 60px -18px rgba(10,28,66,.6)">{out}</div>'


def web_development():
    # The store from the WordPress page (2178x1554), plus a phone showing one of its products.
    shot = (PUBLIC / "woo commerce wp.png").as_uri()
    k = 930 / 2160  # browser width / visible width of the screenshot
    z = 174 / 735  # phone screen width / cropped width of the photo
    sizes = "".join(f'<span style="display:grid;place-items:center;height:25px;border-radius:7px;font-size:11px;font-weight:600;{"background:#1c382d;color:#fff" if n == "M" else "border:1px solid #d8d0bd"}">{n}</span>' for n in ("S", "M", "L", "XL"))
    return f"""
<div class="abs" style="left:56px;top:14px;width:930px;height:664px;border-radius:15px;background:url('{shot}') {-9 * k}px {-4 * k}px/{2178 * k}px auto;box-shadow:0 18px 34px -16px rgba(16,32,61,.38)"></div>
<div class="abs" style="left:16px;top:356px;width:190px;height:366px;padding:8px;border-radius:32px;background:#15181d;box-shadow:0 8px 18px -8px rgba(16,32,61,.5)">
<div style="position:relative;height:100%;overflow:hidden;border-radius:24px;background:#f3ecde;color:#1c382d">
 <div class="r" style="justify-content:space-between;height:27px;padding:0 17px;font-size:10px;font-weight:600"><span>9:41</span><span><i class="fa-solid fa-wifi"></i> <i class="fa-solid fa-battery-full"></i></span></div>
 <div class="r" style="justify-content:space-between;height:28px;padding:0 14px;font-size:13px"><i class="fa-solid fa-chevron-left"></i><b style="font-size:12px;font-weight:600">New Arrivals</b><i class="fa-solid fa-bag-shopping"></i></div>
 <div style="height:150px;background:url('{shot}') {-816 * z}px {-622 * z}px/{2178 * z}px auto"></div>
 <div style="padding:12px 13px"><div style="white-space:nowrap;font:400 19px/1 'Bebas Neue',sans-serif;letter-spacing:.02em">Afro Fusion Sweatshirt</div>
 <div style="margin:4px 0 9px;font-size:13px;font-weight:600">₹2,499</div>
 <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px">{sizes}</div>
 <div style="margin-top:10px;padding:8px;border-radius:10px;background:#1c382d;color:#fff;font-size:12px;font-weight:600;text-align:center">Add to cart</div></div>
</div></div>"""


def seo():
    # A search performance report for the store on the Web Development page. The figures are made up (marked Sample data).
    rnd = random.Random(7)
    shot = (PUBLIC / "woo commerce wp.png").as_uri()
    days, w, h = 90, 660, 190

    def series(lo, hi, noise):
        pts = []
        for d in range(days):
            t = d / (days - 1)
            week = -.08 if d % 7 in (5, 6) else .02
            v = lo + (hi - lo) * t ** 1.5 + (week + rnd.uniform(-noise, noise)) * (.35 + t)
            pts.append((round(d * w / (days - 1), 1), round(h - max(.03, min(.97, v)) * h, 1)))
        return pts

    def path(pts):
        return "M" + " L".join(f"{x} {y}" for x, y in pts)

    clicks, views = series(.07, .86, .035), series(.2, .7, .03)
    tiles = "".join(f'<div style="padding:15px 18px 13px;background:{bg};color:{ink};{edge}"><div class="r" style="gap:8px;font-size:13px;font-weight:500"><i class="{"fa-solid fa-square-check" if on else "fa-regular fa-square"}"></i>{n}</div><div style="margin-top:3px;font-size:31px;font-weight:600;letter-spacing:-.03em;line-height:1.2">{v}</div></div>' for n, v, bg, ink, on, edge in (
        ("Total clicks", "24.8K", "#2f6fed", "#fff", 1, ""), ("Impressions", "612K", "#5b35b1", "#fff", 1, ""),
        ("Average CTR", "4.1%", "#fff", "#42526b", 0, "border-right:1px solid #e3e8ef"), ("Avg. position", "6.2", "#fff", "#42526b", 0, "")))
    grid = "".join(f'<path d="M0 {y}H{w}" stroke="#e8ecf2"/>' for y in (1, 64, 127, 189))
    months = "".join(f"<span style=\"opacity:{0 if m in ("15 Nov", "30 Nov") else 1}\">{m}</span>" for m in ("1 Sep", "15 Sep", "1 Oct", "15 Oct", "1 Nov", "15 Nov", "30 Nov"))
    rows = "".join(f'<tr><td>{q}</td><td style="color:#2f6fed">{c}</td><td style="color:#5b35b1">{i}</td><td>{p}</td></tr>' for q, c, i, p in (
        ("afro fusion sweatshirt", "3,942", "41,208", "1.3"), ("oversized sweatshirt women", "2,871", "58,640", "2.1"),
        ("pleated midi skirt", "2,106", "47,915", "2.8")))
    nav = "".join(f'<div class="r" style="gap:13px;padding:10px 18px;border-radius:0 22px 22px 0;font-size:13.5px;font-weight:{600 if on else 500};{"background:#dfeafd;color:#1554c0" if on else "color:#4a5a73"}"><i class="fa-solid {i}" style="width:17px;text-align:center"></i>{n}</div>' for i, n, on in (
        ("fa-house", "Overview", 0), ("fa-chart-line", "Performance", 1), ("fa-magnifying-glass", "URL check", 0), ("fa-file-lines", "Pages", 0), ("fa-sitemap", "Sitemaps", 0), ("fa-gauge-high", "Core Web Vitals", 0), ("fa-link", "Links", 0)))
    star = '<i class="fa-solid fa-star"></i> '
    return f"""
<div class="abs" style="left:6px;top:12px;width:978px;height:668px;overflow:hidden;border-radius:16px;border:1px solid #d9e1ec;background:#f6f8fc;box-shadow:0 18px 34px -16px rgba(16,32,61,.38)">
 <div class="r" style="height:58px;padding:0 22px;background:#fff;border-bottom:1px solid #e3e8ef"><b style="font-size:18px;font-weight:600">Search performance</b>
  <span class="r" style="gap:10px;width:390px;margin-left:16px;padding:8px 16px;border-radius:9px;background:#eff3f9;color:#60708a;font-size:13px"><i class="fa-solid fa-magnifying-glass"></i> Inspect any page on yourstore.in</span><span style="margin-left:auto;font-size:12.5px;color:#60708a">Sample data</span></div>
 <div class="abs" style="left:0;top:76px;width:190px;display:grid;gap:3px">{nav}</div>
 <div class="abs" style="left:208px;top:76px;right:20px">
  <div class="r" style="gap:9px;margin-bottom:13px;font-size:12.5px;font-weight:500"><span style="padding:6px 14px;border-radius:20px;background:#dfeafd;color:#1554c0">Search type: Web</span><span style="padding:6px 14px;border-radius:20px;background:#dfeafd;color:#1554c0">Last 3 months</span><span style="padding:6px 14px;border-radius:20px;border:1px solid #cfd8e5;color:#4a5a73"><i class="fa-solid fa-plus"></i> Add filter</span></div>
  <div style="overflow:hidden;border:1px solid #e3e8ef;border-radius:13px;background:#fff"><div style="display:grid;grid-template-columns:repeat(4,1fr);border-bottom:1px solid #e3e8ef">{tiles}</div>
   <div style="padding:20px 32px 12px"><svg viewBox="0 0 {w} {h}" width="100%" style="display:block;overflow:visible"><defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#2f6fed" stop-opacity=".2"/><stop offset="1" stop-color="#2f6fed" stop-opacity="0"/></linearGradient></defs>{grid}<path d="{path(clicks)} V{h} H0Z" fill="url(#g)"/><path d="{path(views)}" fill="none" stroke="#5b35b1" stroke-width="2.4" stroke-linejoin="round"/><path d="{path(clicks)}" fill="none" stroke="#2f6fed" stroke-width="3.2" stroke-linejoin="round"/></svg>
   <div class="r" style="justify-content:space-between;margin-top:9px;font-size:11px;color:#60708a">{months}</div></div></div>
  <div style="margin-top:12px;padding:8px 20px 4px;border:1px solid #e3e8ef;border-radius:13px;background:#fff"><table style="width:520px"><tr><th>Top queries</th><th>Clicks</th><th>Impressions</th><th>Position</th></tr>{rows}</table></div>
 </div></div>
<div class="abs" style="right:8px;top:388px;width:196px;height:342px;padding:8px;border-radius:32px;background:#15181d;box-shadow:0 8px 18px -8px rgba(16,32,61,.5)"><div style="height:100%;overflow:hidden;border-radius:24px;background:#fff">
 <div class="r" style="justify-content:space-between;height:27px;padding:0 17px;font-size:10px;font-weight:600"><span>9:41</span><span><i class="fa-solid fa-wifi"></i> <i class="fa-solid fa-battery-full"></i></span></div>
 <div class="r" style="gap:8px;margin:3px 11px 10px;padding:8px 12px;border:1px solid #dfe4ec;border-radius:20px;font-size:10.5px;white-space:nowrap"><i class="fa-solid fa-magnifying-glass" style="color:#2f6fed"></i>afro fusion sweatshirt</div>
 <div style="margin:0 11px;overflow:hidden;border-radius:13px;border:1px solid #dfe4ec"><div style="height:130px;background:url('{shot}') {-816 * .213}px {-622 * .213}px/{2178 * .213}px auto"></div>
 <div style="padding:9px 11px 11px"><div style="font-size:10px;color:#1b7a48;font-weight:500">yourstore.in</div><div style="font-size:13.5px;line-height:1.25;font-weight:600;color:#1a49b8">Afro Fusion Sweatshirt</div><div style="margin-top:4px;font-size:10px;color:#e08a00">{star * 5}</div><div style="margin-top:3px;font-size:11px;font-weight:600">₹2,499 <span style="color:#1b7a48;font-weight:500">In stock</span></div></div></div>
</div></div>"""


def about():
    # Photo collage: the people, the servers and the kind of site that runs on them.
    def img(n):
        return (PUBLIC / n).as_uri()
    return f"""
<div class="abs" style="left:12px;top:14px;width:392px;height:706px;overflow:hidden;border-radius:28px;background:linear-gradient(170deg,#0a5fb5,#0878d4 48%,#38a9f5)">
 <div class="abs" style="left:-70px;top:250px;width:540px;height:540px;border-radius:50%;background:#2c9bec"></div><div class="abs" style="left:10px;top:330px;width:400px;height:400px;border-radius:50%;background:#58b7f8"></div>
 <div style="position:relative;padding:38px 36px;color:#fff"><div style="font-size:45px;font-weight:600;letter-spacing:-.04em;line-height:1.06">Real people.<br>Every ticket.</div><div style="margin-top:14px;font-size:18px;font-weight:500">24x7, 365 days a year</div></div>
 <img src="{img("support-agent.webp")}" class="abs" style="left:-14px;bottom:-6px;width:424px"></div>
<div class="abs" style="left:420px;top:14px;width:566px;height:336px;overflow:hidden;border-radius:28px;background:radial-gradient(circle at 60% 25%,#2d5da6,#0d1d3a 72%)">
 <img src="{img("cloudmate-server.webp")}" class="abs" style="left:40px;top:-10px;width:490px;filter:brightness(1.25) contrast(1.05)">
 <div class="abs" style="left:0;right:0;bottom:0;height:150px;background:linear-gradient(transparent,#0d1d3a 85%)"></div>
 <div class="abs" style="left:32px;bottom:24px;color:#fff;font-size:29px;line-height:1.12;font-weight:600;letter-spacing:-.03em">Servers and cloud</div></div>
<div class="abs" style="left:420px;top:366px;width:322px;height:354px;overflow:hidden;border-radius:28px;background:url('{img("woo commerce wp.png")}') -363px -273px/955px auto #efe8d9"><div class="abs" style="left:0;right:0;bottom:0;padding:70px 26px 24px;background:linear-gradient(transparent,rgba(13,25,22,.9));color:#fff;font-size:25px;font-weight:600;letter-spacing:-.03em;line-height:1.15">Websites that<br>run on them</div></div>
<div class="abs" style="left:758px;top:366px;width:228px;height:354px;padding:30px 26px;border-radius:28px;background:#fff;border:1px solid #d6e4f3"><img src="{img("cloudmate-logo-dark.webp")}" style="width:182px;margin-left:-8px;display:block">
 <div style="margin-top:36px;font-size:17px;font-weight:500;color:var(--muted)">Since</div><div style="font-size:72px;font-weight:600;letter-spacing:-.06em;line-height:1;color:#0878d4">2020</div>
 <div style="margin-top:36px;font-size:21px;font-weight:600;line-height:1.3">Jaipur, India</div><div style="font-size:16px;color:var(--muted)">Head office</div></div>"""


def email_marketing():
    def node(i, c, t, s):
        return f'<div class="r" style="padding:14px 16px;border:1px solid var(--line);border-radius:14px;background:#fff">{ico(i, c)}<div style="font-weight:600;font-size:15.5px">{t}<div class="label" style="font-size:13px">{s}</div></div></div>'
    link = '<div style="width:2px;height:22px;background:#a9c8ea;margin-left:34px"></div>'
    return f"""
<div class="card main" style="left:60px;top:44px;width:520px;height:548px">{bar("Diwali offer")}
 <div style="padding:26px;background:#f4f8fd;height:100%"><div style="border-radius:18px;overflow:hidden;background:#fff;box-shadow:0 6px 22px rgba(16,32,61,.08)">
 <div style="height:230px;padding:36px;color:#fff;background:radial-gradient(circle at 85% 20%,#ffcf5c 0 34px,transparent 35px),radial-gradient(circle at 72% 62%,#ff9d4d 0 20px,transparent 21px),radial-gradient(circle at 92% 70%,#ffe29b 0 12px,transparent 13px),linear-gradient(120deg,#5a2bb0,#8b50d7)"><div style="font-size:36px;font-weight:700;letter-spacing:-.03em;line-height:1.12">Happy<br>Diwali, Asha</div><div style="margin-top:12px;font-size:16px;opacity:.92">A little something from us.</div></div>
 <div style="padding:26px 30px"><div class="ln"></div><div class="ln" style="width:88%;margin-top:11px"></div><div class="ln" style="width:56%;margin-top:11px"></div><span class="pillbig" style="background:#7c4dcc;margin-top:22px">Claim your offer</span></div></div></div></div>
<div class="card abs" style="left:540px;top:90px;width:400px;padding:24px;background:#fbfdff;z-index:3"><h4 style="margin-bottom:16px">Automation</h4>{node("fa-user-plus", "", "New subscriber", "Joins your list")}{link}{node("fa-envelope", "purple", "Welcome email", "Sent straight away")}{link}{node("fa-clock", "orange", "Wait 2 days", "Then check if opened")}{link}{node("fa-brands fa-whatsapp", "green", "WhatsApp reminder", "Only if not opened")}</div>
<div class="bubble" style="left:620px;top:560px;font-size:16px;padding:16px 20px;z-index:5;background:#dcf8e6">{ico("fa-brands fa-whatsapp", "green")} Your offer ends tonight, Asha!</div>
{chip("fa-chart-simple", "See who engages", "Opens, clicks, replies", "", "right:30px;top:644px")}
{chip("fa-users", "Your audience", "People who opted in", "teal", "left:0;top:548px")}"""


def data_center():
    stat = "".join(f'<div class="line" style="font-size:16px">{ico(i, c)}<div class="grow">{t}</div><span class="pill">Normal</span></div>' for i, c, t in (("fa-bolt", "orange", "Power"), ("fa-temperature-low", "", "Cooling"), ("fa-network-wired", "teal", "Network"), ("fa-video", "purple", "Security")))
    a = [(1, "server"), (1, "server"), (2, "server"), (1, "blank"), (1, "server"), (2, "server"), (1, "server"), (1, "blank"), (2, "server"), (1, "server"), (1, "server")]
    b = a[4:] + a[:4]
    floor = '<div class="abs" style="left:10px;top:612px;width:900px;height:110px;border-radius:50%;background:radial-gradient(closest-side,rgba(12,44,96,.32),transparent)"></div>'
    return f"""{floor}{rack(20, 96, 250, a)}{rack(236, 56, 270, a[2:] + a[:2], 2)}{rack(474, 96, 250, b)}
<div class="card abs" style="left:560px;top:200px;width:400px;padding:26px 28px;z-index:5"><div class="head">{ico("fa-building-shield", "solid")}<div><h4>Facility status</h4><div class="label" style="font-size:14px">Monitored in real time</div></div></div>{stat}</div>
{chip("fa-fire-extinguisher", "Smoke detection", "Caught early", "orange", "right:20px;top:60px")}
{chip("fa-user-gear", "Staff on site", "Skilled personnel", "green", "right:60px;top:580px")}
{chip("fa-car-battery", "Standby power", "Takes over by itself", "", "left:0;top:630px")}"""


def _chart(series, w, h, ticks, gid):
    """series: list of (points, colour, stroke width, filled). An SVG with grid lines, then the x-axis labels."""
    grid = "".join(f'<path d="M0 {y}H{w}" stroke="#e8ecf2"/>' for y in (1, round(h / 3), round(2 * h / 3), h - 1))
    under, lines, fill = "", "", "#2f6fed"
    for pts, color, width, filled in series:
        d = "M" + " L".join(f"{x} {y}" for x, y in pts)
        if filled:
            under += f'<path d="{d} V{h} H0Z" fill="url(#{gid})"/>'
            fill = color
        lines = f'<path d="{d}" fill="none" stroke="{color}" stroke-width="{width}" stroke-linejoin="round"/>' + lines
    axis = "".join(f"<span>{t}</span>" for t in ticks)
    return (f'<svg viewBox="0 0 {w} {h}" width="100%" style="display:block;overflow:visible"><defs><linearGradient id="{gid}" x1="0" y1="0" x2="0" y2="1">'
            f'<stop stop-color="{fill}" stop-opacity=".2"/><stop offset="1" stop-color="{fill}" stop-opacity="0"/></linearGradient></defs>{grid}{under}{lines}</svg>'
            f'<div class="r" style="justify-content:space-between;margin-top:9px;font-size:11px;color:#60708a">{axis}</div>')


def _series(rnd, n, w, h, base, swing, noise, trend=0.0, period=None):
    import math
    pts = []
    for i in range(n):
        t = i / (n - 1)
        wave = math.sin(i / period * 2 * math.pi) * swing if period else 0
        v = base + trend * t + wave + rnd.uniform(-noise, noise)
        pts.append((round(i * w / (n - 1), 1), round(h - max(.04, min(.96, v)) * h, 1)))
    return pts


def _app(title, search, right, nav, body):
    """An app window like the SEO image: white top bar, side navigation, light grey workspace."""
    items = "".join(f'<div class="r" style="gap:13px;padding:10px 18px;border-radius:0 22px 22px 0;font-size:13.5px;font-weight:{600 if on else 500};{"background:#dfeafd;color:#1554c0" if on else "color:#4a5a73"}"><i class="fa-solid {i}" style="width:17px;text-align:center"></i>{n}</div>' for i, n, on in nav)
    return f"""
<div class="abs" style="left:6px;top:12px;width:978px;height:668px;overflow:hidden;border-radius:16px;border:1px solid #d9e1ec;background:#f6f8fc;box-shadow:0 18px 34px -16px rgba(16,32,61,.38)">
 <div class="r" style="height:58px;padding:0 22px;background:#fff;border-bottom:1px solid #e3e8ef"><b style="font-size:18px;font-weight:600;white-space:nowrap">{title}</b>
  <span class="r" style="gap:10px;width:340px;margin-left:16px;padding:8px 16px;border-radius:9px;background:#eff3f9;color:#60708a;font-size:13px;white-space:nowrap"><i class="fa-solid fa-magnifying-glass"></i> {search}</span><span class="r" style="margin-left:auto;gap:14px;white-space:nowrap">{right}</span></div>
 <div class="abs" style="left:0;top:76px;width:190px;display:grid;gap:3px">{items}</div>
 <div class="abs" style="left:208px;top:76px;right:20px">{body}</div></div>"""


def _tiles(tiles):
    cells = ""
    for i, (n, v, sub, bg) in enumerate(tiles):
        on = bg is not None
        edge = "" if on or i == len(tiles) - 1 else "border-right:1px solid #e3e8ef"
        cells += (f'<div style="padding:14px 18px 12px;background:{bg or "#fff"};color:{"#fff" if on else "#42526b"};{edge}">'
                  f'<div class="r" style="gap:8px;font-size:13px;font-weight:500"><i class="{"fa-solid fa-square-check" if on else "fa-regular fa-square"}"></i>{n}</div>'
                  f'<div style="margin-top:2px;font-size:29px;font-weight:600;letter-spacing:-.03em;line-height:1.2">{v}</div>'
                  f'<div style="font-size:11.5px;opacity:.85">{sub}</div></div>')
    return f'<div style="display:grid;grid-template-columns:repeat({len(tiles)},1fr);border-bottom:1px solid #e3e8ef">{cells}</div>'


def _filters(items):
    out = "".join(f'<span style="padding:6px 14px;border-radius:20px;{"background:#dfeafd;color:#1554c0" if on else "border:1px solid #cfd8e5;color:#4a5a73"}">{label}</span>' for label, on in items)
    return f'<div class="r" style="gap:9px;margin-bottom:13px;font-size:12.5px;font-weight:500">{out}</div>'


def _status(text, color="#079e48", soft="#ddf6e8"):
    return f'<span class="r" style="display:inline-flex;gap:6px;padding:3px 10px;border-radius:20px;background:{soft};color:{color};font-size:12px;font-weight:600"><i style="width:7px;height:7px;border-radius:50%;background:currentColor"></i>{text}</span>'


def _legend(items):
    out = "".join(f'<span class="r" style="gap:7px"><i style="width:14px;height:3px;border-radius:2px;background:{c}"></i>{n}</span>' for n, c in items)
    return f'<div class="r" style="gap:18px;margin-bottom:10px;font-size:11.5px;font-weight:500;color:#4a5a73">{out}</div>'


def colocation():
    # A colocation customer portal: bandwidth and power for the customer's space, their devices, and the
    # rack with their server highlighted (where the SEO image has its phone). Figures are made up (Sample data).
    rnd = random.Random(11)
    w, h, n = 660, 165, 60
    traffic = _series(rnd, n, w, h, .45, .12, .05, .2, period=n / 4.3)
    power = _series(rnd, n, w, h, .26, .025, .015, .05)
    chart = _chart([(traffic, "#2f6fed", 3, True), (power, "#f08c00", 2.4, False)], w, h, ("1 Nov", "8 Nov", "15 Nov", "22 Nov", "30 Nov"), "cg")
    tiles = _tiles([("Bandwidth", "18.6 TB", "of 30 TB this month", "#2f6fed"), ("Power draw", "1.42 kW", "C13 @ 220V, metered", "#e07b00"),
                    ("Port", "1 Gbps", "Fiber uplink", None), ("Inlet temp", "22.4°C", "Within range", None)])
    rows = "".join(f'<tr><td><i class="fa-solid fa-server" style="color:#2f6fed;margin-right:9px"></i>{d}</td><td>{u}</td><td style="font-family:Consolas,monospace;font-size:13.5px">{ip}</td><td>{_status("Online")}</td></tr>'
                   for d, u, ip in (("web-01", "2U · U18", "203.0.113.24"), ("db-01", "1U · U16", "203.0.113.25"), ("backup-01", "1U · U12", "203.0.113.26")))
    right = '<span class="r" style="gap:8px;padding:6px 12px;border-radius:9px;border:1px solid #cfd8e5;font-size:12.5px;font-weight:500;color:#344967"><i class="fa-solid fa-location-dot" style="color:#0878d4"></i>Noida · Rack B-14</span><span style="font-size:12.5px;color:#60708a">Sample data</span>'
    body = f"""{_filters((("Overview", 1), ("Last 30 days", 1), ("Rack B-14", 0)))}
  <div style="overflow:hidden;border:1px solid #e3e8ef;border-radius:13px;background:#fff">{tiles}
   <div style="padding:14px 32px 10px">{_legend((("Traffic", "#2f6fed"), ("Power", "#f08c00")))}{chart}</div></div>
  <div style="margin-top:12px;padding:8px 20px 4px;border:1px solid #e3e8ef;border-radius:13px;background:#fff"><table style="width:520px"><tr><th>Your devices</th><th>Space</th><th>IPv4</th><th>Status</th></tr>{rows}</table></div>"""
    page = _app("Colocation", "Search devices, IPs and tickets", right, (
        ("fa-house", "Overview", 1), ("fa-server", "Rack view", 0), ("fa-plug", "Power", 0), ("fa-right-left", "Bandwidth", 0),
        ("fa-network-wired", "IP addresses", 0), ("fa-hand", "Remote hands", 0), ("fa-id-card", "Site access", 0)), body)
    units = [("srv", 1), ("blank", 1), ("srv", 2), ("blank", 1), ("you", 2), ("srv", 1), ("blank", 1), ("srv", 1), ("blank", 1), ("srv", 2)]
    slots = ""
    for kind, u in units:
        hh = u * 15 + (u - 1) * 3
        if kind == "you":
            slots += f'<div class="r" style="height:{hh}px;gap:7px;padding:0 9px;border-radius:4px;background:linear-gradient(90deg,#0878d4,#2ba4f8);color:#fff;font-size:11px;font-weight:700;box-shadow:0 0 0 2px #a9d8ff,0 6px 18px rgba(21,153,237,.7)"><i class="fa-solid fa-server" style="font-size:10px"></i>Your server<span class="led" style="margin-left:auto;width:6px;height:6px"></span></div>'
        elif kind == "blank":
            slots += f'<div style="height:{hh}px;border-radius:3px;background:repeating-linear-gradient(90deg,#16294b 0 5px,#122342 5px 10px)"></div>'
        else:
            slots += f'<div class="r" style="height:{hh}px;gap:5px;padding:0 8px;border-radius:3px;background:linear-gradient(#2c4470,#223659)"><span class="led" style="width:5px;height:5px"></span><span class="led" style="width:5px;height:5px;background:#3aa8ff;box-shadow:0 0 6px #3aa8ff"></span><span style="flex:1;height:5px;border-radius:2px;background:repeating-linear-gradient(90deg,#405b88 0 3px,#2b4268 3px 6px)"></span></div>'
    rack = f"""
<div class="abs card" style="right:8px;top:322px;width:214px;padding:14px 14px 12px;border-radius:20px;z-index:3">
 <div class="r" style="justify-content:space-between;margin-bottom:10px"><div><div style="font-size:13.5px;font-weight:600">Rack B-14</div><div style="font-size:11px;color:#60708a">42U · Noida</div></div>{_status("Live")}</div>
 <div style="display:grid;gap:3px;padding:9px 8px;border-radius:10px;background:#0c1a33;border:5px solid #1b2f55">{slots}</div>
 <div class="r" style="justify-content:space-between;margin-top:10px;font-size:11px;color:#60708a"><span><i class="fa-solid fa-temperature-half" style="color:#0e8f87"></i> 22.4°C</span><span><i class="fa-solid fa-bolt" style="color:#f08c00"></i> 1.42 kW</span><span><i class="fa-solid fa-lock" style="color:#079e48"></i> Locked</span></div>
</div>"""
    return page + rack


def cloud_servers():
    # A cloud control panel for one CS-3 instance, plus an SSH session in the corner. Figures are made up (Sample data).
    rnd = random.Random(5)
    w, h, n = 660, 165, 72
    cpu = _series(rnd, n, w, h, .3, .12, .05, .04, period=n / 3)
    net = _series(rnd, n, w, h, .45, .17, .05, .08, period=n / 3)
    chart = _chart([(net, "#2f6fed", 3, True), (cpu, "#7c4dcc", 2.4, False)], w, h, ("00:00", "06:00", "12:00", "18:00", "Now"), "sg")
    tiles = _tiles([("Network", "412 Mbps", "of 1 Gbps port", "#2f6fed"), ("CPU", "31%", "4 vCore @ 2.4 GHz", "#5b35b1"),
                    ("Memory", "4.6 GB", "of 8 GB DDR4", None), ("NVMe disk", "38 GB", "of 160 GB", None)])
    rows = "".join(f'<tr><td><i class="fa-solid fa-cloud" style="color:#2f6fed;margin-right:9px"></i>{d}</td><td>{p}</td><td style="font-family:Consolas,monospace;font-size:13.5px">{ip}</td><td>{st}</td></tr>'
                   for d, p, ip, st in (("cs3-01", "CS-3 · 8 GB", "203.0.113.24", _status("Running")), ("cs2-web", "CS-2 · 4 GB", "203.0.113.31", _status("Running")),
                                        ("cs1-staging", "CS-1 · 2 GB", "203.0.113.40", _status("Stopped", "#60738c", "#eef2f7"))))
    right = '<span class="r" style="gap:8px;padding:7px 14px;border-radius:9px;background:#0878d4;color:#fff;font-size:12.5px;font-weight:600"><i class="fa-solid fa-plus"></i>Deploy server</span><span style="font-size:12.5px;color:#60708a">Sample data</span>'
    body = f"""{_filters((("cs3-01", 1), ("Last 24 hours", 1), ("Snapshots", 0), ("Firewall", 0)))}
  <div style="overflow:hidden;border:1px solid #e3e8ef;border-radius:13px;background:#fff">{tiles}
   <div style="padding:14px 32px 10px">{_legend((("Network", "#2f6fed"), ("CPU", "#7c4dcc")))}{chart}</div></div>
  <div style="margin-top:12px;padding:8px 20px 4px;border:1px solid #e3e8ef;border-radius:13px;background:#fff"><table style="width:470px"><tr><th>Servers</th><th>Plan</th><th>IPv4</th><th>Status</th></tr>{rows}</table></div>"""
    page = _app("Cloud Servers", "Search servers, IPs and snapshots", right, (
        ("fa-server", "Servers", 1), ("fa-chart-line", "Graphs", 0), ("fa-camera", "Snapshots", 0), ("fa-fire-flame-simple", "Firewall", 0),
        ("fa-network-wired", "Networking", 0), ("fa-shield-halved", "DDoS protection", 0), ("fa-terminal", "Console", 0)), body)
    p, c, m = '<span style="color:#34c77b">root@cs3-01:~#</span>', "color:#7fb8f0", "color:#8aa0bf"
    term = f"""
<div class="abs" style="right:8px;top:392px;width:312px;overflow:hidden;border-radius:14px;background:#0f1f3d;border:1px solid #1d3157;box-shadow:0 18px 34px -12px rgba(10,28,66,.6);z-index:3">
 <div class="r" style="gap:7px;padding:11px 14px;border-bottom:1px solid #1d3157"><i style="width:9px;height:9px;border-radius:50%;background:#ff6159"></i><i style="width:9px;height:9px;border-radius:50%;background:#ffbd2e"></i><i style="width:9px;height:9px;border-radius:50%;background:#28c941"></i><span style="margin-left:6px;font-size:11.5px;font-weight:600;color:#9db4d6">ssh root@cs3-01</span></div>
 <div style="padding:12px 15px 14px;font:11.5px/1.9 Consolas,monospace;color:#cfe0f7;white-space:pre">{p} <span style="{c}">uptime</span>
<span style="{m}"> up 214 days, load 0.42 0.38</span>
{p} <span style="{c}">df -h /</span>
<span style="{m}">/dev/vda1  160G  38G  122G  24%</span>
{p} <span style="{c}">systemctl is-active nginx</span>
<span style="color:#5fd39a">active</span>
{p} <span style="display:inline-block;width:7px;height:13px;vertical-align:-2px;background:#cfe0f7"></span></div>
</div>"""
    return page + term



def console(title, lines, side):
    return f"""<div class="card main dark" style="left:40px;top:50px;width:640px;height:480px">{bar(title, True)}<div class="code" style="font-size:17px;line-height:2">{lines}</div></div>{side}"""


def vps_india():
    stats = "".join(f'<div class="metric" style="margin-bottom:20px"><div class="row" style="font-size:15px">{t}<span>{v}</span></div><div class="bar {c}" style="height:10px"><span style="width:{p}%"></span></div></div>' for t, v, c, p in (("vCPU", "4 cores", "", 38), ("Memory", "8 GB DDR4", "purple", 55), ("SSD", "80 GB", "green", 42)))
    return console("root@gpc-small", '<i class="c"># Your own server, in India</i>\n<i class="s">root@gpc-small:~$</i> lscpu | grep MHz\nCPU MHz:  <i class="t">3000</i>\n<i class="s">root@gpc-small:~$</i> systemctl status nginx\n<i class="s">●</i> nginx.service\n  Active: <i class="s">active (running)</i>\n<i class="s">root@gpc-small:~$</i> ping mumbai\n<i class="k">reply received</i>\n<i class="s">root@gpc-small:~$</i> █', f"""
<div class="card abs" style="left:560px;top:180px;width:400px;padding:28px;z-index:3"><div class="head">{ico("fa-server", "solid")}<div class="grow"><h4>gpc.small</h4><div class="label" style="font-size:14px">General purpose</div></div><span class="pill">Running</span></div>{stats}<div class="kv"><div><span class="label">Uplink</span><b>250 Mbps</b></div><div><span class="label">Traffic</span><b>5 TB</b></div></div></div>
{chip("fa-location-dot", "Hosted in India", "Bharat Datacenter", "solid", "right:10px;top:74px")}
{chip("fa-terminal", "Full root access", "Your server, your rules", "green", "left:0;top:492px")}
{chip("fa-globe", "Free IPv6", "Address and subnet", "purple", "left:390px;top:580px")}""")


def vps_uk():
    def loc(t, s, on):
        edge = "border:2px solid #0878d4;background:#f1f8ff" if on else "border:2px solid #dce6f2"
        dot = '<i class="fa-solid fa-circle-check" style="color:#0878d4;font-size:24px"></i>' if on else '<span style="width:24px;height:24px;border:2px solid #c3d3e6;border-radius:50%"></span>'
        return f'<div class="r" style="padding:18px;border-radius:15px;{edge};margin-top:13px">{ico("fa-location-dot", "" if on else "teal")}<div class="grow" style="font-weight:600;font-size:18px">{t}<div class="label" style="font-size:14px">{s}</div></div>{dot}</div>'
    return console("deploy", '<i class="c"># New server</i>\nplan      <i class="t">RG-VPS4</i>\nlocation  <i class="t">Derby, UK</i>\nsystem    <i class="t">AlmaLinux 9</i>\n\n<i class="s">✓</i> 2 vCore @ 3.0 GHz\n<i class="s">✓</i> 4 GB DDR4\n<i class="s">✓</i> 40 GB SSD\n<i class="s">✓</i> IPv4 + IPv6 ready', f"""
<div class="card abs" style="left:490px;top:160px;width:465px;padding:28px;z-index:3"><h3>Choose a location</h3><div class="label" style="font-size:15px;margin-top:4px">Pick the one closest to your visitors</div>{loc("Derby", "United Kingdom", True)}{loc("Gravelines", "France", False)}<span class="pillbig" style="margin-top:20px;width:100%;justify-content:center;padding:15px">Continue</span></div>
{chip("fa-hard-drive", "SSD storage", "10 GB to 640 GB", "green", "right:10px;top:60px")}
{chip("fa-terminal", "Root access", "Full control", "purple", "left:0;top:492px")}""")


def windows_hosting():
    rows = "".join(f'<tr><td><i class="fa-solid fa-globe" style="color:var(--blue);margin-right:9px"></i>{d}</td><td>{t}</td><td><span class="pill">Secured</span></td></tr>' for d, t in (("yourbusiness.in", "ASP.NET"), ("shop.yourbusiness.in", "ASP.NET"), ("blog.yourbusiness.in", "PHP 8.1")))
    def db(n, c, k):
        return f'<div class="line" style="font-size:16px">{ico("fa-database", c)}<div class="grow">{n}<small style="font-size:13px">{k}</small></div><i class="fa-solid fa-circle-check ok"></i></div>'
    return f"""
<div class="card main" style="left:40px;top:50px;width:760px;height:520px">{bar("Websites & Domains")}
 <div style="display:grid;grid-template-columns:190px 1fr;height:100%"><div style="background:#f4f8fd;border-right:1px solid var(--line);padding:22px 16px">{"".join(f'<div class="r" style="padding:12px;border-radius:11px;font-size:15px;font-weight:{600 if n == 0 else 500};color:{"var(--blue)" if n == 0 else "var(--ink-2)"};background:{"#fff" if n == 0 else "none"}"><i class="fa-solid {i}" style="width:20px"></i>{t}</div>' for n, (i, t) in enumerate((("fa-globe", "Websites"), ("fa-envelope", "Mail"), ("fa-database", "Databases"), ("fa-folder", "Files"), ("fa-lock", "SSL"), ("fa-calendar-check", "Backups"))))}</div>
 <div style="padding:26px 28px"><div class="r" style="justify-content:space-between;margin-bottom:16px"><h3>Websites</h3><span class="pillbig"><i class="fa-solid fa-plus"></i> Add domain</span></div><table><tr><th>Domain</th><th>Runs on</th><th>SSL</th></tr>{rows}</table>
 <div class="r" style="margin-top:22px;padding:18px;border-radius:14px;background:var(--blue-soft)">{ico("fa-brands fa-windows", "solid")}<div style="font-weight:600;font-size:16px">Windows hosting<div class="label" style="font-size:13.5px">Managed in your browser</div></div></div></div></div></div>
<div class="card abs" style="left:585px;top:400px;width:370px;padding:22px 26px;z-index:3"><h4 style="margin-bottom:8px">Databases</h4>{db("orders", "", "MS SQL")}{db("customers", "", "MS SQL")}{db("blog", "orange", "MySQL")}</div>
{chip("fa-brands fa-microsoft", "ASP.NET ready", "With MS SQL", "solid", "right:10px;top:26px")}
{chip("fa-lock", "Free SSL", "By Let's Encrypt", "green", "left:0;top:606px")}"""


def city_hosting():
    tiles = "".join(f'<div class="tile">{ico(i, c, "width:50px;height:50px;font-size:21px")}{t}</div>' for i, c, t in (("fa-folder-open", "orange", "Files"), ("fa-envelope", "", "Email"), ("fa-database", "teal", "Databases"), ("fa-globe", "purple", "Domains"), ("fa-lock", "green", "SSL"), ("fa-brands fa-wordpress", "", "WordPress"), ("fa-wand-magic-sparkles", "purple", "Builder"), ("fa-calendar-check", "green", "Backups")))
    return f"""
<div class="card main" style="left:40px;top:50px;width:620px;height:540px">{bar("cPanel")}<div style="padding:26px 30px"><div class="r" style="justify-content:space-between;margin-bottom:20px"><h3>yourbusiness.in</h3><span class="pill">Online</span></div><div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px">{tiles}</div>
 <div style="margin-top:24px" class="metric"><div class="row" style="font-size:15px">Storage<span>SSD</span></div><div class="bar" style="height:10px"><span style="width:36%"></span></div></div><div class="metric"><div class="row" style="font-size:15px">Mailboxes<span>On your domain</span></div><div class="bar green" style="height:10px"><span style="width:52%"></span></div></div></div></div>
<div class="card main" style="left:520px;top:250px;width:440px;height:390px;z-index:3">{bar()}<div style="padding:18px 22px"><div class="url" style="font-size:16px"><i class="fa-solid fa-lock lock"></i><span><b>https://</b>yourbusiness.in</span></div><div style="height:150px;margin-top:16px;border-radius:15px;padding:26px;color:#fff;background:linear-gradient(120deg,#0a4fa0,#0878d4 55%,#3aaef8)"><div style="font-size:26px;font-weight:700;line-height:1.15;letter-spacing:-.02em">Open for<br>business</div></div><div class="ln" style="width:85%;margin-top:18px"></div><div class="ln" style="width:55%;margin-top:10px"></div></div></div>
{chip("fa-bolt", "LiteSpeed", "With LSCache", "orange", "right:20px;top:110px")}
{chip("fa-truck-fast", "Free migration", "From your current host", "green", "left:0;top:612px")}"""


def investor():
    # A printed company profile: cover over an inside page. Only facts published on the site, no financial figures.
    def img(n):
        return (PUBLIC / n).as_uri()
    lines = "".join(f'<div style="display:grid;grid-template-columns:130px 1fr;padding:13px 0;border-top:1px solid #d8e0ea;font-size:15px"><span style="color:var(--muted)">{k}</span><b style="font-weight:600">{v}</b></div>' for k, v in (
        ("Part of", "LHY Technologies"), ("Serving since", "2020"), ("Head office", "Jaipur, India"), ("Locations", "Noida, Mumbai,<br>Derby, Gravelines"), ("Enquiries", "ir@cloudmate.in")))
    biz = "".join(f'<div style="display:grid;gap:7px;align-content:start;padding:14px 12px;border-radius:9px;background:{bg};color:{ink};font-size:13px;line-height:1.25;font-weight:600"><i class="fa-solid {i}" style="font-size:20px"></i>{n}</div>' for i, n, bg, ink in (
        ("fa-globe", "Web hosting", "#0878d4", "#fff"), ("fa-server", "Servers", "#10203d", "#fff"), ("fa-cloud", "Cloud", "#d9ecfc", "#0a4f93"), ("fa-lock", "Domains and SSL", "#e6eaf0", "#10203d")))
    return f"""
<div class="abs" style="left:424px;top:56px;width:534px;height:610px;transform:rotate(3.2deg);border-radius:4px 12px 12px 4px;background:#fff;box-shadow:0 18px 28px -14px rgba(16,32,61,.42);overflow:hidden">
 <div class="abs" style="inset:0;background:linear-gradient(90deg,#b9c5d4,#eef2f7 20%,transparent 32%)"></div>
 <div style="position:relative;padding:44px 36px 0 112px"><div style="font-size:36px;font-weight:600;letter-spacing:-.04em;line-height:1.08">The company<br>at a glance</div><div style="margin:22px 0 18px">{lines}</div>
 <div style="font-size:17px;font-weight:600;margin-bottom:11px">What we run</div><div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px">{biz}</div></div></div>
<div class="abs" style="left:40px;top:30px;width:462px;height:656px;transform:rotate(-3deg);border-radius:5px 13px 13px 5px;overflow:hidden;background:linear-gradient(165deg,#0f2b5c,#081733 70%);color:#fff;box-shadow:0 18px 28px -12px rgba(8,20,48,.6)">
 <div class="abs" style="left:-90px;top:300px;width:640px;height:420px;border-radius:50%;background:radial-gradient(closest-side,rgba(58,160,245,.8),transparent)"></div>
 <img src="{img("cloudmate-server.webp")}" class="abs" style="left:-20px;top:296px;width:510px;filter:brightness(1.28) contrast(1.06)">
 <div class="abs" style="left:0;right:0;bottom:0;height:170px;background:linear-gradient(transparent,#071428 72%)"></div>
 <div class="abs" style="left:0;top:0;bottom:0;width:26px;background:linear-gradient(90deg,rgba(255,255,255,.16),rgba(0,0,0,.28) 60%,transparent)"></div>
 <div class="abs" style="left:54px;top:48px;right:30px"><img src="{img("cloudmate-logo-dark.webp")}" style="width:190px;margin-left:-8px;filter:brightness(0) invert(1)"><div style="margin-top:38px;font-size:62px;line-height:.99;font-weight:600;letter-spacing:-.05em">Company<br>profile</div><div style="margin-top:18px;font-size:20px;color:#b9d8f7">Investor relations</div></div>
 <div class="abs" style="left:54px;bottom:28px;font-size:16px;color:#cfe3f8">An LHY Technologies company</div></div>"""


def abuse():
    def step(i, c, t, s, last=False):
        line = "" if last else '<div style="width:3px;height:30px;border-radius:3px;background:#cfe3f7;margin:5px 0 5px 25px"></div>'
        return f'<div class="r">{ico(i, c, "width:54px;height:54px;font-size:22px")}<div style="font-weight:600;font-size:19px">{t}<div class="label" style="font-size:14.5px">{s}</div></div></div>{line}'
    shield = '<svg class="abs" viewBox="0 0 300 350" style="left:560px;top:120px;width:380px;filter:drop-shadow(0 30px 32px rgba(8,60,130,.4))"><defs><linearGradient id="a" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#4db4fb"/><stop offset="1" stop-color="#0878d4"/></linearGradient><linearGradient id="b" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#0c83de"/><stop offset="1" stop-color="#084f94"/></linearGradient></defs><path d="M150 8 284 56V164C284 248 228 312 150 342 72 312 16 248 16 164V56Z" fill="#e9f4ff" stroke="#e9f4ff" stroke-width="14" stroke-linejoin="round"/><path d="M150 26 38 68V164C38 234 84 290 150 320Z" fill="url(#a)"/><path d="M150 26 262 68V164C262 234 216 290 150 320Z" fill="url(#b)"/><path d="M112 102V244M112 106C138 92 160 124 198 106V178C160 196 138 164 112 178Z" fill="#fff" stroke="#fff" stroke-width="13" stroke-linejoin="round" stroke-linecap="round"/></svg>'
    return f"""{shield}
<div class="card main" style="left:40px;top:80px;width:540px;padding:34px 38px;z-index:2"><div class="head" style="margin-bottom:26px">{ico("fa-flag", "solid")}<div class="grow"><h3>Abuse report</h3><div class="label" style="font-size:14.5px">What happens next</div></div><span class="pill blue">Received</span></div>
{step("fa-paper-plane", "", "You send a report", "With the evidence you have")}{step("fa-magnifying-glass", "purple", "We investigate", "Our team checks the details")}{step("fa-comments", "orange", "We ask if we need more", "By email, to you")}{step("fa-circle-check", "green", "We act on it", "On the service involved", True)}</div>
{chip("fa-fish", "Phishing", "Fake pages and messages", "orange", "right:0;top:60px")}
{chip("fa-envelope-circle-check", "Spam", "Unwanted bulk email", "purple", "right:20px;top:560px")}
{chip("fa-copyright", "Copyright", "DMCA takedown", "green", "left:20px;top:622px")}"""


PAGES = {"web-development": web_development, "seo": seo, "email-marketing": email_marketing, "data-center": data_center,
         "colocation": colocation, "cloud-servers": cloud_servers, "vps-india": vps_india, "vps-uk": vps_uk, "windows-hosting": windows_hosting,
         "city-hosting": city_hosting, "investor": investor, "abuse": abuse, "about": about}
FILES = {"about": "about-hero", "cloud-servers": "cs-hero"}  # pages whose file is not hero-<name>

OUT.mkdir(exist_ok=True)
for name in sys.argv[1:] or PAGES:
    file = FILES.get(name, f"hero-{name}")
    page = HERE / f"{file}.html"
    page.write_text(f'<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="base.css"><link rel="stylesheet" href="pages.css"><style>{CSS}</style></head><body><div class="stage"><div class="glow"></div>{PAGES[name]()}</div></body></html>', encoding="utf8")
    png = OUT / f"{file}.png"
    subprocess.run([CHROME, "--headless=new", "--disable-gpu", "--hide-scrollbars", f"--window-size={W},{H}", "--force-device-scale-factor=2",
                    "--default-background-color=00000000", "--virtual-time-budget=8000", f"--screenshot={png}", page.as_uri()], check=True, capture_output=True)
    webp = PUBLIC / f"{file}.webp"
    subprocess.run(["ffmpeg", "-v", "error", "-y", "-i", str(png), "-vf", "scale=1400:-2:flags=lanczos", "-c:v", "libwebp",
                    "-pix_fmt", "yuva420p", "-quality", "86", "-compression_level", "6", str(webp)], check=True)
    print(name, webp.stat().st_size // 1024, "KB")
