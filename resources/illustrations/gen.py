"""Hero and bento illustrations for Cloud Servers, Managed Hosting, SSL Certificates and About Us.

Writes one HTML file per image (styled by base.css + pages.css), renders each with
headless Chrome to a transparent WebP in out/. Copy the .webp files to public/assets/images/.

usage: python gen.py [name ...]      (no names = all)
"""
import subprocess, sys
from pathlib import Path
from PIL import Image

HERE = Path(__file__).parent
OUT = HERE / "out"
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
SCALE = 1.5


def chip(icon, title, sub, color="", style=""):
    return (f'<div class="chip" style="{style}"><span class="ico {color}"><i class="fa-solid {icon}"></i></span>'
            f'<div>{title}<small>{sub}</small></div></div>')


def win(title):
    return f'<div class="win-bar"><i class="dot"></i><i class="dot"></i><i class="dot"></i><span class="title">{title}</span></div>'


def line(icon, color, title, sub, end='<i class="fa-solid fa-circle-check ok"></i>'):
    return f'<div class="line"><span class="ico {color}"><i class="fa-solid {icon}"></i></span><div class="grow">{title}<small>{sub}</small></div>{end}</div>'


def metric(name, value, pct, color=""):
    return f'<div class="metric"><div class="row">{name}<span>{value}</span></div><div class="bar {color}"><span style="width:{pct}%"></span></div></div>'


def spark(points, w=520, h=110, color="#0878d4", fill=True, gid="g"):
    step = w / (len(points) - 1)
    pts = [(i * step, h - 8 - p / 100 * (h - 16)) for i, p in enumerate(points)]
    d = f"M{pts[0][0]:.0f} {pts[0][1]:.0f} " + " ".join(f"L{x:.0f} {y:.0f}" for x, y in pts[1:])
    area = f'<path d="{d} V{h} H0Z" fill="url(#{gid})"/>' if fill else ""
    return (f'<svg class="spark" viewBox="0 0 {w} {h}" width="100%" height="{h}"><defs><linearGradient id="{gid}" x1="0" y1="0" x2="0" y2="1">'
            f'<stop offset="0" stop-color="{color}" stop-opacity=".22"/><stop offset="1" stop-color="{color}" stop-opacity="0"/></linearGradient></defs>'
            f'{area}<path d="{d}" fill="none" stroke="{color}" stroke-width="3" stroke-linejoin="round"/></svg>')


IMAGES = {}


def image(name, w, h, css=""):
    def wrap(fn):
        IMAGES[name] = (w, h, css, fn)
        return fn
    return wrap


# ───────────────────────────── CLOUD SERVERS ─────────────────────────────

@image("cs-hero", 1000, 600, ".main{left:60px;top:70px;width:820px}")
def _():
    return f'''
<div class="card panel main" style="padding:0">{win("CS-3 Instance · root@cs3-01")}
 <div style="padding:22px 24px;display:grid;grid-template-columns:1.1fr 1fr;gap:18px">
  <div>
   <div class="head"><span class="ico solid"><i class="fa-solid fa-cloud"></i></span><div class="grow"><h4>CS-3 Instance</h4><div class="label">High Performance Instance</div></div><span class="pill">Running</span></div>
   <div class="kv">
    <div><span class="label">vCPU</span><b>4 cores</b></div><div><span class="label">Memory</span><b>8 GB DDR4</b></div>
    <div><span class="label">Storage</span><b>160 GB NVMe</b></div><div><span class="label">Network</span><b>1 Gbps port</b></div>
   </div>
   <div class="term" style="margin-top:14px"><span class="p">root@cs3-01:~#</span> <span class="c">systemctl status nginx</span><br><span class="m">● nginx.service · active (running)</span><br><span class="p">root@cs3-01:~#</span> <span class="c">df -h /</span><br><span class="m">/dev/vda1  160G  38G  122G  24%</span></div>
  </div>
  <div>
   {metric("CPU", "31%", 31)}{metric("Memory", "4.6 / 8 GB", 58, "purple")}{metric("NVMe disk", "38 / 160 GB", 24, "green")}
   <div style="border:1px solid var(--line);border-radius:14px;padding:12px 14px 4px;margin-top:6px">
    <div class="row" style="justify-content:space-between"><strong style="font-size:13px">Network traffic</strong><span class="tag">1 Gbps</span></div>
    {spark([30,42,38,55,48,62,58,74,66,80,72,86], 320, 96)}
   </div>
  </div>
 </div>
</div>
{chip("fa-bolt", "NVMe SSD", "Up to 1.5 GB/s reads", "green", "left:0;top:430px")}
{chip("fa-shield-halved", "DDoS protected", "Always on", "teal", "right:10px;top:20px")}
{chip("fa-network-wired", "Free IPv6", "Address and subnet", "", "right:0;top:340px")}'''


