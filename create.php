<?php 


require_once "config/app.php";
require_once "templates/header.php";

?>

<!-- conteudo da pagina  -->
<h1 class="h3 mb-3">Nova Tarefa</h1>

<!-- a caixa onde o usuario digita -->
<form method="POST" action="<?= BASE_URL?>process.php">

<!-- o texto que o usuario digita -->
    <div class="mb-3">
    <label for="form-label">Título da tarefa</label>
    <input type="text" name="titulo" class="form-control" required>
    </div>

        <!-- descrição um texto maior -->
    
        <div class="mb-3">
            <label for="form-label">Descricao</label>
            <textarea name="descricao" id="descricao" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Data de vencimento</label>
            <input type="date" name="vencimento" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="pendente">pendente</option>
                <option value="concluida">concluida</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Salvar tarefa</button>
        <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once "templates/footer.php"; ?>
