<?php

namespace saude {

    function IMC($peso, $altura)
    {
        return ($altura * $altura) / $peso;
    }
    function  valorIdealAgua($peso)
    {
        return $peso * 35;
    }
    function frequenciaCardiacaMaxima($idade)
    {
        return 220 - $idade;
    }
    function converterLibrasParaQuilo($libras)
    {
        return $libras / 2.205;
    }
    function calcularCaloriasBasais($peso, $altura, $idade, $sexo)
    {
        if ($sexo == "1") {
            return 655.1 + (9.563 * $peso) + (1.850 * $altura) - (4.676 * $idade);
        } elseif ($sexo == "2") {
            return 66.5 + (13.75 * $peso) + (5.003 * $altura) - (6.75 * $idade);
        }
    }
}
