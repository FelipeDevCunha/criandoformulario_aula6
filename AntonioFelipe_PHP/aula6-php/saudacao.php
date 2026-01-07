<?php
// Abrindo PHP
$nome = $_POST["nome"];
// Usando a função htmlspecialchars() .

echo "Olá, " . htmlspecialchars($nome) . "!<br>";
echo "Meu primeiro PHP ✌️"
// Fechando PHP
?>