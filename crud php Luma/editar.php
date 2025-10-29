<?php
include 'db.php';

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codinome = $_POST["codinome"];
    $nivel = $_POST["nivel_acesso"];
    $email = $_POST["email"];

    $sql = "UPDATE agentes SET codinome='$codinome', nivel_acesso='$nivel', email='$email' WHERE id=$id";
    $conexao->query($sql);
    header("Location: index.php");
}

$sql = "SELECT * FROM agentes WHERE id = $id";
$resultado = $conexao->query($sql);
$agente = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Agente</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <h1>✏️ Editar Dados do Agente</h1>
    <form method="POST">
        <input type="text" name="codinome" value="<?= $agente['codinome'] ?>" required><br>
        <select name="nivel_acesso" required>
            <option <?= $agente['nivel_acesso'] == 'Infiltrado' ? 'selected' : '' ?>>Infiltrado</option>
            <option <?= $agente['nivel_acesso'] == 'Hacker' ? 'selected' : '' ?>>Hacker</option>
            <option <?= $agente['nivel_acesso'] == 'Comandante' ? 'selected' : '' ?>>Comandante</option>
        </select><br>
        <input type="email" name="email" value="<?= $agente['email'] ?>" required><br>
        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>
