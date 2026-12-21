# render — إعادة إنتاج الحلقة 00 (التعريفية)

كل اللي محتاجه عشان تعيد بناء الحلقة من الأول. مفيش صوت ولا فيديو ولا صور في الريبو:
الصوت جاي من بره، والصور بتتولد من السكريبتات.

## الملفات

| الملف | بيعمل إيه |
|---|---|
| `scenes.py` | مصدر الحقيقة: قايمة الـ 22 مشهد (نوع الشاشة، العنوان، ملف الكود، ونص الصوت) |
| `shots.json` | نفس القايمة بصيغة الرندر — بيتولد من `scenes.py` |
| `vo-scenes.txt` | نصوص الـ 22 مشهد (نفس الترتيب، كل مشهد في سطر، من غير ترقيم) |
| `render_stills.py` | بيرسم صورة 1920×1080 لكل مشهد في `stills/` |
| `build_video.py` | بيبني الفيديو من الصور + ملفات الصوت، ويطلع `out/video.mp4` |
| `make_thumbnail.py` | بيطلع الثامبنيل 1280×720 (`thumbnail.jpg`) |

بعد أي تعديل في النص: `python3 scenes.py` يحدّث `shots.json` و`vo-scenes.txt` مع بعض، عشان
الترتيب يفضل واحد.

## المتطلبات

- Python 3
- `ffmpeg` و`ffprobe` في الـ PATH
- Google Chrome (للرندر والثامبنيل): `google-chrome --headless`
- `Pillow` للثامبنيل
- خطين في `fonts/` (مش مرفوعين في الريبو):
  - `fonts/Cairo.ttf` من https://github.com/google/fonts/tree/main/ofl/cairo
  - `fonts/JetBrainsMono.ttf` من https://github.com/google/fonts/tree/main/ofl/jetbrainsmono

## الصوت

الصوت مش في الريبو. لازم 22 ملف WAV بأسماء `scene-01.wav` … `scene-22.wav` في فولدر `wav/`
(أو أي فولدر تحدده بـ `--wav-dir`)، وكل ملف هو السطر اللي بنفس رقمه في `vo-scenes.txt`.

## خطوات الرندر

```bash
cd course/00-intro/render
python3 render_stills.py        # 22 صورة في stills/
python3 build_video.py          # الفيديو النهائي في out/video.mp4
python3 make_thumbnail.py       # الثامبنيل في thumbnail.jpg
```

مشهد واحد بس؟ `python3 render_stills.py s01` و `python3 build_video.py --scenes s01`.

## الإعدادات الثابتة

- المقاس 1920×1080، 30 إطار/ثانية، h264 + AAC 48kHz.
- مدة المشهد = مدة الصوت + 0.28 ثانية قبله + 0.55 ثانية بعده (0.83 ثانية لكل مشهد).
- الصوت: `loudnorm` على -14 LUFS، وبعدها `volume=1.4dB` عشان الترشيح الواحد بيطلع حوالي -15.4.
- مفيش موسيقى ومفيش سكتات زيادة.
- حركة الصورة: زووم بطيء (1.0 → 1.06) + fade in/out 0.3 ثانية لكل مشهد.
- الخطوط: Cairo للعربي و JetBrainsMono للكود.

## أنواع المشاهد

`hero` (جملة كبيرة في النص) · `code` (ملف كود من الريبو) · `list` (صفوف بعنوان إنجليزي) ·
`term` (أمر في تيرمنال) · `callout` · `chat` · `table` · `outro`.

كل الأنواع بتتقرا من `shots.json`، فمش محتاج تلمس `render_stills.py` عشان تغير نص أو صف.

## ملاحظات

- الكود اللي بيظهر على الشاشة بيتقرا من ملفات الريبو نفسها وقت الرندر (المسارات في `shots.json`
  نسبة لجذر الريبو)، فلو عدلت ملف snippet وأعدت الرندر، الشاشة هتتطابق مع الريبو.
- الثامبنيل بيترسم HTML ويتحول صورة، عشان يبقى بنفس روح الفيديوهين اللي فاتوا.
