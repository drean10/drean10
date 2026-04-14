<?php
include 'conexao.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM usuarios WHERE id=$id");
$user = $result->fetch_assoc();
?>

<h2>Editar Usuário</h2>

<form method="POST" action="atualizar.php">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    
    Nome: <input type="text" name="nome" value="<?= $user['nome'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>"><br>

    <button type="submit">Atualizar</button>
</form>