@image("cs-bento-performance", 600, 520)
def _():
    return f'''
<div class="card panel" style="left:20px;right:20px;top:30px">
 <div class="head"><span class="ico"><i class="fa-solid fa-gauge-high"></i></span><div class="grow"><h4>Instance performance</h4><div class="label">cs3-01 · live</div></div><span class="pill">Fast</span></div>
 <div class="kv" style="margin-bottom:14px">
  <div><span class="label">NVMe read</span><b>1.5 GB/s</b></div><div><span class="label">Single-core score</span><b>1210</b></div>
 </div>
 {metric("CPU", "4 vCPU @ 2.4 GHz", 46)}{metric("Memory", "DDR4", 58, "purple")}{metric("Disk I/O", "NVMe SSD", 72, "green")}
 {spark([20,35,30,48,44,60,52,70,64,78], 520, 80, "#0878d4", True, "p1")}
</div>'''


@image("cs-bento-network", 440, 340)
def _():
    return f'''
<div class="card panel" style="left:16px;right:16px;top:20px">
 <div class="head" style="margin-bottom:10px"><span class="ico"><i class="fa-solid fa-network-wired"></i></span><div class="grow"><h4>Network</h4></div><span class="pill">Connected</span></div>
 <div class="kv">
  <div><span class="label">Port</span><b>1 Gbps</b></div><div><span class="label">Traffic</span><b>20 TB / mo</b></div>
  <div><span class="label">IPv4</span><b>1 included</b></div><div><span class="label">IPv6</span><b>Subnet</b></div>
 </div>
 {spark([40,55,50,68,60,75,70,82], 380, 60, "#0e8f87", True, "n1")}
</div>'''


@image("cs-bento-ddos", 560, 210)
def _():
    return f'''
<div class="card panel" style="left:14px;right:14px;top:16px;padding:16px 18px">
 <div class="row" style="justify-content:space-between;margin-bottom:6px"><div class="row"><span class="ico purple"><i class="fa-solid fa-shield-halved"></i></span><div><h4 style="font-size:14.5px">DDoS protection</h4><div class="label">Attack traffic filtered</div></div></div><span class="pill">Protected</span></div>
 <svg viewBox="0 0 500 70" width="100%" height="70"><path d="M0 60 L60 56 L110 58 L150 50 L180 14 L205 8 L230 18 L260 52 L320 55 L380 50 L440 54 L500 52" fill="none" stroke="#e5484d" stroke-width="2.5" stroke-dasharray="6 6"/><path d="M0 60 L60 56 L110 58 L150 54 L200 55 L260 53 L320 55 L380 50 L440 54 L500 52" fill="none" stroke="#7c4dcc" stroke-width="3.5"/></svg>
</div>'''


@image("cs-bento-custom", 560, 210)
def _():
    return '''
<div class="bubble them" style="left:20px;top:30px"><span class="ico"><i class="fa-solid fa-user"></i></span>Can I add more IPv4 addresses?</div>
<div class="bubble me" style="right:20px;top:110px">Yes, up to 16 per server <i class="fa-solid fa-check"></i></div>'''


# ───────────────────────────── MANAGED HOSTING ─────────────────────────────

@image("managed-hero", 1000, 600, ".main{left:70px;top:70px;width:800px}")
def _():
    return f'''
<div class="card panel main" style="padding:0">{win("Managed Server · Activity")}
 <div style="padding:22px 24px;display:grid;grid-template-columns:1.15fr 1fr;gap:20px">
  <div>
   <div class="head"><span class="ico solid"><i class="fa-solid fa-user-gear"></i></span><div class="grow"><h4>Handled by our team</h4><div class="label">This week on your server</div></div></div>
   {line("fa-shield-halved", "teal", "Security patches applied", "Kernel and packages updated")}
   {line("fa-database", "green", "Nightly backup completed", "Stored off-server")}
   {line("fa-gauge-high", "", "PHP tuned for traffic", "OPcache and workers adjusted")}
   {line("fa-lock", "purple", "SSL certificate renewed", "Valid for another year")}
   {line("fa-fire-flame-simple", "orange", "Firewall rules updated", "Unused ports closed")}
  </div>
  <div>
   <div style="border:1px solid var(--line);border-radius:14px;padding:16px">
    <div class="row" style="justify-content:space-between;margin-bottom:12px"><strong style="font-size:13.5px">Server health</strong><span class="pill">Healthy</span></div>
    {metric("CPU", "24%", 24)}{metric("Memory", "52%", 52, "purple")}{metric("Disk", "41%", 41, "green")}
    {spark([50,48,55,52,58,54,60,57,62], 300, 70, "#079e48", True, "m1")}
   </div>
   <div class="row" style="margin-top:14px;border:1px solid var(--line);border-radius:14px;padding:14px">
    <span class="ico"><i class="fa-solid fa-headset"></i></span><div class="grow"><strong style="font-size:13.5px">Your server team</strong><div class="label">24x7 ticket support</div></div>
   </div>
  </div>
 </div>
</div>
{chip("fa-truck-fast", "Migration complete", "Your sites moved for free", "green", "left:0;top:470px")}
{chip("fa-bell", "Issue fixed", "Before visitors noticed", "orange", "right:0;top:24px")}'''


