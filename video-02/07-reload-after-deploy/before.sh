#!/usr/bin/env bash
# قبل: الديبلوي بيعمل migrate و optimize بس.
# الووركرز بيحمّلوا الكود مرة واحدة ويفضلوا عايشين،
# فبيشتغلوا بالكود القديم بعد كل ديبلوي، وتقعد تدور على السبب.

set -e

git pull
php artisan migrate --force
php artisan optimize
