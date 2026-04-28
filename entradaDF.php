<?php

use function saude\IMC;
use function saude\valorIdealAgua;
use function saude\frequenciaCardiacaMaxima;
use function saude\converterLibrasParaQuilo;
use function saude\calcularCaloriasBasais;

require_once "bibliotecaDF.php";

echo "Digite seu peso em gramas! seu IMC é: " . IMC(70, 170) . "\n";
echo "O valor ideal de agua é: " .  valorIdealAgua(60) . "\n";
echo "A frequencia cardiaca maxima: " .  frequenciaCardiacaMaxima(56) . "\n";
echo "De libras para kg é: " .  converterLibrasParaQuilo(6) . "\n";
echo "Sua caloria basal é: " .  calcularCaloriasBasais("Feminino", 50, 180, 30) . "\n";
