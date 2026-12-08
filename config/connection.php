<?php

$host = "localhost";
$dbname= "tarefas2026";
$user = "root";
$pass = "";



try {
    // instancia o PDO (PHP Data Object) para conectar ao banco de dados
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // define o modo de erro do PDO para exceção
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // define o modo de fetch do PDO para associativo
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log( "Erro de conexão: " . $e->getMessage());

        die("Falha na conexão com o banco de dados: ");
    } 
    
        


?>