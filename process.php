<?php

// process.php: recebe os dados do formulário e grava no banco (não tem tela)

require_once "config/app.php";

// essas 4 linhas pegam o que o usuário digitou em cada campo do formulário
$id = $_POST["id"] ?? null;
$titulo = $_POST["titulo"] ?? "";
$descricao = $_POST["descricao"] ?? "";
$vencimento = $_POST["vencimento"] ?? "";
$status = $_POST["status"] ?? "pendente";

// se título ou vencimento vierem vazios, volta pro formulário sem gravar nada
if ($titulo === "" || $vencimento === "") {
    if ($id) {
        header("Location: " . BASE_URL . "edit.php?id=" . urlencode((string) $id));
    } else {
        header("Location: " . BASE_URL . "create.php");
    }
    exit;
}

// se id existir, atualiza a tarefa; senão, cria uma nova tarefa
if ($id) {
    $sql = "UPDATE tarefas SET titulo = ?, descricao = ?, vencimento = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$titulo, $descricao, $vencimento, $status, $id]);

    flash_set("Tarefa atualizada com sucesso!");
} else {
    $sql = "INSERT INTO tarefas (titulo, descricao, vencimento, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$titulo, $descricao, $vencimento, $status]);

    flash_set("Tarefa criada com sucesso!");
}

header("Location: " . BASE_URL . "index.php");
exit;