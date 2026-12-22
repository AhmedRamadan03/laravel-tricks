#!/usr/bin/env python3
"""QA gate for one episode. Nothing gets uploaded unless every check is PASS."""
import argparse, json, re, subprocess, sys
from pathlib import Path
import numpy as np

LEAD, TAIL = 0.28, 0.55
PAD = LEAD + TAIL
W, H = 1920, 1080
results = []

def add(name, ok, detail):
    results.append((name, "PASS" if ok else "FAIL", detail))

def dur(p):
    return float(subprocess.run(["ffprobe","-v","error","-show_entries","format=duration","-of","csv=p=0",str(p)],
        capture_output=True, text=True, check=True).stdout)

def gray_frames(path, t, n=3):
    raw = subprocess.run(["ffmpeg","-v","error","-ss",f"{t:.3f}","-i",str(path),"-frames:v",str(n),
        "-f","rawvideo","-pix_fmt","gray","-"], capture_output=True, check=True).stdout
    k = len(raw)//(W*H)
    return [np.frombuffer(raw,dtype=np.uint8).reshape(-1,W*H)[i].reshape(H,W).astype(np.float32) for i in range(k)]

def shift(a, b):
    A=np.fft.rfft2(a); B=np.fft.rfft2(b); R=A*np.conj(B); R/=(np.abs(R)+1e-9)
    c=np.fft.irfft2(R,s=a.shape); dy,dx=np.unravel_index(np.argmax(c),c.shape)
    def s2(m,p,n):
        d=(m-2*p+n); return 0.0 if d==0 else 0.5*(m-n)/d
    sy=s2(c[(dy-1)%c.shape[0],dx],c[dy,dx],c[(dy+1)%c.shape[0],dx])
    sx=s2(c[dy,(dx-1)%c.shape[1]],c[dy,dx],c[dy,(dx+1)%c.shape[1]])
    return dx+sx, dy+sy

def check_jitter(video):
    d = dur(video); worst = 0.0
    for f in (0.06,0.25,0.45,0.65,0.85):
        fr = gray_frames(video, d*f)
        for i in range(len(fr)-1):
            dx,dy = shift(fr[i][200:900,300:1600], fr[i+1][200:900,300:1600])
            worst = max(worst, abs(dx), abs(dy))
    add("1 jitter", worst < 0.3, f"max |shift| = {worst:.3f} px (limit 0.3)")

BRAND_BAND = 90   # channel chip + handle strip, flush with the bottom by design (excluded from the rule)

def check_margins(stills):
    """Content text (titles, lists, cards, kickers) must stay 40 px inside the frame.
    The branding strip along the bottom is design, not content, so it is excluded."""
    bad=[]
    for p in stills:
        raw = subprocess.run(["ffmpeg","-v","error","-i",str(p),"-f","rawvideo","-pix_fmt","gray","-"],
            capture_output=True, check=True).stdout
        a = np.frombuffer(raw,dtype=np.uint8).reshape(H,W).astype(np.float32)
        g = np.abs(np.diff(a,axis=1))[:H-BRAND_BAND, :]     # content area only
        rows = np.where((g>60).any(axis=1))[0]
        cols = np.where((g>60).any(axis=0))[0]
        if rows.size == 0:
            continue
        top, bottom = rows.min(), (H-BRAND_BAND-1) - rows.max()
        left, right = cols.min(), (W-1) - cols.max()
        if min(top, bottom, left, right) < 40:
            bad.append(f"{p.stem}(t{top},b{bottom},l{left},r{right})")
    add("2 margins", not bad, "content text >= 40 px from every edge (branding strip excluded)"
        if not bad else "too close: " + ", ".join(bad[:6]))

def check_duration(video, wavs, n):
    aud = sum(dur(w) for w in wavs); exp = aud + PAD*n; got = dur(video)
    add("3 duration", abs(got-exp) < 0.6, f"actual {got:.2f}s vs expected {exp:.2f}s (audio {aud:.2f} + 0.83x{n}), diff {got-exp:+.2f}s")

