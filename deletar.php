<?php
include 'conexao.php';

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Erro ao deletar";
}
?>