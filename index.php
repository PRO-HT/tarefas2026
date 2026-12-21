<?php 

require_once "config/app.php";
require_once "templates/header.php";


// essa linha manda para o banco buscar todas as tarefas e ordenadas pela data de vencimento
$stmt = $conn->query("SELECT * FROM tarefas ORDER BY vencimento");

$tarefas = $stmt->fetchAll();

$hoje = date("Y-m-d");

?>


<!-- titulo da pagina  -->
<h1 class="h3 mb-3"> Minhas tarefas </h1>

<a href="<?= BASE_URL ?>create.php" class="btn btn-success mb-3">+ Nova tarefa</a>

<?php if (count($tarefas) === 0): ?>
    <div class="alert alert-info">Nenhuma tarefa cadastrada ainda.</div>
    <?php endif; ?>

<?php foreach ($tarefas as $t): ?>
    <div class="card mb-3 shadow">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0"><?= e($t["titulo"]) ?></h2>
                <?php if ($t["status"] === "concluida"): ?>
                    <span class="badge bg-success">Concluida</span>
                <?php elseif ($t["vencimento"] && $t["vencimento"] < $hoje): ?>
                    <span class="badge bg-danger">Vencida</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">No prazo</span>
                <?php endif; ?>
            </div>

            <!-- a descricao tambem passa pela vacina -->
            <p class="card-text text-muted mt-2"><?= e($t["descricao"]) ?></p>
                
            
            <!-- transforma a data do banco (2026-12-04) em texto brasileiro (04/12/2026) -->
            <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted">Vence em:
                    <?= $t["vencimento"]
                        ? date("d/m/Y", strtotime($t["vencimento"]))
                        : "Sem data" ?>
                </small>
                <a href="<?= BASE_URL ?>edit.php?id=<?= e($t['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php
require_once "templates/footer.php"; // passo 4: fecha o HTML e liga o motor do Bootstrap
?>