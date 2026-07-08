<?php

function analisarTexto($texto)
{
    $texto = strtolower($texto);

    $palavras = str_word_count($texto);
    $caracteres = strlen($texto);

    preg_match_all('/[aeiou]/', $texto, $vogais);
    $qtdVogais = count($vogais[0]);

    preg_match_all('/[bcdfghjklmnpqrstvwxyz]/', $texto, $consoantes);
    $qtdConsoantes = count($consoantes[0]);

    return [
        "palavras" => $palavras,
        "caracteres" => $caracteres,
        "vogais" => $qtdVogais,
        "consoantes" => $qtdConsoantes
    ];
}
$resultado = analisarTexto("Oiii pssoal, tudo bem?");

echo "Quantidade de palavras: " . $resultado["palavras"] . "<br>";
echo "Quantidade de caracteres: " . $resultado["caracteres"] . "<br>";
echo "Quantidade de vogais: " . $resultado["vogais"] . "<br>";
echo "Quantidade de consoantes: " . $resultado["consoantes"] . "<br>";
?>

