<?php

use function calculos\areaQuadrado;
use function calculos\areaRetangulo;
use function calculos\areaTriangulo;
use function calculos\areaCirculo;
use function calculos\areaTrapezio;

require_once "bibliotecaF.php";

echo "a area do quadrado é: " . areaQuadrado(5, 5) . "\n";
echo "a area do retangulo é: " .  areaRetangulo(5, 6) . "\n";
echo "a area do triangulo é: " .  areaTriangulo(5, 6) . "\n";
echo "a area do circulo é: " .  areaCirculo(6) . "\n";
echo "a area do trapezio é: " .  areaTrapezio(5, 4, 9) . "\n";
