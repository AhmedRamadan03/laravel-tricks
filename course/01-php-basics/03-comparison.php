<?php

declare(strict_types=1);

// == بتقارن القيمة بعد تحويل النوع
var_dump(0 == '0');      // true
var_dump(0 == '');       // false في PHP 8
var_dump('1' == 1);      // true

// === بتقارن القيمة والنوع مع بعض
var_dump(0 === '0');     // false
var_dump('1' === 1);     // false
var_dump(1 === 1);       // true

// نفس الحكاية في in_array
$ids = [1, 2, 3];
var_dump(in_array('2', $ids));        // true
var_dump(in_array('2', $ids, true));  // false
