<?php
session_start();
require_once '../config/conexao.php';

$mensagem = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    if(!empty($email) && !empty($senha)) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['idusuario'] = $usuario['id'];
            $_SESSION['nomeusuario'] = $usuario['nome'];
            header('Location: gerenciamento.php');
            exit;
        } else {
            $mensagem = 'Email ou senha incorretos';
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
    <title>Login</title>
    <link rel="stylesheet" href="../styles/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        
        <?php if($mensagem): ?>
            <div class="mensagem"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="formgrupo">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="formgrupo">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>
            
            <button type="submit" class="botao">Entrar</button>
            <a href="../index.php" class="botao botaosecundario">Voltar</a>
        </form>
    </div>
</body>
</html>