@image("mh-bento-setup", 600, 520)
def _():
    return f'''
<div class="card panel" style="left:20px;right:20px;top:30px">
 <div class="head"><span class="ico"><i class="fa-solid fa-screwdriver-wrench"></i></span><div class="grow"><h4>Server setup</h4><div class="label">Done by our team</div></div><span class="pill blue">4 / 4</span></div>
 <div class="term" style="margin-bottom:12px"><span class="p">root@vps-01:~#</span> <span class="c">./setup --stack lamp</span><br><span class="m">✔ OS updated · ✔ cPanel / WHM installed</span><br><span class="m">✔ PHP 8.3 · MariaDB · Apache ready</span></div>
 {line("fa-compact-disc", "", "Operating system", "Installed and updated")}
 {line("fa-table-columns", "purple", "Control panel", "cPanel / WHM ready")}
 {line("fa-truck-fast", "green", "Websites migrated", "Free from your old host")}
</div>'''


@image("mh-bento-security", 440, 340)
def _():
    return f'''
<div class="card panel" style="left:16px;right:16px;top:20px">
 <div class="head" style="margin-bottom:8px"><span class="ico teal"><i class="fa-solid fa-shield-halved"></i></span><div class="grow"><h4>Security</h4></div><span class="pill">Protected</span></div>
 {line("fa-fire-flame-simple", "orange", "Firewall", "Active")}
 {line("fa-arrows-rotate", "", "Patches", "Up to date")}
 {line("fa-key", "purple", "SSH", "Hardened")}
</div>'''


@image("mh-bento-monitoring", 560, 210)
def _():
    bars = "".join(f'<i style="flex:1;height:30px;border-radius:5px;background:{"#f08c00" if i == 17 else "#34c77b"}"></i>' for i in range(30))
    return f'''
<div class="card panel" style="left:14px;right:14px;top:16px;padding:16px 18px">
 <div class="row" style="justify-content:space-between;margin-bottom:12px"><div class="row"><span class="ico purple"><i class="fa-solid fa-heart-pulse"></i></span><div><h4 style="font-size:14.5px">Uptime monitor</h4><div class="label">Last 30 days</div></div></div><span class="pill">All healthy</span></div>
 <div style="display:flex;gap:4px">{bars}</div>
</div>'''


@image("mh-bento-support", 560, 210)
def _():
    return '''
<div class="bubble them" style="left:20px;top:30px"><span class="ico"><i class="fa-solid fa-user"></i></span>Can you restore yesterday's backup?</div>
<div class="bubble me" style="right:20px;top:110px">Sure, restoring it now <i class="fa-solid fa-check"></i></div>'''


# ───────────────────────────── SSL CERTIFICATES ─────────────────────────────

