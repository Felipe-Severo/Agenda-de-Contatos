<?php

$host = "localhost";
$dbname = "agenda_db";
$user = "root";
$pass = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $pass,
        [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        ]
    );
    echo "Conectado com sucesso!";
    //Ativar modo de erros
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Erro na conexão
    $error = $e->getMessage();
    echo "Erro: $error";
}