<?php
session_start();
require_once '../config/conexao.php';

if(!isset($_SESSION['idusuario'])) {
    header('Location: login.php');
    exit;
}

$mensagem = '';
$tarefa = null;

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM tarefas WHERE id = :id AND idusuario = :idusuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':idusuario', $_SESSION['idusuario']);
    $stmt->execute();
    $tarefa = $stmt->fetch(PDO::FETCH_ASSOC);
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descricao = $_POST['descricao'];
    $setor = $_POST['setor'];
    $prioridade = $_POST['prioridade'];
    $idusuario = $_SESSION['idusuario'];
    
    if(!empty($descricao) && !empty($setor) && !empty($prioridade)) {
        if(isset($_POST['id']) && !empty($_POST['id'])) {
            $id = $_POST['id'];
            $sql = "UPDATE tarefas SET descricao = :descricao, setor = :setor, prioridade = :prioridade WHERE id = :id AND idusuario = :idusuario";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':setor', $setor);
            $stmt->bindParam(':prioridade', $prioridade);
            $stmt->bindParam(':idusuario', $idusuario);
            $stmt->execute();
            $mensagem = 'Tarefa atualizada com sucesso';
        } else {
            $sql = "INSERT INTO tarefas (idusuario, descricao, setor, prioridade) VALUES (:idusuario, :descricao, :setor, :prioridade)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idusuario', $idusuario);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':setor', $setor);
            $stmt->bindParam(':prioridade', $prioridade);
            $stmt->execute();
            $mensagem = 'Cadastro concluido com sucesso';
        }
    } else {
        $mensagem = 'Todos os campos sao obrigatorios';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Tarefa</title>
    <link rel="stylesheet" href="../styles/estilo.css">
</head>
<body>
    <div class="topogerenciamento">
        <h1><?php echo $tarefa ? 'Editar Tarefa' : 'Cadastro de Tarefa'; ?></h1>
        <div class="infousuario">
            <span><?php echo $_SESSION['nomeusuario']; ?></span>
            <a href="logout.php" class="botao">Sair</a>
        </div>
    </div>
    
    <div class="menunavegacao">
        <a href="cadastrotarefa.php" class="botao botaoativo">Nova Tarefa</a>
        <a href="gerenciamento.php" class="botao">Gerenciar Tarefas</a>
        <a href="cadastrousuario.php" class="botao">Cadastrar Usuario</a>
    </div>
    
    <div class="container">
        <?php if($mensagem): ?>
            <div class="mensagem"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <?php if($tarefa): ?>
                <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
            <?php endif; ?>
            
            <div class="formgrupo">
                <label>Descricao</label>
                <textarea name="descricao" rows="4" required><?php echo $tarefa ? $tarefa['descricao'] : ''; ?></textarea>
            </div>
            
            <div class="formgrupo">
                <label>Setor</label>
                <input type="text" name="setor" value="<?php echo $tarefa ? $tarefa['setor'] : ''; ?>" required>
            </div>
            
            <div class="formgrupo">
                <label>Prioridade</label>
                <select name="prioridade" required>
                    <option value="">Selecione</option>
                    <option value="baixa" <?php echo ($tarefa && $tarefa['prioridade'] == 'baixa') ? 'selected' : ''; ?>>Baixa</option>
                    <option value="media" <?php echo ($tarefa && $tarefa['prioridade'] == 'media') ? 'selected' : ''; ?>>Media</option>
                    <option value="alta" <?php echo ($tarefa && $tarefa['prioridade'] == 'alta') ? 'selected' : ''; ?>>Alta</option>
                </select>
            </div>
            
            <button type="submit" class="botao"><?php echo $tarefa ? 'Atualizar' : 'Cadastrar'; ?></button>
        </form>
    </div>
</body>
</html>
