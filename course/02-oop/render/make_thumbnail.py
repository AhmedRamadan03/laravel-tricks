#!/usr/bin/env python3
"""Thumbnail 1280x720 for episode 02 (OOP in PHP): rendered at 1920x1080 then downscaled.

Run:  python3 make_thumbnail.py   ->  thumbnail.jpg next to this file
"""
import subprocess
from pathlib import Path

HERE = Path(__file__).resolve().parent
FONTS = HERE / "fonts"

HTML = """<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><style>
@font-face{font-family:'CairoX';src:url('{FONTS_URI}/Cairo.ttf');font-weight:200 1000}
@font-face{font-family:'MonoX';src:url('{FONTS_URI}/JetBrainsMono.ttf');font-weight:100 800}
*{margin:0;padding:0;box-sizing:border-box}
html,body{width:1920px;height:1080px;overflow:hidden}
body{font-family:'CairoX',sans-serif;background:#07090C}
.stage{position:relative;width:1920px;height:1080px;
 background:radial-gradient(1300px 800px at 72% 10%,#16202B 0%,#0A0E13 58%,#06080B 100%)}
.grid{position:absolute;inset:0;
 background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),
 linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:70px 70px}
.blurcode{position:absolute;inset:-40px;font-family:'MonoX',monospace;font-size:26px;line-height:44px;
 color:#3A4A5C;opacity:.5;filter:blur(3px);white-space:pre;direction:ltr;text-align:left;padding:60px}
.hero{position:absolute;top:110px;right:96px;left:96px;text-align:right}
.line1{display:flex;align-items:center;gap:34px;justify-content:flex-start;flex-direction:row-reverse}
.circle{width:230px;height:230px;border:14px solid #FF4D45;border-radius:50%;
 display:flex;align-items:center;justify-content:center;font-size:88px;font-weight:800;color:#fff;
 flex:0 0 auto}
.t1{font-size:190px;font-weight:800;color:#FFFFFF;line-height:1}
.t2{font-size:142px;font-weight:800;color:#FF5B52;line-height:1.1;margin-top:6px}
.panel{position:absolute;left:96px;right:96px;bottom:190px;border:3px solid #2C3948;
 border-radius:26px;background:rgba(10,14,20,.85);padding:34px 44px;
 display:flex;align-items:center;justify-content:space-between;direction:ltr}
.chip{font-family:'MonoX',monospace;font-size:52px;color:#F5D76E;direction:ltr}
.claim{font-size:56px;font-weight:800;color:#4ADE80;direction:rtl}
.brand{position:absolute;left:96px;bottom:64px;display:flex;align-items:center;gap:16px;
 border:3px solid #FF4D45;border-radius:16px;padding:10px 24px;direction:ltr}
.mark{font-family:'MonoX',monospace;font-size:42px;font-weight:800;color:#FF4D45}
.bname{font-size:40px;font-weight:700;color:#FFFFFF}
.handle{position:absolute;left:560px;bottom:78px;font-family:'MonoX',monospace;font-size:34px;color:#6B7789;direction:ltr}
</style></head><body><div class="stage">
<div class="grid"></div>
<div class="blurcode">final class Task
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly Status $status = Status::Todo,
    ) {
    }

    public function isDone(): bool
    {
        return $this->status === Status::Done;
    }
}

interface TaskRepository
{
    public function all(): array;
}

final class TaskReport
{
    public function __construct(private TaskRepository $repository)
    {
    }
}</div>
<div class="hero">
  <div class="line1"><div class="circle">02</div><div class="t1">حلقة</div></div>
  <div class="t2">OOP في PHP</div>
</div>
<div class="panel"><span class="chip">class Task</span><span class="claim">اللي لارافيل مبني عليه</span></div>
<div class="brand"><span class="mark">L.</span><span class="bname">لارافيل بالمصري</span></div>
<div class="handle">@laravelbelmasry</div>
</div></body></html>"""

html = HTML.replace("{FONTS_URI}", FONTS.as_uri())
(HERE / "thumbnail.html").write_text(html)
subprocess.run(["google-chrome", "--headless=new", "--no-sandbox", "--disable-gpu",
                "--hide-scrollbars", "--force-device-scale-factor=1",
                "--window-size=1920,1080", "--virtual-time-budget=4000",
                f"--screenshot={HERE / 'thumbnail_1920.png'}",
                (HERE / "thumbnail.html").as_uri()], check=True, capture_output=True)
from PIL import Image
im = Image.open(HERE / "thumbnail_1920.png").convert("RGB").resize((1280, 720), Image.LANCZOS)
im.save(HERE / "thumbnail.jpg", quality=92)
print("ok", im.size)
