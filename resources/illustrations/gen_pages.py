"""Hero illustrations for the service and product pages (hero-*.webp).

Each is an HTML page styled by base.css + pages.css, drawn with headless Chrome and saved as a
transparent WebP straight into public/assets/images/. Needs Chrome and ffmpeg (no Pillow).

usage: python -X utf8 gen_pages.py [name ...]      (no names = all)
"""
import subprocess
import sys
from pathlib import Path

HERE = Path(__file__).parent
OUT = HERE / "out"
PUBLIC = HERE.parent.parent / "public" / "assets" / "images"
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
W, H = 1000, 740

CSS = """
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
    tags = "".join(f'<div style="padding:14px;border-radius:12px;background:#f4f8fd"><div style="height:74px;border-radius:9px;background:{c};margin-bottom:11px"></div><div class="ln" style="width:80%"></div></div>' for c in ("#cfe6fb", "#d3f2e2", "#e6dbfa"))
    return f"""
<div class="card main dark" style="left:20px;top:40px;width:560px;height:520px">{bar("home.blade.php", True)}
<div class="code"><i class="c">&lt;!-- Your new website --&gt;</i>
&lt;<i class="k">header</i> <i class="t">class</i>=<i class="s">"hero"</i>&gt;
  &lt;<i class="k">h1</i>&gt;Handmade in Jaipur&lt;/<i class="k">h1</i>&gt;
  &lt;<i class="k">a</i> <i class="t">href</i>=<i class="s">"/shop"</i>&gt;
    Shop the collection
  &lt;/<i class="k">a</i>&gt;
&lt;/<i class="k">header</i>&gt;

<i class="k">@foreach</i> (<i class="t">$products</i> as <i class="t">$item</i>)
  &lt;<i class="k">x-card</i> :item=<i class="s">"$item"</i> /&gt;
<i class="k">@endforeach</i></div></div>
<div class="card main" style="left:330px;top:150px;width:630px;height:500px">{bar()}
 <div style="padding:20px 26px"><div class="r" style="justify-content:space-between;margin-bottom:18px"><b style="font-size:18px">Your Business</b><span class="r" style="gap:20px;font-size:14px;font-weight:500;color:var(--muted)"><span>Shop</span><span>Story</span><span>Contact</span><i class="fa-solid fa-bag-shopping" style="color:var(--blue)"></i></span></div>
 <div style="height:204px;border-radius:16px;padding:34px;color:#fff;background:linear-gradient(120deg,#0a4fa0,#0878d4 55%,#3aaef8)"><div style="font-size:33px;font-weight:700;letter-spacing:-.03em;line-height:1.15">Handmade<br>in Jaipur</div><span class="pillbig" style="background:#fff;color:var(--blue);margin-top:18px">Shop the collection</span></div>
 <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:18px">{tags}</div></div></div>
<div class="card abs" style="left:170px;top:440px;width:176px;height:280px;border:8px solid #10203d;border-radius:30px;padding:14px;z-index:4"><div style="height:104px;border-radius:13px;background:linear-gradient(120deg,#0a4fa0,#3aaef8);padding:17px;color:#fff;font-size:17px;font-weight:700;line-height:1.2">Handmade<br>in Jaipur</div><div style="height:66px;border-radius:12px;background:#d3f2e2;margin:11px 0"></div><div class="ln"></div><div class="ln" style="width:60%;margin-top:9px"></div></div>
{chip("fa-mobile-screen", "Works everywhere", "Phone, tablet, desktop", "green", "right:10px;top:62px")}
{chip("fa-rocket", "Ready to launch", "Tested on every device", "purple", "right:20px;top:612px")}"""


def seo():
    def hit(title, url, first=False):
        s = "border:2px solid #0878d4;background:#f1f8ff" if first else "border:2px solid transparent"
        return f'<div style="padding:16px 20px;border-radius:14px;{s}"><div style="font-size:13.5px;color:var(--green);font-weight:500">{url}</div><div style="font-size:20px;font-weight:600;color:#0a5fb0;letter-spacing:-.01em">{title}</div><div class="ln" style="width:94%;margin-top:9px"></div><div class="ln" style="width:62%;margin-top:8px"></div></div>'
    keys = "".join(f'<div class="line" style="font-size:15px">{ico("fa-magnifying-glass", c)}<div class="grow">{t}</div><i class="fa-solid fa-arrow-trend-up" style="color:var(--green)"></i></div>' for t, c in (("block print sarees", ""), ("jaipuri quilts online", "green"), ("handmade kurta", "purple")))
    return f"""
