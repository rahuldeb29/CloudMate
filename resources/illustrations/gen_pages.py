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


def colocation():
    rows = [(1, "server"), (1, "blank"), (2, "server"), (1, "blank"), (2, "you"), (1, "blank"), (1, "server"), (1, "server"), (1, "blank"), (2, "server"), (1, "blank")]
    def tag(y, i, c, t, s):
        return f'<div class="abs" style="left:452px;top:{y + 33}px;width:60px;height:2px;background:#9cc3ea"></div><div class="card abs r" style="left:512px;top:{y}px;width:400px;padding:15px 20px">{ico(i, c)}<div style="font-weight:600;font-size:18px">{t}<div class="label" style="font-size:14px">{s}</div></div></div>'
    return f"""{rack(60, 40, 400, rows)}
{tag(70, "fa-network-wired", "teal", "1 Gbps port", "Copper or fiber")}
{tag(190, "fa-layer-group", "", "1U to 5U, or a rack", "Space that fits your hardware")}
{tag(310, "fa-plug", "orange", "C13 power @ 220V", "Pay for what you use")}
{tag(430, "fa-right-left", "green", "30 TB traffic", "Every month")}
{tag(550, "fa-globe", "purple", "IPv4 and IPv6", "Or bring your own")}
{chip("fa-location-dot", "Noida or Mumbai", "India", "solid", "left:10px;top:646px")}"""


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
         "colocation": colocation, "vps-india": vps_india, "vps-uk": vps_uk, "windows-hosting": windows_hosting,
         "city-hosting": city_hosting, "investor": investor, "abuse": abuse, "about": about}
FILES = {"about": "about-hero"}  # pages whose file is not hero-<name>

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