# SSL console: same layout as cloud-hero.html, so the two pages match.
@image("ssl-hero", 1000, 730, """
.glow { position: absolute; inset: 90px 60px 60px 90px; border-radius: 50%; background: radial-gradient(closest-side, rgba(8,120,212,.18), transparent); filter: blur(10px); }
.main { position: absolute; left: 80px; top: 60px; width: 820px; }
.body { display: grid; grid-template-columns: 176px 1fr; }
.side { padding: 18px 14px; border-right: 1px solid var(--line); background: var(--soft); border-bottom-left-radius: 18px; }
.side .brand { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px; margin: 0 6px 18px; }
.side .brand i { color: var(--blue); font-size: 18px; }
.nav { display: flex; align-items: center; gap: 10px; padding: 9px 10px; border-radius: 10px; font-size: 13px; font-weight: 500; color: var(--ink-2); margin-bottom: 4px; }
.nav i { width: 16px; color: var(--muted); }
.nav.on { background: #fff; color: var(--blue); box-shadow: 0 2px 8px rgba(16,32,61,.06); font-weight: 600; }
.nav.on i { color: var(--blue); }
.content { padding: 22px 24px 24px; }
.head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
.head h3 { font-size: 19px; }
.btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px; border-radius: 10px; background: var(--blue); color: #fff; font-size: 12.5px; font-weight: 600; }
.stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 16px; }
.stat { border: 1px solid var(--line); border-radius: 14px; padding: 14px; }
.stat .row { margin-bottom: 10px; }
.chart { border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px 6px; margin-bottom: 14px; }
.chart .row { justify-content: space-between; }
.legend { display: flex; gap: 14px; font-size: 11.5px; color: var(--muted); font-weight: 500; }
.legend b { display: inline-block; width: 9px; height: 9px; border-radius: 3px; margin-right: 6px; background: var(--blue); }
.legend b.g { background: #34c77b; }
table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
th { text-align: left; color: var(--muted); font-weight: 500; padding: 0 8px 8px; font-size: 11.5px; }
td { padding: 9px 8px; border-top: 1px solid var(--line); font-weight: 500; color: var(--ink-2); }
td strong { color: var(--ink); }
td .mono { font-family: Consolas, monospace; font-size: 12px; color: var(--muted); }
.stat { padding: 14px 13px; }
.stat .row { gap: 10px; }
.stat .value { font-size: 20px; line-height: 1.3; white-space: nowrap; }
.side .brand span { display: inline-grid; place-items: center; width: 28px; height: 28px; border-radius: 9px; background: linear-gradient(135deg, #079e48, #34c77b); }
.side .brand span i { color: #fff; font-size: 13px; }
td .dom { display: inline-flex; align-items: center; gap: 9px; }
td .dom i { color: var(--green); font-size: 12px; }
""")
def _():
    nav = [("gauge-high", "Overview"), ("certificate", "Certificates"), ("globe", "Domains"), ("clipboard-check", "Validation"),
           ("rotate", "Renewals"), ("download", "Installation"), ("headset", "Support")]
    side = "".join(f'<div class="nav{" on" if i == 0 else ""}"><i class="fa-solid fa-{ic}"></i>{t}</div>' for i, (ic, t) in enumerate(nav))
    stats = "".join(
        f'<div class="stat"><div class="row"><span class="ico {c}"><i class="fa-solid fa-{ic}"></i></span><div><div class="label">{l}</div>'
        f'<div class="value">{v}</div></div></div><div class="bar {c}"><span style="width:{w}%"></span></div></div>'
        for ic, c, l, v, w in [("lock", "green", "HTTPS traffic", "100%", 100), ("key", "", "Encryption", "256-bit", 100),
                               ("certificate", "purple", "Certificates", "2 active", 100)])
    rows = "".join(
        f'<tr><td><span class="dom"><i class="fa-solid fa-lock"></i><strong>{d}</strong></span></td><td><span class="tag {c}">{t}</span></td>'
        f'<td>{v}</td><td><span class="pill">Secure</span></td></tr>'
        for d, c, t, v in [("yourbusiness.in", "purple", "OV", "Organisation"), ("*.yourstore.in", "", "Wildcard", "Domain")])
    area = "M0 92 C45 88 70 66 115 66 S175 80 215 68 S275 34 320 40 S385 62 430 46 S520 14 600 20"
    plain = "M0 60 C50 64 80 82 125 86 S220 92 270 100 S380 110 440 113 S550 116 600 116"
    return f'''
<div class="glow"></div>
<div class="card main">
 {win("CloudMate SSL Manager")}
 <div class="body">
  <div class="side"><div class="brand"><span><i class="fa-solid fa-shield-halved"></i></span> SSL</div>{side}</div>
  <div class="content">
   <div class="head"><h3>Overview</h3><span class="btn"><i class="fa-solid fa-plus"></i>New Certificate</span></div>
   <div class="stats">{stats}</div>
   <div class="chart">
    <div class="row"><strong style="font-size:13.5px">Website connections</strong><div class="legend"><span><b class="g"></b>Encrypted (HTTPS)</span><span><b style="background:#f5a742"></b>Unencrypted</span></div></div>
    <svg viewBox="0 0 600 120" width="100%" height="120">
     <defs><linearGradient id="a" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#34c77b" stop-opacity=".32"/><stop offset="1" stop-color="#34c77b" stop-opacity="0"/></linearGradient></defs>
     <g stroke="#edf2f8"><line x1="0" y1="30" x2="600" y2="30"/><line x1="0" y1="65" x2="600" y2="65"/><line x1="0" y1="100" x2="600" y2="100"/></g>
     <path d="{area} V120 H0Z" fill="url(#a)"/><path d="{area}" fill="none" stroke="#12ad5a" stroke-width="3"/>
     <path d="{plain}" fill="none" stroke="#f5a742" stroke-width="2.5" stroke-dasharray="6 5"/>
    </svg>
   </div>
   <table><tr><th>Domain</th><th>Type</th><th>Validation</th><th>Status</th></tr>{rows}</table>
  </div>
 </div>
</div>
{chip("fa-bolt", "Certificate issued", "DV ready in minutes", "solid", "right:22px;top:12px")}
{chip("fa-magnifying-glass-chart", "Better for SEO", "HTTPS is a ranking signal", "teal", "right:20px;top:597px")}
{chip("fa-lock", "Connection secure", "Every visit encrypted", "green", "left:14px;top:548px")}'''


