"""Render art/*.html to transparent PNG with headless Chrome, then save WebP.

usage: python -I render.py <name> [<name> ...]   (sizes come from SIZES)
"""
import subprocess, sys
from pathlib import Path
from PIL import Image

ART = Path(__file__).parent
OUT = ART / "out"  # rendered files; copy the .webp ones to public/assets/images/
OUT.mkdir(exist_ok=True)
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
SIZES = {
    "cloud-hero": (1000, 800),
    "cloud-infrastructure": (1100, 720),
    "cloud-performance": (860, 560),
    "cloud-security": (560, 560),
    "cloud-scalability": (300, 300),
    "cloud-support": (300, 300),
    "business-features": (880, 700),
    "dedi-hero": (1200, 860),
    "dedi-infrastructure": (1100, 790),
}
SCALE = 1.5

for name in sys.argv[1:]:
    w, h = SIZES[name]
    png = OUT / f"{name}.png"
    subprocess.run([
        CHROME, "--headless=new", "--disable-gpu", "--hide-scrollbars",
        f"--window-size={w},{h}", f"--force-device-scale-factor={SCALE}",
        "--default-background-color=00000000", "--virtual-time-budget=6000",
        f"--screenshot={png}", (ART / f"{name}.html").as_uri(),
    ], check=True, capture_output=True)
    img = Image.open(png).convert("RGBA")
    bbox = img.getchannel("A").getbbox()
    if bbox:
        img = img.crop(bbox)
    dest = OUT / f"{name}.webp"
    img.save(dest, "WEBP", quality=88, method=6)
    print(f"{name}: {img.width}x{img.height} {dest.stat().st_size // 1024}KB")
