<?php

// process.php: recebe os dados do formulário e grava no banco (não tem tela)

require_once "config/app.php";

// essas 4 linhas pegam o que o usuário digitou em cada campo do formulário
$titulo = $_POST["titulo"] ?? "";
$descricao = $_POST["descricao"] ?? "";
$vencimento = $_POST["vencimento"] ?? "";
$status = $_POST["status"] ?? "pendente";

// se título ou vencimento vierem vazios, volta pro formulário sem gravar nada
if ($titulo === "" || $vencimento === "") {
    // quando o aviso para a próxima tela
    // volta pro formulário
    // para o código aqui
    header("Location:" . BASE_URL . "create.php");
    exit;
}

// esse SQL tem buracos (?) no lugar dos dados; assim o que o usuário digita não vira comando
$sql = "INSERT INTO tarefas (titulo, descricao, vencimento, status) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$titulo, $descricao, $vencimento, $status]);

flash_set("Tarefa criada com sucesso!");

header("Location: " . BASE_URL . "index.php");
exit;