def check_audio(video):
    out = subprocess.run(["ffmpeg","-i",str(video),"-af","loudnorm=I=-14:TP=-1.5:LRA=11:print_format=json","-f","null","-"],
        capture_output=True, text=True).stderr
    j = json.loads(out[out.rindex("{"):out.rindex("}")+1])
    lufs=float(j["input_i"]); peak=float(j["input_tp"])
    sil = subprocess.run(["ffmpeg","-i",str(video),"-af","silencedetect=n=-45dB:d=1.5","-f","null","-"],
        capture_output=True, text=True).stderr
    gaps = re.findall(r"silence_duration: ([\d.]+)", sil)
    ok = -14.5 <= lufs <= -13.5 and peak < -1.0 and not gaps
    add("4 audio", ok, f"{lufs:.1f} LUFS (target -14 +/-0.5), true peak {peak:.1f} dBFS (< -1), silences >1.5s: {len(gaps)}")

def check_code(ep, php):
    files = sorted(ep.glob("*.php")); bad=[]; checked=0
    for f in files:
        r = subprocess.run([php, str(f)], capture_output=True, text=True)
        if r.returncode != 0:
            bad.append(f"{f.name}: exit {r.returncode}"); continue
        asserts = re.findall(r"var_dump\((.*?)\);\s*//\s*(true|false)", f.read_text(), re.S)
        bools = re.findall(r"bool\((true|false)\)", r.stdout)
        for (_, want), got in zip(asserts, bools):
            checked += 1
            if want != got: bad.append(f"{f.name}: comment {want} but run {got}")
    add("5 code", not bad, f"{len(files)} files ran, {checked} comment assertions matched" + ("" if not bad else " | " + "; ".join(bad[:5])))

def check_sync(ep, shots, wavs):
    vo = (ep/"vo-scenes.txt").read_text().strip().splitlines(); bad=[]
    for i, sh in enumerate(shots):
        want = dur(wavs[i]) + PAD; got = dur(ep/"segments"/f"{sh['id']}.mp4")
        if abs(got-want) > 0.08: bad.append(f"{sh['id']} {got:.2f} vs {want:.2f}")
    add("6 sync", len(vo)==len(shots) and not bad,
        f"vo lines {len(vo)} vs scenes {len(shots)}; " + ("segment durations all match audio+0.83" if not bad else "; ".join(bad[:5])))

def check_visual(ep, video, shots, outdir):
    outdir.mkdir(exist_ok=True); made=[]
    subprocess.run(["ffmpeg","-y","-v","error","-ss","1.0","-i",str(video),"-frames:v","1",str(outdir/"first-3s.png")], check=True)
    made.append(outdir/"first-3s.png")
    acc=0.0; code=[s for s in shots if s.get("kind")=="code"][:6]
    for i, s in enumerate(shots):
        if s in code:
            subprocess.run(["ffmpeg","-y","-v","error","-ss",f"{acc+1.0:.2f}","-i",str(video),"-frames:v","1",
                str(outdir/f"code-{s['id']}.png")], check=True)
            made.append(outdir/f"code-{s['id']}.png")
        acc += dur(ep/"segments"/f"{s['id']}.mp4")
    add("7 visual", all(p.exists() for p in made), f"{len(made)} frames in {outdir} (needs a human look)")

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--episode", required=True)
    ap.add_argument("--php", default="/tmp/phpbin/php")
    ap.add_argument("--root", default="/tmp/lt/course")
    a = ap.parse_args()
    ep = Path(a.root)/a.episode/"render"; course = Path(a.root)/a.episode
    shots = json.loads((ep/"shots.json").read_text())
    wavs = [ep/"wav"/f"scene-{i:02d}.wav" for i in range(1, len(shots)+1)]
    video = ep/"out"/"video.mp4"
    if not video.exists(): print(f"FAIL: no {video}"); sys.exit(1)
    check_jitter(video); check_margins(sorted((ep/"stills").glob("*.png"))); check_duration(video, wavs, len(shots))
    check_audio(video); check_code(course, a.php); check_sync(ep, shots, wavs); check_visual(ep, video, shots, ep/"qa-frames")
    lines=[f"QA report - {a.episode}", f"video: {video} ({dur(video):.2f}s)", ""]
    for n,st,d in results: lines.append(f"[{st}] {n}: {d}")
    ok = all(r[1]=="PASS" for r in results)
    lines += ["", "RESULT: " + ("PASS - upload allowed" if ok else "FAIL - do not upload")]
    text="\n".join(lines); (ep/"qa-report.txt").write_text(text+"\n"); print(text)
    sys.exit(0 if ok else 1)

main()
