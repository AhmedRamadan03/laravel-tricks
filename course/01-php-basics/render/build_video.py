#!/usr/bin/env python3
"""Build the video from the rendered stills plus 21 voice files.

Audio comes from outside the repo: 21 WAV files named scene-01.wav ... scene-21.wav
in ./wav (or the folder passed with --wav-dir).

Timing rule: scene duration = audio duration + 0.28s before + 0.55s after (0.83s total).
Output: 1920x1080, 30 fps, h264 + aac, audio normalised to -14 LUFS (single pass + gain trim).

Run:
    python3 build_video.py                 # all scenes, writes ./out/video.mp4
    python3 build_video.py --scenes s01 t1a
"""
import argparse
import json
import subprocess
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path

HERE = Path(__file__).resolve().parent
LEAD = 0.28          # silence before the voice in each scene
TAIL = 0.55          # silence after the voice
FPS = 30
WIDTH, HEIGHT = 1920, 1080
TARGET_LUFS = -14.0
LOUDNORM_GAIN = 1.4  # single-pass loudnorm lands around -15.4, this trims it to about -14.2


def dur(path):
    out = subprocess.run(
        ["ffprobe", "-v", "error", "-show_entries", "format=duration", "-of", "csv=p=0", str(path)],
        capture_output=True, text=True, check=True).stdout.strip()
    return float(out)


def segment(shot, wav, d, out):
    still = HERE / "stills" / f'{shot["id"]}.png'
    # resume: keep a segment that is newer than both its still and its voice file,
    # and that still parses (a killed run leaves a truncated mp4 behind)
    if out.exists() and out.stat().st_mtime >= max(still.stat().st_mtime, wav.stat().st_mtime):
        ok = subprocess.run(["ffprobe", "-v", "error", "-show_entries", "format=duration",
                             "-of", "csv=p=0", str(out)], capture_output=True, text=True)
        if ok.returncode == 0 and ok.stdout.strip():
            return
    fade_out = max(0.0, d - 0.32)
    vf = (
        "scale=2112:1188,"
        "zoompan=z='min(1+0.00035*on,1.06)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)'"
        f":d=1:s={WIDTH}x{HEIGHT}:fps={FPS},"
        f"fade=t=in:st=0:d=0.28,fade=t=out:st={fade_out:.2f}:d=0.32,format=yuv420p"
    )
    af = f"adelay={int(LEAD * 1000)}|{int(LEAD * 1000)},apad"
    subprocess.run([
        "ffmpeg", "-y", "-loop", "1", "-framerate", str(FPS), "-i", str(still), "-i", str(wav),
        "-filter_complex", f"[0:v]{vf}[v];[1:a]{af}[a]",
        "-map", "[v]", "-map", "[a]", "-t", f"{d:.3f}",
        "-c:v", "libx264", "-preset", "ultrafast", "-tune", "stillimage", "-crf", "20",
        "-pix_fmt", "yuv420p", "-c:a", "aac", "-b:a", "160k", "-ar", "48000", str(out),
    ], check=True, capture_output=True)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--wav-dir", default=str(HERE / "wav"))
    ap.add_argument("--scenes", nargs="*", default=None, help="scene ids, in shots.json order by default")
    ap.add_argument("--jobs", type=int, default=1, help="encode this many scenes at once (output is identical)")
    args = ap.parse_args()

    shots = json.loads((HERE / "shots.json").read_text())
    wav_dir = Path(args.wav_dir)
    seg_dir = HERE / "segments"
    out_dir = HERE / "out"
    seg_dir.mkdir(exist_ok=True)
    out_dir.mkdir(exist_ok=True)

    todo = []
    for i, shot in enumerate(shots, 1):
        if args.scenes and shot["id"] not in args.scenes:
            continue
        wav = wav_dir / f"scene-{i:02d}.wav"
        if not wav.exists():
            raise SystemExit(f"missing voice file: {wav}")
        todo.append((shot, wav, dur(wav) + LEAD + TAIL, seg_dir / f'{shot["id"]}.mp4'))

    def run(item):
        segment(*item)

    with ThreadPoolExecutor(max_workers=max(1, args.jobs)) as pool:
        list(pool.map(run, todo))

    order, total = [], 0.0
    for shot, wav, d, out in todo:
        order.append(out)
        total += d
        print(f'{shot["id"]:5s} {wav.name} audio={d - LEAD - TAIL:6.2f}s scene={d:6.2f}s')

    listing = out_dir / "concat.txt"
    listing.write_text("".join(f"file '{p}'\n" for p in order))
    raw = out_dir / "video_raw.mp4"
    subprocess.run(["ffmpeg", "-y", "-f", "concat", "-safe", "0", "-i", str(listing),
                    "-c", "copy", str(raw)], check=True, capture_output=True)

    final = out_dir / "video.mp4"
    subprocess.run(["ffmpeg", "-y", "-i", str(raw),
                    "-af", f"loudnorm=I={TARGET_LUFS}:TP=-1.5:LRA=11,volume={LOUDNORM_GAIN}dB",
                    "-c:v", "copy", "-c:a", "aac", "-b:a", "192k", "-ar", "48000",
                    "-movflags", "+faststart", str(final)], check=True, capture_output=True)

    print(f"total {total:.2f}s -> {final}")


if __name__ == "__main__":
    main()
