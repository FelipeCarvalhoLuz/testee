<?php
session_start();
require_once '../config/conexao.php';

if(!isset($_SESSION['idusuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
</head>
<body>
<?php
session_destroy();
header('Location: login.php');
exit;
?>
</body>
</html>
