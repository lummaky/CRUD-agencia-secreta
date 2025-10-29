<?php
include 'db.php';

$sql = "SELECT * FROM agentes";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agência Secreta 🕵️‍♂️</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <h1>🕵️‍♂️ Painel da Agência Secreta</h1>
    <a href="adicionar.php" class="botao">➕ Recrutar Novo Agente</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Codinome</th>
            <th>Nível de Acesso</th>
            <th>Email (segredo)</th>
            <th>Ações</th>
        </tr>
        <?php while($agente = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?= $agente['id'] ?></td>
            <td><?= $agente['codinome'] ?></td>
            <td><?= $agente['nivel_acesso'] ?></td>
            <td><?= ocultarEmail($agente['email']) ?></td>
            <td>
                <a href="editar.php?id=<?= $agente['id'] ?>">✏️</a>
                <a href="deletar.php?id=<?= $agente['id'] ?>" onclick="return confirm('Eliminar agente?')">❌</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
function ocultarEmail($email) {
    $partes = explode("@", $email);
    return substr($partes[0], 0, 1) . str_repeat("*", strlen($partes[0]) - 1) . "@" . $partes[1];
}
?>
