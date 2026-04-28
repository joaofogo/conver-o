<?php

use function converção\dolarParaReal;
use function converção\euroParaReal;
use function converção\pesoParaReal;
use function converção\libraParaReal;
use function converção\ieneParaReal;

require_once "bibliotecaFuncoes.php";

echo "em dolar voce tem: " . dolarParaReal(5, 6) . "\n";
echo "em euro voce tem: " .  euroParaReal(5.85, 6) . "\n";
echo "em peso voce tem: " .  pesoParaReal(0.0035, 6) . "\n";
echo "em libra voce tem: " .  libraParaReal(6.74, 6) . "\n";
echo "em libra voce tem: " .  ieneParaReal(0.031, 6) . "\n";