@image("ssl-bento-dv", 600, 520)
def _():
    return f'''
<div class="card panel" style="left:20px;right:20px;top:30px">
 <div class="head"><span class="ico green"><i class="fa-solid fa-globe"></i></span><div class="grow"><h4>Domain validation</h4><div class="label">yourblog.in</div></div><span class="pill">Issued</span></div>
 <div class="url" style="margin-bottom:14px"><i class="fa-solid fa-lock lock"></i><b>https://</b>yourblog.in</div>
 {line("fa-envelope-circle-check", "", "Ownership confirmed", "Email or DNS check")}
 {line("fa-certificate", "green", "Certificate issued", "Usually within minutes")}
 {line("fa-server", "purple", "Installed on your site", "Padlock is live")}
</div>'''


@image("ssl-bento-ov", 440, 340)
def _():
    return '''
<div class="card panel" style="left:16px;right:16px;top:20px">
 <div class="head" style="margin-bottom:12px"><span class="ico"><i class="fa-solid fa-building"></i></span><div class="grow"><h4>Certificate details</h4></div></div>
 <div class="kv">
  <div><span class="label">Organisation</span><b>Your Business Pvt Ltd</b></div><div><span class="label">Location</span><b>Jaipur, IN</b></div>
 </div>
 <div style="margin-top:12px"><span class="tag green"><i class="fa-solid fa-building-circle-check"></i> Business verified</span></div>
</div>'''


@image("ssl-bento-ev", 560, 210)
def _():
    return '''
<div class="card panel" style="left:14px;right:14px;top:22px;padding:16px 18px">
 <div class="url" style="background:#fff"><i class="fa-solid fa-lock lock"></i><span class="tag green" style="padding:4px 9px">Your Business Pvt Ltd [IN]</span><b>https://</b>yourstore.in</div>
 <div class="row" style="margin-top:12px;gap:10px"><span class="tag purple"><i class="fa-solid fa-award"></i> Extended validation</span><span class="tag green"><i class="fa-solid fa-credit-card"></i> Safe payments</span></div>
</div>'''


@image("ssl-bento-expert", 560, 210)
def _():
    return '''
<div class="bubble them" style="left:20px;top:30px"><span class="ico"><i class="fa-solid fa-user"></i></span>Which SSL do I need for my store?</div>
<div class="bubble me" style="right:20px;top:110px">An OV or EV. We'll install it <i class="fa-solid fa-check"></i></div>'''


# ───────────────────────────── ABOUT US ─────────────────────────────

@image("about-hero", 1000, 720)
def _():
    tiles = [("fa-globe", "Web Hosting", "", 70, 60), ("fa-server", "Dedicated Servers", "purple", 640, 50),
             ("fa-layer-group", "KVM VPS", "teal", 20, 330), ("fa-cloud", "Public Cloud", "", 700, 320),
             ("fa-bolt", "CDN", "orange", 110, 560), ("fa-lock", "Domains & SSL", "green", 600, 580)]
    out = ['<svg style="position:absolute;inset:0" width="1000" height="720" fill="none" stroke="#b9d4f1" stroke-width="2.5" stroke-dasharray="7 7">'
           '<path d="M190 100 L500 360 M760 90 L500 360 M150 370 L500 360 M820 360 L500 360 M220 600 L500 360 M720 620 L500 360"/></svg>',
           '<div style="position:absolute;left:380px;top:250px;width:240px;height:220px;border-radius:50%;background:radial-gradient(closest-side,rgba(8,120,212,.18),transparent)"></div>',
           '<div class="card" style="position:absolute;left:390px;top:270px;width:220px;padding:22px;text-align:center">'
           '<div style="width:70px;height:70px;margin:0 auto 12px;border-radius:20px;background:linear-gradient(135deg,#1599ed,#0878d4);display:grid;place-items:center;color:#fff;font-size:32px"><i class="fa-solid fa-cloud"></i></div>'
           '<div style="font-size:19px;font-weight:700">CloudMate</div><div class="label">Hosting · Servers · Cloud</div>'
           '<div style="margin-top:10px"><span class="pill">Since 2020</span></div></div>']
    for icon, name, color, x, y in tiles:
        out.append(f'<div class="chip" style="left:{x}px;top:{y}px"><span class="ico {color}"><i class="fa-solid {icon}"></i></span><div>{name}</div></div>')
    return "".join(out)


