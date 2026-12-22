#!/bin/bash
# Run from the MAIN agent (tools speak is main-only).
# Reads vo-scenes.txt (one line per scene), makes wav/scene-NN.wav at 24 kHz mono.
set -euo pipefail
cd /tmp/lt/course/04-tasks-setup/render
mkdir -p wav
n=0
while IFS= read -r line; do
  [ -z "$line" ] && continue
  n=$((n+1)); out=$(printf "wav/scene-%02d.wav" "$n")
  [ -s "$out" ] && continue
  printf '%s' "$line" | tools speak --voice Sadaltager --text-stdin --json > /tmp/tts-$n.json
  src=$(jq -r '.audio.file_path // .file_path // .path // empty' /tmp/tts-$n.json)
  if [ -z "$src" ]; then echo "no audio path for scene $n:"; cat /tmp/tts-$n.json; exit 1; fi
  ffmpeg -v error -y -i "$src" -ar 24000 -ac 1 -c:a pcm_s16le "$out"
done < vo-scenes.txt
echo "done $n"
