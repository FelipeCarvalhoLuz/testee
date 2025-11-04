<?php
session_start();
require_once '../config/conexao.php';

$mensagem = '';
$usuariologado = isset($_SESSION['idusuario']);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    if(!empty($nome) && !empty($email) && !empty($senha)) {
        if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $senhahash = password_hash($senha, PASSWORD_DEFAULT);
            
            try {
                $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':nome', $nome);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':senha', $senhahash);
                $stmt->execute();
                
                $mensagem = 'Cadastro concluido com sucesso';
            } catch(PDOException $e) {
                if($e->getCode() == 23000) {
                    $mensagem = 'Email ja cadastrado';
                } else {
                    $mensagem = 'Erro ao cadastrar';
                }
            }
        } else {
            $mensagem = 'Email invalido';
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
    <title>Cadastro de Usuario</title>
    <link rel="stylesheet" href="../styles/estilo.css">
</head>
<body>
    <?php if($usuariologado): ?>
    <div class="topogerenciamento">
        <h1>Cadastro de Usuario</h1>
        <div class="infousuario">
            <span><?php echo $_SESSION['nomeusuario']; ?></span>
            <a href="logout.php" class="botao">Sair</a>
        </div>
    </div>
    
    <div class="menunavegacao">
        <a href="cadastrotarefa.php" class="botao">Nova Tarefa</a>
        <a href="gerenciamento.php" class="botao">Gerenciar Tarefas</a>
        <a href="cadastrousuario.php" class="botao botaoativo">Cadastrar Usuario</a>
    </div>
    <?php endif; ?>
    
    <div class="container">
        <?php if(!$usuariologado): ?>
        <h1>Cadastro de Usuario</h1>
        <?php endif; ?>
        
        <?php if($mensagem): ?>
            <div class="mensagem"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="formgrupo">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>
            
            <div class="formgrupo">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="formgrupo">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>
            
            <button type="submit" class="botao">Cadastrar</button>
            <?php if(!$usuariologado): ?>
            <a href="../index.php" class="botao botaosecundario">Voltar</a>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
