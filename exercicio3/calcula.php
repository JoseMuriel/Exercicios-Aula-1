<?php
$mf = $_POST ["media"];

echo "<h2>Resultado</h2>";

if ($mf <= 1.7) {
    echo "Aluno não pode realizar o exame.";
} 
elseif ($mf >= 7.0) {
    echo "Aluno aprovado.";
} 
else {
    $ne = (50 - (6 * $mf)) / 4;
    echo "Nota necessária no exame: " . number_format($ne, 1, ',', '.');
}
?>