@image("about-bento-hosting", 600, 520)
def _():
    return f'''
<div class="card panel" style="left:20px;right:20px;top:30px">
 <div class="head"><span class="ico"><i class="fa-solid fa-globe"></i></span><div class="grow"><h4>yourbusiness.in</h4><div class="label">Hosted on CloudMate</div></div><span class="pill">Live</span></div>
 <div class="url" style="margin-bottom:12px"><i class="fa-solid fa-lock lock"></i><b>https://</b>yourbusiness.in</div>
 {line("fa-wordpress-simple fa-brands", "", "WordPress installed", "One-click setup")}
 {line("fa-lock", "green", "Free SSL active", "Included with hosting")}
 {line("fa-table-columns", "purple", "cPanel ready", "Email, files and databases")}
</div>'''.replace('fa-solid fa-wordpress-simple fa-brands', 'fa-brands fa-wordpress-simple')


@image("about-bento-servers", 440, 340)
def _():
    unit = ('<div style="display:flex;align-items:center;gap:8px;height:40px;margin-bottom:8px;padding:0 12px;border-radius:9px;'
            'background:linear-gradient(180deg,#2f4a7a,#233a62)"><i style="width:34px;height:20px;border-radius:4px;background:#1a2d4f"></i>'
            '<i style="flex:1;height:16px;border-radius:4px;background:repeating-linear-gradient(90deg,#1a2d4f 0 4px,#2a4472 4px 8px)"></i>'
            '<i style="width:8px;height:8px;border-radius:50%;background:#34c77b;box-shadow:0 0 8px #34c77b"></i></div>')
    return f'''
<div class="card panel" style="left:16px;right:16px;top:20px">
 <div class="head" style="margin-bottom:12px"><span class="ico"><i class="fa-solid fa-server"></i></span><div class="grow"><h4>Server overview</h4></div><span class="pill">Online</span></div>
 {unit * 3}
 <div class="row" style="gap:8px"><span class="tag">KVM VPS</span><span class="tag purple">Bare metal</span><span class="tag green">Root access</span></div>
</div>'''


@image("about-bento-cloud", 560, 210)
def _():
    nodes = "".join(f'<div class="card" style="flex:1;padding:10px;text-align:center;border-radius:12px"><i class="fa-solid {i}" style="color:var(--purple);font-size:18px"></i><div style="font-size:11.5px;font-weight:600;margin-top:4px">{t}</div></div>'
                    for i, t in [("fa-server", "Instance"), ("fa-hard-drive", "Volume"), ("fa-network-wired", "Network"), ("fa-bolt", "CDN")])
    return f'''
<div class="card panel" style="left:14px;right:14px;top:18px;padding:16px 18px">
 <div class="row" style="justify-content:space-between;margin-bottom:12px"><div class="row"><span class="ico purple"><i class="fa-solid fa-cloud"></i></span><h4 style="font-size:14.5px">Public cloud · OpenStack</h4></div><span class="pill">Running</span></div>
 <div style="display:flex;gap:10px">{nodes}</div>
</div>'''


# ───────────────────────────── DEDICATED SERVERS ─────────────────────────────

