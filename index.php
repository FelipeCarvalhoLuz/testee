<?php
session_start();

$frase = '';
$apiurl = 'https://api.adviceslip.com/advice';
$ch = curl_init($apiurl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$resposta = curl_exec($ch);
curl_close($ch);

if($resposta) {
    $dados = json_decode($resposta, true);
    if(isset($dados['slip']['advice'])) {
        $frase = $dados['slip']['advice'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gerenciamento de Tarefas</title>
    <link rel="stylesheet" href="styles/estilo.css">
</head>
<body>
    <div class="containermenu">
        <h1>Sistema de Gerenciamento de Tarefas</h1>
        <p>Sistema Kanban para controle de tarefas</p>
        
        <?php if($frase): ?>
            <div class="apiinfo">
                <h3>Frase do dia</h3>
                <p><?php echo htmlspecialchars($frase); ?></p>
            </div>
        <?php endif; ?>
        
        <div class="menuopcoes">
            <?php if(isset($_SESSION['idusuario'])): ?>
                <a href="pages/gerenciamento.php" class="opcaomenu">Gerenciar Tarefas</a>
                <a href="pages/cadastrotarefa.php" class="opcaomenu">Nova Tarefa</a>
                <a href="pages/logout.php" class="opcaomenu">Sair</a>
            <?php else: ?>
                <a href="pages/login.php" class="opcaomenu">Login</a>
                <a href="pages/cadastrousuario.php" class="opcaomenu">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
