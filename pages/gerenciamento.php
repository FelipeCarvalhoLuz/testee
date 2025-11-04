<?php
session_start();
require_once '../config/conexao.php';

if(!isset($_SESSION['idusuario'])) {
    header('Location: login.php');
    exit;
}

if(isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $sql = "DELETE FROM tarefas WHERE id = :id AND idusuario = :idusuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':idusuario', $_SESSION['idusuario']);
    $stmt->execute();
    header('Location: gerenciamento.php');
    exit;
}

if(isset($_POST['atualizarstatus'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $sql = "UPDATE tarefas SET status = :status WHERE id = :id AND idusuario = :idusuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':idusuario', $_SESSION['idusuario']);
    $stmt->execute();
    header('Location: gerenciamento.php');
    exit;
}

$sql = "SELECT * FROM tarefas WHERE idusuario = :idusuario ORDER BY datacadastro DESC";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':idusuario', $_SESSION['idusuario']);
$stmt->execute();
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$tarefasafazer = array_filter($tarefas, function($t) { return $t['status'] == 'afazer'; });
$tarefasfazendo = array_filter($tarefas, function($t) { return $t['status'] == 'fazendo'; });
$tarefaspronto = array_filter($tarefas, function($t) { return $t['status'] == 'pronto'; });
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Tarefas</title>
    <link rel="stylesheet" href="../styles/estilo.css">
</head>
<body>
    <div class="topogerenciamento">
        <h1>Gerenciamento de Tarefas</h1>
        <div class="infousuario">
            <span>Bem vindo, <?php echo $_SESSION['nomeusuario']; ?></span>
            <a href="logout.php" class="botao">Sair</a>
        </div>
    </div>
    
    <div class="menunavegacao">
        <a href="cadastrotarefa.php" class="botao">Nova Tarefa</a>
        <a href="gerenciamento.php" class="botao botaoativo">Gerenciar Tarefas</a>
        <a href="cadastrousuario.php" class="botao">Cadastrar Usuario</a>
    </div>
    
    <div class="kanban">
        <div class="coluna colunaafazer">
            <h2>A Fazer</h2>
            <?php foreach($tarefasafazer as $tarefa): ?>
                <div class="cartao prioridade<?php echo $tarefa['prioridade']; ?>">
                    <h3><?php echo htmlspecialchars($tarefa['descricao']); ?></h3>
                    <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                    <p><strong>Prioridade:</strong> <?php echo ucfirst($tarefa['prioridade']); ?></p>
                    <p><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($tarefa['datacadastro'])); ?></p>
                    
                    <form method="POST" class="forminline">
                        <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
                        <select name="status" onchange="if(confirm('Alterar status?')) this.form.submit();">
                            <option value="afazer" selected>A Fazer</option>
                            <option value="fazendo">Fazendo</option>
                            <option value="pronto">Pronto</option>
                        </select>
                        <input type="hidden" name="atualizarstatus" value="1">
                    </form>
                    
                    <div class="acoesbotoes">
                        <a href="cadastrotarefa.php?id=<?php echo $tarefa['id']; ?>" class="botaopequeno">Editar</a>
                        <a href="?excluir=<?php echo $tarefa['id']; ?>" class="botaopequeno botaoexcluir" onclick="return confirm('Confirma exclusao?')">Excluir</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="coluna colunafazendo">
            <h2>Fazendo</h2>
            <?php foreach($tarefasfazendo as $tarefa): ?>
                <div class="cartao prioridade<?php echo $tarefa['prioridade']; ?>">
                    <h3><?php echo htmlspecialchars($tarefa['descricao']); ?></h3>
                    <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                    <p><strong>Prioridade:</strong> <?php echo ucfirst($tarefa['prioridade']); ?></p>
                    <p><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($tarefa['datacadastro'])); ?></p>
                    
                    <form method="POST" class="forminline">
                        <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
                        <select name="status" onchange="if(confirm('Alterar status?')) this.form.submit();">
                            <option value="afazer">A Fazer</option>
                            <option value="fazendo" selected>Fazendo</option>
                            <option value="pronto">Pronto</option>
                        </select>
                        <input type="hidden" name="atualizarstatus" value="1">
                    </form>
                    
                    <div class="acoesbotoes">
                        <a href="cadastrotarefa.php?id=<?php echo $tarefa['id']; ?>" class="botaopequeno">Editar</a>
                        <a href="?excluir=<?php echo $tarefa['id']; ?>" class="botaopequeno botaoexcluir" onclick="return confirm('Confirma exclusao?')">Excluir</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="coluna colunapronto">
            <h2>Pronto</h2>
            <?php foreach($tarefaspronto as $tarefa): ?>
                <div class="cartao prioridade<?php echo $tarefa['prioridade']; ?>">
                    <h3><?php echo htmlspecialchars($tarefa['descricao']); ?></h3>
                    <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                    <p><strong>Prioridade:</strong> <?php echo ucfirst($tarefa['prioridade']); ?></p>
                    <p><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($tarefa['datacadastro'])); ?></p>
                    
                    <form method="POST" class="forminline">
                        <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
                        <select name="status" onchange="if(confirm('Alterar status?')) this.form.submit();">
                            <option value="afazer">A Fazer</option>
                            <option value="fazendo">Fazendo</option>
                            <option value="pronto" selected>Pronto</option>
                        </select>
                        <input type="hidden" name="atualizarstatus" value="1">
                    </form>
                    
                    <div class="acoesbotoes">
                        <a href="cadastrotarefa.php?id=<?php echo $tarefa['id']; ?>" class="botaopequeno">Editar</a>
                        <a href="?excluir=<?php echo $tarefa['id']; ?>" class="botaopequeno botaoexcluir" onclick="return confirm('Confirma exclusao?')">Excluir</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
