import sys, json
import build_video as B
shots = json.loads((B.HERE / "shots.json").read_text())
a, b = int(sys.argv[1]), int(sys.argv[2])
(B.HERE / "segments").mkdir(exist_ok=True)
for i, shot in enumerate(shots, 1):
    if a <= i <= b:
        wav = B.HERE / "wav" / f"scene-{i:02d}.wav"
        d = B.dur(wav) + B.LEAD + B.TAIL
        B.segment(shot, wav, d, B.HERE / "segments" / f'{shot["id"]}.mp4')
print("done", a, b)
