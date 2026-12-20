#!/usr/bin/env bash
# بعد: reload بيوقف الووركرز والجدولة وأي خدمة مسجلة (Reverb، Octane).
# موجود في لارافيل 12 و 13.
#
# نسخة أقدم: php artisan queue:restart
# هورايزون: php artisan horizon:terminate
# على السيرفر: شغّل الووركرز تحت supervisor أو systemd عشان يقوموا تاني.

set -e

git pull
php artisan migrate --force
php artisan optimize
php artisan reload
