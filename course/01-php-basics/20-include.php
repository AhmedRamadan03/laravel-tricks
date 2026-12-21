<?php

declare(strict_types=1);

// ضم ملف مرة واحدة
require __DIR__ . '/23-config.php';

echo $config['app'], "\n";
echo $config['per_page'], "\n";

// require_once مش بيضم نفس الملف تاني
require_once __DIR__ . '/23-config.php';