DEDI_CSS = """
.chassis{position:absolute;border-radius:16px;background:linear-gradient(180deg,#2b4573,#132544);
 box-shadow:0 34px 50px -22px rgba(16,32,61,.6),inset 0 1px 0 rgba(255,255,255,.14);display:flex;align-items:center;gap:12px;padding:0 20px}
.chassis .bay{flex:1;height:62%;border-radius:7px;background:linear-gradient(180deg,#30507f,#22395f);border:1px solid #42619a;position:relative}
.chassis .bay::before{content:"";position:absolute;left:9px;right:9px;top:10px;height:4px;border-radius:3px;background:repeating-linear-gradient(90deg,#5677b0 0 5px,transparent 5px 9px)}
.chassis .bay::after{content:"";position:absolute;right:9px;bottom:9px;width:7px;height:7px;border-radius:50%;background:#34c77b;box-shadow:0 0 9px #34c77b}
.chassis .bay.b::after{background:#3aa8ff;box-shadow:0 0 9px #3aa8ff}
.chassis .vent{width:90px;height:62%;border-radius:7px;background:repeating-linear-gradient(90deg,#0f1f3a 0 4px,#29426c 4px 8px)}
.chassis .leds{display:flex;flex-direction:column;gap:7px}
.chassis .leds i{width:8px;height:8px;border-radius:50%;background:#34c77b;box-shadow:0 0 9px #34c77b}
.chassis .leds i.b{background:#3aa8ff;box-shadow:0 0 9px #3aa8ff}
.chassis .name{font:700 11px Poppins;letter-spacing:.12em;color:#9fb8de;writing-mode:vertical-rl;transform:rotate(180deg)}
.cores{display:grid;grid-template-columns:repeat(8,1fr);gap:6px}
.cores i{height:26px;border-radius:6px;background:var(--blue);opacity:var(--o)}
.btns{display:flex;gap:8px}
.btns span{flex:1;display:flex;align-items:center;justify-content:center;gap:7px;padding:9px 0;border-radius:10px;border:1px solid var(--line);font-size:12.5px;font-weight:600;color:var(--ink-2)}
.btns span.main{background:var(--blue);border-color:var(--blue);color:#fff}
.rack{position:absolute;border-radius:18px;background:linear-gradient(180deg,#24395f,#10203d);padding:16px 14px;box-shadow:0 30px 50px -22px rgba(16,32,61,.6)}
.rack .u{height:30px;margin-bottom:7px;border-radius:7px;background:linear-gradient(180deg,#2f4a7a,#233a62);border:1px solid #3d5a8e;display:flex;align-items:center;gap:7px;padding:0 9px}
.rack .u .v{flex:1;height:12px;border-radius:3px;background:repeating-linear-gradient(90deg,#1a2d4f 0 3px,#2a4472 3px 6px)}
.rack .u i{width:7px;height:7px;border-radius:50%;background:#34c77b;box-shadow:0 0 8px #34c77b}
.rack .u i.b{background:#3aa8ff;box-shadow:0 0 8px #3aa8ff}
.rack .u.hi{border-color:#3aa8ff;box-shadow:0 0 0 2px rgba(58,168,255,.45),0 0 18px rgba(58,168,255,.45)}
.floor{position:absolute;border-radius:50%;background:radial-gradient(closest-side,rgba(8,120,212,.2),transparent)}
"""


def chassis(name, x, y, w, h, pattern="gbggbg", z=1):
    bays = "".join(f'<span class="bay{" b" if c == "b" else ""}"></span>' for c in pattern)
    return (f'<div class="chassis" style="left:{x}px;top:{y}px;width:{w}px;height:{h}px;z-index:{z}">'
            f'<span class="name">{name}</span>{bays}<span class="vent"></span><div class="leds"><i></i><i class="b"></i><i></i></div></div>')


@image("dedi-hero", 1050, 700, DEDI_CSS)
def _():
    loads = [.9, .55, .7, .35, .8, .45, .6, .3, .75, .5, .85, .4, .65, .3, .7, .55]
    cores = "".join(f'<i style="--o:{o}"></i>' for o in loads)
    return f'''
<div class="floor" style="left:60px;top:300px;width:900px;height:420px"></div>
{chassis("DEDI-03", 40, 70, 640, 96, "gbgbgg")}
{chassis("DEDI-02", 70, 182, 640, 96, "bggbgb")}
{chassis("DEDI-01", 100, 294, 640, 96, "ggbggb", 2)}
<div class="card panel" style="left:430px;top:250px;width:560px;z-index:3">
 <div class="head"><span class="ico solid"><i class="fa-solid fa-server"></i></span><div class="grow"><h4>DEDI-01 · Bare metal</h4><div class="label">Dual Intel Xeon · 64 GB RAM · 2 × 480 GB SSD</div></div><span class="pill">Online</span></div>
 <div class="row" style="justify-content:space-between;margin-bottom:8px"><strong style="font-size:13px">CPU threads</strong><span class="label">All yours, nothing shared</span></div>
 <div class="cores" style="margin-bottom:16px">{cores}</div>
 <div class="kv" style="grid-template-columns:repeat(3,1fr);margin-bottom:16px">
  <div><span class="label">Memory</span><b>38 / 64 GB</b></div><div><span class="label">Storage</span><b>RAID 1</b></div><div><span class="label">Network</span><b>1 Gbps</b></div>
 </div>
 <div class="btns"><span class="main"><i class="fa-solid fa-terminal"></i>Console</span><span><i class="fa-solid fa-rotate"></i>Reboot</span><span><i class="fa-solid fa-compact-disc"></i>Reinstall OS</span></div>
</div>
{chip("fa-microchip", "100% dedicated hardware", "No noisy neighbours", "green", "left:20px;top:470px;z-index:4")}
{chip("fa-user-shield", "Full root access", "Install anything you need", "", "right:10px;top:150px;z-index:4")}'''


