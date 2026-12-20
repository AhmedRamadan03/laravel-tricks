# render — إعادة إنتاج فيديو الـ Queue

كل اللي محتاجه عشان تعيد بناء الفيديو التاني من الأول. مفيش صوت ولا فيديو ولا صور في الريبو:
الصوت جاي من بره، والصور بتتولد من السكريبتات.

## الملفات

| الملف | بيعمل إيه |
|---|---|
| `shots.json` | تعريف الـ 21 مشهد: نوع الشاشة، العنوان، ملف الكود اللي يظهر، ونص الصوت لكل مشهد |
| `vo-scenes.txt` | نصوص الـ 21 مشهد (نفس الترتيب، كل مشهد في سطر) |
| `render_stills.py` | بيرسم صورة 1920×1080 لكل مشهد في `stills/` |
| `build_video.py` | بيبني الفيديو من الصور + ملفات الصوت، ويطلع `out/video.mp4` |
| `make_thumbnail.py` | بيطلع الثامبنيل 1280×720 (`thumbnail.jpg`) |

## المتطلبات

- Python 3
- `ffmpeg` و`ffprobe` في الـ PATH
- Google Chrome (للرندر والثامبنيل): `google-chrome --headless`
- `Pillow` للثامبنيل
- خطين في `fonts/` (مش مرفوعين في الريبو):
  - `fonts/Cairo.ttf` من https://github.com/google/fonts/tree/main/ofl/cairo
  - `fonts/JetBrainsMono.ttf` من https://github.com/google/fonts/tree/main/ofl/jetbrainsmono

## الصوت

الصوت مش في الريبو. لازم 21 ملف WAV بأسماء `scene-01.wav` … `scene-21.wav` في فولدر `wav/`
(أو أي فولدر تحدده بـ `--wav-dir`)، وكل ملف هو نص المشهد اللي في `vo-scenes.txt` بنفس الرقم.

## خطوات الرندر

```bash
cd video-02/render
python3 render_stills.py        # 21 صورة في stills/
python3 build_video.py          # الفيديو النهائي في out/video.mp4
python3 make_thumbnail.py       # الثامبنيل في thumbnail.jpg
```

مشهد واحد بس؟ `python3 render_stills.py t1a` و `python3 build_video.py --scenes t1a`.

## الإعدادات الثابتة

- المقاس 1920×1080، 30 إطار/ثانية، h264 + AAC 48kHz.
- مدة المشهد = مدة الصوت + 0.28 ثانية قبله + 0.55 ثانية بعده (0.83 ثانية لكل مشهد).
- الصوت: `loudnorm` على -14 LUFS، وبعدها `volume=1.4dB` عشان الترشيح الواحد بيطلع حوالي -15.4.
- مفيش موسيقى ومفيش سكتات زيادة.
- حركة الصورة: زووم بطيء (1.0 → 1.06) + fade in/out 0.3 ثانية لكل مشهد.

## ملاحظات

- الكود اللي بيظهر على الشاشة بيتقرا من ملفات `video-02/` نفسها وقت الرندر، فلو عدلت مثال في الريبو
  وأعدت الرندر، الشاشة هتتطابق مع الريبو تلقائيًا.
- الثامبنيل بيترسم HTML ويتحول صورة، عشان يبقى بنفس روح الفيديو الأول.
