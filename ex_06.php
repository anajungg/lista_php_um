<?php

function converterTemperatura ($valor, $origem, $destino){

switch (strtoupper($origem)) 
{
        case 'C':
            $celsius = $valor;
            break;
        case 'F':
             $celsius = ($valor - 32) * 5 / 9;
             break;
        case 'K':
             $celsius = ($valor - 273.15);

        default:
        return "Escala de origem inválida.";

switch (strtoupper($destino)) {
        case 'C':
            return $celsius;
        case 'F':
            return ($celsius * 9 / 5) + 32;
        case 'K':
            return $celsius + 273.15;
        default:
            return "Escala de destino inválida.";
    }

}
}
$valor = 77;
$origem = 'C';
$destino = 'K'
$resultado = converterTemperatura ($valor, $origem, $destino);

echo "Temperatura: $valor ° $origem <br>"
echo "Origem: $origem <br>";
echo "Destino: $destino <br>";
echo "Resultado: " . number_format($resultado, 2, ',', '.') . " °$destino";
