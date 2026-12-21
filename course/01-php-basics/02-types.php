<?php

declare(strict_types=1);

$string = 'نص';
$int = 42;
$float = 3.14;
$bool = true;
$nothing = null;
$list = [1, 2, 3];

var_dump($string);
var_dump($int);
var_dump($float);
var_dump($bool);
var_dump($nothing);
var_dump($list);

// gettype بترجّع اسم النوع كنص
echo gettype($float), "\n";
