<?php
$usuarios = [
    "muriel" => ["senha" => "batata", "cargo" => "CEO"],
    "polaco"  => ["senha" => "coca", "cargo" => "Empacotador"],
    "quadros"  => ["senha" => "osso", "cargo" => "Repositor"],
];

if (isset($_POST['usuario']) && isset($_POST['senha'])) {

    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    if (array_key_exists($usuario, $usuarios)) {

        if ($usuarios[$usuario]['senha'] === $senha) {

            $cargo = $usuarios[$usuario]['cargo'];

            echo "<h2>Bem-vindo, $usuario!</h2>";
            echo "<p>Seu cargo é: <strong>$cargo</strong></p>";

        } else {
            echo "<h2>Erro: Senha incorreta!</h2>";
        }

    } else {
        echo "<h2>Erro: Usuário não encontrado!</h2>";
    }

} else {
    echo "<h2>Acesso inválido!</h2>";
}
?>