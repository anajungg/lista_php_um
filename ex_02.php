<?php

function inverterTexto(string $texto): string {
    
    $quantidade = mb_strlen($texto, 'UTF-8');
    echo "Quantidade de caracteres na string original: " . $quantidade . "<br>";

    return strrev($texto);
}

$textoOriginal = "Amanda e Ana na Festa do Colono e SEM o fofinho!";
$textoInvertido = inverterTexto($textoOriginal);

echo "Texto original: " . $textoOriginal . "<br>";
echo "Texto invertido: " . $textoInvertido;