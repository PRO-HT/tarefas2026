<?php
require_once "config/app.php";
require_once "templates/header.php";

$erros = [];
$titulo = "";
$descricao = "";
$vencimento = "";
$status = "pendente";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $vencimento = trim($_POST["vencimento"] ?? "");
    $status = $_POST["status"] ?? "pendente";

    if ($titulo === "") {
        $erros[] = "Informe o título da tarefa.";
    }

    if (!in_array($status, ["pendente", "concluida"], true)) {
        $status = "pendente";
    }

    if (!$erros) {
        $stmt = $conn->prepare(
            "INSERT INTO tarefas (titulo, descricao, vencimento, status)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $titulo,
            $descricao !== "" ? $descricao : null,
            $vencimento !== "" ? $vencimento : null,
            $status,
        ]);

        flash_set("Tarefa cadastrada com sucesso.");
        header("Location: " . BASE_URL . "index.php");
        exit;
    }
}
?>

<h1 class="h3 mb-3">Nova Tarefa</h1>

<?php if ($erros): ?>
    <div class="alert alert-danger">
        <?= e($erros[0]) ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="mb-3">
        <label for="titulo" class="form-label">Título da tarefa</label>
        <input type="text" id="titulo" name="titulo" class="form-control" maxlength="120" value="<?= e($titulo) ?>" required>
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea name="descricao" id="descricao" class="form-control" rows="3"><?= e($descricao) ?></textarea>
    </div>

    <div class="mb-3">
        <label for="vencimento" class="form-label">Data de vencimento</label>
        <input type="date" id="vencimento" name="vencimento" class="form-control" value="<?= e($vencimento) ?>">
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select">
            <option value="pendente" <?= $status === "pendente" ? "selected" : "" ?>>Pendente</option>
            <option value="concluida" <?= $status === "concluida" ? "selected" : "" ?>>Concluída</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Salvar tarefa</button>
    <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once "templates/footer.php"; ?>