@image("dedi-infrastructure", 1300, 500, DEDI_CSS)
def _():
    def rack(x, pattern, hi=-1):
        units = "".join(f'<div class="u{" hi" if i == hi else ""}"><span class="v"></span><i class="{"b" if c == "b" else ""}"></i><i></i></div>'
                        for i, c in enumerate(pattern))
        return f'<div class="rack" style="left:{x}px;top:40px;width:190px">{units}</div>'
    return f'''
<div class="floor" style="left:0;top:330px;width:760px;height:220px"></div>
{rack(30, "gbggbggbgg")}{rack(250, "bggbgg bggb".replace(" ", ""), 3)}{rack(470, "ggbgbggbgg")}
<svg style="position:absolute;inset:0" width="1300" height="500" fill="none"><path d="M440 182 H455 V22 H700 Q720 22 720 42 V110 H740" stroke="#3aa8ff" stroke-width="3" stroke-dasharray="8 7"/></svg>
<div class="card panel" style="left:740px;top:30px;width:520px">
 <div class="head"><span class="ico solid"><i class="fa-solid fa-heart-pulse"></i></span><div class="grow"><h4>Your server · DEDI-01</h4><div class="label">Hardware monitored around the clock</div></div><span class="pill">Healthy</span></div>
 {metric("CPU load", "41%", 41)}{metric("Memory", "38 / 64 GB", 59, "purple")}{metric("Storage", "RAID 1 · 2 / 2 disks", 100, "green")}
 <div class="kv" style="grid-template-columns:repeat(3,1fr);margin-top:6px">
  <div><span class="label">Power</span><b>Redundant</b></div><div><span class="label">Uplink</span><b>1 Gbps</b></div><div><span class="label">Isolation</span><b>Single tenant</b></div>
 </div>
</div>
{chip("fa-shield-halved", "Isolated &amp; secure", "Your hardware only", "teal", "left:760px;top:385px")}
{chip("fa-microchip", "Enterprise-grade hardware", "Intel Xeon and AMD EPYC", "", "left:1010px;top:385px")}'''


@image("about-bento-domains", 560, 210)
def _():
    return '''
<div class="card panel" style="left:14px;right:14px;top:22px;padding:16px 18px">
 <div class="url" style="background:#fff"><i class="fa-solid fa-magnifying-glass" style="color:var(--muted)"></i>yourbusiness<b style="color:var(--blue)">.in</b><span class="pill" style="margin-left:auto">Available</span></div>
 <div class="row" style="margin-top:12px;gap:10px"><span class="tag">.com</span><span class="tag">.in</span><span class="tag">.co.in</span><span class="tag green"><i class="fa-solid fa-lock"></i> SSL ready</span></div>
</div>'''


# ───────────────────────────── RENDER ─────────────────────────────

def render(name):
    w, h, css, fn = IMAGES[name]
    html = HERE / f"{name}.html"
    html.write_text(
        f'<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="base.css"><link rel="stylesheet" href="pages.css">'
        f'<style>.stage{{width:{w}px;height:{h}px}}{css}</style></head><body><div class="stage">{fn()}</div></body></html>',
        encoding="utf-8")
    OUT.mkdir(exist_ok=True)
    png = OUT / f"{name}.png"
    subprocess.run([CHROME, "--headless=new", "--disable-gpu", "--hide-scrollbars", f"--window-size={w},{h}",
                    f"--force-device-scale-factor={SCALE}", "--default-background-color=00000000",
                    "--virtual-time-budget=6000", f"--screenshot={png}", html.as_uri()], check=True, capture_output=True)
    img = Image.open(png).convert("RGBA")
    if bbox := img.getchannel("A").point(lambda a: 255 if a > 8 else 0).getbbox():
        img = img.crop(bbox)
    img.save(OUT / f"{name}.webp", "WEBP", quality=88, method=6)
    print(f"{name}: {img.width}x{img.height}")


if __name__ == "__main__":
    for n in sys.argv[1:] or IMAGES:
        render(n)
