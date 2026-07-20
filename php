<?php
// Array associativo representando a ficha do personagem
$guerreiro = [
    "nome"  => "Thorin",
    "vida"  => 100,
    "forca" => 85
];

// Exibição dos dados do guerreiro
echo "<strong>Ficha do Guerreiro:</strong><br>";
echo "Nome: " . $guerreiro["nome"] . "<br>";
echo "Vida: " . $guerreiro["vida"] . " HP<br>";
echo "Força: " . $guerreiro["forca"] . "<br><br>";

// Inspeção da variável
var_dump($guerreiro);
?>
