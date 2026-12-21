#!/usr/bin/env bash
# السيرفر المحلي اللي بيستخدمه 05-roundtrip.php
cd "$(dirname "$0")" && php -S 127.0.0.1:8123 -t public
