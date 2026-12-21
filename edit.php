<?php 

require_once 'config/app.php';

$id = $_GET['id'] ?? null; // Get the ID from the query parameter

$stmt = $conn->prepare("SELECT * FROM tarefas WHERE id = ?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch();

if (!$tarefa) {
    flash_set("Tarefa não encontrada!");
    header("Location: " . BASE_URL . "index.php");
    exit;
}

require_once "templates/header.php";
?>

<!-- // conteudo da página: o mesmo formulário do create, agora preenchido  -->


<h1 class="h3 mb-3">Editar Tarefa</h1>

<form method="POST" action="<?=  BASE_URL ?>process.php">

<!-- Campo escondido carrega o id do formulario sem aparecer na tela -->
<input type="hidden" name="id" value="<?= $tarefa['id'] ?>">

<div class="mb-3">
    <label for="titulo" class="form-label">Título da tarefa</label>
    <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $tarefa['titulo'] ?>" required>
</div>

<!--Descrição -->
<div class="mb-3">
    <label class="form-label">Descrição</label>
    <textarea name="descricao" class="form-control" rows="3" required><?= e($tarefa['descricao']) ?></textarea>
</div>


<!-- Data de vencimento -->
<div class="mb-3">
    <label  class="form-label">Data de vencimento</label>
    <input type="date" name="vencimento" class="form-control" value="<?= e($tarefa['vencimento']) ?>" required>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="pendente" <?= $tarefa['status'] === 'pendente' ? 'selected' : '' ?>>Pendente</option>
        <option value="concluida" <?= $tarefa['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
    </select>
</div>

<button type="submit" class="btn btn-primary">Salvar Alterações</button>
</form>

<a href="<?= BASE_URL ?>index.php" class="btn btn-secondary mt-3">Cancelar</a>

<?php require_once "templates/footer.php"; ?>