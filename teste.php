<?php
require_once "config/connection.php";

// executa uma consulta SQL
$stmt = $conn->query("SELECT COUNT(*) AS total FROM tarefas");

$resultado = $stmt->fetch();

echo "✅ Banco conectado. Total de tarefas: " . $resultado['total'];