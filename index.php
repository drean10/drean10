<?php include 'conexao.php'; ?>

<h2>Usuários</h2>
<a href="criar.php">Novo usuário</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Ações</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM usuarios");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nome']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='editar.php?id={$row['id']}'>Editar</a>
            <a href='deletar.php?id={$row['id']}'>Excluir</a>
        </td>
    </tr>";
}
?>

</table>