<div class="card main" style="left:40px;top:50px;width:650px;height:590px">{bar("Search")}
 <div style="padding:22px 26px"><div class="url" style="font-size:18px;padding:15px 20px;border-radius:40px;margin-bottom:18px"><i class="fa-solid fa-magnifying-glass" style="color:var(--blue)"></i> handmade kurta jaipur <i class="fa-solid fa-microphone" style="margin-left:auto;color:var(--muted)"></i></div>
 {hit("Your Business: Handmade Kurtas", "yourbusiness.in", True)}{hit("Kurta collection", "another-store.example")}{hit("Ethnic wear guide", "style-blog.example")}</div></div>
<div class="card abs" style="left:545px;top:150px;width:415px;padding:24px;z-index:3"><div class="r" style="justify-content:space-between;margin-bottom:8px"><h4>Search visits</h4><span class="tag green">Last 6 months</span></div>
 <svg viewBox="0 0 370 160" width="100%"><defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#0878d4" stop-opacity=".28"/><stop offset="1" stop-color="#0878d4" stop-opacity="0"/></linearGradient></defs><g stroke="#edf2f8"><path d="M0 40H370M0 85H370M0 130H370"/></g><path d="M0 138C50 132 70 120 110 116S170 112 205 88 260 74 290 50 340 30 370 20V160H0Z" fill="url(#g)"/><path d="M0 138C50 132 70 120 110 116S170 112 205 88 260 74 290 50 340 30 370 20" fill="none" stroke="#0878d4" stroke-width="4"/><circle cx="368" cy="20" r="7" fill="#0878d4" stroke="#fff" stroke-width="3"/></svg></div>
<div class="card abs" style="left:590px;top:425px;width:370px;padding:20px 24px;z-index:4"><h4 style="margin-bottom:6px">Keywords you target</h4>{keys}</div>
{chip("fa-location-dot", "Found nearby", "Local SEO for your area", "orange", "left:0;top:612px")}
{chip("fa-file-lines", "Clear reports", "In plain language", "green", "right:20px;top:24px")}"""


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
    def slab(y, w, c, d, i, t):
        x = 260 - w // 2
        return f'<div class="abs r" style="left:{x}px;top:{y}px;width:{w}px;height:92px;justify-content:center;border-radius:18px;background:{c};color:#fff;font-size:21px;font-weight:700;box-shadow:0 13px 0 {d},0 34px 34px -14px rgba(12,40,84,.45)"><i class="fa-solid {i}"></i>{t}</div>'
    rows = "".join(f'<div class="line" style="font-size:17px">{ico(i, c)}<div class="grow">{t}<small style="font-size:13.5px">{s}</small></div></div>' for i, c, t, s in (("fa-building", "", "LHY Technologies", "Parent company"), ("fa-calendar", "purple", "Since 2020", "Serving businesses"), ("fa-location-dot", "teal", "Jaipur, India", "Head office"), ("fa-envelope", "orange", "ir@cloudmate.in", "Investor relations")))
    return f"""
<div class="abs" style="left:20px;top:80px;width:540px;height:560px">{slab(400, 500, "#0a4286", "#07316a", "fa-building", "Data centers and network")}{slab(272, 430, "#0878d4", "#0560ac", "fa-server", "Servers, VPS and cloud")}{slab(144, 360, "#1599ed", "#0c7cc7", "fa-globe", "Hosting and domains")}{slab(16, 290, "#12a594", "#0b7d70", "fa-users", "Our customers")}</div>
<div class="card abs" style="left:545px;top:130px;width:415px;padding:30px 32px;z-index:3"><img src="../../public/assets/images/cloudmate-logo-dark.webp" style="width:230px;display:block;margin-bottom:14px">{rows}</div>
{chip("fa-scale-balanced", "Governance", "Integrity and accountability", "purple", "right:10px;top:40px")}
{chip("fa-leaf", "Sustainability", "Energy-efficient by aim", "green", "right:40px;top:590px")}"""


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
         "city-hosting": city_hosting, "investor": investor, "abuse": abuse}

OUT.mkdir(exist_ok=True)
for name in sys.argv[1:] or PAGES:
    page = HERE / f"hero-{name}.html"
    page.write_text(f'<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="base.css"><link rel="stylesheet" href="pages.css"><style>{CSS}</style></head><body><div class="stage"><div class="glow"></div>{PAGES[name]()}</div></body></html>', encoding="utf8")
    png = OUT / f"hero-{name}.png"
    subprocess.run([CHROME, "--headless=new", "--disable-gpu", "--hide-scrollbars", f"--window-size={W},{H}", "--force-device-scale-factor=2",
                    "--default-background-color=00000000", "--virtual-time-budget=8000", f"--screenshot={png}", page.as_uri()], check=True, capture_output=True)
    webp = PUBLIC / f"hero-{name}.webp"
    subprocess.run(["ffmpeg", "-v", "error", "-y", "-i", str(png), "-vf", "scale=1400:-2:flags=lanczos", "-c:v", "libwebp",
                    "-pix_fmt", "yuva420p", "-quality", "86", "-compression_level", "6", str(webp)], check=True)
    print(name, webp.stat().st_size // 1024, "KB")
